<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 附件模型
 */
class Attachment extends Model
{
    protected $name = 'attachment';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id' => 'integer',
        'admin_id' => 'integer',
        'size' => 'integer',
        'type' => 'integer',
        'create_time' => 'datetime',
    ];

    /**
     * 文件类型映射
     */
    protected static $typeMap = [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'],
        'document' => ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'pdf', 'txt', 'rtf'],
        'video' => ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm'],
        'audio' => ['mp3', 'wav', 'ogg', 'wma', 'aac', 'flac'],
    ];

    /**
     * 获取文件类型
     */
    public static function getFileType(string $ext): int
    {
        $ext = strtolower($ext);
        
        foreach (self::$typeMap as $type => $exts) {
            if (in_array($ext, $exts)) {
                return array_search($type, array_keys(self::$typeMap)) + 1;
            }
        }
        
        return 5; // 其他
    }

    /**
     * 获取文件类型名称
     */
    public function getTypeNameAttr($value, $data): string
    {
        $types = [1 => '图片', 2 => '文档', 3 => '视频', 4 => '音频', 5 => '其他'];
        return $types[$data['type']] ?? '未知';
    }

    /**
     * 格式化文件大小
     */
    public function getSizeTextAttr($value, $data): string
    {
        $size = $data['size'];
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $unitIndex = 0;
        
        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }
        
        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * 搜索器：文件名
     */
    public function searchNameAttr($query, $value)
    {
        return $value ? $query->where('name', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：类型
     */
    public function searchTypeAttr($query, $value)
    {
        return $value !== '' ? $query->where('type', $value) : $query;
    }

    /**
     * 搜索器：模块
     */
    public function searchModuleAttr($query, $value)
    {
        return $value ? $query->where('module', $value) : $query;
    }

    /**
     * 搜索器：时间范围
     */
    public function searchDateRangeAttr($query, $value)
    {
        if (!empty($value) && is_array($value) && count($value) == 2) {
            return $query->whereBetweenTime('create_time', $value[0], $value[1]);
        }
        return $query;
    }
}
