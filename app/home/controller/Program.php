<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\admin\model\Project;
use app\common\service\UrlService;
use think\facade\View;

/**
 * 留学项目前台控制器
 */
class Program
{
    use CommonTrait;

    /**
     * 项目列表页
     */
    public function index()
    {
        $this->assignCommon();

        // 获取留学项目栏目
        $channel = CmsChannel::where('slug', 'programs')
            ->where('status', 1)
            ->find();

        if (!$channel) {
            abort(404, '留学项目栏目不存在');
        }

        // 搜索关键词（XSS防护）
        $keyword = $this->filterInput('keyword');
        
        // 筛选条件
        $category = $this->filterInput('category');
        $degreeLevel = $this->filterInput('degree_level');
        $isRecommend = $this->filterInput('is_recommend');
        $isHot = $this->filterInput('is_hot');
        
        // 排序方式
        $sort = $this->filterInput('sort', 'default');
        
        // 分页
        $page = $this->filterInt('page', 1);
        $pageSize = 12;

        // 构建查询
        $query = CmsContent::alias('c')
            ->where('c.channel_id', $channel->id)
            ->where('c.status', CmsContent::STATUS_PUBLISHED)
            ->where('c.published_at', '<=', date('Y-m-d H:i:s'))
            ->whereNull('c.delete_time')
            ->join('cms_content_program p', 'c.id = p.content_id')
            ->with(['channel'])
            ->order('c.sort', 'asc');

        // 关键词搜索
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->whereLike('c.title', "%{$keyword}%")
                  ->whereOr('p.name', 'like', "%{$keyword}%");
            });
        }

        // 分类筛选
        if ($category) {
            $query->where('p.category', $category);
        }

        // 学位层次筛选
        if ($degreeLevel) {
            $query->where('p.degree_level', $degreeLevel);
        }

        // 推荐项目
        if ($isRecommend === '1') {
            $query->where('p.is_recommend', 1);
        }

        // 热门项目
        if ($isHot === '1') {
            $query->where('p.is_hot', 1);
        }

        // 排序
        switch ($sort) {
            case 'name':
                $query->order('p.name', 'asc');
                break;
            case 'duration':
                $query->order('p.duration', 'asc');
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
            $item->program_data = $this->getProgramData($item->id);
        }

        // 项目分类统计
        $categories = [
            '本科申请' => 0,
            '硕士申请' => 0,
            '博士申请' => 0,
            '语言培训' => 0,
            '预科课程' => 0,
            '游学项目' => 0,
            '背景提升' => 0,
        ];
        
        try {
            $categoryStats = Project::alias('p')
                ->join('cms_content c', 'p.content_id = c.id')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->group('p.category')
                ->column('COUNT(*) as count', 'p.category');
            
            foreach ($categoryStats as $cat => $count) {
                if (isset($categories[$cat])) {
                    $categories[$cat] = (int)$count;
                }
            }
        } catch (\Throwable $e) {}

        // 统计数据
        $stats = [
            'total' => CmsContent::alias('c')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->count(),
            'recommend' => CmsContent::alias('c')
                ->join('cms_content_program p', 'c.id = p.content_id')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->where('p.is_recommend', 1)
                ->count(),
        ];

        View::assign([
            'channel' => $channel,
            'list' => $list,
            'keyword' => $keyword,
            'category' => $category,
            'degreeLevel' => $degreeLevel,
            'isRecommend' => $isRecommend,
            'isHot' => $isHot,
            'sort' => $sort,
            'categories' => $categories,
            'stats' => $stats,
        ]);

        return View::fetch('program/index');
    }

    /**
     * 项目详情页
     */
    public function detail(string $slug)
    {
        $this->assignCommon();

        // 获取留学项目栏目
        $channel = CmsChannel::where('slug', 'programs')
            ->where('status', 1)
            ->find();

        if (!$channel) {
            abort(404, '留学项目栏目不存在');
        }

        // 查找内容
        $content = CmsContent::where('channel_id', $channel->id)
            ->where('slug', $slug)
            ->where('status', CmsContent::STATUS_PUBLISHED)
            ->where('published_at', '<=', date('Y-m-d H:i:s'))
            ->find();

        if (!$content) {
            abort(404, '项目不存在');
        }

        // 获取扩展字段
        $programData = $this->getProgramData($content->id);
        if (!$programData) {
            abort(404, '项目数据不存在');
        }

        // 增加浏览量
        CmsContent::where('id', $content->id)->inc('views')->update();

        // 获取相关项目（同分类的其他项目）
        $related = [];
        if ($programData->category) {
            $related = CmsContent::alias('c')
                ->join('cms_content_program p', 'c.id = p.content_id')
                ->where('c.channel_id', $channel->id)
                ->where('c.status', CmsContent::STATUS_PUBLISHED)
                ->where('c.id', '<>', $content->id)
                ->where('p.category', $programData->category)
                ->order('c.sort', 'asc')
                ->order('c.published_at', 'desc')
                ->limit(6)
                ->select()
                ->toArray();
            
            foreach ($related as &$item) {
                $item['url'] = UrlService::detail($item);
                $item['program_data'] = $this->getProgramData($item['id']);
            }
            unset($item);
        }

        $content->url = UrlService::detail($content);

        View::assign([
            'content' => $content,
            'program' => $programData,
            'related' => $related,
            'channel' => $channel,
        ]);

        return View::fetch('program/detail');
    }

    /**
     * 按分类筛选
     */
    public function byCategory(string $category)
    {
        return $this->index();
    }

    /**
     * 搜索项目
     */
    public function search()
    {
        return $this->index();
    }

    /**
     * 获取项目扩展数据
     */
    protected function getProgramData(int $contentId)
    {
        try {
            return \think\facade\Db::name('cms_content_program')
                ->where('content_id', $contentId)
                ->find();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
