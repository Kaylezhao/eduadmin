<?php /*a:2:{s:69:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\home\view\article\index.html";i:1775225362;s:60:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\home\view\base.html";i:1777980397;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo htmlentities((string) (isset($title) && ($title !== '')?$title:$siteName . ' 教育管理系统')); ?></title>
    <meta name="description" content="<?php echo htmlentities((string) (isset($description) && ($description !== '')?$description:$siteDescription)); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/static/home/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
<?php 
$pageTitle = isset($currentCategory) && $currentCategory ? $currentCategory['name'] . ' - 文章列表' : '新闻动态';
 ?>

</head>
<body>
    <!-- 顶部导航 -->
    <nav class="navbar navbar-expand-lg site-navbar" id="siteNavbar">
        <div class="container">
            <a class="navbar-brand" href="/">
                <span class="brand-icon">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none"><rect width="28" height="28" rx="6" fill="#1677ff"/><path d="M7 10h14M7 14h9M7 18h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <span class="brand-text"><?php echo htmlentities((string) $siteName); ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php if(request()->pathinfo()=='/' || request()->pathinfo()=='index'): ?>active<?php endif; ?>" href="/">首页</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if(strpos(request()->pathinfo(),'article')===0): ?>active<?php endif; ?>" href="/article">新闻动态</a>
                    </li>
                    <?php if(!(empty($navCategories) || (($navCategories instanceof \think\Collection || $navCategories instanceof \think\Paginator ) && $navCategories->isEmpty()))): if(is_array($navCategories) || $navCategories instanceof \think\Collection || $navCategories instanceof \think\Paginator): if( count($navCategories)==0 ) : echo "" ;else: foreach($navCategories as $key=>$cat): if($cat['model_id']==2): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/page/<?php echo htmlentities((string) (isset($cat['en_name']) && ($cat['en_name'] !== '')?$cat['en_name']:$cat['id'])); ?>"><?php echo htmlentities((string) $cat['name']); ?></a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/article?category_id=<?php echo htmlentities((string) $cat['id']); ?>"><?php echo htmlentities((string) $cat['name']); ?></a>
                    </li>
                    <?php endif; ?>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                    <?php endif; ?>
                </ul>
                <div class="nav-actions">
                    <a href="/admin/login" class="btn btn-outline-primary btn-sm" target="_blank">管理后台</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 面包屑导航 -->
    
<div class="breadcrumb-bar">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/">首页</a></li>
                <li class="breadcrumb-item"><a href="/article">新闻动态</a></li>
                <?php if(!(empty($currentCategory) || (($currentCategory instanceof \think\Collection || $currentCategory instanceof \think\Paginator ) && $currentCategory->isEmpty()))): ?>
                <li class="breadcrumb-item active"><?php echo htmlentities((string) $currentCategory['name']); ?></li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
</div>


    <!-- 主内容区 -->
    <main class="main-content">
        
<div class="page-container">
    <div class="container">
        <div class="row">
            <!-- 主内容 -->
            <div class="col-lg-8">
                <div class="content-area">
                    <div class="area-header">
                        <h1 class="area-title">
                            <?php if(!(empty($currentCategory) || (($currentCategory instanceof \think\Collection || $currentCategory instanceof \think\Paginator ) && $currentCategory->isEmpty()))): ?><?php echo htmlentities((string) $currentCategory['name']); else: ?>新闻动态<?php endif; ?>
                        </h1>
                        <?php if(!(empty($currentCategory['description']) || (($currentCategory['description'] instanceof \think\Collection || $currentCategory['description'] instanceof \think\Paginator ) && $currentCategory['description']->isEmpty()))): ?>
                        <p class="area-desc"><?php echo htmlentities((string) $currentCategory['description']); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- 搜索栏 -->
                    <form class="search-bar" method="get" action="/article">
                        <div class="search-inner">
                            <input type="text" name="keyword" class="form-control" 
                                   placeholder="搜索文章..." 
                                   value="<?php echo htmlentities((string) (isset($keyword) && ($keyword !== '')?$keyword:'')); ?>">
                            <?php if(!(empty($currentCategory) || (($currentCategory instanceof \think\Collection || $currentCategory instanceof \think\Paginator ) && $currentCategory->isEmpty()))): ?>
                            <input type="hidden" name="category_id" value="<?php echo htmlentities((string) $currentCategory['id']); ?>">
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                                搜索
                            </button>
                        </div>
                    </form>

                    <!-- 文章列表 -->
                    <?php if(!(empty($list) || (($list instanceof \think\Collection || $list instanceof \think\Paginator ) && $list->isEmpty()))): ?>
                    <div class="article-list">
                        <?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): if( count($list)==0 ) : echo "" ;else: foreach($list as $key=>$article): ?>
                        <a href="/article/<?php echo htmlentities((string) $article['id']); ?>" class="article-list-item">
                            <div class="ali-thumb">
                                <?php if(!(empty($article['cover_image']) || (($article['cover_image'] instanceof \think\Collection || $article['cover_image'] instanceof \think\Paginator ) && $article['cover_image']->isEmpty()))): ?>
                                <img src="<?php echo htmlentities((string) $article['cover_image']); ?>" alt="<?php echo htmlentities((string) $article['title']); ?>">
                                <?php else: ?>
                                <div class="ali-thumb-placeholder">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="ali-content">
                                <div class="ali-meta">
                                    <?php if(!(empty($article['category_id']) || (($article['category_id'] instanceof \think\Collection || $article['category_id'] instanceof \think\Paginator ) && $article['category_id']->isEmpty()))): $cat = \app\admin\model\Category::find($article['category_id']); if(!(empty($cat) || (($cat instanceof \think\Collection || $cat instanceof \think\Paginator ) && $cat->isEmpty()))): ?>
                                    <span class="ali-category"><?php echo htmlentities((string) $cat['name']); ?></span>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                    <span class="ali-date"><?php echo $article['publish_time'] ? date('Y-m-d', is_numeric($article['publish_time']) ? $article['publish_time'] : strtotime($article['publish_time'])) : '-'; ?></span>
                                    <span class="ali-views">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <?php echo htmlentities((string) (isset($article['view_count']) && ($article['view_count'] !== '')?$article['view_count']:0)); ?>
                                    </span>
                                </div>
                                <h3 class="ali-title"><?php echo htmlentities((string) $article['title']); ?></h3>
                                <p class="ali-excerpt"><?php echo mb_substr(strip_tags($article['description'] ?? $article['content'] ?? ''), 0, 120); ?>...</p>
                                <div class="ali-footer">
                                    <span class="ali-read-more">
                                        阅读全文
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </div>

                    <!-- 分页 -->
                    <?php if(!(empty($list) || (($list instanceof \think\Collection || $list instanceof \think\Paginator ) && $list->isEmpty()))): ?>
                    <div class="pagination-wrapper">
                        <nav>
                            <ul class="pagination justify-content-center">
                                <?php if($list->currentPage() > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo htmlentities((string) $list->currentPage()-1); if(!(empty($keyword) || (($keyword instanceof \think\Collection || $keyword instanceof \think\Paginator ) && $keyword->isEmpty()))): ?>&keyword=<?php echo htmlentities((string) $keyword); ?><?php endif; if(!(empty($categoryId) || (($categoryId instanceof \think\Collection || $categoryId instanceof \think\Paginator ) && $categoryId->isEmpty()))): ?>&category_id=<?php echo htmlentities((string) $categoryId); ?><?php endif; ?>">上一页</a>
                                </li>
                                <?php endif; 
                                $totalPages = $list->lastPage();
                                $currentPage = $list->currentPage();
                                $start = max(1, $currentPage - 2);
                                $end = min($totalPages, $currentPage + 2);
                                if ($end - $start < 4) {
                                    $start = max(1, $end - 4);
                                    $end = min($totalPages, $start + 4);
                                }
                                 if($start > 1): ?>
                                <li class="page-item"><a class="page-link" href="?page=1">1</a></li>
                                <?php if($start > 2): ?><li class="page-item disabled"><span class="page-link">...</span></li><?php endif; ?>
                                <?php endif; $__FOR_START_578910030__=$start;$__FOR_END_578910030__=$end+1;for($i=$__FOR_START_578910030__;$i < $__FOR_END_578910030__;$i+=1){ ?>
                                <li class="page-item <?php if($list->currentPage() == $i): ?>active<?php endif; ?>">
                                    <a class="page-link" href="?page=<?php echo htmlentities((string) $i); if(!(empty($keyword) || (($keyword instanceof \think\Collection || $keyword instanceof \think\Paginator ) && $keyword->isEmpty()))): ?>&keyword=<?php echo htmlentities((string) $keyword); ?><?php endif; if(!(empty($categoryId) || (($categoryId instanceof \think\Collection || $categoryId instanceof \think\Paginator ) && $categoryId->isEmpty()))): ?>&category_id=<?php echo htmlentities((string) $categoryId); ?><?php endif; ?>"><?php echo htmlentities((string) $i); ?></a>
                                </li>
                                <?php } if($end < $totalPages): if($end < $totalPages - 1): ?><li class="page-item disabled"><span class="page-link">...</span></li><?php endif; ?>
                                <li class="page-item"><a class="page-link" href="?page=<?php echo htmlentities((string) $totalPages); ?>"><?php echo htmlentities((string) $totalPages); ?></a></li>
                                <?php endif; if($list->currentPage() < $list->lastPage()): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo htmlentities((string) $list->currentPage()+1); if(!(empty($keyword) || (($keyword instanceof \think\Collection || $keyword instanceof \think\Paginator ) && $keyword->isEmpty()))): ?>&keyword=<?php echo htmlentities((string) $keyword); ?><?php endif; if(!(empty($categoryId) || (($categoryId instanceof \think\Collection || $categoryId instanceof \think\Paginator ) && $categoryId->isEmpty()))): ?>&category_id=<?php echo htmlentities((string) $categoryId); ?><?php endif; ?>">下一页</a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                    <?php endif; else: ?>
                    <div class="empty-state">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <p>暂无文章</p>
                        <a href="/article" class="btn btn-primary btn-sm">返回列表</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 侧边栏 -->
            <div class="col-lg-4">
                <aside class="sidebar">
                    <!-- 栏目筛选 -->
                    <div class="sidebar-widget">
                        <h4 class="widget-title">栏目分类</h4>
                        <ul class="category-list">
                            <li class="<?php if(empty($categoryId) || (($categoryId instanceof \think\Collection || $categoryId instanceof \think\Paginator ) && $categoryId->isEmpty())): ?>active<?php endif; ?>">
                                <a href="/article">
                                    <span>全部文章</span>
                                    <?php 
                                    $totalCount = \think\facade\Db::name('article')->where('status', 1)->count();
                                     ?>
                                    <span class="count"><?php echo htmlentities((string) $totalCount); ?></span>
                                </a>
                            </li>
                            <?php if(!(empty($navCategories) || (($navCategories instanceof \think\Collection || $navCategories instanceof \think\Paginator ) && $navCategories->isEmpty()))): if(is_array($navCategories) || $navCategories instanceof \think\Collection || $navCategories instanceof \think\Paginator): if( count($navCategories)==0 ) : echo "" ;else: foreach($navCategories as $key=>$cat): ?>
                            <li class="<?php if(!(empty($categoryId) || (($categoryId instanceof \think\Collection || $categoryId instanceof \think\Paginator ) && $categoryId->isEmpty()))): if($categoryId == $cat['id']): ?>active<?php endif; ?><?php endif; ?>">
                                <a href="/article?category_id=<?php echo htmlentities((string) $cat['id']); ?>">
                                    <span><?php echo htmlentities((string) $cat['name']); ?></span>
                                    <?php 
                                    $catCount = \think\facade\Db::name('article')->where('status', 1)->where('category_id', $cat['id'])->count();
                                     ?>
                                    <span class="count"><?php echo htmlentities((string) $catCount); ?></span>
                                </a>
                                <?php if(!(empty($cat['children']) || (($cat['children'] instanceof \think\Collection || $cat['children'] instanceof \think\Paginator ) && $cat['children']->isEmpty()))): ?>
                                <ul class="sub-list">
                                    <?php if(is_array($cat['children']) || $cat['children'] instanceof \think\Collection || $cat['children'] instanceof \think\Paginator): if( count($cat['children'])==0 ) : echo "" ;else: foreach($cat['children'] as $key=>$child): ?>
                                    <li class="<?php if(!(empty($categoryId) || (($categoryId instanceof \think\Collection || $categoryId instanceof \think\Paginator ) && $categoryId->isEmpty()))): if($categoryId == $child['id']): ?>active<?php endif; ?><?php endif; ?>">
                                        <a href="/article?category_id=<?php echo htmlentities((string) $child['id']); ?>">
                                            <span><?php echo htmlentities((string) $child['name']); ?></span>
                                            <?php 
                                            $childCount = \think\facade\Db::name('article')->where('status', 1)->where('category_id', $child['id'])->count();
                                             ?>
                                            <span class="count"><?php echo htmlentities((string) $childCount); ?></span>
                                        </a>
                                    </li>
                                    <?php endforeach; endif; else: echo "" ;endif; ?>
                                </ul>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- 热门文章 -->
                    <?php if(!(empty($hotArticles) || (($hotArticles instanceof \think\Collection || $hotArticles instanceof \think\Paginator ) && $hotArticles->isEmpty()))): ?>
                    <div class="sidebar-widget">
                        <h4 class="widget-title">热门文章</h4>
                        <div class="hot-articles">
                            <?php if(is_array($hotArticles) || $hotArticles instanceof \think\Collection || $hotArticles instanceof \think\Paginator): if( count($hotArticles)==0 ) : echo "" ;else: foreach($hotArticles as $key=>$hot): ?>
                            <a href="/article/<?php echo htmlentities((string) $hot['id']); ?>" class="hot-article-item">
                                <div class="hot-thumb">
                                    <?php if(!(empty($hot['cover_image']) || (($hot['cover_image'] instanceof \think\Collection || $hot['cover_image'] instanceof \think\Paginator ) && $hot['cover_image']->isEmpty()))): ?>
                                    <img src="<?php echo htmlentities((string) $hot['cover_image']); ?>" alt="<?php echo htmlentities((string) $hot['title']); ?>">
                                    <?php else: ?>
                                    <div class="hot-thumb-placeholder">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><polyline points="21 15 16 10 5 21"/></svg>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="hot-info">
                                    <h5><?php echo htmlentities((string) $hot['title']); ?></h5>
                                    <span>
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <?php echo htmlentities((string) (isset($hot['view_count']) && ($hot['view_count'] !== '')?$hot['view_count']:0)); ?>
                                    </span>
                                </div>
                            </a>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 联系我们 -->
                    <div class="sidebar-widget contact-widget">
                        <h4 class="widget-title">联系我们</h4>
                        <p>有任何问题或建议，欢迎随时联系我们</p>
                        <a href="/page/contact" class="btn btn-primary w-100">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                            在线咨询
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>

    </main>

    <!-- 页脚 -->
    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-brand">
                        <span class="brand-icon">
                            <svg width="32" height="32" viewBox="0 0 28 28" fill="none"><rect width="28" height="28" rx="6" fill="#1677ff"/><path d="M7 10h14M7 14h9M7 18h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                        </span>
                        <span class="brand-text"><?php echo htmlentities((string) $siteName); ?></span>
                    </div>
                    <p class="footer-desc"><?php echo htmlentities((string) $footerDesc); ?></p>
                    <div class="footer-social">
                        <a href="#" class="social-link" title="微信">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8.5 13.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5.5 2c-2.5 0-4.5-1.5-4.5-1.5S17 12 14.5 12s-4.5 1.5-4.5 1.5S8 15.5 5.5 15.5c0 0 .5-4 2-6.5 1-1.5 2-2 2-2s-1 1.5 0 3c.5 1 1 2 1 2s-1-1.5-1-3c0-2 1.5-3.5 3.5-3.5S16 6 16 6s1 1.5 2 3c1.5 2.5 2 6.5 2 6.5z"/></svg>
                        </a>
                        <a href="#" class="social-link" title="微博">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.194 14.197c0 3.058-3.927 5.54-8.77 5.54-4.842 0-8.77-2.482-8.77-5.54 0-3.059 3.928-5.54 8.77-5.54 4.843 0 8.77 2.481 8.77 5.54zm-8.11-7.427c-1.802 0-3.648.764-4.615 1.992-.3-.37-.74-.592-1.22-.592-.93 0-1.68.747-1.68 1.67 0 .73.46 1.35 1.11 1.56.09 1.73 1.4 3.11 3.05 3.48-.25 1.07-.86 2-.86 2.78 0 1.34 1.1 2.42 2.45 2.42 1.35 0 2.45-1.08 2.45-2.42 0-1.02-.47-1.93-1.17-2.46.77-.23 1.47-.77 1.88-1.52-.08-.7-.65-1.25-1.37-1.25-.77 0-1.4.62-1.4 1.39 0 .5.27.93.67 1.17-.73-.07-1.38-.58-1.38-1.3 0-.84.69-1.52 1.55-1.52.49 0 .93.22 1.24.56-.13-.8.37-1.63 1.11-1.94.42-.18.9-.2 1.34-.07-.05.65.35 1.26.92 1.53-.2-.07-.4-.1-.6-.1l.01-.02z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="footer-title">产品服务</h5>
                    <ul class="footer-links">
                        <li><a href="/article">产品介绍</a></li>
                        <li><a href="/article">功能特性</a></li>
                        <li><a href="/article">解决方案</a></li>
                        <li><a href="/article">价格方案</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="footer-title">技术支持</h5>
                    <ul class="footer-links">
                        <li><a href="/article">帮助文档</a></li>
                        <li><a href="/article">视频教程</a></li>
                        <li><a href="/article">常见问题</a></li>
                        <li><a href="/article">更新日志</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="footer-title">关于我们</h5>
                    <ul class="footer-links">
                        <li><a href="/page/about">公司简介</a></li>
                        <li><a href="/page/contact">联系方式</a></li>
                        <li><a href="/page/join">加入我们</a></li>
                        <li><a href="/admin/login" target="_blank">管理后台</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="footer-title">联系我们</h5>
                    <ul class="footer-contact">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                            <span><?php echo htmlentities((string) $contactPhone); ?></span>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span><?php echo htmlentities((string) $contactEmail); ?></span>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span><?php echo htmlentities((string) $contactAddress); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlentities((string) $copyrightText); ?>. 版权所有.<?php if(!(empty($beianNumber) || (($beianNumber instanceof \think\Collection || $beianNumber instanceof \think\Paginator ) && $beianNumber->isEmpty()))): ?>&nbsp;<a href="<?php echo htmlentities((string) $beianUrl); ?>" target="_blank"><?php echo htmlentities((string) $beianNumber); ?></a><?php endif; ?></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/static/home/js/main.js"></script>
    
</body>
</html>
