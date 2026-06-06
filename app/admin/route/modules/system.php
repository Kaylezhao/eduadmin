<?php

/**
 * 系统管理路由（需认证）
 *
 * 包含：管理员管理、角色管理、权限管理、部门管理
 * 此文件由 route.php 在认证分组内加载
 */

use think\facade\Route;

// ===================== 管理员管理 =====================
// 管理员管理页面
Route::get('admin', 'Admin/index');
Route::get('admin/index', 'Admin/index');

// 管理员管理 API
Route::get('admin/list', 'Admin/list');
Route::get('admin/:id', 'Admin/read');
Route::post('admin', 'Admin/save');
Route::put('admin/:id', 'Admin/update');
Route::put('admin/:id/status', 'Admin/changeStatus');
Route::delete('admin/:id', 'Admin/delete');

// ===================== 角色管理 =====================
// 角色管理页面
Route::get('role', function () {
    return view('role/index');
});
Route::get('role/index', function () {
    return view('role/index');
});

// 角色管理 API
Route::get('role/list', 'Role/list');
Route::get('role/:id/permissions', 'Role/getPermissions')->pattern(['id' => '\d+']);
Route::get('role/:id', 'Role/read');
Route::post('role', 'Role/save');
Route::put('role/:id', 'Role/update');
Route::delete('role/:id', 'Role/delete');
Route::post('role/:id/permissions', 'Role/setPermissions')->pattern(['id' => '\d+']);

// ===================== 权限管理 =====================
// 权限管理页面
Route::get('permission', function () {
    return view('permission/index');
});
Route::get('permission/index', function () {
    return view('permission/index');
});

// 权限管理 API
Route::get('permission/tree', 'Permission/tree');
Route::get('permission/list', 'Permission/list');
Route::get('permission/:id', 'Permission/read');
Route::post('permission', 'Permission/save');
Route::put('permission/:id', 'Permission/update');
Route::delete('permission/:id', 'Permission/delete');

// ===================== 部门管理 =====================
// 部门管理页面
Route::get('department', function () {
    return view('department/index');
});
Route::get('department/index', function () {
    return view('department/index');
});

// 部门管理 API
Route::get('department/tree', 'Department/tree');
Route::get('department/list', 'Department/list');
Route::get('department/options', 'Department/options');
Route::post('department', 'Department/save');
Route::get('department/:id', 'Department/read')->pattern(['id' => '\d+']);
Route::put('department/:id', 'Department/update')->pattern(['id' => '\d+']);
Route::delete('department/:id', 'Department/delete')->pattern(['id' => '\d+']);
