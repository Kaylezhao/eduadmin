<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 模型字段验证器
 */
class ModelFieldValidate extends Validate
{
    protected $rule = [
        'field_name'     => 'require|max:50|alphaDash',
        'field_label'    => 'require|max:50',
        'field_type'     => 'require|in:text,textarea,editor,number,float,date,datetime,select,radio,checkbox,image,file,switch',
        'options'        => 'max:1000',
        'default_value'  => 'max:255',
        'is_required'    => 'in:0,1',
        'is_show'        => 'in:0,1',
        'sort'           => 'integer',
        'validate_rule'  => 'max:255',
        'tips'           => 'max:255',
    ];

    protected $message = [
        'field_name.require'    => '字段名不能为空',
        'field_name.max'        => '字段名最多50个字符',
        'field_name.alphaDash'  => '字段名只能包含字母、数字、下划线和破折号',
        'field_label.require'   => '字段名称不能为空',
        'field_label.max'       => '字段名称最多50个字符',
        'field_type.require'    => '字段类型不能为空',
        'field_type.in'         => '字段类型不正确',
        'options.max'           => '选项最多1000个字符',
        'default_value.max'     => '默认值最多255个字符',
        'is_required.in'        => '必填设置不正确',
        'is_show.in'            => '显示设置不正确',
        'sort.integer'          => '排序必须是整数',
    ];

    protected $scene = [
        'update' => ['field_label', 'options', 'default_value', 'is_required', 'is_show', 'sort', 'validate_rule', 'tips'],
    ];
}
