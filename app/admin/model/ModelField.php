<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 模型字段
 */
class ModelField extends Model
{
    protected $name = 'model_field';
    protected $pk = 'id';

    protected $type = [
        'model_id' => 'integer',
        'is_required' => 'integer',
        'is_show' => 'integer',
        'sort' => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    protected $autoWriteTimestamp = true;

    /**
     * 关联内容模型
     */
    public function model()
    {
        return $this->belongsTo(ContentModel::class, 'model_id', 'id');
    }
}
