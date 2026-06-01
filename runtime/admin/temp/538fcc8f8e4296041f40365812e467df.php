<?php /*a:1:{s:61:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\main.html";i:1778680052;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<script>(function(){var t=localStorage.getItem('eduadmin_theme')||'light';document.documentElement.setAttribute('data-bs-theme',t);})();</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduAdmin - 管理后台</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 250px; --sidebar-collapsed: 68px; --topbar-h: 56px;
            --primary: #3b82f6; --primary-light: #60a5fa; --primary-bg: #eff6ff;
            --text: #1e293b; --text-secondary: #475569; --text-light: #94a3b8;
            --border: #e2e8f0; --bg: #f1f5f9; --card: #ffffff;
            --success: #10b981; --warning: #f59e0b; --danger: #ef4444; --info: #3b82f6;
            --radius: 10px; --radius-sm: 6px; --radius-lg: 14px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,.04); --shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,.08), 0 4px 6px -4px rgba(0,0,0,.04);
            --transition: 0.2s cubic-bezier(.4,0,.2,1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg); color: var(--text); font-size: 14px; line-height: 1.6;
            overflow: hidden; height: 100vh;
        }

        /* ===== Layout ===== */
        .app { display: flex; height: 100vh; }

        /* ===== Sidebar ===== */
        .sidebar {
            width: var(--sidebar-w); height: 100vh; display: flex; flex-direction: column; flex-shrink: 0;
            transition: width var(--transition); position: relative; z-index: 100;
            background: #1e293b;
            border-right: 1px solid rgba(255,255,255,.04);
        }
        .sidebar.collapsed { width: var(--sidebar-collapsed); }

        /* Brand */
        .sidebar-brand {
            height: var(--topbar-h); display: flex; align-items: center; gap: 12px;
            padding: 0 18px; flex-shrink: 0; border-bottom: 1px solid rgba(255,255,255,.06);
            overflow: hidden;
        }
        .sb-logo {
            width: 38px; height: 38px; flex-shrink: 0;
            background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 19px; color: #fff; box-shadow: 0 4px 16px rgba(59,130,246,.3);
        }
        .sb-name {
            font-size: 18px; font-weight: 700; color: #f1f5f9; white-space: nowrap; letter-spacing: -.3px;
            transition: opacity .15s;
        }
        .sidebar.collapsed .sb-name { opacity: 0; pointer-events: none; width: 0; }

        /* Nav scroll area */
        .sidebar-nav {
            flex: 1; overflow-y: auto; overflow-x: hidden; padding: 12px 10px;
        }
        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.08); border-radius: 3px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }

        /* Section label */
        .nav-section { margin-bottom: 2px; }
        .nav-label {
            padding: 16px 14px 8px; font-size: 10px; text-transform: uppercase;
            letter-spacing: 1.5px; color: rgba(255,255,255,.28); font-weight: 600;
            transition: opacity var(--transition); white-space: nowrap;
        }
        .sidebar.collapsed .nav-label { opacity: 0; height: 0; overflow: hidden; padding: 0; margin: 0; }

        /* Nav item (parent menu) */
        .nav-item {
            display: flex; align-items: center; gap: 11px; padding: 10px 14px; margin: 1px 0;
            color: rgba(255,255,255,.65); border-radius: 8px; cursor: pointer;
            border: none; background: none; width: 100%; text-align: left;
            font-size: 13.5px; font-weight: 500; font-family: inherit;
            transition: all .18s ease; white-space: nowrap; position: relative;
        }
        .nav-item:hover { background: rgba(255,255,255,.06); color: rgba(255,255,255,.92); }
        .nav-item.active {
            background: rgba(59,130,246,.18); color: #e0e7ff; font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(59,130,246,.12);
        }
        .nav-item.active::before {
            content: ''; position: absolute; left: 0; top: 8px; bottom: 8px;
            width: 3px; background: #3b82f6; border-radius: 0 3px 3px 0;
        }
        .nav-icon { font-size: 19px; flex-shrink: 0; width: 22px; text-align: center; opacity: .85; }
        .nav-item.active .nav-icon { opacity: 1; }
        .nav-text { flex: 1; line-height: 1.3; }
        .nav-arrow { font-size: 10px; color: rgba(255,255,255,.22); transition: transform .2s ease; margin-left: auto; }
        .nav-item:hover .nav-arrow { color: rgba(255,255,255,.4); }
        .nav-section.open > .nav-item .nav-arrow { transform: rotate(90deg); }

        /* Subnav */
        .subnav {
            overflow: hidden; max-height: 0;
            transition: max-height .3s ease, margin .2s;
            padding-left: 34px;
        }
        .nav-section.open > .subnav { max-height: 600px; margin: 2px 0; }
        .subnav-item {
            display: flex; align-items: center; padding: 8px 12px;
            color: rgba(255,255,255,.45); border: none; background: none;
            width: 100%; text-align: left; font-size: 13px; font-family: inherit;
            cursor: pointer; transition: all .15s ease; border-radius: 6px;
            position: relative; white-space: nowrap; margin: 1px 0;
        }
        .subnav-item::before {
            content: ''; position: absolute; left: -18px; top: 50%; transform: translateY(-50%);
            width: 5px; height: 5px; border-radius: 50%; background: rgba(255,255,255,.1);
            transition: all .2s ease;
        }
        .subnav-item:hover { color: rgba(255,255,255,.85); background: rgba(255,255,255,.04); }
        .subnav-item:hover::before { background: rgba(255,255,255,.3); }
        .subnav-item.active { color: #c7d2fe; background: rgba(59,130,246,.1); font-weight: 500; }
        .subnav-item.active::before { background: #3b82f6; box-shadow: 0 0 6px rgba(59,130,246,.4); }
        .subnav-item.active::after {
            content: ''; position: absolute; left: 0; top: 6px; bottom: 6px;
            width: 2px; background: #2563eb; border-radius: 1px; opacity: .6;
        }

        /* Collapsed state */
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .nav-arrow { display: none; }
        .sidebar.collapsed .nav-item { justify-content: center; padding: 10px 0; margin: 1px 0; }
        .sidebar.collapsed .subnav { display: none; }
        .sidebar.collapsed .nav-section { margin: 0 3px; }
        .sidebar.collapsed .nav-item.active::before { display: none; }

        /* Footer */
        .sidebar-footer {
            padding: 10px; border-top: 1px solid rgba(255,255,255,.06); flex-shrink: 0; overflow: hidden;
        }
        .sb-collapse-btn {
            display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px;
            background: transparent; border: 1px solid rgba(255,255,255,.06);
            border-radius: 8px; color: rgba(255,255,255,.38);
            cursor: pointer; font-size: 12.5px; font-family: inherit; font-weight: 500;
            transition: all var(--transition); white-space: nowrap; letter-spacing: .3px;
        }
        .sb-collapse-btn:hover { background: rgba(255,255,255,.05); color: rgba(255,255,255,.65); border-color: rgba(255,255,255,.12); }
        .sb-collapse-btn i { font-size: 14px; transition: transform var(--transition); opacity: .7; }
        .sb-collapse-btn:hover i { opacity: 1; }
        .sidebar.collapsed .sb-collapse-btn { justify-content: center; padding: 8px 0; }
        .sidebar.collapsed .sb-collapse-btn i { transform: rotate(180deg); }
        .sidebar.collapsed .sb-collapse-btn span { display: none; }

        /* ===== Main Area ===== */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }

        /* ===== Topbar ===== */
        .topbar {
            height: var(--topbar-h); background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
            border-bottom: 1px solid var(--border); display: flex; align-items: center;
            padding: 0 24px; gap: 14px; flex-shrink: 0;
            box-shadow: 0 1px 1px rgba(0,0,0,.02), 0 2px 4px rgba(0,0,0,.03);
        }
        .topbar-mobile-btn {
            display: none; width: 36px; height: 36px; align-items: center; justify-content: center;
            background: none; border: none; border-radius: var(--radius-sm); color: var(--text-secondary);
            cursor: pointer; font-size: 20px; transition: all var(--transition);
        }
        .topbar-mobile-btn:hover { background: var(--bg); color: var(--primary); }

        .breadcrumb-wrap { flex: 1; min-width: 0; }
        .breadcrumb { margin: 0; padding: 0; font-size: 13px; --bs-breadcrumb-divider: '/'; }
        .breadcrumb .breadcrumb-item { color: var(--text-secondary); }
        .breadcrumb .breadcrumb-item.active { color: var(--text); font-weight: 500; }

        .topbar-actions { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
        .tb-btn {
            width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;
            background: none; border: none; border-radius: var(--radius); color: var(--text-secondary);
            cursor: pointer; font-size: 18px; position: relative;
            transition: all var(--transition);
        }
        .tb-btn:hover { background: var(--bg); color: var(--primary); }
        .tb-btn .badge-dot {
            position: absolute; top: 7px; right: 7px; width: 8px; height: 8px;
            border-radius: 50%; background: var(--danger); border: 2px solid #fff;
        }
        .tb-divider { width: 1px; height: 22px; background: var(--border); margin: 0 6px; }

        /* User */
        .user-wrap { position: relative; }
        .user-btn {
            display: flex; align-items: center; gap: 8px; padding: 4px 8px;
            background: none; border: none; border-radius: var(--radius); cursor: pointer;
            transition: background var(--transition); font-family: inherit; color: var(--text);
        }
        .user-btn:hover { background: var(--bg); }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 14px; font-weight: 700; flex-shrink: 0;
        }
        .user-meta { text-align: left; line-height: 1.3; }
        .user-name { font-size: 13px; font-weight: 600; }
        .user-role { font-size: 11px; color: var(--text-light); }

        /* Dropdowns */
        .dropdown-panel {
            position: absolute; top: calc(100% + 8px); right: 0;
            width: 340px; background: var(--card); border: 1px solid var(--border);
            border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);
            opacity: 0; visibility: hidden; transform: translateY(-4px);
            transition: all var(--transition); z-index: 200; overflow: hidden;
        }
        .dropdown-panel.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .dp-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 16px; border-bottom: 1px solid var(--border);
            font-weight: 600; font-size: 14px;
        }
        .dp-body { max-height: 340px; overflow-y: auto; }
        .dp-footer { padding: 10px 16px; border-top: 1px solid var(--border); text-align: center; }
        .dp-footer a { color: var(--primary); font-size: 13px; text-decoration: none; font-weight: 500; }
        .dp-footer a:hover { text-decoration: underline; }

        /* User dropdown */
        .user-dropdown {
            position: absolute; top: calc(100% + 6px); right: 0; min-width: 200px;
            background: var(--card); border: 1px solid var(--border);
            border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);
            opacity: 0; visibility: hidden; transform: translateY(-4px);
            transition: all var(--transition); z-index: 200; overflow: hidden;
        }
        .user-wrap.open .user-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
        .ud-header { padding: 14px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 10px; }
        .ud-header .avatar-lg { width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg,#3b82f6,#60a5fa); display: flex; align-items: center; justify-content: center; color:#fff; font-size:18px; font-weight:700; }
        .ud-name { font-size: 14px; font-weight: 600; }
        .ud-role { font-size: 11px; color: var(--text-light); }
        .ud-item {
            display: flex; align-items: center; gap: 10px; padding: 9px 14px;
            color: var(--text-secondary); font-size: 13px; cursor: pointer;
            border: none; background: none; width: 100%; text-align: left;
            font-family: inherit; transition: all var(--transition);
        }
        .ud-item:hover { background: var(--bg); color: var(--primary); }
        .ud-item i { font-size: 16px; width: 20px; }
        .ud-item.danger { color: var(--danger); }
        .ud-item.danger:hover { background: #fef2f2; }

        /* Notif */
        .notif-item {
            padding: 12px 16px; border-bottom: 1px solid var(--border); cursor: pointer;
            transition: background var(--transition);
        }
        .notif-item:hover { background: var(--bg); }
        .notif-item.unread { background: var(--primary-bg); }
        .notif-item-title { font-size: 13px; font-weight: 500; margin-bottom: 2px; }
        .notif-item-content { font-size: 12px; color: var(--text-secondary); }
        .notif-item-time { font-size: 11px; color: var(--text-light); margin-top: 4px; }

        /* ===== Content ===== */
        .content-area { flex: 1; overflow: hidden; background: linear-gradient(135deg, #f1f5f9 0%, #f8fafc 30%, #f1f5f9 100%); }
        .page-frame { width: 100%; height: 100%; border: none; display: block; }

        /* ===== Overlay ===== */
        .overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.35);
            z-index: 99; backdrop-filter: blur(1px);
        }
        .overlay.show { display: block; }

        /* ===== Toast ===== */
        .toast-container { position: fixed; top: 16px; right: 16px; z-index: 9999; }

        /* ===== Mobile ===== */
        @media (max-width: 991px) {
            .sidebar {
                position: fixed; left: 0; top: 0; transform: translateX(-100%);
                transition: transform var(--transition); z-index: 100;
                width: var(--sidebar-w) !important;
            }
            .sidebar.mobile-open { transform: translateX(0); }
            .sidebar.mobile-open .sb-name, .sidebar.mobile-open .nav-text,
            .sidebar.mobile-open .nav-arrow, .sidebar.mobile-open .nav-label { display: inline-block !important; opacity: 1 !important; }
            .sidebar.mobile-open .subnav { display: block !important; }
            .sidebar.mobile-open .nav-item { justify-content: flex-start !important; padding: 9px 13px !important; }
            .sidebar.mobile-open .sb-collapse-btn { justify-content: flex-start !important; padding: 8px 12px !important; }
            .sidebar.mobile-open .sb-collapse-btn span { display: inline !important; }
            .sidebar.mobile-open .sb-collapse-btn i { transform: rotate(0) !important; }
            .topbar-mobile-btn { display: flex; }
        }
    </style>
</head>
<body>
<div class="app">
    <!-- ========== Sidebar ========== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sb-logo"><i class="bi bi-mortarboard-fill"></i></div>
            <span class="sb-name">EduAdmin</span>
        </div>
        <nav class="sidebar-nav" id="sidebarNav">
            <div class="d-flex justify-content-center py-5">
                <div class="spinner-grow spinner-grow-sm text-white-50" role="status"></div>
            </div>
        </nav>
        <div class="sidebar-footer">
            <button class="sb-collapse-btn" onclick="toggleSidebar()">
                <i class="bi bi-chevron-left" id="collapseIcon"></i>
                <span id="collapseLabel">收起菜单</span>
            </button>
        </div>
    </aside>

    <!-- ========== Main ========== -->
    <div class="main">
        <!-- Topbar -->
        <header class="topbar">
            <button class="topbar-mobile-btn" onclick="toggleMobile()"><i class="bi bi-list"></i></button>
            <nav class="breadcrumb-wrap" aria-label="breadcrumb">
                <ol class="breadcrumb" id="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-secondary" data-i18n="首页">首页</a></li>
                    <li class="breadcrumb-item active" id="bcCurrent" data-i18n="控制台">控制台</li>
                </ol>
            </nav>
            <div class="topbar-actions">
                <!-- Language -->
                <div class="dropdown">
                    <button class="tb-btn" data-bs-toggle="dropdown" data-i18n-title="切换语言" title="切换语言"><i class="bi bi-globe2"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end" id="langDropdownMenu" style="min-width:120px;"></ul>
                </div>
                <!-- Theme Toggle -->
                <button class="tb-btn" id="themeToggleBtn" data-i18n-title="暗色模式" title="暗色模式"><i class="bi bi-moon-fill" id="themeToggleIcon"></i></button>
                <!-- Fullscreen -->
                <button class="tb-btn" onclick="toggleFullscreen()" data-i18n-title="全屏" title="全屏"><i class="bi bi-fullscreen" id="fsIcon"></i></button>
                <!-- Notifications -->
                <div class="position-relative" id="notifWrap">
                    <button class="tb-btn" onclick="togglePanel('notifWrap','notifPanel')" data-i18n-title="通知" title="通知"><i class="bi bi-bell"></i><span class="badge-dot" id="notifDot" style="display:none;"></span></button>
                    <div class="dropdown-panel" id="notifPanel">
                        <div class="dp-header"><span data-i18n="通知中心">通知中心</span><a href="javascript:void(0)" class="text-decoration-none" style="font-size:12px;color:var(--primary);" onclick="markAllRead()" data-i18n="全部已读">全部已读</a></div>
                        <div class="dp-body" id="notifList"><div class="text-center py-4 text-muted" data-i18n="暂无通知">暂无通知</div></div>
                        <div class="dp-footer"><a href="javascript:void(0)" onclick="goNotification()" data-i18n="查看全部通知">查看全部通知</a></div>
                    </div>
                </div>
                <div class="tb-divider"></div>
                <!-- User -->
                <div class="user-wrap" id="userWrap">
                    <button class="user-btn" onclick="togglePanel('userWrap','userDropdown')">
                        <div class="user-avatar" id="topAvatar">U</div>
                        <div class="user-meta d-none d-md-block">
                            <div class="user-name" id="topUserName">加载中...</div>
                            <div class="user-role" id="topUserRole">-</div>
                        </div>
                        <i class="bi bi-chevron-down" style="font-size:10px;color:var(--text-light)"></i>
                    </button>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="ud-header">
                            <div class="avatar-lg" id="dropAvatar">U</div>
                            <div><div class="ud-name" id="dropUserName">-</div><div class="ud-role" id="dropUserRole">-</div></div>
                        </div>
                        <button class="ud-item" onclick="goProfile()"><i class="bi bi-person"></i><span data-i18n="个人中心">个人中心</span></button>
                        <button class="ud-item" onclick="goAccountSettings()"><i class="bi bi-gear"></i><span data-i18n="账号设置">账号设置</span></button>
                        <hr style="margin:4px 0;opacity:.06;">
                        <button class="ud-item danger" onclick="doLogout()"><i class="bi bi-box-arrow-right"></i><span data-i18n="退出登录">退出登录</span></button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content-area">
            <iframe class="page-frame" id="pageFrame" src="/admin/dashboard"></iframe>
        </div>
    </div>
</div>

<!-- Overlay -->
<div class="overlay" id="overlay" onclick="toggleMobile()"></div>
<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<!-- ========== Scripts ========== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/static/admin/js/common.js?v=<?php echo filemtime(app()->getRootPath().'public/static/admin/js/common.js'); ?>"></script>
<script>
'use strict';

/* ===== CSRF & Toast ===== */
function getCsrfToken() {
    var name = 'csrf_token=';
    var cookies = document.cookie.split(';');
    for (var i = 0; i < cookies.length; i++) {
        var c = cookies[i].trim();
        if (c.indexOf(name) === 0) return c.substring(name.length);
    }
    return '';
}

function showToast(msg, type, dur) {
    type = type || 'success'; dur = dur || 3000;
    var c = document.getElementById('toastContainer');
    var el = document.createElement('div');
    el.className = 'alert alert-' + type + ' alert-dismissible fade show shadow-sm';
    el.style.cssText = 'min-width:280px;margin-bottom:8px;font-size:13px;';
    el.innerHTML = msg + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
    c.appendChild(el);
    setTimeout(function() { if (el.parentNode) el.remove(); }, dur);
}

/* ===== Navigation ===== */
function goPage(url, title, el) {
    document.getElementById('pageFrame').src = url;
    document.getElementById('bcCurrent').textContent = t('menu.' + title, title);
    // Update active states
    document.querySelectorAll('.nav-item.active, .subnav-item.active').forEach(function(b) { b.classList.remove('active'); });
    if (el) {
        el.classList.add('active');
        var section = el.closest('.nav-section');
        if (section && !section.classList.contains('open')) {
            section.classList.add('open');
        }
    }
    // Mobile: close sidebar
    document.getElementById('sidebar').classList.remove('mobile-open');
    document.getElementById('overlay').classList.remove('show');
}

/* ===== Sidebar ===== */
function toggleSidebar() {
    if (window.innerWidth <= 991) return;
    var sb = document.getElementById('sidebar');
    var isCollapsed = sb.classList.toggle('collapsed');
    document.getElementById('collapseLabel').textContent = isCollapsed ? t('common.展开', '展开') : t('common.收起菜单', '收起菜单');
    document.getElementById('collapseIcon').className = isCollapsed ? 'bi bi-chevron-right' : 'bi bi-chevron-left';
    localStorage.setItem('sidebar_collapsed', isCollapsed);
}
function restoreSidebar() {
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
        var sb = document.getElementById('sidebar');
        sb.classList.add('collapsed');
        document.getElementById('collapseLabel').textContent = t('common.展开', '展开');
        document.getElementById('collapseIcon').className = 'bi bi-chevron-right';
    }
}
function toggleMobile() {
    var sb = document.getElementById('sidebar');
    sb.classList.toggle('mobile-open');
    document.getElementById('overlay').classList.toggle('show');
}

/* ===== Dropdowns ===== */
function togglePanel(wrapId, panelId) {
    var wrap = document.getElementById(wrapId);
    var panel = document.getElementById(panelId);
    var isOpen = panel.classList.contains('show');
    // Close all
    document.querySelectorAll('.dropdown-panel.show, .user-dropdown.show, .user-wrap.open').forEach(function(el) {
        el.classList.remove('show', 'open');
    });
    if (!isOpen) {
        panel.classList.add('show');
        if (wrapId === 'userWrap') wrap.classList.add('open');
    }
}

document.addEventListener('click', function(e) {
    // Close dropdowns on outside click
    var notifWrap = document.getElementById('notifWrap');
    var notifPanel = document.getElementById('notifPanel');
    if (notifPanel && notifPanel.classList.contains('show') && !notifWrap.contains(e.target)) {
        notifPanel.classList.remove('show');
    }
    var userWrap = document.getElementById('userWrap');
    var userDropdown = document.getElementById('userDropdown');
    if (userDropdown && (userDropdown.classList.contains('show') || userWrap.classList.contains('open')) && !userWrap.contains(e.target)) {
        userDropdown.classList.remove('show');
        userWrap.classList.remove('open');
    }
});

/* ===== Fullscreen ===== */
function toggleFullscreen() {
    if (!document.fullscreenElement) { document.documentElement.requestFullscreen(); document.getElementById('fsIcon').className = 'bi bi-fullscreen-exit'; }
    else { document.exitFullscreen(); document.getElementById('fsIcon').className = 'bi bi-fullscreen'; }
}

/* ===== Auth ===== */
window.addEventListener('message', function(e) {
    if (e.data && e.data.type === 'auth_expired') window.location.href = '/admin/login';
});

var adminPermissions = [];

// 构建带认证的请求头
function authHeaders(extra) {
    var headers = extra || {};
    var csrf = getCsrfToken();
    if (csrf) headers['X-CSRF-TOKEN'] = csrf;
    headers['Accept'] = 'application/json';
    return headers;
}

function loadUserInfo() {
    var headers = authHeaders({ 'Accept': 'application/json' });
    fetch('/admin/auth/info', { headers: headers, credentials: 'same-origin' })
        .then(function(res) { return res.json(); })
        .then(function(res) {
            if (res.code !== 200) {
                console.warn('[UserInfo] API error code:', res.code, res.msg || res.message);
                renderMenus([]);
                return;
            }
            var user = res.data;
            var name = user.nickname || user.username || '未知';
            var initial = name.charAt(0).toUpperCase();
            var roles = (user.roles || []).join(', ') || '未知';
            document.getElementById('topAvatar').textContent = initial;
            document.getElementById('topUserName').textContent = name;
            document.getElementById('topUserRole').textContent = roles;
            document.getElementById('dropAvatar').textContent = initial;
            document.getElementById('dropUserName').textContent = name;
            document.getElementById('dropUserRole').textContent = roles;
            localStorage.setItem('admin_nickname', name);
            renderMenus(user.menus || []);
            adminPermissions = user.permissions || [];
            localStorage.setItem('admin_permissions', JSON.stringify(adminPermissions));
            loadTranslations(function(result) {
                if (result && result.code === 200 && result.data.availableLangs) {
                    _availableLangs = result.data.availableLangs;
                    _currentLang = result.data.currentLang || 'zh-cn';
                    updateLanguageSwitcher();
                }
            });
        }).catch(function(e) {
            renderMenus([]);
        });
}

function renderMenus(menus) {
    var nav = document.getElementById('sidebarNav');
    if (!menus || menus.length === 0) {
        nav.innerHTML = '<div class="text-center py-5" style="color:rgba(255,255,255,.6);font-size:13px;" data-i18n="暂无菜单">暂无菜单<br><small data-i18n="请检查用户权限配置" style="color:rgba(255,255,255,.3)">请检查用户权限配置</small></div>';
        return;
    }

    var html = '';
    var hasActive = false;
    function renderTree(tree) {
        for (var i = 0; i < tree.length; i++) {
            var item = tree[i];
            var iconName = (item.icon || 'circle').replace(/^bi-/, '');
            var itemName = t('menu.' + item.name, item.name);
            if (item.children && item.children.length > 0) {
                // 有子菜单：可展开的父级
                html += '<div class="nav-section">';
                html += '<button class="nav-item" onclick="toggleSubmenu(this)">';
                html += '<i class="bi bi-' + escHtml(iconName) + ' nav-icon"></i>';
                html += '<span class="nav-text" data-i18n="' + escHtml(item.name) + '">' + escHtml(itemName) + '</span>';
                html += '<i class="bi bi-chevron-right nav-arrow"></i>';
                html += '</button>';
                html += '<div class="subnav">';
                for (var j = 0; j < item.children.length; j++) {
                    var child = item.children[j];
                    var childIcon = (child.icon || 'circle').replace(/^bi-/, '');
                    var childName = t('menu.' + child.name, child.name);
                    var isActive = !hasActive;
                    if (isActive) hasActive = true;
                    html += '<button class="subnav-item' + (isActive ? ' active' : '') + '" data-path="' + escHtml(child.path||'') + '" onclick="goPage(\'' + escHtml(child.path) + '\',\'' + escHtml(child.name) + '\',this)">';
                    html += '<i class="bi bi-' + escHtml(childIcon) + '" style="font-size:13px;margin-right:6px;"></i>';
                    html += '<span data-i18n="' + escHtml(child.name) + '">' + escHtml(childName) + '</span></button>';
                }
                html += '</div></div>';
            } else {
                // 无子菜单：直接点击
                var isActive = !hasActive;
                if (isActive) hasActive = true;
                html += '<div class="nav-section">';
                html += '<button class="nav-item' + (isActive ? ' active' : '') + '" data-path="' + escHtml(item.path||'') + '" onclick="goPage(\'' + escHtml(item.path) + '\',\'' + escHtml(item.name) + '\',this)">';
                html += '<i class="bi bi-' + escHtml(iconName) + ' nav-icon"></i>';
                html += '<span class="nav-text" data-i18n="' + escHtml(item.name) + '">' + escHtml(itemName) + '</span></button></div>';
            }
        }
    }
    renderTree(menus);
    nav.innerHTML = html;
}

function toggleSubmenu(el) {
    var section = el.closest('.nav-section');
    if (section) section.classList.toggle('open');
}

function escHtml(str) {
    if (!str) return '';
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

/* ===== User Actions ===== */
function goProfile() {
    closeAllDropdowns();
    document.getElementById('pageFrame').src = '/admin/profile';
    document.getElementById('bcCurrent').textContent = t('menu.个人中心', '个人中心');
    document.querySelectorAll('.nav-item.active, .subnav-item.active').forEach(function(b) { b.classList.remove('active'); });
}
function goAccountSettings() {
    closeAllDropdowns();
    document.getElementById('pageFrame').src = '/admin/account-settings';
    document.getElementById('bcCurrent').textContent = t('menu.账号设置', '账号设置');
    document.querySelectorAll('.nav-item.active, .subnav-item.active').forEach(function(b) { b.classList.remove('active'); });
}
function doLogout() {
    closeAllDropdowns();
    fetch('/admin/logout', { method: 'POST', headers: authHeaders({ 'Content-Type': 'application/json' }) }).catch(function(){});
    window.location.href = '/admin/login';
}
function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-panel.show, .user-dropdown').forEach(function(el) { el.classList.remove('show'); });
    document.getElementById('userWrap').classList.remove('open');
}

/* ===== Notifications ===== */
function loadNotifs() {
    fetch('/admin/notification/recent', { headers: authHeaders(), credentials: 'same-origin' })
        .then(function(r) { return r.json(); })
        .then(function(res) { if (res.code === 200) renderNotifs(res.data.list, res.data.unreadCount); })
        .catch(function(){});
}
function renderNotifs(list, unreadCount) {
    document.getElementById('notifDot').style.display = unreadCount > 0 ? 'block' : 'none';
    var el = document.getElementById('notifList');
    if (!list || list.length === 0) { el.innerHTML = '<div class="text-center py-4 text-muted">' + t('common.暂无通知', '暂无通知') + '</div>'; return; }
    var typeLabels = { system: t('common.系统', '系统'), comment: t('common.评论', '评论'), login: t('common.登录', '登录'), content: t('common.内容', '内容') };
    var html = '';
    list.forEach(function(item) {
        var badge = item.type === 'comment' ? 'bg-success' : (item.type === 'login' ? 'bg-warning' : (item.type === 'content' ? 'bg-primary' : 'bg-info'));
        html += '<div class="notif-item' + (item.is_read==0?' unread':'') + '" onclick="handleNotifClick(' + item.id + ',\'' + (item.link||'') + '\')">';
        html += '<div class="notif-item-title"><span class="badge ' + badge + ' me-1" style="font-size:10px;">' + (typeLabels[item.type]||'系统') + '</span>' + item.title + '</div>';
        if (item.content) html += '<div class="notif-item-content">' + item.content + '</div>';
        html += '<div class="notif-item-time">' + fmtTime(item.create_time) + '</div></div>';
    });
    el.innerHTML = html;
}
function handleNotifClick(id, link) {
    fetch('/admin/notification/read/' + id, { method: 'PUT', headers: authHeaders() })
        .then(function() {
            if (link) { document.getElementById('pageFrame').src = link; document.getElementById('bcCurrent').textContent = '通知详情'; }
            document.getElementById('notifPanel').classList.remove('show');
            loadUnreadCount();
        }).catch(function(){});
}
function markAllRead(e) {
    if (e) e.stopPropagation();
    fetch('/admin/notification/read-all', { method: 'PUT', headers: authHeaders() })
        .then(function() {
            document.getElementById('notifDot').style.display = 'none';
            document.getElementById('notifList').innerHTML = '<div class="text-center py-4 text-muted">暂无通知</div>';
            loadUnreadCount();
        }).catch(function(){});
}
function loadUnreadCount() {
    fetch('/admin/notification/unread-count', { headers: authHeaders(), credentials: 'same-origin' })
        .then(function(r) { return r.json(); })
        .then(function(res) { document.getElementById('notifDot').style.display = (res.code===200 && res.data.count>0) ? 'block' : 'none'; })
        .catch(function(){});
}
function goNotification() {
    document.getElementById('notifPanel').classList.remove('show');
    document.getElementById('pageFrame').src = '/admin/notification';
    document.getElementById('bcCurrent').textContent = t('menu.通知管理', '通知管理');
    document.querySelectorAll('.nav-item.active, .subnav-item.active').forEach(function(b) { b.classList.remove('active'); });
}
function fmtTime(dt) {
    if (!dt) return '';
    var d = new Date(dt.replace(/-/g,'/'));
    var diff = Math.floor((Date.now() - d) / 1000);
    if (diff < 60) return '刚刚';
    if (diff < 3600) return Math.floor(diff/60) + '分钟前';
    if (diff < 86400) return Math.floor(diff/3600) + '小时前';
    if (diff < 2592000) return Math.floor(diff/86400) + '天前';
    return dt;
}

/* ===== Language ===== */
var _availableLangs = [], _currentLang = 'zh-cn';
function updateLanguageSwitcher() {
    var menu = document.getElementById('langDropdownMenu');
    if (!menu) return;
    var html = '';
    for (var i = 0; i < _availableLangs.length; i++) {
        var lang = _availableLangs[i];
        html += '<li><a class="dropdown-item' + (lang.code === _currentLang ? ' active' : '') + '" href="javascript:void(0)" data-lang="' + lang.code + '">' + lang.name + '</a></li>';
    }
    menu.innerHTML = html;
    menu.querySelectorAll('.dropdown-item').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            var code = this.getAttribute('data-lang');
            if (code !== _currentLang) switchLanguage(code, null, true);
        });
    });
}
document.addEventListener('translationsLoaded', function() { updateLanguageSwitcher(); });

/* ===== Init ===== */
loadUserInfo();
loadUnreadCount();
if (window.innerWidth > 991) restoreSidebar();
window.addEventListener('resize', function() {
    var sb = document.getElementById('sidebar');
    if (window.innerWidth > 991) { restoreSidebar(); sb.classList.remove('mobile-open'); document.getElementById('overlay').classList.remove('show'); }
    else { sb.classList.remove('collapsed'); }
});

/* ===== Theme Toggle ===== */
(function() {
    var KEY = 'eduadmin_theme';
    function getTheme() { return localStorage.getItem(KEY) || 'light'; }
    function setTheme(theme) { localStorage.setItem(KEY, theme); applyTheme(theme); }
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        var icon = document.getElementById('themeToggleIcon');
        if (icon) { icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill'; }
        // 通知 iframe 子页面
        try {
            document.getElementById('pageFrame').contentWindow.postMessage({ type: 'theme_changed', theme: theme }, '*');
        } catch (e) {}
    }
    applyTheme(getTheme());
    var btn = document.getElementById('themeToggleBtn');
    if (btn) {
        btn.addEventListener('click', function() {
            setTheme(getTheme() === 'dark' ? 'light' : 'dark');
        });
    }
})();
</script>
</body>
</html>
