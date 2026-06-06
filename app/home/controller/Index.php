<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\admin\model\HomeFeature;
use app\admin\model\HomeSolution;
use app\admin\model\HomeCase;
use app\admin\model\HomePartner;
use app\admin\model\HomeStatistic;
use app\common\service\UrlService;
use think\facade\View;

/**
 * 前台首页控制器
 */
class Index
{
    use CommonTrait;

    /**
     * 首页
     */
    public function index()
    {
        // 公共变量（站点名、联系方式、页脚等）
        $this->assignCommon();

        // 首页特有的配置（Hero、功能、方案、案例、合作伙伴、CTA、新闻区块）
        $homeConfigs = $this->getConfigs([
            'hero_badge', 'hero_title_line1', 'hero_title_line2', 'hero_description',
            'hero_btn1_text', 'hero_btn1_url', 'hero_btn2_text', 'hero_btn2_url',
            'features_tag', 'features_title', 'features_desc',
            'solutions_tag', 'solutions_title', 'solutions_desc',
            'cases_tag', 'cases_title', 'cases_desc',
            'partners_tag', 'partners_title', 'partners_desc',
            'statistics_tag', 'statistics_title', 'statistics_desc',
            'cta_title', 'cta_description',
            'cta_btn1_text', 'cta_btn1_url', 'cta_btn2_text', 'cta_btn2_url',
            'news_tag', 'news_title', 'news_desc',
        ]);

        $recommendArticles = [];
        try {
            $recommendArticles = CmsContent::with(['channel'])
                ->where('status', CmsContent::STATUS_PUBLISHED)
                ->whereNull('delete_time')
                ->order('sort', 'asc')
                ->order('published_at', 'desc')
                ->limit(6)
                ->select()
                ->toArray();
            
            // 为推荐文章生成 URL
            foreach ($recommendArticles as &$article) {
                $article->url = UrlService::detail($article);
            }
            unset($article);
        } catch (\Throwable $e) {}

        // 从新表加载首页动态内容
        $features = [];
        try {
            $features = HomeFeature::where('status', 1)
                ->order('sort', 'asc')->order('id', 'asc')
                ->select()->toArray();
        } catch (\Throwable $e) {}

        $solutions = [];
        try {
            $solutions = HomeSolution::where('status', 1)
                ->order('sort', 'asc')->order('id', 'asc')
                ->select()->toArray();
        } catch (\Throwable $e) {}

        $cases = [];
        try {
            $cases = HomeCase::where('status', 1)
                ->order('sort', 'asc')->order('id', 'asc')
                ->select()->toArray();
        } catch (\Throwable $e) {}

        $partners = [];
        try {
            $partners = HomePartner::where('status', 1)
                ->order('sort', 'asc')->order('id', 'asc')
                ->select()->toArray();
        } catch (\Throwable $e) {}

        $statistics = [];
        try {
            $statistics = HomeStatistic::where('status', 1)
                ->order('sort', 'asc')->order('id', 'asc')
                ->select()->toArray();
        } catch (\Throwable $e) {}

        $navCategories = [];
        try {
            $navCategories = CmsChannel::getTree(0);
        } catch (\Throwable $e) {}

        // Hero统计：优先使用HomeStatistic表数据，回退到配置
        $heroStatistics = [];
        if (!empty($statistics)) {
            $heroStatistics = array_slice($statistics, 0, 3);
        }

        View::assign(array_merge($homeConfigs, [
            'recommendArticles' => $recommendArticles,
            'navCategories'     => $navCategories,
            'features'          => $features,
            'solutions'         => $solutions,
            'cases'             => $cases,
            'partners'          => $partners,
            'statistics'        => $statistics,
            'heroStatistics'    => $heroStatistics,
        ]));

        return View::fetch('index/index');
    }
}
