<?php
namespace app;

use think\db\exception\DataNotFoundException;
use think\db\exception\ModelNotFoundException;
use think\exception\Handle;
use think\exception\HttpException;
use think\exception\HttpResponseException;
use think\exception\ValidateException;
use think\Response;
use Throwable;
use app\admin\exception\CmsException;

/**
 * 应用异常处理类
 */
class ExceptionHandle extends Handle
{
    /**
     * 不需要记录信息（日志）的异常类列表
     * @var array
     */
    protected $ignoreReport = [
        HttpException::class,
        HttpResponseException::class,
        ModelNotFoundException::class,
        DataNotFoundException::class,
        ValidateException::class,
    ];

    /**
     * 记录异常信息（包括日志或者其它方式记录）
     *
     * @access public
     * @param  Throwable $exception
     * @return void
     */
    public function report(Throwable $exception): void
    {
        // 使用内置的方式记录异常日志
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @access public
     * @param \think\Request   $request
     * @param Throwable $e
     * @return Response
     */
    public function render($request, Throwable $e): Response
    {
        // 处理CMS业务异常
        if ($e instanceof CmsException) {
            // 记录CMS异常日志（包含上下文信息）
            \think\facade\Log::error($e->getLogMessage());
            
            return json([
                'code' => 0,
                'message' => $e->getMessage(),
                'data' => null,
                'error_code' => $e->getCode(),
            ]);
        }

        // API 请求返回 JSON 格式错误
        $path = $request->pathinfo();
        if (str_starts_with($path, 'admin/') || str_starts_with($request->url(), '/api/')) {
            // 记录详细错误到日志文件
            $logFile = runtime_path() . 'api_error.log';
            $errorMsg = sprintf(
                "[%s] %s\nURL: %s\nFile: %s:%d\nMessage: %s\nTrace:\n%s\n\n",
                date('Y-m-d H:i:s'),
                get_class($e),
                $request->url(),
                $e->getFile(),
                $e->getLine(),
                $e->getMessage(),
                $e->getTraceAsString()
            );
            file_put_contents($logFile, $errorMsg, FILE_APPEND);

            // 生产环境不暴露具体错误信息，调试模式才显示
            $message = app()->isDebug()
                ? '服务器错误: ' . $e->getMessage()
                : '服务器内部错误，请稍后再试';

            return json([
                'code' => 500,
                'message' => $message,
                'data' => null,
            ])->code(500);
        }

        // 其他错误交给系统处理
        return parent::render($request, $e);
    }
}
