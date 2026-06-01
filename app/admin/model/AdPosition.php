<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 广告位模型
 */
class AdPosition extends Model
{
    protected $name = 'ad_position';
    protected $pk = 'id';

    protected $type = [
        'width' => 'integer',
        'height' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    protected $autoWriteTimestamp = true;

    /**
     * 关联广告
     */
    public function ads()
    {
        return $this->hasMany(Ad::class, 'position_id', 'id');
    }
}
