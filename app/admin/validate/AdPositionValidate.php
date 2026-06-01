<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 广告位验证器
 */
class AdPositionValidate extends Validate
{
    protected $rule = [
        'name' => 'require|max:50',
        'code' => 'require|max:50|alphaDash',
        'description' => 'max:255',
        'width' => 'integer',
        'height' => 'integer',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'name.require' => '广告位名称不能为空',
        'name.max' => '广告位名称最多50个字符',
        'code.require' => '广告位标识不能为空',
        'code.max' => '广告位标识最多50个字符',
        'code.alphaDash' => '广告位标识只能包含字母、数字、下划线和破折号',
        'description.max' => '描述最多255个字符',
        'width.integer' => '宽度必须是整数',
        'height.integer' => '高度必须是整数',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['name', 'description', 'width', 'height', 'status'],
    ];
}
