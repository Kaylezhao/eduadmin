<?php
declare(strict_types=1);

namespace app\common;

/**
 * 服务基类
 * 
 * 所有业务 Service 应继承此类，统一获取：
 * - 公共工具方法
 * - 日志记录能力
 * - 事务控制快捷方法
 */
abstract class BaseService
{
    /**
     * 记录业务日志
     */
    protected function log(string $message, array $context = []): void
    {
        if (function_exists('safe_log')) {
            \safe_log('info', $message, $context);
        } else {
            \think\facade\Log::info($message, $context);
        }
    }

    /**
     * 记录错误日志
     */
    protected function logError(string $message, array $context = []): void
    {
        if (function_exists('safe_log')) {
            \safe_log('error', $message, $context);
        } else {
            \think\facade\Log::error($message, $context);
        }
    }

    /**
     * 数据库事务（快捷方法）
     * 
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    protected function transaction(callable $callback): mixed
    {
        return \think\facade\Db::transaction($callback);
    }

    /**
     * 成功响应（Service 层返回值标准化）
     */
    protected function success($data = null, string $message = '操作成功'): array
    {
        return ['success' => true, 'message' => $message, 'data' => $data];
    }

    /**
     * 失败响应（Service 层返回值标准化）
     */
    protected function fail(string $message = '操作失败', $data = null): array
    {
        return ['success' => false, 'message' => $message, 'data' => $data];
    }
}
