<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\Admin;
use app\admin\model\AdminPermission;
use app\common\BaseService;
use think\facade\Cache;

/**
 * 权限校验服务
 * 
 * 负责将请求路径映射到权限 code，判断当前用户是否有权访问
 */
class PermissionService extends BaseService
{
    /**
     * 路由到权限code的映射表
     * 格式: '请求方法:路由path' => '权限code'
     * 
     * 只需配置需要权限控制的接口，页面路由(GET)通常不需要细粒度控制
     */
    protected array $routePermissionMap = [
        // -- 文章管理 --
        'POST:article'              => 'content.article.add',
        'PUT:article/{id}'          => 'content.article.edit',
        'DELETE:article/{id}'       => 'content.article.delete',
        'POST:article/batch-delete' => 'content.article.delete',
        'PUT:article/{id}/status'   => 'content.article.publish',

        // -- 栏目管理 --
        'POST:category'              => 'content.category.add',
        'PUT:category/{id}'          => 'content.category.edit',
        'DELETE:category/{id}'       => 'content.category.delete',

        // -- 单页管理 --
        'POST:page'              => 'content.page.edit',
        'PUT:page/{id}'          => 'content.page.edit',
        'DELETE:page/{id}'       => 'content.page.edit',

        // -- 内容模型 --
        'POST:model'              => 'content.model.add',
        'PUT:model/{id}'          => 'content.model.edit',
        'DELETE:model/{id}'       => 'content.model.delete',
        'POST:model/{id}/field'   => 'content.model.edit',
        'PUT:model/field/{id}'    => 'content.model.edit',
        'DELETE:model/field/{id}' => 'content.model.delete',

        // -- 模型内容(通用) --
        'POST:model/{modelId}/content'              => 'content.article.add',
        'PUT:model/{modelId}/content/{id}'          => 'content.article.edit',
        'DELETE:model/{modelId}/content/{id}'       => 'content.article.delete',
        'POST:model/{modelId}/content-batch-delete' => 'content.article.delete',

        // -- 附件管理 --
        'POST:attachment/upload'     => 'media.attachment.upload',
        'POST:attachment/batch-delete' => 'media.attachment.delete',
        'DELETE:attachment/{id}'     => 'media.attachment.delete',
        'PUT:attachment/{id}'        => 'media.attachment.upload',

        // -- 广告管理 --
        'POST:ad'              => 'ad.list.add',
        'PUT:ad/{id}'          => 'ad.list.edit',
        'DELETE:ad/{id}'       => 'ad.list.delete',

        // -- 广告位管理 --
        'POST:ad-position'              => 'ad.position.add',
        'PUT:ad-position/{id}'          => 'ad.position.edit',
        'DELETE:ad-position/{id}'       => 'ad.position.delete',

        // -- 评论管理 --
        'PUT:comment/{id}'              => 'interaction.comment.audit',
        'DELETE:comment/{id}'           => 'interaction.comment.delete',
        'POST:comment/batch-delete'     => 'interaction.comment.delete',

        // -- 部门管理 --
        'POST:department'              => 'system.department.add',
        'PUT:department/{id}'          => 'system.department.edit',
        'DELETE:department/{id}'       => 'system.department.delete',

        // -- 人员管理 --
        'POST:admin'              => 'system.admin.add',
        'PUT:admin/{id}'          => 'system.admin.edit',
        'DELETE:admin/{id}'       => 'system.admin.delete',

        // -- 角色管理 --
        'POST:role'                    => 'system.role.add',
        'PUT:role/{id}'                => 'system.role.edit',
        'DELETE:role/{id}'             => 'system.role.delete',
        'POST:role/{id}/permissions'   => 'system.role.permission',

        // -- 权限管理 --
        'POST:permission'              => 'system.permission.add',
        'PUT:permission/{id}'          => 'system.permission.edit',
        'DELETE:permission/{id}'       => 'system.permission.delete',

        // -- 系统配置 --
        'POST:config'              => 'config.system.edit',
        'PUT:config/{id}'          => 'config.system.edit',

        // -- 操作日志 --
        'DELETE:log/{id}'             => 'config.log.delete',
        'POST:log/batch-delete'       => 'config.log.delete',

        // -- 数据备份 --
        'POST:backup/create'          => 'config.backup.create',
        'POST:backup/restore/{id}'    => 'config.backup.restore',
        'DELETE:backup/{id}'          => 'config.backup.delete',

        // -- 多语言 --
        'POST:language'              => 'config.language.add',
        'PUT:language/{id}'          => 'config.language.edit',
        'DELETE:language/{id}'       => 'config.language.delete',
    ];

    /**
     * 不需要权限校验的路由（登录后即可访问）
     * 格式: '请求方法:路由path'
     */
    protected array $publicRoutes = [
        'GET:/',
        'GET:index',
        'GET:dashboard',
        'GET:dashboard/index',
        'GET:dashboard/stats',
        'GET:dashboard/latest',
        'GET:dashboard/pending',
        'GET:dashboard/system',
        'GET:dashboard/trend',
        'GET:profile',
        'GET:account-settings',
        'GET:user/info',
        'GET:auth/info',
        'POST:user/profile',
        'POST:user/password',
        'POST:upload',
        'POST:batch-upload',
    ];

    /**
     * 检查是否为公开路由（登录即可访问）
     * 
     * 只检查精确匹配的公开路由白名单，不再对 GET 请求统一放行。
     * GET 数据 API 的权限校验由 checkPermission() 中 routePermissionMap 控制。
     */
    public function isPublicRoute(string $method, string $path): bool
    {
        $key = strtoupper($method) . ':' . $path;
        
        return in_array($key, $this->publicRoutes);
    }

    /**
     * 获取路由对应的权限code
     * 
     * 将实际请求路径中的参数替换为占位符，然后在映射表中查找
     */
    public function getRequiredPermission(string $method, string $path): ?string
    {
        // 将路径中的数字参数替换为 {id}
        $normalizedPath = preg_replace('#/\d+#', '/{id}', $path);
        
        // 对于 model/{modelId}/content 类型的路径
        $normalizedPath = preg_replace('#/model/\d+/content#', '/model/{modelId}/content', $normalizedPath);
        $normalizedPath = preg_replace('#/model/\d+/content-batch-delete#', '/model/{modelId}/content-batch-delete', $normalizedPath);

        $key = strtoupper($method) . ':' . $normalizedPath;
        
        return $this->routePermissionMap[$key] ?? null;
    }

    /**
     * 检查管理员是否有权限访问指定路由
     * 
     * @param Admin $admin 管理员模型（已关联roles）
     * @param string $method 请求方法
     * @param string $path 请求路径（pathinfo，不含 admin/ 前缀）
     * @return bool
     */
    public function checkPermission(Admin $admin, string $method, string $path): bool
    {
        // 1. 超级管理员跳过所有权限检查
        if ($this->isSuperAdmin($admin)) {
            return true;
        }

        // 2. 公开路由直接通过
        if ($this->isPublicRoute($method, $path)) {
            return true;
        }

        // 3. 获取需要的权限code
        $requiredCode = $this->getRequiredPermission($method, $path);
        if ($requiredCode === null) {
            // 未映射的 GET 请求：可能是页面路由或未列入映射表的数据 API
            // 暂时放行，待 routePermissionMap 完善后收紧
            if (strtoupper($method) === 'GET') {
                return true;
            }
            // 未映射的写操作（POST/PUT/DELETE）：默认拒绝，安全优先
            \think\facade\Log::warning(
                "[Security] Unmapped write operation blocked: {$method}:{$path} admin#{$admin->id}"
            );
            return false;
        }

        // 4. 检查用户是否拥有该权限
        return $admin->hasPermission($requiredCode);
    }

    /**
     * 判断是否为超级管理员（委托给 Admin 模型）
     */
    protected function isSuperAdmin(Admin $admin): bool
    {
        return $admin->isSuperAdmin();
    }

    /**
     * 获取管理员的菜单树（用于 Auth/info 接口）
     * 
     * @return array 菜单树（仅包含 type=1 的权限节点）
     */
    public function getMenuTree(Admin $admin): array
    {
        $isSuperAdmin = $this->isSuperAdmin($admin);

        if ($isSuperAdmin) {
            // 超级管理员：返回所有启用的菜单权限
            return AdminPermission::where('status', 1)
                ->where('type', 1)
                ->order('sort', 'asc')
                ->order('id', 'asc')
                ->select()
                ->toArray();
        }

        // 非超管：只返回有权限的菜单
        $permissionCodes = $admin->getPermissions();
        if (empty($permissionCodes)) {
            return [];
        }

        // 查找所有 type=1 的菜单节点
        $allMenus = AdminPermission::where('status', 1)
            ->where('type', 1)
            ->order('sort', 'asc')
            ->order('id', 'asc')
            ->select()
            ->toArray();

        // 如果有某个子菜单的权限，其父级菜单也应该显示
        $allowedCodes = array_flip($permissionCodes);
        $visibleIds = [];
        
        foreach ($allMenus as $menu) {
            if (isset($allowedCodes[$menu['code']])) {
                // 添加自身及所有父级
                $this->addWithParents($allMenus, $menu, $visibleIds);
            }
        }

        if (empty($visibleIds)) {
            return [];
        }

        return array_values(array_filter($allMenus, function ($menu) use ($visibleIds) {
            return in_array($menu['id'], $visibleIds);
        }));
    }

    /**
     * 获取管理员的按钮级权限code列表（用于前端按钮显示控制）
     */
    public function getButtonPermissions(Admin $admin): array
    {
        if ($this->isSuperAdmin($admin)) {
            // 超管拥有所有按钮权限
            return AdminPermission::where('status', 1)
                ->where('type', 2)
                ->column('code');
        }

        $allCodes = $admin->getPermissions();
        // 只返回 type=2 的按钮权限code
        $buttonCodes = AdminPermission::where('status', 1)
            ->where('type', 2)
            ->whereIn('code', $allCodes)
            ->column('code');

        return $buttonCodes;
    }

    /**
     * 递归添加自身及所有父级ID
     */
    protected function addWithParents(array $allMenus, array $menu, array &$visibleIds): void
    {
        if (in_array($menu['id'], $visibleIds)) {
            return;
        }
        $visibleIds[] = $menu['id'];

        if ($menu['parent_id'] > 0) {
            foreach ($allMenus as $parent) {
                if ($parent['id'] == $menu['parent_id']) {
                    $this->addWithParents($allMenus, $parent, $visibleIds);
                    break;
                }
            }
        }
    }
}
