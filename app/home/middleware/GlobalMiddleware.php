<?php
declare(strict_types=1);

namespace app\home\middleware;

use Closure;
use think\Request;
use think\Response;

/**
 * 前台全局中间件
 * 处理前台通用逻辑（SEO、统计等）
 */
class GlobalMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 设置前台视图路径
        // ThinkPHP 自动识别应用目录下的 view

        return $next($request);
    }
}
