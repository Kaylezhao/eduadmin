<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\SystemConfig;
use think\facade\View;

/**
 * 前台控制器公共 Trait
 * 提供站点配置读取和公共变量赋值
 * 
 * 性能优化：使用 SystemConfig 模型的内置缓存，避免每次页面请求都直连数据库
 */
trait CommonTrait
{
    /**
     * 安全过滤输入参数（防XSS）
     */
    protected function filterInput(string $key, string $default = ''): string
    {
        return htmlspecialchars(input($key, $default), ENT_QUOTES, 'UTF-8');
    }

    /**
     * 安全过滤整数输入
     */
    protected function filterInt(string $key, int $default = 0): int
    {
        return (int)input($key, $default);
    }

    /**
     * 获取站点配置值（优先从模型缓存读取）
     */
    protected function getConfig(string $code, string $default = ''): string
    {
        try {
            $cache = SystemConfig::getCache();
            if (!empty($cache) && isset($cache[$code])) {
                return (string)$cache[$code];
            }
        } catch (\Throwable $e) {
            \think\facade\Log::warning('读取配置缓存失败: ' . $e->getMessage());
        }

        // 缓存未命中时回退到单条查询
        try {
            $value = SystemConfig::getConfigValue($code);
            return $value !== null ? (string)$value : $default;
        } catch (\Throwable $e) {
            \think\facade\Log::error('读取配置失败: ' . $e->getMessage(), ['code' => $code]);
            return $default;
        }
    }

    /**
     * 批量获取多个配置（优先从模型缓存读取）
     */
    protected function getConfigs(array $codes, array $defaults = []): array
    {
        // 优先从缓存获取全量配置
        try {
            $cache = SystemConfig::getCache();
            if (!empty($cache)) {
                $result = [];
                foreach ($codes as $i => $code) {
                    $default = $defaults[$code] ?? $defaults[$i] ?? '';
                    $result[$code] = isset($cache[$code]) ? (string)$cache[$code] : $default;
                }
                return $result;
            }
        } catch (\Throwable $e) {
            \think\facade\Log::warning('读取配置缓存失败: ' . $e->getMessage());
        }

        // 缓存未命中时回退到批量DB查询
        try {
            $rows = \think\facade\Db::name('system_config')
                ->whereIn('code', $codes)
                ->column('value', 'code');
        } catch (\Throwable $e) {
            \think\facade\Log::error('批量读取配置失败: ' . $e->getMessage());
            $rows = [];
        }
        $result = [];
        foreach ($codes as $i => $code) {
            $default = $defaults[$code] ?? $defaults[$i] ?? '';
            $result[$code] = isset($rows[$code]) ? (string)$rows[$code] : $default;
        }
        return $result;
    }

    /**
     * 赋值所有页面公共变量（供 base.html 使用）
     */
    protected function assignCommon(): void
    {
        $configs = $this->getConfigs([
            'site_name',
            'site_description',
            'site_copyright',
            'contact_phone',
            'contact_email',
            'contact_address',
            'footer_description',
            'beian_number',
            'beian_url',
        ], [
            'site_name'        => 'EduAdmin',
            'site_description' => '专业的教育管理系统，助力教育机构数字化转型',
            'site_copyright'   => 'EduAdmin 教育管理系统',
            'contact_phone'    => '400-888-8888',
            'contact_email'    => 'contact@eduadmin.com',
            'contact_address'  => '北京市海淀区中关村',
            'footer_description' => '专业的教育管理系统，帮助教育机构实现数字化、智能化管理，提升教学质量和运营效率。',
            'beian_number'     => '',
            'beian_url'        => '',
        ]);

        View::assign([
            'siteName'        => $configs['site_name'] ?: 'EduAdmin',
            'siteDescription' => $configs['site_description'],
            'copyrightText'   => $configs['site_copyright'],
            'contactPhone'    => $configs['contact_phone'],
            'contactEmail'    => $configs['contact_email'],
            'contactAddress'  => $configs['contact_address'],
            'footerDesc'      => $configs['footer_description'],
            'beianNumber'     => $configs['beian_number'],
            'beianUrl'        => $configs['beian_url'],
        ]);
    }
}
