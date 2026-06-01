<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\Admin as AdminModel;
use app\admin\model\AdminRole;
use app\common\BaseService;

/**
 * 管理员服务
 * 
 * 封装管理员CRUD、角色分配、状态管理等业务逻辑
 */
class AdminService extends BaseService
{
    /**
     * 创建管理员（含角色关联，事务保护）
     */
    public function create(array $data): AdminModel
    {
        return $this->transaction(function () use ($data) {
            $admin = AdminModel::create($data);
            if (!empty($data['role_ids'])) {
                $admin->roles()->attach($data['role_ids']);
            }
            return $admin;
        });
    }

    /**
     * 更新管理员（含角色关联，事务保护）
     */
    public function update(AdminModel $admin, array $data): AdminModel
    {
        $this->transaction(function () use ($admin, $data) {
            $admin->save($data);
            if (isset($data['role_ids'])) {
                $admin->roles()->detach();
                if (!empty($data['role_ids'])) {
                    $admin->roles()->attach($data['role_ids']);
                }
            }
        });

        return $admin;
    }

    /**
     * 删除管理员
     */
    public function delete(AdminModel $admin): void
    {
        $admin->delete();
    }

    /**
     * 修改管理员状态
     */
    public function changeStatus(AdminModel $admin, int $status): void
    {
        $admin->status = $status;
        $admin->save();
    }

    /**
     * 获取角色和部门下拉数据（用于表单）
     */
    public function getFormData(): array
    {
        return [
            'roles' => AdminRole::field('id, name')->where('status', 1)->select(),
            'departments' => \app\admin\model\Department::field('id, name')->where('status', 1)->select(),
        ];
    }

    /**
     * 获取管理员详情（含角色IDs）
     */
    public function getDetail(int $id): ?array
    {
        $admin = AdminModel::with('roles')->find($id);
        if (!$admin) {
            return null;
        }

        $data = $admin->toArray();
        $data['role_ids'] = $admin->roles->column('id');
        return $data;
    }
}
