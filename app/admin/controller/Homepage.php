<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\HomeFeature;
use app\admin\model\HomeSolution;
use app\admin\model\HomeCase;
use app\admin\model\HomePartner;
use app\admin\model\HomeStatistic;

/**
 * 首页内容管理控制器
 * 管理首页所有动态区块：功能特性、解决方案、客户案例、合作伙伴、数据统计
 */
class Homepage extends BaseController
{
    // ==================== 页面渲染 ====================

    public function feature()
    {
        return view('homepage/feature');
    }

    public function solution()
    {
        return view('homepage/solution');
    }

    public function cases()
    {
        return view('homepage/case');
    }

    public function partner()
    {
        return view('homepage/partner');
    }

    public function statistic()
    {
        return view('homepage/statistic');
    }

    // ==================== 功能特性 CRUD ====================

    public function featureList()
    {
        [$page, $pageSize] = $this->getPageParams();
        $keyword = $this->request->get('keyword', '');
        $status  = $this->request->get('status', '');

        $query = HomeFeature::order('sort', 'asc')->order('id', 'asc');
        if ($keyword !== '') {
            $query->where('title', 'like', "%{$keyword}%");
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }
        $list = $query->paginate($pageSize, false, ['page' => $page]);
        return $this->paginate($list);
    }

    public function featureRead($id)
    {
        $item = HomeFeature::find($id);
        if (!$item) return $this->error('功能特性不存在', 404);
        return $this->success($item);
    }

    public function featureSave()
    {
        $data = $this->request->post();
        $item = HomeFeature::create($data);
        $this->log('新增功能特性', '添加了: ' . $item->title);
        return $this->success($item, '添加成功');
    }

    public function featureUpdate($id)
    {
        $item = HomeFeature::find($id);
        if (!$item) return $this->error('功能特性不存在', 404);
        $data = $this->request->put();
        $item->save($data);
        $this->log('更新功能特性', '更新了: ' . $item->title);
        return $this->success($item, '更新成功');
    }

    public function featureDelete($id)
    {
        $item = HomeFeature::find($id);
        if (!$item) return $this->error('功能特性不存在', 404);
        $title = $item->title;
        $item->delete();
        $this->log('删除功能特性', '删除了: ' . $title);
        return $this->success(null, '删除成功');
    }

    // ==================== 解决方案 CRUD ====================

    public function solutionList()
    {
        [$page, $pageSize] = $this->getPageParams();
        $keyword = $this->request->get('keyword', '');
        $status  = $this->request->get('status', '');

        $query = HomeSolution::order('sort', 'asc')->order('id', 'asc');
        if ($keyword !== '') {
            $query->where('title', 'like', "%{$keyword}%");
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }
        $list = $query->paginate($pageSize, false, ['page' => $page]);
        return $this->paginate($list);
    }

    public function solutionRead($id)
    {
        $item = HomeSolution::find($id);
        if (!$item) return $this->error('解决方案不存在', 404);
        return $this->success($item);
    }

    public function solutionSave()
    {
        $data = $this->request->post();
        // features 字段：如果传入字符串则转为 JSON
        if (!empty($data['features']) && is_string($data['features'])) {
            $arr = array_map('trim', explode("\n", $data['features']));
            $arr = array_filter($arr, fn($v) => $v !== '');
            $data['features'] = $arr;
        }
        if (!isset($data['is_featured'])) {
            $data['is_featured'] = 0;
        }
        $item = HomeSolution::create($data);
        $this->log('新增解决方案', '添加了: ' . $item->title);
        return $this->success($item, '添加成功');
    }

    public function solutionUpdate($id)
    {
        $item = HomeSolution::find($id);
        if (!$item) return $this->error('解决方案不存在', 404);
        $data = $this->request->put();
        if (!empty($data['features']) && is_string($data['features'])) {
            $arr = array_map('trim', explode("\n", $data['features']));
            $arr = array_filter($arr, fn($v) => $v !== '');
            $data['features'] = $arr;
        }
        $item->save($data);
        $this->log('更新解决方案', '更新了: ' . $item->title);
        return $this->success($item, '更新成功');
    }

    public function solutionDelete($id)
    {
        $item = HomeSolution::find($id);
        if (!$item) return $this->error('解决方案不存在', 404);
        $title = $item->title;
        $item->delete();
        $this->log('删除解决方案', '删除了: ' . $title);
        return $this->success(null, '删除成功');
    }

    // ==================== 客户案例 CRUD ====================

    public function caseList()
    {
        [$page, $pageSize] = $this->getPageParams();
        $keyword = $this->request->get('keyword', '');
        $status  = $this->request->get('status', '');

        $query = HomeCase::order('sort', 'asc')->order('id', 'asc');
        if ($keyword !== '') {
            $query->where('client_name|company', 'like', "%{$keyword}%");
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }
        $list = $query->paginate($pageSize, false, ['page' => $page]);
        return $this->paginate($list);
    }

    public function caseRead($id)
    {
        $item = HomeCase::find($id);
        if (!$item) return $this->error('客户案例不存在', 404);
        return $this->success($item);
    }

    public function caseSave()
    {
        $data = $this->request->post();
        $item = HomeCase::create($data);
        $this->log('新增客户案例', '添加了: ' . $item->client_name);
        return $this->success($item, '添加成功');
    }

    public function caseUpdate($id)
    {
        $item = HomeCase::find($id);
        if (!$item) return $this->error('客户案例不存在', 404);
        $data = $this->request->put();
        $item->save($data);
        $this->log('更新客户案例', '更新了: ' . $item->client_name);
        return $this->success($item, '更新成功');
    }

    public function caseDelete($id)
    {
        $item = HomeCase::find($id);
        if (!$item) return $this->error('客户案例不存在', 404);
        $name = $item->client_name;
        $item->delete();
        $this->log('删除客户案例', '删除了: ' . $name);
        return $this->success(null, '删除成功');
    }

    // ==================== 合作伙伴 CRUD ====================

    public function partnerList()
    {
        [$page, $pageSize] = $this->getPageParams();
        $keyword = $this->request->get('keyword', '');
        $status  = $this->request->get('status', '');

        $query = HomePartner::order('sort', 'asc')->order('id', 'asc');
        if ($keyword !== '') {
            $query->where('name', 'like', "%{$keyword}%");
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }
        $list = $query->paginate($pageSize, false, ['page' => $page]);
        return $this->paginate($list);
    }

    public function partnerRead($id)
    {
        $item = HomePartner::find($id);
        if (!$item) return $this->error('合作伙伴不存在', 404);
        return $this->success($item);
    }

    public function partnerSave()
    {
        $data = $this->request->post();
        $item = HomePartner::create($data);
        $this->log('新增合作伙伴', '添加了: ' . $item->name);
        return $this->success($item, '添加成功');
    }

    public function partnerUpdate($id)
    {
        $item = HomePartner::find($id);
        if (!$item) return $this->error('合作伙伴不存在', 404);
        $data = $this->request->put();
        $item->save($data);
        $this->log('更新合作伙伴', '更新了: ' . $item->name);
        return $this->success($item, '更新成功');
    }

    public function partnerDelete($id)
    {
        $item = HomePartner::find($id);
        if (!$item) return $this->error('合作伙伴不存在', 404);
        $name = $item->name;
        $item->delete();
        $this->log('删除合作伙伴', '删除了: ' . $name);
        return $this->success(null, '删除成功');
    }

    // ==================== 数据统计 CRUD ====================

    public function statisticList()
    {
        [$page, $pageSize] = $this->getPageParams();
        $keyword = $this->request->get('keyword', '');
        $status  = $this->request->get('status', '');

        $query = HomeStatistic::order('sort', 'asc')->order('id', 'asc');
        if ($keyword !== '') {
            $query->where('label', 'like', "%{$keyword}%");
        }
        if ($status !== '') {
            $query->where('status', (int)$status);
        }
        $list = $query->paginate($pageSize, false, ['page' => $page]);
        return $this->paginate($list);
    }

    public function statisticRead($id)
    {
        $item = HomeStatistic::find($id);
        if (!$item) return $this->error('数据统计不存在', 404);
        return $this->success($item);
    }

    public function statisticSave()
    {
        $data = $this->request->post();
        $item = HomeStatistic::create($data);
        $this->log('新增数据统计', '添加了: ' . $item->label);
        return $this->success($item, '添加成功');
    }

    public function statisticUpdate($id)
    {
        $item = HomeStatistic::find($id);
        if (!$item) return $this->error('数据统计不存在', 404);
        $data = $this->request->put();
        $item->save($data);
        $this->log('更新数据统计', '更新了: ' . $item->label);
        return $this->success($item, '更新成功');
    }

    public function statisticDelete($id)
    {
        $item = HomeStatistic::find($id);
        if (!$item) return $this->error('数据统计不存在', 404);
        $label = $item->label;
        $item->delete();
        $this->log('删除数据统计', '删除了: ' . $label);
        return $this->success(null, '删除成功');
    }
}
