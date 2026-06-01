<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\Comment as CommentModel;
use app\common\BaseService;
use think\facade\Db;

/**
 * 评论服务
 *
 * 封装评论CRUD、回复、状态管理、批量删除等业务逻辑
 */
class CommentService extends BaseService
{
    /**
     * 更新评论
     */
    public function update(CommentModel $comment, array $data): CommentModel
    {
        $comment->save($data);
        return $comment;
    }

    /**
     * 删除评论（含子评论，事务保护）
     */
    public function delete(CommentModel $comment): void
    {
        Db::transaction(function () use ($comment) {
            CommentModel::where('parent_id', $comment->id)->delete();
            $comment->delete();
        });
    }

    /**
     * 批量删除评论（含子评论，事务保护）
     *
     * @return int 实际删除数量
     */
    public function batchDelete(array $ids): int
    {
        return Db::transaction(function () use ($ids) {
            CommentModel::whereIn('parent_id', $ids)->delete();
            return CommentModel::whereIn('id', $ids)->delete();
        });
    }

    /**
     * 修改评论状态
     */
    public function changeStatus(CommentModel $comment, int $status): void
    {
        $comment->status = $status;
        $comment->save();
    }

    /**
     * 回复评论
     *
     * 使用 comment 表的 reply 字段存储回复内容，
     * 同时将评论状态改为通过
     */
    public function reply(CommentModel $comment, string $content): CommentModel
    {
        $comment->reply      = $content;
        $comment->reply_time = date('Y-m-d H:i:s');
        $comment->status     = 1; // 回复时自动通过
        $comment->save();

        return $comment;
    }

    /**
     * 构建列表查询（含搜索和关联）
     */
    public function buildListQuery(array $params = []): \think\db\Query
    {
        return CommentModel::withSearch([
            'type', 'status'
        ], $params)
            ->when(!empty($params['keyword']), function ($query) use ($params) {
                $query->whereLike('content|nickname', "%{$params['keyword']}%");
            })
            ->with('article')
            ->order('id', 'desc');
    }
}
