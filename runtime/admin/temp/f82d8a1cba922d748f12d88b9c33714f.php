<?php /*a:2:{s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\model\builder.html";i:1778394116;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778393976;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>页面 - EduAdmin</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* =============================================
           Design Tokens — 浅色蓝色主题（与 main.html 保持一致）
           ============================================= */
        :root {
            --color-primary:        #1677ff;
            --color-primary-hover:  #4096ff;
            --color-primary-active: #0958d9;
            --color-primary-bg:     #e8f4ff;
            --color-primary-border: #91caff;

            --color-bg-layout:    #f5f6f8;
            --color-bg-container: #ffffff;
            --color-bg-hover:     #f5f7fa;
            --color-bg-active:    #e8f4ff;

            --color-success:  #00b96b;
            --color-warning:  #faad14;
            --color-error:    #ff4d4f;

            --color-text-base:      #1d2129;
            --color-text-secondary: #4e5969;
            --color-text-tertiary:  #86909c;
            --color-text-heading:   #0f172a;

            --color-border:       #e5e8ef;
            --color-border-light: #f2f3f5;

            --radius-sm:  4px;
            --radius-md:  6px;
            --radius-lg:  8px;
            --radius-xl:  12px;

            --transition: 0.18s ease;
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --shadow-card: 0 2px 8px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.04);

            /* ── Ant Design 变量兼容层（旧页面使用） ── */
            --ant-primary-1: #e6f7ff;
            --ant-primary-2: #bae7ff;
            --ant-primary-3: #91d5ff;
            --ant-primary-4: #69c0ff;
            --ant-primary-5: #40a9ff;
            --ant-primary-6: #1677ff;
            --ant-primary-7: #0958d9;
            --ant-primary-8: #003eb3;
            --ant-primary-9: #002c8c;
            --ant-primary-10: #001d66;

            --ant-gray-1: #ffffff;
            --ant-gray-2: #fafafa;
            --ant-gray-3: #f5f5f5;
            --ant-gray-4: #e5e8ef;
            --ant-gray-5: #d9d9d9;
            --ant-gray-6: #bfbfbf;
            --ant-gray-7: #8c8c8c;
            --ant-gray-8: #595959;
            --ant-gray-9: #262626;
            --ant-gray-10: #000000;

            --ant-success-color: #52c41a;
            --ant-warning-color: #faad14;
            --ant-error-color:   #ff4d4f;

            /* ── common.css 变量桥接层（供树形表格等公共样式使用） ── */
            --c-primary:        var(--color-primary);
            --c-primary-hover:  var(--color-primary-hover);
            --c-primary-active: var(--color-primary-active);
            --c-primary-bg:     var(--color-primary-bg);
            --c-primary-border: var(--color-primary-border);
            --c-bg-page:      var(--color-bg-layout);
            --c-bg-card:      var(--color-bg-container);
            --c-bg-hover:     var(--color-bg-hover);
            --c-bg-active:    var(--color-bg-active);
            --c-bg-muted:     var(--color-bg-hover);
            --c-bg-light:     var(--color-bg-hover);
            --c-text:         var(--color-text-base);
            --c-text-secondary: var(--color-text-secondary);
            --c-text-tertiary:  var(--color-text-tertiary);
            --c-text-heading:   var(--color-text-heading);
            --c-border:       var(--color-border);
            --c-border-light: var(--color-border-light);
            --c-success:      var(--color-success);
            --c-success-bg:   #ecfdf5;
            --c-success-border: #a7f3d0;
            --c-success-text: #389e0d;
            --c-warning:      var(--color-warning);
            --c-warning-bg:   #fff8e6;
            --c-warning-text: #d46b08;
            --c-danger:       var(--color-error);
            --c-danger-bg:    #fff2f2;
            --c-danger-text:  #cf1322;
            --c-info:         #1677ff;
            --c-info-bg:      #e8f4ff;
            --c-info-text:    #1677ff;
            --c-info-border:  #91caff;
            --c-purple:       #722ed1;
            --c-purple-bg:    #f0eeff;
            --c-table-head-bg:  var(--color-bg-hover);
            --c-table-head-text: var(--color-text-secondary);
            --r-sm:  var(--radius-sm);
            --r-md:  var(--radius-md);
            --r-lg:  var(--radius-lg);
            --r-xl:  var(--radius-xl);
            --transition: var(--transition);
        }

        /* =============================================
           Dark Theme — 暗黑模式变量覆盖
           ============================================= */
        [data-bs-theme="dark"] {
            --color-primary:        #4096ff;
            --color-primary-hover:  #69b1ff;
            --color-primary-active: #91caff;
            --color-primary-bg:     #111d2c;
            --color-primary-border: #15325b;

            --color-bg-layout:    #0a0e14;
            --color-bg-container: #14181f;
            --color-bg-hover:     #1a1f28;
            --color-bg-active:    #111d2c;

            --color-success:  #34d399;
            --color-warning:  #fbbf24;
            --color-error:    #f87171;

            --color-text-base:      #c8cfd8;
            --color-text-secondary: #8b949e;
            --color-text-tertiary:  #636d78;
            --color-text-heading:   #e6edf3;

            --color-border:       #2a303a;
            --color-border-light: #1e242c;

            --shadow-card: 0 2px 8px rgba(0,0,0,.35), 0 1px 3px rgba(0,0,0,.25);

            /* ── Ant Design 变量兼容层（暗色） ── */
            --ant-primary-1: #111d2c;
            --ant-primary-2: #112a45;
            --ant-primary-3: #15325b;
            --ant-primary-4: #15417e;
            --ant-primary-5: #1554ad;
            --ant-primary-6: #1677ff;
            --ant-primary-7: #4096ff;
            --ant-primary-8: #69b1ff;
            --ant-primary-9: #91caff;
            --ant-primary-10: #bae0ff;

            --ant-gray-1: #14181f;
            --ant-gray-2: #1a1f28;
            --ant-gray-3: #1e242c;
            --ant-gray-4: #2a303a;
            --ant-gray-5: #3a404a;
            --ant-gray-6: #4e5660;
            --ant-gray-7: #636d78;
            --ant-gray-8: #8b949e;
            --ant-gray-9: #c8cfd8;
            --ant-gray-10: #ffffff;

            --ant-success-color: #34d399;
            --ant-warning-color: #fbbf24;
            --ant-error-color:   #f87171;

            /* ── common.css 变量桥接层（暗色） ── */
            --c-primary:        var(--color-primary);
            --c-primary-hover:  var(--color-primary-hover);
            --c-primary-active: var(--color-primary-active);
            --c-primary-bg:     var(--color-primary-bg);
            --c-primary-border: var(--color-primary-border);
            --c-bg-page:      var(--color-bg-layout);
            --c-bg-card:      var(--color-bg-container);
            --c-bg-hover:     var(--color-bg-hover);
            --c-bg-active:    var(--color-bg-active);
            --c-bg-muted:     var(--color-bg-hover);
            --c-bg-light:     var(--color-bg-hover);
            --c-text:         var(--color-text-base);
            --c-text-secondary: var(--color-text-secondary);
            --c-text-tertiary:  var(--color-text-tertiary);
            --c-text-heading:   var(--color-text-heading);
            --c-border:       var(--color-border);
            --c-border-light: var(--color-border-light);
            --c-success:      var(--color-success);
            --c-success-bg:   #0d3321;
            --c-success-border: #145236;
            --c-success-text: #34d399;
            --c-warning:      var(--color-warning);
            --c-warning-bg:   #2d1f0a;
            --c-warning-text: #fbbf24;
            --c-danger:       var(--color-error);
            --c-danger-bg:    #2c1117;
            --c-danger-text:  #f87171;
            --c-info:         #69b1ff;
            --c-info-bg:      #111d2c;
            --c-info-text:    #69b1ff;
            --c-info-border:  #15325b;
            --c-purple:       #b388ff;
            --c-purple-bg:    #1a142b;
            --c-table-head-bg:  var(--color-bg-hover);
            --c-table-head-text: var(--color-text-secondary);
            --r-sm:  var(--radius-sm);
            --r-md:  var(--radius-md);
            --r-lg:  var(--radius-lg);
            --r-xl:  var(--radius-xl);
            --transition: var(--transition);
        }

        body {
            font-family: var(--font);
            background: var(--color-bg-layout);
            color: var(--color-text-base);
            font-size: 15px;
            line-height: 1.6;
            padding: 24px;
        }

        /* =============================================
           Page Header
           ============================================= */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--color-border);
        }
        .page-header-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--color-text-heading);
            margin: 0;
        }
        .page-header-sub {
            font-size: 13px;
            color: var(--color-text-secondary);
            margin: 2px 0 0;
        }
        .page-header-actions { display: flex; gap: 8px; }

        /* =============================================
           Card（Ant 风格浅色版）
           ============================================= */
        .ant-card {
            background: var(--color-bg-container);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-xl);
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
        }
        .ant-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid var(--color-border-light);
        }
        .ant-card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--color-text-heading);
            margin: 0;
        }
        .ant-card-extra { display: flex; gap: 8px; }
        .ant-card-body { padding: 20px; }

        /* =============================================
           Stat Cards
           ============================================= */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: var(--color-bg-container);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: box-shadow var(--transition), border-color var(--transition);
        }
        .stat-card:hover {
            box-shadow: 0 3px 10px rgba(22,119,255,.1);
            border-color: var(--color-primary-border);
        }
        .stat-icon-wrap, .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; flex-shrink: 0;
        }
        .stat-icon-wrap.blue, .stat-icon.bg-blue   { background: linear-gradient(135deg, #1677ff, #0958d9); color: #fff; }
        .stat-icon-wrap.green, .stat-icon.bg-green  { background: linear-gradient(135deg, #52c41a, #389e0d); color: #fff; }
        .stat-icon-wrap.orange, .stat-icon.bg-orange { background: linear-gradient(135deg, #faad14, #d48806); color: #fff; }
        .stat-icon-wrap.red, .stat-icon.bg-red    { background: linear-gradient(135deg, #ff4d4f, #cf1322); color: #fff; }
        .stat-icon-wrap.purple, .stat-icon.bg-purple { background: linear-gradient(135deg, #722ed1, #531dab); color: #fff; }

        .stat-value, .stat-number { font-size: 24px; font-weight: 700; color: var(--color-text-heading); line-height: 1.2; }
        .stat-label { font-size: 13px; color: var(--color-text-secondary); margin-top: 2px; }
        .stat-trend { font-size: 12px; margin-top: 4px; font-weight: 500; }
        .stat-trend.up   { color: var(--color-success); }
        .stat-trend.down { color: var(--color-error); }

        /* =============================================
           Buttons（Ant Design 浅色版）
           ============================================= */
        .btn {
            font-family: var(--font);
            font-size: 14px;
            font-weight: 500;
            border-radius: var(--radius-md);
            transition: all var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-sm { font-size: 13px; padding: 4px 12px; }

        /* Primary */
        .btn-primary {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: var(--color-primary-hover);
            border-color: var(--color-primary-hover);
            color: #fff;
        }
        .btn-primary:active {
            background: var(--color-primary-active);
            border-color: var(--color-primary-active);
            color: #fff;
        }

        /* Default */
        .btn-default {
            background: #fff;
            border: 1px solid var(--color-border);
            color: var(--color-text-base);
        }
        .btn-default:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
            background: var(--color-bg-active);
        }

        /* Success */
        .btn-success {
            background: var(--color-success);
            border-color: var(--color-success);
            color: #fff;
        }
        .btn-success:hover { opacity: .88; color: #fff; }

        /* Danger */
        .btn-danger {
            background: var(--color-error);
            border-color: var(--color-error);
            color: #fff;
        }
        .btn-danger:hover { opacity: .88; color: #fff; }

        /* Warning */
        .btn-warning {
            background: var(--color-warning);
            border-color: var(--color-warning);
            color: #fff;
        }
        .btn-warning:hover { opacity: .88; color: #fff; }

        /* =============================================
           Table（Ant 风格浅色）
           ============================================= */
        .ant-table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-border);
        }
        .ant-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--color-bg-container);
        }
        .ant-table thead th {
            background: var(--color-bg-hover);
            color: var(--color-text-secondary);
            font-size: 13px;
            font-weight: 600;
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-border);
            white-space: nowrap;
        }
        .ant-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-border-light);
            font-size: 14px;
            color: var(--color-text-base);
            vertical-align: middle;
        }
        .ant-table tbody tr:last-child td { border-bottom: none; }
        .ant-table tbody tr:hover td { background: var(--color-bg-hover); }

        /* =============================================
           Tags / Badges
           ============================================= */
        .ant-tag {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 8px;
            font-size: 12px; font-weight: 500;
            border-radius: var(--radius-sm);
            border: 1px solid transparent;
        }
        .ant-tag-success {
            background: #e8f8f0;
            border-color: #b7eb8f;
            color: #389e0d;
        }
        .ant-tag-warning {
            background: #fff8e6;
            border-color: #ffe58f;
            color: #d46b08;
        }
        .ant-tag-error {
            background: #fff2f2;
            border-color: #ffa39e;
            color: #cf1322;
        }
        .ant-tag-blue {
            background: #e8f4ff;
            border-color: var(--color-primary-border);
            color: var(--color-primary);
        }
        .ant-tag-purple {
            background: #f0eeff;
            border-color: #d3adf7;
            color: #531dab;
        }
        .ant-tag-default {
            background: #f5f5f5;
            border-color: var(--color-border);
            color: var(--color-text-secondary);
        }

        /* =============================================
           Form Controls
           ============================================= */
        .form-label {
            font-size: 14px;
            font-weight: 500;
            color: var(--color-text-secondary);
            margin-bottom: 6px;
        }
        .form-label.required::after {
            content: ' *'; color: var(--color-error);
        }
        .form-control, .form-select {
            background: #fff;
            border: 1px solid var(--color-border);
            color: var(--color-text-base);
            border-radius: var(--radius-md);
            font-size: 15px;
            font-family: var(--font);
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .form-control::placeholder { color: var(--color-text-tertiary); }
        .form-control:focus, .form-select:focus {
            background: #fff;
            border-color: var(--color-primary);
            color: var(--color-text-base);
            box-shadow: 0 0 0 3px rgba(22,119,255,.1);
        }

        .form-check-input:checked {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }
        .form-check-input:focus { box-shadow: 0 0 0 3px rgba(22,119,255,.1); }

        /* =============================================
           Filter Bar
           ============================================= */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
            margin-bottom: 16px;
        }
        .filter-bar .form-control,
        .filter-bar .form-select { max-width: 200px; }

        /* =============================================
           Pagination
           ============================================= */
        .pagination { gap: 4px; }
        .page-link {
            background: #fff;
            border: 1px solid var(--color-border);
            color: var(--color-text-secondary);
            border-radius: var(--radius-md) !important;
            padding: 5px 12px;
            font-size: 13px;
            transition: all var(--transition);
        }
        .page-link:hover {
            background: var(--color-bg-active);
            border-color: var(--color-primary);
            color: var(--color-primary);
        }
        .page-item.active .page-link {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
        }
        .page-item.disabled .page-link {
            background: var(--color-bg-hover);
            color: var(--color-text-tertiary);
        }

        /* =============================================
           Alert
           ============================================= */
        .ant-alert {
            display: flex; gap: 10px; align-items: flex-start;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            font-size: 14px;
            margin-bottom: 16px;
        }
        .ant-alert-info    { background: #e8f4ff; border: 1px solid var(--color-primary-border); color: #0050b3; }
        .ant-alert-success { background: #e8f8f0; border: 1px solid #b7eb8f; color: #135200; }
        .ant-alert-warning { background: #fff8e6; border: 1px solid #ffe58f; color: #7c4a03; }
        .ant-alert-error   { background: #fff2f2; border: 1px solid #ffa39e; color: #a8071a; }

        /* =============================================
           Modal
           ============================================= */
        .modal-content {
            background: var(--color-bg-container);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-xl);
            box-shadow: 0 8px 32px rgba(0,0,0,.1);
        }
        .modal-header {
            border-bottom: 1px solid var(--color-border);
            padding: 14px 20px;
        }
        .modal-title { font-size: 15px; font-weight: 600; color: var(--color-text-heading); }
        .modal-body { padding: 20px; }
        .modal-footer {
            border-top: 1px solid var(--color-border);
            padding: 12px 20px;
        }

        /* =============================================
           Divider
           ============================================= */
        .ant-divider { border-top: 1px solid var(--color-border); margin: 16px 0; }
        hr { border-color: var(--color-border); opacity: 1; }

        /* =============================================
           Scrollbar
           ============================================= */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--color-border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #c8cdd4; }

        /* =============================================
           Dashboard / Console Styles
           ============================================= */
        .welcome-banner {
            background: linear-gradient(135deg, #1677ff 0%, #0958d9 100%);
            border-radius: 12px;
            padding: 24px 28px;
            color: #fff;
        }
        .welcome-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .welcome-sub {
            font-size: 14px;
            opacity: 0.85;
            margin: 0;
        }
        .welcome-banner .btn-light {
            background: rgba(255,255,255,0.95);
            border: none;
            color: #1677ff;
            font-weight: 500;
        }
        .welcome-banner .btn-light:hover {
            background: #fff;
        }

        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 16px 8px;
            background: none;
            border: 1px solid transparent;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quick-action-btn:hover {
            background: var(--color-bg-hover);
            border-color: var(--color-border);
        }
        .quick-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
        }
        .quick-action-btn span {
            font-size: 13px;
            color: var(--color-text-base);
            font-weight: 500;
        }

        /* =============================================
           Utility
           ============================================= */
        .text-muted { color: var(--color-text-secondary) !important; }

        /* =============================================
           旧子页面兼容层（page-title / stat-icon / search-bar 等）
           ============================================= */

        /* 旧 page-header 兼容 */
        .page-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--color-text-heading);
            margin: 0 0 4px;
        }
        .page-subtitle {
            font-size: 13px;
            color: var(--color-text-secondary);
            margin: 0;
        }

        /* 旧 stat-icon（圆形图标）兼容 */
        .stat-icon {
            width: 46px; height: 46px;
            border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .stat-icon.blue   { background: #e8f4ff; color: var(--color-primary); }
        .stat-icon.green  { background: #e8f8f0; color: var(--color-success); }
        .stat-icon.orange { background: #fff8e6; color: var(--color-warning); }
        .stat-icon.red    { background: #fff2f2; color: var(--color-error); }
        .stat-icon.purple { background: #f0eeff; color: #722ed1; }

        .stat-info h3 {
            font-size: 22px; font-weight: 700;
            color: var(--color-text-heading); line-height: 1.2; margin: 0;
        }
        .stat-info p {
            font-size: 12px; color: var(--color-text-secondary); margin: 2px 0 0;
        }

        /* 旧 search-bar 兼容 */
        .search-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
            margin-bottom: 16px;
            background: var(--color-bg-container);
            padding: 14px 16px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-card);
        }
        .search-item { display: flex; flex-direction: column; gap: 4px; }

        /* 旧 ant-input / ant-select 兼容（映射到新 form-control 样式） */
        .ant-input, .ant-select, .ant-textarea {
            background: #fff;
            border: 1px solid var(--color-border);
            color: var(--color-text-base);
            border-radius: var(--radius-md);
            font-size: 14px;
            font-family: var(--font);
            padding: 5px 11px;
            outline: none;
            transition: border-color var(--transition), box-shadow var(--transition);
            height: 32px;
        }
        .ant-input:focus, .ant-select:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(22,119,255,.1);
        }
        .ant-input::placeholder { color: var(--color-text-tertiary); }
        .ant-textarea { height: auto; padding: 8px 11px; }

        /* 旧 ant-btn 兼容 */
        .ant-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 14px; height: 32px;
            font-size: 13px; font-weight: 500; font-family: var(--font);
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
            background: #fff; color: var(--color-text-base);
            cursor: pointer; transition: all var(--transition);
        }
        .ant-btn:hover { border-color: var(--color-primary); color: var(--color-primary); background: var(--color-bg-active); }
        .ant-btn-primary {
            background: var(--color-primary); border-color: var(--color-primary); color: #fff;
        }
        .ant-btn-primary:hover { background: var(--color-primary-hover); border-color: var(--color-primary-hover); color: #fff; }
        .ant-btn-danger {
            background: var(--color-error); border-color: var(--color-error); color: #fff;
        }
        .ant-btn-danger:hover { opacity: .88; color: #fff; }
        .ant-btn-sm { height: 26px; padding: 2px 10px; font-size: 12px; }

        /* 操作按钮行 */
        .table-actions { display: flex; gap: 6px; justify-content: flex-end; }

        /* action-group / action-btn（操作列文字按钮） */
        .action-group { display: flex; gap: 4px; align-items: center; justify-content: flex-end; }
        .action-btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 3px 10px;
            background: transparent;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            color: var(--color-text-secondary);
            cursor: pointer; text-decoration: none;
            transition: all var(--transition);
            font-size: 12px;
            white-space: nowrap;
            line-height: 1.5;
        }
        .action-btn:hover { border-color: var(--color-primary); color: #fff; background: var(--color-primary); }
        .action-btn.danger:hover { border-color: var(--color-error); color: #fff; background: var(--color-error); }

        /* ant-card-head-title 兼容 */
        .ant-card-head-title {
            font-size: 15px; font-weight: 600;
            color: var(--color-text-heading); margin: 0;
        }

        /* ant-pagination 兼容 */
        .ant-pagination {
            display: flex; gap: 4px; align-items: center;
            margin-top: 16px; justify-content: flex-end;
        }
        .ant-pagination-item {
            min-width: 32px; height: 32px; padding: 0 8px;
            display: flex; align-items: center; justify-content: center;
            background: #fff;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            color: var(--color-text-secondary);
            cursor: pointer;
            font-size: 13px;
            transition: all var(--transition);
            user-select: none;
        }
        .ant-pagination-item:hover { border-color: var(--color-primary); color: var(--color-primary); background: var(--color-bg-active); }
        .ant-pagination-item.active { background: var(--color-primary); border-color: var(--color-primary); color: #fff; }

        /* 旧 card 兼容 */
        .card {
            background: var(--color-bg-container);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
        }
        .card-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-border-light);
            background: transparent;
            font-weight: 600; color: var(--color-text-heading);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-body { padding: 16px; }

        /* 旧 table 兼容 */
        .table {
            width: 100%; border-collapse: collapse; background: var(--color-bg-container);
        }
        .table thead th {
            background: var(--color-bg-hover);
            color: var(--color-text-secondary);
            font-size: 13px; font-weight: 600;
            padding: 10px 14px; border-bottom: 1px solid var(--color-border); white-space: nowrap;
        }
        .table tbody td {
            padding: 11px 14px; border-bottom: 1px solid var(--color-border-light);
            font-size: 14px; color: var(--color-text-base); vertical-align: middle;
        }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover td { background: var(--color-bg-hover); }
        .table-wrap {
            border-radius: var(--radius-lg); border: 1px solid var(--color-border); overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        /* =============================================
           Dashboard / Console Styles
           ============================================= */
        .welcome-banner {
            background: linear-gradient(135deg, #1677ff 0%, #0958d9 100%);
            border-radius: 12px;
            padding: 24px 28px;
            color: #fff;
        }
        .welcome-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .welcome-sub {
            font-size: 14px;
            opacity: 0.85;
            margin: 0;
        }
        .welcome-banner .btn-light {
            background: rgba(255,255,255,0.95);
            border: none;
            color: #1677ff;
            font-weight: 500;
        }
        .welcome-banner .btn-light:hover {
            background: #fff;
        }

        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 16px 8px;
            background: none;
            border: 1px solid transparent;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quick-action-btn:hover {
            background: var(--color-bg-hover);
            border-color: var(--color-border);
        }
        .quick-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
        }
        .quick-action-btn span {
            font-size: 13px;
            color: var(--color-text-base);
            font-weight: 500;
        }

        /* =============================================
           内容列表页通用样式（cl- = content list）
           所有列表页统一使用此类名体系
           ============================================= */

        /* ── 搜索卡片 ── */
        .cl-search-card {
            background: var(--color-bg-container);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-xl);
            box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 1px 2px rgba(0,0,0,.02);
            padding: 16px 20px;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
            border-bottom: none;
            position: relative;
            z-index: 1;
        }
        .cl-search-card + .ant-card {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }
        .cl-search-card > .form-select,
        .cl-search-card > .form-control {
            height: 38px;
            font-size: 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
            background: var(--color-bg-hover);
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .cl-search-card > .form-select:hover,
        .cl-search-card > .form-control:hover {
            border-color: var(--color-primary-border);
            background: var(--color-bg-container);
        }
        .cl-search-card > .form-select:focus,
        .cl-search-card > .form-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(22,119,255,.08);
            background: var(--color-bg-container);
            outline: none;
        }
        .cl-search-card > .form-select {
            max-width: 160px;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2386909c' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 14px;
            padding-right: 28px;
        }
        .cl-search-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
            flex: 0 1 280px;
            min-width: 180px;
        }
        .cl-search-icon-wrap i {
            position: absolute;
            left: 12px;
            color: var(--color-text-tertiary);
            font-size: 14px;
            pointer-events: none;
            z-index: 1;
            transition: color .2s ease;
        }
        .cl-search-icon-wrap input {
            width: 100%;
            height: 38px;
            font-size: 14px;
            padding-left: 34px !important;
            padding-right: 12px;
            border-radius: var(--radius-md) !important;
            border: 1px solid var(--color-border) !important;
            background: var(--color-bg-hover) !important;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease !important;
        }
        .cl-search-icon-wrap input:hover {
            border-color: var(--color-primary-border) !important;
            background: var(--color-bg-container) !important;
        }
        .cl-search-icon-wrap input:focus {
            border-color: var(--color-primary) !important;
            box-shadow: 0 0 0 3px rgba(22,119,255,.08) !important;
            background: var(--color-bg-container) !important;
            outline: none !important;
        }
        .cl-search-icon-wrap input:focus + i,
        .cl-search-icon-wrap:focus-within i {
            color: var(--color-primary);
        }
        .cl-search-row {
            display: flex;
            align-items: flex-end;
            gap: 18px;
            flex-wrap: wrap;
        }
        .cl-search-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .cl-search-item label {
            font-size: 14px;
            font-weight: 500;
            color: var(--color-text-secondary);
            white-space: nowrap;
        }
        .cl-search-item input,
        .cl-search-item select {
            font-size: 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
            background: var(--color-bg-container);
            color: var(--color-text-base);
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        .cl-search-item input:focus,
        .cl-search-item select:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 2px rgba(22,119,255,.12);
            outline: none;
        }
        .cl-search-actions {
            display: flex;
            gap: 8px;
            margin-left: auto;
            padding-top: 2px;
        }

        /* ── 工具栏 ── */
        .cl-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 14px 20px;
            border-bottom: 1px solid var(--color-border-light);
        }
        .cl-toolbar-left,
        .cl-toolbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cl-batch-info {
            display: none;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--color-primary);
            font-weight: 500;
        }
        .cl-batch-info.show { display: inline-flex; }

        /* ── 表格 ── */
        .cl-table { margin: 0; }
        .cl-table thead th {
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text-secondary);
            background: var(--color-bg-hover);
            border-bottom: 1px solid var(--color-border);
            white-space: nowrap;
            padding: 12px 16px;
        }
        .cl-table tbody td {
            vertical-align: middle;
            padding: 12px 16px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--color-border-light);
        }
        .cl-table tbody tr:last-child td { border-bottom: none; }
        .cl-table tbody tr:nth-child(even) { background: #fafbfc; }
        .cl-table tbody tr:hover { background: var(--color-primary-bg) !important; }

        /* ── 分页 ── */
        .cl-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            border-top: 1px solid var(--color-border-light);
            font-size: 13px;
        }
        .cl-pagination-total { color: var(--color-text-secondary); }
        .cl-pagination-total strong { color: var(--color-text-heading); font-weight: 600; }
        .cl-pagination-right { display: flex; align-items: center; gap: 10px; }
        .cl-pagination .page-link {
            font-size: 13px;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
            padding: 4px 10px;
            border: 1px solid var(--color-border);
            transition: all .18s ease;
        }
        .cl-pagination .page-link:hover {
            color: var(--color-primary);
            border-color: var(--color-primary);
            background: var(--color-primary-bg);
        }
        .cl-pagination .page-item.active .page-link {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
        }
        .cl-pagination .page-item.disabled .page-link {
            color: var(--color-text-tertiary);
            opacity: .5;
        }
        .cl-page-size {
            font-size: 13px;
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
            background: var(--color-bg-container);
            padding: 4px 8px;
            color: var(--color-text-secondary);
            cursor: pointer;
        }

        /* ── outline 操作按钮（显式覆盖保证线框风格） ── */
        .cl-table .btn-outline-primary,
        .cl-toolbar .btn-outline-primary {
            background: transparent !important;
            color: var(--color-primary) !important;
            border: 1px solid var(--color-primary) !important;
        }
        .cl-table .btn-outline-primary:hover,
        .cl-toolbar .btn-outline-primary:hover {
            background: var(--color-primary-bg) !important;
            color: var(--color-primary) !important;
        }
        .cl-table .btn-outline-danger,
        .cl-toolbar .btn-outline-danger {
            background: transparent !important;
            color: var(--color-error) !important;
            border: 1px solid var(--color-error) !important;
        }
        .cl-table .btn-outline-danger:hover,
        .cl-toolbar .btn-outline-danger:hover {
            background: #fff2f2 !important;
            color: var(--color-error) !important;
        }
        .cl-table .btn-outline-info,
        .cl-toolbar .btn-outline-info {
            background: transparent !important;
            color: #1677ff !important;
            border: 1px solid #1677ff !important;
        }
        .cl-table .btn-outline-info:hover,
        .cl-toolbar .btn-outline-info:hover {
            background: #e8f4ff !important;
            color: #1677ff !important;
        }
        .cl-table .btn-outline-success,
        .cl-toolbar .btn-outline-success {
            background: transparent !important;
            color: var(--color-success) !important;
            border: 1px solid var(--color-success) !important;
        }
        .cl-table .btn-outline-success:hover,
        .cl-toolbar .btn-outline-success:hover {
            background: #e8f8f0 !important;
            color: var(--color-success) !important;
        }
        .cl-table .btn-outline-warning,
        .cl-toolbar .btn-outline-warning {
            background: transparent !important;
            color: var(--color-warning) !important;
            border: 1px solid var(--color-warning) !important;
        }
        .cl-table .btn-outline-warning:hover,
        .cl-toolbar .btn-outline-warning:hover {
            background: #fff8e6 !important;
            color: var(--color-warning) !important;
        }

        /* =============================================
           Dark Theme — 组件级硬编码色覆盖
           ============================================= */
        [data-bs-theme="dark"] .btn-default         { background: var(--color-bg-container); }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select          { background: var(--color-bg-container); }
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus    { background: var(--color-bg-container); }
        [data-bs-theme="dark"] .page-link            { background: var(--color-bg-container); }
        [data-bs-theme="dark"] .cl-search-card > .form-select,
        [data-bs-theme="dark"] .cl-search-card > .form-control { background: var(--color-bg-hover); }
        [data-bs-theme="dark"] .cl-search-card > .form-select:hover,
        [data-bs-theme="dark"] .cl-search-card > .form-control:hover,
        [data-bs-theme="dark"] .cl-search-card > .form-select:focus,
        [data-bs-theme="dark"] .cl-search-card > .form-control:focus { background: var(--color-bg-container); }
        [data-bs-theme="dark"] .cl-search-icon-wrap input { background: var(--color-bg-hover) !important; }
        [data-bs-theme="dark"] .cl-search-icon-wrap input:hover,
        [data-bs-theme="dark"] .cl-search-icon-wrap input:focus { background: var(--color-bg-container) !important; }

        /* Tags */
        [data-bs-theme="dark"] .ant-tag-success { background: #0d3321; border-color: #145236; color: #34d399; }
        [data-bs-theme="dark"] .ant-tag-warning { background: #2d1f0a; border-color: #5c3d0e; color: #fbbf24; }
        [data-bs-theme="dark"] .ant-tag-error   { background: #2c1117; border-color: #5c1d28; color: #f87171; }
        [data-bs-theme="dark"] .ant-tag-blue    { background: #111d2c; color: #69b1ff; }
        [data-bs-theme="dark"] .ant-tag-purple  { background: #1a142b; border-color: #3d2d5c; color: #b388ff; }
        [data-bs-theme="dark"] .ant-tag-default { background: var(--color-bg-hover); }

        /* Alerts */
        [data-bs-theme="dark"] .ant-alert-info    { background: #111d2c; border-color: var(--color-primary-border); color: #91caff; }
        [data-bs-theme="dark"] .ant-alert-success { background: #0d3321; border-color: #145236; color: #34d399; }
        [data-bs-theme="dark"] .ant-alert-warning { background: #2d1f0a; border-color: #5c3d0e; color: #fbbf24; }
        [data-bs-theme="dark"] .ant-alert-error   { background: #2c1117; border-color: #5c1d28; color: #f87171; }

        /* Scrollbar */
        [data-bs-theme="dark"] ::-webkit-scrollbar-thumb:hover { background: #4e5660; }

        /* Dashboard banner — 保持品牌蓝色不变 */
        [data-bs-theme="dark"] .welcome-banner {
            background: linear-gradient(135deg, #1677ff 0%, #0958d9 100%);
        }

        /* ── 表格交替行色 ── */
        [data-bs-theme="dark"] .cl-table tbody tr:nth-child(even) {
            background: rgba(255,255,255,.02);
        }

        /* ── 搜索区下拉/输入 ── */
        [data-bs-theme="dark"] .cl-search-item input,
        [data-bs-theme="dark"] .cl-search-item select {
            background: var(--color-bg-container);
            color: var(--color-text-base);
        }

        /* ── cl-page-size ── */
        [data-bs-theme="dark"] .cl-page-size {
            background: var(--color-bg-container);
        }

        /* ── cl-batch-bar 批量操作栏 ── */
        [data-bs-theme="dark"] .cl-batch-bar {
            background: var(--color-bg-hover) !important;
        }

        /* ── outline 按钮暗色 hover ── */
        [data-bs-theme="dark"] .cl-table .btn-outline-info:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-info:hover {
            background: #111d2c !important;
        }
        [data-bs-theme="dark"] .cl-table .btn-outline-success:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-success:hover {
            background: #0d3321 !important;
        }
        [data-bs-theme="dark"] .cl-table .btn-outline-warning:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-warning:hover {
            background: #2d1f0a !important;
        }
        [data-bs-theme="dark"] .cl-table .btn-outline-danger:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-danger:hover {
            background: #2c1117 !important;
        }

        /* ── 暗色下 table 变量覆盖 ── */
        [data-bs-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--color-text-base);
            --bs-table-hover-bg: var(--color-bg-hover);
        }

        /* ── 富文本编辑器暗色 ── */
        [data-bs-theme="dark"] .w-e-text-container {
            background: var(--color-bg-container) !important;
            color: var(--color-text-base) !important;
        }
        [data-bs-theme="dark"] .w-e-toolbar {
            background: var(--color-bg-hover) !important;
            border-color: var(--color-border) !important;
        }

    </style>

    
<style>
.builder-canvas { min-height: 400px; border: 2px dashed var(--color-border); border-radius: var(--radius-lg); padding: 1rem; background: var(--color-bg-hover); transition: all var(--transition); }
.builder-canvas.drag-over { border-color: var(--color-primary); background: var(--color-primary-bg); }
.canvas-placeholder { text-align: center; padding: 3rem 1rem; color: var(--color-text-tertiary); }
.field-palette-item { padding: .5rem .75rem; margin-bottom: .5rem; background: var(--color-bg-hover); border: 1px solid var(--color-border); border-radius: var(--radius-md); cursor: move; transition: all .2s; font-size: 13px; }
.field-palette-item:hover { background: var(--color-bg-active); border-color: var(--color-primary); }
.field-palette-item i { margin-right: .5rem; }
.canvas-field { padding: .75rem; margin-bottom: .5rem; background: var(--color-bg-container); border: 1px solid var(--color-border); border-radius: var(--radius-md); cursor: pointer; transition: all .2s; position: relative; }
.canvas-field:hover { border-color: var(--color-primary); box-shadow: 0 2px 4px rgba(0,0,0,.08); }
.canvas-field.selected { border-color: var(--color-primary); background: var(--color-primary-bg); }
.canvas-field .field-actions { position: absolute; top: .5rem; right: .5rem; display: none; }
.canvas-field:hover .field-actions { display: flex; gap: 4px; }
.property-panel .form-label { font-weight: 600; font-size: .875rem; }
.preview-panel { min-height: 300px; }
.preview-field { margin-bottom: .75rem; }
.preview-field label { color: var(--color-text-heading); }
.preview-field .form-label { font-weight: 600; font-size: .875rem; color: var(--color-text-heading); }
/* Card header fix */
.model-builder .card { background: var(--color-bg-container); border: 1px solid var(--color-border); border-radius: var(--radius-lg); box-shadow: var(--shadow-card); }
.model-builder .card-header { background: var(--color-bg-container); border-bottom: 1px solid var(--color-border); color: var(--color-text-heading); }
.model-builder .card-body { color: var(--color-text-base); }
/* Dark mode */
[data-bs-theme="dark"] .builder-canvas { background: var(--color-bg-hover); border-color: var(--color-border); }
[data-bs-theme="dark"] .canvas-field { background: var(--color-bg-container); }
[data-bs-theme="dark"] .canvas-field:hover { box-shadow: 0 2px 8px rgba(0,0,0,.25); }
[data-bs-theme="dark"] .field-palette-item { background: var(--color-bg-hover); }
</style>

</head>
<body>
    
<div class="model-builder">
  <!-- 顶部工具栏 -->
  <div class="card mb-3">
    <div class="card-body">
      <div class="row g-2 align-items-end">
        <div class="col-md-3">
          <label class="form-label">模型名称 <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="modelName" placeholder="如：产品模型">
        </div>
        <div class="col-md-3">
          <label class="form-label">模型标识 <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="modelSlug" placeholder="如：product">
          <small class="text-muted">小写字母、数字、下划线</small>
        </div>
        <div class="col-md-6 d-flex align-items-end justify-content-end gap-2">
          <button class="btn btn-outline-secondary" onclick="previewModel()"><i class="bi bi-eye"></i> 预览</button>
          <button class="btn btn-outline-primary" onclick="exportModel()"><i class="bi bi-download"></i> 导出JSON</button>
          <button class="btn btn-primary" onclick="saveModel()"><i class="bi bi-check-lg"></i> 保存模型</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 主内容区 -->
  <div class="row g-3">
    <!-- 左侧：字段面板 -->
    <div class="col-md-2">
      <div class="card h-100">
        <div class="card-header py-2"><strong>字段面板</strong></div>
        <div class="card-body" style="overflow-y:auto;">
          <h6 class="text-muted mb-2 small">基础字段</h6>
          <div class="field-palette-item" draggable="true" data-field-type="text"><i class="bi bi-fonts"></i>单行文本</div>
          <div class="field-palette-item" draggable="true" data-field-type="textarea"><i class="bi bi-textarea"></i>多行文本</div>
          <div class="field-palette-item" draggable="true" data-field-type="number"><i class="bi bi-123"></i>数字</div>
          <div class="field-palette-item" draggable="true" data-field-type="date"><i class="bi bi-calendar"></i>日期</div>
          <div class="field-palette-item" draggable="true" data-field-type="datetime"><i class="bi bi-calendar-event"></i>日期时间</div>

          <h6 class="text-muted mb-2 mt-3 small">选择字段</h6>
          <div class="field-palette-item" draggable="true" data-field-type="radio"><i class="bi bi-circle"></i>单选</div>
          <div class="field-palette-item" draggable="true" data-field-type="checkbox"><i class="bi bi-check-square"></i>多选</div>
          <div class="field-palette-item" draggable="true" data-field-type="select"><i class="bi bi-caret-down"></i>下拉选择</div>

          <h6 class="text-muted mb-2 mt-3 small">媒体字段</h6>
          <div class="field-palette-item" draggable="true" data-field-type="image"><i class="bi bi-image"></i>图片</div>
          <div class="field-palette-item" draggable="true" data-field-type="images"><i class="bi bi-images"></i>多图</div>
          <div class="field-palette-item" draggable="true" data-field-type="file"><i class="bi bi-paperclip"></i>文件</div>

          <h6 class="text-muted mb-2 mt-3 small">高级字段</h6>
          <div class="field-palette-item" draggable="true" data-field-type="editor"><i class="bi bi-pencil"></i>富文本</div>
          <div class="field-palette-item" draggable="true" data-field-type="relation"><i class="bi bi-link"></i>关联内容</div>
          <div class="field-palette-item" draggable="true" data-field-type="switch"><i class="bi bi-toggle-on"></i>开关</div>
          <div class="field-palette-item" draggable="true" data-field-type="color"><i class="bi bi-palette"></i>颜色选择器</div>
        </div>
      </div>
    </div>

    <!-- 中间：画布 -->
    <div class="col-md-5">
      <div class="card h-100">
        <div class="card-header py-2 d-flex justify-content-between align-items-center">
          <strong>表单布局</strong>
          <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-secondary active" data-layout="vertical" onclick="setLayout('vertical',this)">垂直</button>
            <button class="btn btn-outline-secondary" data-layout="horizontal" onclick="setLayout('horizontal',this)">水平</button>
          </div>
        </div>
        <div class="card-body">
          <div class="builder-canvas" id="builderCanvas">
            <div class="canvas-placeholder" id="canvasPlaceholder">
              <i class="bi bi-arrow-left-circle" style="font-size:2rem;"></i>
              <p class="mt-2">从左侧拖拽字段到此处</p>
            </div>
            <div id="fieldList"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- 右侧：属性配置 -->
    <div class="col-md-2">
      <div class="card h-100">
        <div class="card-header py-2"><strong>字段属性</strong></div>
        <div class="card-body" id="propertyPanel">
          <p class="text-muted">请选择一个字段进行配置</p>
        </div>
      </div>
    </div>

    <!-- 最右：预览 -->
    <div class="col-md-3">
      <div class="card h-100">
        <div class="card-header py-2"><strong>实时预览</strong></div>
        <div class="card-body preview-panel" id="previewPanel">
          <p class="text-muted">预览将在这里显示</p>
        </div>
      </div>
    </div>
  </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/static/admin/js/common.js?v=<?php echo filemtime(app()->getRootPath().'public/static/admin/js/common.js'); ?>"></script>
    <script>
    (function() {
        var KEY = 'eduadmin_theme';
        // 页面加载时从 localStorage 读取主题
        var theme = localStorage.getItem(KEY) || 'light';
        document.documentElement.setAttribute('data-bs-theme', theme);

        // 监听父窗口发送的主题切换消息
        window.addEventListener('message', function(e) {
            if (e.data && e.data.type === 'theme_changed') {
                document.documentElement.setAttribute('data-bs-theme', e.data.theme);
            }
        });
    })();
    </script>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
'use strict';

var fieldCounter = 0, selectedFieldId = null, fieldList = [], formLayout = 'vertical';

// 构建带认证的请求头
function authHeaders(extra) {
    var headers = extra || {};
    var csrf = getCsrfToken();
    if (csrf) headers['X-CSRF-TOKEN'] = csrf;
    headers['Accept'] = 'application/json';
    return headers;
}

var fieldTypeDefaults = {
  text: { label:'单行文本', icon:'bi-fonts', allowOptions:false },
  textarea: { label:'多行文本', icon:'bi-textarea-resize', allowOptions:false },
  number: { label:'数字', icon:'bi-123', allowOptions:false },
  date: { label:'日期', icon:'bi-calendar', allowOptions:false },
  datetime: { label:'日期时间', icon:'bi-calendar-event', allowOptions:false },
  radio: { label:'单选', icon:'bi-circle', allowOptions:true },
  checkbox: { label:'多选', icon:'bi-check-square', allowOptions:true },
  select: { label:'下拉选择', icon:'bi-caret-down', allowOptions:true },
  image: { label:'图片', icon:'bi-image', allowOptions:false },
  images: { label:'多图', icon:'bi-images', allowOptions:false },
  file: { label:'文件', icon:'bi-paperclip', allowOptions:false },
  editor: { label:'富文本', icon:'bi-pencil', allowOptions:false },
  relation: { label:'关联内容', icon:'bi-link', allowOptions:false },
  switch: { label:'开关', icon:'bi-toggle-on', allowOptions:false },
  color: { label:'颜色选择器', icon:'bi-palette', allowOptions:false }
};

document.addEventListener('DOMContentLoaded', function() {
  initDragAndDrop();
  loadModelForEdit();
});

function initDragAndDrop() {
  document.querySelectorAll('.field-palette-item').forEach(function(item) {
    item.addEventListener('dragstart', function(e) {
      e.dataTransfer.setData('fieldType', this.dataset.fieldType);
      this.classList.add('dragging');
    });
    item.addEventListener('dragend', function() { this.classList.remove('dragging'); });
  });

  var canvas = document.getElementById('builderCanvas');
  canvas.addEventListener('dragover', function(e) { e.preventDefault(); this.classList.add('drag-over'); });
  canvas.addEventListener('dragleave', function() { this.classList.remove('drag-over'); });
  canvas.addEventListener('drop', function(e) {
    e.preventDefault(); this.classList.remove('drag-over');
    var fieldType = e.dataTransfer.getData('fieldType');
    if (fieldType) {
      document.getElementById('canvasPlaceholder').style.display = 'none';
      addFieldToCanvas(fieldType);
    }
  });
}

function addFieldToCanvas(fieldType, existingConfig) {
  fieldCounter++;
  var fieldId = 'field_' + fieldCounter;
  var dc = fieldTypeDefaults[fieldType];

  var config = existingConfig || {
    id: fieldId, type: fieldType, label: dc.label,
    name: fieldType + '_' + fieldCounter,
    required: false, placeholder: '', help: '', options: [], validation: ''
  };

  fieldList.push(config);
  var el = createCanvasField(config);
  document.getElementById('fieldList').appendChild(el);
  selectField(fieldId);
  updatePreview();
}

function createCanvasField(config) {
  var div = document.createElement('div');
  div.className = 'canvas-field'; div.dataset.fieldId = config.id;
  div.onclick = function() { selectField(config.id); };

  var dc = fieldTypeDefaults[config.type];
  div.innerHTML =
    '<div class="d-flex justify-content-between align-items-center">' +
    '<div><i class="' + dc.icon + '"></i> <strong>' + escHtml(config.label) + '</strong> <small class="text-muted">(' + config.name + ')</small></div>' +
    '<div class="field-actions">' +
    '<button class="btn btn-sm btn-outline-primary" onclick="moveField(event,\'' + config.id + '\',-1)"><i class="bi bi-arrow-up"></i></button>' +
    '<button class="btn btn-sm btn-outline-primary" onclick="moveField(event,\'' + config.id + '\',1)"><i class="bi bi-arrow-down"></i></button>' +
    '<button class="btn btn-sm btn-outline-danger" onclick="removeField(event,\'' + config.id + '\')"><i class="bi bi-trash"></i></button>' +
    '</div></div>' +
    (config.required ? '<span class="badge bg-danger">必填</span>' : '');
  return div;
}

function selectField(fieldId) {
  document.querySelectorAll('.canvas-field').forEach(function(el) { el.classList.remove('selected'); });
  var el = document.querySelector('[data-field-id="' + fieldId + '"]');
  if (el) el.classList.add('selected');
  selectedFieldId = fieldId;
  showPropertyPanel(fieldId);
}

function showPropertyPanel(fieldId) {
  var config = fieldList.find(function(f) { return f.id === fieldId; });
  if (!config) { document.getElementById('propertyPanel').innerHTML = '<p class="text-muted">请选择一个字段进行配置</p>'; return; }

  var html = '<form onsubmit="return false;">' +
    '<div class="mb-2"><label class="form-label">标签文字</label><input type="text" class="form-control form-control-sm" value="' + escHtml(config.label) + '" onchange="updateProp(\'' + fieldId + '\',\'label\',this.value)"></div>' +
    '<div class="mb-2"><label class="form-label">字段名</label><input type="text" class="form-control form-control-sm" value="' + config.name + '" onchange="updateProp(\'' + fieldId + '\',\'name\',this.value)"><small class="text-muted">数据库字段名</small></div>' +
    '<div class="mb-2"><label class="form-label">占位符</label><input type="text" class="form-control form-control-sm" value="' + escHtml(config.placeholder||'') + '" onchange="updateProp(\'' + fieldId + '\',\'placeholder\',this.value)"></div>' +
    '<div class="mb-2"><label class="form-label">帮助文本</label><input type="text" class="form-control form-control-sm" value="' + escHtml(config.help||'') + '" onchange="updateProp(\'' + fieldId + '\',\'help\',this.value)"></div>' +
    '<div class="mb-2"><div class="form-check"><input class="form-check-input" type="checkbox" ' + (config.required?'checked':'') + ' onchange="updateProp(\'' + fieldId + '\',\'required\',this.checked)"><label class="form-check-label">必填</label></div></div>';

  if (fieldTypeDefaults[config.type].allowOptions) {
    html += '<div class="mb-2"><label class="form-label">选项列表</label><div id="optionsList">';
    (config.options||[]).forEach(function(opt,idx) {
      html += '<div class="input-group input-group-sm mb-1"><input type="text" class="form-control" placeholder="标签" value="' + escHtml(opt.label||'') + '" onchange="updateOption(\'' + fieldId + '\',' + idx + ',\'label\',this.value)"><input type="text" class="form-control" placeholder="值" value="' + escHtml(opt.value||'') + '" onchange="updateOption(\'' + fieldId + '\',' + idx + ',\'value\',this.value)"><button class="btn btn-outline-danger" type="button" onclick="removeOption(\'' + fieldId + '\',' + idx + ')"><i class="bi bi-trash"></i></button></div>';
    });
    html += '</div><button class="btn btn-sm btn-outline-primary mt-1" onclick="addOption(\'' + fieldId + '\')"><i class="bi bi-plus"></i> 添加选项</button></div>';
  }

  html += '</form>';
  document.getElementById('propertyPanel').innerHTML = html;
}

function updateProp(fieldId, prop, value) {
  var config = fieldList.find(function(f) { return f.id === fieldId; });
  if (!config) return;
  config[prop] = value;
  rerenderCanvasField(fieldId);
  updatePreview();
}

function addOption(fieldId) {
  var config = fieldList.find(function(f) { return f.id === fieldId; });
  if (!config) return;
  if (!config.options) config.options = [];
  config.options.push({ label:'选项', value:'' });
  showPropertyPanel(fieldId);
}
function updateOption(fieldId, idx, prop, value) {
  var config = fieldList.find(function(f) { return f.id === fieldId; });
  if (config && config.options && config.options[idx]) config.options[idx][prop] = value;
}
function removeOption(fieldId, idx) {
  var config = fieldList.find(function(f) { return f.id === fieldId; });
  if (config && config.options) { config.options.splice(idx,1); showPropertyPanel(fieldId); }
}

function moveField(e, fieldId, dir) { e.stopPropagation();
  var idx = fieldList.findIndex(function(f) { return f.id === fieldId; });
  if (idx < 0) return;
  var newIdx = idx + dir;
  if (newIdx < 0 || newIdx >= fieldList.length) return;
  var tmp = fieldList[idx]; fieldList[idx] = fieldList[newIdx]; fieldList[newIdx] = tmp;
  rerenderCanvas();
}

function removeField(e, fieldId) { e.stopPropagation();
  if (!confirm('确定要删除这个字段吗？')) return;
  fieldList = fieldList.filter(function(f) { return f.id !== fieldId; });
  document.querySelector('[data-field-id="' + fieldId + '"]').remove();
  document.getElementById('propertyPanel').innerHTML = '<p class="text-muted">请选择一个字段进行配置</p>';
  updatePreview();
  if (fieldList.length === 0) document.getElementById('canvasPlaceholder').style.display = 'block';
}

function rerenderCanvasField(fieldId) {
  var config = fieldList.find(function(f) { return f.id === fieldId; });
  if (!config) return;
  var oldEl = document.querySelector('[data-field-id="' + fieldId + '"]');
  if (oldEl) { var newEl = createCanvasField(config); oldEl.parentNode.replaceChild(newEl, oldEl); }
}

function rerenderCanvas() {
  var fl = document.getElementById('fieldList'); fl.innerHTML = '';
  fieldList.forEach(function(c) { fl.appendChild(createCanvasField(c)); });
  updatePreview();
}

function updatePreview() {
  var panel = document.getElementById('previewPanel');
  if (fieldList.length === 0) { panel.innerHTML = '<p class="text-muted">预览将在这里显示</p>'; return; }
  var html = '';
  fieldList.forEach(function(config) {
    html += '<div class="preview-field"><label class="form-label">' + config.label + (config.required?' <span class="text-danger">*</span>':'') + '</label>';
    switch(config.type) {
      case 'text': html += '<input type="text" class="form-control form-control-sm" placeholder="' + escHtml(config.placeholder||'') + '">'; break;
      case 'textarea': html += '<textarea class="form-control form-control-sm" rows="2" placeholder="' + escHtml(config.placeholder||'') + '"></textarea>'; break;
      case 'number': html += '<input type="number" class="form-control form-control-sm" placeholder="' + escHtml(config.placeholder||'') + '">'; break;
      case 'date': html += '<input type="date" class="form-control form-control-sm">'; break;
      case 'datetime': html += '<input type="datetime-local" class="form-control form-control-sm">'; break;
      case 'radio': (config.options||[]).forEach(function(o) { html += '<div class="form-check"><input class="form-check-input" type="radio" name="' + config.name + '"><label class="form-check-label small">' + o.label + '</label></div>'; }); break;
      case 'checkbox': (config.options||[]).forEach(function(o) { html += '<div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label small">' + o.label + '</label></div>'; }); break;
      case 'select': html += '<select class="form-select form-select-sm"><option value="">请选择</option>'; (config.options||[]).forEach(function(o) { html += '<option value="' + escHtml(o.value||'') + '">' + o.label + '</option>'; }); html += '</select>'; break;
      case 'image': html += '<input type="file" class="form-control form-control-sm" accept="image/*">'; break;
      case 'images': html += '<input type="file" class="form-control form-control-sm" accept="image/*" multiple>'; break;
      case 'file': html += '<input type="file" class="form-control form-control-sm">'; break;
      case 'editor': html += '<div class="border rounded p-2 text-muted" style="min-height:60px;background:var(--color-bg-hover);">富文本编辑器</div>'; break;
      case 'switch': html += '<div class="form-check form-switch"><input class="form-check-input" type="checkbox"><label class="form-check-label small">开启</label></div>'; break;
      case 'color': html += '<input type="color" class="form-control form-control-color" value="#000000">'; break;
      case 'relation': html += '<select class="form-select form-select-sm"><option>关联内容选择器</option></select>'; break;
    }
    if (config.help) html += '<small class="text-muted d-block">' + config.help + '</small>';
    html += '</div>';
  });
  panel.innerHTML = html;
}

function setLayout(layout, btn) {
  formLayout = layout;
  document.querySelectorAll('[data-layout]').forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');
}

function saveModel() {
  var name = document.getElementById('modelName').value.trim();
  var slug = document.getElementById('modelSlug').value.trim();
  if (!name) { alert('请填写模型名称'); return; }
  if (!slug) { alert('请填写模型标识'); return; }
  if (!/^[a-z][a-z0-9_]*$/.test(slug)) { alert('模型标识只能包含小写字母、数字和下划线，且以字母开头'); return; }
  if (fieldList.length === 0) { alert('请至少添加一个字段'); return; }
  var names = fieldList.map(function(f) { return f.name; });
  if (new Set(names).size !== names.length) { alert('字段名存在重复'); return; }

  var data = { name: name, slug: slug, fields: fieldList, form_layout: formLayout };
  // 编辑模式: 同时支持查询参数和路径参数
  var urlParams = new URLSearchParams(window.location.search);
  var id = urlParams.get('id');
  if (!id) {
    var pathParts = window.location.pathname.match(/\/cms-model\/builder\/(\d+)/);
    if (pathParts) id = pathParts[1];
  }
  if (id) data.id = parseInt(id);

  fetch('/admin/cms-model/save', {
    method: 'POST',
    headers: authHeaders({ 'Content-Type': 'application/json' }),
    body: JSON.stringify(data)
  }).then(function(r) { return r.json(); })
  .then(function(res) {
    if (res.code === 200) { alert('保存成功！'); window.location.href = '/admin/cms-model/index'; }
    else { alert(res.msg || '保存失败'); }
  }).catch(function() { alert('保存失败，请重试'); });
}

function previewModel() { alert('预览功能：请查看右侧预览面板'); }
function exportModel() {
  var data = { name: document.getElementById('modelName').value, slug: document.getElementById('modelSlug').value, fields: fieldList };
  var blob = new Blob([JSON.stringify(data,null,2)], { type:'application/json' });
  var a = document.createElement('a'); a.href = URL.createObjectURL(blob);
  a.download = (data.slug || 'model') + '.json'; a.click(); URL.revokeObjectURL(a.href);
}

function loadModelForEdit() {
  var urlParams = new URLSearchParams(window.location.search);
  var id = urlParams.get('id');
  // 如果查询参数没有 id，尝试从路径中提取（支持 /cms-model/builder/1001 格式）
  if (!id) {
    var pathParts = window.location.pathname.match(/\/cms-model\/builder\/(\d+)/);
    if (pathParts) id = pathParts[1];
  }
  if (!id) return;
  fetch('/admin/cms-model/read/' + id)
    .then(function(r) { return r.json(); })
    .then(function(res) {
      if (res.code !== 200) return;
      var m = res.data;
      document.getElementById('modelName').value = m.name;
      document.getElementById('modelSlug').value = m.slug;
      var fields = m.fields;
      if (typeof fields === 'string') fields = JSON.parse(fields);
      if (Array.isArray(fields)) fields.forEach(function(f) { addFieldToCanvas(f.type, f); });
    });
}

function escHtml(s) { if (!s) return ''; return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
</script>

</body>
</html>
