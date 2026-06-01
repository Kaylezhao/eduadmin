<?php
declare(strict_types=1);

namespace app\admin\middleware;

use think\exception\HttpResponseException;

/**
 * CSRF 防护中间件
 * 
 * 对 POST/PUT/DELETE 等状态变更请求验证 CSRF Token
 * 采用 "Double Submit Cookie" 模式：
 * - 服务端设置一个可读的 csrf_token Cookie
 * - 前端从 Cookie 中读取后通过 X-CSRF-TOKEN 请求头发送
 * - 中间件验证两者是否一致
 */
class CsrfMiddleware
{
    /**
     * 不需要 CSRF 检查的路径
     */
    protected array $except = [
        'login',
        'logout',
        'captcha',
        'auth/login',
        'auth/captcha',
        'auth/logout',
    ];

    /**
     * 读请求头白名单（无需 CSRF Token 的安全读操作路径前缀）
     */
    protected array $readPrefixes = [
        'language/',
        'lang/',
    ];

    public function handle($request, \Closure $next)
    {
        // 只对状态变更请求检查 CSRF
        if (!in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            return $next($request);
        }

        $path = $request->pathinfo();

        // 检查是否在排除列表中（精确前缀匹配，防止子串绕过）
        foreach ($this->except as $except) {
            $exceptPath = '/' . ltrim($except, '/');
            if ($path === $exceptPath || str_starts_with($path, $exceptPath . '/')) {
                return $next($request);
            }
        }

        // 验证 CSRF Token
        $cookieToken = cookie('csrf_token');
        $headerToken = $request->header('X-CSRF-TOKEN');

        if (empty($cookieToken) || empty($headerToken)) {
            return $this->forbidden('缺少CSRF Token');
        }

        if (!hash_equals($cookieToken, $headerToken)) {
            return $this->forbidden('CSRF Token不匹配');
        }

        return $next($request);
    }

    /**
     * 返回 403 响应
     */
    protected function forbidden(string $message = '禁止访问')
    {
        $response = json([
            'code' => 403,
            'message' => $message,
            'data' => null,
        ], 403);

        throw new HttpResponseException($response);
    }
}
