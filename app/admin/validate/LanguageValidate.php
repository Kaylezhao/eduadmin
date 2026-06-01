<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 语言验证器
 */
class LanguageValidate extends Validate
{
    protected $rule = [
        'name' => 'require|max:50',
        'code' => 'require|max:10|alpha',
        'icon' => 'max:50',
        'sort' => 'integer',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'name.require' => '语言名称不能为空',
        'name.max' => '语言名称最多50个字符',
        'code.require' => '语言代码不能为空',
        'code.max' => '语言代码最多10个字符',
        'code.alpha' => '语言代码只能包含字母',
        'icon.max' => '图标最多50个字符',
        'sort.integer' => '排序必须是整数',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['name', 'icon', 'sort', 'status'],
    ];
}
