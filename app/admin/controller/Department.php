<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Department as DepartmentModel;
use think\exception\ValidateException;

/**
 * 部门管理控制器
 */
class Department extends BaseController
{
    /**
     * 部门列表页面
     */
    public function index()
    {
        return view('department/index');
    }

    /**
     * 获取部门树数据（含成员数量）
     */
    public function tree()
    {
        $tree = DepartmentModel::getTree();

        // 批量查询每个部门的成员数
        $allDeptIds = $this->collectDeptIds($tree);
        $memberCounts = [];
        if (!empty($allDeptIds)) {
            $memberCounts = \think\facade\Db::name('admin')
                ->whereIn('dept_id', $allDeptIds)
                ->where('status', 1)
                ->field('dept_id, COUNT(*) as count')
                ->group('dept_id')
                ->select()
                ->column('count', 'dept_id');
        }

        // 注入成员数到每个节点
        $this->injectMemberCount($tree, $memberCounts);

        return $this->success($tree);
    }

    /**
     * 递归收集树中所有部门ID
     */
    private function collectDeptIds(array $tree): array
    {
        $ids = [];
        foreach ($tree as $node) {
            $ids[] = $node['id'];
            if (!empty($node['children'])) {
                $ids = array_merge($ids, $this->collectDeptIds($node['children']));
            }
        }
        return $ids;
    }

    /**
     * 递归注入成员数
     */
    private function injectMemberCount(array &$tree, array $memberCounts): void
    {
        foreach ($tree as &$node) {
            $node['member_count'] = (int)($memberCounts[$node['id']] ?? 0);
            if (!empty($node['children'])) {
                $this->injectMemberCount($node['children'], $memberCounts);
            }
        }
    }

    /**
     * 部门列表数据
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $keyword = $this->request->param('keyword', '');

        $query = DepartmentModel::with(['parent']);

        if (!empty($keyword)) {
            $query->whereLike('name|code', "%{$keyword}%");
        }

        $list = $query->order('sort', 'asc')->paginate($limit, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 获取部门详情
     */
    public function read($id)
    {
        $dept = DepartmentModel::with(['parent', 'leader'])->find($id);
        if (!$dept) {
            return $this->error('部门不存在');
        }

        return $this->success($dept);
    }

    /**
     * 创建部门
     */
    public function save()
    {
        $data = $this->request->post();

        try {
            validate(\app\admin\validate\DepartmentValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查编码是否已存在
        $exists = DepartmentModel::where('code', $data['code'])->find();
        if ($exists) {
            return $this->error('部门编码已存在');
        }

        $dept = DepartmentModel::create($data);

        // 记录日志
        $this->log('创建部门', "创建了部门: {$data['name']}");

        return $this->success($dept, '创建成功');
    }

    /**
     * 更新部门
     */
    public function update($id)
    {
        $dept = DepartmentModel::find($id);
        if (!$dept) {
            return $this->error('部门不存在');
        }

        $data = $this->request->put();

        try {
            validate(\app\admin\validate\DepartmentValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查编码是否与其他部门冲突
        if (isset($data['code']) && $data['code'] != $dept->code) {
            $exists = DepartmentModel::where('code', $data['code'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('部门编码已存在');
            }
        }

        // 不能将部门设置为自己的子部门
        if (isset($data['parent_id']) && $data['parent_id'] == $id) {
            return $this->error('不能将部门设置为自己的子部门');
        }

        $dept->save($data);

        // 记录日志
        $this->log('更新部门', "更新了部门: {$dept->name}");

        return $this->success($dept, '更新成功');
    }

    /**
     * 删除部门
     */
    public function delete($id)
    {
        $dept = DepartmentModel::find($id);
        if (!$dept) {
            return $this->error('部门不存在');
        }

        // 检查是否有子部门
        $hasChildren = DepartmentModel::where('parent_id', $id)->find();
        if ($hasChildren) {
            return $this->error('该部门下有子部门，不能删除');
        }

        // 检查是否有成员
        $hasMembers = \app\admin\model\Admin::where('dept_id', $id)->find();
        if ($hasMembers) {
            return $this->error('该部门下有成员，不能删除');
        }

        $deptName = $dept->name;
        $dept->delete();

        // 记录日志
        $this->log('删除部门', "删除了部门: {$deptName}");

        return $this->success(null, '删除成功');
    }

    /**
     * 获取部门下拉选项
     */
    public function options()
    {
        $list = DepartmentModel::where('status', 1)
            ->field('id, parent_id, name')
            ->order('sort', 'asc')
            ->select();

        return $this->success($list);
    }
}