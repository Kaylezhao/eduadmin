<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 首页客户案例模型
 */
class HomeCase extends Model
{
    protected $name = 'home_case';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'          => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'rating'      => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];
}
