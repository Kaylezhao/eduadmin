<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 操作日志模型
 */
class AdminLog extends Model
{
    protected $name = 'admin_log';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id' => 'integer',
        'admin_id' => 'integer',
        'execute_time' => 'integer',
        'create_time' => 'datetime',
    ];

    /**
     * 记录日志
     */
    public static function record(array $data): void
    {
        self::create($data);
    }

    /**
     * 清理旧日志
     */
    public static function clear(int $days = 30): int
    {
        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        return self::where('create_time', '<', $date)->delete();
    }

    /**
     * 搜索器：管理员
     */
    public function searchAdminIdAttr($query, $value)
    {
        return $value ? $query->where('admin_id', $value) : $query;
    }

    /**
     * 搜索器：模块
     */
    public function searchModuleAttr($query, $value)
    {
        return $value ? $query->where('module', $value) : $query;
    }

    /**
     * 搜索器：时间范围
     */
    public function searchDateRangeAttr($query, $value)
    {
        if (!empty($value) && is_array($value) && count($value) == 2) {
            return $query->whereBetweenTime('create_time', $value[0], $value[1]);
        }
        return $query;
    }

    /**
     * 关联管理员
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'id');
    }

    /**
     * 获取类型文本
     */
    public function getTypeTextAttr($value, $data)
    {
        $types = [
            1 => '登录',
            2 => '登出',
            3 => '创建',
            4 => '更新',
            5 => '删除',
            6 => '其他',
        ];
        return $types[$data['type'] ?? 0] ?? '其他';
    }

    /**
     * 搜索器：类型（支持字符串 key 和整型 value）
     */
    public function searchTypeAttr($query, $value)
    {
        if ($value === '') return $query;
        // 字符串转整型
        $map = ['login' => 1, 'logout' => 2, 'create' => 3, 'update' => 4, 'delete' => 5, 'other' => 6];
        $typeVal = $map[$value] ?? (is_numeric($value) ? (int)$value : 0);
        if ($typeVal > 0) {
            return $query->where('type', $typeVal);
        }
        return $query;
    }
}
