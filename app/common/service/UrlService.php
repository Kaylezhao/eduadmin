<?php
declare(strict_types=1);

namespace app\common\service;

use think\facade\Db;

/**
 * CMS URL 生成服务
 * 
 * 统一管理前台所有链接的生成，确保 URL 规范一致。
 * 
 * URL 规范：
 *   首页       → /
 *   栏目列表   → /{channel_slug}
 *   栏目分页   → /{channel_slug}/page/{page}
 *   内容详情   → /{channel_slug}/{content_slug}.html
 *   单页       → /{channel_slug}.html
 *   搜索       → /search?q=keyword
 */
class UrlService
{
    /** URL 后缀（与 config/route.php 中的 url_html_suffix 保持一致） */
    const SUFFIX = '.html';

    /** 栏目 slug → id 缓存 */
    protected static array $channelMap = [];

    /**
     * 生成栏目列表页 URL
     */
    public static function channel(string $slug): string
    {
        return '/' . $slug;
    }

    /**
     * 生成栏目分页 URL
     */
    public static function channelPage(string $slug, int $page): string
    {
        if ($page <= 1) {
            return static::channel($slug);
        }
        return '/' . $slug . '/page/' . $page;
    }

    /**
     * 生成内容详情页 URL
     *
     * @param array|object $content 内容数据（需含 slug, channel_id 或 channel 关联）
     */
    public static function detail($content): string
    {
        $slug = is_array($content) ? ($content['slug'] ?? '') : ($content->slug ?? '');
        $channelSlug = '';

        // 尝试从内容中获取栏目 slug
        if (is_array($content)) {
            $channelSlug = $content['channel_slug'] ?? '';
            if (!$channelSlug && !empty($content['channel_id'])) {
                $channelSlug = static::getChannelSlug((int)$content['channel_id']);
            }
            if (!$channelSlug && isset($content['channel']) && is_array($content['channel'])) {
                $channelSlug = $content['channel']['slug'] ?? '';
            }
        } else {
            $channelSlug = $content->channel_slug ?? '';
            if (!$channelSlug && !empty($content->channel_id)) {
                $channelSlug = static::getChannelSlug((int)$content->channel_id);
            }
            if (!$channelSlug && $content->channel) {
                $channelSlug = $content->channel->slug ?? '';
            }
        }

        $channelSlug = $channelSlug ?: 'article';
        $slug = $slug ?: ($content['id'] ?? $content->id ?? '0');

        return '/' . $channelSlug . '/' . $slug . static::SUFFIX;
    }

    /**
     * 生成内容详情页 URL（直接传参）
     */
    public static function detailUrl(string $channelSlug, string $contentSlug): string
    {
        return '/' . $channelSlug . '/' . $contentSlug . static::SUFFIX;
    }

    /**
     * 通过栏目 ID 获取 slug
     */
    public static function getChannelSlug(int $channelId): string
    {
        if (isset(static::$channelMap[$channelId])) {
            return static::$channelMap[$channelId];
        }

        try {
            $slug = Db::name('cms_channel')
                ->where('id', $channelId)
                ->where('status', 1)
                ->value('slug');
            static::$channelMap[$channelId] = $slug ?: '';
            return static::$channelMap[$channelId];
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * 批量预加载栏目 slug 映射（减少 N+1 查询）
     */
    public static function preloadChannels(array $channelIds): void
    {
        if (empty($channelIds)) return;

        $missing = array_diff($channelIds, array_keys(static::$channelMap));
        if (empty($missing)) return;

        try {
            $rows = Db::name('cms_channel')
                ->whereIn('id', $missing)
                ->where('status', 1)
                ->column('slug', 'id');
            foreach ($missing as $id) {
                static::$channelMap[$id] = $rows[$id] ?? '';
            }
        } catch (\Throwable $e) {}
    }

    /**
     * 清理缓存（频道变更时调用）
     */
    public static function clearCache(): void
    {
        static::$channelMap = [];
    }

    /**
     * 生成绝对 URL（含域名）
     */
    public static function absolute(string $path): string
    {
        $domain = rtrim((string)config('app.app_host'), '/');
        if (!$domain) {
            try {
                $domain = request()->domain();
            } catch (\Throwable $e) {
                $domain = 'http://localhost';
            }
        }
        return $domain . '/' . ltrim($path, '/');
    }
}
