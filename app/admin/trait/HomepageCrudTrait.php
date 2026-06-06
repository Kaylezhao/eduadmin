<?php
declare(strict_types=1);

namespace app\admin\trait;

/**
 * 首页区块通用 CRUD Trait
 * 
 * 适用于 Homepage 控制器中多个区块（功能特性/解决方案/客户案例/合作伙伴/数据统计）
 * 这些区块共享相同的 CRUD 模式：列表(分页+搜索)、详情、创建、更新、删除
 * 
 * 依赖：使用此 Trait 的类必须继承 BaseController
 * （提供 $request, getPageParams(), paginate(), success(), error(), log()）
 * 
 * @mixin \app\admin\controller\BaseController
 */
trait HomepageCrudTrait
{
    /**
     * 通用区块列表查询
     * 
     * @param string $modelClass    模型类全名
     * @param array  $searchFields  可搜索字段列表（whereLike）
     * @param string $orderBy       排序规则，默认 'sort asc, id asc'
     * @return \think\Response
     */
    protected function blockList(string $modelClass, array $searchFields = ['title'], string $orderBy = 'sort asc, id asc')
    {
        [$page, $pageSize] = $this->getPageParams();
        $keyword = $this->request->get('keyword', '');
        $status  = $this->request->get('status', '');

        $query = $modelClass::orderRaw($orderBy);

        if ($keyword !== '' && !empty($searchFields)) {
            $fieldExpr = implode('|', $searchFields);
            $query->where($fieldExpr, 'like', "%{$keyword}%");
        }

        if ($status !== '') {
            $query->where('status', (int)$status);
        }

        $list = $query->paginate($pageSize, false, ['page' => $page]);
        return $this->paginate($list);
    }

    /**
     * 通用区块详情
     * 
     * @param string $modelClass  模型类全名
     * @param int    $id          记录ID
     * @param string $errorMsg    不存在时的错误信息
     * @return \think\Response
     */
    protected function blockRead(string $modelClass, int $id, string $errorMsg = '记录不存在')
    {
        $item = $modelClass::find($id);
        if (!$item) {
            return $this->error($errorMsg, 404);
        }
        return $this->success($item);
    }

    /**
     * 通用区块创建
     * 
     * @param string   $modelClass  模型类全名
     * @param string   $logTitle    日志标题前缀
     * @param string   $nameField   用于日志的名称字段
     * @param callable $beforeSave  保存前的数据加工回调（可选）
     * @return \think\Response
     */
    protected function blockSave(string $modelClass, string $logTitle, string $nameField = 'title', ?callable $beforeSave = null)
    {
        $data = $this->request->post();

        if ($beforeSave) {
            $data = $beforeSave($data);
        }

        $item = $modelClass::create($data);
        $this->log('新增' . $logTitle, '添加了: ' . ($item[$nameField] ?? ''));
        return $this->success($item, '添加成功');
    }

    /**
     * 通用区块更新
     * 
     * @param string   $modelClass  模型类全名
     * @param int      $id          记录ID
     * @param string   $logTitle    日志标题前缀
     * @param string   $errorMsg    不存在时的错误信息
     * @param string   $nameField   用于日志的名称字段
     * @param callable $beforeSave  保存前的数据加工回调（可选）
     * @return \think\Response
     */
    protected function blockUpdate(string $modelClass, int $id, string $logTitle, string $errorMsg = '记录不存在', string $nameField = 'title', ?callable $beforeSave = null)
    {
        $item = $modelClass::find($id);
        if (!$item) {
            return $this->error($errorMsg, 404);
        }

        $data = $this->request->put();

        if ($beforeSave) {
            $data = $beforeSave($data);
        }

        $item->save($data);
        $this->log('更新' . $logTitle, '更新了: ' . ($item[$nameField] ?? ''));
        return $this->success($item, '更新成功');
    }

    /**
     * 通用区块删除
     * 
     * @param string $modelClass  模型类全名
     * @param int    $id          记录ID
     * @param string $logTitle    日志标题前缀
     * @param string $errorMsg    不存在时的错误信息
     * @param string $nameField   用于日志的名称字段
     * @return \think\Response
     */
    protected function blockDelete(string $modelClass, int $id, string $logTitle, string $errorMsg = '记录不存在', string $nameField = 'title')
    {
        $item = $modelClass::find($id);
        if (!$item) {
            return $this->error($errorMsg, 404);
        }

        $name = $item[$nameField] ?? '';
        $item->delete();
        $this->log('删除' . $logTitle, '删除了: ' . $name);
        return $this->success(null, '删除成功');
    }

    /**
     * 通用 features 字符串转数组处理（解决方案专用）
     */
    protected function processFeaturesField(array $data): array
    {
        if (!empty($data['features']) && is_string($data['features'])) {
            $arr = array_map('trim', explode("\n", $data['features']));
            $data['features'] = array_filter($arr, fn($v) => $v !== '');
        }
        if (!isset($data['is_featured'])) {
            $data['is_featured'] = 0;
        }
        return $data;
    }
}
