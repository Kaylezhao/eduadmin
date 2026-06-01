<?php
declare(strict_types=1);

namespace app\admin\taglib;

use app\admin\service\TranslateService;

/**
 * 多语言标签库
 */
class Lang
{
    /**
     * 翻译标签
     * 用法: {lang name="save" module="common"}
     */
    public function lang($tag, $content)
    {
        $name = $tag['name'] ?? '';
        $module = $tag['module'] ?? 'common';
        $default = $tag['default'] ?? '';
        
        if (empty($name)) {
            return $content;
        }
        
        // 生成变量名来存储翻译结果
        $var = '$_lang_' . md5($name . $module . uniqid());
        
        $php = '<?php ';
        $php .= $var . ' = \\app\\admin\\service\\TranslateService::get(';
        $php .= '"' . addslashes($name) . '", ';
        $php .= '"' . addslashes($default) . '", ';
        $php .= '"' . addslashes($module) . '"';
        $php .= '); ';
        $php .= 'echo ' . $var . '; ';
        $php .= '?>';
        
        return $php;
    }
    
    /**
     * 语言切换链接
     * 用法: {lang_switch /}
     */
    public function langSwitch($tag, $content)
    {
        $php = '<?php ';
        $php .= 'echo \\app\\admin\\service\\TranslateService::getCurrentLang();';
        $php .= '?>';
        
        return $php;
    }
}
