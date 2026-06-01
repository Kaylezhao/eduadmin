<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\AdminRole;
use app\admin\model\AdminPermission;
use think\exception\ValidateException;
use think\facade\Db;

/**
 * 角色管理控制器
 */
class Role extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        return view('role/index');
    }

    /**
     * 角色列表数据 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $keyword   = $this->request->param('keyword', '');
        $status    = $this->request->param('status', '');
        $dataScope = $this->request->param('data_scope', '');
        $deptId    = $this->request->param('dept_id', '');
        
        $query = AdminRole::order('sort', 'asc')->order('id', 'asc');
        
        if (!empty($keyword)) {
            $query->whereLike('name|description', "%{$keyword}%");
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }
        if ($dataScope !== '') {
            $query->where('data_scope', (int)$dataScope);
        }
        // dept_id 筛选：通过数据权限中的自定义部门匹配，或后续扩展
        if ($deptId !== '') {
            $query->where(function($q) use ($deptId) {
                $q->where('data_scope', 1) // 全部数据的角色也显示
                  ->whereOr('custom_dept_ids', 'like', '%"' . (int)$deptId . '"%')
                  ->whereOr('custom_dept_ids', 'like', '%' . (int)$deptId . ',%')
                  ->whereOr('custom_dept_ids', 'like', '%,' . (int)$deptId . ',%');
            });
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        // 批量获取每个角色的成员数（避免N+1）
        $roleIds = array_column($list->items(), 'id');
        $memberCounts = [];
        if (!empty($roleIds)) {
            $memberCounts = \think\facade\Db::name('admin_role_relation')
                ->whereIn('role_id', $roleIds)
                ->field('role_id, COUNT(*) as count')
                ->group('role_id')
                ->select()
                ->column('count', 'role_id');
        }

        // 注入成员数到每个角色
        foreach ($list->items() as &$role) {
            $role['member_count'] = (int)($memberCounts[$role['id']] ?? 0);
        }

        return $this->paginate($list);
    }

    /**
     * 角色详情
     */
    public function read($id)
    {
        $role = AdminRole::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }

        // 获取角色权限
        $role->permissions = $role->permissions()->column('permission_id');
        
        // 获取数据权限信息
        $role->data_scope = (int)$role->data_scope;
        $role->custom_dept_ids = $role->custom_dept_ids;

        return $this->success($role);
    }

    /**
     * 创建角色
     */
    public function save()
    {
        $data = $this->request->post();

        try {
            validate(\app\admin\validate\RoleValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $role = AdminRole::create($data);

        // 记录日志
        $this->log('创建角色', "创建了角色: {$data['name']}");

        return $this->success($role, '创建成功');
    }

    /**
     * 更新角色
     */
    public function update($id)
    {
        $role = AdminRole::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }

        // 不能修改超级管理员
        if ($role->code === 'super_admin') {
            return $this->error('不能修改超级管理员角色');
        }

        $data = $this->request->put();

        try {
            validate(\app\admin\validate\RoleValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $role->save($data);

        // 记录日志
        $this->log('更新角色', "更新了角色: {$role->name}");

        return $this->success($role, '更新成功');
    }

    /**
     * 删除角色
     */
    public function delete($id)
    {
        $role = AdminRole::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }

        // 不能删除超级管理员
        if ($role->code === 'super_admin') {
            return $this->error('不能删除超级管理员角色');
        }

        // 检查是否有用户使用该角色（通过 admin_role_relation 表查询）
        $userCount = \think\facade\Db::name('admin_role_relation')->where('role_id', $id)->count();
        if ($userCount > 0) {
            return $this->error('该角色下有用户，不能删除');
        }

        $roleName = $role->name;
        
        // 事务保护：删除角色 + 清除权限关联
        Db::transaction(function () use ($role, $id) {
            $role->delete();
            \app\admin\model\AdminRolePermission::where('role_id', $id)->delete();
        });

        // 清除该角色下所有管理员的权限缓存
        \app\admin\model\Admin::clearPermissionCacheByRole((int)$id);

        // 记录日志
        $this->log('删除角色', "删除了角色: {$roleName}");

        return $this->success(null, '删除成功');
    }

    /**
     * 获取角色权限
     */
    public function getPermissions($id)
    {
        $role = AdminRole::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }

        $permissions = $role->permissions()->column('permission_id');

        return $this->success($permissions);
    }

    /**
     * 设置角色权限
     */
    public function setPermissions($id)
    {
        $role = AdminRole::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }

        $permissionIds = $this->request->post('permission_ids', []);

        // 事务保护：清除旧权限 + 写入新权限
        Db::transaction(function () use ($id, $permissionIds) {
            \app\admin\model\AdminRolePermission::where('role_id', $id)->delete();

            if (!empty($permissionIds)) {
                $data = [];
                foreach ($permissionIds as $permissionId) {
                    $data[] = [
                        'role_id' => $id,
                        'permission_id' => $permissionId,
                    ];
                }
                \app\admin\model\AdminRolePermission::insertAll($data);
            }
        });

        // 清除该角色下所有管理员的权限缓存
        \app\admin\model\Admin::clearPermissionCacheByRole((int)$id);

        // 记录日志
        $this->log('设置角色权限', "设置了角色权限: {$role->name}");

        return $this->success(null, '设置成功');
    }
}
