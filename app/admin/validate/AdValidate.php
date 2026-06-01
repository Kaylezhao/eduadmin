<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 广告验证器
 */
class AdValidate extends Validate
{
    protected $rule = [
        'position_id' => 'require|integer',
        'title' => 'require|max:100',
        'type' => 'in:image,code',
        'image_url' => 'max:500',
        'link_url' => 'max:500',
        'code' => 'max:1000',
        'sort' => 'integer',
        'status' => 'in:0,1',
    ];

    protected $message = [
        'position_id.require' => '广告位不能为空',
        'position_id.integer' => '广告位ID必须是整数',
        'title.require' => '广告标题不能为空',
        'title.max' => '广告标题最多100个字符',
        'type.in' => '广告类型不正确',
        'image_url.max' => '图片地址最多500个字符',
        'link_url.max' => '链接地址最多500个字符',
        'code.max' => '代码最多1000个字符',
        'sort.integer' => '排序必须是整数',
        'status.in' => '状态值不正确',
    ];

    protected $scene = [
        'update' => ['position_id', 'title', 'type', 'image_url', 'link_url', 'code', 'sort', 'status'],
    ];
}
