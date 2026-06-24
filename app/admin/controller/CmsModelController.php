<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\CmsModel;
use app\admin\model\CmsModelVersion;
use app\admin\service\ModelBuilderService;
use think\facade\Db;

/**
 * CMS 模型构建器控制器
 */
class CmsModelController extends BaseController
{
    protected ModelBuilderService $builderService;

    public function initialize()
    {
        parent::initialize();
        $this->builderService = app(ModelBuilderService::class);
    }

    /**
     * 模型列表页
     */
    public function index()
    {
        return view('cms_model/index');
    }

    /**
     * 模型构建器页面（拖拽式创建/编辑）
     */
    public function builder()
    {
        $id = $this->request->param('id', 0);

        $model = null;
        if ($id > 0) {
            $model = CmsModel::find($id);
            if (!$model) {
                return $this->error('模型不存在');
            }
        }

        return view('model/builder', ['model' => $model]);
    }

    /**
     * 模型列表 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $keyword = $this->request->param('keyword/s', '');

        $query = CmsModel::order('id', 'desc');

        if ($keyword) {
            $query->where('name', 'like', "%{$keyword}%");
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        // 统计每个模型的字段数
        foreach ($list as &$item) {
            $fields = $item->fields;
            $item['field_count'] = is_array($fields) ? count($fields) : count(json_decode($fields, true) ?: []);
        }

        return $this->paginate($list);
    }

    /**
     * 保存模型（创建或更新）
     */
    public function save()
    {
        $data = $this->request->post();
        $userId = (int)session('admin.id');

        // 基本验证
        if (empty($data['name']) || empty($data['slug'])) {
            return $this->error('模型名称和标识不能为空');
        }
        if (empty($data['fields']) || !is_array($data['fields'])) {
            return $this->error('请至少添加一个字段');
        }

        // 验证 slug 格式
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $data['slug'])) {
            return $this->error('模型标识只能包含小写字母、数字和下划线，且以字母开头');
        }

        // 验证字段名唯一性
        $fieldNames = array_column($data['fields'], 'name');
        if (count($fieldNames) !== count(array_unique($fieldNames))) {
            return $this->error('字段名存在重复，请修改');
        }

        try {
            if (!empty($data['id'])) {
                $result = $this->builderService->updateModel((int)$data['id'], $data, $userId);
                $this->log('更新模型', '更新了内容模型: ' . $data['name']);
            } else {
                // 检查 slug 唯一性
                $exists = CmsModel::where('slug', $data['slug'])->find();
                if ($exists) {
                    return $this->error('模型标识已存在');
                }
                $result = $this->builderService->createModel($data, $userId);
                $this->log('创建模型', '创建了内容模型: ' . $data['name']);
            }

            return $this->success($result, '保存成功');
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 获取模型详情
     */
    public function read($id)
    {
        $model = CmsModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }
        return $this->success($model);
    }

    /**
     * 删除模型
     */
    public function delete($id)
    {
        $model = CmsModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        if ($model->is_system) {
            return $this->error('系统内置模型不可删除');
        }

        // 检查是否有内容使用该模型
        $contentCount = Db::name('cms_content')->where('model_id', $id)->count();
        if ($contentCount > 0) {
            return $this->error("该模型下有 {$contentCount} 条内容，无法删除");
        }

        try {
            $model->delete();
            $this->log('删除模型', '删除了内容模型: ' . $model->name);
            return $this->success(null, '删除成功');
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 切换模型启用/停用状态
     */
    public function changeStatus($id)
    {
        $model = CmsModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        if ($model->is_system) {
            return $this->error('系统内置模型不可停用');
        }

        $newStatus = $model->status == 1 ? 0 : 1;
        $model->status = $newStatus;
        $model->save();

        $label = $newStatus == 1 ? '启用' : '停用';
        $this->log('切换模型状态', "{$label}内容模型: {$model->name}");

        return $this->success(['status' => $newStatus], "已{$label}");
    }

    /**
     * 获取模型版本历史
     */
    public function versions($id)
    {
        $versions = CmsModelVersion::where('model_id', $id)
            ->order('version', 'desc')
            ->select();

        // 附加创建者名称
        foreach ($versions as &$v) {
            if (!empty($v->created_by)) {
                $admin = \app\admin\model\Admin::find($v->created_by);
                $v['creator_name'] = $admin ? ($admin->real_name ?: $admin->username) : '';
            } else {
                $v['creator_name'] = '';
            }
            // 统计字段数
            $fields = $v->fields;
            $v['field_count'] = is_array($fields) ? count($fields) : (is_string($fields) ? count(json_decode($fields, true) ?: []) : 0);
        }

        return $this->success($versions);
    }

    /**
     * 导出模型
     */
    public function export($id)
    {
        try {
            $data = $this->builderService->exportModel((int)$id);
            return $this->success($data);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 导入模型
     */
    public function import()
    {
        $file = $this->request->file('model_file');
        if (!$file) {
            return $this->error('请上传模型文件');
        }

        $content = file_get_contents($file->getRealPath());
        $modelData = json_decode($content, true);

        if (!$modelData || empty($modelData['name']) || empty($modelData['fields'])) {
            return $this->error('无效的模型文件格式');
        }

        $userId = (int)session('admin.id');

        try {
            // 检查 slug 唯一性，冲突时自动追加后缀
            $slug = $modelData['slug'];
            $exists = CmsModel::where('slug', $slug)->find();
            if ($exists) {
                $slug .= '_' . date('Ymd');
            }
            $modelData['slug'] = $slug;

            $result = $this->builderService->createModel($modelData, $userId);
            $this->log('导入模型', '导入了内容模型: ' . $modelData['name']);
            return $this->success($result, '导入成功');
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
