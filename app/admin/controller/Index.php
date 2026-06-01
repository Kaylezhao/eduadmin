<?php
declare(strict_types=1);

namespace app\admin\controller;

use think\facade\Db;
use think\facade\Cache;

/**
 * 后台首页控制器
 */
class Index extends BaseController
{
    /**
     * 后台首页 - 主框架
     */
    public function index()
    {
        // 加载主框架页面（/ 前缀跳过控制器名拼接）
        return view('/main');
    }

    /**
     * 主内容页 (iframe 内页) - 控制台
     */
    public function dashboard()
    {
        return view('index/index');
    }

    // ===================== 控制台 API =====================

    /**
     * 获取统计数据（缓存60秒，单次聚合查询替代11次独立查询）
     */
    public function dashboardStats()
    {
        $stats = Cache::remember('dashboard:stats', function () {
            $result = Db::query('
                SELECT
                    (SELECT COUNT(*) FROM cms_content WHERE delete_time IS NULL) as articles,
                    (SELECT COUNT(*) FROM cms_content WHERE status = 2 AND delete_time IS NULL) as published,
                    (SELECT COUNT(*) FROM cms_content WHERE status IN (0,1) AND delete_time IS NULL) as drafts,
                    (SELECT COUNT(*) FROM cms_content WHERE COALESCE(published_at, create_time) >= CURDATE() AND delete_time IS NULL) as today_articles,
                    (SELECT COUNT(*) FROM comment) as comments,
                    (SELECT COUNT(*) FROM comment WHERE status = 0) as pending_comments,
                    (SELECT COUNT(*) FROM cms_channel) as categories,
                    (SELECT COUNT(*) FROM cms_model) as models,
                    (SELECT COUNT(*) FROM attachment) as attachments,
                    (SELECT COUNT(*) FROM admin) as admins,
                    (SELECT COUNT(*) FROM admin WHERE last_login_time >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)) as online
            ');
            $row = $result[0] ?? [];

            return [
                'articles'         => (int)($row['articles'] ?? 0),
                'published'        => (int)($row['published'] ?? 0),
                'drafts'           => (int)($row['drafts'] ?? 0),
                'today_articles'   => (int)($row['today_articles'] ?? 0),
                'comments'         => (int)($row['comments'] ?? 0),
                'pending_comments' => (int)($row['pending_comments'] ?? 0),
                'categories'       => (int)($row['categories'] ?? 0),
                'models'           => (int)($row['models'] ?? 0),
                'attachments'      => (int)($row['attachments'] ?? 0),
                'admins'           => (int)($row['admins'] ?? 0),
                'online'           => (int)($row['online'] ?? 0),
            ];
        }, 60);

        return $this->success($stats);
    }

    /**
     * 最近7天内容趋势（单次 GROUP BY 查询替代7次循环查询）
     * 优先使用 published_at，为空时回退到 create_time
     */
    public function dashboardTrend()
    {
        $days  = 7;
        $startDate = date('Y-m-d', strtotime("-{$days} days"));

        // 单次查询，按日期分组统计（使用 COALESCE 优先取发布时间）
        $rows = Db::name('cms_content')
            ->field('DATE(COALESCE(published_at, create_time)) as dt, COUNT(*) as cnt')
            ->where(function ($query) use ($startDate) {
                $query->where('published_at', '>=', $startDate . ' 00:00:00')
                      ->whereOr(function ($q) use ($startDate) {
                          $q->whereNull('published_at')
                            ->where('create_time', '>=', $startDate . ' 00:00:00');
                      });
            })
            ->whereNull('delete_time')
            ->group('dt')
            ->order('dt', 'asc')
            ->cache(60)
            ->select()
            ->toArray();

        // 构建日期 → 计数映射
        $countMap = [];
        foreach ($rows as $row) {
            $countMap[$row['dt']] = (int) $row['cnt'];
        }

        $dates  = [];
        $counts = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $dates[]  = substr($date, 5);
            $counts[] = $countMap[$date] ?? 0;
        }

        return $this->success([
            'dates'  => $dates,
            'counts' => $counts,
        ]);
    }

    /**
     * 最新内容
     */
    public function dashboardLatest()
    {
        $limit = (int) $this->request->get('limit', 5);

        $list = Db::name('cms_content')
            ->alias('a')
            ->leftJoin('cms_channel c', 'a.channel_id = c.id')
            ->leftJoin('admin u', 'a.created_by = u.id')
            ->field('a.id, a.title, a.status, a.create_time, a.author, c.name as channel_name, u.nickname as author_name')
            ->whereNull('a.delete_time')
            ->order('a.create_time', 'desc')
            ->limit($limit)
            ->cache(60)
            ->select()
            ->toArray();

        return $this->success($list);
    }

    /**
     * 待处理事项
     */
    public function dashboardPending()
    {
        $pending = [
            'pending_articles' => Db::name('cms_content')->where('status', 1)->whereNull('delete_time')->cache(30)->count(),
            'pending_comments' => Db::name('comment')->where('status', 0)->cache(30)->count(),
            'total' => 0,
        ];

        $pending['total'] = $pending['pending_articles'] + $pending['pending_comments'];

        return $this->success($pending);
    }

    /**
     * 系统信息
     */
    public function dashboardSystem()
    {
        $system = [
            'php_version' => PHP_VERSION,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'thinkphp_version' => \think\App::VERSION,
            'db_version' => $this->getDbVersion(),
            'os' => PHP_OS,
            'server_time' => date('Y-m-d H:i:s'),
        ];

        return $this->success($system);
    }

    /**
     * 获取数据库版本
     */
    private function getDbVersion()
    {
        try {
            return Db::query('SELECT VERSION() as version')[0]['version'] ?? 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }
}
