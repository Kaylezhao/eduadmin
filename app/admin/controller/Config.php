<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\SystemConfig;
use think\exception\ValidateException;

/**
 * 系统设置控制器
 */
class Config extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        return view('config/index');
    }

    /**
     * 配置列表数据 (API) — 分页版本
     */
    public function list()
    {
        [$page, $pageSize] = $this->getPageParams();
        
        $group = $this->request->param('group', '');
        $keyword = $this->request->param('keyword', '');

        $query = SystemConfig::order('sort', 'asc')->order('id', 'asc');

        if (!empty($group)) {
            // 支持逗号分隔的多分组查询（如 custom,contact,social,other）
            if (str_contains($group, ',')) {
                $groups = array_map('trim', explode(',', $group));
                $query->whereIn('group', $groups);
            } else {
                $query->where('group', $group);
            }
        }
        if (!empty($keyword)) {
            $query->whereLike('name|code', "%{$keyword}%");
        }

        $list = $query->paginate($pageSize, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 配置详情（支持按 ID 或 code 查询）
     */
    public function read($id)
    {
        // 数字按 ID 查，字符串按 code 查
        if (is_numeric($id)) {
            $config = SystemConfig::find((int)$id);
        } else {
            $config = SystemConfig::where('code', $id)->find();
        }
        if (!$config) {
            return $this->error('配置不存在');
        }

        return $this->success($config);
    }

    /**
     * 创建配置
     */
    public function save()
    {
        $data = $this->request->post();

        try {
            validate(\app\admin\validate\ConfigValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查配置标识是否已存在
        $exists = SystemConfig::where('code', $data['code'])->find();
        if ($exists) {
            return $this->error('配置标识已存在');
        }

        $config = SystemConfig::create($data);

        $this->log('创建配置', "创建了配置: {$data['name']}");

        return $this->success($config, '创建成功');
    }

    /**
     * 更新配置
     */
    public function update($id)
    {
        $config = SystemConfig::find($id);
        if (!$config) {
            return $this->error('配置不存在');
        }

        $data = $this->request->put();

        try {
            validate(\app\admin\validate\ConfigValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查配置标识是否已被其他配置使用
        if (isset($data['code']) && $data['code'] !== $config->code) {
            $exists = SystemConfig::where('code', $data['code'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('配置标识已存在');
            }
        }

        $config->save($data);

        $this->log('更新配置', "更新了配置: {$config->name}");

        return $this->success($config, '更新成功');
    }

    /**
     * 删除配置
     */
    public function delete($id)
    {
        $config = SystemConfig::find($id);
        if (!$config) {
            return $this->error('配置不存在');
        }

        // 系统配置不能删除
        if ($config->is_system) {
            return $this->error('系统配置不能删除');
        }

        $configName = $config->name;
        $config->delete();

        $this->log('删除配置', "删除了配置: {$configName}");

        return $this->success(null, '删除成功');
    }

    /**
     * 批量更新配置（不存在则插入）
     */
    public function batchUpdate()
    {
        $data  = $this->request->post('data', []);
        $group = $this->request->post('group', 'base');

        if (empty($data)) {
            return $this->error('没有要更新的数据');
        }

        foreach ($data as $code => $value) {
            $exists = SystemConfig::where('code', $code)->find();
            if ($exists) {
                $exists->save(['value' => $value, 'group' => $group]);
            } else {
                // 自动插入新配置项，使用前端传来的 group
                SystemConfig::create([
                    'group' => $group,
                    'name'  => $code,
                    'code'  => $code,
                    'type'  => 'text',
                    'value' => $value,
                    'sort'  => 0,
                ]);
            }
        }

        $this->log('批量更新配置', "批量更新了 " . count($data) . " 个配置项");

        return $this->success(null, '更新成功');
    }

    /**
     * 获取所有配置分组
     */
    public function groups()
    {
        $groups = SystemConfig::distinct(true)
            ->order('group', 'asc')
            ->column('group');

        return $this->success(array_values($groups));
    }

    /**
     * 按分组获取配置
     */
    public function getByGroup($group)
    {
        $list = SystemConfig::where('group', $group)
            ->order('sort', 'asc')
            ->column('value', 'code');

        return $this->success($list);
    }
}
