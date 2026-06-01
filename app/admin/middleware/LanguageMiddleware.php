<?php
declare(strict_types=1);

namespace app\admin\middleware;

use app\admin\service\TranslateService;

/**
 * 多语言中间件
 */
class LanguageMiddleware
{
    public function handle($request, \Closure $next)
    {
        // 检测并设置当前语言
        $langCode = TranslateService::getCurrentLang();
        
        // 预加载翻译到缓存
        TranslateService::preloadAll($langCode);
        
        // 将翻译数据注入到视图
        $translations = TranslateService::getAllForFrontend($langCode);
        $availableLangs = TranslateService::getAvailableLangs();
        
        // 通过 request 传递翻译数据给视图
        $request->langCode = $langCode;
        $request->translations = $translations;
        $request->availableLangs = $availableLangs;
        
        $response = $next($request);
        
        // 如果是视图渲染，将翻译数据注入
        if ($response instanceof \think\Response && method_exists($response, 'getContent')) {
            // JSON 响应不处理
            return $response;
        }
        
        return $response;
    }
}
