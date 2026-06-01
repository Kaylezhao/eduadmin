<?php /*a:2:{s:73:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\attachment\index.html";i:1778507237;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778507235;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><span data-i18n="attachment.attachment_manage">附件管理</span> - EduAdmin</title>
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
.attachment-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 14px;
}
.attachment-card {
    background: var(--color-bg-container);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: all var(--transition);
    position: relative;
}
.attachment-card:hover {
    border-color: var(--color-primary-border);
    box-shadow: 0 4px 12px rgba(22,119,255,.10);
    transform: translateY(-2px);
}
.attachment-card.selected {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 2px rgba(22,119,255,.2);
}
.attachment-preview {
    height: 130px;
    background: var(--color-bg-hover);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.attachment-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.attachment-preview .file-icon-lg {
    font-size: 44px;
    line-height: 1;
}
.attach-check {
    position: absolute;
    top: 8px;
    left: 8px;
    width: 18px;
    height: 18px;
    cursor: pointer;
    z-index: 2;
    accent-color: var(--color-primary);
}
.attach-type-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 3px;
    text-transform: uppercase;
    letter-spacing: .3px;
}
.attachment-info {
    padding: 10px 12px 0;
}
.attachment-name {
    font-size: 12.5px;
    font-weight: 500;
    color: var(--color-text-base);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.attachment-meta {
    font-size: 11.5px;
    color: var(--color-text-tertiary);
    margin-top: 2px;
}
.attachment-actions {
    display: flex;
    gap: 6px;
    padding: 8px 12px 10px;
}
</style>

</head>
<body>
    
<!-- 搜索筛选栏 -->
<div class="filter-bar" style="background:var(--color-bg-container); padding:14px 16px; border-radius:var(--radius-lg); border:1px solid var(--color-border); box-shadow:var(--shadow-card);">
    <select class="form-select form-select-sm" id="searchType" style="max-width:130px;">
        <option value="" data-i18n="common.all_type">所有类型</option>
        <option value="image" data-i18n="attachment.type_image">图片</option>
        <option value="video" data-i18n="attachment.type_video">视频</option>
        <option value="doc" data-i18n="attachment.type_doc">文档</option>
    </select>
    <input type="text" class="form-control form-control-sm" data-i18n-placeholder="attachment.search_placeholder" placeholder="搜索文件名..." id="searchKeyword" style="max-width:220px;">
    <button class="btn btn-primary btn-sm" onclick="searchAttachments()">
        <i class="bi bi-search"></i> <span data-i18n="common.search">查询</span>
    </button>
    <button class="btn btn-default btn-sm" onclick="resetSearch()">
        <i class="bi bi-arrow-counterclockwise"></i> <span data-i18n="common.reset">重置</span>
    </button>
    <span style="font-size:13px;color:var(--color-text-secondary);margin-left:12px;">
        <span data-i18n="attachment.total_count">附件总数</span> <strong id="totalCount" style="color:var(--color-primary);">0</strong>
        &nbsp;|&nbsp; <span data-i18n="attachment.total_size">占用空间</span> <strong id="totalSize" style="color:var(--color-success);">0</strong>
    </span>
    <div style="margin-left:auto; display:flex; align-items:center; gap:10px;">
        <span id="selectedCount" style="font-size:13px; color:var(--color-text-secondary);"></span>
        <button class="btn btn-danger btn-sm" id="batchDeleteBtn" style="display:none;" onclick="batchDelete()">
            <i class="bi bi-trash"></i> <span data-i18n="common.batch_delete">批量删除</span>
        </button>
        <button class="btn btn-primary btn-sm" onclick="uploadFile()">
            <i class="bi bi-upload"></i> <span data-i18n="attachment.upload_file">上传文件</span>
        </button>
        <div class="btn-group btn-group-sm" role="group">
            <button class="btn btn-default btn-sm active" id="viewGrid" onclick="setView('grid')">
                <i class="bi bi-grid-3x3-gap"></i>
            </button>
            <button class="btn btn-default btn-sm" id="viewList" onclick="setView('list')">
                <i class="bi bi-list-ul"></i>
            </button>
        </div>
    </div>
</div>

<!-- 附件内容区 -->
<div class="ant-card">
    <div class="ant-card-head">
        <span class="ant-card-title" data-i18n="attachment.attachment_list">附件列表</span>
        <label style="display:flex; align-items:center; gap:6px; font-size:13px; color:var(--color-text-secondary); cursor:pointer;">
            <input type="checkbox" id="selectAll" class="form-check-input" onchange="toggleSelectAll(this)">
            <span data-i18n="common.select_all">全选</span>
        </label>
    </div>
    <div class="ant-card-body" id="attachmentContainer">
        <div class="attachment-grid" id="attachmentGrid">
            <div style="text-align:center;padding:60px;grid-column:1/-1;" class="text-muted" data-i18n="common.loading">加载中...</div>
        </div>
    </div>
</div>

<!-- 上传隐藏input -->
<input type="file" id="uploadInput" multiple style="display:none;" accept="*/*">

<!-- 分页 -->
<div class="cl-pagination" id="pagination"></div>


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
    
<script>
var currentPage = 1;
var pageSize = 20;
var selectedIds = [];

// getToken / getMsg 已由 common.js 提供

function loadData() {
    var type = document.getElementById('searchType').value;
    var keyword = document.getElementById('searchKeyword').value;
    var url = '/admin/attachment/list?page=' + currentPage + '&limit=' + pageSize;
    if (type) url += '&type=' + type;
    if (keyword) url += '&keyword=' + encodeURIComponent(keyword);

    adminFetch(url)
    .then(function(r) { return r; })
    .then(function(result) {
        if (result.code === 200) {
            renderGrid(result.data.list || []);
            renderPagination(result.data.total || 0);
            document.getElementById('totalCount').textContent = result.data.total || 0;
        } else { showToast(result.msg || '加载失败', 'danger'); }
    })
    .catch(function(e) { showToast('网络错误', 'danger'); });
}

function isImage(ext) { return ['jpg','jpeg','png','gif','bmp','webp','svg'].indexOf(ext.toLowerCase()) !== -1; }
function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024*1024) return (bytes/1024).toFixed(1) + ' KB';
    return (bytes/1024/1024).toFixed(1) + ' MB';
}

function getFileIcon(ext) {
    ext = (ext || '').toLowerCase();
    if (['mp4','avi','mov','wmv'].indexOf(ext) !== -1) return '<i class="file-icon-lg bi bi-camera-video" style="color:var(--color-warning);"></i>';
    if (['mp3','wav','ogg'].indexOf(ext) !== -1) return '<i class="file-icon-lg bi bi-music-note" style="color:var(--c-purple);"></i>';
    if (['pdf'].indexOf(ext) !== -1) return '<i class="file-icon-lg bi bi-file-earmark-pdf" style="color:var(--color-error);"></i>';
    if (['doc','docx'].indexOf(ext) !== -1) return '<i class="file-icon-lg bi bi-file-earmark-word" style="color:var(--color-primary);"></i>';
    if (['xls','xlsx'].indexOf(ext) !== -1) return '<i class="file-icon-lg bi bi-file-earmark-excel" style="color:var(--c-success);"></i>';
    if (['zip','rar','7z'].indexOf(ext) !== -1) return '<i class="file-icon-lg bi bi-file-earmark-zip" style="color:var(--c-purple);"></i>';
    return '<i class="file-icon-lg bi bi-file-earmark" style="color:var(--color-text-tertiary);"></i>';
}

function getBadgeColor(ext) {
    ext = (ext || '').toLowerCase();
    if (['jpg','jpeg','png','gif','webp'].indexOf(ext) !== -1) return 'background:var(--c-info-bg); color:var(--c-primary);';
    if (['mp4','avi','mov'].indexOf(ext) !== -1) return 'background:var(--c-warning-bg); color:var(--c-warning);';
    if (['pdf'].indexOf(ext) !== -1) return 'background:var(--c-danger-bg); color:var(--c-danger);';
    return 'background:var(--c-purple-bg); color:var(--c-purple);';
}

function renderGrid(list) {
    var grid = document.getElementById('attachmentGrid');
    if (!list.length) {
        grid.innerHTML = '<div style="text-align:center;padding:60px;grid-column:1/-1;" class="text-muted">暂无附件</div>';
        return;
    }
    var html = '';
    var totalBytes = 0;
    for (var i = 0; i < list.length; i++) {
        var item = list[i];
        totalBytes += parseInt(item.file_size) || 0;
        var ext = (item.file_type || 'file').toUpperCase();
        var bgColor = isImage(item.file_type) ? '' : 'style="background:var(--c-bg-muted);"';
        var previewContent = isImage(item.file_type)
            ? '<img src="' + (item.full_url || item.file_path) + '" alt="' + item.original_name + '">'
            : getFileIcon(item.file_type);
        var createTime = (item.create_time || '').substring(0, 10);

        html += '<div class="attachment-card" data-id="' + item.id + '">'
            + '<div class="attachment-preview" ' + bgColor + '>'
            + '<input type="checkbox" class="attach-check" data-id="' + item.id + '" onchange="updateSelection()">'
            + '<span class="attach-type-badge" style="' + getBadgeColor(item.file_type) + '">' + ext + '</span>'
            + previewContent
            + '</div>'
            + '<div class="attachment-info">'
            + '<div class="attachment-name" title="' + item.original_name + '">' + item.original_name + '</div>'
            + '<div class="attachment-meta">' + formatSize(item.file_size) + ' · ' + createTime + '</div>'
            + '</div>'
            + '<div class="attachment-actions">'
            + '<button class="btn btn-sm btn-outline-info" onclick="copyUrl(\'' + (item.full_url || item.file_path) + '\')" title="复制链接"><i class="bi bi-link-45deg"></i></button>'
            + '<button class="btn btn-sm btn-outline-danger" onclick="deleteFile(' + item.id + ')" title="删除"><i class="bi bi-trash"></i></button>'
            + '</div>'
            + '</div>';
    }
    grid.innerHTML = html;
    document.getElementById('totalSize').textContent = formatSize(totalBytes);
}

function renderPagination(total) {
    var totalPages = Math.ceil(total / pageSize);
    var container = document.getElementById('pagination');
    var html = '<span class="cl-pagination-total">共 <strong>' + total + '</strong> 条</span>';
    html += '<div class="cl-pagination-right">';
    html += '<nav><ul class="pagination pagination-sm" style="margin:0;">';
    html += '<li class="page-item ' + (currentPage <= 1 ? 'disabled' : '') + '"><a class="page-link" href="javascript:void(0)" onclick="goPage(' + (currentPage - 1) + ')"><i class="bi bi-chevron-left"></i></a></li>';
    for (var i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
            html += '<li class="page-item ' + (i === currentPage ? 'active' : '') + '"><a class="page-link" href="javascript:void(0)" onclick="goPage(' + i + ')">' + i + '</a></li>';
        } else if (i === currentPage - 3 || i === currentPage + 3) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    html += '<li class="page-item ' + (currentPage >= totalPages ? 'disabled' : '') + '"><a class="page-link" href="javascript:void(0)" onclick="goPage(' + (currentPage + 1) + ')"><i class="bi bi-chevron-right"></i></a></li>';
    html += '</ul></nav>';
    html += '<select class="cl-page-size" onchange="changePageSize(this.value)">';
    html += '<option value="20"' + (pageSize === 20 ? ' selected' : '') + '>20 / 页</option>';
    html += '<option value="30"' + (pageSize === 30 ? ' selected' : '') + '>30 / 页</option>';
    html += '<option value="50"' + (pageSize === 50 ? ' selected' : '') + '>50 / 页</option>';
    html += '</select>';
    html += '</div>';
    container.innerHTML = html;
}

function goPage(p) { currentPage = p; loadData(); }
function changePageSize(size) { pageSize = parseInt(size); currentPage = 1; loadData(); }

function updateSelection() {
    var all = document.querySelectorAll('.attach-check');
    var checked = document.querySelectorAll('.attach-check:checked');
    document.getElementById('selectAll').checked = checked.length === all.length && all.length > 0;
    selectedIds = [];
    checked.forEach(function(cb) { selectedIds.push(cb.getAttribute('data-id')); });

    document.querySelectorAll('.attachment-card').forEach(function(card) {
        var cb = card.querySelector('.attach-check');
        card.classList.toggle('selected', cb && cb.checked);
    });
    document.getElementById('selectedCount').textContent = selectedIds.length > 0 ? '已选 ' + selectedIds.length + ' 项' : '';
    document.getElementById('batchDeleteBtn').style.display = selectedIds.length > 0 ? 'inline-flex' : 'none';
}

function toggleSelectAll(el) {
    document.querySelectorAll('.attach-check').forEach(function(cb) { cb.checked = el.checked; });
    updateSelection();
}

function uploadFile() {
    var input = document.getElementById('uploadInput');
    input.onchange = function() {
        if (!input.files.length) return;
        var formData = new FormData();
        for (var i = 0; i < input.files.length; i++) {
            formData.append('file', input.files[i]);
        }
        uploadFetch('/admin/attachment/upload', formData)
        .then(function(result) {
            if (result.code === 200) {
                showToast('上传成功', 'success');
                loadData();
            } else { showToast(getMsg(result), 'error'); }
        })
        .catch(function(e) { showToast('上传失败: ' + e.message, 'danger'); });
        input.value = '';
    };
    input.click();
}

function copyUrl(url) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function() { showToast('链接已复制', 'success'); });
    } else {
        showToast(url, 'info');
    }
}

function deleteFile(id) {
    if (!confirm('确定要删除该附件吗？物理文件也会被删除。')) return;
    adminFetch('/admin/attachment/' + id, { method: 'DELETE' })
    .then(function(r) { return r; })
    .then(function(result) {
        if (result.code === 200) { showToast('删除成功', 'success'); loadData(); }
        else { showToast(result.msg || '删除失败', 'danger'); }
    });
}

function batchDelete() {
    if (!confirm('确定要批量删除 ' + selectedIds.length + ' 个附件吗？')) return;
    adminFetch('/admin/attachment/batch-delete', {
        method: 'POST',
        body: JSON.stringify({ ids: selectedIds })
    })
    .then(function(r) { return r; })
    .then(function(result) {
        if (result.code === 200) { showToast('批量删除成功', 'success'); loadData(); }
        else { showToast(getMsg(result), 'error'); }
    });
}

function searchAttachments() { currentPage = 1; loadData(); }
function resetSearch() {
    document.getElementById('searchType').value = '';
    document.getElementById('searchKeyword').value = '';
    currentPage = 1; loadData();
}
function setView(type) {
    document.getElementById('viewGrid').classList.toggle('active', type === 'grid');
    document.getElementById('viewList').classList.toggle('active', type === 'list');
}

// showToast 已由 common.js 提供

document.addEventListener('DOMContentLoaded', function() { loadData(); });
</script>

</body>
</html>
