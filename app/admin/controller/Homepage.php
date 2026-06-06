<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\HomeFeature;
use app\admin\model\HomeSolution;
use app\admin\model\HomeCase;
use app\admin\model\HomePartner;
use app\admin\model\HomeStatistic;
use app\admin\trait\HomepageCrudTrait;

/**
 * 首页内容管理控制器
 * 
 * 管理首页所有动态区块：功能特性、解决方案、客户案例、合作伙伴、数据统计
 * 使用 HomepageCrudTrait 统一 CRUD 模式，消除 25 个重复方法
 */
class Homepage extends BaseController
{
    use HomepageCrudTrait;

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
        return $this->blockList(HomeFeature::class);
    }

    public function featureRead($id)
    {
        return $this->blockRead(HomeFeature::class, (int)$id, '功能特性不存在');
    }

    public function featureSave()
    {
        return $this->blockSave(HomeFeature::class, '功能特性');
    }

    public function featureUpdate($id)
    {
        return $this->blockUpdate(HomeFeature::class, (int)$id, '功能特性', '功能特性不存在');
    }

    public function featureDelete($id)
    {
        return $this->blockDelete(HomeFeature::class, (int)$id, '功能特性', '功能特性不存在');
    }

    // ==================== 解决方案 CRUD ====================

    public function solutionList()
    {
        return $this->blockList(HomeSolution::class);
    }

    public function solutionRead($id)
    {
        return $this->blockRead(HomeSolution::class, (int)$id, '解决方案不存在');
    }

    public function solutionSave()
    {
        return $this->blockSave(HomeSolution::class, '解决方案', 'title', fn($d) => $this->processFeaturesField($d));
    }

    public function solutionUpdate($id)
    {
        return $this->blockUpdate(HomeSolution::class, (int)$id, '解决方案', '解决方案不存在', 'title', fn($d) => $this->processFeaturesField($d));
    }

    public function solutionDelete($id)
    {
        return $this->blockDelete(HomeSolution::class, (int)$id, '解决方案', '解决方案不存在');
    }

    // ==================== 客户案例 CRUD ====================

    public function caseList()
    {
        return $this->blockList(HomeCase::class, ['client_name|company']);
    }

    public function caseRead($id)
    {
        return $this->blockRead(HomeCase::class, (int)$id, '客户案例不存在');
    }

    public function caseSave()
    {
        return $this->blockSave(HomeCase::class, '客户案例', 'client_name');
    }

    public function caseUpdate($id)
    {
        return $this->blockUpdate(HomeCase::class, (int)$id, '客户案例', '客户案例不存在', 'client_name');
    }

    public function caseDelete($id)
    {
        return $this->blockDelete(HomeCase::class, (int)$id, '客户案例', '客户案例不存在', 'client_name');
    }

    // ==================== 合作伙伴 CRUD ====================

    public function partnerList()
    {
        return $this->blockList(HomePartner::class, ['name']);
    }

    public function partnerRead($id)
    {
        return $this->blockRead(HomePartner::class, (int)$id, '合作伙伴不存在');
    }

    public function partnerSave()
    {
        return $this->blockSave(HomePartner::class, '合作伙伴', 'name');
    }

    public function partnerUpdate($id)
    {
        return $this->blockUpdate(HomePartner::class, (int)$id, '合作伙伴', '合作伙伴不存在', 'name');
    }

    public function partnerDelete($id)
    {
        return $this->blockDelete(HomePartner::class, (int)$id, '合作伙伴', '合作伙伴不存在', 'name');
    }

    // ==================== 数据统计 CRUD ====================

    public function statisticList()
    {
        return $this->blockList(HomeStatistic::class, ['label']);
    }

    public function statisticRead($id)
    {
        return $this->blockRead(HomeStatistic::class, (int)$id, '数据统计不存在');
    }

    public function statisticSave()
    {
        return $this->blockSave(HomeStatistic::class, '数据统计', 'label');
    }

    public function statisticUpdate($id)
    {
        return $this->blockUpdate(HomeStatistic::class, (int)$id, '数据统计', '数据统计不存在', 'label');
    }

    public function statisticDelete($id)
    {
        return $this->blockDelete(HomeStatistic::class, (int)$id, '数据统计', '数据统计不存在', 'label');
    }
}
