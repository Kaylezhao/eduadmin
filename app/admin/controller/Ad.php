<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Ad as AdModel;
use think\exception\ValidateException;

/**
 * 广告管理控制器
 */
class Ad extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        return view('ad/index');
    }

    /**
     * 广告列表数据 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $positionId = $this->request->param('position_id', '');
        $status = $this->request->param('status', '');
        $keyword = $this->request->param('keyword', '');

        $query = AdModel::with('position')->order('sort', 'desc')->order('id', 'desc');

        if (!empty($positionId)) {
            $query->where('position_id', $positionId);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if (!empty($keyword)) {
            $query->whereLike('title', "%{$keyword}%");
        }

        // 日期范围筛选
        if ($startTime = $this->request->param('start_time', '')) {
            $query->where('create_time', '>=', $startTime);
        }
        if ($endTime = $this->request->param('end_time', '')) {
            $query->where('create_time', '<=', $endTime . ' 23:59:59');
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 广告详情
     */
    public function read($id)
    {
        $ad = AdModel::with('position')->find($id);
        if (!$ad) {
            return $this->error('广告不存在');
        }

        return $this->success($ad);
    }

    /**
     * 创建广告
     */
    public function save()
    {
        $data = $this->request->post();

        // 字段映射：前端 url → link（匹配数据库字段名）
        if (isset($data['url']) && !isset($data['link'])) {
            $data['link'] = $data['url'];
            unset($data['url']);
        }

        try {
            validate(\app\admin\validate\AdValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $ad = AdModel::create($data);

        $this->log('创建广告', "创建了广告: {$data['title']}");

        return $this->success($ad, '创建成功');
    }

    /**
     * 更新广告
     */
    public function update($id)
    {
        $ad = AdModel::find($id);
        if (!$ad) {
            return $this->error('广告不存在');
        }

        $data = $this->request->put();

        // 字段映射：前端 url → link
        if (isset($data['url']) && !isset($data['link'])) {
            $data['link'] = $data['url'];
            unset($data['url']);
        }

        try {
            validate(\app\admin\validate\AdValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $ad->save($data);

        $this->log('更新广告', "更新了广告: {$ad->title}");

        return $this->success($ad, '更新成功');
    }

    /**
     * 删除广告
     */
    public function delete($id)
    {
        $ad = AdModel::find($id);
        if (!$ad) {
            return $this->error('广告不存在');
        }

        $adTitle = $ad->title;
        $ad->delete();

        $this->log('删除广告', "删除了广告: {$adTitle}");

        return $this->success(null, '删除成功');
    }

    /**
     * 修改状态
     */
    public function changeStatus($id)
    {
        $ad = AdModel::find($id);
        if (!$ad) {
            return $this->error('广告不存在');
        }

        $status = $this->request->post('status', 0);
        $ad->status = $status;
        $ad->save();

        $this->log('修改广告状态', "修改了广告状态: {$ad->title} => " . ($status ? '启用' : '禁用'));

        return $this->success(null, '操作成功');
    }
}
