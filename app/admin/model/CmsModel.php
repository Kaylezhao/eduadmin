<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * CMS扩展内容模型
 */
class CmsModel extends Model
{
    protected $name = 'cms_model';
    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'           => 'integer',
        'form_columns' => 'integer',
        'status'       => 'integer',
        'is_system'    => 'integer',
        'fields'       => 'json',
        'list_fields'  => 'json',
        'settings'     => 'json',
        'create_time'  => 'datetime',
        'update_time'  => 'datetime',
    ];

    /**
     * 关联栏目
     */
    public function channels()
    {
        return $this->hasMany(CmsChannel::class, 'model_id');
    }

    /**
     * 关联模型版本
     */
    public function versions()
    {
        return $this->hasMany(CmsModelVersion::class, 'model_id')->order('version', 'desc');
    }

    /**
     * 获取扩展表名
     */
    public function getTableName(): string
    {
        return 'cms_content_' . $this->slug;
    }

    /**
     * 搜索器：模型名
     */
    public function searchNameAttr($query, $value)
    {
        return $value ? $query->where('name', 'like', '%' . $value . '%') : $query;
    }
}
