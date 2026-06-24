<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\admin\service\HtmlGeneratorService;
use app\admin\service\SitemapService;
use app\admin\model\SystemConfig;
use app\common\service\UrlService;

/**
 * URL 配置与 HTML 静态生成控制器
 * 
 * 管理 URL 规则配置、静态页面生成、Sitemap 和友情链接。
 */
class UrlConfig extends BaseController
{
    /**
     * URL 配置页面
     */
    public function index()
    {
        return view('url_config/index');
    }

    /**
     * 获取 URL 配置 (API)
     */
    public function getConfig()
    {
        $configs = SystemConfig::where('group', 'url')
            ->column('value', 'code');

        return $this->success([
            'url_mode'              => $configs['url_mode'] ?? 'static',
            'html_dir'              => $configs['html_dir'] ?? '',
            'channel_name_rule'     => $configs['channel_name_rule'] ?? 'parent_child',
            'content_name_rule'     => $configs['content_name_rule'] ?? 'parent_child_id',
            'channel_title_rule'    => $configs['channel_title_rule'] ?? 'channel_page_site',
            'content_title_rule'    => $configs['content_title_rule'] ?? 'content_site',
            'title_separator'       => $configs['title_separator'] ?? '-',
            'update_homepage'       => ($configs['update_homepage'] ?? '1') === '1',
            'update_channel'        => ($configs['update_channel'] ?? '1') === '1',
            'update_neighbors'      => ($configs['update_neighbors'] ?? '1') === '1',
            'url_html_suffix'       => $configs['url_html_suffix'] ?? '.html',
            // 右侧面板配置
            'homepage_template'     => $configs['homepage_template'] ?? 'index.htm',
            'homepage_path'         => $configs['homepage_path'] ?? './index.html',
            'homepage_mode'         => $configs['homepage_mode'] ?? 'static',
            'channel_page_size'     => (int)($configs['channel_page_size'] ?? 12),
            'channel_update_children' => ($configs['channel_update_children'] ?? '1') === '1',
            'content_page_size'     => (int)($configs['content_page_size'] ?? 12),
            'generate_mode'         => $configs['generate_mode'] ?? 'all',
        ]);
    }

    /**
     * 保存 URL 配置 (API)
     */
    public function saveConfig()
    {
        $data = $this->request->post();

        $configs = [
            'url_mode'            => $data['url_mode'] ?? 'static',
            'html_dir'            => $data['html_dir'] ?? '',
            'channel_name_rule'   => $data['channel_name_rule'] ?? 'parent_child',
            'content_name_rule'   => $data['content_name_rule'] ?? 'parent_child_id',
            'channel_title_rule'  => $data['channel_title_rule'] ?? 'channel_page_site',
            'content_title_rule'  => $data['content_title_rule'] ?? 'content_site',
            'title_separator'     => $data['title_separator'] ?? '-',
            'update_homepage'     => ($data['update_homepage'] ?? true) ? '1' : '0',
            'update_channel'      => ($data['update_channel'] ?? true) ? '1' : '0',
            'update_neighbors'    => ($data['update_neighbors'] ?? true) ? '1' : '0',
            'url_html_suffix'     => $data['url_html_suffix'] ?? '.html',
            // 右侧面板配置
            'homepage_template'   => $data['homepage_template'] ?? 'index.htm',
            'homepage_path'       => $data['homepage_path'] ?? './index.html',
            'homepage_mode'       => $data['homepage_mode'] ?? 'static',
            'channel_page_size'   => (string)($data['channel_page_size'] ?? 12),
            'channel_update_children' => ($data['channel_update_children'] ?? true) ? '1' : '0',
            'content_page_size'   => (string)($data['content_page_size'] ?? 12),
            'generate_mode'       => $data['generate_mode'] ?? 'all',
        ];

        // 确保 url 分组的配置存在，不存在则创建
        foreach ($configs as $code => $value) {
            $exists = SystemConfig::where('code', $code)->find();
            if ($exists) {
                $exists->value = (string)$value;
                $exists->save();
            } else {
                SystemConfig::create([
                    'group' => 'url',
                    'name'  => $this->getConfigName($code),
                    'code'  => $code,
                    'type'  => ($code === 'title_separator' || $code === 'html_dir' || $code === 'url_mode') ? 'text' : 'text',
                    'value' => (string)$value,
                    'sort'  => $this->getConfigSort($code),
                ]);
            }
        }

        SystemConfig::refreshCache();

        $this->log('保存URL配置', '更新了 URL 配置');
        return $this->success(null, 'URL 配置已保存');
    }

    /**
     * 获取生成状态 (API)
     */
    public function stats()
    {
        $generator = app(HtmlGeneratorService::class);
        return $this->success($generator->getStats());
    }

    /**
     * 一键生成整站 (API)
     */
    public function generateAll()
    {
        set_time_limit(300);
        
        try {
            $generator = app(HtmlGeneratorService::class);
            
            $mode = $this->request->post('generate_mode', 'all');
            $timeBegin = $this->request->post('time_begin', '');
            $timeEnd = $this->request->post('time_end', '');
            $idBegin = $this->request->post('id_begin', '');
            $idEnd = $this->request->post('id_end', '');

            $results = $generator->generateAll([
                'mode'        => $mode,
                'time_begin'  => $timeBegin,
                'time_end'    => $timeEnd,
                'id_begin'    => $idBegin ? (int)$idBegin : null,
                'id_end'      => $idEnd ? (int)$idEnd : null,
            ]);

            $homepageOk = $results['homepage'] ? 1 : 0;
            $channelCount = count($results['channels']);
            $contentCount = count($results['contents']);
            $channelOk = count(array_filter($results['channels']));
            $contentOk = count(array_filter($results['contents']));

            $this->log('生成整站HTML', "首页:{$homepageOk} 栏目:{$channelOk}/{$channelCount} 内容:{$contentOk}/{$contentCount}");
            return $this->success([
                'homepage'  => $homepageOk,
                'channels'  => "{$channelOk}/{$channelCount}",
                'contents'  => "{$contentOk}/{$contentCount}",
            ], '整站生成完成');
        } catch (\Throwable $e) {
            return $this->error('生成失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成首页 (API)
     */
    public function generateHomepage()
    {
        try {
            $generator = app(HtmlGeneratorService::class);
            
            $template = $this->request->post('homepage_template', 'index.htm');
            $outputPath = $this->request->post('homepage_path', './index.html');
            $mode = $this->request->post('homepage_mode', 'static');
            
            $result = $generator->generateHomepage([
                'template'    => $template,
                'output_path' => $outputPath,
                'mode'        => $mode,
            ]);

            if ($result) {
                $this->log('生成首页HTML', '首页生成成功');
                return $this->success(null, '首页生成成功');
            }
            return $this->error('首页生成失败');
        } catch (\Throwable $e) {
            return $this->error('生成失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成栏目页 (API)
     */
    public function generateChannels()
    {
        $channelId = $this->request->post('channel_id', 0);
        $pageSize = (int)$this->request->post('page_size', 12);
        $updateChildren = $this->request->post('update_children', true);

        set_time_limit(120);

        try {
            $generator = app(HtmlGeneratorService::class);

            if ($channelId > 0) {
                // 生成指定栏目（含子栏目）
                $channel = CmsChannel::find($channelId);
                if (!$channel) {
                    return $this->error('栏目不存在');
                }
                $count = 0;
                $result = $generator->generateChannel($channel, $pageSize);
                if ($result) $count++;

                if ($updateChildren) {
                    $childIds = CmsChannel::getChildIds($channelId);
                    foreach ($childIds as $cid) {
                        if ($cid == $channelId) continue;
                        $child = CmsChannel::find($cid);
                        if ($child) {
                            $r = $generator->generateChannel($child, $pageSize);
                            if ($r) $count++;
                        }
                    }
                }
            } else {
                // 生成所有栏目
                $results = $generator->generateAllChannels($pageSize);
                $count = count(array_filter($results));
            }

            $this->log('生成栏目HTML', "生成栏目页 {$count} 个");
            return $this->success(['count' => $count], "已生成 {$count} 个栏目页");
        } catch (\Throwable $e) {
            return $this->error('生成失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成内容页 (API)
     */
    public function generateContents()
    {
        $channelId = (int)$this->request->post('channel_id', 0);
        $idBegin = $this->request->post('id_begin', '');
        $idEnd = $this->request->post('id_end', '');
        $pageSize = (int)$this->request->post('page_size', 12);

        set_time_limit(300);

        try {
            $generator = app(HtmlGeneratorService::class);

            $filters = [];
            if ($channelId > 0) {
                $filters['channel_id'] = $channelId;
            }
            if ($idBegin !== '') {
                $filters['id_begin'] = (int)$idBegin;
            }
            if ($idEnd !== '') {
                $filters['id_end'] = (int)$idEnd;
            }

            $results = $generator->generateAllContents($filters);
            $count = count(array_filter($results));

            $this->log('生成内容HTML', "生成内容页 {$count} 个");
            return $this->success(['count' => $count], "已生成 {$count} 个内容页");
        } catch (\Throwable $e) {
            return $this->error('生成失败: ' . $e->getMessage());
        }
    }

    /**
     * 清除所有静态文件 (API)
     */
    public function clearHtml()
    {
        try {
            $generator = app(HtmlGeneratorService::class);
            $generator->clearAll();

            $this->log('清除HTML缓存', '已清除所有静态文件');
            return $this->success(null, '已清除所有静态文件');
        } catch (\Throwable $e) {
            return $this->error('清除失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成 Sitemap (API)
     */
    public function generateSitemap()
    {
        try {
            $service = app(SitemapService::class);
            $path = $service->generate();

            $this->log('生成Sitemap', "已生成: {$path}");
            return $this->success(['path' => $path], 'Sitemap 已生成');
        } catch (\Throwable $e) {
            return $this->error('Sitemap 生成失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取栏目选项 (API)
     */
    public function channelOptions()
    {
        $tree = CmsChannel::getTree();
        $flat = $this->flattenTree($tree);
        return $this->success($flat);
    }

    /**
     * 获取友情链接配置 (API)
     */
    public function friendLinks()
    {
        $links = SystemConfig::where('code', 'friend_links')
            ->value('value');

        $linksData = [];
        if ($links) {
            $linksData = json_decode($links, true) ?: [];
        }

        return $this->success($linksData);
    }

    /**
     * 保存友情链接 (API)
     */
    public function saveFriendLinks()
    {
        $links = $this->request->post('links', []);

        $exists = SystemConfig::where('code', 'friend_links')->find();
        if ($exists) {
            $exists->value = json_encode($links, JSON_UNESCAPED_UNICODE);
            $exists->save();
        } else {
            SystemConfig::create([
                'group' => 'url',
                'name'  => '友情链接',
                'code'  => 'friend_links',
                'type'  => 'textarea',
                'value' => json_encode($links, JSON_UNESCAPED_UNICODE),
                'sort'  => 20,
            ]);
        }

        SystemConfig::refreshCache();
        $this->log('保存友情链接', '更新了友情链接');
        return $this->success(null, '友情链接已保存');
    }

    /**
     * 递归扁平化树形结构
     */
    protected function flattenTree(array $tree, int $level = 0): array
    {
        $result = [];
        foreach ($tree as $item) {
            $item['_level'] = $level;
            $children = $item['children'] ?? [];
            unset($item['children']);
            $result[] = $item;
            if (!empty($children)) {
                $result = array_merge($result, $this->flattenTree($children, $level + 1));
            }
        }
        return $result;
    }

    /**
     * 获取可用的首页模板列表 (API)
     */
    public function templates()
    {
        $templates = [];
        $templateDir = app()->getRootPath() . 'view' . DIRECTORY_SEPARATOR;

        // 扫描 view 目录下的模板文件
        $files = glob($templateDir . '*.html');
        if ($files === false) $files = [];
        
        // 也扫描 view/index 目录
        $indexFiles = glob($templateDir . 'index' . DIRECTORY_SEPARATOR . '*.html');
        if ($indexFiles === false) $indexFiles = [];

        $allFiles = array_merge($files, $indexFiles);

        foreach ($allFiles as $file) {
            $relative = str_replace($templateDir, '', $file);
            $relative = str_replace('\\', '/', $relative);
            $templates[] = [
                'path' => $relative,
                'name' => basename($relative, '.html'),
                'size' => filesize($file),
            ];
        }

        return $this->success($templates);
    }

    /**
     * 获取配置名称
     */
    protected function getConfigName(string $code): string
    {
        $map = [
            'url_mode'            => 'URL 模式',
            'html_dir'            => 'HTML 保存目录',
            'channel_name_rule'   => '栏目页命名规则',
            'content_name_rule'   => '内容页命名规则',
            'channel_title_rule'  => '栏目标题规则',
            'content_title_rule'  => '内容标题规则',
            'title_separator'     => '标题连接符',
            'update_homepage'     => '更新首页',
            'update_channel'      => '更新相关栏目',
            'update_neighbors'    => '更新上下篇',
            'url_html_suffix'     => 'URL 后缀',
            'homepage_template'   => '首页模板文件',
            'homepage_path'       => '首页输出路径',
            'homepage_mode'       => '首页显示模式',
            'channel_page_size'   => '栏目每页条数',
            'channel_update_children' => '更新子栏目',
            'content_page_size'   => '文档每页条数',
            'generate_mode'       => '生成模式',
        ];
        return $map[$code] ?? $code;
    }

    /**
     * 获取配置排序号
     */
    protected function getConfigSort(string $code): int
    {
        $sortMap = [
            'url_mode'          => 1,
            'html_dir'          => 2,
            'channel_name_rule' => 3,
            'content_name_rule' => 4,
            'channel_title_rule'=> 5,
            'content_title_rule'=> 6,
            'title_separator'   => 7,
            'url_html_suffix'   => 8,
            'update_homepage'   => 9,
            'update_channel'    => 10,
            'update_neighbors'  => 11,
            'homepage_template' => 12,
            'homepage_path'     => 13,
            'homepage_mode'     => 14,
            'channel_page_size' => 15,
            'channel_update_children' => 16,
            'content_page_size' => 17,
            'generate_mode'     => 18,
        ];
        return $sortMap[$code] ?? 99;
    }
}
