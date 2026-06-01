<?php
declare(strict_types=1);

namespace app\common\exception;

/**
 * 业务异常
 * 
 * 用于 Service 层抛出可预期的业务错误，
 * 控制器或中间件可统一捕获并转换为友好响应。
 * 
 * 用法：
 *   throw new BusinessException('配置标识已存在');
 *   throw new BusinessException('余额不足', 403, ['balance' => 0]);
 */
class BusinessException extends \RuntimeException
{
    /**
     * 业务数据（供上层获取上下文）
     */
    protected array $data = [];

    /**
     * @param string $message 错误消息
     * @param int    $code    HTTP 状态码 / 业务错误码
     * @param array  $data    附加数据
     */
    public function __construct(string $message = '业务异常', int $code = 400, array $data = [])
    {
        parent::__construct($message, $code);
        $this->data = $data;
    }

    /**
     * 获取附加数据
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * 转换为数组
     */
    public function toArray(): array
    {
        return [
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
            'data' => $this->data,
        ];
    }
}
