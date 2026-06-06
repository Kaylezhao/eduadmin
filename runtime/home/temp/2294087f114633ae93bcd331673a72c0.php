<?php /*a:2:{s:67:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\home\view\index\index.html";i:1780775385;s:60:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\home\view\base.html";i:1778680054;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo htmlentities((string) (isset($title) && ($title !== '')?$title:$siteName . ' 教育管理系统')); ?></title>
    <meta name="description" content="<?php echo htmlentities((string) (isset($description) && ($description !== '')?$description:$siteDescription)); ?>">
    <link rel="canonical" href="<?php echo request()->url(true); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/static/home/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
<meta name="keywords" content="教育管理系统,学校管理系统,在线教育, EduAdmin">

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
                    <?php if(!(empty($navCategories) || (($navCategories instanceof \think\Collection || $navCategories instanceof \think\Paginator ) && $navCategories->isEmpty()))): if(is_array($navCategories) || $navCategories instanceof \think\Collection || $navCategories instanceof \think\Paginator): if( count($navCategories)==0 ) : echo "" ;else: foreach($navCategories as $key=>$cat): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php if(isset($channel) && isset($cat['id']) && $channel['id']==$cat['id']): ?>active<?php endif; ?>" href="/<?php echo htmlentities((string) (isset($cat['slug']) && ($cat['slug'] !== '')?$cat['slug']:'')); ?>"><?php echo htmlentities((string) $cat['name']); ?></a>
                    </li>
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
    
    <?php if(isset($breadcrumbs) && !empty($breadcrumbs)): ?>
    <div class="breadcrumb-bar">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">首页</a></li>
                    <?php if(is_array($breadcrumbs) || $breadcrumbs instanceof \think\Collection || $breadcrumbs instanceof \think\Paginator): if( count($breadcrumbs)==0 ) : echo "" ;else: foreach($breadcrumbs as $key=>$bc): if($bc['url']): ?>
                    <li class="breadcrumb-item"><a href="<?php echo htmlentities((string) $bc['url']); ?>"><?php echo htmlentities((string) $bc['name']); ?></a></li>
                    <?php else: ?>
                    <li class="breadcrumb-item active"><?php echo htmlentities((string) $bc['name']); ?></li>
                    <?php endif; ?>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </ol>
            </nav>
        </div>
    </div>
    <?php endif; ?>
    

    <!-- 主内容区 -->
    <main class="main-content">
        
<!-- Hero 区域 -->
<section class="hero-section">
    <div class="hero-bg">
        <div class="hero-particles"></div>
    </div>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <span class="badge-dot"></span>
                    <?php echo htmlentities((string) (isset($hero_badge) && ($hero_badge !== '')?$hero_badge:'教育数字化解决方案')); ?>
                </div>
                <h1 class="hero-title">
                    <?php echo htmlentities((string) (isset($hero_title_line1) && ($hero_title_line1 !== '')?$hero_title_line1:'轻松管理')); ?><br>
                    <span class="text-gradient"><?php echo htmlentities((string) (isset($hero_title_line2) && ($hero_title_line2 !== '')?$hero_title_line2:'智慧教育')); ?></span> 未来
                </h1>
                <p class="hero-desc">
                    <?php echo htmlentities((string) (isset($hero_description) && ($hero_description !== '')?$hero_description:'专业的教育管理系统，集成招生管理、课程管理、学员管理、财务管理等核心功能，助力教育机构实现数字化转型升级。')); ?>
                </p>
                <div class="hero-actions">
                    <a href="<?php echo htmlentities((string) (isset($hero_btn1_url) && ($hero_btn1_url !== '')?$hero_btn1_url:'/article')); ?>" class="btn btn-primary btn-lg me-3">
                        <?php echo htmlentities((string) (isset($hero_btn1_text) && ($hero_btn1_text !== '')?$hero_btn1_text:'了解更多')); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="<?php echo htmlentities((string) (isset($hero_btn2_url) && ($hero_btn2_url !== '')?$hero_btn2_url:'/admin/login')); ?>" class="btn btn-outline-light btn-lg" target="_blank">
                        <?php echo htmlentities((string) (isset($hero_btn2_text) && ($hero_btn2_text !== '')?$hero_btn2_text:'立即体验')); ?>
                    </a>
                </div>
                <div class="hero-stats">
                    <?php if(!(empty($heroStatistics) || (($heroStatistics instanceof \think\Collection || $heroStatistics instanceof \think\Paginator ) && $heroStatistics->isEmpty()))): if(is_array($heroStatistics) || $heroStatistics instanceof \think\Collection || $heroStatistics instanceof \think\Paginator): if( count($heroStatistics)==0 ) : echo "" ;else: foreach($heroStatistics as $k=>$stat): if($k > 0): ?><div class="stat-divider"></div><?php endif; ?>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo htmlentities((string) $stat['value']); ?><?php echo htmlentities((string) (isset($stat['suffix']) && ($stat['suffix'] !== '')?$stat['suffix']:'')); ?></span>
                        <span class="stat-label"><?php echo htmlentities((string) $stat['label']); ?></span>
                    </div>
                    <?php endforeach; endif; else: echo "" ;endif; else: ?>
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">教育机构</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-number">99.9%</span>
                        <span class="stat-label">服务可用性</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-number">10W+</span>
                        <span class="stat-label">日均访问</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-visual">
                    <div class="dashboard-preview">
                        <div class="preview-header">
                            <div class="preview-dots">
                                <span></span><span></span><span></span>
                            </div>
                            <div class="preview-title">EduAdmin 管理后台</div>
                        </div>
                        <div class="preview-body">
                            <div class="preview-stat-row">
                                <div class="preview-stat">
                                    <div class="ps-label">学员总数</div>
                                    <div class="ps-value">12,847</div>
                                    <div class="ps-trend up">+12.5%</div>
                                </div>
                                <div class="preview-stat">
                                    <div class="ps-label">本月营收</div>
                                    <div class="ps-value">¥386.2K</div>
                                    <div class="ps-trend up">+8.3%</div>
                                </div>
                            </div>
                            <div class="preview-chart">
                                <div class="chart-bars">
                                    <div class="bar" style="height:45%"></div>
                                    <div class="bar" style="height:60%"></div>
                                    <div class="bar active" style="height:80%"></div>
                                    <div class="bar" style="height:55%"></div>
                                    <div class="bar" style="height:70%"></div>
                                    <div class="bar" style="height:65%"></div>
                                    <div class="bar" style="height:90%"></div>
                                </div>
                            </div>
                            <div class="preview-list">
                                <div class="preview-item">
                                    <div class="pi-avatar">李</div>
                                    <div class="pi-info">
                                        <div class="pi-name">李明</div>
                                        <div class="pi-action">报名课程：Python编程</div>
                                    </div>
                                    <div class="pi-time">刚刚</div>
                                </div>
                                <div class="preview-item">
                                    <div class="pi-avatar" style="background:#6366f1">王</div>
                                    <div class="pi-info">
                                        <div class="pi-name">王芳</div>
                                        <div class="pi-action">缴费完成：¥5,800</div>
                                    </div>
                                    <div class="pi-time">3分钟前</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 功能特性 -->
<section class="features-section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><?php echo htmlentities((string) (isset($features_tag) && ($features_tag !== '')?$features_tag:'核心功能')); ?></div>
            <h2 class="section-title"><?php echo htmlentities((string) (isset($features_title) && ($features_title !== '')?$features_title:'一站式教育管理解决方案')); ?></h2>
            <p class="section-desc"><?php echo htmlentities((string) (isset($features_desc) && ($features_desc !== '')?$features_desc:'覆盖招生、运营、教学、财务全流程，让管理更高效')); ?></p>
        </div>
        <div class="row g-4">
            <?php if(!(empty($features) || (($features instanceof \think\Collection || $features instanceof \think\Paginator ) && $features->isEmpty()))): if(is_array($features) || $features instanceof \think\Collection || $features instanceof \think\Paginator): if( count($features)==0 ) : echo "" ;else: foreach($features as $key=>$feat): ?>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <?php if(!(empty($feat['icon_image']) || (($feat['icon_image'] instanceof \think\Collection || $feat['icon_image'] instanceof \think\Paginator ) && $feat['icon_image']->isEmpty()))): ?>
                        <img src="<?php echo htmlentities((string) $feat['icon_image']); ?>" alt="<?php echo htmlentities((string) $feat['title']); ?>" style="width:24px;height:24px;">
                        <?php else: ?>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo htmlentities((string) $feat['title']); ?></h3>
                    <p><?php echo htmlentities((string) $feat['description']); ?></p>
                </div>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 数据统计 -->
<?php if(!(empty($statistics) || (($statistics instanceof \think\Collection || $statistics instanceof \think\Paginator ) && $statistics->isEmpty()))): ?>
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <?php if(is_array($statistics) || $statistics instanceof \think\Collection || $statistics instanceof \think\Paginator): if( count($statistics)==0 ) : echo "" ;else: foreach($statistics as $key=>$st): ?>
            <div class="stat-counter">
                <div class="stat-icon">
                    <?php if(!(empty($st['icon_class']) || (($st['icon_class'] instanceof \think\Collection || $st['icon_class'] instanceof \think\Paginator ) && $st['icon_class']->isEmpty()))): ?>
                    <i class="bi <?php echo htmlentities((string) $st['icon_class']); ?>"></i>
                    <?php else: ?>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    <?php endif; ?>
                </div>
                <div class="stat-info">
                    <span class="stat-value" data-target="<?php echo htmlentities((string) $st['value']); ?>">0</span>
                    <span class="stat-suffix"><?php echo htmlentities((string) (isset($st['suffix']) && ($st['suffix'] !== '')?$st['suffix']:'')); ?></span>
                </div>
                <span class="stat-caption"><?php echo htmlentities((string) $st['label']); ?></span>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 解决方案 -->
<section class="solutions-section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><?php echo htmlentities((string) (isset($solutions_tag) && ($solutions_tag !== '')?$solutions_tag:'解决方案')); ?></div>
            <h2 class="section-title"><?php echo htmlentities((string) (isset($solutions_title) && ($solutions_title !== '')?$solutions_title:'适用各类教育机构')); ?></h2>
            <p class="section-desc"><?php echo htmlentities((string) (isset($solutions_desc) && ($solutions_desc !== '')?$solutions_desc:'针对不同类型的教育机构，提供专业化解决方案')); ?></p>
        </div>
        <div class="row g-4">
            <?php if(!(empty($solutions) || (($solutions instanceof \think\Collection || $solutions instanceof \think\Paginator ) && $solutions->isEmpty()))): if(is_array($solutions) || $solutions instanceof \think\Collection || $solutions instanceof \think\Paginator): if( count($solutions)==0 ) : echo "" ;else: foreach($solutions as $key=>$sol): ?>
            <div class="col-md-4">
                <div class="solution-card <?php if($sol['is_featured']): ?>featured<?php endif; ?>">
                    <?php if($sol['is_featured']): ?><div class="solution-badge">热门推荐</div><?php endif; ?>
                    <div class="solution-icon">
                        <?php if(!(empty($sol['icon_image']) || (($sol['icon_image'] instanceof \think\Collection || $sol['icon_image'] instanceof \think\Paginator ) && $sol['icon_image']->isEmpty()))): ?>
                        <img src="<?php echo htmlentities((string) $sol['icon_image']); ?>" alt="<?php echo htmlentities((string) $sol['title']); ?>" style="width:32px;height:32px;">
                        <?php else: ?>
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#1677ff" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo htmlentities((string) $sol['title']); ?></h3>
                    <p><?php echo htmlentities((string) $sol['description']); ?></p>
                    <?php if(!(empty($sol['features']) || (($sol['features'] instanceof \think\Collection || $sol['features'] instanceof \think\Paginator ) && $sol['features']->isEmpty()))): ?>
                    <ul class="solution-features">
                        <?php if(is_array($sol['features']) || $sol['features'] instanceof \think\Collection || $sol['features'] instanceof \think\Paginator): if( count($sol['features'])==0 ) : echo "" ;else: foreach($sol['features'] as $key=>$f): ?>
                        <li><?php echo htmlentities((string) $f); ?></li>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 客户案例 -->
<?php if(!(empty($cases) || (($cases instanceof \think\Collection || $cases instanceof \think\Paginator ) && $cases->isEmpty()))): ?>
<section class="cases-section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><?php echo htmlentities((string) (isset($cases_tag) && ($cases_tag !== '')?$cases_tag:'客户案例')); ?></div>
            <h2 class="section-title"><?php echo htmlentities((string) (isset($cases_title) && ($cases_title !== '')?$cases_title:'他们都在用EduAdmin')); ?></h2>
            <p class="section-desc"><?php echo htmlentities((string) (isset($cases_desc) && ($cases_desc !== '')?$cases_desc:'来自教育行业客户的真实评价，用实力赢得信任')); ?></p>
        </div>
        <div class="row g-4">
            <?php if(is_array($cases) || $cases instanceof \think\Collection || $cases instanceof \think\Paginator): if( count($cases)==0 ) : echo "" ;else: foreach($cases as $key=>$cs): ?>
            <div class="col-md-6 col-lg-4">
                <div class="case-card">
                    <div class="case-stars">
                        <?php $__FOR_START_852286647__=1;$__FOR_END_852286647__=$cs['rating'];for($i=$__FOR_START_852286647__;$i < $__FOR_END_852286647__;$i+=1){ ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <?php } $__FOR_START_34898791__=$cs['rating']+1;$__FOR_END_34898791__=5;for($i=$__FOR_START_34898791__;$i < $__FOR_END_34898791__;$i+=1){ ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <?php } ?>
                    </div>
                    <blockquote class="case-quote"><?php echo htmlentities((string) $cs['content']); ?></blockquote>
                    <div class="case-author">
                        <?php if(!(empty($cs['client_avatar']) || (($cs['client_avatar'] instanceof \think\Collection || $cs['client_avatar'] instanceof \think\Paginator ) && $cs['client_avatar']->isEmpty()))): ?>
                        <img src="<?php echo htmlentities((string) $cs['client_avatar']); ?>" alt="<?php echo htmlentities((string) $cs['client_name']); ?>" class="case-avatar">
                        <?php else: ?>
                        <div class="case-avatar-placeholder"><?php echo mb_substr($cs['client_name'], 0, 1); ?></div>
                        <?php endif; ?>
                        <div class="case-meta">
                            <strong class="case-name"><?php echo htmlentities((string) $cs['client_name']); ?></strong>
                            <?php if(!(empty($cs['company']) || (($cs['company'] instanceof \think\Collection || $cs['company'] instanceof \think\Paginator ) && $cs['company']->isEmpty()))): ?>
                            <span class="case-role"><?php echo htmlentities((string) (isset($cs['position']) && ($cs['position'] !== '')?$cs['position']:'')); ?> · <?php echo htmlentities((string) $cs['company']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 最新文章 -->
<?php if(!(empty($recommendArticles) || (($recommendArticles instanceof \think\Collection || $recommendArticles instanceof \think\Paginator ) && $recommendArticles->isEmpty()))): ?>
<section class="articles-section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><?php echo htmlentities((string) (isset($news_tag) && ($news_tag !== '')?$news_tag:'新闻动态')); ?></div>
            <h2 class="section-title"><?php echo htmlentities((string) (isset($news_title) && ($news_title !== '')?$news_title:'了解更多')); ?></h2>
            <p class="section-desc"><?php echo htmlentities((string) (isset($news_desc) && ($news_desc !== '')?$news_desc:'产品更新、行业资讯、使用技巧，持续为您带来有价值的内容')); ?></p>
        </div>
        <div class="row g-4">
            <?php if(is_array($recommendArticles) || $recommendArticles instanceof \think\Collection || $recommendArticles instanceof \think\Paginator): if( count($recommendArticles)==0 ) : echo "" ;else: foreach($recommendArticles as $key=>$article): ?>
            <div class="col-md-6 col-lg-4">
                <a href="<?php echo htmlentities((string) (isset($article['url']) && ($article['url'] !== '')?$article['url']:'')); ?>" class="article-card">
                    <div class="article-thumb">
                        <?php if(!(empty($article['cover_image']) || (($article['cover_image'] instanceof \think\Collection || $article['cover_image'] instanceof \think\Paginator ) && $article['cover_image']->isEmpty()))): ?>
                        <img src="<?php echo htmlentities((string) $article['cover_image']); ?>" alt="<?php echo htmlentities((string) $article['title']); ?>">
                        <?php else: ?>
                        <div class="article-thumb-placeholder">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                        <?php endif; if(!(empty($article['channel']) || (($article['channel'] instanceof \think\Collection || $article['channel'] instanceof \think\Paginator ) && $article['channel']->isEmpty()))): ?>
                        <span class="article-tag"><?php echo htmlentities((string) (isset($article['channel']['name']) && ($article['channel']['name'] !== '')?$article['channel']['name']:'')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="article-body">
                        <div class="article-meta">
                            <span><?php echo htmlentities((string) date('Y-m-d',!is_numeric($article['published_at'])? strtotime($article['published_at']) : $article['published_at'])); ?></span>
                            <span><i class="far fa-eye"></i> <?php echo htmlentities((string) (isset($article['views']) && ($article['views'] !== '')?$article['views']:0)); ?></span>
                        </div>
                        <h3 class="article-title"><?php echo htmlentities((string) $article['title']); ?></h3>
                        <p class="article-excerpt"><?php echo mb_substr(strip_tags($article['description'] ?? $article['content'] ?? ''), 0, 80); ?>...</p>
                    </div>
                </a>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?php if(!(empty($navCategories['0']['slug']) || (($navCategories['0']['slug'] instanceof \think\Collection || $navCategories['0']['slug'] instanceof \think\Paginator ) && $navCategories['0']['slug']->isEmpty()))): ?>/<?php echo htmlentities((string) $navCategories['0']['slug']); else: ?>/news<?php endif; ?>" class="btn btn-outline-primary btn-lg">
                查看更多文章
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 合作伙伴 -->
<?php if(!(empty($partners) || (($partners instanceof \think\Collection || $partners instanceof \think\Paginator ) && $partners->isEmpty()))): ?>
<section class="partners-section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><?php echo htmlentities((string) (isset($partners_tag) && ($partners_tag !== '')?$partners_tag:'合作伙伴')); ?></div>
            <h2 class="section-title"><?php echo htmlentities((string) (isset($partners_title) && ($partners_title !== '')?$partners_title:'携手共创教育未来')); ?></h2>
            <p class="section-desc"><?php echo htmlentities((string) (isset($partners_desc) && ($partners_desc !== '')?$partners_desc:'与行业领先机构建立深度合作，共同推动教育数字化')); ?></p>
        </div>
        <div class="partners-grid">
            <?php if(is_array($partners) || $partners instanceof \think\Collection || $partners instanceof \think\Paginator): if( count($partners)==0 ) : echo "" ;else: foreach($partners as $key=>$pt): ?>
            <a <?php if(!(empty($pt['website_url']) || (($pt['website_url'] instanceof \think\Collection || $pt['website_url'] instanceof \think\Paginator ) && $pt['website_url']->isEmpty()))): ?>href="<?php echo htmlentities((string) $pt['website_url']); ?>" target="_blank" rel="nofollow"<?php endif; ?> class="partner-item" title="<?php echo htmlentities((string) $pt['name']); ?>">
                <?php if(!(empty($pt['logo_image']) || (($pt['logo_image'] instanceof \think\Collection || $pt['logo_image'] instanceof \think\Paginator ) && $pt['logo_image']->isEmpty()))): ?>
                <img src="<?php echo htmlentities((string) $pt['logo_image']); ?>" alt="<?php echo htmlentities((string) $pt['name']); ?>" class="partner-logo">
                <?php else: ?>
                <span class="partner-name-text"><?php echo htmlentities((string) $pt['name']); ?></span>
                <?php endif; ?>
            </a>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA 区域 -->
<section class="cta-section">
    <div class="container">
        <div class="cta-inner">
            <h2><?php echo htmlentities((string) (isset($cta_title) && ($cta_title !== '')?$cta_title:'准备好提升您的教育管理水平了吗？')); ?></h2>
            <p><?php echo htmlentities((string) (isset($cta_description) && ($cta_description !== '')?$cta_description:'立即开始14天免费试用，体验完整功能，无需绑定信用卡')); ?></p>
            <div class="cta-actions">
                <a href="<?php echo htmlentities((string) (isset($cta_btn1_url) && ($cta_btn1_url !== '')?$cta_btn1_url:'/admin/login')); ?>" class="btn btn-light btn-lg me-3" target="_blank">
                    <?php echo htmlentities((string) (isset($cta_btn1_text) && ($cta_btn1_text !== '')?$cta_btn1_text:'免费试用')); ?>
                </a>
                <a href="<?php echo htmlentities((string) (isset($cta_btn2_url) && ($cta_btn2_url !== '')?$cta_btn2_url:'/article')); ?>" class="btn btn-outline-light btn-lg">
                    <?php echo htmlentities((string) (isset($cta_btn2_text) && ($cta_btn2_text !== '')?$cta_btn2_text:'了解更多')); ?>
                </a>
            </div>
        </div>
    </div>
</section>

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
    
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 滚动动画
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, {threshold: 0.1});

    document.querySelectorAll('.feature-card, .solution-card, .article-card, .case-card, .stat-counter, .partner-item').forEach(function(el) {
        observer.observe(el);
    });

    // 数字滚动动画
    const counterObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                var el = entry.target;
                var target = parseInt(el.getAttribute('data-target')) || 0;
                var duration = 1500;
                var startTime = null;
                function animate(ts) {
                    if (!startTime) startTime = ts;
                    var progress = Math.min((ts - startTime) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.floor(eased * target);
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    } else {
                        el.textContent = target;
                    }
                }
                requestAnimationFrame(animate);
                counterObserver.unobserve(el);
            }
        });
    }, {threshold: 0.5});

    document.querySelectorAll('.stat-value[data-target]').forEach(function(el) {
        counterObserver.observe(el);
    });
});
</script>

</body>
</html>
