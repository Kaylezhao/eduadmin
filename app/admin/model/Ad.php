<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 广告模型
 */
class Ad extends Model
{
    protected $name = 'ad';
    protected $pk = 'id';

    protected $type = [
        'position_id' => 'integer',
        'sort' => 'integer',
        'click_count' => 'integer',
        'status' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    protected $autoWriteTimestamp = true;

    /**
     * 关联广告位
     */
    public function position()
    {
        return $this->belongsTo(AdPosition::class, 'position_id', 'id');
    }
}
