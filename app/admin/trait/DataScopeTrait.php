<?php
namespace app\admin\trait;

use app\admin\model\Admin;
use app\admin\service\DataScopeService;

/**
 * 数据权限过滤 Trait
 * 用于控制器中快速应用数据权限过滤
 */
trait DataScopeTrait
{
    /**
     * 获取数据权限服务
     */
    protected function dataScopeService(): DataScopeService
    {
        return new DataScopeService();
    }

    /**
     * 应用数据权限过滤到查询
     *
     * 适用于目标表有 dept_id 字段的场景
     *
     * @param \think\db\Query $query 查询对象
     * @param Admin|null $admin 管理员对象（可选，默认从当前请求获取）
     * @param string $deptAlias 部门ID字段名，默认 'dept_id'
     * @param string $adminAlias 管理员ID字段名，默认 'admin_id'
     * @return \think\db\Query
     */
    protected function applyDataScope($query, ?Admin $admin = null, string $deptAlias = 'dept_id', string $adminAlias = 'admin_id')
    {
        // 如果未传入管理员对象，尝试从属性或方法获取
        if ($admin === null) {
            $admin = $this->getAdmin();
        }

        if (!$admin) {
            return $query;
        }

        return $this->dataScopeService()->applyScope($query, $admin, $deptAlias, $adminAlias);
    }

    /**
     * 应用数据权限过滤（按管理员ID字段跨表过滤）
     *
     * 适用于目标表没有 dept_id 字段，但有 admin_id 字段的场景
     * 通过 admin 表的 dept_id 字段间接过滤
     *
     * @param \think\db\Query $query 查询对象
     * @param Admin|null $admin 管理员对象（可选，默认从当前请求获取）
     * @param string $adminAlias 管理员ID字段名，默认 'admin_id'
     * @return \think\db\Query
     */
    protected function applyDataScopeByAdmin($query, ?Admin $admin = null, string $adminAlias = 'admin_id')
    {
        // 如果未传入管理员对象，尝试从属性或方法获取
        if ($admin === null) {
            $admin = $this->getAdmin();
        }

        if (!$admin) {
            return $query;
        }

        return $this->dataScopeService()->applyScopeByAdmin($query, $admin, $adminAlias);
    }

    /**
     * 获取当前管理员的数据权限范围
     *
     * @param Admin|null $admin 管理员对象（可选，默认从当前请求获取）
     * @return int 数据权限范围常量
     */
    protected function getDataScope(?Admin $admin = null): int
    {
        // 如果未传入管理员对象，尝试从属性或方法获取
        if ($admin === null) {
            $admin = $this->getAdmin();
        }

        if (!$admin) {
            return DataScopeService::SCOPE_SELF;
        }

        return $this->dataScopeService()->getDataScope($admin);
    }

    /**
     * 获取当前管理员的数据权限范围内的部门ID列表
     *
     * @param Admin|null $admin 管理员对象（可选，默认从当前请求获取）
     * @return array 空数组表示全部数据权限，[-1]表示仅本人
     */
    protected function getScopeDeptIds(?Admin $admin = null): array
    {
        // 如果未传入管理员对象，尝试从属性或方法获取
        if ($admin === null) {
            $admin = $this->getAdmin();
        }

        if (!$admin) {
            return [-1];
        }

        return $this->dataScopeService()->getScopeDeptIds($admin);
    }

    /**
     * 获取管理员对象
     * 子类可以通过重写此方法来提供管理员对象
     *
     * @return Admin|null
     */
    protected function getAdmin(): ?Admin
    {
        // 尝试从属性获取（Controller 中常见的模式）
        if (isset($this->admin) && $this->admin instanceof Admin) {
            return $this->admin;
        }

        // 尝试从 Request 中获取（如果中间件已注入）
        if (method_exists($this, 'request')) {
            $admin = $this->request->admin ?? null;
            if ($admin instanceof Admin) {
                return $admin;
            }
        }

        return null;
    }
}
