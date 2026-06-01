<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 首页合作伙伴模型
 */
class HomePartner extends Model
{
    protected $name = 'home_partner';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'          => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];
}
