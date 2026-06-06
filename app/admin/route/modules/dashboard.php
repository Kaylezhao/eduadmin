<?php

/**
 * 个人中心与控制台路由（需认证）
 *
 * 此文件由 route.php 在认证分组内加载
 */

use think\facade\Route;

// 语言切换
Route::post('lang/switch', 'Language/switch');

// 个人中心页面
Route::get('profile', function () {
    return view('profile/index');
});

Route::get('account-settings', function () {
    return view('account_settings/index');
});

// 个人中心 API
Route::get('user/info', 'Auth/info');
Route::get('auth/info', 'Auth/info');
Route::post('auth/refresh', 'Auth/refresh');
Route::post('user/profile', 'Auth/updateProfile');
Route::post('user/password', 'Auth/changePassword');

// ===================== 控制台 API =====================
Route::get('dashboard/stats', 'Index/dashboardStats');
Route::get('dashboard/latest', 'Index/dashboardLatest');
Route::get('dashboard/pending', 'Index/dashboardPending');
Route::get('dashboard/system', 'Index/dashboardSystem');
Route::get('dashboard/trend', 'Index/dashboardTrend');

// 首页路由 - 主框架
Route::get('/', 'Index/index');
Route::get('index', 'Index/index');

// 控制台页面
Route::get('dashboard', 'Index/dashboard');
Route::get('dashboard/index', 'Index/dashboard');
