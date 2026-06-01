<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * CMS模型版本
 */
class CmsModelVersion extends Model
{
    protected $name = 'cms_model_version';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    protected $type = [
        'id'         => 'integer',
        'model_id'   => 'integer',
        'version'    => 'integer',
        'created_by' => 'integer',
        'fields'     => 'json',
        'create_time' => 'datetime',
    ];

    /**
     * 关联模型
     */
    public function model()
    {
        return $this->belongsTo(CmsModel::class, 'model_id');
    }
}
