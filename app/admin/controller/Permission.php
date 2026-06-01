<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\AdminPermission;
use app\admin\model\AdminRolePermission;
use think\exception\ValidateException;
use think\facade\Db;

/**
 * 权限管理控制器
 */
class Permission extends BaseController
{
    /**
     * 权限树需要展示所有数据，增大最大分页限制
     */
    protected int $maxPageSize = 2000;
    /**
     * 列表页面
     */
    public function index()
    {
        return view('permission/index');
    }

    /**
     * 权限列表数据 (API) — 分页版本
     */
    public function list()
    {
        [$page, $pageSize] = $this->getPageParams();
        
        $type = $this->request->param('type', '');
        $keyword = $this->request->param('keyword', '');

        $query = AdminPermission::order('sort', 'asc')->order('id', 'asc');

        if (!empty($type)) {
            $query->where('type', $type);
        }
        if (!empty($keyword)) {
            $query->whereLike('name|code', "%{$keyword}%");
        }

        $list = $query->paginate($pageSize, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 权限树 — 使用公共 tree() 函数，含角色使用数量
     * @param string type  可选过滤类型: 1=菜单 2=按钮 3=接口
     * @param string keyword 可选搜索关键词
     * @param string flat  可选: 1=返回平铺列表(含role_count) 默认返回树结构
     */
    public function tree()
    {
        $type = $this->request->param('type', '');
        $keyword = $this->request->param('keyword', '');
        $flat = $this->request->param('flat', '0') === '1';

        $query = AdminPermission::order('sort', 'asc')->order('id', 'asc');

        if (!empty($type)) {
            $query->where('type', (int)$type);
        }
        if (!empty($keyword)) {
            $query->whereLike('name|code', "%{$keyword}%");
        }

        $list = $query->select()->toArray();

        // 批量查询每个权限被多少个角色使用
        $permIds = array_column($list, 'id');
        $roleCounts = [];
        if (!empty($permIds)) {
            $roleCounts = \think\facade\Db::name('role_permission_relation')
                ->whereIn('permission_id', $permIds)
                ->field('permission_id, COUNT(*) as count')
                ->group('permission_id')
                ->select()
                ->column('count', 'permission_id');
        }

        // 注入角色数到每个权限节点
        foreach ($list as &$item) {
            $item['role_count'] = (int)($roleCounts[$item['id']] ?? 0);
        }

        // flat模式直接返回平铺列表
        if ($flat) {
            return $this->success($list);
        }

        $tree = tree($list, 'id', 'parent_id', 'children', 0);

        return $this->success($tree);
    }

    /**
     * 权限详情
     */
    public function read($id)
    {
        $permission = AdminPermission::find($id);
        if (!$permission) {
            return $this->error('权限不存在');
        }

        return $this->success($permission);
    }

    /**
     * 创建权限
     */
    public function save()
    {
        $data = $this->request->post();

        try {
            validate(\app\admin\validate\PermissionValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $permission = AdminPermission::create($data);

        $this->log('创建权限', "创建了权限: {$data['name']}");

        return $this->success($permission, '创建成功');
    }

    /**
     * 更新权限
     */
    public function update($id)
    {
        $permission = AdminPermission::find($id);
        if (!$permission) {
            return $this->error('权限不存在');
        }

        $data = $this->request->put();

        try {
            validate(\app\admin\validate\PermissionValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $permission->save($data);

        $this->log('更新权限', "更新了权限: {$permission->name}");

        return $this->success($permission, '更新成功');
    }

    /**
     * 删除权限 — 事务保护
     */
    public function delete($id)
    {
        $permission = AdminPermission::find($id);
        if (!$permission) {
            return $this->error('权限不存在');
        }

        // 检查是否有子权限
        $childCount = AdminPermission::where('parent_id', $id)->count();
        if ($childCount > 0) {
            return $this->error('该权限下有子权限，不能删除');
        }

        $permissionName = $permission->name;

        // 事务前获取关联角色ID，用于事后清除缓存
        $affectedRoleIds = AdminRolePermission::where('permission_id', $id)->column('role_id');

        Db::transaction(function () use ($permission, $id) {
            $permission->delete();
            AdminRolePermission::where('permission_id', $id)->delete();
        });

        // 清除所有关联角色的管理员权限缓存
        foreach ($affectedRoleIds as $roleId) {
            \app\admin\model\Admin::clearPermissionCacheByRole((int)$roleId);
        }

        $this->log('删除权限', "删除了权限: {$permissionName}");

        return $this->success(null, '删除成功');
    }
}
