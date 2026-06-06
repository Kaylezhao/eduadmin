<?php

/**
 * 交互功能路由（需认证）
 *
 * 包含：评论管理、多语言、操作日志、站内通知
 * 此文件由 route.php 在认证分组内加载
 */

use think\facade\Route;

// ===================== 评论管理 =====================
Route::get('comment', function () {
    return view('comment/index');
});
Route::get('comment/index', function () {
    return view('comment/index');
});

// 评论管理 API
Route::get('comment/list', 'Comment/list');
Route::get('comment/:id', 'Comment/read')->pattern(['id' => '\d+']);
Route::put('comment/:id', 'Comment/update')->pattern(['id' => '\d+']);
Route::put('comment/:id/status', 'Comment/changeStatus')->pattern(['id' => '\d+']);
Route::post('comment/:id/reply', 'Comment/reply')->pattern(['id' => '\d+']);
Route::delete('comment/:id', 'Comment/delete')->pattern(['id' => '\d+']);
Route::post('comment/batch-delete', 'Comment/batchDelete');

// ===================== 多语言 =====================
Route::get('language', function () {
    return view('language/index');
});
Route::get('language/index', function () {
    return view('language/index');
});
Route::get('language/translation', 'Language/translation');

// 多语言 API
Route::get('language/list', 'Language/list');
Route::get('language/:id', 'Language/read')->pattern(['id' => '\d+']);
Route::post('language', 'Language/save');
Route::put('language/:id', 'Language/update')->pattern(['id' => '\d+']);
Route::post('language/:id/default', 'Language/setDefault')->pattern(['id' => '\d+']);
Route::delete('language/:id', 'Language/delete')->pattern(['id' => '\d+']);

// 翻译管理 API
Route::get('language/translation-list', 'Language/translationList');
Route::post('language/save-translation', 'Language/saveTranslation');
Route::post('language/batch-save-translation', 'Language/batchSaveTranslation');
Route::get('language/translations', 'Language/getTranslations');
Route::get('language/export-template', 'Language/exportTemplate');
Route::post('language/import', 'Language/importTranslation');

// ===================== 操作日志 =====================
Route::get('log', function () {
    return view('log/index');
});
Route::get('log/index', function () {
    return view('log/index');
});

// 操作日志 API
Route::get('log/list', 'Log/list');
Route::get('log/:id', 'Log/read')->pattern(['id' => '\d+']);
Route::delete('log/:id', 'Log/delete')->pattern(['id' => '\d+']);
Route::post('log/batch-delete', 'Log/batchDelete');
Route::post('log/clear', 'Log/clear');

// ===================== 站内通知 =====================
// 通知管理页面
Route::get('notification', function () {
    return view('notification/index');
});
Route::get('notification/index', function () {
    return view('notification/index');
});

// 通知管理 API
Route::get('notification/list', 'Notification/list');
Route::get('notification/recent', 'Notification/recent');
Route::get('notification/unread-count', 'Notification/unreadCount');
Route::put('notification/read/:id', 'Notification/read')->pattern(['id' => '\d+']);
Route::put('notification/read-all', 'Notification/readAll');
Route::delete('notification/:id', 'Notification/delete')->pattern(['id' => '\d+']);
Route::post('notification/send', 'Notification/send');
Route::get('notification/admin-list', 'Notification/adminList');
