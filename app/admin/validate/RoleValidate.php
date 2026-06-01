<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 角色验证器
 */
class RoleValidate extends Validate
{
    protected $rule = [
        'name' => 'require|max:50',
        'code' => 'require|max:50|alphaDash',
        'description' => 'max:255',
        'data_scope' => 'in:1,2,3,4,5',
        'custom_dept_ids' => 'array',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'name.require' => '角色名称不能为空',
        'name.max' => '角色名称最多50个字符',
        'code.require' => '角色标识不能为空',
        'code.max' => '角色标识最多50个字符',
        'code.alphaDash' => '角色标识只能包含字母、数字、下划线和破折号',
        'description.max' => '描述最多255个字符',
        'data_scope.in' => '数据权限范围不正确',
        'custom_dept_ids.array' => '自定义部门格式不正确',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['name', 'description', 'data_scope', 'custom_dept_ids', 'status'],
    ];
}
