<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Admin as AdminModel;
use app\admin\model\AdminRole;
use app\admin\model\Department;
use think\exception\ValidateException;

/**
 * 管理员控制器
 */
class Admin extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        $roles = AdminRole::field('id, name')->where('status', 1)->select();
        $departments = Department::field('id, name')->where('status', 1)->select();
        return view('admin/index', [
            'roles' => $roles,
            'departments' => $departments
        ]);
    }

    /**
     * 列表数据 (API)
     */
    public function list()
    {
        [$page, $pageSize] = $this->getPageParams();
        
        $query = AdminModel::withSearch(['username', 'status', 'dept_id'], $this->getSearchParams())
            ->with(['department', 'roles'])
            ->order('id', 'desc');
        
        // 应用数据权限过滤
        $this->applyDataScope($query, 'dept_id', 'id');
        
        $list = $query->paginate($pageSize, false, ['page' => $page]);
        
        return $this->paginate($list);
    }

    /**
     * 详情
     */
    public function read($id)
    {
        $admin = AdminModel::with('roles')->find($id);
        
        if (!$admin) {
            return $this->error('管理员不存在');
        }
        
        $data = $admin->toArray();
        $data['role_ids'] = $admin->roles->column('id');
        
        return $this->success($data);
    }

    /**
     * 创建
     */
    public function save()
    {
        $data = $this->request->post();
        
        // 空值处理
        if (isset($data['email']) && $data['email'] === '') {
            unset($data['email']);
        }
        if (isset($data['phone']) && $data['phone'] === '') {
            unset($data['phone']);
        }
        if (isset($data['dept_id']) && (empty($data['dept_id']) || $data['dept_id'] == 0)) {
            $data['dept_id'] = null;
        }
        
        // 验证
        $this->validate($data, [
            'username|用户名' => 'require|min:3|max:20|unique:admin',
            'password|密码' => 'require|min:6|max:32',
            'nickname|昵称' => 'max:50',
            'email|邮箱' => 'email|unique:admin',
            'phone|手机号' => 'mobile',
            'dept_id|部门' => 'integer',
            'role_ids|角色' => 'array',
        ]);
        
        // 创建管理员
        $admin = AdminModel::create($data);
        
        // 关联角色
        if (!empty($data['role_ids'])) {
            $admin->roles()->attach($data['role_ids']);
        }
        
        // 清除权限缓存
        $admin->clearPermissionCache();
        
        $this->log('创建管理员', "创建管理员账号{$data['username']}(ID:{$admin->id})");
        
        return $this->success($admin, '创建成功');
    }

    /**
     * 更新
     */
    public function update($id)
    {
        $admin = AdminModel::find($id);
        
        if (!$admin) {
            return $this->error('管理员不存在');
        }
        
        // 不能修改超级管理员
        if ($admin->id === 1 && $this->getAdminId() !== 1) {
            return $this->error('无权修改超级管理员');
        }
        
        $data = $this->request->put();
        
        // 空值处理
        if (isset($data['email']) && $data['email'] === '') {
            unset($data['email']);
        }
        if (isset($data['phone']) && $data['phone'] === '') {
            unset($data['phone']);
        }
        // dept_id 为 0 或空字符串时置为 null
        if (isset($data['dept_id']) && (empty($data['dept_id']) || $data['dept_id'] == 0)) {
            $data['dept_id'] = null;
        }
        
        // 验证
        $validateData = [
            'nickname|昵称' => 'max:50',
            'email|邮箱' => 'email|unique:admin,email,' . $id,
            'phone|手机号' => 'mobile',
            'dept_id|部门' => 'integer',
            'role_ids|角色' => 'array',
        ];
        
        // 允许修改密码
        if (!empty($data['password'])) {
            $validateData['password|密码'] = 'min:6|max:32';
        }
        
        $this->validate($data, $validateData);
        
        // 更新
        $admin->save($data);
        
        // 更新角色关联
        if (isset($data['role_ids'])) {
            $admin->roles()->detach();
            if (!empty($data['role_ids'])) {
                $admin->roles()->attach($data['role_ids']);
            }
        }
        
        // 清除权限缓存
        $admin->clearPermissionCache();
        
        $this->log('更新管理员', "更新管理员账号{$admin->username}(ID:{$id})");
        
        return $this->success($admin, '更新成功');
    }

    /**
     * 删除
     */
    public function delete($id)
    {
        $admin = AdminModel::find($id);
        
        if (!$admin) {
            return $this->error('管理员不存在');
        }
        
        // 不能删除超级管理员和自己
        if ($admin->id === 1) {
            return $this->error('不能删除超级管理员');
        }
        
        if ($admin->id === $this->getAdminId()) {
            return $this->error('不能删除自己');
        }
        
        $admin->delete();
        
        $this->log('删除管理员', "删除管理员账号{$admin->username}(ID:{$id})");
        
        return $this->success(null, '删除成功');
    }

    /**
     * 修改状态
     */
    public function changeStatus($id)
    {
        try {
            $admin = AdminModel::find($id);
            
            if (!$admin) {
                return $this->error('管理员不存在');
            }
            
            // 不能禁用超级管理员和自己
            if ($admin->id === 1) {
                return $this->error('不能修改超级管理员状态');
            }
            
            if ($admin->id === $this->getAdminId()) {
                return $this->error('不能修改自己的状态');
            }
            
            $status = $this->request->post('status', 0);
            $admin->status = $status;
            $admin->save();
            
            $statusText = $status == 1 ? '启用' : '禁用';
            $this->log('修改管理员状态', "{$statusText}管理员账号{$admin->username}(ID:{$id})");
            
            return $this->success(null, '状态修改成功');
        } catch (\Throwable $e) {
            return $this->error('状态修改失败: ' . $e->getMessage(), 500);
        }
    }
}
