<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 系统配置模型
 */
class SystemConfig extends Model
{
    protected $name = 'system_config';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id' => 'integer',
        'sort' => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    /**
     * 缓存键名
     */
    protected static $cacheKey = 'system_config';

    /**
     * 获取所有配置（按分组）
     */
    public static function getAllByGroup(): array
    {
        $list = self::order('sort', 'asc')->select();
        $result = [];
        foreach ($list as $item) {
            $result[$item['group']][] = $item;
        }
        return $result;
    }

    /**
     * 获取配置值
     */
    public static function getConfigValue(string $code, $default = null)
    {
        $config = self::where('code', $code)->find();
        return $config ? $config['value'] : $default;
    }

    /**
     * 设置配置值
     */
    public static function setValue(string $code, $value): bool
    {
        return self::where('code', $code)->update(['value' => $value]) !== false;
    }

    /**
     * 批量设置配置
     */
    public static function setValues(array $data): bool
    {
        foreach ($data as $code => $value) {
            self::setValue($code, $value);
        }
        return true;
    }

    /**
     * 获取缓存的配置
     */
    public static function getCache(): array
    {
        return cache(self::$cacheKey) ?: [];
    }

    /**
     * 刷新缓存
     */
    public static function refreshCache(): void
    {
        $list = self::column('value', 'code');
        cache(self::$cacheKey, $list, 3600);
    }

    /**
     * 清除缓存
     */
    public static function clearCache(): void
    {
        cache(self::$cacheKey, null);
    }

    /**
     * 搜索器：配置分组
     */
    public function searchGroupAttr($query, $value)
    {
        return $value ? $query->where('group', $value) : $query;
    }

    /**
     * 搜索器：配置名称
     */
    public function searchNameAttr($query, $value)
    {
        return $value ? $query->where('name', 'like', '%' . $value . '%') : $query;
    }
}
