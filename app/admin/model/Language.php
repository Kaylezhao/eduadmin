<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 语言模型
 */
class Language extends Model
{
    protected $name = 'language';
    protected $pk = 'id';

    protected $type = [
        'is_default' => 'integer',
        'sort' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    protected $autoWriteTimestamp = true;
}
