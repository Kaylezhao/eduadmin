<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 内容模型
 */
class ContentModel extends Model
{
    protected $name = 'cms_model';
    protected $pk = 'id';

    protected $type = [
        'id'           => 'integer',
        'form_columns' => 'integer',
        'status'       => 'integer',
        'is_system'    => 'integer',
        'sort'         => 'integer',
        'fields'       => 'json',
        'list_fields'  => 'json',
        'settings'     => 'json',
        'create_time'  => 'datetime',
        'update_time'  => 'datetime',
    ];

    protected $autoWriteTimestamp = true;

    /**
     * 模型事件：插入前自动填充 slug 和 fields 默认值
     */
    public static function onBeforeInsert($model)
    {
        // 如果 slug 为空，用 table_name 填充
        if (empty($model->slug) && !empty($model->table_name)) {
            $model->slug = $model->table_name;
        }
        // 如果 fields 为空，设为空数组
        if (empty($model->fields)) {
            $model->fields = '[]';
        }
    }

    /**
     * table_name 获取器：如果 table_name 为空，回退到 slug
     */
    public function getTableNameAttr($value)
    {
        if (!empty($value)) {
            return $value;
        }
        return $this->getData('slug') ?? '';
    }

    /**
     * 关联模型字段（旧 model_field 表）
     */
    public function modelFields()
    {
        return $this->hasMany(ModelField::class, 'model_id', 'id');
    }
}
