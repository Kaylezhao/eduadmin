<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\CmsContent as CmsContentModel;
use app\admin\model\CmsChannel;
use app\admin\model\CmsTag;
use app\admin\model\CmsPostTag;
use app\admin\model\CmsModel;
use app\admin\service\ContentService;
use app\admin\service\ContentProcessorService;
use app\admin\service\CacheService;
use think\facade\Db;

/**
 * CMS 内容管理控制器
 * 
 * 管理 cms_content 表的内容，含完整工作流：
 *   草稿(0) → 待审核(1) → 已发布(2) / 定时发布(3) / 回收站(4)
 */
class CmsContent extends BaseController
{
    protected ContentService $contentService;
    protected ContentProcessorService $contentProcessor;
    protected CacheService $cacheService;

    protected function initialize()
    {
        parent::initialize();
        $this->contentService = app(ContentService::class);
        $this->contentProcessor = app(ContentProcessorService::class);
        $this->cacheService = app(CacheService::class);
    }
    /**
     * 内容列表页面
     */
    public function index()
    {
        return view('cms_content/index');
    }

    /**
     * 内容列表 (API)
     */
    public function list()
    {
        [$page, $pageSize] = $this->getPageParams();

        $keyword    = $this->request->get('keyword', '');
        $channelId  = $this->request->get('channel_id', '');
        $status     = $this->request->get('status', '');
        $startTime  = $this->request->get('start_time', '');
        $endTime    = $this->request->get('end_time', '');

        $query = CmsContentModel::with(['channel', 'cmsModel', 'tags'])
            ->order('sort', 'asc')
            ->order('id', 'desc');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->whereOr('author', 'like', "%{$keyword}%")
                  ->whereOr('source', 'like', "%{$keyword}%");
            });
        }

        if ($channelId) {
            // 含子栏目
            $childIds = CmsChannel::getChildIds((int)$channelId);
            $query->whereIn('channel_id', $childIds);
        }

        if ($status !== '') {
            $query->where('status', (int)$status);
        }

        if ($startTime) {
            $query->where('create_time', '>=', $startTime);
        }
        if ($endTime) {
            $query->where('create_time', '<=', $endTime . ' 23:59:59');
        }

        $list = $query->paginate($pageSize, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 内容详情 (API)
     */
    public function read($id)
    {
        $content = CmsContentModel::with(['channel', 'cmsModel', 'tags'])->find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        // 扩展字段数据
        if ($content->cmsModel && !empty($content->cmsModel->slug)) {
            $content->extend_fields = $this->contentProcessor->getExtendData((int)$content->id, $content->cmsModel->slug);
        } else {
            $content->extend_fields = [];
        }

        return $this->success($content);
    }

    /**
     * 创建内容 (API)
     */
    public function save()
    {
        $data = $this->request->post();

        // 企业级验证器校验
        $validate = validate(\app\admin\validate\CmsContent::class);
        if (!$validate->scene('create')->check($data)) {
            return $this->error($validate->getError());
        }

        // 数据库事务保障
        try {
            Db::startTrans();

            // 准备数据
            $data = $this->contentService->prepareCreateData($data, $this->getAdminId());

            $content = CmsContentModel::create($data);

            // 后置处理（标签、扩展字段、HTML生成）
            $this->contentService->handleContentPostOperations($content, $data, true);

            // 清除内容缓存
            $this->cacheService->clearContentCache();

            Db::commit();

            $this->log('创建CMS内容', "创建内容《{$data['title']}》(ID:{$content->id})");

            return $this->success($content, '创建成功');
        } catch (\Exception $e) {
            Db::rollback();
            \think\facade\Log::error('创建内容失败: ' . $e->getMessage());
            return $this->error('创建失败: ' . $e->getMessage());
        }
    }

    /**
     * 更新内容 (API)
     */
    public function update($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        $data = $this->request->put();

        // 企业级验证器校验
        if (!empty($data)) {
            $validate = validate(\app\admin\validate\CmsContent::class);
            if (!$validate->scene('update')->check($data)) {
                return $this->error($validate->getError());
            }
        }

        // 数据库事务保障
        try {
            Db::startTrans();

            // 准备数据
            $data = $this->contentService->prepareUpdateData($content, $data, $this->getAdminId());

            $content->save($data);

            // 后置处理
            $this->contentService->handleContentPostOperations($content, $data);

            // 清除内容缓存
            $this->cacheService->clearContentCache();

            Db::commit();

            $this->log('更新CMS内容', "更新内容《{$content->title}》(ID:{$id})");

            return $this->success($content, '更新成功');
        } catch (\Exception $e) {
            Db::rollback();
            \think\facade\Log::error('更新内容失败: ' . $e->getMessage());
            return $this->error('更新失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除内容 (API) — 软删除
     */
    public function delete($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        // 数据库事务保障
        try {
            Db::startTrans();

            $title = $content->title;
            $content->delete();

            // 清除内容缓存
            $this->cacheService->clearContentCache();

            Db::commit();

            $this->log('删除CMS内容', "删除内容《{$title}》(ID:{$id})");

            return $this->success(null, '删除成功');
        } catch (\Exception $e) {
            Db::rollback();
            \think\facade\Log::error('删除内容失败: ' . $e->getMessage());
            return $this->error('删除失败: ' . $e->getMessage());
        }
    }

    /**
     * 批量删除 (API)
     */
    public function batchDelete()
    {
        $ids = $this->request->post('ids', []);

        if (empty($ids)) {
            return $this->error('请选择要删除的内容');
        }

        $count = CmsContentModel::whereIn('id', $ids)->delete();

        $this->log('批量删除CMS内容', "批量删除了 {$count} 条内容");

        return $this->success(['count' => $count], "已删除 {$count} 条内容");
    }

    /**
     * 修改状态 (API) — 工作流操作
     */
    public function changeStatus($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        $newStatus = (int)$this->request->post('status', 0);

        // 状态流转合法性检查
        $allowMap = [
            CmsContentModel::STATUS_DRAFT     => [CmsContentModel::STATUS_PENDING, CmsContentModel::STATUS_PUBLISHED, CmsContentModel::STATUS_TRASH],
            CmsContentModel::STATUS_PENDING   => [CmsContentModel::STATUS_PUBLISHED, CmsContentModel::STATUS_DRAFT, CmsContentModel::STATUS_TRASH],
            CmsContentModel::STATUS_PUBLISHED => [CmsContentModel::STATUS_DRAFT, CmsContentModel::STATUS_TRASH],
            CmsContentModel::STATUS_TRASH     => [CmsContentModel::STATUS_DRAFT],
        ];

        $allowed = $allowMap[$content->status] ?? [];
        if (!in_array($newStatus, $allowed)) {
            return $this->error('不允许的状态变更');
        }

        $content->status = $newStatus;

        // 发布时设置时间
        if ($newStatus === CmsContentModel::STATUS_PUBLISHED && empty($content->published_at)) {
            $content->published_at = date('Y-m-d H:i:s');
        }

        $content->save();

        $statusLabels = [
            CmsContentModel::STATUS_DRAFT     => '草稿',
            CmsContentModel::STATUS_PENDING   => '待审核',
            CmsContentModel::STATUS_PUBLISHED => '已发布',
            CmsContentModel::STATUS_SCHEDULED => '定时发布',
            CmsContentModel::STATUS_TRASH     => '回收站',
        ];
        $label = $statusLabels[$newStatus] ?? '未知';

        $this->log('修改CMS内容状态', "修改内容《{$content->title}》状态为{$label}(ID:{$id})");

        // 如果发布操作，触发 HTML 静态生成
        if ($newStatus === CmsContentModel::STATUS_PUBLISHED) {
            $this->contentService->handleContentPostOperations($content, ['status' => $newStatus]);
        }

        return $this->success(null, "状态已变更为「{$label}」");
    }

    /**
     * 快速发布 (API)
     */
    public function publish($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        $content->status = CmsContentModel::STATUS_PUBLISHED;

        if (empty($content->published_at)) {
            $content->published_at = date('Y-m-d H:i:s');
        }

        $content->save();

        $this->log('发布CMS内容', "发布内容《{$content->title}》(ID:{$id})");

        // 触发 HTML 静态生成
        $this->contentService->handleContentPostOperations($content, ['status' => CmsContentModel::STATUS_PUBLISHED]);

        return $this->success(null, '发布成功');
    }

    /**
     * 批量发布 (API)
     */
    public function batchPublish()
    {
        $ids = $this->request->post('ids', []);

        if (empty($ids)) {
            return $this->error('请选择要发布的内容');
        }

        $count = 0;
        foreach ($ids as $id) {
            $content = CmsContentModel::find($id);
            if ($content && $content->status != CmsContentModel::STATUS_PUBLISHED) {
                $content->status = CmsContentModel::STATUS_PUBLISHED;
                if (empty($content->published_at)) {
                    $content->published_at = date('Y-m-d H:i:s');
                }
                $content->save();
                $count++;
            }
        }

        $this->log('批量发布CMS内容', "批量发布了 {$count} 条内容");

        return $this->success(['count' => $count], "已发布 {$count} 条内容");
    }

    /**
     * 批量移动栏目 (API)
     */
    public function batchMoveChannel()
    {
        $ids = $this->request->post('ids', []);
        $targetChannelId = (int)$this->request->post('target_channel_id', 0);

        if (empty($ids)) {
            return $this->error('请选择要移动的内容');
        }
        if (!$targetChannelId) {
            return $this->error('请选择目标栏目');
        }

        // 检查目标栏目是否存在
        $targetChannel = CmsChannel::find($targetChannelId);
        if (!$targetChannel || !$targetChannel->status) {
            return $this->error('目标栏目不存在或已禁用');
        }

        $count = CmsContentModel::whereIn('id', $ids)
            ->update(['channel_id' => $targetChannelId]);

        $this->log('批量移动CMS内容', "批量移动了 {$count} 条内容到栏目「{$targetChannel->name}」");

        return $this->success(['count' => $count], "已移动 {$count} 条内容");
    }

    /**
     * 永久删除 (API) — 从回收站中彻底删除
     */
    public function permanentDelete($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        if ($content->status != CmsContentModel::STATUS_TRASH) {
            return $this->error('只有回收站中的内容才能永久删除');
        }

        $title = $content->title;
        // 真正从数据库删除
        CmsContentModel::destroy($id);

        $this->log('永久删除CMS内容', "永久删除内容《{$title}》(ID:{$id})");

        return $this->success(null, '已永久删除');
    }

    /**
     * 获取模型的字段定义 (API) — 用于前端动态渲染自定义字段表单
     */
    public function fields()
    {
        $modelId = $this->request->get('model_id', 0);
        if (empty($modelId)) {
            return $this->error('请指定模型ID');
        }

        $model = CmsModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        return $this->success([
            'model_id'   => $model->id,
            'model_name' => $model->name,
            'model_slug' => $model->slug,
            'fields'     => $model->fields,
        ]);
    }

    /**
     * 获取常用标签列表 (API)
     */
    public function tags()
    {
        $tags = CmsTag::order('count', 'desc')
            ->limit(50)
            ->select();

        return $this->success($tags);
    }


}
