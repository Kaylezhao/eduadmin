<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\CmsChannel as CmsChannelModel;
use app\admin\model\CmsContent;
use app\admin\service\CacheService;
use think\facade\Db;

/**
 * CMS 栏目管理控制器
 * 
 * 管理 cms_channel 表的栏目树形结构，支持无限级分类。
 */
class CmsChannel extends BaseController
{
    protected CacheService $cacheService;

    protected function initialize()
    {
        parent::initialize();
        $this->cacheService = app(CacheService::class);
    }
    /**
     * 栏目管理页面
     */
    public function index()
    {
        return view('cms_channel/index');
    }

    /**
     * 获取栏目树 (API)
     */
    public function tree()
    {
        // 使用缓存，减少数据库查询
        $tree = $this->cacheService->getChannelTree();
        return $this->success($tree);
    }

    /**
     * 分页列表 (API)
     */
    public function list()
    {
        [$page, $pageSize] = $this->getPageParams();
        $name    = $this->request->get('name', '');
        $type    = $this->request->get('type', '');
        $status  = $this->request->get('status', '');

        $query = CmsChannelModel::order('sort', 'asc')->order('id', 'asc');

        if ($name) {
            $query->where('name', 'like', '%' . $name . '%');
        }
        if ($type) {
            $query->where('type', $type);
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }

        $list = $query->paginate($pageSize, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 下拉选项，供内容表单使用 (API)
     * 返回扁平化的栏目树
     */
    public function options()
    {
        // 使用缓存
        $tree = $this->cacheService->getChannelTree();
        $flat = $this->flattenTree($tree);
        return $this->success($flat);
    }

    /**
     * 栏目详情 (API)
     */
    public function read($id)
    {
        $channel = CmsChannelModel::find($id);

        if (!$channel) {
            return $this->error('栏目不存在');
        }

        return $this->success($channel);
    }

    /**
     * 创建栏目 (API)
     */
    public function save()
    {
        $data = $this->request->post();

        // 企业级验证器校验
        $validate = validate(\app\admin\validate\CmsChannel::class);
        if (!$validate->scene('create')->check($data)) {
            return $this->error($validate->getError());
        }

        // 设置默认值
        $data['status']    = $data['status'] ?? 1;
        $data['sort']      = $data['sort'] ?? 0;
        $data['type']      = $data['type'] ?? 'article';
        $data['is_hidden'] = $data['is_hidden'] ?? 0;
        $data['page_size'] = $data['page_size'] ?? config('app.default_page_size', 12);
        $data['parent_id'] = $data['parent_id'] ?? 0;
        $data['model_id']  = $data['model_id'] ?? 0;

        $channel = CmsChannelModel::create($data);

        // 清除栏目缓存
        $this->cacheService->clearChannelCache();

        $this->log('创建CMS栏目', "创建栏目《{$data['name']}》(ID:{$channel->id})");

        return $this->success($channel, '创建成功');
    }

    /**
     * 更新栏目 (API)
     */
    public function update($id)
    {
        $channel = CmsChannelModel::find($id);

        if (!$channel) {
            return $this->error('栏目不存在');
        }

        $data = $this->request->put();

        // 名称验证
        if (isset($data['name']) && empty($data['name'])) {
            return $this->error('栏目名称不能为空');
        }

        // slug 唯一性
        if (!empty($data['slug']) && $data['slug'] !== $channel->slug) {
            if (!preg_match('/^[a-zA-Z0-9_-]+$/', $data['slug'])) {
                return $this->error('URL别名只能包含字母、数字、下划线和短横线');
            }
            $exists = CmsChannelModel::where('slug', $data['slug'])->find();
            if ($exists) {
                return $this->error('URL别名已存在');
            }
        }

        // 父级自引用检查
        if (isset($data['parent_id']) && $data['parent_id'] == $id) {
            return $this->error('不能将自己设为父栏目');
        }

        // 不能将父级设为子栏目（循环引用）
        if (!empty($data['parent_id'])) {
            $childIds = CmsChannelModel::getChildIds($id);
            if (in_array((int)$data['parent_id'], $childIds)) {
                return $this->error('不能将子栏目设为父栏目');
            }
        }

        $channel->save($data);
        
        // 清除栏目缓存
        $this->cacheService->clearChannelCache();
        
        $this->log('更新CMS栏目', "更新栏目《{$channel->name}》(ID:{$id})");

        return $this->success($channel, '更新成功');
    }

    /**
     * 删除栏目 (API)
     */
    public function delete($id)
    {
        $channel = CmsChannelModel::find($id);

        if (!$channel) {
            return $this->error('栏目不存在');
        }

        // 检查子栏目
        $hasChildren = CmsChannelModel::where('parent_id', $id)->find();
        if ($hasChildren) {
            return $this->error('请先删除子栏目');
        }

        // 检查内容
        $hasContent = CmsContent::where('channel_id', $id)->find();
        if ($hasContent) {
            return $this->error('该栏目下还有内容，请先删除或转移');
        }

        $name = $channel->name;
        $channel->delete();

        // 清除栏目缓存
        $this->cacheService->clearChannelCache();

        $this->log('删除CMS栏目', "删除栏目《{$name}》(ID:{$id})");

        return $this->success(null, '删除成功');
    }

    /**
     * 修改栏目状态 (API)
     */
    public function changeStatus($id)
    {
        $channel = CmsChannelModel::find($id);

        if (!$channel) {
            return $this->error('栏目不存在');
        }

        $status = $this->request->post('status', 0);
        $channel->status = (int)$status;
        $channel->save();

        // 清除栏目缓存
        $this->cacheService->clearChannelCache();

        $statusText = $status == 1 ? '启用' : '禁用';
        $this->log('修改CMS栏目状态', "{$statusText}栏目《{$channel->name}》(ID:{$id})");

        return $this->success(null, '状态修改成功');
    }

    /**
     * 递归扁平化树形结构
     */
    protected function flattenTree(array $tree, int $level = 0): array
    {
        $result = [];
        foreach ($tree as $item) {
            $item['_level'] = $level;
            $children = $item['children'] ?? [];
            unset($item['children']);
            $result[] = $item;
            if (!empty($children)) {
                $result = array_merge($result, $this->flattenTree($children, $level + 1));
            }
        }
        return $result;
    }
}
