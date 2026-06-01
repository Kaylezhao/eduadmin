<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 内容模型验证器
 */
class ModelValidate extends Validate
{
    protected $rule = [
        'name' => 'require|max:50',
        'table_name' => 'require|max:50|alphaDash',
        'description' => 'max:255',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'name.require' => '模型名称不能为空',
        'name.max' => '模型名称最多50个字符',
        'table_name.require' => '表名不能为空',
        'table_name.max' => '表名最多50个字符',
        'table_name.alphaDash' => '表名只能包含字母、数字、下划线和破折号',
        'description.max' => '描述最多255个字符',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['name', 'description', 'status'],
    ];
}
