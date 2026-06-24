<?php
declare(strict_types=1);

namespace app\admin\exception;

use think\Exception;

/**
 * CMS业务异常类
 * 
 * 用于统一处理CMS模块的业务异常，提供：
 * - 结构化的错误码
 * - 上下文信息记录
 * - 友好的错误提示
 * - 日志追踪支持
 */
class CmsException extends Exception
{
    /**
     * 错误码常量
     */
    // 内容相关 1000-1099
    const ERR_CONTENT_NOT_FOUND = 1001;
    const ERR_CONTENT_TITLE_EMPTY = 1002;
    const ERR_CONTENT_CHANNEL_INVALID = 1003;
    const ERR_CONTENT_STATUS_INVALID = 1004;
    const ERR_CONTENT_PUBLISH_FAILED = 1005;
    
    // 栏目相关 1100-1199
    const ERR_CHANNEL_NOT_FOUND = 1101;
    const ERR_CHANNEL_NAME_EMPTY = 1102;
    const ERR_CHANNEL_SLUG_EXISTS = 1103;
    const ERR_CHANNEL_PARENT_INVALID = 1104;
    const ERR_CHANNEL_HAS_CHILDREN = 1105;
    const ERR_CHANNEL_INVALID = 1106;
    
    // 模型相关 1200-1299
    const ERR_MODEL_NOT_FOUND = 1201;
    const ERR_MODEL_TABLE_EXISTS = 1202;
    const ERR_MODEL_BUILD_FAILED = 1203;
    
    // HTML生成相关 1300-1399
    const ERR_HTML_GENERATION_FAILED = 1301;
    const ERR_TEMPLATE_NOT_FOUND = 1302;
    const ERR_REMOTE_FETCH_FAILED = 1303;
    
    // 缓存相关 1400-1499
    const ERR_CACHE_OPERATION_FAILED = 1401;
    
    // 媒体相关 1500-1599
    const ERR_MEDIA_UPLOAD_FAILED = 1501;
    const ERR_MEDIA_TYPE_NOT_ALLOWED = 1502;
    const ERR_MEDIA_SIZE_EXCEEDED = 1503;

    /**
     * 上下文信息
     */
    protected array $context = [];

    public function __construct(string $message = "", int $code = 0, array $context = [], \Throwable $previous = null)
    {
        $this->context = $context;
        parent::__construct($message, $code, $previous);
    }

    /**
     * 获取上下文信息
     */
    public function getContext(): array
    {
        return $this->context;
    }

    /**
     * 获取格式化的错误日志
     */
    public function getLogMessage(): string
    {
        $log = sprintf(
            "[%s] CMS异常: %s (错误码: %d)",
            date('Y-m-d H:i:s'),
            $this->getMessage(),
            $this->getCode()
        );
        
        if (!empty($this->context)) {
            $log .= " | 上下文: " . json_encode($this->context, JSON_UNESCAPED_UNICODE);
        }
        
        if ($this->getPrevious()) {
            $log .= " | 原始异常: " . $this->getPrevious()->getMessage();
        }
        
        return $log;
    }

    /**
     * 工厂方法：内容不存在
     */
    public static function contentNotFound(int $id): self
    {
        return new self(
            "内容不存在",
            self::ERR_CONTENT_NOT_FOUND,
            ['content_id' => $id]
        );
    }

    /**
     * 工厂方法：栏目不存在
     */
    public static function channelNotFound(int $id): self
    {
        return new self(
            "栏目不存在",
            self::ERR_CHANNEL_NOT_FOUND,
            ['channel_id' => $id]
        );
    }

    /**
     * 工厂方法：栏目已禁用
     */
    public static function channelDisabled(int $id, string $name = ''): self
    {
        return new self(
            "栏目已禁用",
            self::ERR_CHANNEL_INVALID,
            ['channel_id' => $id, 'channel_name' => $name]
        );
    }

    /**
     * 工厂方法：URL别名已存在
     */
    public static function slugExists(string $slug): self
    {
        return new self(
            "URL别名已存在: {$slug}",
            self::ERR_CHANNEL_SLUG_EXISTS,
            ['slug' => $slug]
        );
    }

    /**
     * 工厂方法：模型不存在
     */
    public static function modelNotFound(int $id): self
    {
        return new self(
            "模型不存在",
            self::ERR_MODEL_NOT_FOUND,
            ['model_id' => $id]
        );
    }

    /**
     * 工厂方法：HTML生成失败
     */
    public static function htmlGenerationFailed(string $type, int $id, string $reason = ''): self
    {
        return new self(
            "HTML生成失败: {$type}(ID:{$id})",
            self::ERR_HTML_GENERATION_FAILED,
            [
                'type' => $type,
                'id' => $id,
                'reason' => $reason
            ]
        );
    }

    /**
     * 工厂方法：模板不存在
     */
    public static function templateNotFound(string $template): self
    {
        return new self(
            "模板文件不存在: {$template}",
            self::ERR_TEMPLATE_NOT_FOUND,
            ['template' => $template]
        );
    }

    /**
     * 工厂方法：媒体上传失败
     */
    public static function mediaUploadFailed(string $filename, string $reason = ''): self
    {
        return new self(
            "媒体上传失败: {$filename}",
            self::ERR_MEDIA_UPLOAD_FAILED,
            [
                'filename' => $filename,
                'reason' => $reason
            ]
        );
    }

    /**
     * 工厂方法：文件类型不允许
     */
    public static function mediaTypeNotAllowed(string $mimeType): self
    {
        return new self(
            "不允许的文件类型: {$mimeType}",
            self::ERR_MEDIA_TYPE_NOT_ALLOWED,
            ['mimetype' => $mimeType]
        );
    }

    /**
     * 工厂方法：文件大小超出限制
     */
    public static function mediaSizeExceeded(int $size, int $maxSize): self
    {
        return new self(
            "文件大小超出限制",
            self::ERR_MEDIA_SIZE_EXCEEDED,
            [
                'size' => $size,
                'max_size' => $maxSize
            ]
        );
    }
}
