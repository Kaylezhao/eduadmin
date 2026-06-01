<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 角色权限关联模型
 * 对应数据库表：role_permission_relation
 */
class AdminRolePermission extends Model
{
    protected $name = 'role_permission_relation';
    protected $pk = '';

    protected $type = [
        'role_id' => 'integer',
        'permission_id' => 'integer',
    ];
}
