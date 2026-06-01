<?php
namespace app\admin\middleware;

use think\Request;
use think\Response;
use Throwable;

/**
 * 统一异常处理中间件
 * 用于 admin 应用，确保所有 API 请求都返回 JSON 格式的响应
 */
class ExceptionHandlerMiddleware
{
    /**
     * 处理请求
     *
     * @param Request $request
     * @param \Closure $next
     * @return Response
     */
    public function handle(Request $request, \Closure $next)
    {
        try {
            return $next($request);
        } catch (Throwable $e) {
            // 记录详细错误日志
            $this->logError($request, $e);

            // 根据异常类型返回不同的响应
            if (env('APP_DEBUG', false)) {
                // 开发环境返回详细错误信息
                return $this->errorResponse(
                    '服务器错误: ' . $e->getMessage(),
                    500,
                    [
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'trace' => $e->getTraceAsString(),
                    ]
                );
            } else {
                // 生产环境只返回简短错误信息
                return $this->errorResponse('系统繁忙，请稍后重试', 500);
            }
        }
    }

    /**
     * 记录错误日志
     *
     * @param Request $request
     * @param Throwable $e
     * @return void
     */
    private function logError(Request $request, Throwable $e): void
    {
        $logData = [
            'time' => date('Y-m-d H:i:s'),
            'url' => $request->url(),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'admin_id' => $request->adminId ?? 0,
            'exception' => get_class($e),
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ];

        $logFile = runtime_path('admin/log/exception_' . date('Ymd') . '.log');
        $logDir = dirname($logFile);

        // 确保日志目录存在
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logMessage = json_encode($logData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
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
