<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 系统配置验证器
 */
class ConfigValidate extends Validate
{
    protected $rule = [
        'name' => 'require|max:100',
        'code' => 'require|max:100|alphaDash',
        'type' => 'require|in:text,textarea,number,url,image,select,radio,checkbox,file',
        'options' => 'max:1000',
        'value' => 'max:1000',
        'group' => 'max:50',
        'sort' => 'integer',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'name.require' => '配置名称不能为空',
        'name.max' => '配置名称最多100个字符',
        'code.require' => '配置标识不能为空',
        'code.max' => '配置标识最多100个字符',
        'code.alphaDash' => '配置标识只能包含字母、数字、下划线和破折号',
        'type.require' => '配置类型不能为空',
        'type.in' => '配置类型不正确',
        'options.max' => '选项最多1000个字符',
        'value.max' => '默认值最多1000个字符',
        'group.max' => '分组最多50个字符',
        'sort.integer' => '排序必须是整数',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['name', 'type', 'options', 'value', 'group', 'sort', 'status'],
    ];
}
