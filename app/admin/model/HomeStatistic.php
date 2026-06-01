<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 首页数据统计模型
 */
class HomeStatistic extends Model
{
    protected $name = 'home_statistic';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'          => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];
}
