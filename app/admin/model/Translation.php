<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 翻译模型
 */
class Translation extends Model
{
    protected $name = 'translation';
    
    protected $pk = 'id';
    
    protected $autoWriteTimestamp = 'datetime';
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    
    /**
     * 根据语言代码和应用获取翻译数据
     */
    public static function getTranslations(string $langCode, string $app = 'admin'): array
    {
        $list = self::where('lang_code', $langCode)
            ->where('app', $app)
            ->select();
        
        $translations = [];
        foreach ($list as $item) {
            $key = $item->module . '.' . $item->lang_key;
            $translations[$key] = $item->lang_value;
        }
        
        return $translations;
    }
    
    /**
     * 批量保存翻译
     */
    public static function batchSave(string $langCode, string $app, array $data): bool
    {
        foreach ($data as $module => $items) {
            foreach ($items as $key => $value) {
                self::updateOrCreate(
                    [
                        'lang_code' => $langCode,
                        'app' => $app,
                        'module' => $module,
                        'lang_key' => $key,
                    ],
                    [
                        'lang_value' => $value,
                    ]
                );
            }
        }
        
        return true;
    }
    
    /**
     * 获取模块的翻译统计
     */
    public static function getModuleStats(string $langCode, string $app = 'admin'): array
    {
        $list = self::where('lang_code', $langCode)
            ->where('app', $app)
            ->field('module, COUNT(*) as count')
            ->group('module')
            ->select();
        
        $stats = [];
        foreach ($list as $item) {
            $stats[$item->module] = $item->count;
        }
        
        return $stats;
    }
}
