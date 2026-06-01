<?php
// 应用公共文件
// 本文件会被 ThinkPHP 框架自动加载，所有函数可在全局使用

use think\facade\Log;

if (!function_exists('success_json')) {
    /**
     * 统一成功响应（非控制器场景使用）
     */
    function success_json($data = null, string $message = '操作成功', int $code = 200): \think\Response
    {
        return json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }
}

if (!function_exists('error_json')) {
    /**
     * 统一失败响应（非控制器场景使用）
     */
    function error_json(string $message = '操作失败', int $code = 400, $data = null): \think\Response
    {
        return json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }
}

if (!function_exists('format_bytes')) {
    /**
     * 格式化字节数
     */
    function format_bytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $unitIndex = 0;
        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }
        return round($bytes, $precision) . ' ' . $units[$unitIndex];
    }
}

if (!function_exists('random_str')) {
    /**
     * 生成随机字符串
     */
    function random_str(int $length = 16, string $pool = ''): string
    {
        if (empty($pool)) {
            $pool = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        }
        $max = strlen($pool) - 1;
        $result = '';
        for ($i = 0; $i < $length; $i++) {
            $result .= $pool[random_int(0, $max)];
        }
        return $result;
    }
}

if (!function_exists('tree')) {
    /**
     * 列表转树形结构
     * @param array  $list      原始列表
     * @param string $pk        主键字段名
     * @param string $pid       父级字段名
     * @param string $child     子节点键名
     * @param int    $root      根节点父级值
     */
    function tree(array $list, string $pk = 'id', string $pid = 'parent_id', string $child = 'children', int $root = 0): array
    {
        $tree = [];
        $map = [];
        foreach ($list as $key => $item) {
            $map[$item[$pk]] = &$list[$key];
        }
        foreach ($list as $key => $item) {
            $parentId = $item[$pid] ?? 0;
            if ($parentId == $root) {
                $tree[] = &$list[$key];
            } elseif (isset($map[$parentId])) {
                if (!isset($map[$parentId][$child])) {
                    $map[$parentId][$child] = [];
                }
                $map[$parentId][$child][] = &$list[$key];
            }
        }
        return $tree;
    }
}

if (!function_exists('mask_phone')) {
    /**
     * 手机号脱敏
     */
    function mask_phone(string $phone): string
    {
        if (strlen($phone) >= 7) {
            return substr($phone, 0, 3) . '****' . substr($phone, -4);
        }
        return $phone;
    }
}

if (!function_exists('mask_email')) {
    /**
     * 邮箱脱敏
     */
    function mask_email(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) === 2) {
            $name = $parts[0];
            $len = strlen($name);
            if ($len <= 2) {
                return $name[0] . '***@' . $parts[1];
            }
            return $name[0] . '***' . $name[$len - 1] . '@' . $parts[1];
        }
        return $email;
    }
}

if (!function_exists('safe_log')) {
    /**
     * 安全日志记录（统一入口，自动附加请求上下文）
     */
    function safe_log(string $level, string $message, array $context = []): void
    {
        $defaultContext = [
            'uri' => request()->url(),
            'method' => request()->method(),
            'ip' => request()->ip(),
            'time' => date('Y-m-d H:i:s'),
        ];
        $context = array_merge($defaultContext, $context);
        Log::record($message, $level);
        Log::write($message . ' | ' . json_encode($context, JSON_UNESCAPED_UNICODE), $level);
    }
}
