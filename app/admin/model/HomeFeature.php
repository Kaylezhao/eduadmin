<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 首页功能特性卡片模型
 */
class HomeFeature extends Model
{
    protected $name = 'home_feature';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'          => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];
}
