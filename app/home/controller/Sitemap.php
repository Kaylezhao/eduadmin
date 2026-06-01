<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\service\SitemapService;
use think\Response;

/**
 * SEO 工具控制器
 * 提供 sitemap.xml、robots.txt 等 SEO 资源
 */
class Sitemap
{
    /**
     * 生成并输出 sitemap.xml
     */
    public function index()
    {
        $service = new SitemapService();
        $path = $service->generate();

        // 读取生成的文件内容
        $xml = file_get_contents($path);

        return Response::create($xml, 'xml', 200)
            ->header([
                'Content-Type' => 'application/xml; charset=utf-8',
                'Cache-Control' => 'public, max-age=3600',
            ]);
    }

    /**
     * 输出 robots.txt
     */
    public function robots()
    {
        $domain = request()->domain();
        $txt = "# robots.txt for EduAdmin\n";
        $txt .= "User-agent: *\n";
        $txt .= "Allow: /\n";
        $txt .= "Disallow: /admin/\n";
        $txt .= "Disallow: /api/admin/\n";
        $txt .= "Disallow: /static/admin/\n";
        $txt .= "Sitemap: {$domain}/sitemap.xml\n";

        return Response::create($txt, 'text', 200)
            ->header(['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
