<?php
declare(strict_types=1);

namespace app\admin\middleware;

use app\admin\service\PermissionService;
use think\exception\HttpResponseException;
use think\Response;

/**
 * 权限校验中间件
 * 
 * 职责：仅负责权限校验，检查当前用户是否有权访问请求的路由
 * 依赖 AuthMiddleware 先完成身份认证，确保 $request->admin 已设置
 */
class PermissionMiddleware
{
    protected PermissionService $permissionService;

    public function __construct()
    {
        $this->permissionService = app(PermissionService::class);
    }

    public function handle($request, \Closure $next)
    {
        $path  = $request->pathinfo();
        $admin = $request->admin ?? null;

        if (!$admin) {
            // 理论上 AuthMiddleware 先执行，这里不应该到达
            return $this->unauthenticated($request);
        }

        $method = $request->method();
        $permissionResult = $this->permissionService->checkPermission($admin, $method, $path);

        if (!$permissionResult) {
            return $this->forbidden($request);
        }

        return $next($request);
    }

    /**
     * 未认证处理
     */
    protected function unauthenticated($request)
    {
        $accept = $request->header('accept', '');
        $isApiRequest = str_contains($accept, 'application/json');

        if ($isApiRequest) {
            return $this->errorResponse('请先登录', 401);
        }

        return redirect('/admin/login');
    }

    /**
     * 无权限处理
     */
    protected function forbidden($request)
    {
        $accept = $request->header('accept', '');
        $isApiRequest = str_contains($accept, 'application/json');

        if ($isApiRequest) {
            return $this->errorResponse('无权限访问', 403);
        }

        return redirect('/admin/dashboard')->with('error', '无权限访问该页面');
    }

    /**
     * 返回错误响应
     */
    protected function errorResponse(string $message, int $code = 400): Response
    {
        $response = json([
            'code'    => $code,
            'message' => $message,
            'data'    => null,
        ]);
        $response->code($code);

        throw new HttpResponseException($response);
    }
}
