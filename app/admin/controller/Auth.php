<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\service\AuthService;
use app\admin\service\PermissionService;
use app\admin\model\AdminLog;
use think\exception\ValidateException;
use think\captcha\facade\Captcha;

/**
 * 认证控制器
 */
class Auth extends BaseController
{
    protected AuthService $authService;

    protected function initialize()
    {
        parent::initialize();
        $this->authService = app(AuthService::class);
    }

    /**
     * 登录
     */
    public function login()
    {
        try {
            $data = $this->request->post();
            
            // 验证数据
            $this->validate($data, [
                'username|用户名' => 'require|min:5|max:20',
                'password|密码' => 'require|min:5|max:32',
            ]);

            // 验证验证码
            if (empty($data['captcha']) || !captcha_check($data['captcha'])) {
                return $this->error('验证码错误');
            }

            // 执行登录
            $result = $this->authService->login(
                $data['username'],
                $data['password'],
                $this->request->ip()
            );

            // 记录登录日志
            $this->recordLoginLog($result['admin']['id'], $result['admin']['username']);

            // 设置 httpOnly Cookie（JWT Token，防 XSS 窃取）
            $expire = $result['expire'] ?? 28800; // 默认8小时
            $cookieOptions = [
                'expire' => time() + $expire,
                'path' => '/',
                'domain' => '',
                'secure' => false,
                'httponly' => true,   // 防止 XSS 读取
                'samesite' => 'Lax' // 防止 CSRF
            ];

            // 生成 CSRF Token 并设置可读 Cookie
            $csrfToken = bin2hex(random_bytes(32));
            $csrfCookieOptions = [
                'expire' => time() + $expire,
                'path' => '/',
                'domain' => '',
                'secure' => false,
                'httponly' => false,  // 前端需要读取此 Cookie
                'samesite' => 'Lax'
            ];

            $response = $this->success($result, '登录成功');
            $response->cookie('admin_token', $result['token'], $cookieOptions);
            $response->cookie('csrf_token', $csrfToken, $csrfCookieOptions);

            return $response;
        } catch (ValidateException $e) {
            // 验证失败统一返回用户名或密码错误
            return $this->error('用户名或密码错误');
        }
    }

    /**
     * 登出
     */
    public function logout()
    {
        $token = $this->request->header('Authorization');
        $adminId = 0;
        $username = '';
        
        if (!$token) {
            $token = cookie('admin_token');
        }
        if ($token) {
            $token = str_replace('Bearer ', '', $token);
            // 获取用户信息用于记录日志
            $admin = $this->authService->verifyToken($token);
            if ($admin) {
                $adminId = $admin->id;
                $username = $admin->username;
            }
            $this->authService->logout($token);
        }
        
        // 记录登出日志
        $this->recordLogoutLog($adminId, $username);
        
        // 清除 Cookie
        $response = $this->success(null, '登出成功');
        $clearOptions = [
            'expire' => time() - 3600,
            'path' => '/',
            'domain' => '',
            'secure' => false,
            'httponly' => true
        ];
        $response->cookie('admin_token', '', $clearOptions);
        // 同时清除 CSRF Token Cookie
        $clearOptions['httponly'] = false;
        $response->cookie('csrf_token', '', $clearOptions);
        
        return $response;
    }

    /**
     * 刷新Token
     */
    public function refresh()
    {
        $token = $this->request->header('Authorization');
        if (!$token) {
            throw new ValidateException('Token不能为空');
        }
        
        $token = str_replace('Bearer ', '', $token);
        $newToken = $this->authService->refreshToken($token);
        
        return $this->success([
            'token' => $newToken,
            'expire' => 7200,
        ], '刷新成功');
    }

    /**
     * 获取验证码
     */
    public function captcha()
    {
        return Captcha::create();
    }

    /**
     * 获取当前用户信息（含菜单和按钮权限）
     */
    public function info()
    {
        $admin = $this->getAdminFromToken();
        if (!$admin) {
            return $this->error('请先登录', 401);
        }

        // 使用 PermissionService 获取菜单和按钮权限
        $permissionService = app(PermissionService::class);
        $menus = $permissionService->getMenuTree($admin);
        $menuTree = tree($menus, 'id', 'parent_id', 'children', 0);
        $buttonPermissions = $permissionService->getButtonPermissions($admin);

        // 获取部门名称
        $deptName = '-';
        if ($admin->dept_id) {
            $dept = \app\admin\model\Department::find($admin->dept_id);
            if ($dept) {
                $deptName = $dept->name;
            }
        }

        return $this->success([
            'id' => $admin->id,
            'username' => $admin->username,
            'nickname' => $admin->nickname,
            'avatar' => $admin->avatar,
            'email' => $admin->email,
            'phone' => $admin->phone,
            'dept_id' => $admin->dept_id,
            'dept_name' => $deptName,
            'roles' => $admin->roles->column('name'),
            'is_super_admin' => $admin->isSuperAdmin(),
            'menus' => $menuTree,
            'permissions' => $buttonPermissions,
            'create_time' => $admin->create_time ? date('Y-m-d H:i', strtotime($admin->create_time)) : '-',
            'last_login_time' => $admin->last_login_time ? date('Y-m-d H:i', strtotime($admin->last_login_time)) : '-',
            'last_login_ip' => $admin->last_login_ip ?: '-',
        ]);
    }

    /**
     * 判断是否为超级管理员
     */
    protected function isSuperAdmin($admin): bool
    {
        foreach ($admin->roles as $role) {
            if ($role->code === 'super_admin') {
                return true;
            }
        }
        return false;
    }

    /**
     * 修改密码
     */
    public function changePassword()
    {
        $admin = $this->getAdminFromToken();
        if (!$admin) {
            return $this->error('请先登录', 401);
        }

        $data = $this->request->post();
        
        $this->validate($data, [
            'old_password|旧密码' => 'require',
            'new_password|新密码' => 'require|min:6|max:32',
            'confirm_password|确认密码' => 'require|confirm:new_password',
        ]);

        if (!$admin->verifyPassword($data['old_password'])) {
            return $this->error('旧密码错误');
        }

        $admin->password = $data['new_password'];
        $admin->token_version = ($admin->token_version ?? 0) + 1;
        $admin->save();

        return $this->success(null, '密码修改成功，请重新登录');
    }

    /**
     * 修改个人信息
     */
    public function updateProfile()
    {
        $admin = $this->getAdminFromToken();
        if (!$admin) {
            return $this->error('请先登录', 401);
        }

        $data = $this->request->post();
        
        $allowedFields = ['nickname', 'avatar', 'email', 'phone'];
        $updateData = [];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            throw new ValidateException('没有要修改的数据');
        }

        $admin->save($updateData);

        return $this->success(null, '修改成功');
    }



    /**
     * 从请求头 Token 中获取当前管理员
     * 优先使用中间件设置的 admin，否则手动解析 token
     */
    protected function getAdminFromToken()
    {
        if ($this->admin) {
            return $this->admin;
        }
        $token = $this->request->header('Authorization');
        if (!$token) {
            $token = cookie('admin_token');
        }
        if ($token) {
            $token = str_replace('Bearer ', '', $token);
            try {
                return $this->authService->verifyToken($token);
            } catch (\Throwable $e) {}
        }
        \think\facade\Log::warning('[Auth] getAdminFromToken failed - no valid token');
        return null;
    }

    /**
     * 记录登录日志
     */
    protected function recordLoginLog(int $adminId, string $username): void
    {
        try {
            AdminLog::create([
                'admin_id' => $adminId,
                'title' => '管理员登录',
                'content' => "用户 {$username} 登录系统",
                'username' => $username,
                'module' => 'Auth',
                'controller' => 'Auth',
                'action' => 'login',
                'url' => $this->request->url(),
                'method' => 'POST',
                'params' => '',
                'ip' => $this->request->ip(),
                'user_agent' => $this->request->header('user-agent') ?? '',
                'type' => 1, // 登录
                'execute_time' => 0,
                'create_time' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            \think\facade\Log::error('登录日志写入失败: ' . $e->getMessage());
        }
    }

    /**
     * 记录登出日志
     */
    protected function recordLogoutLog(int $adminId, string $username): void
    {
        try {
            AdminLog::create([
                'admin_id' => $adminId,
                'title' => '管理员登出',
                'content' => "用户 {$username} 退出系统",
                'username' => $username,
                'module' => 'Auth',
                'controller' => 'Auth',
                'action' => 'logout',
                'url' => $this->request->url(),
                'method' => 'POST',
                'params' => '',
                'ip' => $this->request->ip(),
                'user_agent' => $this->request->header('user-agent') ?? '',
                'type' => 2, // 登出
                'execute_time' => 0,
                'create_time' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            \think\facade\Log::error('登出日志写入失败: ' . $e->getMessage());
        }
    }
}
