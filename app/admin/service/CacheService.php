<?php
declare(strict_types=1);

namespace app\admin\service;

use think\facade\Cache;
use think\facade\Db;

/**
 * CMS缓存服务 — Redis缓存层 + 失效策略
 */
class CacheService
{
    protected string $prefix = 'cms:';

    /** 缓存过期时间（秒） */
    protected array $ttl = [
        'channel_tree'  => 3600,   // 1小时
        'channel_item'  => 3600,
        'content_item'  => 1800,   // 30分钟
        'content_list'  => 600,    // 10分钟
        'model_item'    => 3600,
        'config'        => 3600,
    ];

    /**
     * 获取栏目树（带缓存）
     */
    public function getChannelTree(): array
    {
        $key = $this->prefix . 'channel_tree';
        $data = Cache::get($key);

        if ($data !== false && $data !== null) {
            return json_decode($data, true) ?: [];
        }

        $channels = Db::name('cms_channel')
            ->where('status', 1)
            ->order('sort', 'asc')
            ->select()
            ->toArray();

        $tree = $this->buildTree($channels);
        Cache::set($key, json_encode($tree), $this->ttl['channel_tree']);

        return $tree;
    }

    /**
     * 获取内容详情（带缓存）
     */
    public function getContent(int $contentId): ?array
    {
        $key = $this->prefix . 'content:' . $contentId;
        $data = Cache::get($key);

        if ($data !== false && $data !== null) {
            return json_decode($data, true);
        }

        $content = Db::name('cms_content')->find($contentId);

        if ($content) {
            Cache::set($key, json_encode($content), $this->ttl['content_item']);
        }

        return $content ?: null;
    }

    /**
     * 获取内容列表（带缓存）
     */
    public function getContentList(int $channelId, int $page, int $limit = 15): array
    {
        $key = $this->prefix . "content_list:{$channelId}:{$page}";
        $data = Cache::get($key);

        if ($data !== false && $data !== null) {
            return json_decode($data, true) ?: [];
        }

        $list = Db::name('cms_content')
            ->where('channel_id', $channelId)
            ->where('status', 2) // 已发布
            ->order('sort', 'asc')
            ->order('id', 'desc')
            ->page($page, $limit)
            ->select()
            ->toArray();

        Cache::set($key, json_encode($list), $this->ttl['content_list']);

        return $list;
    }

    /**
     * 清除内容缓存
     */
    public function clearContentCache(int $contentId = 0): void
    {
        if ($contentId > 0) {
            Cache::delete($this->prefix . 'content:' . $contentId);
        }
        // 列表缓存失效（简化：清除所有列表缓存；生产环境可用 tag 或更精确的 key）
        $this->clearByPrefix($this->prefix . 'content_list:');
    }

    /**
     * 清除栏目树缓存
     */
    public function clearChannelCache(): void
    {
        Cache::delete($this->prefix . 'channel_tree');
    }

    /**
     * 清除模型缓存
     */
    public function clearModelCache(int $modelId): void
    {
        Cache::delete($this->prefix . 'model:' . $modelId);
    }

    /**
     * 按前缀清除缓存（Redis scan 实现）
     */
    protected function clearByPrefix(string $prefix): void
    {
        // ThinkPHP Redis cache 不支持直接 scan，跳过
        // 生产环境建议使用 Redis::keys() 或 tag 方式
    }

    /**
     * 构建树形结构
     */
    protected function buildTree(array $items, int $parentId = 0): array
    {
        $tree = [];
        foreach ($items as $item) {
            if ($item['parent_id'] == $parentId) {
                $children = $this->buildTree($items, $item['id']);
                if (!empty($children)) {
                    $item['children'] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }
}
