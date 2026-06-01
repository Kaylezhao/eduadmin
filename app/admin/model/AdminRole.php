<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 角色模型
 */
class AdminRole extends Model
{
    protected $name = 'admin_role';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id' => 'integer',
        'data_scope' => 'integer',
        'status' => 'integer',
        'sort' => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    /**
     * 自定义部门ID修改器 - 数组转逗号分隔字符串
     */
    public function setCustomDeptIdsAttr($value): ?string
    {
        if (is_array($value)) {
            return implode(',', array_filter(array_map('intval', $value)));
        }
        return $value;
    }

    /**
     * 自定义部门ID获取器 - 逗号分隔字符串转数组
     */
    public function getCustomDeptIdsAttr($value): array
    {
        if (empty($value)) {
            return [];
        }
        return array_map('intval', explode(',', $value));
    }

    /**
     * 关联管理员
     */
    public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_role_relation', 'admin_id', 'role_id');
    }

    /**
     * 关联权限
     */
    public function permissions()
    {
        return $this->belongsToMany(AdminPermission::class, 'role_permission_relation', 'role_id', 'permission_id');
    }

    /**
     * 设置权限
     */
    public function setPermissions(array $permissionIds): void
    {
        $this->permissions()->detach();
        if (!empty($permissionIds)) {
            $this->permissions()->attach($permissionIds);
        }
    }

    /**
     * 搜索器：角色名称
     */
    public function searchNameAttr($query, $value)
    {
        return $value ? $query->where('name', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：状态
     */
    public function searchStatusAttr($query, $value)
    {
        return $value !== '' ? $query->where('status', $value) : $query;
    }
}
