<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * 评论验证器
 */
class CommentValidate extends Validate
{
    protected $rule = [
        'content'    => 'require|max:5000',
        'nickname'   => 'requireIf:parent_id,0|max:50',
        'type'       => 'in:1,2',
        'status'     => 'in:0,1,2',
        'module'     => 'max:50',
        'content_id' => 'integer',
        'parent_id'  => 'integer',
        'reply'      => 'max:5000',
    ];

    protected $message = [
        'content.require'     => '内容不能为空',
        'content.max'         => '内容最多5000个字符',
        'nickname.requireIf'  => '昵称不能为空',
        'nickname.max'        => '昵称最多50个字符',
        'type.in'             => '类型值不正确',
        'status.in'           => '状态值不正确',
        'module.max'          => '模块名最多50个字符',
        'content_id.integer'  => '内容ID必须是整数',
        'parent_id.integer'   => '父级ID必须是整数',
        'reply.max'           => '回复内容最多5000个字符',
    ];

    protected $scene = [
        'update'      => ['content', 'nickname', 'type', 'status', 'module', 'content_id'],
        'reply'       => ['content'],
        'status'      => ['status'],
        'batchDelete' => ['ids'],
    ];
}
