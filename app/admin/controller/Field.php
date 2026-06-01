<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\ModelField;

/**
 * 字段管理控制器
 */
class Field extends BaseController
{
    /**
     * 字段列表
     */
    public function index()
    {
        $modelId = (int)$this->request->param('model_id', 0);

        if ($modelId <= 0) {
            return $this->error('模型ID不能为空');
        }

        $list = ModelField::where('model_id', $modelId)
            ->order('sort', 'asc')
            ->select();

        return $this->success($list, '获取成功');
    }

    /**
     * 添加字段
     */
    public function save()
    {
        $data = $this->request->post();

        if (empty($data['field_name'])) {
            return $this->error('字段名称不能为空');
        }
        if (empty($data['field_label'])) {
            return $this->error('字段标题不能为空');
        }
        if (empty($data['field_type'])) {
            return $this->error('字段类型不能为空');
        }
        if (empty($data['model_id'])) {
            return $this->error('模型ID不能为空');
        }

        // 验证字段名称格式
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $data['field_name'])) {
            return $this->error('字段名称只能包含字母、数字和下划线，且必须以字母或下划线开头');
        }

        // 检查字段名是否已存在
        $exists = ModelField::where('model_id', $data['model_id'])
            ->where('field_name', $data['field_name'])
            ->find();
        if ($exists) {
            return $this->error('字段名称已存在');
        }

        // 设置默认值
        $data['is_required'] = !empty($data['is_required']) ? 1 : 0;
        $data['sort'] = isset($data['sort']) ? (int)$data['sort'] : 0;

        $field = ModelField::create($data);
        if (!$field) {
            return $this->error('添加字段失败');
        }

        $this->log('添加字段', "添加字段: {$data['field_label']} ({$data['field_name']}) 到模型: {$data['model_id']}");

        return $this->success($field, '添加成功');
    }

    /**
     * 更新字段
     */
    public function update()
    {
        $data = $this->request->post();
        $id = (int)$this->request->post('id', 0);

        if ($id <= 0) {
            return $this->error('字段ID不能为空');
        }

        $field = ModelField::find($id);
        if (!$field) {
            return $this->error('字段不存在');
        }

        // 验证字段名称
        if (!empty($data['field_name']) && $data['field_name'] !== $field->field_name) {
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $data['field_name'])) {
                return $this->error('字段名称只能包含字母、数字和下划线，且必须以字母或下划线开头');
            }

            $exists = ModelField::where('model_id', $field->model_id)
                ->where('field_name', $data['field_name'])
                ->where('id', '<>', $id)
                ->find();
            if ($exists) {
                return $this->error('字段名称已存在');
            }
        }

        // 设置默认值
        if (isset($data['is_required'])) {
            $data['is_required'] = $data['is_required'] ? 1 : 0;
        }
        if (isset($data['sort'])) {
            $data['sort'] = (int)$data['sort'];
        }

        $field->save($data);

        $this->log('更新字段', "更新字段: {$field->field_label} ({$field->field_name})");

        return $this->success($field, '更新成功');
    }

    /**
     * 删除字段
     */
    public function delete()
    {
        $id = (int)$this->request->param('id', 0);

        if ($id <= 0) {
            return $this->error('字段ID不能为空');
        }

        $field = ModelField::find($id);
        if (!$field) {
            return $this->error('字段不存在');
        }

        $field->delete();

        $this->log('删除字段', "删除字段: {$field->field_label} ({$field->field_name})");

        return $this->success(null, '删除成功');
    }

    /**
     * 获取单个字段详情
     */
    public function read()
    {
        $id = (int)$this->request->param('id', 0);

        if ($id <= 0) {
            return $this->error('字段ID不能为空');
        }

        $field = ModelField::find($id);
        if (!$field) {
            return $this->error('字段不存在');
        }

        return $this->success($field, '获取成功');
    }
}
