<?php

use think\facade\Route;

// home 应用路由
// 在多应用模式下，/home/xxx 被解析为 home 应用
// 所以路由不需要 /home 前缀

// ==================== 页面路由 ====================

// 首页
Route::get('/', 'Index/index');
Route::get('index', 'Index/index');

// ==================== 前台公共 API ====================
// 无需认证，提供前台页面数据

Route::group('api', function () {
    // 导航栏目
    Route::get('nav-categories', 'Api/navCategories');

    // 栏目列表
    Route::get('categories', 'Api/categories');

    // 内容列表（CMS）
    Route::get('cms/content-list', 'Api/contentList');

    // 内容详情（CMS）
    Route::get('cms/content/<id>', 'Api/contentDetail')->pattern(['id' => '\d+']);

    // 推荐内容（CMS）
    Route::get('cms/recommend', 'Api/recommendContent');

    // 热门内容（CMS）
    Route::get('cms/hot', 'Api/hotContent');

    // 广告
    Route::get('ads', 'Api/ads');

    // 系统配置
    Route::get('config', 'Api/config');
    
    // 提交咨询表单
    Route::post('consultation', 'Api/submitConsultation');
})->allowCrossDomain();

// ==================== SEO 工具 ====================
// Sitemap
Route::get('sitemap.xml', 'Sitemap/index');
// Robots
Route::get('robots.txt', 'Sitemap/robots');

// ==================== 标签聚合页 ====================
Route::get('tag/<slug>', 'Cms/tag')
    ->pattern(['slug' => '[a-zA-Z0-9_-]+']);

// ==================== 搜索页 ====================
Route::get('search', 'Cms/search');

// ==================== 旧URL 301重定向（保持SEO权重） ====================
// 旧文章列表 /article → 新闻栏目 /news
Route::get('article', function () {
    return redirect('/news', 301);
});
Route::get('article/index', function () {
    return redirect('/news', 301);
});
// 旧文章详情 /article/<id> → 按ID查找slug后跳转
Route::get('article/<id>', function ($id) {
    $content = \app\admin\model\CmsContent::find((int)$id);
    if ($content && $content->status == 2) {
        return redirect(\app\common\service\UrlService::detail($content), 301);
    }
    return redirect('/news', 301);
})->pattern(['id' => '\d+']);
// 旧单页 /page/<alias> → /<alias>
Route::get('page/<alias>', function ($alias) {
    return redirect('/' . $alias, 301);
})->pattern(['alias' => '[a-zA-Z0-9_-]+']);

// ==================== 院校库专用路由 ====================

// 院校列表
Route::get('schools', 'School/index');

// 院校搜索
Route::get('schools/search', 'School/search');

// 按国家筛选
Route::get('schools/country/<countryId>', 'School/byCountry')
    ->pattern(['countryId' => '\d+']);

// 院校详情（必须在CMS动态路由之前）
Route::get('schools/<slug>', 'School/detail')
    ->pattern(['slug' => '[a-zA-Z0-9_-]+']);

// ==================== 留学项目专用路由 ====================

// 项目列表
Route::get('programs', 'Program/index');

// 项目搜索
Route::get('programs/search', 'Program/search');

// 按分类筛选
Route::get('programs/category/<category>', 'Program/byCategory');

// 项目详情（必须在CMS动态路由之前）
Route::get('programs/<slug>', 'Program/detail')
    ->pattern(['slug' => '[a-zA-Z0-9_-]+']);

// ==================== 留学国家专用路由 ====================

// 国家列表
Route::get('countries', 'Country/index');

// 国家搜索
Route::get('countries/search', 'Country/search');

// 国家详情
Route::get('countries/<slug>', 'Country/detail')
    ->pattern(['slug' => '[a-zA-Z0-9_-]+']);

// ==================== CMS 动态路由（兜底，放最后） ====================
// 匹配顺序：分页 > 详情 > 列表，确保 /news/page/2 不会被 /news/<slug> 误匹配

// CMS 栏目分页：/{channel}/page/{page}
Route::get('<channel>/page/<page>', 'Cms/list')
    ->pattern(['channel' => '[a-zA-Z0-9_-]+', 'page' => '\d+']);

// CMS 内容详情：/{channel}/{slug}
Route::get('<channel>/<slug>', 'Cms/detail')
    ->pattern(['channel' => '[a-zA-Z0-9_-]+', 'slug' => '[a-zA-Z0-9_\-\.]+']);

// CMS 栏目列表：/{channel}
Route::get('<channel>', 'Cms/list')
    ->pattern(['channel' => '[a-zA-Z0-9_-]+']);
