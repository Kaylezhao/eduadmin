<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * 管理员模型
 */
class Admin extends Model
{
    use SoftDelete;

    public const SUPER_ADMIN_ROLE_CODE = 'super_admin';
    public const STATUS_ACTIVE = 1;
    public const STATUS_DISABLED = 0;

    protected $name = 'admin';
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = null;

    protected $hidden = ['password', 'delete_time'];

    protected $autoWriteTimestamp = true;

    // 字段类型转换
    protected $type = [
        'id' => 'integer',
        'dept_id' => 'integer',
        'status' => 'integer',
        'login_count' => 'integer',
        'last_login_time' => 'datetime',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    /**
     * 邮箱修改器 - 空字符串转 null，避免唯一索引冲突
     */
    public function setEmailAttr($value): ?string
    {
        return $value === '' ? null : $value;
    }

    /**
     * 手机号修改器 - 空字符串转 null
     */
    public function setPhoneAttr($value): ?string
    {
        return $value === '' ? null : $value;
    }

    /**
     * 密码修改器
     */
    public function setPasswordAttr($value): string
    {
        return password_hash($value, PASSWORD_DEFAULT);
    }

    /**
     * 验证密码
     */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    /**
     * 关联部门
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    /**
     * 关联角色
     */
    public function roles()
    {
        return $this->belongsToMany(AdminRole::class, 'admin_role_relation', 'role_id', 'admin_id');
    }

    /**
     * 获取管理员权限（单次JOIN查询替代N+1，带缓存）
     * 缓存键: admin_perms_{adminId}，TTL 300秒
     */
    public function getPermissions(): array
    {
        $cacheKey = 'admin_perms_' . $this->id;
        
        return \think\facade\Cache::remember($cacheKey, function () {
            return \think\facade\Db::name('admin_role_relation')->alias('arr')
                ->join('admin_role ar', 'arr.role_id = ar.id AND ar.status = 1')
                ->join('role_permission_relation arp', 'arp.role_id = ar.id')
                ->join('admin_permission ap', 'arp.permission_id = ap.id AND ap.status = 1')
                ->where('arr.admin_id', $this->id)
                ->column('DISTINCT ap.code');
        }, 300);
    }

    /**
     * 清除当前管理员的权限缓存
     */
    public function clearPermissionCache(): void
    {
        \think\facade\Cache::delete('admin_perms_' . $this->id);
    }

    /**
     * 批量清除指定角色下所有管理员的权限缓存
     */
    public static function clearPermissionCacheByRole(int $roleId): void
    {
        $adminIds = \think\facade\Db::name('admin_role_relation')
            ->where('role_id', $roleId)
            ->column('admin_id');
        foreach ($adminIds as $adminId) {
            \think\facade\Cache::delete('admin_perms_' . $adminId);
        }
    }

    /**
     * 是否为超级管理员（角色code为 super_admin）
     */
    public function isSuperAdmin(): bool
    {
        foreach ($this->roles as $role) {
            if ($role->code === self::SUPER_ADMIN_ROLE_CODE) {
                return true;
            }
        }
        return false;
    }

    /**
     * 账号是否激活
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * 检查是否有权限
     */
    public function hasPermission(string $code): bool
    {
        // 超级管理员拥有所有权限
        if ($this->isSuperAdmin()) {
            return true;
        }
        
        $permissions = $this->getPermissions();
        return in_array($code, $permissions);
    }

    /**
     * 更新登录信息
     */
    public function updateLoginInfo(string $ip): void
    {
        $this->last_login_time = date('Y-m-d H:i:s');
        $this->last_login_ip = $ip;
        $this->login_count = $this->login_count + 1;
        $this->save();
    }

    /**
     * 根据用户名查找
     */
    public static function findByUsername(string $username): ?self
    {
        return self::where('username', $username)->where('status', 1)->find();
    }

    /**
     * 搜索器：用户名
     */
    public function searchUsernameAttr($query, $value)
    {
        return $value ? $query->where('username', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：状态
     */
    public function searchStatusAttr($query, $value)
    {
        return $value !== '' ? $query->where('status', $value) : $query;
    }

    /**
     * 搜索器：部门ID
     */
    public function searchDeptIdAttr($query, $value)
    {
        return $value ? $query->where('dept_id', $value) : $query;
    }
}
