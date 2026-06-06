<?php

/**
 * 运维与配置路由（需认证）
 *
 * 包含：数据备份、首页内容管理、系统配置
 * 此文件由 route.php 在认证分组内加载
 */

use think\facade\Route;

// ===================== 数据备份 =====================
Route::get('backup', function () {
    return view('backup/index');
});
Route::get('backup/index', function () {
    return view('backup/index');
});

// 数据备份 API
Route::get('backup/list', 'Backup/list');
Route::get('backup/tables', 'Backup/tables');
Route::post('backup/create', 'Backup/backup');
Route::get('backup/download/:id', 'Backup/download')->pattern(['id' => '\d+']);
Route::delete('backup/:id', 'Backup/delete')->pattern(['id' => '\d+']);
Route::post('backup/restore', 'Backup/restore');

// ===================== 首页内容管理 =====================
// 页面路由
Route::get('homepage/feature', 'Homepage/feature');
Route::get('homepage/solution', 'Homepage/solution');
Route::get('homepage/case', 'Homepage/cases');
Route::get('homepage/partner', 'Homepage/partner');
Route::get('homepage/statistic', 'Homepage/statistic');

// 功能特性 API
Route::get('homepage/feature/list', 'Homepage/featureList');
Route::get('homepage/feature/:id', 'Homepage/featureRead')->pattern(['id' => '\d+']);
Route::post('homepage/feature', 'Homepage/featureSave');
Route::put('homepage/feature/:id', 'Homepage/featureUpdate')->pattern(['id' => '\d+']);
Route::delete('homepage/feature/:id', 'Homepage/featureDelete')->pattern(['id' => '\d+']);

// 解决方案 API
Route::get('homepage/solution/list', 'Homepage/solutionList');
Route::get('homepage/solution/:id', 'Homepage/solutionRead')->pattern(['id' => '\d+']);
Route::post('homepage/solution', 'Homepage/solutionSave');
Route::put('homepage/solution/:id', 'Homepage/solutionUpdate')->pattern(['id' => '\d+']);
Route::delete('homepage/solution/:id', 'Homepage/solutionDelete')->pattern(['id' => '\d+']);

// 客户案例 API
Route::get('homepage/case/list', 'Homepage/caseList');
Route::get('homepage/case/:id', 'Homepage/caseRead')->pattern(['id' => '\d+']);
Route::post('homepage/case', 'Homepage/caseSave');
Route::put('homepage/case/:id', 'Homepage/caseUpdate')->pattern(['id' => '\d+']);
Route::delete('homepage/case/:id', 'Homepage/caseDelete')->pattern(['id' => '\d+']);

// 合作伙伴 API
Route::get('homepage/partner/list', 'Homepage/partnerList');
Route::get('homepage/partner/:id', 'Homepage/partnerRead')->pattern(['id' => '\d+']);
Route::post('homepage/partner', 'Homepage/partnerSave');
Route::put('homepage/partner/:id', 'Homepage/partnerUpdate')->pattern(['id' => '\d+']);
Route::delete('homepage/partner/:id', 'Homepage/partnerDelete')->pattern(['id' => '\d+']);

// 数据统计 API
Route::get('homepage/statistic/list', 'Homepage/statisticList');
Route::get('homepage/statistic/:id', 'Homepage/statisticRead')->pattern(['id' => '\d+']);
Route::post('homepage/statistic', 'Homepage/statisticSave');
Route::put('homepage/statistic/:id', 'Homepage/statisticUpdate')->pattern(['id' => '\d+']);
Route::delete('homepage/statistic/:id', 'Homepage/statisticDelete')->pattern(['id' => '\d+']);

// ===================== 系统配置 =====================
// 配置管理页面
Route::get('config', 'Config/index');
Route::get('config/index', 'Config/index');

// 配置管理 API
Route::get('config/list', 'Config/list');
Route::get('config/:id', 'Config/read')->pattern(['id' => '\d+']);
Route::post('config', 'Config/save');
Route::put('config/:id', 'Config/update')->pattern(['id' => '\d+']);
Route::delete('config/:id', 'Config/delete')->pattern(['id' => '\d+']);
Route::post('config/batch-update', 'Config/batchUpdate');
Route::get('config/groups', 'Config/groups');
Route::get('config/getByGroup/:group', 'Config/getByGroup');
