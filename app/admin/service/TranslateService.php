<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\Language;
use app\admin\model\Translation;

/**
 * 翻译服务
 */
class TranslateService
{
    /**
     * 当前语言代码
     */
    protected static ?string $currentLang = null;
    
    /**
     * 翻译缓存
     */
    protected static array $cache = [];
    
    /**
     * 默认语言代码
     */
    public static function getDefaultLang(): string
    {
        $lang = Language::where('is_default', 1)->find();
        return $lang ? $lang->code : 'zh-cn';
    }
    
    /**
     * 获取当前语言
     */
    public static function getCurrentLang(): string
    {
        if (self::$currentLang === null) {
            self::$currentLang = self::detectLang();
        }
        
        return self::$currentLang;
    }
    
    /**
     * 设置当前语言
     */
    public static function setCurrentLang(string $langCode): void
    {
        self::$currentLang = $langCode;
        // 清除缓存
        self::$cache = [];
    }
    
    /**
     * 检测语言
     */
    protected static function detectLang(): string
    {
        // 1. 优先从请求参数获取
        $paramLang = request()->param('lang', '');
        if ($paramLang) {
            $lang = Language::where('code', $paramLang)->where('status', 1)->find();
            if ($lang) {
                return $lang->code;
            }
        }
        
        // 2. 从 Cookie 获取
        $cookieLang = cookie('admin_lang', '');
        if ($cookieLang) {
            $lang = Language::where('code', $cookieLang)->where('status', 1)->find();
            if ($lang) {
                return $lang->code;
            }
        }
        
        // 3. 从请求头 Accept-Language 获取
        $acceptLang = request()->header('Accept-Language', '');
        if ($acceptLang) {
            $langs = Language::where('status', 1)->column('code');
            foreach ($langs as $lang) {
                if (stripos($acceptLang, $lang) !== false) {
                    return $lang;
                }
            }
        }
        
        // 4. 返回默认语言
        return self::getDefaultLang();
    }
    
    /**
     * 获取翻译
     */
    public static function get(string $key, string $default = null, string $module = 'common'): string
    {
        $langCode = self::getCurrentLang();
        $cacheKey = $langCode . ':' . $module;
        
        // 如果缓存不存在，加载翻译
        if (!isset(self::$cache[$cacheKey])) {
            self::loadTranslations($langCode, $module);
        }
        
        // 查找翻译
        $fullKey = $module . '.' . $key;
        
        if (isset(self::$cache[$cacheKey][$fullKey]) && self::$cache[$cacheKey][$fullKey] !== '') {
            return self::$cache[$cacheKey][$fullKey];
        }
        
        // 如果是默认语言，直接返回 key
        if ($langCode === self::getDefaultLang()) {
            return $default ?? $key;
        }
        
        // 非默认语言且没有翻译，返回 key
        return $default ?? $key;
    }
    
    /**
     * 加载翻译到缓存
     */
    protected static function loadTranslations(string $langCode, string $module): void
    {
        $cacheKey = $langCode . ':' . $module;
        
        if (isset(self::$cache[$cacheKey])) {
            return;
        }
        
        $translations = Translation::getTranslations($langCode, 'admin');
        
        self::$cache[$cacheKey] = $translations;
    }
    
    /**
     * 预加载所有模块翻译（一次查询，按模块拆分缓存）
     */
    public static function preloadAll(string $langCode): void
    {
        // 一次查询获取全部翻译
        $allTranslations = Translation::getTranslations($langCode, 'admin');
        
        if (empty($allTranslations)) {
            return;
        }
        
        // 按模块拆分缓存
        $byModule = [];
        foreach ($allTranslations as $key => $value) {
            $dotPos = strpos($key, '.');
            if ($dotPos !== false) {
                $module = substr($key, 0, $dotPos);
                $byModule[$module][$key] = $value;
            } else {
                // 无模块前缀的 key 归入 common
                $byModule['common'][$key] = $value;
            }
        }
        
        foreach ($byModule as $module => $translations) {
            $cacheKey = $langCode . ':' . $module;
            self::$cache[$cacheKey] = $translations;
        }
    }
    
    /**
     * 获取所有翻译（用于前端）
     */
    public static function getAllForFrontend(string $langCode = null): array
    {
        if ($langCode === null) {
            $langCode = self::getCurrentLang();
        }
        
        $defaultLang = self::getDefaultLang();
        
        // 如果是默认语言，返回空数组（前端直接使用中文原文）
        if ($langCode === $defaultLang) {
            return [];
        }
        
        // 获取当前语言的翻译
        return Translation::getTranslations($langCode, 'admin');
    }
    
    /**
     * 获取菜单翻译（key 为中文菜单名，value 为目标语言译文）
     */
    public static function getMenuTranslations(string $langCode = null): array
    {
        if ($langCode === null) {
            $langCode = self::getCurrentLang();
        }
        
        $defaultLang = self::getDefaultLang();
        if ($langCode === $defaultLang) {
            return [];
        }
        
        $cacheKey = $langCode . ':menu';
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }
        
        $translations = Translation::getTranslations($langCode, 'admin');
        $menuTranslations = [];
        foreach ($translations as $key => $value) {
            if (strpos($key, 'menu.') === 0) {
                $menuTranslations[substr($key, 5)] = $value;
            }
        }
        
        self::$cache[$cacheKey] = $menuTranslations;
        return $menuTranslations;
    }
    
    /**
     * 获取可用语言列表
     */
    public static function getAvailableLangs(): array
    {
        return Language::where('status', 1)
            ->order('sort', 'asc')
            ->select()
            ->toArray();
    }
    
    /**
     * 切换语言
     */
    public static function switchLang(string $langCode): bool
    {
        $lang = Language::where('code', $langCode)->where('status', 1)->find();
        
        if (!$lang) {
            return false;
        }
        
        self::setCurrentLang($langCode);
        
        // 设置 Cookie
        cookie('admin_lang', $langCode, [
            'expire' => time() + 86400 * 30, // 30天
            'path' => '/',
            'secure' => false,
            'httponly' => false,
        ]);
        
        return true;
    }
}
