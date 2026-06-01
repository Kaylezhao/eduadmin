<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\AdPosition as AdPositionModel;
use think\exception\ValidateException;

/**
 * 广告位管理控制器
 */
class AdPosition extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        return view('adposition/index');
    }

    /**
     * 广告位列表数据 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $keyword = $this->request->param('keyword', '');
        $status = $this->request->param('status', '');

        $query = AdPositionModel::order('id', 'desc');

        if (!empty($keyword)) {
            $query->whereLike('name|code', "%{$keyword}%");
        }

        if ($status !== '' && $status !== null) {
            $query->where('status', $status);
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        return $this->paginate($list, [
            'activeCount' => AdPositionModel::where('status', 1)->count(),
            'adCount' => \app\admin\model\Ad::count(),
        ]);
    }

    /**
     * 广告位详情
     */
    public function read($id)
    {
        $position = AdPositionModel::find($id);
        if (!$position) {
            return $this->error('广告位不存在');
        }

        return $this->success($position);
    }

    /**
     * 创建广告位
     */
    public function save()
    {
        $data = $this->request->post();

        try {
            validate(\app\admin\validate\AdPositionValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查标识是否已存在
        $exists = AdPositionModel::where('code', $data['code'])->find();
        if ($exists) {
            return $this->error('广告位标识已存在');
        }

        $position = AdPositionModel::create($data);

        // 记录日志
        $this->log('创建广告位', "创建了广告位: {$data['name']}");

        return $this->success($position, '创建成功');
    }

    /**
     * 更新广告位
     */
    public function update($id)
    {
        $position = AdPositionModel::find($id);
        if (!$position) {
            return $this->error('广告位不存在');
        }

        $data = $this->request->put();

        try {
            validate(\app\admin\validate\AdPositionValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查标识是否已被其他广告位使用
        if (isset($data['code']) && $data['code'] !== $position->code) {
            $exists = AdPositionModel::where('code', $data['code'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('广告位标识已存在');
            }
        }

        $position->save($data);

        // 记录日志
        $this->log('更新广告位', "更新了广告位: {$position->name}");

        return $this->success($position, '更新成功');
    }

    /**
     * 删除广告位
     */
    public function delete($id)
    {
        $position = AdPositionModel::find($id);
        if (!$position) {
            return $this->error('广告位不存在');
        }

        // 检查是否有广告
        $adCount = \app\admin\model\Ad::where('position_id', $id)->count();
        if ($adCount > 0) {
            return $this->error('该广告位下有广告，不能删除');
        }

        $positionName = $position->name;
        $position->delete();

        // 记录日志
        $this->log('删除广告位', "删除了广告位: {$positionName}");

        return $this->success(null, '删除成功');
    }
}
