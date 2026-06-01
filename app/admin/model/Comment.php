<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 评论/留言模型
 */
class Comment extends Model
{
    protected $name = 'comment';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id' => 'integer',
        'parent_id' => 'integer',
        'content_id' => 'integer',
        'type' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime',
        'reply_time' => 'datetime',
    ];

    /**
     * 获取类型文本
     */
    public function getTypeTextAttr($value, $data): string
    {
        $types = [1 => '评论', 2 => '留言'];
        return $types[$data['type']] ?? '未知';
    }

    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data): string
    {
        $status = [0 => '待审核', 1 => '已通过', 2 => '已拒绝'];
        return $status[$data['status']] ?? '未知';
    }

    /**
     * 回复
     */
    public function reply(string $content): void
    {
        $this->reply = $content;
        $this->reply_time = date('Y-m-d H:i:s');
        $this->status = 1;
        $this->save();
    }

    /**
     * 搜索器：类型
     */
    public function searchTypeAttr($query, $value)
    {
        return $value !== '' ? $query->where('type', $value) : $query;
    }

    /**
     * 搜索器：状态
     */
    public function searchStatusAttr($query, $value)
    {
        return $value !== '' ? $query->where('status', $value) : $query;
    }

    /**
     * 搜索器：内容
     */
    public function searchContentAttr($query, $value)
    {
        return $value ? $query->where('content', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：昵称
     */
    public function searchNicknameAttr($query, $value)
    {
        return $value ? $query->where('nickname', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 关联文章
     */
    public function article()
    {
        return $this->belongsTo(Article::class, 'content_id', 'id');
    }

    /**
     * 关联父评论
     */
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id', 'id');
    }

    /**
     * 关联子评论
     */
    public function children()
    {
        return $this->hasMany(Comment::class, 'parent_id', 'id');
    }
}
