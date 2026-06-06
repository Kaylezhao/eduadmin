<?php

/**
 * 客户线索管理路由（需认证）
 *
 * 包含：线索列表、详情、状态更新、分配顾问、跟进记录、导出
 * 此文件由 route.php 在认证分组内加载
 */

use think\facade\Route;

// ===================== 客户线索管理 =====================
Route::get('lead', function () {
    return view('lead/index');
});
Route::get('lead/index', function () {
    return view('lead/index');
});

// 线索管理 API
Route::get('lead/list', 'Lead/list');
Route::get('lead/:id', 'Lead/read')->pattern(['id' => '\d+']);
Route::put('lead/:id/status', 'Lead/updateStatus')->pattern(['id' => '\d+']);
Route::put('lead/:id/assign', 'Lead/assign')->pattern(['id' => '\d+']);
Route::post('lead/:id/follow-up', 'Lead/addFollowUp')->pattern(['id' => '\d+']);
Route::delete('lead/:id', 'Lead/delete')->pattern(['id' => '\d+']);
Route::post('lead/batch-delete', 'Lead/batchDelete');
Route::get('lead/get-assignees', 'Lead/getAssignees');
Route::get('lead/export', 'Lead/export');
