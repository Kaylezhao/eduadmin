<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 权限验证器
 */
class PermissionValidate extends Validate
{
    protected $rule = [
        'name' => 'require|max:50',
        'code' => 'require|max:100',
        'type' => 'require|in:1,2,3',
        'parent_id' => 'integer',
        'icon' => 'max:50',
        'path' => 'max:200',
        'component' => 'max:200',
        'sort' => 'integer',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'name.require' => '权限名称不能为空',
        'name.max' => '权限名称最多50个字符',
        'code.require' => '权限标识不能为空',
        'code.max' => '权限标识最多100个字符',
        'type.require' => '权限类型不能为空',
        'type.in' => '权限类型不正确',
        'parent_id.integer' => '父级ID必须是整数',
        'icon.max' => '图标最多50个字符',
        'path.max' => '路径最多200个字符',
        'component.max' => '组件最多200个字符',
        'sort.integer' => '排序必须是整数',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['name', 'type', 'icon', 'path', 'component', 'sort', 'status'],
    ];
}
