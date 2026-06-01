<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * CMS媒体库模型
 */
class CmsMedia extends Model
{
    protected $name = 'cms_media';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false; // 无 update_time

    protected $type = [
        'id'          => 'integer',
        'filesize'    => 'integer',
        'width'       => 'integer',
        'height'      => 'integer',
        'usage_count' => 'integer',
        'created_by'  => 'integer',
        'thumbnails'  => 'json',
        'last_used_at' => 'datetime',
        'create_time' => 'datetime',
    ];

    /** 文件类型常量 */
    const TYPE_IMAGE    = 'image';
    const TYPE_VIDEO    = 'video';
    const TYPE_AUDIO    = 'audio';
    const TYPE_DOCUMENT = 'document';

    /**
     * 搜索器：文件名
     */
    public function searchFilenameAttr($query, $value)
    {
        return $value ? $query->where('filename', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：文件类型
     */
    public function searchFiletypeAttr($query, $value)
    {
        return $value ? $query->where('filetype', $value) : $query;
    }
}
