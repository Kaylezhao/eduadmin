<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\CmsModel;
use app\admin\model\CmsTag;
use app\admin\model\CmsPostTag;
use think\facade\Db;

/**
 * 内容处理服务
 * 
 * 封装 CMS 内容的辅助处理逻辑，从 CmsContent 控制器中抽离：
 * - 远程图片本地化（含 SSRF 防护）
 * - 外链清洗
 * - 扩展字段数据读写
 * - 标签同步
 */
class ContentProcessorService
{
    /**
     * 远程图片本地化：将正文中的外部图片下载到本地
     * 
     * 安全措施：
     * - 启用 SSL 验证，防止中间人攻击
     * - 禁止访问内网 IP（SSRF 防护）
     * - 下载后验证为合法图片文件
     * - 限制重定向次数，检查重定向后目标
     * 
     * @param string $html   正文 HTML
     * @param string $domain 当前站点域名
     * @return string 处理后的 HTML
     */
    public function localizeRemoteImages(string $html, string $domain): string
    {
        $uploadBase = public_path() . 'uploads';

        return preg_replace_callback(
            '/<img[^>]+src=["\'](https?:\/\/[^"\']+)["\']/i',
            function ($matches) use ($domain, $uploadBase) {
                $url = $matches[1];
                if (str_starts_with($url, $domain) || str_starts_with($url, '/')) {
                    return $matches[0];
                }

                $host = parse_url($url, PHP_URL_HOST);
                if (!$host) return $matches[0];

                $ip = gethostbyname($host);
                if ($this->isPrivateIp($ip)) {
                    \think\facade\Log::warning("[SSRF] 远程图片本地化被拦截，目标为内网地址: {$url} -> {$ip}");
                    return $matches[0];
                }

                try {
                    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
                    if (empty($ext) || strlen($ext) > 5) $ext = 'jpg';
                    $allowed = ['jpg','jpeg','png','gif','webp','bmp'];
                    if (!in_array(strtolower($ext), $allowed)) $ext = 'jpg';

                    $dateDir = date('Ymd');
                    $saveDir = $uploadBase . '/' . $dateDir;
                    if (!is_dir($saveDir)) mkdir($saveDir, 0755, true);

                    $fileName = md5($url) . '.' . $ext;
                    $savePath = $saveDir . '/' . $fileName;
                    $localUrl = '/uploads/' . $dateDir . '/' . $fileName;

                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_MAXREDIRS      => 3,
                        CURLOPT_TIMEOUT        => 10,
                        CURLOPT_SSL_VERIFYPEER => true,
                        CURLOPT_SSL_VERIFYHOST => 2,
                        CURLOPT_USERAGENT      => 'Mozilla/5.0',
                    ]);
                    $imgData = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
                    curl_close($ch);

                    if ($finalUrl && $finalUrl !== $url) {
                        $finalHost = parse_url($finalUrl, PHP_URL_HOST);
                        $finalIp = $finalHost ? gethostbyname($finalHost) : '';
                        if ($finalIp && $this->isPrivateIp($finalIp)) {
                            \think\facade\Log::warning("[SSRF] 重定向到内网地址被拦截: {$url} -> {$finalUrl}");
                            return $matches[0];
                        }
                    }

                    if ($httpCode === 200 && $imgData && strlen($imgData) > 100) {
                        $imgInfo = @getimagesizefromstring($imgData);
                        if ($imgInfo === false) {
                            \think\facade\Log::warning("[SSRF] 下载内容非合法图片，跳过: {$url}");
                            return $matches[0];
                        }

                        file_put_contents($savePath, $imgData);
                        return str_replace($url, $localUrl, $matches[0]);
                    }
                } catch (\Throwable $e) {
                    \think\facade\Log::error('远程图片本地化失败: ' . $e->getMessage() . ' URL: ' . $url);
                }
                return $matches[0];
            },
            $html
        ) ?: $html;
    }

    /**
     * 清除非本站链接：将正文中的外部链接转为纯文本
     * 
     * @param string $html   正文 HTML
     * @param string $domain 当前站点域名
     * @return string 处理后的 HTML
     */
    public function cleanExternalLinks(string $html, string $domain): string
    {
        $host = parse_url($domain, PHP_URL_HOST);

        return preg_replace_callback(
            '/<a[^>]+href=["\'](https?:\/\/[^"\']+)["\'][^>]*>(.*?)<\/a>/is',
            function ($matches) use ($domain, $host) {
                $url = $matches[1];
                if (
                    str_starts_with($url, '/') ||
                    str_starts_with($url, '#') ||
                    str_starts_with($url, 'javascript:') ||
                    str_starts_with($url, $domain) ||
                    ($host && str_contains(parse_url($url, PHP_URL_HOST) ?: '', $host))
                ) {
                    return $matches[0];
                }
                return $matches[2];
            },
            $html
        ) ?: $html;
    }

    /**
     * 保存自定义字段数据到扩展表
     * 
     * @param int   $contentId 内容ID
     * @param int   $modelId   模型ID
     * @param mixed $fieldData 字段数据（数组或 JSON 字符串）
     */
    public function saveExtendData(int $contentId, int $modelId, mixed $fieldData): void
    {
        $model = CmsModel::find($modelId);
        if (!$model || empty($model->slug)) {
            return;
        }

        $tableName = 'cms_content_' . $model->slug;

        if (is_string($fieldData)) {
            $fieldData = json_decode($fieldData, true);
        }

        if (empty($fieldData) || !is_array($fieldData)) {
            return;
        }

        try {
            $exists = count(Db::query("SHOW TABLES LIKE '{$tableName}'")) > 0;
            if (!$exists) {
                return;
            }

            $record = Db::name($tableName)->where('content_id', $contentId)->find();
            $saveData = array_merge($fieldData, ['content_id' => $contentId]);

            if ($record) {
                Db::name($tableName)->where('content_id', $contentId)->update($saveData);
            } else {
                Db::name($tableName)->insert($saveData);
            }
        } catch (\Throwable $e) {
            \think\facade\Log::error('扩展字段保存失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取自定义字段数据（从扩展表读取）
     * 
     * @param int    $contentId  内容ID
     * @param string $modelSlug  模型标识
     * @return array
     */
    public function getExtendData(int $contentId, string $modelSlug): array
    {
        $tableName = 'cms_content_' . $modelSlug;
        try {
            $record = Db::name($tableName)->where('content_id', $contentId)->find();
            if ($record) {
                unset($record['content_id'], $record['id']);
                return $record ?: [];
            }
        } catch (\Throwable $e) {}
        return [];
    }

    /**
     * 通过标签名称同步内容标签关联
     * 
     * @param int   $contentId 内容ID
     * @param array $tagNames  标签名称数组
     */
    public function syncContentTagsByName(int $contentId, array $tagNames): void
    {
        CmsPostTag::where('post_id', $contentId)->delete();

        if (empty($tagNames)) {
            return;
        }

        foreach ($tagNames as $name) {
            $name = trim((string)$name);
            if (empty($name)) continue;

            try {
                $tag = CmsTag::findOrCreateByName($name);
                CmsPostTag::create(['post_id' => $contentId, 'tag_id' => $tag->id]);
                CmsTag::syncCount($tag->id);
            } catch (\Throwable $e) {
                // 标签创建失败不阻断主流程
            }
        }
    }

    /**
     * 判断 IP 是否为内网/私有地址（SSRF 防护）
     */
    public function isPrivateIp(string $ip): bool
    {
        if (empty($ip) || $ip === '0.0.0.0') return true;

        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return true;
        }

        if (str_starts_with($ip, '169.254.')) return true;

        return false;
    }
}
