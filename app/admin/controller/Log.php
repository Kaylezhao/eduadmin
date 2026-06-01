<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\AdminLog;

/**
 * 操作日志控制器
 */
class Log extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        return view('log/index');
    }

    /**
     * 日志列表数据 (API)
     */
    public function list()
    {
        $page = (int)$this->request->param('page', 1);
        $limit = (int)$this->request->param('limit', 20);
        $adminId = $this->request->param('admin_id', '');
        $type = $this->request->param('type', '');
        $startTime = $this->request->param('start_time', '');
        $endTime = $this->request->param('end_time', '');
        $keyword = $this->request->param('keyword', '');

        $query = AdminLog::with('admin')->order('id', 'desc');

        if (!empty($adminId)) {
            $query->where('admin_id', $adminId);
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        if (!empty($startTime)) {
            $query->where('create_time', '>=', $startTime);
        }

        if (!empty($endTime)) {
            $query->where('create_time', '<=', $endTime);
        }

        if (!empty($keyword)) {
            $query->whereLike('title|content|ip', "%{$keyword}%");
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select();

        // 附加 admin_name 供前端使用
        foreach ($list as &$item) {
            $item['admin_name'] = $item['username'] ?: ($item['admin']['nickname'] ?? ($item['admin']['username'] ?? '未知'));
        }

        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ]);
    }

    /**
     * 日志详情
     */
    public function read($id)
    {
        $log = AdminLog::with('admin')->find($id);
        if (!$log) {
            return $this->error('日志不存在');
        }

        return $this->success($log);
    }

    /**
     * 删除日志
     */
    public function delete($id)
    {
        $log = AdminLog::find($id);
        if (!$log) {
            return $this->error('日志不存在');
        }

        $log->delete();

        return $this->success(null, '删除成功');
    }

    /**
     * 批量删除日志
     */
    public function batchDelete()
    {
        $ids = $this->request->post('ids', []);

        if (empty($ids)) {
            return $this->error('请选择要删除的日志');
        }

        AdminLog::whereIn('id', $ids)->delete();

        $this->log('批量删除日志', "批量删除了 " . count($ids) . " 条操作日志");

        return $this->success(null, '删除成功');
    }

    /**
     * 清空日志
     */
    public function clear()
    {
        $days = (int)$this->request->post('days', 30);

        if ($days > 0) {
            $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
            AdminLog::where('create_time', '<', $date)->delete();
        } else {
            AdminLog::where('id', '>', 0)->delete();
        }

        // 记录日志
        $this->log('清空日志', "清空了 {$days} 天前的操作日志");

        return $this->success(null, '清空成功');
    }
}
