<?php
declare(strict_types=1);

namespace app\admin\service;

use think\facade\Db;

/**
 * 数据权限过滤服务 — 栏目级数据权限 + 部门级数据权限
 */
class DataScopeService
{
    /** 数据范围常量 — 与数据库 admin_role.data_scope 字段值保持一致 */
    const SCOPE_ALL = 1;          // 全部数据
    const SCOPE_DEPT = 2;         // 本部门
    const SCOPE_DEPT_AND_CHILD = 3; // 本部门及子部门
    const SCOPE_SELF = 4;         // 仅本人
    const SCOPE_CUSTOM = 5;       // 自定义部门

    /** @var array 缓存管理员角色 */
    private static $roleCache = [];

    /**
     * 获取管理员的角色ID列表（含缓存）
     */
    private function getAdminRoleIds($admin): array
    {
        $adminId = is_object($admin) ? $admin->id : (int)$admin;
        if (isset(self::$roleCache[$adminId])) {
            return self::$roleCache[$adminId];
        }
        $roleIds = Db::name('admin_role_relation')
            ->where('admin_id', $adminId)
            ->column('role_id');
        self::$roleCache[$adminId] = $roleIds ?: [];
        return self::$roleCache[$adminId];
    }

    /**
     * 判断是否为超级管理员
     */
    private function isSuperAdmin($admin): bool
    {
        $roleIds = $this->getAdminRoleIds($admin);
        return in_array(1, $roleIds);
    }

    /**
     * 获取管理员的数据权限范围级别
     * @param object|int $admin 管理员对象或ID
     */
    public function getDataScope($admin): int
    {
        if ($this->isSuperAdmin($admin)) {
            return self::SCOPE_ALL;
        }
        $roleIds = $this->getAdminRoleIds($admin);
        if (empty($roleIds)) return self::SCOPE_SELF;

        // 取角色中最宽松的权限范围
        $scopes = Db::name('admin_role')
            ->whereIn('id', $roleIds)
            ->column('data_scope');
        if (empty($scopes)) return self::SCOPE_SELF;

        return min($scopes); // 数字越小权限越大
    }

    /**
     * 获取管理员可见的部门ID列表
     * @return array 空数组=全部可见，[-1]=仅本人
     */
    public function getScopeDeptIds($admin): array
    {
        if ($this->isSuperAdmin($admin)) {
            return [];
        }

        $adminId = is_object($admin) ? $admin->id : (int)$admin;
        $deptId = is_object($admin) ? ($admin->dept_id ?? 0) : 
            Db::name('admin')->where('id', $adminId)->value('dept_id');

        if (!$deptId) return [-1];

        $scope = $this->getDataScope($admin);
        switch ($scope) {
            case self::SCOPE_ALL:
                return [];
            case self::SCOPE_DEPT:
                return [$deptId];
            case self::SCOPE_DEPT_AND_CHILD:
                $children = $this->getChildDeptIds($deptId);
                return array_merge([$deptId], $children);
            case self::SCOPE_CUSTOM:
                return $this->getCustomDeptIds($admin);
            case self::SCOPE_SELF:
            default:
                return [-1];
        }
    }

    /**
     * 递归获取子部门ID
     */
    private function getChildDeptIds(int $parentId): array
    {
        $ids = Db::name('department')
            ->where('parent_id', $parentId)
            ->where('status', 1)
            ->column('id');
        $result = $ids;
        foreach ($ids as $id) {
            $result = array_merge($result, $this->getChildDeptIds($id));
        }
        return $result;
    }

    /**
     * 获取管理员自定义部门ID列表
     * 取所有角色中 custom_dept_ids 的并集
     */
    private function getCustomDeptIds($admin): array
    {
        $roleIds = $this->getAdminRoleIds($admin);
        if (empty($roleIds)) return [-1];

        $customDeptStrs = Db::name('admin_role')
            ->whereIn('id', $roleIds)
            ->where('data_scope', self::SCOPE_CUSTOM)
            ->column('custom_dept_ids');

        if (empty($customDeptStrs)) return [-1];

        $allIds = [];
        foreach ($customDeptStrs as $str) {
            if (empty($str)) continue;
            $ids = array_map('intval', array_filter(explode(',', $str)));
            $allIds = array_merge($allIds, $ids);
        }

        return empty($allIds) ? [-1] : array_values(array_unique($allIds));
    }

    /**
     * 为查询添加数据权限过滤（部门+管理员级别）
     * @param object $query
     * @param object $admin
     * @param string $deptAlias 部门字段别名
     * @param string $adminAlias 管理员字段别名
     */
    public function applyScope($query, $admin, string $deptAlias = 'dept_id', string $adminAlias = 'admin_id'): object
    {
        if ($this->isSuperAdmin($admin)) {
            return $query;
        }

        $deptIds = $this->getScopeDeptIds($admin);
        if (empty($deptIds)) {
            return $query; // 全部可见
        }

        if ($deptIds === [-1]) {
            // 仅本人
            $adminId = is_object($admin) ? $admin->id : (int)$admin;
            return $query->where($adminAlias, $adminId);
        }

        return $query->whereIn($deptAlias, $deptIds);
    }

    /**
     * 为查询添加基于管理员ID的数据权限过滤
     */
    public function applyScopeByAdmin($query, $admin, string $adminAlias = 'admin_id'): object
    {
        if ($this->isSuperAdmin($admin)) {
            return $query;
        }

        $scope = $this->getDataScope($admin);
        if (in_array($scope, [self::SCOPE_ALL, self::SCOPE_DEPT, self::SCOPE_DEPT_AND_CHILD, self::SCOPE_CUSTOM])) {
            // 部门级别：通过 dept_id 过滤
            $deptIds = $this->getScopeDeptIds($admin);
            if (!empty($deptIds) && $deptIds !== [-1]) {
                return $query->whereIn('dept_id', $deptIds);
            }
            // 部门管理员看全部（或通过管理员ID关联）
            return $query;
        }

        // 仅本人
        $adminId = is_object($admin) ? $admin->id : (int)$admin;
        return $query->where($adminAlias, $adminId);
    }
    /**
     * 获取当前用户可见的栏目ID列表
     *
     * @param int $userId 用户ID
     * @param array $roleIds 用户所属角色ID列表
     * @return array 可见栏目ID数组，空数组表示全部可见（管理员）
     */
    public function getVisibleChannelIds(int $userId, array $roleIds): array
    {
        // 超级管理员角色ID=1，返回空数组表示全部可见
        if (in_array(1, $roleIds)) {
            return [];
        }

        // 查询角色绑定的栏目权限
        $allowedChannels = Db::name('admin_role_channel')
            ->whereIn('role_id', $roleIds)
            ->column('channel_id');

        // 去重
        return array_values(array_unique($allowedChannels));
    }

    /**
     * 为内容列表查询添加数据权限过滤
     *
     * @param object $query 查询构建器
     * @param int $userId
     * @param array $roleIds
     * @return object 修改后的查询构建器
     */
    public function applyContentScope(object $query, int $userId, array $roleIds): object
    {
        $channelIds = $this->getVisibleChannelIds($userId, $roleIds);

        // 空数组 = 管理员，不过滤
        if (empty($channelIds)) {
            return $query;
        }

        return $query->whereIn('channel_id', $channelIds);
    }

    /**
     * 检查用户是否有权访问指定内容
     */
    public function canAccessContent(int $userId, array $roleIds, int $contentId): bool
    {
        $channelIds = $this->getVisibleChannelIds($userId, $roleIds);
        if (empty($channelIds)) return true; // 管理员

        $channelId = Db::name('cms_content')
            ->where('id', $contentId)
            ->value('channel_id');

        return $channelId && in_array($channelId, $channelIds);
    }

    /**
     * 检查用户是否有权管理指定栏目
     */
    public function canAccessChannel(int $userId, array $roleIds, int $channelId): bool
    {
        $channelIds = $this->getVisibleChannelIds($userId, $roleIds);
        if (empty($channelIds)) return true;
        return in_array($channelId, $channelIds);
    }
}
