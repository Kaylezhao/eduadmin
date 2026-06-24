<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\CmsChannel;
use app\admin\model\CmsContent;
use app\admin\model\CmsTag;
use app\admin\model\CmsPostTag;
use app\common\service\UrlService;
use think\facade\Cache;
use think\facade\View;

/**
 * CMS 前台内容控制器
 * 
 * 处理所有 CMS 频道列表和内容详情页的展示。
 * URL 格式：
 *   /{channel_slug}              → 栏目列表
 *   /{channel_slug}/page/{page}  → 栏目分页
 *   /{channel_slug}/{slug}.html  → 内容详情
 */
class Cms
{
    use CommonTrait;

    /**
     * 栏目列表页
     */
    public function list(string $channel)
    {
        $this->assignCommon();

        // 查找栏目
        $channel = CmsChannel::where('slug', $channel)
            ->where('status', 1)
            ->where('is_hidden', 0)
            ->find();

        if (!$channel) {
            abort(404, '栏目不存在');
        }

        // 如果是单页类型（page），重定向到详情
        if ($channel->type === 'page') {
            // 取该栏目第一篇已发布内容作为单页展示
            $pageContent = CmsContent::where('channel_id', $channel->id)
                ->where('status', CmsContent::STATUS_PUBLISHED)
                ->order('sort', 'asc')
                ->order('id', 'asc')
                ->find();

            if ($pageContent) {
                $url = UrlService::detail($pageContent);
                return redirect($url, 301);
            }

            // 没有内容时仍然展示列表（空状态）
        }

        $page     = (int)input('page/d', 1);
        $pageSize = $channel->page_size ?: 12;

        // 前台缓存优化（10分钟）
        $cacheKey = "cms:list:{$channel->slug}:{$page}:{$pageSize}";
        $cacheResult = Cache::get($cacheKey);
        
        if ($cacheResult) {
            $list = $cacheResult['list'];
            $contentCount = $cacheResult['total'];
        } else {
            // 查询已发布内容
            $query = CmsContent::where('channel_id', $channel->id)
                ->where('status', CmsContent::STATUS_PUBLISHED)
                ->where('published_at', '<=', date('Y-m-d H:i:s'))
                ->order('sort', 'asc')
                ->order('published_at', 'desc')
                ->order('id', 'desc');

            $list = $query->paginate([
                'list_rows' => $pageSize,
                'page'      => $page,
            ]);
            
            $contentCount = $list->total();
            
            // 写入缓存（10分钟）
            Cache::set($cacheKey, [
                'list' => $list,
                'total' => $contentCount
            ], 600);
        }

        // 预加载栏目 slug 以生成 URL
        UrlService::preloadChannels([$channel->id]);

        // 为每个内容项生成 URL
        foreach ($list as &$item) {
            $item->url = UrlService::detail($item);
        }
        unset($item);

        // 子栏目
        $children = [];
        try {
            $children = CmsChannel::where('parent_id', $channel->id)
                ->where('status', 1)
                ->select();
        } catch (\Throwable $e) {
            // 记录日志但不阻断页面渲染
            \think\facade\Log::warning('查询子栏目失败: ' . $e->getMessage(), [
                'channel_id' => $channel->id,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }

        // 内容总数：直接用分页器的 total()，无需额外 COUNT 查询
        $contentCount = $list->total();

        // 面包屑
        $breadcrumbs = $this->buildChannelBreadcrumbs($channel);

        // SEO
        $title = $channel->seo_title ?: $channel->name;
        $desc  = $channel->seo_description ?: ($channel->name . ' - 栏目列表');

        // 导航栏目（缓存 5 分钟，减少整表查询）
        $navCategories = $this->getCachedNavCategories();

        // 热门标签（缓存 10 分钟）
        $hotTags = $this->getCachedHotTags();

        View::assign([
            'channel'      => $channel,
            'list'         => $list,
            'children'     => $children,
            'contentCount' => $contentCount,
            'breadcrumbs'  => $breadcrumbs,
            'navCategories'=> $navCategories,
            'hotTags'      => $hotTags,
            'title'        => $title,
            'description'  => $desc,
            'keywords'     => $channel->seo_keywords ?: '',
        ]);

        return View::fetch('cms/list');
    }

    /**
     * 内容详情页
     */
    public function detail(string $channel, string $slug)
    {
        $this->assignCommon();

        // 去掉可能存在的 .html 后缀（ThinkPHP 路由已处理，但做防御）
        $slug = str_replace('.html', '', $slug);

        // 查找栏目
        $channel = CmsChannel::where('slug', $channel)
            ->where('status', 1)
            ->find();

        if (!$channel) {
            abort(404, '栏目不存在');
        }

        // 查找内容（先按 slug，再按 id 回退）
        $content = CmsContent::with(['tags'])->where('channel_id', $channel->id)
            ->where('status', CmsContent::STATUS_PUBLISHED)
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug);
                if (is_numeric($slug)) {
                    $query->whereOr('id', (int)$slug);
                }
            })
            ->find();

        if (!$content) {
            abort(404, '内容不存在');
        }

        // 如果 slug 不匹配，301 重定向到规范 URL
        if ($content->slug && $content->slug !== $slug && !is_numeric($slug)) {
            $canonicalUrl = UrlService::detail($content);
            return redirect($canonicalUrl, 301);
        }

        // 增加浏览量
        try {
            $content->inc('views')->save();
        } catch (\Throwable $e) {}

        // 上下篇（带缓存，30分钟）
        $prevContent = null;
        $nextContent = null;
        $navCacheKey = "cms:nav:{$content->id}";
        $navCache = Cache::get($navCacheKey);
        
        if ($navCache) {
            $prevContent = $navCache['prev'];
            $nextContent = $navCache['next'];
        } else {
            try {
                $prevContent = CmsContent::where('channel_id', $channel->id)
                    ->where('status', CmsContent::STATUS_PUBLISHED)
                    ->where('id', '<', $content->id)
                    ->order('id', 'desc')
                    ->find();
                $nextContent = CmsContent::where('channel_id', $channel->id)
                    ->where('status', CmsContent::STATUS_PUBLISHED)
                    ->where('id', '>', $content->id)
                    ->order('id', 'asc')
                    ->find();
                
                // 为上下篇生成 URL
                if ($prevContent) $prevContent->url = UrlService::detail($prevContent);
                if ($nextContent) $nextContent->url = UrlService::detail($nextContent);
                
                // 写入缓存
                Cache::set($navCacheKey, [
                    'prev' => $prevContent,
                    'next' => $nextContent
                ], 1800);
            } catch (\Throwable $e) {
                \think\facade\Log::warning('查询上下篇失败: ' . $e->getMessage(), ['content_id' => $content->id]);
            }
        }

        // 相关文章（同栏目下其他内容）
        $relatedList = [];
        try {
            $relatedList = CmsContent::where('channel_id', $channel->id)
                ->where('status', CmsContent::STATUS_PUBLISHED)
                ->where('id', '<>', $content->id)
                ->order('published_at', 'desc')
                ->limit(5)
                ->select();
            
            // 为相关文章生成 URL
            foreach ($relatedList as &$rel) {
                $rel->url = UrlService::detail($rel);
            }
            unset($rel);
        } catch (\Throwable $e) {
            \think\facade\Log::warning('查询相关文章失败: ' . $e->getMessage());
        }

        // 兄弟栏目（侧边栏导航）
        $siblings = [];
        try {
            $siblings = CmsChannel::where('parent_id', $channel->parent_id)
                ->where('status', 1)
                ->where('is_hidden', 0)
                ->order('sort', 'asc')
                ->select();
        } catch (\Throwable $e) {
            \think\facade\Log::warning('查询兄弟栏目失败: ' . $e->getMessage());
        }

        // 面包屑
        $breadcrumbs = $this->buildChannelBreadcrumbs($channel);
        $breadcrumbs[] = ['name' => $content->title, 'url' => ''];

        // SEO：优先用内容自身 SEO 字段，其次用栏目默认值
        $title = $content->seo_title ?: ($content->title . ' - ' . $channel->name);
        $desc  = $content->seo_description ?: ($content->description ?: strip_tags(mb_substr($content->content ?? '', 0, 200)));
        $keywords = $content->seo_keywords ?: ($channel->seo_keywords ?: '');

        $navCategories = $this->getCachedNavCategories();

        View::assign([
            'channel'       => $channel,
            'content'       => $content,
            'prevContent'   => $prevContent,
            'nextContent'   => $nextContent,
            'relatedList'   => $relatedList,
            'siblings'      => $siblings,
            'breadcrumbs'   => $breadcrumbs,
            'navCategories' => $navCategories,
            'title'         => $title,
            'description'   => $desc,
            'keywords'      => $keywords,
        ]);

        return View::fetch('cms/detail');
    }

    /**
     * 构建栏目面包屑
     */
    protected function buildChannelBreadcrumbs(CmsChannel $channel): array
    {
        $crumbs = [];
        $crumbs[] = ['name' => '首页', 'url' => '/'];

        // 递归向上查找父栏目
        $ancestors = $this->getAncestors($channel);
        foreach (array_reverse($ancestors) as $anc) {
            $crumbs[] = ['name' => $anc['name'], 'url' => UrlService::channel($anc['slug'])];
        }

        $crumbs[] = ['name' => $channel->name, 'url' => ''];

        return $crumbs;
    }

    /**
     * 获取所有启用栏目的扁平映射（id => row），消除 N+1 查询
     * 一次查询加载全量，内存O(1)查找
     */
    protected function getAllActiveChannels(): array
    {
        static $channels = null;
        if ($channels !== null) return $channels;

        try {
            $rows = CmsChannel::where('status', 1)
                ->order('sort', 'asc')
                ->select()->toArray();
            $channels = [];
            foreach ($rows as $row) {
                $channels[$row['id']] = $row;
            }
        } catch (\Throwable $e) {
            $channels = [];
        }
        return $channels;
    }

    /**
     * 获取父级栏目链（O(1) 内存查找，消除每次递归查DB的 N+1 问题）
     */
    protected function getAncestors(CmsChannel $channel, ?array $channelMap = null): array
    {
        if ($channelMap === null) {
            $channelMap = $this->getAllActiveChannels();
        }

        $ancestors = [];
        $parentId  = $channel->parent_id;

        while ($parentId > 0) {
            if (!isset($channelMap[$parentId])) break;
            $parent = $channelMap[$parentId];
            $ancestors[] = ['name' => $parent['name'], 'slug' => $parent['slug']];
            $parentId = $parent['parent_id'] ?? 0;
        }

        return $ancestors;
    }

    /**
     * 标签聚合页
     */
    public function tag(string $slug)
    {
        $this->assignCommon();

        $tag = CmsTag::where('slug', $slug)->find();
        if (!$tag) {
            abort(404, '标签不存在');
        }

        $page     = (int)input('page/d', 1);
        $pageSize = 12;

        // 查询关联此标签的已发布内容（子查询替代两次查询，减少一次DB往返）
        $postIdSubQuery = CmsPostTag::where('tag_id', $tag->id)->field('post_id')->buildSql();

        $list = CmsContent::with(['channel'])
            ->whereRaw("id IN {$postIdSubQuery}")
            ->where('status', CmsContent::STATUS_PUBLISHED)
            ->order('published_at', 'desc')
            ->order('id', 'desc')
            ->paginate([
                'list_rows' => $pageSize,
                'page'      => $page,
            ]);
        UrlService::preloadChannels(array_unique(array_column($list->items() ?: [], 'channel_id')));

        // 为标签内容生成 URL
        foreach ($list as &$item) {
            $item->url = UrlService::detail($item);
        }
        unset($item);

        $navCategories = $this->getCachedNavCategories();

        // 热门标签
        $hotTags = $this->getCachedHotTags();

        View::assign([
            'tag'           => $tag,
            'list'          => $list,
            'hotTags'       => $hotTags,
            'navCategories' => $navCategories,
            'title'         => '标签：' . $tag->name,
            'description'   => '浏览标签「' . $tag->name . '」下的所有内容',
            'keywords'      => $tag->name,
        ]);

        return View::fetch('cms/tag');
    }

    /**
     * 搜索页
     */
    public function search()
    {
        $this->assignCommon();

        $keyword  = input('q', '', 'trim');
        $page     = (int)input('page/d', 1);
        $pageSize = 12;

        $list = null;
        if (!empty($keyword)) {
            $list = CmsContent::with(['channel'])
                ->where('status', CmsContent::STATUS_PUBLISHED)
                ->where(function ($query) use ($keyword) {
                    $query->where('title', 'like', "%{$keyword}%")
                          ->whereOr('keywords', 'like', "%{$keyword}%")
                          ->whereOr('description', 'like', "%{$keyword}%");
                })
                ->order('published_at', 'desc')
                ->order('id', 'desc')
                ->paginate([
                    'list_rows' => $pageSize,
                    'page'      => $page,
                ]);
            UrlService::preloadChannels(array_unique(array_column($list->items() ?: [], 'channel_id')));
            
            // 为搜索结果生成 URL
            foreach ($list as &$item) {
                $item->url = UrlService::detail($item);
            }
            unset($item);
        }

        $navCategories = $this->getCachedNavCategories();

        View::assign([
            'keyword'       => $keyword,
            'list'          => $list,
            'navCategories' => $navCategories,
            'title'         => $keyword ? '搜索：' . $keyword : '搜索',
            'description'   => $keyword ? '搜索关键词「' . $keyword . '」的结果' : '站内搜索',
            'keywords'      => $keyword,
        ]);

        return View::fetch('cms/search');
    }

    // ====================== 缓存辅助方法 ======================

    /**
     * 获取缓存的导航栏目树（缓存 5 分钟，避免每次页面请求都查询整表+构建树）
     */
    protected function getCachedNavCategories(): array
    {
        return Cache::remember('home_nav_categories', function () {
            try {
                return CmsChannel::getTree(0);
            } catch (\Throwable $e) {
                return [];
            }
        }, 300);
    }

    /**
     * 获取缓存的热门标签（缓存 10 分钟）
     */
    protected function getCachedHotTags(): array
    {
        return Cache::remember('home_hot_tags', function () {
            try {
                return CmsTag::order('count', 'desc')->limit(20)->select()->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        }, 600);
    }
}
