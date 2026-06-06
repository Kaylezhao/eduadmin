<?php

/**
 * admin 应用路由入口
 *
 * 路由按业务模块拆分为独立文件，统一在此文件中加载：
 *   - auth.php        认证/登出（公开路由）
 *   - dashboard.php   个人中心/控制台（需认证）
 *   - system.php      管理员/角色/权限/部门（需认证）
 *   - cms.php         CMS 模型/栏目/内容/URL配置（需认证）
 *   - media.php       附件/广告/广告位（需认证）
 *   - interaction.php 评论/多语言/日志/通知（需认证）
 *   - lead.php        客户线索管理（需认证）
 *   - operations.php  备份/首页管理/系统配置（需认证）
 *
 * 注意：多应用模式下，URL 前缀 admin 已被解析为应用名，
 * 所以这里的路由不需要再加 admin 前缀。
 */

// 加载公开路由（登录/登出/验证码）
require __DIR__ . '/modules/auth.php';

// ===================== 需要认证的路由 =====================
// 注意：ThinkPHP 8 中正确写法是 Route::group()->middleware()
\think\facade\Route::group(function () {

    require __DIR__ . '/modules/dashboard.php';
    require __DIR__ . '/modules/system.php';
    require __DIR__ . '/modules/cms.php';
    require __DIR__ . '/modules/media.php';
    require __DIR__ . '/modules/interaction.php';
    require __DIR__ . '/modules/lead.php';
    require __DIR__ . '/modules/operations.php';

})->middleware([
    '\app\admin\middleware\ExceptionHandlerMiddleware',
    '\app\admin\middleware\RateLimitMiddleware',
    '\app\admin\middleware\AuthMiddleware',
    '\app\admin\middleware\LanguageMiddleware',
    '\app\admin\middleware\CsrfMiddleware',
    '\app\admin\middleware\PermissionMiddleware',
])->allowCrossDomain();
