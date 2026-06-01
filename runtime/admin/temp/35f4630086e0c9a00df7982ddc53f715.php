<?php /*a:2:{s:68:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\index\index.html";i:1778680057;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>控制台 - EduAdmin</title>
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
    /* =============================================
       控制台 v2 — 现代玻璃态重设计
       ============================================= */
    :root {
        --p-primary:        #3b82f6;
        --p-primary-hover:  #2563eb;
        --p-primary-active: #1d4ed8;
        --p-primary-bg:     #eff6ff;
        --p-primary-border: #bfdbfe;
        --p-bg-page:        #f1f5f9;
        --p-bg-card:        #ffffff;
        --p-bg-hover:       #f8fafc;
        --p-bg-elevated:    #ffffff;
        --p-text:           #1e293b;
        --p-text-secondary: #475569;
        --p-text-tertiary:  #94a3b8;
        --p-text-heading:   #1e293b;
        --p-border:         #e2e8f0;
        --p-border-light:   #f1f5f9;
        --p-success:        #10b981;
        --p-warning:        #f59e0b;
        --p-error:          #ef4444;
        --p-info:           #3b82f6;
        --p-radius-sm:      6px;
        --p-radius-md:      8px;
        --p-radius-lg:      12px;
        --p-radius-xl:      16px;
        --p-radius-2xl:     20px;
        --p-shadow-sm:      0 1px 2px rgba(0,0,0,.04);
        --p-shadow-md:      0 4px 12px rgba(0,0,0,.06);
        --p-shadow-lg:      0 8px 24px rgba(0,0,0,.08);
        --p-shadow-xl:      0 12px 40px rgba(0,0,0,.12);
        --p-font:           'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --p-transition:     .25s cubic-bezier(.4,0,.2,1);
    }
    [data-bs-theme="dark"] {
        --p-primary:#60a5fa;--p-primary-hover:#93c5fd;--p-primary-active:#3b82f6;
        --p-primary-bg:#1e293b;--p-primary-border:#334155;
        --p-bg-page:#0b1121;--p-bg-card:#111827;--p-bg-hover:#1a2332;--p-bg-elevated:#1a2332;
        --p-text:#e2e8f0;--p-text-secondary:#94a3b8;--p-text-tertiary:#64748b;--p-text-heading:#f1f5f9;
        --p-border:#1e293b;--p-border-light:#1a2332;
    }

    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:var(--p-font);background:var(--p-bg-page);color:var(--p-text);font-size:14px;line-height:1.6;-webkit-font-smoothing:antialiased;min-height:100vh}

    /* ===== Animations ===== */
    @keyframes shimmer{0%{background-position:-400px 0}100%{background-position:400px 0}}
    @keyframes fadeSlideIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
    @keyframes countPulse{0%,100%{transform:scale(1)}50%{transform:scale(1.06)}}
    @keyframes spin{to{transform:rotate(360deg)}}
    @keyframes floatUp{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}

    .skeleton{background:linear-gradient(90deg,#e8ecf1 25%,#f1f3f5 50%,#e8ecf1 75%);background-size:400px 100%;animation:shimmer 1.5s ease-in-out infinite;border-radius:4px}
    [data-bs-theme="dark"] .skeleton{background:linear-gradient(90deg,#1e293b 25%,#263348 50%,#1e293b 75%)}
    .skeleton-text{height:14px;margin-bottom:8px;width:70%}
    .skeleton-text-sm{height:11px;margin-bottom:5px;width:50%}
    .skeleton-avatar{width:32px;height:32px;border-radius:50%;flex-shrink:0}
    .skeleton-icon{width:48px;height:48px;border-radius:var(--p-radius-lg);flex-shrink:0}
    .data-loaded{animation:fadeSlideIn .4s ease-out}

    /* ===== Container ===== */
    .dashboard-container{width:100%;margin:0 auto;padding:16px 20px}

    /* ===== Card System ===== */
    .p-card{background:var(--p-bg-card);border:1px solid var(--p-border);border-radius:var(--p-radius-2xl);margin-bottom:20px;box-shadow:var(--p-shadow-sm);overflow:hidden;transition:box-shadow var(--p-transition)}
    .p-card-head{padding:14px 22px;border-bottom:1px solid var(--p-border);display:flex;justify-content:space-between;align-items:center;gap:12px}
    .p-card-title{font-size:14px;font-weight:600;color:var(--p-text-heading);margin:0;display:flex;align-items:center;gap:8px;white-space:nowrap}
    .p-card-title i{font-size:16px;flex-shrink:0}
    .p-card-extra{display:flex;gap:8px;align-items:center;flex-shrink:0}
    .p-card-body{padding:20px 22px}
    .p-card-body.pad-sm{padding:14px 16px}
    .p-card-body.pad-xs{padding:0}

    /* ===== Welcome Hero ===== */
    .welcome-hero{position:relative;border-radius:var(--p-radius-2xl);padding:32px 36px;margin-bottom:24px;overflow:hidden;color:#fff;background:linear-gradient(135deg,#3b82f6,#2563eb);box-shadow:0 8px 32px rgba(59,130,246,.25)}
    [data-bs-theme="dark"] .welcome-hero{background:linear-gradient(135deg,#1e293b,#1e3a5f);box-shadow:0 8px 32px rgba(59,130,246,.15)}
    .welcome-hero::before{content:'';position:absolute;top:-50%;right:-8%;width:400px;height:400px;background:radial-gradient(circle,rgba(255,255,255,.12) 0%,transparent 70%);border-radius:50%}
    .welcome-hero::after{content:'';position:absolute;bottom:-30%;left:-5%;width:300px;height:300px;background:radial-gradient(circle,rgba(255,255,255,.06) 0%,transparent 70%);border-radius:50%}
    [data-bs-theme="dark"] .welcome-hero::before{background:radial-gradient(circle,rgba(59,130,246,.1) 0%,transparent 70%)}
    [data-bs-theme="dark"] .welcome-hero::after{background:radial-gradient(circle,rgba(59,130,246,.05) 0%,transparent 70%)}
    .welcome-inner{position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px}
    .welcome-left{display:flex;align-items:center;gap:16px}
    .welcome-avatar{width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;flex-shrink:0;backdrop-filter:blur(10px);border:2px solid rgba(255,255,255,.25)}
    .welcome-greeting{font-size:22px;font-weight:700;margin:0 0 2px;letter-spacing:-.2px}
    .welcome-meta{font-size:13px;opacity:.8;margin:0;font-weight:400}
    .welcome-right{display:flex;align-items:center;gap:10px}
    .welcome-hero .btn-publish{background:rgba(255,255,255,.95);border:none;color:#4f46e5;font-weight:600;padding:8px 20px;border-radius:var(--p-radius-md);font-size:13px;transition:all var(--p-transition);font-family:var(--p-font);display:inline-flex;align-items:center;gap:6px}
    .welcome-hero .btn-publish:hover{background:#fff;transform:translateY(-1px);box-shadow:0 4px 16px rgba(0,0,0,.18)}
    [data-bs-theme="dark"] .welcome-hero .btn-publish{background:rgba(255,255,255,.08);color:#93a3f0;border:1px solid rgba(255,255,255,.1)}
    [data-bs-theme="dark"] .welcome-hero .btn-publish:hover{background:rgba(255,255,255,.14);color:#c7d2fe}
    .btn-refresh{width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.18);border-radius:var(--p-radius-md);color:#fff;cursor:pointer;font-size:16px;transition:all var(--p-transition)}
    .btn-refresh:hover{background:rgba(255,255,255,.22)}
    .btn-refresh.spinning i{animation:spin .6s linear}
    [data-bs-theme="dark"] .btn-refresh{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.08)}
    [data-bs-theme="dark"] .btn-refresh:hover{background:rgba(255,255,255,.12)}
    .auto-toggle{display:flex;align-items:center;gap:5px;font-size:11px;opacity:.65;cursor:pointer;user-select:none;white-space:nowrap;font-weight:500;transition:opacity var(--p-transition)}
    .auto-toggle:hover{opacity:1}
    .auto-toggle .dot{width:8px;height:8px;border-radius:50%;background:#10b981;box-shadow:0 0 6px rgba(16,185,129,.4);transition:all var(--p-transition)}
    .auto-toggle.off .dot{background:rgba(255,255,255,.25);box-shadow:none}

    /* ===== Stat Cards ===== */
    .stat-row{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin-bottom:24px}
    .stat-card{background:var(--p-bg-card);border:1px solid var(--p-border);border-radius:var(--p-radius-xl);padding:18px 20px;display:flex;align-items:center;gap:14px;transition:all var(--p-transition);position:relative;overflow:hidden;box-shadow:var(--p-shadow-sm);cursor:default}
    .stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.07);border-color:var(--p-primary-border)}
    [data-bs-theme="dark"] .stat-card:hover{box-shadow:0 8px 24px rgba(0,0,0,.25)}
    .stat-card::after{content:'';position:absolute;top:0;left:0;width:3px;height:100%;border-radius:3px 0 0 3px;transition:all var(--p-transition)}
    .stat-card:hover::after{width:4px}
    .stat-card.accent-blue::after{background:var(--p-primary)}
    .stat-card.accent-green::after{background:var(--p-success)}
    .stat-card.accent-purple::after{background:#722ed1}
    .stat-card.accent-orange::after{background:#f59e0b}
    .stat-card.accent-cyan::after{background:#08979c}
    .stat-card.accent-red::after{background:#ef4444}
    .stat-card.pulse .stat-number{animation:countPulse .35s ease-out}
    .stat-icon{width:44px;height:44px;border-radius:var(--p-radius-lg);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;transition:all var(--p-transition)}
    .stat-card:hover .stat-icon{transform:scale(1.1)}
    .stat-icon.blue{background:#eff6ff;color:#3b82f6}
    .stat-icon.green{background:#ecfdf5;color:#10b981}
    .stat-icon.orange{background:#fffbeb;color:#f59e0b}
    .stat-icon.purple{background:#f5f3ff;color:#7c3aed}
    .stat-icon.cyan{background:#e6fafb;color:#08979c}
    .stat-icon.red{background:#fef2f2;color:#ef4444}
    [data-bs-theme="dark"] .stat-icon.blue{background:rgba(59,130,246,.15);color:#60a5fa}
    [data-bs-theme="dark"] .stat-icon.green{background:rgba(16,185,129,.15);color:#34d399}
    [data-bs-theme="dark"] .stat-icon.orange{background:rgba(245,158,11,.15);color:#fbbf24}
    [data-bs-theme="dark"] .stat-icon.purple{background:rgba(124,58,237,.15);color:#a78bfa}
    [data-bs-theme="dark"] .stat-icon.cyan{background:rgba(8,151,156,.15);color:#22d3ee}
    [data-bs-theme="dark"] .stat-icon.red{background:rgba(239,68,68,.15);color:#f87171}
    .stat-number{font-size:26px;font-weight:700;color:var(--p-text-heading);line-height:1.1;letter-spacing:-.4px}
    .stat-label{font-size:12px;color:var(--p-text-secondary);margin-top:2px;font-weight:500}
    .stat-sub{font-size:11px;color:var(--p-text-tertiary);margin-top:4px}
    .stat-sub .up{color:var(--p-success);font-weight:600}
    .stat-sub .warn{color:var(--p-warning);font-weight:600}

    /* ===== Quick Actions ===== */
    .quick-btn{display:flex;flex-direction:column;align-items:center;gap:6px;padding:16px 6px 12px;background:var(--p-bg-card);border:1px solid var(--p-border);border-radius:var(--p-radius-lg);cursor:pointer;transition:all var(--p-transition);width:100%;font-family:var(--p-font)}
    .quick-btn:hover{border-color:var(--p-primary-border);background:var(--p-primary-bg);transform:translateY(-2px);box-shadow:0 6px 20px rgba(59,130,246,.1)}
    .quick-icon{width:40px;height:40px;border-radius:var(--p-radius-lg);display:flex;align-items:center;justify-content:center;font-size:18px;background:var(--p-primary-bg);color:var(--p-primary);transition:all var(--p-transition)}
    .quick-btn:hover .quick-icon{background:var(--p-primary);color:#fff;box-shadow:0 4px 12px rgba(59,130,246,.3)}
    .quick-btn span{font-size:11px;color:var(--p-text);font-weight:500}

    /* ===== Chart ===== */
    .chart-wrap{position:relative;min-height:280px}
    .chart-canvas{width:100%;height:280px;cursor:crosshair;display:block}
    .chart-tooltip{position:absolute;pointer-events:none;background:rgba(15,23,42,.92);color:#fff;padding:6px 14px;border-radius:var(--p-radius-sm);font-size:12px;font-weight:500;white-space:nowrap;opacity:0;transform:translate(-50%,-130%);transition:opacity .15s;z-index:10;font-family:var(--p-font);backdrop-filter:blur(6px)}
    .chart-tooltip.show{opacity:1}
    .chart-tooltip::after{content:'';position:absolute;bottom:-5px;left:50%;transform:translateX(-50%);width:0;height:0;border-left:5px solid transparent;border-right:5px solid transparent;border-top:5px solid rgba(15,23,42,.92)}
    [data-bs-theme="dark"] .chart-tooltip{background:rgba(226,232,240,.95);color:#0f172a}
    [data-bs-theme="dark"] .chart-tooltip::after{border-top-color:rgba(226,232,240,.95)}

    /* ===== System Info ===== */
    .sys-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .sys-item{display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--p-bg-hover);border-radius:var(--p-radius-md);transition:all var(--p-transition)}
    .sys-item:hover{background:var(--p-primary-bg)}
    .sys-icon{width:34px;height:34px;border-radius:var(--p-radius-md);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;background:#ecfdf5;color:#10b981}
    [data-bs-theme="dark"] .sys-icon{background:rgba(0,185,107,.12);color:#34d399}
    .sys-name{font-size:11px;color:var(--p-text-tertiary);line-height:1.2}
    .sys-value{font-size:13px;font-weight:600;color:var(--p-text-heading);line-height:1.3}

    /* ===== Pending Items ===== */
    .pending-item{display:flex;align-items:center;gap:12px;padding:12px 14px;background:var(--p-bg-hover);border-radius:var(--p-radius-md);margin-bottom:8px;transition:all var(--p-transition);cursor:pointer;border:1px solid transparent}
    .pending-item:hover{background:var(--p-primary-bg);border-color:var(--p-primary-border);transform:translateX(3px)}
    .pending-item:last-child{margin-bottom:0}
    .pending-icon{width:34px;height:34px;border-radius:var(--p-radius-md);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
    .pending-icon.orange{background:#fffbeb;color:#f59e0b}
    .pending-icon.red{background:#fef2f2;color:#ef4444}
    .pending-icon.blue{background:#eff6ff;color:#3b82f6}
    [data-bs-theme="dark"] .pending-icon.orange{background:rgba(245,158,11,.12);color:#fbbf24}
    [data-bs-theme="dark"] .pending-icon.red{background:rgba(239,68,68,.12);color:#f87171}
    [data-bs-theme="dark"] .pending-icon.blue{background:rgba(59,130,246,.12);color:#60a5fa}
    .pending-text{flex:1;font-size:13px;color:var(--p-text);font-weight:500}
    .pending-badge{min-width:24px;height:24px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;padding:0 7px}
    .pending-badge.orange{background:#fffbeb;color:#f59e0b}
    .pending-badge.red{background:#fef2f2;color:#ef4444}
    .pending-badge.blue{background:#eff6ff;color:#3b82f6}
    [data-bs-theme="dark"] .pending-badge.orange{background:rgba(245,158,11,.15);color:#fbbf24}
    [data-bs-theme="dark"] .pending-badge.red{background:rgba(239,68,68,.15);color:#f87171}
    [data-bs-theme="dark"] .pending-badge.blue{background:rgba(59,130,246,.15);color:#60a5fa}

    /* ===== Log ===== */
    .log-item{display:flex;gap:12px;padding:12px 16px;border-bottom:1px solid var(--p-border-light);transition:background var(--p-transition);align-items:flex-start}
    .log-item:hover{background:var(--p-bg-hover)}
    .log-item:last-child{border-bottom:none}
    .log-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#60a5fa);display:flex;align-items:center;justify-content:center;font-size:13px;color:#fff;font-weight:700;flex-shrink:0}
    [data-bs-theme="dark"] .log-avatar{background:linear-gradient(135deg,#60a5fa,#3b82f6)}
    .log-text{font-size:13px;color:var(--p-text);line-height:1.5}
    .log-text strong{color:var(--p-text-heading);font-weight:600}
    .log-time{font-size:11.5px;color:var(--p-text-tertiary);margin-top:2px}
    .log-skeleton{display:flex;gap:12px;padding:12px 16px;align-items:center;border-bottom:1px solid var(--p-border-light)}

    /* ===== Latest Table ===== */
    .latest-table{margin:0}
    .latest-table thead th{font-size:12px;font-weight:600;color:var(--p-text-secondary);border-bottom:1px solid var(--p-border);background:var(--p-bg-hover);padding:10px 14px;white-space:nowrap}
    .latest-table tbody td{font-size:13px;vertical-align:middle;padding:11px 14px;border-bottom:1px solid var(--p-border-light)}
    .latest-table tbody tr:last-child td{border-bottom:none}
    .latest-table tbody tr:hover{background:var(--p-primary-bg)}

    /* ===== Tags ===== */
    .ant-tag{display:inline-flex;align-items:center;padding:2px 10px;border-radius:4px;font-size:11.5px;font-weight:500;line-height:1.4}
    .ant-tag-default{background:var(--p-bg-hover);color:var(--p-text-secondary)}
    .ant-tag-success{background:#ecfdf5;color:#10b981}
    .ant-tag-warning{background:#fffbeb;color:#d97706}
    .ant-tag-blue{background:var(--p-primary-bg);color:var(--p-primary)}
    [data-bs-theme="dark"] .ant-tag-success{background:rgba(16,185,129,.15);color:#34d399}
    [data-bs-theme="dark"] .ant-tag-warning{background:rgba(245,158,11,.15);color:#fbbf24}

    /* ===== Error/Retry ===== */
    .error-retry{text-align:center;padding:20px;color:var(--p-text-tertiary);font-size:13px}
    .error-retry .btn-retry{display:inline-flex;align-items:center;gap:5px;margin-top:8px;padding:5px 16px;font-size:12px;border:1px solid var(--p-border);border-radius:var(--p-radius-sm);background:var(--p-bg-card);color:var(--p-text-secondary);cursor:pointer;transition:all var(--p-transition);font-family:var(--p-font);font-weight:500}
    .error-retry .btn-retry:hover{border-color:var(--p-primary);color:var(--p-primary);background:var(--p-primary-bg)}

    /* ===== Buttons ===== */
    .btn-primary{background:var(--p-primary);border-color:var(--p-primary);border-radius:var(--p-radius-sm);font-weight:500;padding:7px 18px;font-size:13px;font-family:var(--p-font);transition:all var(--p-transition)}
    .btn-primary:hover{background:var(--p-primary-hover);border-color:var(--p-primary-hover);box-shadow:0 2px 8px rgba(59,130,246,.25)}
    .btn-sm{padding:4px 12px;font-size:12px}
    .btn-default{background:var(--p-bg-card);color:var(--p-text-secondary);border:1px solid var(--p-border);border-radius:var(--p-radius-sm);font-weight:500;padding:6px 16px;font-size:13px;font-family:var(--p-font);transition:all var(--p-transition)}
    .btn-default:hover{background:var(--p-bg-hover);border-color:var(--p-primary);color:var(--p-primary)}

    /* ===== Responsive ===== */
    @media(max-width:1399px){.stat-row{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:1199px){.stat-number{font-size:24px}.stat-icon{width:40px;height:40px;font-size:18px}}
    @media(max-width:991px){.dashboard-container{padding:14px 16px}.welcome-hero{padding:24px 28px}.welcome-greeting{font-size:18px}.stat-row{grid-template-columns:repeat(2,1fr);gap:10px}.stat-card{padding:14px 16px;gap:10px}.stat-number{font-size:22px}.chart-canvas{height:240px}.chart-wrap{min-height:240px}}
    @media(max-width:767px){.p-card-head{padding:12px 16px}.p-card-body{padding:16px}.p-card-body.pad-sm{padding:12px}.sys-grid{grid-template-columns:1fr}.stat-row{grid-template-columns:repeat(2,1fr);gap:8px}.stat-card{padding:12px 14px}.stat-icon{width:36px;height:36px;font-size:16px;border-radius:var(--p-radius-md)}.stat-number{font-size:20px}.stat-label{font-size:11px}.log-item{padding:10px 12px}}
    @media(max-width:575px){.welcome-inner{flex-direction:column;align-items:flex-start}.welcome-right{width:100%;justify-content:flex-start}.stat-row{grid-template-columns:1fr 1fr;gap:8px}.quick-btn{padding:14px 4px 10px}.quick-icon{width:34px;height:34px;font-size:15px}}
</style>

</head>
<body>
    

<div class="dashboard-container">

<!-- 欢迎横幅 -->
<div class="welcome-hero">
    <div class="welcome-inner">
        <div class="welcome-left">
            <div class="welcome-avatar" id="welcomeAvatar"></div>
            <div>
                <h2 class="welcome-greeting" id="welcomeTitle" data-i18n="dashboard.welcome">欢迎使用内容管理系统</h2>
                <p class="welcome-meta" id="welcomeSub" data-i18n="dashboard.loading">加载中...</p>
            </div>
        </div>
        <div class="welcome-right">
            <button class="btn-publish" onclick="parent.goPage('/admin/article/index','发布内容',this)">
                <i class="bi bi-plus-lg"></i> <span data-i18n="dashboard.quick_publish">快速发布</span>
            </button>
            <button class="btn-refresh" id="btnRefresh" onclick="refreshDashboard()" title="刷新数据">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
            <div class="auto-toggle" id="autoRefreshToggle" onclick="toggleAutoRefresh()" title="自动刷新">
                <span class="dot"></span>
                <span data-i18n="dashboard.auto_refresh">自动刷新</span>
            </div>
        </div>
    </div>
</div>

<!-- 统计卡片行 -->
<div class="stat-row" id="statsRow">
    <div class="stat-card accent-blue">
        <div class="stat-icon blue"><i class="bi bi-file-earmark-text"></i></div>
        <div style="flex:1">
            <div class="stat-number" id="statArticles">-</div>
            <div class="stat-label" data-i18n="dashboard.total_articles">内容总数</div>
            <div class="stat-sub"><span class="up" id="statToday">0</span> <span data-i18n="dashboard.today_new">今日新增</span></div>
        </div>
    </div>
    <div class="stat-card accent-green">
        <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
        <div style="flex:1">
            <div class="stat-number" id="statPublished">-</div>
            <div class="stat-label" data-i18n="dashboard.published">已发布</div>
            <div class="stat-sub"><span class="warn" id="statDrafts">0</span> <span data-i18n="dashboard.draft">草稿</span></div>
        </div>
    </div>
    <div class="stat-card accent-purple">
        <div class="stat-icon purple"><i class="bi bi-diagram-2"></i></div>
        <div style="flex:1">
            <div class="stat-number" id="statCategories">-</div>
            <div class="stat-label" data-i18n="dashboard.categories">栏目</div>
            <div class="stat-sub"><span id="statModels">-</span> <span data-i18n="dashboard.models">个模型</span></div>
        </div>
    </div>
    <div class="stat-card accent-orange">
        <div class="stat-icon orange"><i class="bi bi-chat-dots"></i></div>
        <div style="flex:1">
            <div class="stat-number" id="statComments">-</div>
            <div class="stat-label" data-i18n="dashboard.comments">评论</div>
            <div class="stat-sub"><span class="warn" id="statPendingComments">0</span> <span data-i18n="dashboard.pending_review">待审核</span></div>
        </div>
    </div>
    <div class="stat-card accent-cyan">
        <div class="stat-icon cyan"><i class="bi bi-paperclip"></i></div>
        <div style="flex:1">
            <div class="stat-number" id="statAttachments">-</div>
            <div class="stat-label" data-i18n="dashboard.attachments">附件</div>
        </div>
    </div>
    <div class="stat-card accent-red">
        <div class="stat-icon red"><i class="bi bi-people"></i></div>
        <div style="flex:1">
            <div class="stat-number" id="statAdmins">-</div>
            <div class="stat-label" data-i18n="dashboard.admins">管理员</div>
            <div class="stat-sub"><span class="up" id="statOnline">0</span> <span data-i18n="dashboard.online">在线</span></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- 左栏 -->
    <div class="col-lg-8">

        <!-- 快捷操作 -->
        <div class="p-card">
            <div class="p-card-head">
                <h5 class="p-card-title"><i class="bi bi-lightning-charge-fill" style="color:var(--p-warning)"></i><span data-i18n="dashboard.quick_actions">快捷操作</span></h5>
            </div>
            <div class="p-card-body pad-sm">
                <div class="row g-2 g-md-3">
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <button class="quick-btn" onclick="parent.goPage('/admin/article/index','内容管理',this)">
                            <div class="quick-icon"><i class="bi bi-file-earmark-plus"></i></div>
                            <span data-i18n="dashboard.publish_content">发布内容</span>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <button class="quick-btn" onclick="parent.goPage('/admin/category','栏目管理',this)">
                            <div class="quick-icon"><i class="bi bi-folder2-open"></i></div>
                            <span data-i18n="dashboard.category_manage">栏目管理</span>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <button class="quick-btn" onclick="parent.goPage('/admin/model','模型管理',this)">
                            <div class="quick-icon"><i class="bi bi-boxes"></i></div>
                            <span data-i18n="dashboard.model_manage">模型管理</span>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <button class="quick-btn" onclick="parent.goPage('/admin/attachment','附件管理',this)">
                            <div class="quick-icon"><i class="bi bi-paperclip"></i></div>
                            <span data-i18n="dashboard.attachment_manage">附件管理</span>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <button class="quick-btn" onclick="parent.goPage('/admin/admin','人员管理',this)">
                            <div class="quick-icon"><i class="bi bi-person-plus"></i></div>
                            <span data-i18n="dashboard.staff_manage">人员管理</span>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <button class="quick-btn" onclick="parent.goPage('/admin/config','系统设置',this)">
                            <div class="quick-icon"><i class="bi bi-gear"></i></div>
                            <span data-i18n="dashboard.system_settings">系统设置</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 内容趋势 -->
        <div class="p-card" id="trendCard">
            <div class="p-card-head">
                <h5 class="p-card-title"><i class="bi bi-graph-up" style="color:var(--p-primary)"></i><span data-i18n="dashboard.content_trend">内容趋势</span></h5>
                <div class="p-card-extra">
                    <span class="text-muted" style="font-size:12px" data-i18n="dashboard.last_7_days">近7天</span>
                </div>
            </div>
            <div class="p-card-body pad-sm chart-wrap">
                <div class="chart-tooltip" id="chartTooltip"></div>
                <canvas id="trendChart" class="chart-canvas"></canvas>
                <div id="trendSkeleton" class="d-flex align-items-center justify-content-center" style="height:260px">
                    <div class="skeleton" style="width:92%;height:200px;border-radius:6px"></div>
                </div>
            </div>
        </div>

        <!-- 最新内容 -->
        <div class="p-card" id="latestCard">
            <div class="p-card-head">
                <h5 class="p-card-title"><i class="bi bi-journal-text" style="color:var(--p-primary)"></i><span data-i18n="dashboard.latest_content">最新内容</span></h5>
                <div class="p-card-extra">
                    <button class="btn btn-primary btn-sm" onclick="parent.goPage('/admin/article/index','内容管理',this)" data-i18n="dashboard.view_all">查看全部</button>
                </div>
            </div>
            <div class="p-card-body pad-xs">
                <table class="table table-hover latest-table">
                    <thead>
                        <tr>
                            <th data-i18n="article.title">标题</th>
                            <th style="width:100px" data-i18n="article.category">栏目</th>
                            <th style="width:80px" data-i18n="article.author">作者</th>
                            <th style="width:140px" data-i18n="article.publish_time">发布时间</th>
                            <th style="width:80px" data-i18n="article.status">状态</th>
                        </tr>
                    </thead>
                    <tbody id="latestList">
                        <tr id="latestSkeleton"><td colspan="5">
                            <div class="skeleton skeleton-text" style="width:85%"></div>
                            <div class="skeleton skeleton-text" style="width:75%"></div>
                            <div class="skeleton skeleton-text" style="width:60%"></div>
                            <div class="skeleton skeleton-text" style="width:80%"></div>
                            <div class="skeleton skeleton-text" style="width:55%"></div>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 右栏 -->
    <div class="col-lg-4">

        <!-- 系统信息 -->
        <div class="p-card" id="sysCard">
            <div class="p-card-head">
                <h5 class="p-card-title"><i class="bi bi-cpu" style="color:var(--p-primary)"></i><span data-i18n="dashboard.system_info">系统信息</span></h5>
            </div>
            <div class="p-card-body pad-sm" id="sysBody">
                <div id="sysSkeleton">
                    <div class="sys-grid">
                        <div class="sys-item"><div class="skeleton skeleton-icon"></div><div style="flex:1"><div class="skeleton skeleton-text-sm" style="width:80px"></div><div class="skeleton skeleton-text" style="width:120px"></div></div></div>
                        <div class="sys-item"><div class="skeleton skeleton-icon"></div><div style="flex:1"><div class="skeleton skeleton-text-sm" style="width:80px"></div><div class="skeleton skeleton-text" style="width:120px"></div></div></div>
                        <div class="sys-item"><div class="skeleton skeleton-icon"></div><div style="flex:1"><div class="skeleton skeleton-text-sm" style="width:80px"></div><div class="skeleton skeleton-text" style="width:120px"></div></div></div>
                        <div class="sys-item"><div class="skeleton skeleton-icon"></div><div style="flex:1"><div class="skeleton skeleton-text-sm" style="width:80px"></div><div class="skeleton skeleton-text" style="width:120px"></div></div></div>
                        <div class="sys-item"><div class="skeleton skeleton-icon"></div><div style="flex:1"><div class="skeleton skeleton-text-sm" style="width:80px"></div><div class="skeleton skeleton-text" style="width:120px"></div></div></div>
                    </div>
                </div>
                <div id="sysContent" style="display:none">
                    <div class="sys-grid">
                        <div class="sys-item">
                            <div class="sys-icon"><i class="bi bi-code-slash"></i></div>
                            <div>
                                <div class="sys-name" data-i18n="dashboard.php_version">PHP 版本</div>
                                <div class="sys-value" id="phpVersion">-</div>
                            </div>
                        </div>
                        <div class="sys-item">
                            <div class="sys-icon"><i class="bi bi-database"></i></div>
                            <div>
                                <div class="sys-name" data-i18n="dashboard.database">数据库</div>
                                <div class="sys-value" id="dbVersion">-</div>
                            </div>
                        </div>
                        <div class="sys-item">
                            <div class="sys-icon"><i class="bi bi-box"></i></div>
                            <div>
                                <div class="sys-name" data-i18n="dashboard.framework">框架</div>
                                <div class="sys-value" id="tpVersion">-</div>
                            </div>
                        </div>
                        <div class="sys-item">
                            <div class="sys-icon"><i class="bi bi-hdd"></i></div>
                            <div>
                                <div class="sys-name" data-i18n="dashboard.os">操作系统</div>
                                <div class="sys-value" id="osInfo">-</div>
                            </div>
                        </div>
                        <div class="sys-item">
                            <div class="sys-icon"><i class="bi bi-clock"></i></div>
                            <div>
                                <div class="sys-name" data-i18n="dashboard.server_time">服务器时间</div>
                                <div class="sys-value" id="serverTime">-</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                        <span style="font-size:13px;color:var(--p-text-secondary)" data-i18n="dashboard.system_version">系统版本</span>
                        <span class="ant-tag ant-tag-blue">EduAdmin v1.0.0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 待处理事项 -->
        <div class="p-card" id="pendingCard">
            <div class="p-card-head">
                <h5 class="p-card-title"><i class="bi bi-bell" style="color:var(--p-warning)"></i><span data-i18n="dashboard.pending">待处理</span></h5>
                <div class="p-card-extra">
                    <span class="badge bg-danger" id="pendingTotal" style="display:none">0</span>
                </div>
            </div>
            <div class="p-card-body pad-sm">
                <div id="pendingList">
                    <div class="pending-item" style="cursor:default">
                        <div class="skeleton" style="width:34px;height:34px;border-radius:8px;flex-shrink:0"></div>
                        <div class="skeleton skeleton-text" style="width:70px"></div>
                        <div class="skeleton" style="width:24px;height:24px;border-radius:12px"></div>
                    </div>
                    <div class="pending-item" style="cursor:default">
                        <div class="skeleton" style="width:34px;height:34px;border-radius:8px;flex-shrink:0"></div>
                        <div class="skeleton skeleton-text" style="width:70px"></div>
                        <div class="skeleton" style="width:24px;height:24px;border-radius:12px"></div>
                    </div>
                    <div class="pending-item" style="cursor:default">
                        <div class="skeleton" style="width:34px;height:34px;border-radius:8px;flex-shrink:0"></div>
                        <div class="skeleton skeleton-text" style="width:85px"></div>
                        <div class="skeleton" style="width:24px;height:24px;border-radius:12px"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 操作日志 -->
        <div class="p-card" id="logCard">
            <div class="p-card-head">
                <h5 class="p-card-title"><i class="bi bi-clock-history" style="color:var(--p-primary)"></i><span data-i18n="dashboard.operation_log">操作日志</span></h5>
                <div class="p-card-extra">
                    <button class="btn btn-default btn-sm" onclick="parent.goPage('/admin/log','日志管理',this)" data-i18n="dashboard.view_all">查看全部</button>
                </div>
            </div>
            <div class="p-card-body pad-xs">
                <div id="recentLogs">
                    <div class="log-skeleton"><div class="skeleton skeleton-avatar"></div><div style="flex:1"><div class="skeleton skeleton-text" style="width:60%"></div><div class="skeleton skeleton-text-sm" style="width:30%"></div></div></div>
                    <div class="log-skeleton"><div class="skeleton skeleton-avatar"></div><div style="flex:1"><div class="skeleton skeleton-text" style="width:55%"></div><div class="skeleton skeleton-text-sm" style="width:25%"></div></div></div>
                    <div class="log-skeleton"><div class="skeleton skeleton-avatar"></div><div style="flex:1"><div class="skeleton skeleton-text" style="width:65%"></div><div class="skeleton skeleton-text-sm" style="width:35%"></div></div></div>
                    <div class="log-skeleton"><div class="skeleton skeleton-avatar"></div><div style="flex:1"><div class="skeleton skeleton-text" style="width:50%"></div><div class="skeleton skeleton-text-sm" style="width:28%"></div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

</div><!-- /dashboard-container -->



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
// ========== 工具函数 ==========

function api(url) {
    return adminFetch(url).then(function(res) {
        if (res && res.code === 200) return res.data;
        console.warn('API 请求失败:', url, res);
        return null;
    }).catch(function(e) {
        console.error('API 网络错误:', url, e);
        return null;
    });
}

// 数字滚动动画
function animateCounter(el, target, duration) {
    if (!el) return;
    duration = duration || 600;
    var start = parseInt(el.textContent) || 0;
    if (start === target) { el.textContent = target; return; }
    var startTime = null;
    function step(timestamp) {
        if (!startTime) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        // easeOutCubic
        var eased = 1 - Math.pow(1 - progress, 3);
        var current = Math.round(start + (target - start) * eased);
        el.textContent = current;
        if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}

// ========== 全局状态 ==========

var chartData = null;          // 缓存图表数据避免 resize 重复请求
var autoRefreshTimer = null;
var autoRefreshOn = false;
var isFirstLoad = true;

// ========== 数据加载 ==========

function initDashboard() {
    // 并行加载所有数据
    Promise.all([
        loadStatsAndPending(),
        loadTrend(),
        loadLatest(),
        loadSystem(),
        loadLogs()
    ]).then(function() {
        isFirstLoad = false;
        updateWelcome();
        loadTranslations();
    });
}

// 统计数据 + 待处理（合并为一次请求）
function loadStatsAndPending() {
    return api('/admin/dashboard/stats').then(function(data) {
        if (!data) {
            showStatsError();
            showPendingError();
            return;
        }

        // 更新统计卡片
        var statMap = {
            statArticles: data.articles || 0,
            statPublished: data.published || 0,
            statDrafts: data.drafts || 0,
            statCategories: data.categories || 0,
            statModels: data.models || 0,
            statComments: data.comments || 0,
            statPendingComments: data.pending_comments || 0,
            statAttachments: data.attachments || 0,
            statAdmins: data.admins || 0,
            statOnline: data.online || 0,
            statToday: data.today_articles || 0
        };

        Object.keys(statMap).forEach(function(id) {
            animateCounter(document.getElementById(id), statMap[id]);
            // 脉冲动画
            var card = document.getElementById(id).closest('.stat-card');
            if (card && !isFirstLoad) { card.classList.add('pulse'); setTimeout(function() { card.classList.remove('pulse'); }, 400); }
        });

        // 更新待处理
        updatePending(data.drafts || 0, data.pending_comments || 0, data.online || 0);
    });
}

function showStatsError() {
    // 统计卡片加载失败时显示重试
    var ids = ['statArticles','statPublished','statDrafts','statCategories','statModels','statComments','statPendingComments','statAttachments','statAdmins','statOnline','statToday'];
    ids.forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.textContent = '!';
    });
}

// 趋势图
function loadTrend() {
    console.log('[Trend] 开始加载趋势数据...');
    return api('/admin/dashboard/trend').then(function(data) {
        console.log('[Trend] API 返回:', data);
        var skeleton = document.getElementById('trendSkeleton');
        if (skeleton) skeleton.style.display = 'none';
        
        if (!data) {
            console.warn('[Trend] 数据为空，绘制空状态图');
            drawEmptyChart();
            return;
        }
        
        // 验证数据格式
        if (!data.dates || !data.counts || !Array.isArray(data.dates) || !Array.isArray(data.counts)) {
            console.error('[Trend] 数据格式异常:', data);
            drawErrorChart('数据格式错误');
            return;
        }
        
        if (data.dates.length === 0) {
            console.warn('[Trend] 日期数组为空，绘制空状态图');
            drawEmptyChart();
            return;
        }
        
        chartData = data;
        var sum = data.counts.reduce(function(a, b) { return a + b; }, 0);
        console.log('[Trend] 绘制趋势图: ' + data.dates.length + ' 天, 总计 ' + sum + ' 条');
        drawChart(data.dates, data.counts);
    }).catch(function(e) {
        console.error('[Trend] 加载异常:', e);
        var skeleton = document.getElementById('trendSkeleton');
        if (skeleton) skeleton.style.display = 'none';
        drawErrorChart('加载失败: ' + (e.message || '网络错误'));
    });
}

// 最新内容
function loadLatest() {
    return api('/admin/dashboard/latest?limit=5').then(function(data) {
        var skeleton = document.getElementById('latestSkeleton');
        if (skeleton) skeleton.style.display = 'none';

        var tbody = document.getElementById('latestList');
        if (!data) {
            tbody.innerHTML = '<tr><td colspan="5"><div class="error-retry">加载失败 <button class="btn-retry" onclick="loadLatest()"><i class="bi bi-arrow-repeat"></i> 重试</button></div></td></tr>';
            return;
        }

        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4" data-i18n="common.no_data">暂无内容</td></tr>';
            return;
        }

        var html = '';
        for (var i = 0; i < data.length; i++) {
            var item = data[i];
            var badge = item.status === 2
                ? '<span class="ant-tag ant-tag-success">已发布</span>'
                : (item.status === 1 ? '<span class="ant-tag ant-tag-warning">待审核</span>' : '<span class="ant-tag ant-tag-default">草稿</span>');
            var title = escHtml(item.title || '无标题');
            var catName = escHtml(item.channel_name || '未分类');
            var author = escHtml(item.author_name || item.author || '-');
            var time = item.create_time ? item.create_time.substring(0, 16) : '-';

            html += '<tr class="data-loaded" style="animation-delay:' + (i * 0.05) + 's">'
                + '<td><i class="bi bi-file-earmark-text text-muted me-2"></i>' + title + '</td>'
                + '<td><span class="ant-tag ant-tag-default">' + catName + '</span></td>'
                + '<td>' + author + '</td>'
                + '<td>' + time + '</td>'
                + '<td>' + badge + '</td>'
                + '</tr>';
        }
        tbody.innerHTML = html;
    });
}

// 待处理
function updatePending(drafts, comments, online) {
    var container = document.getElementById('pendingList');
    if (!container) return;

    var html = '';
    html += '<div class="pending-item data-loaded" onclick="parent.goPage(\'/admin/article/index\',\'内容管理\',this)">';
    html += '<div class="pending-icon orange"><i class="bi bi-file-earmark"></i></div>';
    html += '<span class="pending-text" data-i18n="dashboard.draft_content">草稿内容</span>';
    html += '<span class="pending-badge orange">' + drafts + '</span></div>';

    html += '<div class="pending-item data-loaded" onclick="parent.goPage(\'/admin/comment\',\'评论管理\',this)">';
    html += '<div class="pending-icon red"><i class="bi bi-chat-dots"></i></div>';
    html += '<span class="pending-text" data-i18n="dashboard.pending_comments">待审评论</span>';
    html += '<span class="pending-badge red">' + comments + '</span></div>';

    html += '<div class="pending-item data-loaded" onclick="parent.goPage(\'/admin/admin\',\'人员管理\',this)">';
    html += '<div class="pending-icon blue"><i class="bi bi-person-check"></i></div>';
    html += '<span class="pending-text" data-i18n="dashboard.online_admins">在线管理员</span>';
    html += '<span class="pending-badge blue">' + online + '</span></div>';

    container.innerHTML = html;

    var total = drafts + comments;
    var badge = document.getElementById('pendingTotal');
    if (badge) {
        badge.textContent = total;
        badge.style.display = total > 0 ? '' : 'none';
    }
}

function showPendingError() {
    var container = document.getElementById('pendingList');
    if (container) {
        container.innerHTML = '<div class="error-retry">加载失败 <button class="btn-retry" onclick="loadStatsAndPending()"><i class="bi bi-arrow-repeat"></i> 重试</button></div>';
    }
}

// 系统信息
function loadSystem() {
    return api('/admin/dashboard/system').then(function(data) {
        var skeleton = document.getElementById('sysSkeleton');
        var content = document.getElementById('sysContent');
        if (!data) {
            if (skeleton) skeleton.innerHTML = '<div class="error-retry">加载失败 <button class="btn-retry" onclick="loadSystem()"><i class="bi bi-arrow-repeat"></i> 重试</button></div>';
            return;
        }
        if (skeleton) skeleton.style.display = 'none';
        if (content) content.style.display = '';

        document.getElementById('phpVersion').textContent = data.php_version || '-';
        document.getElementById('dbVersion').textContent  = 'MySQL ' + (data.db_version || '-');
        document.getElementById('tpVersion').textContent  = 'ThinkPHP ' + (data.thinkphp_version || '-');
        document.getElementById('osInfo').textContent     = data.os || '-';
        document.getElementById('serverTime').textContent = data.server_time || '-';
    });
}

// 操作日志
function loadLogs() {
    return api('/admin/log/list?page=1&limit=8').then(function(data) {
        var container = document.getElementById('recentLogs');
        if (!data) {
            container.innerHTML = '<div class="error-retry">加载失败 <button class="btn-retry" onclick="loadLogs()"><i class="bi bi-arrow-repeat"></i> 重试</button></div>';
            return;
        }

        var logs = data.list || [];
        if (logs.length === 0) {
            container.innerHTML = '<div class="text-center text-muted py-3" data-i18n="common.no_data">暂无日志</div>';
            return;
        }

        var html = '';
        for (var i = 0; i < logs.length; i++) {
            var log = logs[i];
            var name = escHtml(log.admin_name || '管理员');
            var title = escHtml(log.title || '未知操作');
            var time = log.create_time ? log.create_time.substring(0, 16) : '-';

            html += '<div class="log-item data-loaded" style="animation-delay:' + (i * 0.04) + 's">'
                + '<div class="log-avatar">' + name.substring(0, 1) + '</div>'
                + '<div>'
                + '<div class="log-text"><strong>' + name + '</strong> ' + title + '</div>'
                + '<div class="log-time">' + time + '</div>'
                + '</div>'
                + '</div>';
        }
        container.innerHTML = html;
    });
}

// ========== Canvas 趋势图（含 Tooltip） ==========

var _chartPoints = [];      // 存储数据点坐标供 tooltip 使用
var _chartMeta = {};        // 存储图表元数据

function isDarkMode() {
    var theme = document.documentElement.getAttribute('data-bs-theme');
    return theme === 'dark';
}

function drawChart(dates, counts) {
    var canvas = document.getElementById('trendChart');
    if (!canvas || !canvas.getContext) {
        console.warn('[Trend] Canvas 不可用，无法绘制图表');
        return;
    }
    var ctx = canvas.getContext('2d');
    var dpr = window.devicePixelRatio || 1;

    var rect = canvas.getBoundingClientRect();
    if (rect.width < 10 || rect.height < 10) {
        console.warn('[Trend] Canvas 尺寸异常 (w=' + rect.width + ', h=' + rect.height + ')，延迟重试');
        setTimeout(function() { drawChart(dates, counts); }, 300);
        return;
    }
    canvas.width  = rect.width * dpr;
    canvas.height = rect.height * dpr;
    ctx.scale(dpr, dpr);

    var W = rect.width;
    var H = rect.height;
    var padL = 40, padR = 20, padT = 20, padB = 36;
    var cW = W - padL - padR;
    var cH = H - padT - padB;

    ctx.clearRect(0, 0, W, H);

    if (!dates.length) {
        drawEmptyChart();
        return;
    }

    // 暗色模式适配
    var dark = isDarkMode();
    var gridColor = dark ? '#1e293b' : '#f0f0f0';
    var axisColor = dark ? '#64748b' : '#999';
    var lineColor = dark ? '#60a5fa' : '#3b82f6';
    var fillTop = dark ? 'rgba(96,165,250,0.2)' : 'rgba(59,130,246,0.25)';
    var fillBot = dark ? 'rgba(96,165,250,0.02)' : 'rgba(59,130,246,0.02)';

    var maxVal = Math.max.apply(null, counts);
    maxVal = maxVal > 0 ? Math.ceil(maxVal * 1.2) : 5;

    // 背景网格
    ctx.strokeStyle = gridColor;
    ctx.lineWidth = 1;
    var gridLines = 5;
    for (var g = 0; g <= gridLines; g++) {
        var gy = padT + (cH / gridLines) * g;
        ctx.beginPath();
        ctx.moveTo(padL, gy);
        ctx.lineTo(W - padR, gy);
        ctx.stroke();

        var val = Math.round(maxVal - (maxVal / gridLines) * g);
        ctx.fillStyle = axisColor;
        ctx.font = '11px sans-serif';
        ctx.textAlign = 'right';
        ctx.fillText(val, padL - 8, gy + 4);
    }

    // 数据点坐标
    var points = [];
    for (var i = 0; i < dates.length; i++) {
        var x = padL + (cW / (dates.length - 1 || 1)) * i;
        var y = padT + cH - (counts[i] / maxVal) * cH;
        points.push({ x: x, y: y, date: dates[i], count: counts[i] });
    }

    _chartPoints = points;
    _chartMeta = { padL: padL, padR: padR, padT: padT, padB: padB, cW: cW, cH: cH, W: W, H: H };

    // X轴标签
    ctx.fillStyle = axisColor;
    ctx.font = '11px sans-serif';
    ctx.textAlign = 'center';
    for (var i = 0; i < dates.length; i++) {
        ctx.fillText(dates[i], points[i].x, H - padB + 20);
    }

    // 渐变填充
    var gradient = ctx.createLinearGradient(0, padT, 0, padT + cH);
    gradient.addColorStop(0, fillTop);
    gradient.addColorStop(1, fillBot);

    ctx.beginPath();
    ctx.moveTo(points[0].x, padT + cH);
    for (var i = 0; i < points.length; i++) {
        if (i === 0) { ctx.lineTo(points[i].x, points[i].y); }
        else {
            var cpx = (points[i - 1].x + points[i].x) / 2;
            ctx.bezierCurveTo(cpx, points[i - 1].y, cpx, points[i].y, points[i].x, points[i].y);
        }
    }
    ctx.lineTo(points[points.length - 1].x, padT + cH);
    ctx.closePath();
    ctx.fillStyle = gradient;
    ctx.fill();

    // 曲线
    ctx.beginPath();
    for (var i = 0; i < points.length; i++) {
        if (i === 0) { ctx.moveTo(points[i].x, points[i].y); }
        else {
            var cpx = (points[i - 1].x + points[i].x) / 2;
            ctx.bezierCurveTo(cpx, points[i - 1].y, cpx, points[i].y, points[i].x, points[i].y);
        }
    }
    ctx.strokeStyle = lineColor;
    ctx.lineWidth = 2.5;
    ctx.stroke();

    // 数据点
    for (var i = 0; i < points.length; i++) {
        ctx.beginPath();
        ctx.arc(points[i].x, points[i].y, 4, 0, Math.PI * 2);
        ctx.fillStyle = dark ? '#111827' : '#fff';
        ctx.fill();
        ctx.strokeStyle = lineColor;
        ctx.lineWidth = 2;
        ctx.stroke();

        if (counts[i] > 0) {
            ctx.fillStyle = lineColor;
            ctx.font = 'bold 11px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(counts[i], points[i].x, points[i].y - 10);
        }
    }

    // 绑定 tooltip hover
    bindChartTooltip(canvas);
}

function drawEmptyChart() {
    var canvas = document.getElementById('trendChart');
    if (!canvas || !canvas.getContext) {
        console.warn('[Trend] Canvas 不可用，无法绘制空状态');
        return;
    }
    var ctx = canvas.getContext('2d');
    var dpr = window.devicePixelRatio || 1;
    var rect = canvas.getBoundingClientRect();
    if (rect.width < 10 || rect.height < 10) {
        console.warn('[Trend] Canvas 尺寸异常 (w=' + rect.width + ', h=' + rect.height + ')，延迟重试');
        setTimeout(function() { drawEmptyChart(); }, 300);
        return;
    }
    canvas.width  = rect.width * dpr;
    canvas.height = rect.height * dpr;
    ctx.scale(dpr, dpr);
    var dark = isDarkMode();
    ctx.fillStyle = dark ? '#64748b' : '#999';
    ctx.font = '14px ' + getComputedStyle(document.body).fontFamily;
    ctx.textAlign = 'center';
    ctx.fillText('暂无数据', rect.width / 2, rect.height / 2);
    _chartPoints = [];
}

function drawErrorChart(msg) {
    var canvas = document.getElementById('trendChart');
    if (!canvas || !canvas.getContext) {
        console.warn('[Trend] Canvas 不可用，无法绘制错误状态');
        return;
    }
    var ctx = canvas.getContext('2d');
    var dpr = window.devicePixelRatio || 1;
    var rect = canvas.getBoundingClientRect();
    if (rect.width < 10 || rect.height < 10) {
        console.warn('[Trend] Canvas 尺寸异常 (w=' + rect.width + ', h=' + rect.height + ')，延迟重试');
        setTimeout(function() { drawErrorChart(msg); }, 300);
        return;
    }
    canvas.width  = rect.width * dpr;
    canvas.height = rect.height * dpr;
    ctx.scale(dpr, dpr);
    var dark = isDarkMode();
    ctx.fillStyle = dark ? '#f87171' : '#ff4d4f';
    ctx.font = '13px ' + getComputedStyle(document.body).fontFamily;
    ctx.textAlign = 'center';
    ctx.fillText(msg || '加载失败', rect.width / 2, rect.height / 2);
    _chartPoints = [];
}

function bindChartTooltip(canvas) {
    var tooltip = document.getElementById('chartTooltip');
    if (!tooltip) return;

    // 移除旧事件
    var newCanvas = canvas.cloneNode(true);
    canvas.parentNode.replaceChild(newCanvas, canvas);

    newCanvas.addEventListener('mousemove', function(e) {
        if (!_chartPoints.length) return;
        var rect = newCanvas.getBoundingClientRect();
        var mx = e.clientX - rect.left;
        var my = e.clientY - rect.top;

        // 找最近的数据点
        var nearest = null;
        var minDist = Infinity;
        for (var i = 0; i < _chartPoints.length; i++) {
            var dx = mx - _chartPoints[i].x;
            var dy = my - _chartPoints[i].y;
            var dist = Math.sqrt(dx * dx + dy * dy);
            if (dist < minDist) { minDist = dist; nearest = _chartPoints[i]; }
        }

        if (nearest && minDist < 30) {
            tooltip.textContent = nearest.date + '  ' + nearest.count + ' 篇';
            tooltip.style.left = nearest.x + 'px';
            tooltip.style.top = nearest.y + 'px';
            tooltip.classList.add('show');
            newCanvas.style.cursor = 'pointer';
        } else {
            tooltip.classList.remove('show');
            newCanvas.style.cursor = 'crosshair';
        }
    });

    newCanvas.addEventListener('mouseleave', function() {
        tooltip.classList.remove('show');
    });
}

// ========== 欢迎信息 ==========

function updateWelcome() {
    var now = new Date();
    var hour = now.getHours();
    var greeting = '';
    if (hour < 6)       greeting = '夜深了，注意休息';
    else if (hour < 9)  greeting = '早上好';
    else if (hour < 12) greeting = '上午好';
    else if (hour < 14) greeting = '中午好';
    else if (hour < 18) greeting = '下午好';
    else                greeting = '晚上好';

    var nickname = localStorage.getItem('admin_nickname') || '管理员';
    document.getElementById('welcomeTitle').textContent = greeting + '，' + nickname;
    var avatar = document.getElementById('welcomeAvatar');
    if (avatar) avatar.textContent = nickname.substring(0, 1);

    var dateStr = now.toLocaleDateString('zh-CN', { year: 'numeric', month: 'long', day: 'numeric', weekday: 'long' });
    document.getElementById('welcomeSub').textContent = dateStr + ' · 系统运行正常';
}

// ========== 刷新控制 ==========

function refreshDashboard() {
    var btn = document.getElementById('btnRefresh');
    if (btn) btn.classList.add('spinning');

    // 重新加载所有数据
    Promise.all([
        loadStatsAndPending(),
        loadTrend(),
        loadLatest(),
        loadSystem(),
        loadLogs()
    ]).then(function() {
        if (btn) btn.classList.remove('spinning');
        updateWelcome();
    }).catch(function() {
        if (btn) btn.classList.remove('spinning');
    });
}

function toggleAutoRefresh() {
    autoRefreshOn = !autoRefreshOn;
    var toggle = document.getElementById('autoRefreshToggle');

    if (autoRefreshOn) {
        toggle.classList.remove('off');
        // 每60秒自动刷新
        autoRefreshTimer = setInterval(refreshDashboard, 60000);
        if (window.parent && window.parent.showToast) {
            window.parent.showToast('已开启自动刷新（60秒）', 'info', 2000);
        }
    } else {
        toggle.classList.add('off');
        if (autoRefreshTimer) { clearInterval(autoRefreshTimer); autoRefreshTimer = null; }
    }
}

function escHtml(str) {
    if (!str) return '';
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

// ========== 初始化 ==========

document.addEventListener('DOMContentLoaded', function() {
    initDashboard();

    // 窗口大小变化时重绘图表（使用缓存数据避免重复请求）
    var resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (chartData) {
                drawChart(chartData.dates || [], chartData.counts || []);
            }
        }, 300);
    });

    // 页面销毁时清除定时器
    window.addEventListener('beforeunload', function() {
        if (autoRefreshTimer) clearInterval(autoRefreshTimer);
    });

    // 监听父页面的主题变化，重绘图表
    window.addEventListener('message', function(e) {
        if (e.data && e.data.type === 'theme_changed' && chartData) {
            setTimeout(function() {
                drawChart(chartData.dates || [], chartData.counts || []);
            }, 200);
        }
    });
});
</script>

</body>
</html>
