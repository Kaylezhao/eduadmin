<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 部门验证器
 */
class DepartmentValidate extends Validate
{
    protected $rule = [
        'name' => 'require|max:100',
        'code' => 'require|max:50|alphaDash',
        'parent_id' => 'integer',
        'leader_id' => 'integer',
        'sort' => 'integer',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'name.require' => '部门名称不能为空',
        'name.max' => '部门名称最多100个字符',
        'code.require' => '部门编码不能为空',
        'code.max' => '部门编码最多50个字符',
        'code.alphaDash' => '部门编码只能包含字母、数字、下划线和破折号',
        'parent_id.integer' => '父级部门ID必须是整数',
        'leader_id.integer' => '负责人ID必须是整数',
        'sort.integer' => '排序必须是整数',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['name', 'code', 'parent_id', 'leader_id', 'sort', 'status'],
    ];
}