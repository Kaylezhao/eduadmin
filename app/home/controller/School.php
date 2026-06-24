<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\admin\model\CmsModel;
use app\admin\model\Country;
use app\common\service\UrlService;
use think\facade\View;

/**
 * 院校库前台控制器
 */
class School
{
    use CommonTrait;

    /**
     * 院校列表页
     */
    public function index()
    {
        $this->assignCommon();

        // 获取院校库栏目
        $channel = CmsChannel::where('slug', 'schools')
            ->where('status', 1)
            ->find();

        if (!$channel) {
            abort(404, '院校库栏目不存在');
        }

        // 获取院校模型
        $model = CmsModel::where('slug', 'school')->find();
        if (!$model) {
            abort(404, '院校模型不存在');
        }

        // 搜索关键词（XSS防护）
        $keyword = $this->filterInput('keyword');
        
        // 筛选条件
        $countryId = $this->filterInput('country_id');
        $isRecommend = $this->filterInput('is_recommend');
        $isHot = $this->filterInput('is_hot');
        
        // 排序方式
        $sort = $this->filterInput('sort', 'default'); // default, ranking, name, established
        
        // 分页
        $page = $this->filterInt('page', 1);
        $pageSize = 12;

        // 构建查询
        $query = CmsContent::alias('c')
            ->where('c.channel_id', $channel->id)
            ->where('c.status', CmsContent::STATUS_PUBLISHED)
            ->where('c.published_at', '<=', date('Y-m-d H:i:s'))
            ->whereNull('c.delete_time')
            ->join('cms_content_school s', 'c.id = s.content_id')
            ->with(['channel'])
            ->order('c.sort', 'asc');

        // 关键词搜索
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->whereLike('c.title', "%{$keyword}%")
                  ->whereOr('s.name', 'like', "%{$keyword}%")
                  ->whereOr('s.city', 'like', "%{$keyword}%");
            });
        }

        // 国家筛选
        if ($countryId) {
            $query->where('s.country_id', $countryId);
        }

        // 推荐院校
        if ($isRecommend === '1') {
            $query->where('s.is_recommend', 1);
        }

        // 热门院校
        if ($isHot === '1') {
            $query->where('s.is_hot', 1);
        }

        // 排序
        switch ($sort) {
            case 'ranking':
                $query->order('s.qs_ranking', 'asc');
                break;
            case 'name':
                $query->order('s.name', 'asc');
                break;
            case 'established':
                $query->order('s.established_year', 'desc');
                break;
            default:
                $query->order('c.published_at', 'desc');
        }

        $list = $query->paginate([
            'list_rows' => $pageSize,
            'page' => $page,
        ]);

        // 预加载栏目
        UrlService::preloadChannels([$channel->id]);

        // 为每个内容项生成URL
        foreach ($list as $item) {
            $item->url = UrlService::detail($item);
            // 获取扩展字段
            $item->school_data = $this->getSchoolData($item->id);
        }

        // 获取所有国家（用于筛选）
        $countries = [];
        try {
            $countries = Country::where('status', 1)
                ->order('sort', 'asc')
                ->order('name', 'asc')
                ->select()
                ->toArray();
        } catch (\Throwable $e) {}

        // 统计数据
        $stats = [
            'total' => CmsContent::alias('c')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->count(),
            'recommend' => CmsContent::alias('c')
                ->join('cms_content_school s', 'c.id = s.content_id')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->where('s.is_recommend', 1)
                ->count(),
            'countries' => count($countries),
        ];

        View::assign([
            'channel' => $channel,
            'model' => $model,
            'list' => $list,
            'keyword' => $keyword,
            'countryId' => $countryId,
            'isRecommend' => $isRecommend,
            'isHot' => $isHot,
            'sort' => $sort,
            'countries' => $countries,
            'stats' => $stats,
        ]);

        return View::fetch('school/index');
    }

    /**
     * 院校详情页
     */
    public function detail(string $slug)
    {
        $this->assignCommon();

        // 获取院校库栏目
        $channel = CmsChannel::where('slug', 'schools')
            ->where('status', 1)
            ->find();

        if (!$channel) {
            abort(404, '院校库栏目不存在');
        }

        // 查找内容
        $content = CmsContent::where('channel_id', $channel->id)
            ->where('slug', $slug)
            ->where('status', CmsContent::STATUS_PUBLISHED)
            ->where('published_at', '<=', date('Y-m-d H:i:s'))
            ->find();

        if (!$content) {
            abort(404, '院校不存在');
        }

        // 获取扩展字段
        $schoolData = $this->getSchoolData($content->id);
        if (!$schoolData) {
            abort(404, '院校数据不存在');
        }

        // 增加浏览量
        CmsContent::where('id', $content->id)->inc('views')->update();

        // 获取相关推荐（同一国家的其他院校）
        $related = [];
        if ($schoolData->country_id) {
            $related = CmsContent::alias('c')
                ->join('cms_content_school s', 'c.id = s.content_id')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->where('c.id', '<>', $content->id)
                ->where('s.country_id', $schoolData->country_id)
                ->order('c.sort', 'asc')
                ->order('c.published_at', 'desc')
                ->limit(6)
                ->select()
                ->toArray();
            
            foreach ($related as &$item) {
                $item['url'] = UrlService::detail($item);
                $item['school_data'] = $this->getSchoolData($item['id']);
            }
            unset($item);
        }

        // 获取国家信息
        $country = null;
        if ($schoolData->country_id) {
            try {
                $country = Country::find($schoolData->country_id);
            } catch (\Throwable $e) {}
        }

        $content->url = UrlService::detail($content);

        View::assign([
            'content' => $content,
            'school' => $schoolData,
            'country' => $country,
            'related' => $related,
            'channel' => $channel,
        ]);

        return View::fetch('school/detail');
    }

    /**
     * 按国家筛选
     */
    public function byCountry(int $countryId)
    {
        return $this->index();
    }

    /**
     * 搜索院校
     */
    public function search()
    {
        return $this->index();
    }

    /**
     * 获取院校扩展数据
     */
    protected function getSchoolData(int $contentId)
    {
        try {
            return \think\facade\Db::name('cms_content_school')
                ->where('content_id', $contentId)
                ->find();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
