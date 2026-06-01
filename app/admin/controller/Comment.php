<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Comment as CommentModel;
use app\admin\service\CommentService;
use app\admin\validate\CommentValidate;
use think\exception\ValidateException;

/**
 * 评论/留言管理控制器
 */
class Comment extends BaseController
{
    protected CommentService $commentService;

    protected function initialize()
    {
        $this->commentService = app(CommentService::class);
    }

    /**
     * 列表页面
     */
    public function index()
    {
        return view('comment/index');
    }

    /**
     * 评论列表数据 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();

        $params = [
            'type'    => $this->request->param('type', ''),
            'status'  => $this->request->param('status', ''),
            'keyword' => $this->request->param('keyword', ''),
        ];

        $query   = $this->commentService->buildListQuery($params);
        $list    = $query->paginate($limit, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 评论详情
     */
    public function read($id)
    {
        $comment = CommentModel::with('article')->find($id);
        if (!$comment) {
            return $this->error('评论不存在');
        }

        return $this->success($comment);
    }

    /**
     * 更新评论
     */
    public function update($id)
    {
        $comment = CommentModel::find($id);
        if (!$comment) {
            return $this->error('评论不存在');
        }

        $data = $this->request->put();

        // 验证
        try {
            validate(CommentValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $this->commentService->update($comment, $data);

        $this->log('更新评论', "更新了评论 ID: {$id}");

        return $this->success($comment, '更新成功');
    }

    /**
     * 删除评论
     */
    public function delete($id)
    {
        $comment = CommentModel::find($id);
        if (!$comment) {
            return $this->error('评论不存在');
        }

        $this->commentService->delete($comment);

        $this->log('删除评论', "删除了评论 ID: {$id}");

        return $this->success(null, '删除成功');
    }

    /**
     * 修改状态 (PUT)
     */
    public function changeStatus($id)
    {
        $comment = CommentModel::find($id);
        if (!$comment) {
            return $this->error('评论不存在');
        }

        $status = (int) $this->request->put('status', 0);

        try {
            validate(CommentValidate::class)->scene('status')->check(['status' => $status]);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $this->commentService->changeStatus($comment, $status);

        $statusLabel = [0 => '待审核', 1 => '通过', 2 => '拒绝'][$status] ?? '未知';
        $this->log('修改评论状态', "修改了评论状态 ID: {$id} => {$statusLabel}");

        return $this->success(null, '操作成功');
    }

    /**
     * 批量删除评论
     */
    public function batchDelete()
    {
        $ids = $this->request->post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要删除的评论');
        }

        $count = $this->commentService->batchDelete($ids);

        $this->log('批量删除评论', "批量删除了 {$count} 条评论");

        return $this->success(['count' => $count], "已删除 {$count} 条评论");
    }

    /**
     * 回复评论
     *
     * 直接使用 comment 表的 reply 字段存储回复内容
     */
    public function reply($id)
    {
        $comment = CommentModel::find($id);
        if (!$comment) {
            return $this->error('评论不存在');
        }

        $content = $this->request->post('content', '');

        try {
            validate(CommentValidate::class)->scene('reply')->check(['content' => $content]);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $this->commentService->reply($comment, $content);

        $this->log('回复评论', "回复了评论 ID: {$id}");

        return $this->success($comment, '回复成功');
    }
}
