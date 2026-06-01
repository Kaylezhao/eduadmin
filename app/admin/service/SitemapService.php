<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\common\service\UrlService;
use think\facade\Db;

/**
 * CMS Sitemap 服务 — 站点地图生成
 */
class SitemapService
{
    /**
     * 生成 sitemap.xml
     */
    public function generate(): string
    {
        $xml = new \SimpleXMLElement(
            '<?xml version="1.0" encoding="UTF-8"?>' .
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>'
        );

        // 首页
        $homeUrl = $xml->addChild('url');
        $homeUrl->addChild('loc', htmlspecialchars(UrlService::absolute('/')));
        $homeUrl->addChild('changefreq', 'daily');
        $homeUrl->addChild('priority', '1.0');

        // 所有启用的栏目
        $channels = CmsChannel::where('status', 1)
            ->where('is_hidden', 0)
            ->select();

        // 预加载频道 slug
        $channelIds = $channels->column('id');
        UrlService::preloadChannels($channelIds);

        foreach ($channels as $channel) {
            if (empty($channel->slug)) continue;

            $channelUrl = $xml->addChild('url');
            $channelUrl->addChild('loc', htmlspecialchars(
                UrlService::absolute(UrlService::channel($channel->slug))
            ));
            $channelUrl->addChild('changefreq', 'daily');
            $channelUrl->addChild('priority', '0.9');
        }

        // 获取所有已发布内容
        $contents = CmsContent::where('status', CmsContent::STATUS_PUBLISHED)
            ->where('published_at', '<=', date('Y-m-d H:i:s'))
            ->select();

        foreach ($contents as $content) {
            // 确保 content 有 channel 关联
            if (empty($content->channel)) {
                $content->channel = CmsChannel::find($content->channel_id);
            }
            
            $channel = $content->channel;
            if (!$channel || !$channel->status || empty($channel->slug)) {
                continue;
            }

            $url = UrlService::detail($content);

            $urlNode = $xml->addChild('url');
            $urlNode->addChild('loc', htmlspecialchars(UrlService::absolute($url)));
            $urlNode->addChild('lastmod', date('Y-m-d', strtotime(
                $content->update_time ?: $content->create_time
            )));
            $urlNode->addChild('changefreq', 'daily');
            $urlNode->addChild('priority', '0.8');
        }

        $xmlString = $xml->asXML();
        $savePath = public_path() . 'sitemap.xml';
        file_put_contents($savePath, $xmlString);

        return $savePath;
    }

    /**
     * 生成内容 URL（委托给 UrlService）
     */
    public function generateUrl(CmsContent $content, CmsChannel $channel): string
    {
        return UrlService::detailUrl($channel->slug, $content->slug ?: (string)$content->id);
    }

    /**
     * 获取规则可用的变量说明
     */
    public static function getRuleVariables(): array
    {
        return [
            '{channel_slug}' => '栏目别名',
            '{slug}'         => '内容URL别名（自动生成）',
        ];
    }
}

