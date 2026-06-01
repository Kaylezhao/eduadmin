<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 首页解决方案卡片模型
 */
class HomeSolution extends Model
{
    protected $name = 'home_solution';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'          => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'is_featured' => 'integer',
        'features'    => 'json',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];
}
