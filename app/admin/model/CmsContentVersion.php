<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * CMS内容版本模型
 */
class CmsContentVersion extends Model
{
    protected $name = 'cms_content_version';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false; // 无 update_time 字段

    protected $type = [
        'id'         => 'integer',
        'content_id' => 'integer',
        'version'    => 'integer',
        'created_by' => 'integer',
        'create_time' => 'datetime',
    ];

    /**
     * 关联内容
     */
    public function content()
    {
        return $this->belongsTo(CmsContent::class, 'content_id');
    }
}
