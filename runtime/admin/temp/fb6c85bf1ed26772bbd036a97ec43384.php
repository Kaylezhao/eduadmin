<?php /*a:2:{s:73:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\url_config\index.html";i:1778680057;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL配置与SEO - EduAdmin</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- EduAdmin Common CSS (Design Tokens) -->
    <link href="/static/admin/css/common.css?v=<?php echo filemtime(app()->getRootPath().'public/static/admin/css/common.css'); ?>" rel="stylesheet">

    <style>
        /* =============================================
           Layout & Component Styles
           ============================================= */
        :root {
            /* ── Ant Design 变量兼容层（旧页面使用） ── */
            --ant-primary-1: #eff6ff;
            --ant-primary-2: #dbeafe;
            --ant-primary-3: #bfdbfe;
            --ant-primary-4: #93c5fd;
            --ant-primary-5: #60a5fa;
            --ant-primary-6: #3b82f6;
            --ant-primary-7: #2563eb;
            --ant-primary-8: #1d4ed8;
            --ant-primary-9: #1e40af;
            --ant-primary-10: #1e3a8a;

            --ant-gray-1: #ffffff;
            --ant-gray-2: #f8fafc;
            --ant-gray-3: #f1f5f9;
            --ant-gray-4: #e2e8f0;
            --ant-gray-5: #cbd5e1;
            --ant-gray-6: #94a3b8;
            --ant-gray-7: #64748b;
            --ant-gray-8: #475569;
            --ant-gray-9: #1e293b;
            --ant-gray-10: #0f172a;

            --ant-success-color: #10b981;
            --ant-warning-color: #f59e0b;
            --ant-error-color:   #ef4444;

            --shadow-card: 0 2px 8px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.04);
        }

        /* =============================================
           Dark Theme — 暗黑模式变量覆盖
           ============================================= */
        [data-bs-theme="dark"] {
            --shadow-card: 0 2px 8px rgba(0,0,0,.35), 0 1px 3px rgba(0,0,0,.25);

            /* ── Ant Design 变量兼容层（暗色） ── */
            --ant-primary-1: #1e293b;
            --ant-primary-2: #1e3a5f;
            --ant-primary-3: #1e40af;
            --ant-primary-4: #1d4ed8;
            --ant-primary-5: #2563eb;
            --ant-primary-6: #3b82f6;
            --ant-primary-7: #60a5fa;
            --ant-primary-8: #93c5fd;
            --ant-primary-9: #bfdbfe;
            --ant-primary-10: #dbeafe;

            --ant-gray-1: #1e293b;
            --ant-gray-2: #334155;
            --ant-gray-3: #475569;
            --ant-gray-4: #64748b;
            --ant-gray-5: #94a3b8;
            --ant-gray-6: #cbd5e1;
            --ant-gray-7: #e2e8f0;
            --ant-gray-8: #f1f5f9;
            --ant-gray-9: #f8fafc;
            --ant-gray-10: #ffffff;

            --ant-success-color: #34d399;
            --ant-warning-color: #fbbf24;
            --ant-error-color:   #f87171;
        }

        body {
            font-family: var(--font);
            background: var(--c-bg-page);
            color: var(--c-text);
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
            border-bottom: 1px solid var(--c-border);
        }
        .page-header-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--c-text-heading);
            margin: 0;
        }
        .page-header-sub {
            font-size: 13px;
            color: var(--c-text-secondary);
            margin: 2px 0 0;
        }
        .page-header-actions { display: flex; gap: 8px; }

        /* =============================================
           Card（Ant 风格浅色版）
           ============================================= */
        .ant-card {
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-xl);
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
        }
        .ant-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid var(--c-border-light);
        }
        .ant-card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--c-text-heading);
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
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: box-shadow var(--transition), border-color var(--transition);
        }
        .stat-card:hover {
            box-shadow: 0 3px 10px rgba(59,130,246,.1);
            border-color: var(--c-primary-border);
        }
        .stat-icon-wrap, .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; flex-shrink: 0;
        }
        .stat-icon-wrap.blue, .stat-icon.bg-blue   { background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; }
        .stat-icon-wrap.green, .stat-icon.bg-green  { background: linear-gradient(135deg, #10b981, #059669); color: #fff; }
        .stat-icon-wrap.orange, .stat-icon.bg-orange { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
        .stat-icon-wrap.red, .stat-icon.bg-red    { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; }
        .stat-icon-wrap.purple, .stat-icon.bg-purple { background: linear-gradient(135deg, #7c3aed, #6d28d9); color: #fff; }

        .stat-value, .stat-number { font-size: 24px; font-weight: 700; color: var(--c-text-heading); line-height: 1.2; }
        .stat-label { font-size: 13px; color: var(--c-text-secondary); margin-top: 2px; }
        .stat-trend { font-size: 12px; margin-top: 4px; font-weight: 500; }
        .stat-trend.up   { color: var(--c-success); }
        .stat-trend.down { color: var(--c-danger); }

        /* =============================================
           Buttons（Ant Design 浅色版）
           ============================================= */
        .btn {
            font-family: var(--font);
            font-size: 14px;
            font-weight: 500;
            border-radius: var(--r-md);
            transition: all var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-sm { font-size: 13px; padding: 4px 12px; }

        /* Primary */
        .btn-primary {
            background: var(--c-primary);
            border-color: var(--c-primary);
            color: #fff;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: var(--c-primary-hover);
            border-color: var(--c-primary-hover);
            color: #fff;
        }
        .btn-primary:active {
            background: var(--c-primary-active);
            border-color: var(--c-primary-active);
            color: #fff;
        }

        /* Default */
        .btn-default {
            background: #fff;
            border: 1px solid var(--c-border);
            color: var(--c-text);
        }
        .btn-default:hover {
            border-color: var(--c-primary);
            color: var(--c-primary);
            background: var(--c-bg-active);
        }

        /* Success */
        .btn-success {
            background: var(--c-success);
            border-color: var(--c-success);
            color: #fff;
        }
        .btn-success:hover { opacity: .88; color: #fff; }

        /* Danger */
        .btn-danger {
            background: var(--c-danger);
            border-color: var(--c-danger);
            color: #fff;
        }
        .btn-danger:hover { opacity: .88; color: #fff; }

        /* Warning */
        .btn-warning {
            background: var(--c-warning);
            border-color: var(--c-warning);
            color: #fff;
        }
        .btn-warning:hover { opacity: .88; color: #fff; }

        /* =============================================
           Table（Ant 风格浅色）
           ============================================= */
        .ant-table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: var(--r-lg);
            border: 1px solid var(--c-border);
        }
        .ant-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--c-bg-card);
        }
        .ant-table thead th {
            background: var(--c-bg-hover);
            color: var(--c-text-secondary);
            font-size: 13px;
            font-weight: 600;
            padding: 12px 16px;
            border-bottom: 1px solid var(--c-border);
            white-space: nowrap;
        }
        .ant-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--c-border-light);
            font-size: 14px;
            color: var(--c-text);
            vertical-align: middle;
        }
        .ant-table tbody tr:last-child td { border-bottom: none; }
        .ant-table tbody tr:hover td { background: var(--c-bg-hover); }

        /* =============================================
           Tags / Badges
           ============================================= */
        .ant-tag {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 8px;
            font-size: 12px; font-weight: 500;
            border-radius: var(--r-sm);
            border: 1px solid transparent;
        }
        .ant-tag-success {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #059669;
        }
        .ant-tag-warning {
            background: #fffbeb;
            border-color: #fde68a;
            color: #d97706;
        }
        .ant-tag-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }
        .ant-tag-blue {
            background: #eff6ff;
            border-color: var(--c-primary-border);
            color: var(--c-primary);
        }
        .ant-tag-purple {
            background: #f5f3ff;
            border-color: #ddd6fe;
            color: #6d28d9;
        }
        .ant-tag-default {
            background: #f1f5f9;
            border-color: var(--c-border);
            color: var(--c-text-secondary);
        }

        /* =============================================
           Form Controls
           ============================================= */
        .form-label {
            font-size: 14px;
            font-weight: 500;
            color: var(--c-text-secondary);
            margin-bottom: 6px;
        }
        .form-label.required::after {
            content: ' *'; color: var(--c-danger);
        }
        .form-control, .form-select {
            background: #fff;
            border: 1px solid var(--c-border);
            color: var(--c-text);
            border-radius: var(--r-md);
            font-size: 15px;
            font-family: var(--font);
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .form-control::placeholder { color: var(--c-text-tertiary); }
        .form-control:focus, .form-select:focus {
            background: #fff;
            border-color: var(--c-primary);
            color: var(--c-text);
            box-shadow: 0 0 0 3px rgba(59,130,246,.1);
        }

        .form-check-input:checked {
            background-color: var(--c-primary);
            border-color: var(--c-primary);
        }
        .form-check-input:focus { box-shadow: 0 0 0 3px rgba(59,130,246,.1); }

        /* =============================================
           Filter Bar
           ============================================= */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
            margin-bottom: 16px;
            padding: 16px 18px;
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            box-shadow: var(--shadow-xs);
        }
        .filter-bar .filter-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .filter-bar .filter-label {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--c-text-secondary);
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .filter-bar .filter-label i {
            font-size: 13px;
            color: var(--c-text-tertiary);
        }
        .filter-bar .form-control,
        .filter-bar .form-select { max-width: 200px; }
        .filter-bar .filter-actions {
            display: flex;
            gap: 8px;
            align-items: flex-end;
            margin-left: auto;
            padding-top: 2px;
        }
        .filter-bar .filter-toggle {
            background: none;
            border: 1px solid var(--c-border);
            border-radius: var(--r-sm);
            padding: 4px 10px;
            font-size: 12px;
            color: var(--c-text-secondary);
            cursor: pointer;
            transition: all var(--transition);
            font-family: var(--font);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .filter-bar .filter-toggle:hover {
            border-color: var(--c-primary);
            color: var(--c-primary);
            background: var(--c-primary-bg);
        }
        .filter-bar .filter-extra { display: flex; }
        @media (max-width: 767px) {
            .filter-bar { flex-direction: column; align-items: stretch; }
            .filter-bar .filter-actions { margin-left: 0; }
            .filter-bar .form-control,
            .filter-bar .form-select { max-width: none !important; }
            .filter-bar .filter-extra { display: none; }
        }

        /* =============================================
           Pagination
           ============================================= */
        .pagination { gap: 4px; }
        .page-link {
            background: #fff;
            border: 1px solid var(--c-border);
            color: var(--c-text-secondary);
            border-radius: var(--r-md) !important;
            padding: 5px 12px;
            font-size: 13px;
            transition: all var(--transition);
        }
        .page-link:hover {
            background: var(--c-bg-active);
            border-color: var(--c-primary);
            color: var(--c-primary);
        }
        .page-item.active .page-link {
            background: var(--c-primary);
            border-color: var(--c-primary);
            color: #fff;
        }
        .page-item.disabled .page-link {
            background: var(--c-bg-hover);
            color: var(--c-text-tertiary);
        }

        /* =============================================
           Alert
           ============================================= */
        .ant-alert {
            display: flex; gap: 10px; align-items: flex-start;
            padding: 10px 14px;
            border-radius: var(--r-md);
            font-size: 14px;
            margin-bottom: 16px;
        }
        .ant-alert-info    { background: #eff6ff; border: 1px solid var(--c-primary-border); color: #1d4ed8; }
        .ant-alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #059669; }
        .ant-alert-warning { background: #fffbeb; border: 1px solid #fde68a; color: #b45309; }
        .ant-alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }

        /* =============================================
           Modal
           ============================================= */
        .modal-content {
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-xl);
            box-shadow: 0 8px 32px rgba(0,0,0,.1);
        }
        .modal-header {
            border-bottom: 1px solid var(--c-border);
            padding: 14px 20px;
        }
        .modal-title { font-size: 15px; font-weight: 600; color: var(--c-text-heading); }
        .modal-body { padding: 20px; }
        .modal-footer {
            border-top: 1px solid var(--c-border);
            padding: 12px 20px;
        }

        /* =============================================
           Divider
           ============================================= */
        .ant-divider { border-top: 1px solid var(--c-border); margin: 16px 0; }
        hr { border-color: var(--c-border); opacity: 1; }

        /* =============================================
           Scrollbar
           ============================================= */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--c-border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #c8cdd4; }

        /* =============================================
           Dashboard / Console Styles
           ============================================= */
        .welcome-banner {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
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
            color: #3b82f6;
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
            background: var(--c-bg-hover);
            border-color: var(--c-border);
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
            color: var(--c-text);
            font-weight: 500;
        }

        /* =============================================
           Utility
           ============================================= */
        .text-muted { color: var(--c-text-secondary) !important; }

        /* =============================================
           旧子页面兼容层（page-title / stat-icon / search-bar 等）
           ============================================= */

        /* 旧 page-header 兼容 */
        .page-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--c-text-heading);
            margin: 0 0 4px;
        }
        .page-subtitle {
            font-size: 13px;
            color: var(--c-text-secondary);
            margin: 0;
        }

        /* 旧 stat-icon（圆形图标）兼容 */
        .stat-icon {
            width: 46px; height: 46px;
            border-radius: var(--r-lg);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .stat-icon.blue   { background: #eff6ff; color: var(--c-primary); }
        .stat-icon.green  { background: #ecfdf5; color: var(--c-success); }
        .stat-icon.orange { background: #fffbeb; color: var(--c-warning); }
        .stat-icon.red    { background: #fef2f2; color: var(--c-danger); }
        .stat-icon.purple { background: #f5f3ff; color: #7c3aed; }

        .stat-info h3 {
            font-size: 22px; font-weight: 700;
            color: var(--c-text-heading); line-height: 1.2; margin: 0;
        }
        .stat-info p {
            font-size: 12px; color: var(--c-text-secondary); margin: 2px 0 0;
        }

        /* 旧 search-bar 兼容 */
        .search-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
            margin-bottom: 16px;
            background: var(--c-bg-card);
            padding: 14px 16px;
            border-radius: var(--r-lg);
            border: 1px solid var(--c-border);
            box-shadow: var(--shadow-card);
        }
        .search-item { display: flex; flex-direction: column; gap: 4px; }

        /* 旧 ant-input / ant-select 兼容（映射到新 form-control 样式） */
        .ant-input, .ant-select, .ant-textarea {
            background: #fff;
            border: 1px solid var(--c-border);
            color: var(--c-text);
            border-radius: var(--r-md);
            font-size: 14px;
            font-family: var(--font);
            padding: 5px 11px;
            outline: none;
            transition: border-color var(--transition), box-shadow var(--transition);
            height: 32px;
        }
        .ant-input:focus, .ant-select:focus {
            border-color: var(--c-primary);
            box-shadow: 0 0 0 3px rgba(59,130,246,.1);
        }
        .ant-input::placeholder { color: var(--c-text-tertiary); }
        .ant-textarea { height: auto; padding: 8px 11px; }

        /* 旧 ant-btn 兼容 */
        .ant-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 14px; height: 32px;
            font-size: 13px; font-weight: 500; font-family: var(--font);
            border-radius: var(--r-md);
            border: 1px solid var(--c-border);
            background: #fff; color: var(--c-text);
            cursor: pointer; transition: all var(--transition);
        }
        .ant-btn:hover { border-color: var(--c-primary); color: var(--c-primary); background: var(--c-bg-active); }
        .ant-btn-primary {
            background: var(--c-primary); border-color: var(--c-primary); color: #fff;
        }
        .ant-btn-primary:hover { background: var(--c-primary-hover); border-color: var(--c-primary-hover); color: #fff; }
        .ant-btn-danger {
            background: var(--c-danger); border-color: var(--c-danger); color: #fff;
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
            border: 1px solid var(--c-border);
            border-radius: var(--r-md);
            color: var(--c-text-secondary);
            cursor: pointer; text-decoration: none;
            transition: all var(--transition);
            font-size: 12px;
            white-space: nowrap;
            line-height: 1.5;
        }
        .action-btn:hover { border-color: var(--c-primary); color: #fff; background: var(--c-primary); }
        .action-btn.danger:hover { border-color: var(--c-danger); color: #fff; background: var(--c-danger); }

        /* ant-card-head-title 兼容 */
        .ant-card-head-title {
            font-size: 15px; font-weight: 600;
            color: var(--c-text-heading); margin: 0;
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
            border: 1px solid var(--c-border);
            border-radius: var(--r-md);
            color: var(--c-text-secondary);
            cursor: pointer;
            font-size: 13px;
            transition: all var(--transition);
            user-select: none;
        }
        .ant-pagination-item:hover { border-color: var(--c-primary); color: var(--c-primary); background: var(--c-bg-active); }
        .ant-pagination-item.active { background: var(--c-primary); border-color: var(--c-primary); color: #fff; }

        /* 旧 card 兼容 */
        .card {
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            box-shadow: var(--shadow-card);
        }
        .card-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--c-border-light);
            background: transparent;
            font-weight: 600; color: var(--c-text-heading);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-body { padding: 16px; }

        /* 旧 table 兼容 */
        .table {
            width: 100%; border-collapse: collapse; background: var(--c-bg-card);
        }
        .table thead th {
            background: var(--c-bg-hover);
            color: var(--c-text-secondary);
            font-size: 13px; font-weight: 600;
            padding: 10px 14px; border-bottom: 1px solid var(--c-border); white-space: nowrap;
        }
        .table tbody td {
            padding: 11px 14px; border-bottom: 1px solid var(--c-border-light);
            font-size: 14px; color: var(--c-text); vertical-align: middle;
        }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover td { background: var(--c-bg-hover); }
        .table-wrap {
            border-radius: var(--r-lg); border: 1px solid var(--c-border); overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        /* =============================================
           Dashboard / Console Styles
           ============================================= */
        .welcome-banner {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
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
            color: #3b82f6;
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
            background: var(--c-bg-hover);
            border-color: var(--c-border);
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
            color: var(--c-text);
            font-weight: 500;
        }

        /* =============================================
           内容列表页通用样式（cl- = content list）
           所有列表页统一使用此类名体系
           ============================================= */

        /* ── 搜索卡片 ── */
        .cl-search-card {
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-xl);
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
            border-radius: var(--r-md);
            border: 1px solid var(--c-border);
            background: var(--c-bg-hover);
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .cl-search-card > .form-select:hover,
        .cl-search-card > .form-control:hover {
            border-color: var(--c-primary-border);
            background: var(--c-bg-card);
        }
        .cl-search-card > .form-select:focus,
        .cl-search-card > .form-control:focus {
            border-color: var(--c-primary);
            box-shadow: 0 0 0 3px rgba(59,130,246,.08);
            background: var(--c-bg-card);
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
            color: var(--c-text-tertiary);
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
            border-radius: var(--r-md) !important;
            border: 1px solid var(--c-border) !important;
            background: var(--c-bg-hover) !important;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease !important;
        }
        .cl-search-icon-wrap input:hover {
            border-color: var(--c-primary-border) !important;
            background: var(--c-bg-card) !important;
        }
        .cl-search-icon-wrap input:focus {
            border-color: var(--c-primary) !important;
            box-shadow: 0 0 0 3px rgba(59,130,246,.08) !important;
            background: var(--c-bg-card) !important;
            outline: none !important;
        }
        .cl-search-icon-wrap input:focus + i,
        .cl-search-icon-wrap:focus-within i {
            color: var(--c-primary);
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
            color: var(--c-text-secondary);
            white-space: nowrap;
        }
        .cl-search-item input,
        .cl-search-item select {
            font-size: 14px;
            border-radius: var(--r-md);
            border: 1px solid var(--c-border);
            background: var(--c-bg-card);
            color: var(--c-text);
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        .cl-search-item input:focus,
        .cl-search-item select:focus {
            border-color: var(--c-primary);
            box-shadow: 0 0 0 2px rgba(59,130,246,.12);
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
            border-bottom: 1px solid var(--c-border-light);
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
            color: var(--c-primary);
            font-weight: 500;
        }
        .cl-batch-info.show { display: inline-flex; }

        /* ── 表格 ── */
        .cl-table { margin: 0; }
        .cl-table thead th {
            font-size: 12px;
            font-weight: 600;
            color: var(--c-table-head-text);
            background: var(--c-table-head-bg);
            border-bottom: 2px solid var(--c-border);
            white-space: nowrap;
            padding: 11px 14px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .cl-table tbody td {
            vertical-align: middle;
            padding: 11px 14px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--c-border-light);
        }
        .cl-table tbody tr:last-child td { border-bottom: none; }
        .cl-table tbody tr:nth-child(even) { background: var(--c-table-stripe); }
        .cl-table tbody tr:hover { background: var(--c-table-hover) !important; }

        /* ── 分页 ── */
        .cl-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            border-top: 1px solid var(--c-border-light);
            font-size: 13px;
        }
        .cl-pagination-total { color: var(--c-text-secondary); }
        .cl-pagination-total strong { color: var(--c-text-heading); font-weight: 600; }
        .cl-pagination-right { display: flex; align-items: center; gap: 10px; }
        .cl-pagination .page-link {
            font-size: 13px;
            color: var(--c-text-secondary);
            border-radius: var(--r-md);
            padding: 4px 10px;
            border: 1px solid var(--c-border);
            transition: all .18s ease;
        }
        .cl-pagination .page-link:hover {
            color: var(--c-primary);
            border-color: var(--c-primary);
            background: var(--c-primary-bg);
        }
        .cl-pagination .page-item.active .page-link {
            background: var(--c-primary);
            border-color: var(--c-primary);
            color: #fff;
        }
        .cl-pagination .page-item.disabled .page-link {
            color: var(--c-text-tertiary);
            opacity: .5;
        }
        .cl-page-size {
            font-size: 13px;
            border-radius: var(--r-md);
            border: 1px solid var(--c-border);
            background: var(--c-bg-card);
            padding: 4px 8px;
            color: var(--c-text-secondary);
            cursor: pointer;
        }

        /* ── outline 操作按钮（显式覆盖保证线框风格） ── */
        .cl-table .btn-outline-primary,
        .cl-toolbar .btn-outline-primary {
            background: transparent !important;
            color: var(--c-primary) !important;
            border: 1px solid var(--c-primary) !important;
        }
        .cl-table .btn-outline-primary:hover,
        .cl-toolbar .btn-outline-primary:hover {
            background: var(--c-primary-bg) !important;
            color: var(--c-primary) !important;
        }
        .cl-table .btn-outline-danger,
        .cl-toolbar .btn-outline-danger {
            background: transparent !important;
            color: var(--c-danger) !important;
            border: 1px solid var(--c-danger) !important;
        }
        .cl-table .btn-outline-danger:hover,
        .cl-toolbar .btn-outline-danger:hover {
            background: #fef2f2 !important;
            color: var(--c-danger) !important;
        }
        .cl-table .btn-outline-info,
        .cl-toolbar .btn-outline-info {
            background: transparent !important;
            color: #3b82f6 !important;
            border: 1px solid #3b82f6 !important;
        }
        .cl-table .btn-outline-info:hover,
        .cl-toolbar .btn-outline-info:hover {
            background: #eff6ff !important;
            color: #3b82f6 !important;
        }
        .cl-table .btn-outline-success,
        .cl-toolbar .btn-outline-success {
            background: transparent !important;
            color: var(--c-success) !important;
            border: 1px solid var(--c-success) !important;
        }
        .cl-table .btn-outline-success:hover,
        .cl-toolbar .btn-outline-success:hover {
            background: #ecfdf5 !important;
            color: var(--c-success) !important;
        }
        .cl-table .btn-outline-warning,
        .cl-toolbar .btn-outline-warning {
            background: transparent !important;
            color: var(--c-warning) !important;
            border: 1px solid var(--c-warning) !important;
        }
        .cl-table .btn-outline-warning:hover,
        .cl-toolbar .btn-outline-warning:hover {
            background: #fffbeb !important;
            color: var(--c-warning) !important;
        }

        /* =============================================
           Dark Theme — 组件级硬编码色覆盖
           ============================================= */
        [data-bs-theme="dark"] .btn-default         { background: var(--c-bg-card); }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select          { background: var(--c-bg-card); }
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus    { background: var(--c-bg-card); }
        [data-bs-theme="dark"] .page-link            { background: var(--c-bg-card); }
        [data-bs-theme="dark"] .cl-search-card > .form-select,
        [data-bs-theme="dark"] .cl-search-card > .form-control { background: var(--c-bg-hover); }
        [data-bs-theme="dark"] .cl-search-card > .form-select:hover,
        [data-bs-theme="dark"] .cl-search-card > .form-control:hover,
        [data-bs-theme="dark"] .cl-search-card > .form-select:focus,
        [data-bs-theme="dark"] .cl-search-card > .form-control:focus { background: var(--c-bg-card); }
        [data-bs-theme="dark"] .cl-search-icon-wrap input { background: var(--c-bg-hover) !important; }
        [data-bs-theme="dark"] .cl-search-icon-wrap input:hover,
        [data-bs-theme="dark"] .cl-search-icon-wrap input:focus { background: var(--c-bg-card) !important; }

        /* Tags */
        [data-bs-theme="dark"] .ant-tag-success { background: #064e3b; border-color: #065f46; color: #34d399; }
        [data-bs-theme="dark"] .ant-tag-warning { background: #451a03; border-color: #78350f; color: #fbbf24; }
        [data-bs-theme="dark"] .ant-tag-error   { background: #450a0a; border-color: #7f1d1d; color: #f87171; }
        [data-bs-theme="dark"] .ant-tag-blue    { background: #1e293b; color: #60a5fa; }
        [data-bs-theme="dark"] .ant-tag-purple  { background: #2e1065; border-color: #4c1d95; color: #a78bfa; }
        [data-bs-theme="dark"] .ant-tag-default { background: var(--c-bg-hover); }

        /* Alerts */
        [data-bs-theme="dark"] .ant-alert-info    { background: #1e293b; border-color: var(--c-primary-border); color: #93c5fd; }
        [data-bs-theme="dark"] .ant-alert-success { background: #064e3b; border-color: #065f46; color: #34d399; }
        [data-bs-theme="dark"] .ant-alert-warning { background: #451a03; border-color: #78350f; color: #fbbf24; }
        [data-bs-theme="dark"] .ant-alert-error   { background: #450a0a; border-color: #7f1d1d; color: #f87171; }

        /* Scrollbar */
        [data-bs-theme="dark"] ::-webkit-scrollbar-thumb:hover { background: #4e5660; }

        /* Dashboard banner — 保持品牌蓝色不变 */
        [data-bs-theme="dark"] .welcome-banner {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        /* ── 表格交替行色 ── */
        [data-bs-theme="dark"] .cl-table tbody tr:nth-child(even) {
            background: var(--c-table-stripe);
        }

        /* ── 搜索区下拉/输入 ── */
        [data-bs-theme="dark"] .cl-search-item input,
        [data-bs-theme="dark"] .cl-search-item select {
            background: var(--c-bg-card);
            color: var(--c-text);
        }

        /* ── cl-page-size ── */
        [data-bs-theme="dark"] .cl-page-size {
            background: var(--c-bg-card);
        }

        /* ── cl-batch-bar 批量操作栏 ── */
        [data-bs-theme="dark"] .cl-batch-bar {
            background: var(--c-bg-hover) !important;
        }

        /* ── outline 按钮暗色 hover ── */
        [data-bs-theme="dark"] .cl-table .btn-outline-info:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-info:hover {
            background: #1e293b !important;
        }
        [data-bs-theme="dark"] .cl-table .btn-outline-success:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-success:hover {
            background: #064e3b !important;
        }
        [data-bs-theme="dark"] .cl-table .btn-outline-warning:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-warning:hover {
            background: #451a03 !important;
        }
        [data-bs-theme="dark"] .cl-table .btn-outline-danger:hover,
        [data-bs-theme="dark"] .cl-toolbar .btn-outline-danger:hover {
            background: #450a0a !important;
        }

        /* ── 暗色下 table 变量覆盖 ── */
        [data-bs-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--c-text);
            --bs-table-hover-bg: var(--c-bg-hover);
        }

        /* ── 富文本编辑器暗色 ── */
        [data-bs-theme="dark"] .w-e-text-container {
            background: var(--c-bg-card) !important;
            color: var(--c-text) !important;
        }
        [data-bs-theme="dark"] .w-e-toolbar {
            background: var(--c-bg-hover) !important;
            border-color: var(--c-border) !important;
        }

        /* =============================================
           左右分栏布局 — 角色管理等场景
           ============================================= */
        .split-layout {
            display: flex;
            gap: 16px;
            min-height: calc(100vh - 140px);
        }
        .split-panel-left {
            width: 260px;
            flex-shrink: 0;
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .split-panel-right {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-bottom: 1px solid var(--c-border-light);
            gap: 8px;
            flex-shrink: 0;
        }
        .panel-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--c-text-heading);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            white-space: nowrap;
        }
        .panel-title i { font-size: 16px; }
        .panel-body {
            flex: 1;
            overflow-y: auto;
            padding: 8px;
        }
        .panel-body::-webkit-scrollbar { width: 4px; }
        .panel-body::-webkit-scrollbar-thumb { background: var(--c-border); border-radius: 2px; }
        .panel-body::-webkit-scrollbar-track { background: transparent; }

        /* ── 组织架构树（左侧面板用） ── */
        .org-tree { padding: 4px 0; }
        .org-tree-node {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            margin: 1px 4px;
            border-radius: var(--r-sm);
            cursor: pointer;
            font-size: 13px;
            color: var(--c-text-secondary);
            transition: all .15s ease;
            user-select: none;
            position: relative;
        }
        .org-tree-node:hover {
            background: var(--c-bg-hover);
            color: var(--c-text);
        }
        .org-tree-node.active {
            background: var(--c-primary-bg);
            color: var(--c-primary);
            font-weight: 500;
        }
        .org-tree-node .node-toggle {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 10px;
            color: var(--c-text-tertiary);
            transition: transform .2s ease;
        }
        .org-tree-node.expanded > .node-toggle { transform: rotate(90deg); }
        .org-tree-node .node-icon {
            font-size: 15px;
            flex-shrink: 0;
            color: var(--c-primary);
        }
        .org-tree-node .node-name { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .org-tree-node .node-count {
            font-size: 11px;
            color: var(--c-text-tertiary);
            flex-shrink: 0;
        }
        .org-tree-children { overflow: hidden; }

        [data-bs-theme="dark"] .org-tree-node:hover { background: var(--c-bg-hover); }
        [data-bs-theme="dark"] .org-tree-node.active { background: var(--c-primary-bg); }

        /* =============================================
           增强筛选栏 — 多字段紧凑筛选
           ============================================= */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: var(--c-bg-card);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            box-shadow: var(--shadow-card);
            flex-wrap: wrap;
        }
        .filter-bar .filter-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .filter-bar .filter-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--c-text-tertiary);
            white-space: nowrap;
        }
        .filter-bar .form-select,
        .filter-bar .form-control {
            font-size: 13px;
            border-radius: var(--r-sm);
            height: 34px;
        }
        .filter-bar .form-select { min-width: 110px; }
        .filter-bar .form-control { min-width: 140px; }
        .filter-bar .btn { height: 34px; white-space: nowrap; flex-shrink: 0; }
        .filter-bar .filter-actions {
            display: flex;
            gap: 8px;
            align-items: flex-end;
            margin-left: auto;
            padding-bottom: 2px;
        }
        .filter-bar .filter-toggle {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            color: var(--c-primary);
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px 8px;
            border-radius: var(--r-sm);
            white-space: nowrap;
        }
        .filter-bar .filter-toggle:hover { background: var(--c-primary-bg); }
        .filter-bar .filter-toggle i { font-size: 12px; transition: transform .2s ease; }
        .filter-bar.collapsed .filter-extra { display: none; }
        .filter-bar.collapsed .filter-toggle i { transform: rotate(180deg); }

        /* =============================================
           状态指示点 — 绿色/橙色圆点+文字
           ============================================= */
        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
        }
        .status-dot::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .status-dot.active::before,
        .status-dot.on::before { background: #10b981; box-shadow: 0 0 4px rgba(16,185,129,.4); }
        .status-dot.inactive::before,
        .status-dot.off::before { background: #6b7280; box-shadow: 0 0 4px rgba(107,114,128,.4); }
        .status-dot.pending::before,
        .status-dot.auditing::before { background: #f59e0b; box-shadow: 0 0 4px rgba(245,158,11,.4); }
        .status-dot.active,
        .status-dot.on { color: #10b981; }
        .status-dot.inactive,
        .status-dot.off { color: #6b7280; }
        .status-dot.pending,
        .status-dot.auditing { color: #f59e0b; }
        [data-bs-theme="dark"] .status-dot.active::before,
        [data-bs-theme="dark"] .status-dot.on::before { background: #34d399; box-shadow: 0 0 4px rgba(52,211,153,.4); }
        [data-bs-theme="dark"] .status-dot.inactive::before,
        [data-bs-theme="dark"] .status-dot.off::before { background: #9ca3af; box-shadow: 0 0 4px rgba(156,163,175,.4); }
        [data-bs-theme="dark"] .status-dot.pending::before,
        [data-bs-theme="dark"] .status-dot.auditing::before { background: #fbbf24; box-shadow: 0 0 4px rgba(251,191,36,.4); }
        [data-bs-theme="dark"] .status-dot.active,
        [data-bs-theme="dark"] .status-dot.on { color: #34d399; }
        [data-bs-theme="dark"] .status-dot.inactive,
        [data-bs-theme="dark"] .status-dot.off { color: #9ca3af; }
        [data-bs-theme="dark"] .status-dot.pending,
        [data-bs-theme="dark"] .status-dot.auditing { color: #fbbf24; }

        /* =============================================
           分页跳转 — "跳至"输入框
           ============================================= */
        .page-jumper {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            color: var(--c-text-secondary);
            white-space: nowrap;
        }
        .page-jumper input {
            width: 48px;
            height: 30px;
            text-align: center;
            border: 1px solid var(--c-border);
            border-radius: var(--r-sm);
            background: var(--c-bg-card);
            color: var(--c-text);
            font-size: 13px;
            padding: 2px 4px;
        }
        .page-jumper input:focus {
            border-color: var(--c-primary);
            box-shadow: 0 0 0 2px var(--c-primary-bg);
            outline: none;
        }

        /* =============================================
           表格行选中态
           ============================================= */
        .table-row-selected {
            background: var(--c-primary-bg) !important;
        }
        [data-bs-theme="dark"] .table-row-selected {
            background: rgba(59,130,246,.12) !important;
        }

        /* =============================================
           卡片增强 — hover微动效
           ============================================= */
        .ant-card {
            transition: box-shadow .25s ease, border-color .25s ease;
        }
        .ant-card:hover {
            border-color: var(--c-primary-border);
        }

        /* =============================================
           操作按钮组 — 紧凑排列
           ============================================= */
        .action-group {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }
        .action-group .btn {
            white-space: nowrap;
        }

        /* ── 搜索面板内嵌搜索框 ── */
        .panel-search {
            padding: 8px 12px;
            border-bottom: 1px solid var(--c-border-light);
            flex-shrink: 0;
        }
        .panel-search .form-control {
            font-size: 13px;
            border-radius: var(--r-md);
            padding: 7px 12px;
        }

    </style>

    
<style>
    .url-config-layout {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 20px;
    }
    @media (max-width: 1200px) {
        .url-config-layout { grid-template-columns: 1fr; }
    }

    /* 左侧配置卡片 */
    .config-card {
        background: var(--color-bg-container);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-card);
        overflow: hidden;
    }

    /* 顶部 Tab 导航 */
    .config-tabs {
        display: flex;
        border-bottom: 1px solid var(--color-border-light);
        padding: 0 20px;
        background: var(--color-bg-hover);
        gap: 0;
    }
    .config-tab {
        padding: 12px 20px;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--color-text-secondary);
        background: none;
        border: none;
        border-bottom: 2px solid transparent;
        cursor: pointer;
        font-family: var(--font);
        transition: all var(--transition);
        white-space: nowrap;
    }
    .config-tab:hover { color: var(--color-primary); }
    .config-tab.active {
        color: var(--color-primary);
        border-bottom-color: var(--color-primary);
        font-weight: 600;
    }
    .config-tab i { margin-right: 6px; }

    /* 配置内容区 */
    .config-body { padding: 24px; }
    .tab-content { display: none; }
    .tab-content.active { display: block; }

    /* 表单样式 */
    .form-section-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--color-text-heading);
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--color-border-light);
    }
    .form-item {
        margin-bottom: 16px;
    }
    .form-item label {
        display: block;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--color-text-secondary);
        margin-bottom: 5px;
    }
    .form-item .hint {
        font-size: 12px;
        color: var(--color-text-tertiary);
        margin-top: 4px;
    }
    .form-item .hint code {
        background: var(--color-bg-hover);
        padding: 1px 6px;
        border-radius: 3px;
        font-size: 11px;
    }

    /* 单选组 */
    .radio-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .radio-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--color-border-light);
        font-size: 13px;
        font-weight: 400;
        color: var(--color-text-base);
        cursor: pointer;
        transition: all var(--transition);
        margin-bottom: 0;
    }
    .radio-group label:hover { background: var(--color-bg-hover); border-color: var(--color-primary-border); }
    .radio-group input[type="radio"] { accent-color: var(--color-primary); }
    .radio-group input[type="radio"]:checked + span { font-weight: 500; color: var(--color-primary); }

    /* 右侧生成面板 */
    .generate-card {
        background: var(--color-bg-container);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-card);
        padding: 20px;
        height: fit-content;
        position: sticky;
        top: 16px;
    }
    .generate-card h6 {
        font-size: 14px;
        font-weight: 600;
        color: var(--color-text-heading);
        margin-bottom: 14px;
    }
    .gen-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--color-border-light);
        gap: 8px;
    }
    .gen-item:last-child { border-bottom: none; }
    .gen-label { font-size: 13px; font-weight: 500; }
    .gen-select { width: 120px; font-size: 12px; }

    /* 策略开关区 */
    .strategy-section {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--color-border-light);
    }
    .strategy-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 0;
    }
    .strategy-item span { font-size: 13px; color: var(--color-text-secondary); }

    /* Toggle */
    .toggle-switch {
        position: relative;
        width: 40px; height: 22px;
        flex-shrink: 0;
    }
    .toggle-switch input {
        opacity: 0; width: 0; height: 0;
        position: absolute;
    }
    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background: var(--color-border);
        border-radius: 11px;
        transition: all var(--transition);
    }
    .toggle-slider::before {
        content: '';
        position: absolute;
        height: 16px; width: 16px;
        left: 3px; bottom: 3px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,.15);
        transition: all var(--transition);
    }
    .toggle-switch input:checked + .toggle-slider {
        background: var(--color-primary);
    }
    .toggle-switch input:checked + .toggle-slider::before {
        transform: translateX(18px);
    }

    /* 状态标签 */
    .stat-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 500;
        margin-left: 4px;
    }
    .stat-badge.success { background: var(--c-success-bg); color: var(--c-success-text); }
    .stat-badge.info { background: var(--c-info-bg); color: var(--c-info-text); }

    /* 友情链接列表 */
    .friend-link-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: var(--color-bg-hover);
        border-radius: var(--radius-sm);
        margin-bottom: 8px;
    }
    .friend-link-item .link-name { font-weight: 500; font-size: 13px; }
    .friend-link-item .link-url { font-size: 12px; color: var(--color-text-tertiary); flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .friend-link-item .btn-remove { color: var(--color-error); cursor: pointer; padding: 0 4px; }

    /* 生成日志 */
    .gen-log {
        margin-top: 14px;
        padding: 10px;
        background: var(--color-bg-hover);
        border-radius: var(--radius-sm);
        font-size: 12px;
        color: var(--color-text-secondary);
        max-height: 200px;
        overflow-y: auto;
        display: none;
    }
    .gen-log.show { display: block; }
    .gen-log .log-line { padding: 2px 0; }
    .gen-log .log-line.ok { color: var(--c-success-text); }
    .gen-log .log-line.err { color: var(--color-error); }

    /* 右侧面板滚动 */
    .generate-card {
        max-height: calc(100vh - 100px);
        overflow-y: auto;
    }

    /* 生成分区卡片 */
    .gen-section {
        margin-bottom: 18px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--color-border-light);
    }
    .gen-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .gen-section .section-header {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--color-text-heading);
        margin-bottom: 10px;
    }
    .gen-section .section-header i { margin-right: 5px; }

    /* 内联表单行 */
    .gen-form-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
    }
    .gen-form-row label {
        font-size: 12px;
        color: var(--color-text-secondary);
        white-space: nowrap;
        min-width: 60px;
        margin-bottom: 0;
        font-weight: 400;
    }
    .gen-form-row .form-control-sm,
    .gen-form-row .form-select-sm {
        font-size: 12px;
        height: 30px;
    }

    /* 模式条件区 */
    .gen-condition {
        display: none;
        margin-top: 8px;
        padding: 8px 10px;
        background: var(--color-bg-hover);
        border-radius: var(--radius-sm);
    }
    .gen-condition.show { display: block; }

    /* 首页模板选择器 */
    .template-link {
        font-size: 11px;
        color: var(--color-primary);
        cursor: pointer;
        white-space: nowrap;
    }
    .template-link:hover { text-decoration: underline; }
</style>

</head>
<body>
    
<div class="url-config-layout">
    <!-- 左侧：配置区 -->
    <div class="config-card">
        <!-- 顶部 Tab -->
        <div class="config-tabs">
            <button class="config-tab active" onclick="switchTab('seo', this)">
                <i class="bi bi-search"></i> SEO设置
            </button>
            <button class="config-tab" onclick="switchTab('url', this)">
                <i class="bi bi-link-45deg"></i> URL配置
            </button>
            <button class="config-tab" onclick="switchTab('sitemap', this)">
                <i class="bi bi-diagram-3"></i> Sitemap
            </button>
            <button class="config-tab" onclick="switchTab('links', this)">
                <i class="bi bi-link"></i> 友情链接
            </button>
        </div>

        <div class="config-body">
            <!-- ===== SEO设置 Tab ===== -->
            <div id="tab-seo" class="tab-content active">
                <div class="form-section-title"><i class="bi bi-search"></i> 站点级 SEO 配置</div>
                <div class="form-item">
                    <label>网站标题</label>
                    <input type="text" class="form-control form-control-sm" id="cfgSeoTitle" placeholder="EduAdmin - 专业教育管理系统">
                    <div class="hint">搜索引擎结果中显示的站点标题，建议不超过60个字符</div>
                </div>
                <div class="form-item">
                    <label>关键词 (Keywords)</label>
                    <input type="text" class="form-control form-control-sm" id="cfgSeoKeywords" placeholder="CMS,内容管理系统,教育管理">
                    <div class="hint">多个关键词用英文逗号分隔</div>
                </div>
                <div class="form-item">
                    <label>网站描述 (Description)</label>
                    <textarea class="form-control form-control-sm" id="cfgSeoDesc" rows="3" placeholder="基于ThinkPHP 8开发的专业教育内容管理系统"></textarea>
                    <div class="hint">建议 120 字以内，提升搜索引擎收录率</div>
                </div>
                <div class="mt-4 text-end">
                    <button class="btn btn-primary btn-sm" onclick="saveSeoConfig()">
                        <i class="bi bi-check-lg"></i> 保存SEO配置
                    </button>
                </div>
            </div>

            <!-- ===== URL配置 Tab ===== -->
            <div id="tab-url" class="tab-content">
                <div class="form-section-title"><i class="bi bi-link-45deg"></i> URL 模式</div>
                <div class="form-item">
                    <label>URL 模式选择</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="urlMode" value="static" checked onchange="onUrlModeChange()">
                            <span>静态页面 (.html) — 推荐，对SEO最友好</span>
                        </label>
                        <label>
                            <input type="radio" name="urlMode" value="dynamic" onchange="onUrlModeChange()">
                            <span>动态页面 — 适合频繁更新的内容</span>
                        </label>
                    </div>
                </div>

                <div class="form-section-title mt-4">生成规则配置</div>
                <div class="form-item">
                    <label>页面保存目录</label>
                    <input type="text" class="form-control form-control-sm" id="cfgHtmlDir" placeholder="留空默认根目录">
                    <div class="hint">如填入 <code>html</code>，静态文件将保存到 public/html/ 目录下</div>
                </div>
                <div class="form-item">
                    <label>栏目页面名称</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="channelNameRule" value="parent_child" checked>
                            <span>父级目录名称/子目录名称/ (查看例子)</span>
                        </label>
                        <label>
                            <input type="radio" name="channelNameRule" value="top">
                            <span>顶级 — 只显示当前栏目名</span>
                        </label>
                        <label>
                            <input type="radio" name="channelNameRule" value="child">
                            <span>子目录 — 只显示子目录名（不包含父级）</span>
                        </label>
                        <label>
                            <input type="radio" name="channelNameRule" value="custom">
                            <span>自定义</span>
                        </label>
                    </div>
                </div>
                <div class="form-item">
                    <label>文档页面名称</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="contentNameRule" value="parent_child_id" checked>
                            <span>父级目录名称/子目录名称/ID.html (查看例子)</span>
                        </label>
                        <label>
                            <input type="radio" name="contentNameRule" value="top_id">
                            <span>顶级/ID.html</span>
                        </label>
                        <label>
                            <input type="radio" name="contentNameRule" value="child_id">
                            <span>子目录/ID.html</span>
                        </label>
                        <label>
                            <input type="radio" name="contentNameRule" value="custom">
                            <span>自定义</span>
                        </label>
                    </div>
                </div>
                <div class="form-item">
                    <label>URL 后缀</label>
                    <input type="text" class="form-control form-control-sm" id="cfgUrlSuffix" value=".html" style="max-width:150px;">
                    <div class="hint">如 <code>.html</code>、<code>.htm</code>、留空则无后缀</div>
                </div>

                <div class="form-section-title mt-4">页面Title格式</div>
                <div class="form-item">
                    <label>栏目标题</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="channelTitleRule" value="channel_page_site" checked>
                            <span>栏目名称_第N页_网站名称</span>
                        </label>
                        <label>
                            <input type="radio" name="channelTitleRule" value="channel_site">
                            <span>栏目名称_网站名称</span>
                        </label>
                    </div>
                </div>
                <div class="form-item">
                    <label>文档标题</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="contentTitleRule" value="content_site" checked>
                            <span>内容标题_网站名称</span>
                        </label>
                        <label>
                            <input type="radio" name="contentTitleRule" value="content_channel_site">
                            <span>内容标题_栏目名称_网站名称</span>
                        </label>
                    </div>
                </div>
                <div class="form-item">
                    <label>标题间连接符</label>
                    <input type="text" class="form-control form-control-sm" id="cfgTitleSep" value="-" placeholder="-" style="max-width:100px;">
                    <div class="hint">用于连接标题各部分的符号，如 <code>-</code> <code>_</code> <code>|</code></div>
                </div>

                <div class="form-section-title mt-4">发布/编辑更新策略</div>
                <div class="strategy-item">
                    <span><i class="bi bi-house"></i> 更新首页</span>
                    <label class="toggle-switch">
                        <input type="checkbox" id="cfgUpdateHomepage" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="strategy-item">
                    <span><i class="bi bi-files"></i> 更新相关栏目</span>
                    <label class="toggle-switch">
                        <input type="checkbox" id="cfgUpdateChannel" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="strategy-item">
                    <span><i class="bi bi-arrow-left-right"></i> 更新上下篇</span>
                    <label class="toggle-switch">
                        <input type="checkbox" id="cfgUpdateNeighbors" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="mt-4 text-end">
                    <button class="btn btn-primary btn-sm" onclick="saveUrlConfig()">
                        <i class="bi bi-check-lg"></i> 确认提交
                    </button>
                </div>
            </div>

            <!-- ===== Sitemap Tab ===== -->
            <div id="tab-sitemap" class="tab-content">
                <div class="form-section-title"><i class="bi bi-diagram-3"></i> XML 站点地图</div>
                <div class="mb-3" style="font-size:13px;color:var(--color-text-secondary);">
                    Sitemap 可帮助搜索引擎（Google, Bing, Baidu）更好地抓取和索引您的网站内容。
                    生成的文件位于网站根目录：<code>/sitemap.xml</code>
                </div>
                <div class="form-item">
                    <label>当前状态</label>
                    <div id="sitemapStatus" style="font-size:13px;color:var(--color-text-tertiary);">加载中...</div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary btn-sm me-2" onclick="generateSitemap()">
                        <i class="bi bi-arrow-repeat"></i> 生成 Sitemap
                    </button>
                    <a class="btn btn-outline-primary btn-sm" href="/sitemap.xml" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> 查看 Sitemap
                    </a>
                </div>
            </div>

            <!-- ===== 友情链接 Tab ===== -->
            <div id="tab-links" class="tab-content">
                <div class="form-section-title"><i class="bi bi-link"></i> 友情链接管理</div>
                <div id="friendLinksList"></div>
                <div class="mt-3 p-3" style="background:var(--color-bg-hover);border-radius:var(--radius-sm);">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" id="newLinkName" placeholder="网站名称">
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" id="newLinkUrl" placeholder="https://">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary btn-sm w-100" onclick="addFriendLink()">
                                <i class="bi bi-plus-lg"></i> 添加
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button class="btn btn-primary btn-sm" onclick="saveFriendLinks()">
                        <i class="bi bi-check-lg"></i> 保存友情链接
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 右侧：静态生成配置面板 -->
    <div class="generate-card" id="generatePanel">
        <h6><i class="bi bi-lightning-charge"></i> 静态生成配置</h6>

        <!-- ===== 1. 一键生成 ===== -->
        <div class="gen-section">
            <div class="section-header"><i class="bi bi-globe2"></i> 一键生成</div>
            <div class="form-item" style="margin-bottom:8px;">
                <div class="radio-group" style="flex-direction:row;gap:12px;">
                    <label style="flex:1;justify-content:center;font-size:11px;" onclick="onGenerateModeChange('all')">
                        <input type="radio" name="generateMode" value="all" checked>
                        <span>全部页面</span>
                    </label>
                    <label style="flex:1;justify-content:center;font-size:11px;" onclick="onGenerateModeChange('by_time')">
                        <input type="radio" name="generateMode" value="by_time">
                        <span>按时间</span>
                    </label>
                    <label style="flex:1;justify-content:center;font-size:11px;" onclick="onGenerateModeChange('by_id')">
                        <input type="radio" name="generateMode" value="by_id">
                        <span>按ID</span>
                    </label>
                </div>
            </div>
            <!-- 按时间条件 -->
            <div class="gen-condition" id="condByTime">
                <div class="gen-form-row">
                    <label>起始时间</label>
                    <input type="datetime-local" class="form-control form-control-sm" id="genTimeBegin">
                </div>
                <div class="gen-form-row">
                    <label>截止时间</label>
                    <input type="datetime-local" class="form-control form-control-sm" id="genTimeEnd">
                </div>
            </div>
            <!-- 按ID条件 -->
            <div class="gen-condition" id="condById">
                <div class="gen-form-row">
                    <label>起始ID</label>
                    <input type="number" class="form-control form-control-sm" id="genIdBegin" placeholder="起始ID" style="width:90px;">
                    <label style="min-width:auto;">结束ID</label>
                    <input type="number" class="form-control form-control-sm" id="genIdEnd" placeholder="结束ID" style="width:90px;">
                </div>
            </div>
            <button class="btn btn-primary btn-sm w-100 mt-2" onclick="doGenerate('all')" id="btnGenAll">
                <i class="bi bi-lightning-charge"></i> 开始生成HTML
            </button>
        </div>

        <!-- ===== 2. 首页生成 ===== -->
        <div class="gen-section">
            <div class="section-header"><i class="bi bi-house"></i> 首页生成</div>
            <div class="gen-form-row">
                <label>首页模板</label>
                <input type="text" class="form-control form-control-sm" id="cfgHomepageTpl" value="index.htm" style="flex:1;">
                <span class="template-link" onclick="pickTemplate('homepage')"><i class="bi bi-folder2-open"></i> 选择</span>
            </div>
            <div class="gen-form-row">
                <label>首页路径</label>
                <input type="text" class="form-control form-control-sm" id="cfgHomepagePath" value="./index.html" style="flex:1;">
            </div>
            <div class="form-item" style="margin-bottom:8px;">
                <div class="radio-group" style="flex-direction:row;gap:8px;">
                    <label style="flex:1;justify-content:center;font-size:11px;">
                        <input type="radio" name="homepageMode" value="dynamic">
                        <span>动态浏览</span>
                    </label>
                    <label style="flex:1;justify-content:center;font-size:11px;">
                        <input type="radio" name="homepageMode" value="static" checked>
                        <span>生成静态</span>
                    </label>
                </div>
            </div>
            <div style="display:flex;gap:6px;">
                <button class="btn btn-primary btn-sm flex-fill" onclick="doGenerate('homepage')">
                    <i class="bi bi-arrow-repeat"></i> 更新首页HTML
                </button>
                <a class="btn btn-outline-primary btn-sm" href="/" target="_blank" title="预览首页">
                    <i class="bi bi-eye"></i>
                </a>
            </div>
        </div>

        <!-- ===== 3. 栏目生成 ===== -->
        <div class="gen-section">
            <div class="section-header"><i class="bi bi-files"></i> 栏目生成</div>
            <div class="gen-form-row">
                <label>选择栏目</label>
                <select class="form-select form-select-sm" id="genChannelSelect" style="flex:1;">
                    <option value="">所有栏目...</option>
                </select>
            </div>
            <div class="gen-form-row">
                <label>每页条数</label>
                <input type="number" class="form-control form-control-sm" id="cfgChannelPageSize" value="12" style="width:80px;" min="1" max="200">
            </div>
            <div class="gen-form-row">
                <label>更新子栏目</label>
                <label class="toggle-switch" style="vertical-align:middle;">
                    <input type="checkbox" id="cfgUpdateChildren" checked>
                    <span class="toggle-slider"></span>
                </label>
                <span style="font-size:11px;color:var(--color-text-tertiary);">自动更新子栏目列表页</span>
            </div>
            <button class="btn btn-primary btn-sm w-100 mt-1" onclick="doGenerate('channels')">
                <i class="bi bi-lightning-charge"></i> 开始生成HTML
            </button>
        </div>

        <!-- ===== 4. 文档生成 ===== -->
        <div class="gen-section">
            <div class="section-header"><i class="bi bi-file-earmark-text"></i> 文档生成</div>
            <div class="gen-form-row">
                <label>文档栏目</label>
                <select class="form-select form-select-sm" id="genContentChannelSelect" style="flex:1;">
                    <option value="">所有栏目...</option>
                </select>
            </div>
            <div class="gen-form-row">
                <label>起始ID</label>
                <input type="number" class="form-control form-control-sm" id="genContentIdBegin" placeholder="留空不限" style="width:90px;">
                <label style="min-width:auto;">结束ID</label>
                <input type="number" class="form-control form-control-sm" id="genContentIdEnd" placeholder="留空不限" style="width:90px;">
            </div>
            <div class="gen-form-row">
                <label>每页条数</label>
                <input type="number" class="form-control form-control-sm" id="cfgContentPageSize" value="12" style="width:80px;" min="1" max="200">
                <span style="font-size:11px;color:var(--color-text-tertiary);">栏目分页用</span>
            </div>
            <button class="btn btn-primary btn-sm w-100 mt-1" onclick="doGenerate('contents')">
                <i class="bi bi-lightning-charge"></i> 开始生成HTML
            </button>
        </div>

        <!-- 生成日志 -->
        <div class="gen-log" id="genLog"></div>

        <!-- 状态统计 -->
        <div class="strategy-section" id="statsSection" style="display:none;">
            <div style="font-size:12px;color:var(--color-text-tertiary);">
                <div>栏目: <span id="statChannels">-</span></div>
                <div>已发布内容: <span id="statPublished">-</span></div>
                <div>已生成HTML: <span id="statFiles">-</span></div>
                <div style="margin-top:4px;">上次生成: <span id="statLastGen">-</span></div>
            </div>
            <button class="btn btn-outline-danger btn-sm mt-2 w-100" onclick="doClearHtml()">
                <i class="bi bi-trash"></i> 清除所有静态文件
            </button>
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
    
<script>
var currentTab = 'seo';
var friendLinks = [];

document.addEventListener('DOMContentLoaded', function() {
    loadUrlConfig();
    loadChannelOptions();
    loadStats();
    loadSeoConfig();
    loadFriendLinks();
    checkSitemapStatus();
});

/* ===== Tab 切换 ===== */
function switchTab(tab, btn) {
    currentTab = tab;
    document.querySelectorAll('.config-tab').forEach(function(el) { el.classList.remove('active'); });
    btn.classList.add('active');
    document.querySelectorAll('.tab-content').forEach(function(el) { el.classList.remove('active'); });
    document.getElementById('tab-' + tab).classList.add('active');
}

/* ===== 加载 URL 配置 ===== */
function loadUrlConfig() {
    adminFetch('/admin/url-config/get-config')
    .then(function(r) { return r; })
    .then(function(result) {
        if (result.code === 200) {
            var cfg = result.data || {};
            // URL 模式
            var modeRadio = document.querySelector('input[name="urlMode"][value="' + (cfg.url_mode || 'static') + '"]');
            if (modeRadio) modeRadio.checked = true;
            // 目录
            document.getElementById('cfgHtmlDir').value = cfg.html_dir || '';
            // 命名规则
            setRadioVal('channelNameRule', cfg.channel_name_rule || 'parent_child');
            setRadioVal('contentNameRule', cfg.content_name_rule || 'parent_child_id');
            setRadioVal('channelTitleRule', cfg.channel_title_rule || 'channel_page_site');
            setRadioVal('contentTitleRule', cfg.content_title_rule || 'content_site');
            // 分隔符
            document.getElementById('cfgTitleSep').value = cfg.title_separator || '-';
            document.getElementById('cfgUrlSuffix').value = cfg.url_html_suffix || '.html';
            // 更新策略
            document.getElementById('cfgUpdateHomepage').checked = cfg.update_homepage !== false;
            document.getElementById('cfgUpdateChannel').checked = cfg.update_channel !== false;
            document.getElementById('cfgUpdateNeighbors').checked = cfg.update_neighbors !== false;

            // === 右侧面板新增配置项 ===
            // 首页配置
            document.getElementById('cfgHomepageTpl').value = cfg.homepage_template || 'index.htm';
            document.getElementById('cfgHomepagePath').value = cfg.homepage_path || './index.html';
            setRadioVal('homepageMode', cfg.homepage_mode || 'static');
            // 栏目配置
            document.getElementById('cfgChannelPageSize').value = cfg.channel_page_size || 12;
            document.getElementById('cfgUpdateChildren').checked = cfg.channel_update_children !== false;
            // 文档配置
            document.getElementById('cfgContentPageSize').value = cfg.content_page_size || 12;
            // 一键生成模式
            setRadioVal('generateMode', cfg.generate_mode || 'all');
            onGenerateModeChange(cfg.generate_mode || 'all');
        }
    });
}

function setRadioVal(name, val) {
    var radio = document.querySelector('input[name="' + name + '"][value="' + val + '"]');
    if (radio) radio.checked = true;
}

function getRadioVal(name) {
    var checked = document.querySelector('input[name="' + name + '"]:checked');
    return checked ? checked.value : '';
}

/* ===== 加载 SEO 配置 ===== */
function loadSeoConfig() {
    adminFetch('/admin/config/getByGroup/seo')
    .then(function(result) {
        if (result.code === 200) {
            var cfg = result.data || {};
            document.getElementById('cfgSeoTitle').value = cfg.seo_title || '';
            document.getElementById('cfgSeoKeywords').value = cfg.seo_keywords || '';
            document.getElementById('cfgSeoDesc').value = cfg.seo_description || '';
        }
    });
}

function saveSeoConfig() {
    var data = {};
    data.seo_title = document.getElementById('cfgSeoTitle').value.trim();
    data.seo_keywords = document.getElementById('cfgSeoKeywords').value.trim();
    data.seo_description = document.getElementById('cfgSeoDesc').value.trim();

    adminFetch('/admin/config/batch-update', {
        method: 'POST',
        body: JSON.stringify({ data: data })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast('SEO 配置已保存', 'success');
        } else {
            showToast(result.message || '保存失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ===== 保存 URL 配置 ===== */
function saveUrlConfig() {
    var data = {
        url_mode: getRadioVal('urlMode'),
        html_dir: document.getElementById('cfgHtmlDir').value.trim(),
        channel_name_rule: getRadioVal('channelNameRule'),
        content_name_rule: getRadioVal('contentNameRule'),
        channel_title_rule: getRadioVal('channelTitleRule'),
        content_title_rule: getRadioVal('contentTitleRule'),
        title_separator: document.getElementById('cfgTitleSep').value.trim() || '-',
        url_html_suffix: document.getElementById('cfgUrlSuffix').value.trim() || '.html',
        update_homepage: document.getElementById('cfgUpdateHomepage').checked,
        update_channel: document.getElementById('cfgUpdateChannel').checked,
        update_neighbors: document.getElementById('cfgUpdateNeighbors').checked,
        // 右侧面板配置
        homepage_template: document.getElementById('cfgHomepageTpl').value.trim() || 'index.htm',
        homepage_path: document.getElementById('cfgHomepagePath').value.trim() || './index.html',
        homepage_mode: getRadioVal('homepageMode') || 'static',
        channel_page_size: parseInt(document.getElementById('cfgChannelPageSize').value) || 12,
        channel_update_children: document.getElementById('cfgUpdateChildren').checked,
        content_page_size: parseInt(document.getElementById('cfgContentPageSize').value) || 12,
        generate_mode: getRadioVal('generateMode') || 'all',
    };

    adminFetch('/admin/url-config/save-config', {
        method: 'POST',
        body: JSON.stringify(data)
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast('URL 配置已保存', 'success');
        } else {
            showToast(result.message || '保存失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ===== 加载栏目选项 ===== */
function loadChannelOptions() {
    adminFetch('/admin/url-config/channel-options')
    .then(function(result) {
        if (result.code === 200) {
            var list = result.data || [];
            var html = '<option value="">所有栏目...</option>';
            for (var i = 0; i < list.length; i++) {
                var item = list[i];
                var prefix = '';
                for (var j = 0; j < (item._level || 0); j++) prefix += '--';
                html += '<option value="' + item.id + '">' + prefix + (prefix ? ' ' : '') + item.name + '</option>';
            }
            document.getElementById('genChannelSelect').innerHTML = html;
            document.getElementById('genContentChannelSelect').innerHTML = html;
        }
    });
}

/* ===== 加载状态 ===== */
function loadStats() {
    adminFetch('/admin/url-config/stats')
    .then(function(result) {
        if (result.code === 200) {
            var s = result.data || {};
            document.getElementById('statChannels').textContent = s.channels || 0;
            document.getElementById('statPublished').textContent = s.content_published || 0;
            document.getElementById('statFiles').textContent = s.html_files || 0;
            document.getElementById('statLastGen').textContent = s.last_generated || '从未生成';
            document.getElementById('statsSection').style.display = 'block';
        }
    });
}

/* ===== 一键生成 ===== */
function doGenerate(type) {
    var url, label;
    var body = {};

    switch (type) {
        case 'all':
            url = '/admin/url-config/generate-all';
            label = '整站页面';
            // 传递生成模式
            body.generate_mode = getRadioVal('generateMode') || 'all';
            if (body.generate_mode === 'by_time') {
                body.time_begin = document.getElementById('genTimeBegin').value || '';
                body.time_end = document.getElementById('genTimeEnd').value || '';
            }
            if (body.generate_mode === 'by_id') {
                body.id_begin = document.getElementById('genIdBegin').value || '';
                body.id_end = document.getElementById('genIdEnd').value || '';
            }
            break;
        case 'homepage':
            url = '/admin/url-config/generate-homepage';
            label = '首页';
            body.homepage_template = document.getElementById('cfgHomepageTpl').value.trim();
            body.homepage_path = document.getElementById('cfgHomepagePath').value.trim();
            body.homepage_mode = getRadioVal('homepageMode') || 'static';
            break;
        case 'channels':
            var channelId = document.getElementById('genChannelSelect').value;
            url = '/admin/url-config/generate-channels';
            label = '栏目页';
            body.channel_id = channelId ? parseInt(channelId) : 0;
            body.page_size = parseInt(document.getElementById('cfgChannelPageSize').value) || 12;
            body.update_children = document.getElementById('cfgUpdateChildren').checked;
            break;
        case 'contents':
            var contentChannelId = document.getElementById('genContentChannelSelect').value;
            url = '/admin/url-config/generate-contents';
            label = '文档页';
            body.channel_id = contentChannelId ? parseInt(contentChannelId) : 0;
            body.id_begin = document.getElementById('genContentIdBegin').value || '';
            body.id_end = document.getElementById('genContentIdEnd').value || '';
            body.page_size = parseInt(document.getElementById('cfgContentPageSize').value) || 12;
            break;
        default: return;
    }

    var btn = document.getElementById('btnGenAll');
    if (btn) btn.disabled = true;

    appendLog('正在生成 ' + label + '...');

    adminFetch(url, {
        method: 'POST',
        body: JSON.stringify(body)
    })
    .then(function(result) {
        if (result.code === 200) {
            appendLog('✅ ' + label + '生成成功: ' + JSON.stringify(result.data || result.message), 'ok');
            showToast(result.message || '生成成功', 'success');
        } else {
            appendLog('❌ ' + label + '生成失败: ' + (result.message || '未知错误'), 'err');
            showToast(result.message || '生成失败', 'danger');
        }
    })
    .catch(function() {
        appendLog('❌ ' + label + '生成失败: 网络错误', 'err');
        showToast('网络错误', 'danger');
    })
    .finally(function() {
        if (btn) btn.disabled = false;
        loadStats();
    });
}

function doClearHtml() {
    if (!confirm('确定要清除所有已生成的静态 HTML 文件吗？')) return;

    adminFetch('/admin/url-config/clear-html', { method: 'POST' })
    .then(function(result) {
        if (result.code === 200) {
            appendLog('✅ 已清除所有静态文件', 'ok');
            showToast('已清除', 'success');
            loadStats();
        } else {
            showToast(result.message || '清除失败', 'danger');
        }
    });
}

/* ===== 生成日志 ===== */
function appendLog(msg, cls) {
    var log = document.getElementById('genLog');
    log.classList.add('show');
    log.innerHTML += '<div class="log-line ' + (cls || '') + '">[' + getTime() + '] ' + msg + '</div>';
    log.scrollTop = log.scrollHeight;
}

function getTime() {
    var d = new Date();
    return ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2) + ':' + ('0' + d.getSeconds()).slice(-2);
}

/* ===== Sitemap ===== */
function generateSitemap() {
    adminFetch('/admin/url-config/generate-sitemap', { method: 'POST' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('Sitemap 已生成', 'success');
            checkSitemapStatus();
        } else {
            showToast(result.message || '生成失败', 'danger');
        }
    });
}

function checkSitemapStatus() {
    var statusEl = document.getElementById('sitemapStatus');
    if (!statusEl) return;
    fetch('/sitemap.xml', { method: 'HEAD' })
    .then(function(r) {
        if (r.ok) {
            var lastMod = r.headers.get('Last-Modified') || '';
            statusEl.innerHTML = '<span class="stat-badge success">已生成</span> ' + (lastMod ? '最后修改: ' + lastMod : '');
        } else {
            statusEl.innerHTML = '<span class="stat-badge info">未生成</span>';
        }
    })
    .catch(function() {
        statusEl.innerHTML = '<span class="stat-badge info">未生成</span>';
    });
}

/* ===== 友情链接 ===== */
function loadFriendLinks() {
    adminFetch('/admin/url-config/friend-links')
    .then(function(result) {
        if (result.code === 200) {
            friendLinks = result.data || [];
            renderFriendLinks();
        }
    });
}

function renderFriendLinks() {
    var container = document.getElementById('friendLinksList');
    if (!friendLinks || friendLinks.length === 0) {
        container.innerHTML = '<div style="font-size:13px;color:var(--color-text-tertiary);padding:20px 0;text-align:center;">暂无友情链接</div>';
        return;
    }
    var html = '';
    for (var i = 0; i < friendLinks.length; i++) {
        var link = friendLinks[i];
        html += '<div class="friend-link-item">';
        html += '<span class="link-name">' + escHtml(link.name || '') + '</span>';
        html += '<span class="link-url">' + escHtml(link.url || '') + '</span>';
        html += '<span class="btn-remove" onclick="removeFriendLink(' + i + ')" title="删除"><i class="bi bi-x-lg"></i></span>';
        html += '</div>';
    }
    container.innerHTML = html;
}

function addFriendLink() {
    var name = document.getElementById('newLinkName').value.trim();
    var url = document.getElementById('newLinkUrl').value.trim();
    if (!name) { showToast('请输入网站名称', 'warning'); return; }
    if (!url) { showToast('请输入网址', 'warning'); return; }
    if (!/^https?:\/\//.test(url)) { showToast('网址需以 http:// 或 https:// 开头', 'warning'); return; }

    friendLinks.push({ name: name, url: url });
    renderFriendLinks();
    document.getElementById('newLinkName').value = '';
    document.getElementById('newLinkUrl').value = '';
}

function removeFriendLink(index) {
    friendLinks.splice(index, 1);
    renderFriendLinks();
}

function saveFriendLinks() {
    adminFetch('/admin/url-config/save-friend-links', {
        method: 'POST',
        body: JSON.stringify({ links: friendLinks })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast('友情链接已保存', 'success');
        } else {
            showToast(result.message || '保存失败', 'danger');
        }
    });
}

function escHtml(str) {
    if (!str) return '';
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function onUrlModeChange() { /* 模式切换响应 */ }

/* ===== 一键生成模式切换 ===== */
function onGenerateModeChange(mode) {
    document.getElementById('condByTime').classList.toggle('show', mode === 'by_time');
    document.getElementById('condById').classList.toggle('show', mode === 'by_id');
}

/* ===== 首页模板选择 ===== */
function pickTemplate(type) {
    adminFetch('/admin/url-config/templates')
    .then(function(result) {
        if (result.code === 200) {
            var tmpls = result.data || [];
            if (tmpls.length === 0) {
                showToast('未找到首页模板文件', 'warning');
                return;
            }
            var list = tmpls.map(function(t) { return t.path; }).join('\n');
            var chosen = prompt('可选模板文件:\n' + list + '\n\n输入模板文件名：', document.getElementById('cfgHomepageTpl').value);
            if (chosen) {
                document.getElementById('cfgHomepageTpl').value = chosen;
            }
        }
    });
}
</script>

</body>
</html>
