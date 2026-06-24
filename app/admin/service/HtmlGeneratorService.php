<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\common\service\UrlService;
use think\facade\Db;

/**
 * HTML 静态文件生成服务
 * 
 * 支持的内容更新策略：
 *   - 更新首页（内容发布/更新后重新生成首页）
 *   - 更新相关栏目（重新生成所在频道列表页）
 *   - 更新上下篇（重新生成相邻文章页）
 */
class HtmlGeneratorService
{
    /** 静态文件输出目录（相对于 public 目录） */
    protected string $outputDir = 'html';

    /** 是否使用静态模式 */
    protected bool $enableStatic = true;

    /** URL 后缀 */
    protected string $suffix = '.html';

    /** 站点域名 */
    protected string $domain = '';

    public function __construct()
    {
        $this->outputDir = config('app.html_output_dir', 'html');
        $this->suffix = config('app.url_html_suffix', '.html');
        $this->domain = rtrim((string)config('app.app_host', ''), '/');
    }

    /**
     * 生成整个站点的静态 HTML
     * 
     * @param array $options 生成选项:
     *   - mode: 生成模式 (all|by_time|by_id)
     *   - time_begin: 按时间生成-起始时间
     *   - time_end: 按时间生成-截止时间
     *   - id_begin: 按ID生成-起始ID
     *   - id_end: 按ID生成-结束ID
     */
    public function generateAll(array $options = []): array
    {
        $mode = $options['mode'] ?? 'all';
        
        // 构建内容过滤器
        $filters = [];
        if ($mode === 'by_time') {
            if (!empty($options['time_begin'])) {
                $filters['time_begin'] = $options['time_begin'];
            }
            if (!empty($options['time_end'])) {
                $filters['time_end'] = $options['time_end'];
            }
        } elseif ($mode === 'by_id') {
            if (!empty($options['id_begin'])) {
                $filters['id_begin'] = (int)$options['id_begin'];
            }
            if (!empty($options['id_end'])) {
                $filters['id_end'] = (int)$options['id_end'];
            }
        }

        $results = [
            'homepage'   => $this->generateHomepage(),
            'channels'   => $this->generateAllChannels(),
            'contents'   => $this->generateAllContents($filters),
        ];

        // 生成 sitemap
        $sitemapService = new SitemapService();
        $sitemapService->generate();

        return $results;
    }

    /**
     * 生成首页
     * 
     * @param array $options 选项:
     *   - template: 模板文件名 (如 index.htm)
     *   - output_path: 输出路径 (如 ./index.html)
     *   - mode: dynamic|static
     */
    public function generateHomepage(array $options = []): bool
    {
        try {
            $mode = $options['mode'] ?? 'static';
            
            // 动态模式：跳过静态生成
            if ($mode === 'dynamic') {
                return true;
            }

            $template = $options['template'] ?? 'index.htm';
            $outputPath = $options['output_path'] ?? './index.html';
            
            // 解析输出文件名
            $filename = basename($outputPath);
            if (empty($filename) || $filename === '.') {
                $filename = 'index' . $this->suffix;
            } elseif (!str_contains($filename, '.')) {
                $filename .= $this->suffix;
            }

            $html = $this->renderPage('/');
            $path = $this->getOutputPath($filename);
            $this->ensureDir(dirname($path));
            return file_put_contents($path, $html) !== false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 生成所有栏目页
     * 
     * @param int $pageSize 自定义每页条数（0表示使用栏目自身设置）
     */
    public function generateAllChannels(int $pageSize = 0): array
    {
        $results = [];
        $channels = CmsChannel::where('status', 1)
            ->where('is_hidden', 0)
            ->select();

        foreach ($channels as $channel) {
            if (empty($channel->slug)) continue;
            $results[$channel->id] = $this->generateChannel($channel, $pageSize);
        }

        return $results;
    }

    /**
     * 生成指定栏目页列表（含分页）
     * 
     * @param CmsChannel $channel 栏目
     * @param int $customPageSize 自定义每页条数（0表示使用栏目自身设置）
     */
    public function generateChannel(CmsChannel $channel, int $customPageSize = 0): bool
    {
        try {
            // 获取该栏目下的已发布内容
            $totalCount = CmsContent::where('channel_id', $channel->id)
                ->where('status', CmsContent::STATUS_PUBLISHED)
                ->count();

            $pageSize = $customPageSize > 0 ? $customPageSize : ($channel->page_size ?: config('app.default_page_size', 12));
            $totalPages = max(1, (int)ceil($totalCount / $pageSize));

            $success = true;
            for ($page = 1; $page <= $totalPages; $page++) {
                $url = UrlService::channel($channel->slug);
                if ($page > 1) {
                    $url = UrlService::channelPage($channel->slug, $page);
                }

                $html = $this->renderPage($url);

                if ($page === 1) {
                    $filePath = $channel->slug . $this->suffix;
                } else {
                    $filePath = $channel->slug . '/page_' . $page . $this->suffix;
                }

                $path = $this->getOutputPath($filePath);
                $this->ensureDir(dirname($path));
                $success = $success && (file_put_contents($path, $html) !== false);
            }

            return $success;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 生成所有内容详情页
     * 
     * @param array $filters 过滤器:
     *   - channel_id: 指定栏目ID
     *   - id_begin: 起始ID
     *   - id_end: 结束ID
     *   - time_begin: 起始时间
     *   - time_end: 截止时间
     */
    public function generateAllContents(array $filters = []): array
    {
        $results = [];
        $query = CmsContent::where('status', CmsContent::STATUS_PUBLISHED)
            ->where('published_at', '<=', date('Y-m-d H:i:s'));

        // 按栏目过滤
        if (!empty($filters['channel_id'])) {
            $query->where('channel_id', $filters['channel_id']);
        }

        // 按ID范围过滤
        if (!empty($filters['id_begin'])) {
            $query->where('id', '>=', $filters['id_begin']);
        }
        if (!empty($filters['id_end'])) {
            $query->where('id', '<=', $filters['id_end']);
        }

        // 按时间范围过滤
        if (!empty($filters['time_begin'])) {
            $query->where('create_time', '>=', $filters['time_begin']);
        }
        if (!empty($filters['time_end'])) {
            $query->where('create_time', '<=', $filters['time_end']);
        }

        $contents = $query->select();

        foreach ($contents as $content) {
            $results[$content->id] = $this->generateContent($content);
        }

        return $results;
    }

    /**
     * 生成指定内容详情页
     */
    public function generateContent(CmsContent $content): bool
    {
        try {
            // 确保有栏目关联
            if (!$content->channel) {
                $content->channel = CmsChannel::find($content->channel_id);
            }

            $channel = $content->channel;
            if (!$channel || !$channel->status || empty($channel->slug)) {
                return false;
            }

            $url = UrlService::detail($content);
            $html = $this->renderPage($url);

            $filename = ($content->slug ?: (string)$content->id) . $this->suffix;
            $filePath = $channel->slug . '/' . $filename;
            $path = $this->getOutputPath($filePath);
            $this->ensureDir(dirname($path));

            return file_put_contents($path, $html) !== false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 发布内容后的联动更新
     * 
     * @param CmsContent $content 刚发布的内容
     * @param array $options 更新选项: update_homepage, update_channel, update_neighbors
     */
    public function onContentPublished(CmsContent $content, array $options = []): array
    {
        $results = ['content' => false, 'homepage' => false, 'channel' => false, 'neighbors' => []];

        // 生成当前内容页
        $results['content'] = $this->generateContent($content);

        // 更新首页
        if ($options['update_homepage'] ?? true) {
            $results['homepage'] = $this->generateHomepage();
        }

        // 更新相关栏目
        if ($options['update_channel'] ?? true) {
            $channel = $content->channel;
            if (!$channel) {
                $channel = CmsChannel::find($content->channel_id);
            }
            if ($channel) {
                $results['channel'] = $this->generateChannel($channel);
            }
        }

        // 更新上下篇
        if ($options['update_neighbors'] ?? true) {
            $results['neighbors'] = $this->generateNeighbors($content);
        }

        // 生成 sitemap
        try {
            $sitemapService = new SitemapService();
            $sitemapService->generate();
        } catch (\Throwable $e) {}

        return $results;
    }

    /**
     * 生成上下篇文章页
     */
    public function generateNeighbors(CmsContent $content): array
    {
        $results = [];

        // 上一篇
        $prev = CmsContent::where('channel_id', $content->channel_id)
            ->where('status', CmsContent::STATUS_PUBLISHED)
            ->where('id', '<', $content->id)
            ->order('id', 'desc')
            ->find();
        if ($prev) {
            $results['prev'] = $this->generateContent($prev);
        }

        // 下一篇
        $next = CmsContent::where('channel_id', $content->channel_id)
            ->where('status', CmsContent::STATUS_PUBLISHED)
            ->where('id', '>', $content->id)
            ->order('id', 'asc')
            ->find();
        if ($next) {
            $results['next'] = $this->generateContent($next);
        }

        return $results;
    }

    /**
     * 获取生成状态统计
     */
    public function getStats(): array
    {
        $channelCount = CmsChannel::where('status', 1)->count();
        $contentPublished = CmsContent::where('status', CmsContent::STATUS_PUBLISHED)->count();
        $contentTotal = CmsContent::count();

        $htmlDir = public_path($this->outputDir);
        $fileCount = 0;
        if (is_dir($htmlDir)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($htmlDir, \RecursiveDirectoryIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'html') {
                    $fileCount++;
                }
            }
        }

        return [
            'channels'          => $channelCount,
            'content_published' => $contentPublished,
            'content_total'     => $contentTotal,
            'html_files'        => $fileCount,
            'output_dir'        => $this->outputDir,
            'last_generated'    => $this->getLastGeneratedTime(),
        ];
    }

    /**
     * 清除所有已生成的静态文件
     */
    public function clearAll(): bool
    {
        $htmlDir = public_path($this->outputDir);
        if (!is_dir($htmlDir)) {
            return true;
        }

        $this->deleteDirectory($htmlDir);
        return true;
    }

    /**
     * 渲染一个页面的 HTML 内容（通过内部请求获取）
     */
    protected function renderPage(string $url): string
    {
        $fullUrl = $this->domain ? $this->domain . $url : 'http://localhost' . $url;

        // 优先使用内部渲染
        try {
            $html = $this->internalRender($url);
            if ($html) {
                return $html;
            }
        } catch (\Throwable $e) {}

        // 回退：使用 file_get_contents 获取
        $context = stream_context_create([
            'http' => [
                'timeout'    => 15,
                'user_agent' => 'EduAdmin-HTML-Generator/1.0',
            ],
        ]);

        $html = @file_get_contents($fullUrl, false, $context);
        if ($html === false) {
            throw new \RuntimeException("无法获取页面: {$fullUrl}");
        }

        return $html;
    }

    /**
     * 内部渲染（避免 HTTP 请求循环）
     */
    protected function internalRender(string $url): string
    {
        // 解析 URL 获取路径
        $path = parse_url($url, PHP_URL_PATH) ?: $url;

        try {
            ob_start();
            $response = app('http')->call(app('request')->create($path, 'GET'));
            $content = $response->getContent() ?: ob_get_contents();
            ob_end_clean();
            return $content;
        } catch (\Throwable $e) {
            if (ob_get_level()) ob_end_clean();
            return '';
        }
    }

    /**
     * 获取输出文件的完整路径
     */
    protected function getOutputPath(string $relativePath): string
    {
        return rtrim(public_path($this->outputDir), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . ltrim($relativePath, DIRECTORY_SEPARATOR);
    }

    /**
     * 确保目录存在
     */
    protected function ensureDir(string $dir): void
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    /**
     * 获取上次生成时间
     */
    protected function getLastGeneratedTime(): string
    {
        $path = public_path($this->outputDir . DIRECTORY_SEPARATOR . 'index' . $this->suffix);
        if (file_exists($path)) {
            return date('Y-m-d H:i:s', filemtime($path));
        }
        return '从未生成';
    }

    /**
     * 递归删除目录
     */
    protected function deleteDirectory(string $dir): bool
    {
        if (!is_dir($dir)) {
            return true;
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            if ($item->isDir()) {
                rmdir($item->getRealPath());
            } else {
                unlink($item->getRealPath());
            }
        }

        return rmdir($dir);
    }
}
