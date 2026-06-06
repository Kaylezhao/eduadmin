<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Lead as LeadModel;
use app\admin\model\Admin;
use think\facade\Db;

/**
 * 客户线索管理控制器
 */
class Lead extends BaseController
{
    /**
     * 线索列表页面
     */
    public function index()
    {
        return view('lead/index');
    }

    /**
     * 线索列表 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();

        $keyword    = $this->request->param('keyword', '');
        $status     = $this->request->param('status', '');
        $assignTo   = $this->request->param('assign_to', '');
        $startTime  = $this->request->param('start_time', '');
        $endTime    = $this->request->param('end_time', '');

        $query = LeadModel::order('id', 'desc');

        // 关键词搜索
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->whereOr('phone', 'like', "%{$keyword}%")
                  ->whereOr('email', 'like', "%{$keyword}%")
                  ->whereOr('wechat', 'like', "%{$keyword}%");
            });
        }

        // 状态筛选
        if ($status !== '') {
            $query->where('status', (int)$status);
        }

        // 分配顾问筛选
        if ($assignTo) {
            $query->where('assign_to', (int)$assignTo);
        }

        // 时间范围
        if ($startTime) {
            $query->where('create_time', '>=', $startTime);
        }
        if ($endTime) {
            $query->where('create_time', '<=', $endTime . ' 23:59:59');
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        // 统计数据
        $stats = [
            'total'     => LeadModel::count(),
            'pending'   => LeadModel::where('status', LeadModel::STATUS_PENDING)->count(),
            'contacted' => LeadModel::where('status', LeadModel::STATUS_CONTACTED)->count(),
            'signed'    => LeadModel::where('status', LeadModel::STATUS_SIGNED)->count(),
            'lost'      => LeadModel::where('status', LeadModel::STATUS_LOST)->count(),
            'today'     => LeadModel::whereDay('create_time')->count(),
        ];

        return $this->paginate($list, ['stats' => $stats]);
    }

    /**
     * 线索详情
     */
    public function read(int $id)
    {
        $lead = LeadModel::find($id);
        if (!$lead) {
            return $this->error('线索不存在');
        }

        // 获取关联信息
        $lead->country_name = $lead->target_country ? \app\admin\model\CmsContent::where('id', $lead->target_country)->value('title') : '';
        $lead->school_name  = $lead->target_school ? \app\admin\model\CmsContent::where('id', $lead->target_school)->value('title') : '';
        $lead->assignee_name= $lead->assign_to ? Admin::where('id', $lead->assign_to)->value('nickname') : '';

        return $this->success($lead);
    }

    /**
     * 更新线索状态
     */
    public function updateStatus(int $id)
    {
        $lead = LeadModel::find($id);
        if (!$lead) {
            return $this->error('线索不存在');
        }

        $status = $this->request->param('status/d');
        
        if (!in_array($status, [
            LeadModel::STATUS_PENDING,
            LeadModel::STATUS_CONTACTED,
            LeadModel::STATUS_SIGNED,
            LeadModel::STATUS_LOST,
        ])) {
            return $this->error('无效的状态值');
        }

        $lead->status = $status;
        
        // 首次联系时记录时间
        if ($status === LeadModel::STATUS_CONTACTED && !$lead->first_contact_time) {
            $lead->first_contact_time = date('Y-m-d H:i:s');
        }

        if ($lead->save()) {
            return $this->success([], '状态更新成功');
        }

        return $this->error('状态更新失败');
    }

    /**
     * 分配顾问
     */
    public function assign(int $id)
    {
        $lead = LeadModel::find($id);
        if (!$lead) {
            return $this->error('线索不存在');
        }

        $adminId = $this->request->param('admin_id/d');
        $admin = Admin::find($adminId);
        
        if (!$admin) {
            return $this->error('顾问不存在');
        }

        $lead->assign_to = $adminId;
        if ($lead->save()) {
            return $this->success([], '分配成功');
        }

        return $this->error('分配失败');
    }

    /**
     * 添加跟进记录
     */
    public function addFollowUp(int $id)
    {
        $lead = LeadModel::find($id);
        if (!$lead) {
            return $this->error('线索不存在');
        }

        $content = $this->request->param('content', '');
        if (empty($content)) {
            return $this->error('跟进内容不能为空');
        }

        $adminId = $this->request->admin ? $this->request->admin->id : 0;
        
        if ($lead->addFollowUp($content, $adminId)) {
            return $this->success([], '跟进记录添加成功');
        }

        return $this->error('跟进记录添加失败');
    }

    /**
     * 删除线索
     */
    public function delete(int $id)
    {
        $lead = LeadModel::find($id);
        if (!$lead) {
            return $this->error('线索不存在');
        }

        if ($lead->delete()) {
            return $this->success([], '删除成功');
        }

        return $this->error('删除失败');
    }

    /**
     * 批量删除
     */
    public function batchDelete()
    {
        $ids = $this->request->param('ids', []);
        
        if (empty($ids)) {
            return $this->error('请选择要删除的线索');
        }

        $count = LeadModel::whereIn('id', $ids)->delete();

        if ($count > 0) {
            return $this->success([], "成功删除 {$count} 条线索");
        }

        return $this->error('删除失败');
    }

    /**
     * 获取顾问列表（用于分配下拉）
     */
    public function getAssignees()
    {
        $admins = Admin::where('status', 1)
            ->field('id, nickname, username')
            ->select();

        return $this->success($admins);
    }

    /**
     * 导出数据
     */
    public function export()
    {
        $startTime = $this->request->param('start_time', '');
        $endTime   = $this->request->param('end_time', '');
        $status    = $this->request->param('status', '');

        $query = LeadModel::order('id', 'desc');

        if ($startTime) {
            $query->where('create_time', '>=', $startTime);
        }
        if ($endTime) {
            $query->where('create_time', '<=', $endTime . ' 23:59:59');
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }

        $list = $query->select()->toArray();

        // 转换为可读格式
        $statusMap = [
            LeadModel::STATUS_PENDING   => '待跟进',
            LeadModel::STATUS_CONTACTED => '已联系',
            LeadModel::STATUS_SIGNED    => '已签约',
            LeadModel::STATUS_LOST      => '已流失',
        ];

        foreach ($list as &$item) {
            $item['status_text'] = $statusMap[$item['status']] ?? '未知';
            $item['create_time'] = $item['create_time'] ? date('Y-m-d H:i:s', strtotime($item['create_time'])) : '';
        }

        return $this->success($list, '导出成功');
    }
}
