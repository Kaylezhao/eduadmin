<?php
namespace app\admin\middleware;

use think\Request;
use think\Response;
use think\facade\Cache;

/**
 * 请求频率限制中间件
 * 防止恶意刷接口
 */
class RateLimitMiddleware
{
    /**
     * 限制配置
     */
    const DEFAULT_LIMIT = 60;    // 每分钟最多请求次数
    const DEFAULT_PERIOD = 60;   // 时间窗口（秒）
    const IP_PREFIX = 'rate_limit_ip:';
    const ADMIN_PREFIX = 'rate_limit_admin:';

    /**
     * 特殊路由的限流配置
     * 格式: '路由路径' => ['limit' => 次数, 'period' => 秒]
     */
    const ROUTE_LIMITS = [
        'auth/login' => ['limit' => 5, 'period' => 300],  // 登录接口：5次/5分钟
        'admin/auth/login' => ['limit' => 5, 'period' => 300],
    ];

    /**
     * 处理请求
     *
     * @param Request $request
     * @param \Closure $next
     * @return Response
     */
    public function handle(Request $request, \Closure $next)
    {
        $route = $request->pathinfo();
        $method = $request->method();

        // 只对写操作（POST/PUT/DELETE）进行限流
        if (!in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            return $next($request);
        }

        // 获取限流配置
        $config = $this->getLimitConfig($route);

        // 获取限制键
        $key = $this->getLimitKey($request);

        // 检查是否超过限制
        if ($this->isOverLimit($key, $config['limit'], $config['period'])) {
            return $this->errorResponse(
                '请求过于频繁，请稍后再试',
                429,
                [
                    'limit' => $config['limit'],
                    'period' => $config['period'],
                    'retry_after' => $this->getRetryAfter($key),
                ]
            );
        }

        // 记录请求次数
        $this->incrementRequest($key, $config['period']);

        return $next($request);
    }

    /**
     * 获取路由的限流配置
     *
     * @param string $route
     * @return array
     */
    private function getLimitConfig(string $route): array
    {
        // 检查是否有特殊路由配置
        foreach (self::ROUTE_LIMITS as $routePattern => $config) {
            if (str_starts_with($route, $routePattern)) {
                return $config;
            }
        }

        // 返回默认配置
        return [
            'limit' => self::DEFAULT_LIMIT,
            'period' => self::DEFAULT_PERIOD,
        ];
    }

    /**
     * 获取限制键（优先使用管理员ID，否则使用IP）
     *
     * @param Request $request
     * @return string
     */
    private function getLimitKey(Request $request): string
    {
        // 如果已登录，使用管理员ID
        $adminId = $request->adminId ?? null;
        if ($adminId) {
            return self::ADMIN_PREFIX . $adminId;
        }

        // 未登录，使用IP地址
        $ip = $request->ip();
        return self::IP_PREFIX . $ip;
    }

    /**
     * 检查是否超过限制
     *
     * @param string $key
     * @param int $limit
     * @param int $period
     * @return bool
     */
    private function isOverLimit(string $key, int $limit, int $period): bool
    {
        $data = Cache::get($key);

        if (!$data) {
            return false;
        }

        // 检查当前时间窗口内的请求次数
        $now = time();
        $validRequests = array_filter($data['requests'], function($timestamp) use ($now, $period) {
            return ($now - $timestamp) < $period;
        });

        return count($validRequests) >= $limit;
    }

    /**
     * 记录请求次数
     *
     * @param string $key
     * @param int $period
     * @return void
     */
    private function incrementRequest(string $key, int $period): void
    {
        $data = Cache::get($key);

        if (!$data) {
            $data = ['requests' => []];
        }

        // 添加当前请求时间戳
        $data['requests'][] = time();

        // 清理过期的请求记录
        $now = time();
        $data['requests'] = array_filter($data['requests'], function($timestamp) use ($now, $period) {
            return ($now - $timestamp) < $period;
        });

        // 缓存数据，过期时间设为配置的时间窗口
        Cache::set($key, $data, $period);
    }

    /**
     * 获取重试等待时间
     *
     * @param string $key
     * @return int
     */
    private function getRetryAfter(string $key): int
    {
        $data = Cache::get($key);

        if (!$data || empty($data['requests'])) {
            return 0;
        }

        // 获取最早的请求时间戳
        $earliest = min($data['requests']);
        $config = $this->getLimitConfig(str_replace(self::IP_PREFIX, '', $key));

        // 计算重试等待时间
        $retryAfter = $earliest + $config['period'] - time();

        return max(0, $retryAfter);
    }

    /**
     * 返回错误响应
     *
     * @param string $message
     * @param int $code
     * @param array|null $data
     * @return Response
     */
    private function errorResponse(string $message, int $code = 400, ?array $data = null): Response
    {
        return json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ])->code($code);
    }
}
