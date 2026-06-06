<?php

/**
 * 认证与个人中心路由
 *
 * 包含：登录/登出（公开）、个人中心/控制台（需认证）
 * 此文件由 route.php 加载，路由定义在认证分组闭包内执行
 */

use think\facade\Route;

// ===================== 公开路由（不需要认证）=====================

// 登录页面
Route::get('login', function () {
    return view('login');
})->name('admin_login');

// 验证码路由
Route::get('captcha', 'Auth/captcha');

// 登录接口（限流保护）
Route::post('login', 'Auth/login')->middleware(['\app\admin\middleware\RateLimitMiddleware']);

// 登出接口
Route::post('logout', 'Auth/logout');
