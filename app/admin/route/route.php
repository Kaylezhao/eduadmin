<?php

use think\facade\Route;

// admin 应用路由定义
// 注意：多应用模式下，URL前缀 admin 已经被解析为应用名
// 所以这里的路由不需要再加 admin 前缀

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

// ===================== 需要认证的路由 =====================
// 注意：ThinkPHP 8 中正确写法是 Route::group()->middleware()，而不是 Route::middleware([], callback)
Route::group(function () {
    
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

    // 首页路由 - 主框架（注意：不用空字符串路由，用 '/' 精确匹配根路径）
    Route::get('/', 'Index/index');
    Route::get('index', 'Index/index');

    // 控制台页面（放在 API 路由之后）
    Route::get('dashboard', 'Index/dashboard');
    Route::get('dashboard/index', 'Index/dashboard'); // 防止访问 dashboard/index 时的错误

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


})->middleware([
    '\app\admin\middleware\ExceptionHandlerMiddleware',
    '\app\admin\middleware\RateLimitMiddleware',
    '\app\admin\middleware\AuthMiddleware',
    '\app\admin\middleware\LanguageMiddleware',
    '\app\admin\middleware\CsrfMiddleware',
    '\app\admin\middleware\PermissionMiddleware',
])->allowCrossDomain();
