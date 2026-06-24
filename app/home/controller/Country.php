<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\admin\model\CmsModel;
use app\common\service\UrlService;
use think\facade\View;
use think\facade\Db;

/**
 * 留学国家前台控制器
 */
class Country
{
    use CommonTrait;

    /**
     * 国家列表页
     */
    public function index()
    {
        $this->assignCommon();

        // 获取留学国家栏目
        $channel = CmsChannel::where('slug', 'countries')
            ->where('status', 1)
            ->find();

        if (!$channel) {
            abort(404, '留学国家栏目不存在');
        }

        // 获取国家模型
        $model = CmsModel::where('slug', 'country')->find();

        // 搜索关键词（XSS防护）
        $keyword = $this->filterInput('keyword');

        // 筛选
        $isHot = $this->filterInput('is_hot');

        // 分页
        $page = $this->filterInt('page', 1);
        $pageSize = 12;

        // 构建查询
        $query = CmsContent::alias('c')
            ->where('c.channel_id', $channel->id)
            ->where('c.status', CmsContent::STATUS_PUBLISHED)
            ->where('c.published_at', '<=', date('Y-m-d H:i:s'))
            ->whereNull('c.delete_time')
            ->join('cms_content_country cc', 'c.id = cc.content_id')
            ->order('c.sort', 'asc');

        // 关键词搜索
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->whereLike('c.title', "%{$keyword}%")
                  ->whereOr('cc.name', 'like', "%{$keyword}%")
                  ->whereOr('cc.english_name', 'like', "%{$keyword}%");
            });
        }

        // 热门国家
        if ($isHot === '1') {
            $query->where('cc.is_hot', 1);
        }

        $query->order('c.published_at', 'desc');

        $list = $query->paginate([
            'list_rows' => $pageSize,
            'page' => $page,
        ]);

        // 预加载栏目
        UrlService::preloadChannels([$channel->id]);

        // 为每个内容项生成URL和获取扩展数据
        foreach ($list as $item) {
            $item->url = UrlService::detail($item);
            $item->country_data = $this->getCountryData($item->id);
        }

        // 统计数据
        $stats = [
            'total' => CmsContent::alias('c')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->count(),
            'hot' => CmsContent::alias('c')
                ->join('cms_content_country cc', 'c.id = cc.content_id')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->where('cc.is_hot', 1)
                ->count(),
        ];

        View::assign([
            'channel' => $channel,
            'model' => $model,
            'list' => $list,
            'keyword' => $keyword,
            'isHot' => $isHot,
            'stats' => $stats,
        ]);

        return View::fetch('country/index');
    }

    /**
     * 国家详情页
     */
    public function detail(string $slug)
    {
        $this->assignCommon();

        // 获取留学国家栏目
        $channel = CmsChannel::where('slug', 'countries')
            ->where('status', 1)
            ->find();

        if (!$channel) {
            abort(404, '留学国家栏目不存在');
        }

        // 查找内容
        $content = CmsContent::where('channel_id', $channel->id)
            ->where('slug', $slug)
            ->where('status', CmsContent::STATUS_PUBLISHED)
            ->where('published_at', '<=', date('Y-m-d H:i:s'))
            ->find();

        if (!$content) {
            abort(404, '国家不存在');
        }

        // 获取扩展字段
        $countryData = $this->getCountryData($content->id);

        // 增加浏览量
        CmsContent::where('id', $content->id)->inc('views')->update();

        // 获取该国家的院校列表
        $schools = [];
        try {
            $schoolChannel = CmsChannel::where('slug', 'schools')->where('status', 1)->find();
            if ($schoolChannel) {
                $schools = CmsContent::alias('c')
                    ->join('cms_content_school s', 'c.id = s.content_id')
                    ->where('c.channel_id', $schoolChannel->id)
                    ->where('c.status', CmsContent::STATUS_PUBLISHED)
                    ->where('s.country_id', $content->id)
                    ->order('c.sort', 'asc')
                    ->order('c.published_at', 'desc')
                    ->limit(8)
                    ->select()
                    ->toArray();

                foreach ($schools as &$school) {
                    $school['url'] = '/schools/' . ($school['slug'] ?? $school['id']);
                    $school['school_data'] = $this->getSchoolData($school['id']);
                }
                unset($school);
            }
        } catch (\Throwable $e) {}

        // 获取相关国家推荐
        $related = CmsContent::alias('c')
            ->join('cms_content_country cc', 'c.id = cc.content_id')
            ->where('c.channel_id', $channel->id)
            ->where('c.status', CmsContent::STATUS_PUBLISHED)
            ->where('c.id', '<>', $content->id)
            ->where('cc.is_hot', 1)
            ->order('c.sort', 'asc')
            ->limit(6)
            ->select()
            ->toArray();

        foreach ($related as &$item) {
            $item['url'] = '/countries/' . ($item['slug'] ?? $item['id']);
            $item['country_data'] = $this->getCountryData($item['id']);
        }
        unset($item);

        $content->url = UrlService::detail($content);

        View::assign([
            'content' => $content,
            'country' => $countryData,
            'schools' => $schools,
            'related' => $related,
            'channel' => $channel,
        ]);

        return View::fetch('country/detail');
    }

    /**
     * 搜索国家
     */
    public function search()
    {
        return $this->index();
    }

    /**
     * 获取国家扩展数据
     */
    protected function getCountryData(int $contentId)
    {
        try {
            return Db::name('cms_content_country')
                ->where('content_id', $contentId)
                ->find();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * 获取院校扩展数据
     */
    protected function getSchoolData(int $contentId)
    {
        try {
            return Db::name('cms_content_school')
                ->where('content_id', $contentId)
                ->find();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
