<?php
declare(strict_types=1);

namespace app\admin\middleware;

use app\admin\service\AuthService;
use think\exception\HttpResponseException;
use think\Response;

/**
 * 身份认证中间件
 * 
 * 职责：仅负责身份认证，验证 Token 是否有效
 * 权限校验由 PermissionMiddleware 独立处理
 */
class AuthMiddleware
{
    /**
     * 不需要登录的路由（路径为 pathinfo，不含应用前缀 admin/）
     */
    protected array $except = [
        'login',
        'logout',
        'captcha',
        'auth/login',
        'auth/captcha',
        'auth/logout',
    ];

    public function handle($request, \Closure $next)
    {
        $path = $request->pathinfo();

        // 检查是否排除（公开路由 — 精确前缀匹配，防止子串绕过）
        foreach ($this->except as $except) {
            $exceptPath = '/' . ltrim($except, '/');
            if ($path === $exceptPath || str_starts_with($path, $exceptPath . '/')) {
                return $next($request);
            }
        }

        // 获取Token（优先从 header，其次从 cookie）
        $token = $request->header('Authorization');
        if (!$token) {
            $token = cookie('admin_token');
        }
        
        if (!$token) {
            return $this->unauthenticated($request);
        }

        // 去除Bearer前缀
        if (str_starts_with($token, 'Bearer ')) {
            $token = substr($token, 7);
        }

        try {
            $authService = app(AuthService::class);
            
            // 检查黑名单
            if ($authService->isBlacklisted($token)) {
                return $this->unauthenticated($request);
            }

            // 验证Token
            $admin = $authService->verifyToken($token);
            
            // 将管理员信息存入请求（供后续中间件和控制器使用）
            $request->admin = $admin;
            $request->adminId = $admin->id;

        } catch (\Exception $e) {
            return $this->unauthenticated($request);
        }

        return $next($request);
    }

    /**
     * 返回错误响应
     */
    protected function error(string $message, int $code = 400): Response
    {
        $response = json([
            'code' => $code,
            'message' => $message,
            'data' => null,
        ]);
        $response->code($code);
        
        throw new HttpResponseException($response);
    }

    /**
     * 未认证处理
     * - API 请求（Accept 包含 application/json 或路径以 /api/ 开头）：返回 401 JSON
     * - 页面请求（浏览器直接访问）：重定向到登录页
     */
    protected function unauthenticated($request)
    {
        $accept = $request->header('accept', '');
        
        // 判断是否为 API 请求
        $isApiRequest = str_contains($accept, 'application/json');
        
        if ($isApiRequest) {
            return $this->error('请先登录', 401);
        }
        
        // 页面请求：重定向到登录页
        return redirect('/admin/login');
    }
}
