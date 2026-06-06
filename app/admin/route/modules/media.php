<?php

/**
 * 媒体资源路由（需认证）
 *
 * 包含：附件管理、广告管理、广告位管理
 * 此文件由 route.php 在认证分组内加载
 */

use think\facade\Route;

// ===================== 附件管理 =====================
Route::get('attachment', function () {
    return view('attachment/index');
});
Route::get('attachment/index', function () {
    return view('attachment/index');
});

// 附件管理 API
Route::get('attachment/list', 'Attachment/list');
Route::get('attachment/:id', 'Attachment/read')->pattern(['id' => '\d+']);
Route::post('attachment/upload', 'Attachment/upload');
Route::delete('attachment/:id', 'Attachment/delete')->pattern(['id' => '\d+']);
Route::post('attachment/batch-delete', 'Attachment/batchDelete');

// ===================== 广告管理 =====================
// 广告管理页面
Route::get('ad', function () {
    return view('ad/index');
});
Route::get('ad/index', function () {
    return view('ad/index');
});

// 广告管理 API
Route::get('ad/list', 'Ad/list');
Route::get('ad/:id', 'Ad/read')->pattern(['id' => '\d+']);
Route::post('ad', 'Ad/save');
Route::put('ad/:id', 'Ad/update')->pattern(['id' => '\d+']);
Route::delete('ad/:id', 'Ad/delete')->pattern(['id' => '\d+']);

// ===================== 广告位管理 =====================
// 广告位管理页面
Route::get('ad-position', function () {
    return view('adposition/index');
});
Route::get('ad-position/index', function () {
    return view('adposition/index');
});

// 广告位管理 API
Route::get('ad-position/list', 'AdPosition/list');
Route::get('ad-position/:id', 'AdPosition/read')->pattern(['id' => '\d+']);
Route::post('ad-position', 'AdPosition/save');
Route::put('ad-position/:id', 'AdPosition/update')->pattern(['id' => '\d+']);
Route::delete('ad-position/:id', 'AdPosition/delete')->pattern(['id' => '\d+']);
