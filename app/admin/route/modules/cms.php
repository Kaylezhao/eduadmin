<?php

/**
 * CMS 内容管理路由（需认证）
 *
 * 包含：CMS 模型构建器、栏目管理、内容管理、URL 配置与 HTML 生成
 * 此文件由 route.php 在认证分组内加载
 */

use think\facade\Route;

// ===================== CMS 模型构建器 =====================
// 模型构建器页面
Route::get('cms-model', 'CmsModelController/index');
Route::get('cms-model/index', 'CmsModelController/index');
Route::get('cms-model/builder', 'CmsModelController/builder');
Route::get('cms-model/builder/:id', 'CmsModelController/builder')->pattern(['id' => '\d+']);

// 模型构建器 API
Route::get('cms-model/list', 'CmsModelController/list');
Route::get('cms-model/read/:id', 'CmsModelController/read')->pattern(['id' => '\d+']);
Route::post('cms-model/save', 'CmsModelController/save');
Route::put('cms-model/:id', 'CmsModelController/save')->pattern(['id' => '\d+']);
Route::put('cms-model/:id/status', 'CmsModelController/changeStatus')->pattern(['id' => '\d+']);
Route::delete('cms-model/:id', 'CmsModelController/delete')->pattern(['id' => '\d+']);
Route::get('cms-model/versions/:id', 'CmsModelController/versions')->pattern(['id' => '\d+']);
Route::get('cms-model/export/:id', 'CmsModelController/export')->pattern(['id' => '\d+']);
Route::post('cms-model/import', 'CmsModelController/import');

// ===================== CMS 栏目管理 =====================
// 栏目管理页面
Route::get('cms-channel', 'CmsChannel/index');
Route::get('cms-channel/index', 'CmsChannel/index');

// 栏目管理 API
Route::get('cms-channel/tree', 'CmsChannel/tree');
Route::get('cms-channel/list', 'CmsChannel/list');
Route::get('cms-channel/options', 'CmsChannel/options');
Route::get('cms-channel/:id', 'CmsChannel/read')->pattern(['id' => '\d+']);
Route::post('cms-channel', 'CmsChannel/save');
Route::put('cms-channel/:id', 'CmsChannel/update')->pattern(['id' => '\d+']);
Route::delete('cms-channel/:id', 'CmsChannel/delete')->pattern(['id' => '\d+']);
Route::put('cms-channel/:id/status', 'CmsChannel/changeStatus')->pattern(['id' => '\d+']);

// ===================== CMS 内容管理 =====================
// 内容管理页面
Route::get('cms-content', 'CmsContent/index');
Route::get('cms-content/index', 'CmsContent/index');

// 内容管理 API
Route::get('cms-content/list', 'CmsContent/list');
Route::get('cms-content/:id', 'CmsContent/read')->pattern(['id' => '\d+']);
Route::post('cms-content', 'CmsContent/save');
Route::put('cms-content/:id', 'CmsContent/update')->pattern(['id' => '\d+']);
Route::delete('cms-content/:id', 'CmsContent/delete')->pattern(['id' => '\d+']);
Route::post('cms-content/batch-delete', 'CmsContent/batchDelete');
Route::post('cms-content/batch-publish', 'CmsContent/batchPublish');
Route::post('cms-content/batch-move', 'CmsContent/batchMoveChannel');
Route::put('cms-content/:id/status', 'CmsContent/changeStatus')->pattern(['id' => '\d+']);
Route::post('cms-content/:id/publish', 'CmsContent/publish')->pattern(['id' => '\d+']);
Route::get('cms-content/fields', 'CmsContent/fields');
Route::get('cms-content/tags', 'CmsContent/tags');
Route::delete('cms-content/:id/permanent', 'CmsContent/permanentDelete')->pattern(['id' => '\d+']);

// ===================== URL 配置与 HTML 生成 =====================
// URL 配置页面
Route::get('url-config', 'UrlConfig/index');
Route::get('url-config/index', 'UrlConfig/index');

// URL 配置 API
Route::get('url-config/get-config', 'UrlConfig/getConfig');
Route::post('url-config/save-config', 'UrlConfig/saveConfig');
Route::get('url-config/stats', 'UrlConfig/stats');
Route::get('url-config/channel-options', 'UrlConfig/channelOptions');

// HTML 生成 API
Route::post('url-config/generate-all', 'UrlConfig/generateAll');
Route::post('url-config/generate-homepage', 'UrlConfig/generateHomepage');
Route::post('url-config/generate-channels', 'UrlConfig/generateChannels');
Route::post('url-config/generate-contents', 'UrlConfig/generateContents');
Route::post('url-config/clear-html', 'UrlConfig/clearHtml');

// Sitemap API
Route::post('url-config/generate-sitemap', 'UrlConfig/generateSitemap');
Route::get('url-config/generate-sitemap', 'UrlConfig/generateSitemap');

// 友情链接 API
Route::get('url-config/friend-links', 'UrlConfig/friendLinks');
Route::post('url-config/save-friend-links', 'UrlConfig/saveFriendLinks');

// 模板列表 API
Route::get('url-config/templates', 'UrlConfig/templates');
