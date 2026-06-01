<?php /*a:2:{s:68:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\admin\index.html";i:1778680936;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>人员管理 - EduAdmin</title>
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

    
</head>
<body>
    
<style>
/* switch label */
#adminStatusLabel { font-size: 13px; }
</style>
<?php 
if (!isset($departments)) $departments = [];
if (!isset($roles)) $roles = [];
 ?>
<!-- 左右分栏布局 -->
<div class="split-layout">
    <!-- ====== 左侧：组织架构树 ====== -->
    <div class="split-panel-left">
        <div class="panel-header">
            <h5 class="panel-title"><i class="bi bi-diagram-3"></i> 组织架构</h5>
            <button class="btn btn-default btn-sm" onclick="expandAllOrg()" title="展开/折叠全部"><i class="bi bi-arrows-expand"></i></button>
        </div>
        <div class="panel-search">
            <input type="text" class="form-control form-control-sm" placeholder="搜索部门..." id="orgSearch" oninput="filterOrgTree()">
        </div>
        <div class="panel-body" id="orgTree">
            <div class="text-center py-4 text-muted">加载中...</div>
        </div>
    </div>

    <!-- ====== 右侧：人员列表 ====== -->
    <div class="split-panel-right">
        <!-- 筛选栏 -->
        <div class="filter-bar">
            <div class="filter-item">
                <span class="filter-label"><i class="bi bi-toggle-on"></i> 状态</span>
                <select class="form-select form-select-sm" id="searchStatus" style="min-width:110px;">
                    <option value="" data-i18n="common.all_status">所有状态</option>
                    <option value="1" data-i18n="common.enabled">启用</option>
                    <option value="0" data-i18n="common.disabled">禁用</option>
                </select>
            </div>
            <div class="filter-item">
                <span class="filter-label"><i class="bi bi-search"></i> 关键词</span>
                <input type="text" class="form-control form-control-sm" data-i18n-placeholder="admin.search_placeholder" placeholder="用户名/昵称..." id="searchKeyword" style="min-width:160px;">
            </div>
            <div class="filter-actions">
                <button class="btn btn-primary btn-sm" onclick="loadData()"><i class="bi bi-search"></i> 查询</button>
                <button class="btn btn-default btn-sm" onclick="resetSearch()"><i class="bi bi-arrow-clockwise"></i> 重置</button>
            </div>
        </div>

        <!-- 人员列表 -->
        <div class="ant-card">
    <div class="ant-card-body" style="padding:0;">
        <!-- 工具栏 -->
        <div class="cl-toolbar">
            <div class="cl-toolbar-left">
                <button class="btn btn-primary btn-sm" onclick="openAddModal()" data-permission="system.admin.add">
                    <i class="bi bi-plus-lg"></i> <span data-i18n="admin.add_admin">新增</span>
                </button>
                <button class="btn btn-outline-danger btn-sm" onclick="batchDelete()" id="btnBatchDel">
                    <i class="bi bi-trash"></i> <span data-i18n="common.batch_delete">批量删除</span>
                </button>
                <span id="batchInfo" class="cl-batch-info">
                    <i class="bi bi-check2-square"></i> 已选择 <strong id="selectedCount">0</strong> 项
                </span>
                <span style="font-size:13px;color:var(--color-text-secondary);margin-left:8px;">
                    <span data-i18n="admin.total_count">人员总数</span> <strong id="totalCount" style="color:var(--color-primary);">0</strong>
                    &nbsp;|&nbsp; <span data-i18n="admin.active_count">已启用</span> <strong id="activeCount" style="color:var(--color-success);">0</strong>
                </span>
            </div>
            <div class="cl-toolbar-right">
                <button class="btn btn-default btn-sm" onclick="loadData()" title="刷新">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
            </div>
        </div>

        <!-- 表格 -->
        <table class="table table-hover cl-table">
            <thead>
                <tr>
                    <th style="width:40px;"><input type="checkbox" id="checkAll" onclick="toggleCheckAll()"></th>
                    <th style="width:56px;" data-i18n="common.id">ID</th>
                    <th data-i18n="admin.username">用户名</th>
                    <th data-i18n="admin.nickname">昵称</th>
                    <th data-i18n="admin.department">部门</th>
                    <th data-i18n="admin.role">角色</th>
                    <th style="width:90px;" data-i18n="admin.login_count">登录次数</th>
                    <th style="width:145px;" data-i18n="admin.last_login">最后登录</th>
                    <th style="width:75px;" data-i18n="common.status">状态</th>
                    <th style="width:190px;" data-i18n="common.actions">操作</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr><td colspan="10" style="text-align:center;padding:60px 20px;"><div style="display:inline-block;width:64px;height:64px;line-height:64px;border-radius:50%;background:var(--color-bg-hover);margin-bottom:12px;"><i class="bi bi-hourglass-split" style="font-size:28px;color:var(--color-text-tertiary);"></i></div><p style="color:var(--color-text-secondary);font-size:14px;margin:0;">加载中...</p></td></tr>
            </tbody>
        </table>

        <!-- 分页 -->
        <div class="cl-pagination" id="pagination"></div>
    </div>
</div>
    </div>
</div>

<!-- 添加/编辑人员弹窗 -->
<div class="modal fade" id="adminModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle" data-i18n="admin.add_admin">添加人员</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <form id="adminForm">
                    <input type="hidden" id="adminId">
                    <!-- 编辑模式下显示的唯一标识信息 -->
                    <div id="editIdentityBar" style="display:none;" class="mb-3">
                        <div class="p-2 rounded d-flex align-items-center gap-3" style="background:var(--color-primary-bg);border:1px solid var(--color-primary-border);">
                            <div>
                                <span class="text-muted" style="font-size:12px;" data-i18n="admin.employee_id">员工ID</span>
                                <div class="fw-bold text-primary" id="displayAdminId" style="font-size:15px;"></div>
                            </div>
                            <div class="vr"></div>
                            <div>
                                <span class="text-muted" style="font-size:12px;" data-i18n="admin.username_unique">用户名（唯一标识）</span>
                                <div class="fw-bold" id="displayUsername" style="font-size:15px;"></div>
                            </div>
                            <div class="ms-auto">
                                <span class="badge bg-info" style="font-size:11px;" data-i18n="common.editing">编辑中</span>
                            </div>
                        </div>
                    </div>
                    <!-- 基本信息区 -->
                    <div class="form-section-title"><i class="bi bi-info-circle"></i> 基本信息</div>
                    <div class="row">
                        <div class="col-md-6 mb-3" id="usernameGroup">
                            <label class="form-label required"><span data-i18n="admin.username">用户名</span></label>
                            <input type="text" class="form-control" id="username" required data-i18n-placeholder="admin.username_placeholder" placeholder="请输入用户名">
                            <div class="form-text" id="usernameHint" data-i18n="admin.username_hint">3-20个字符，创建后不可修改</div>
                        </div>
                        <div class="col-md-6 mb-3" id="passwordGroup">
                            <label class="form-label required" id="pwdLabel"><span data-i18n="admin.password">密码</span></label>
                            <input type="password" class="form-control" id="password" data-i18n-placeholder="admin.password_placeholder" placeholder="请输入密码">
                            <div class="form-text" id="pwdHint" data-i18n="admin.password_hint">密码至少6位</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="admin.nickname">昵称</label>
                            <input type="text" class="form-control" id="nickname" data-i18n-placeholder="admin.nickname_placeholder" placeholder="请输入昵称">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="admin.department">部门</label>
                            <select class="form-select" id="deptId">
                                <option value="" data-i18n="admin.select_dept">请选择部门</option>
                                <?php if(is_array($departments) || $departments instanceof \think\Collection || $departments instanceof \think\Paginator): $i = 0; $__LIST__ = $departments;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$dept): $mod = ($i % 2 );++$i;?>
                                <option value="<?php echo htmlentities((string) $dept['id']); ?>"><?php echo htmlentities((string) $dept['name']); ?></option>
                                <?php endforeach; endif; else: echo "" ;endif; ?>
                            </select>
                        </div>
                    </div>
                    <!-- 联系方式区 -->
                    <div class="form-section-title"><i class="bi bi-envelope"></i> 联系方式</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="admin.email">邮箱</label>
                            <input type="email" class="form-control" id="email" data-i18n-placeholder="admin.email_placeholder" placeholder="请输入邮箱">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="admin.phone">手机号</label>
                            <input type="text" class="form-control" id="phone" data-i18n-placeholder="admin.phone_placeholder" placeholder="请输入手机号">
                        </div>
                    </div>
                    <!-- 权限设置区 -->
                    <div class="form-section-title"><i class="bi bi-shield-check"></i> 权限设置</div>
                    <div class="mb-3">
                        <label class="form-label" data-i18n="admin.role">角色</label>
                        <select class="form-select" id="roleIds" multiple size="4" style="min-height:100px;">
                            <?php if(is_array($roles) || $roles instanceof \think\Collection || $roles instanceof \think\Paginator): $i = 0; $__LIST__ = $roles;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$role): $mod = ($i % 2 );++$i;?>
                            <option value="<?php echo htmlentities((string) $role['id']); ?>"><?php echo htmlentities((string) $role['name']); ?></option>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </select>
                        <div class="form-text" data-i18n="admin.role_hint">按住 Ctrl 可多选</div>
                    </div>
                    <!-- 其他设置区 -->
                    <div class="form-section-title"><i class="bi bi-sliders"></i> 其他设置</div>
                    <div class="mb-3">
                        <label class="form-label" data-i18n="common.status">状态</label>
                        <div class="form-check form-switch" style="padding-top:6px;">
                            <input class="form-check-input" type="checkbox" role="switch" id="adminStatusSwitch" checked onchange="var v=this.checked?'1':'0';document.querySelector('input[name=status][value='+v+']').checked=true;document.getElementById('adminStatusLabel').textContent=this.checked?'启用':'禁用';">
                            <label class="form-check-label" for="adminStatusSwitch" id="adminStatusLabel">启用</label>
                        </div>
                    </div>
                    <!-- 隐藏 radio 用于表单提交 -->
                    <input type="hidden" name="status" value="1" id="adminStatusHidden">
                    <input type="radio" name="status" value="1" checked style="display:none;">
                    <input type="radio" name="status" value="0" style="display:none;">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal" data-i18n="common.cancel">取消</button>
                <button type="button" class="btn btn-primary" onclick="saveAdmin()" data-i18n="common.save">保存</button>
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
    
<script>
var currentPage = 1;
var pageSize = 10;
var selectedIds = [];
var cachedDeptTree   = null;
var selectedDeptId   = '';
var orgExpandState   = {};

// ==================== 组织架构树 ====================

function loadOrgTree() {
    fetch('/admin/department/tree', { headers: authHeaders() })
        .then(function(r) { return r.json(); })
        .then(function(result) {
            if (result.code === 200) {
                cachedDeptTree = result.data || [];
                renderOrgTree();
            }
        }).catch(function() {});
}

function renderOrgTree(filterKeyword) {
    var container = document.getElementById('orgTree');
    if (!cachedDeptTree || cachedDeptTree.length === 0) {
        container.innerHTML = '<div class="text-center py-4 text-muted"><i class="bi bi-diagram-3" style="font-size:28px;display:block;margin-bottom:6px;opacity:.25;"></i>暂无部门</div>';
        return;
    }
    var html = '<div class="org-tree">';
    // 全部人员节点
    html += '<div class="org-tree-node' + (selectedDeptId === '' ? ' active' : '') + '" onclick="selectOrgNode(\'\')">';
    html += '<span class="node-icon"><i class="bi bi-people"></i></span>';
    html += '<span class="node-name">全部人员</span>';
    html += '</div>';
    html += buildOrgNodes(cachedDeptTree, 0, filterKeyword || '');
    html += '</div>';
    container.innerHTML = html;
}

function buildOrgNodes(nodes, level, filter) {
    if (!nodes) return '';
    var html = '';
    for (var i = 0; i < nodes.length; i++) {
        var node = nodes[i];
        var hasChildren = node.children && node.children.length > 0;
        var isExpanded = orgExpandState[node.id] !== false;
        var indent = level * 16;
        var nameMatch = !filter || node.name.toLowerCase().indexOf(filter.toLowerCase()) !== -1;
        var childHtml = hasChildren ? buildOrgNodes(node.children, level + 1, filter) : '';
        var anyChildMatch = childHtml !== '';

        if (filter && !nameMatch && !anyChildMatch) continue;

        var isActive = selectedDeptId == node.id;
        html += '<div class="org-tree-node' + (isActive ? ' active' : '') + (isExpanded && hasChildren ? ' expanded' : '') + '" style="padding-left:' + (indent + 10) + 'px;" onclick="selectOrgNode(' + node.id + ')">';
        if (hasChildren) {
            html += '<span class="node-toggle" onclick="event.stopPropagation();toggleOrgNode(' + node.id + ')"><i class="bi bi-chevron-right"></i></span>';
        } else {
            html += '<span class="node-toggle" style="visibility:hidden;"><i class="bi bi-chevron-right"></i></span>';
        }
        html += '<span class="node-icon"><i class="bi bi-folder2"></i></span>';
        html += '<span class="node-name">' + node.name + '</span>';
        html += '</div>';
        if (hasChildren && isExpanded) {
            html += '<div class="org-tree-children">' + childHtml + '</div>';
        }
    }
    return html;
}

function toggleOrgNode(id) {
    orgExpandState[id] = orgExpandState[id] === false ? true : false;
    renderOrgTree(document.getElementById('orgSearch').value);
}

function selectOrgNode(deptId) {
    selectedDeptId = deptId;
    currentPage = 1;
    renderOrgTree(document.getElementById('orgSearch').value);
    loadData();
}

function expandAllOrg() {
    var allExpanded = true;
    function check(nodes) {
        for (var i = 0; i < nodes.length; i++) {
            if (orgExpandState[nodes[i].id] === false) { allExpanded = false; return; }
            if (nodes[i].children) check(nodes[i].children);
        }
    }
    if (cachedDeptTree) check(cachedDeptTree);
    function setAll(nodes, val) {
        for (var i = 0; i < nodes.length; i++) {
            if (nodes[i].children && nodes[i].children.length > 0) {
                orgExpandState[nodes[i].id] = val;
                setAll(nodes[i].children, val);
            }
        }
    }
    if (cachedDeptTree) setAll(cachedDeptTree, !allExpanded);
    renderOrgTree(document.getElementById('orgSearch').value);
}

function filterOrgTree() {
    renderOrgTree(document.getElementById('orgSearch').value);
}

// 全选
function toggleCheckAll() {
    var checked = document.getElementById('checkAll').checked;
    document.querySelectorAll('.item-check').forEach(function(cb) { cb.checked = checked; });
    toggleCheckItem();
}

// 单项选择
function toggleCheckItem() {
    selectedIds = [];
    document.querySelectorAll('.item-check:checked').forEach(function(cb) { selectedIds.push(parseInt(cb.value)); });
    var batchInfo = document.getElementById('batchInfo');
    if (selectedIds.length > 0) {
        batchInfo.classList.add('show');
        document.getElementById('selectedCount').textContent = selectedIds.length;
        var all = document.querySelectorAll('.item-check');
        document.getElementById('checkAll').checked = all.length > 0 && selectedIds.length === all.length;
    } else {
        batchInfo.classList.remove('show');
        document.getElementById('checkAll').checked = false;
    }
}

// 批量删除
async function batchDelete() {
    if (selectedIds.length === 0) return;
    if (!confirm('确定要删除选中的 ' + selectedIds.length + ' 名人员吗？')) return;
    try {
        for (var i = 0; i < selectedIds.length; i++) {
            await fetch('/admin/admin/' + selectedIds[i], { method: 'DELETE', headers: authHeaders() });
        }
        showToast('批量删除成功', 'success');
        selectedIds = [];
        document.getElementById('checkAll').checked = false;
        document.getElementById('batchInfo').classList.remove('show');
        loadData();
    } catch (e) { showToast('删除失败', 'error'); }
}

function escHtml(str) {
    if (!str) return '';
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function escAttr(str) {
    if (!str) return '';
    return str.replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

// 构建带认证的请求头（Token通过httpOnly Cookie自动发送）
function authHeaders(extra) {
    var headers = extra || {};
    var token = getToken();
    // 仅当token非空时才添加Authorization头（兼容旧模式），否则依赖httpOnly Cookie
    if (token) headers['Authorization'] = 'Bearer ' + token;
    var csrf = getCsrfToken();
    if (csrf) headers['X-CSRF-TOKEN'] = csrf;
    headers['Accept'] = 'application/json';
    return headers;
}


// 加载人员列表
async function loadData() {
    var keyword = document.getElementById('searchKeyword').value;
    var deptId = selectedDeptId;
    var status = document.getElementById('searchStatus').value;
    
    try {
        var url = '/admin/admin/list?page=' + currentPage + '&page_size=' + pageSize;
        if (keyword) url += '&username=' + encodeURIComponent(keyword);
        if (deptId) url += '&dept_id=' + deptId;
        if (status !== '') url += '&status=' + status;
        
        var response = await fetch(url, {
            headers: authHeaders()
        });
        var result = await response.json();
        
        if (result.code === 200) {
            var list = result.data.list || [];
            renderTable(list);
            renderPagination(result.data.total || 0, currentPage, pageSize);
            updateStats(result.data.total || 0, list);
            // 重新应用按钮权限（表格是动态渲染的）
            if (parent && parent.applyButtonPermissions) {
                setTimeout(function() { parent.applyButtonPermissions(); }, 50);
            }
        } else {
            showToast(getMsg(result), 'error');
        }
    } catch (error) {
        showToast('网络错误: ' + error.message, 'error');
    }
}

// 渲染表格
function renderTable(list) {
    var tbody = document.getElementById('tableBody');
    if (!list || list.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;padding:60px 20px;"><div style="display:inline-block;width:64px;height:64px;line-height:64px;border-radius:50%;background:var(--color-bg-hover);margin-bottom:12px;"><i class="bi bi-people" style="font-size:28px;color:var(--color-text-tertiary);"></i></div><p style="color:var(--color-text-secondary);font-size:14px;margin:0 0 4px;">暂无人员数据</p><p style="color:var(--color-text-tertiary);font-size:12px;margin:0;">点击"新增"添加人员</p></td></tr>';
        return;
    }
    
    var html = '';
    for (var i = 0; i < list.length; i++) {
        var item = list[i];
        var id = item.id || 0;
        var username = item.username || '-';
        var nickname = item.nickname || '';
        var loginCount = item.login_count || 0;
        var lastLogin = item.last_login_time || '-';
        var itemStatus = item.status;
        var isActive = itemStatus === 1;
        
        // 角色显示 — 用小标签
        var rolesHtml = '<span class="text-muted">—</span>';
        if (item.roles && Array.isArray(item.roles) && item.roles.length > 0) {
            var tags = [];
            for (var j = 0; j < item.roles.length; j++) {
                var rn = item.roles[j].name || '';
                if (rn) tags.push('<span class="ant-tag ant-tag-blue" style="margin:1px 2px;">' + rn + '</span>');
            }
            if (tags.length > 0) rolesHtml = tags.join('');
        }
        
        // 部门显示
        var deptHtml = '';
        if (item.department && item.department.name) {
            deptHtml = '<span class="ant-tag ant-tag-blue"><i class="bi bi-building me-1"></i>' + item.department.name + '</span>';
        } else {
            deptHtml = '<span class="text-muted" style="font-size:13px;">—</span>';
        }
        
        // 状态开关
        var statusToggle = '<div class="form-check form-switch" style="padding:0;min-height:auto;margin:0;display:inline-block;">' +
            '<input class="form-check-input" type="checkbox" role="switch" style="margin:0;cursor:pointer;" ' + (isActive ? 'checked' : '') + 
            ' onchange="toggleStatus(' + id + ', this.checked ? 1 : 0)">' +
            '</div>';
        
        // 登录次数样式
        var loginHtml = loginCount > 0
            ? '<span style="font-weight:500;">' + loginCount + '</span>'
            : '<span class="text-muted">0</span>';
        
        // 最后登录样式
        var lastLoginHtml = lastLogin !== '-'
            ? '<span style="font-size:12.5px;">' + lastLogin + '</span>'
            : '<span class="text-muted" style="font-size:12.5px;">—</span>';
        
        // 昵称
        var nicknameHtml = nickname
            ? '<span style="color:var(--color-text-secondary);">' + escHtml(nickname) + '</span>'
            : '<span class="text-muted">—</span>';
        
        html += '<tr>'
            + '<td><input type="checkbox" class="item-check" value="' + id + '" onclick="toggleCheckItem()"></td>'
            + '<td style="font-size:12px;color:var(--color-text-tertiary);">#' + id + '</td>'
            + '<td><span style="font-weight:600;">' + username + '</span></td>'
            + '<td>' + nicknameHtml + '</td>'
            + '<td>' + deptHtml + '</td>'
            + '<td>' + rolesHtml + '</td>'
            + '<td style="text-align:center;">' + loginHtml + '</td>'
            + '<td>' + lastLoginHtml + '</td>'
            + '<td style="text-align:center;">' + statusToggle + '</td>'
            + '<td>'
            +   '<div class="tree-actions">'
            +     '<button class="btn btn-sm btn-outline-primary" onclick="openEditModal(' + id + ')" data-permission="system.admin.edit"><i class="bi bi-pencil"></i> 编辑</button>'
            +     '<button class="btn btn-sm btn-outline-danger" onclick="deleteAdmin(' + id + ', \'' + escAttr(username) + '\')" data-permission="system.admin.delete"><i class="bi bi-trash"></i> 删除</button>'
            +   '</div>'
            + '</td>'
            + '</tr>';
    }
    tbody.innerHTML = html;
}

// 渲染分页
function renderPagination(total, page, limit) {
    var totalPages = Math.ceil(total / limit);
    var container = document.getElementById('pagination');
    
    var html = '<span class="cl-pagination-total">共 <strong>' + total + '</strong> 条</span>';
    html += '<div class="cl-pagination-right">';
    
    html += '<nav><ul class="pagination pagination-sm" style="margin:0;">';
    html += '<li class="page-item ' + (page <= 1 ? 'disabled' : '') + '"><a class="page-link" href="javascript:void(0)" onclick="goPage(' + (page - 1) + ')"><i class="bi bi-chevron-left"></i></a></li>';
    
    for (var i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= page - 2 && i <= page + 2)) {
            html += '<li class="page-item ' + (i === page ? 'active' : '') + '"><a class="page-link" href="javascript:void(0)" onclick="goPage(' + i + ')">' + i + '</a></li>';
        } else if (i === page - 3 || i === page + 3) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    html += '<li class="page-item ' + (page >= totalPages ? 'disabled' : '') + '"><a class="page-link" href="javascript:void(0)" onclick="goPage(' + (page + 1) + ')"><i class="bi bi-chevron-right"></i></a></li>';
    html += '</ul></nav>';
    
    // 每页条数
    html += '<select class="cl-page-size" onchange="changePageSize(this.value)">';
    html += '<option value="10"' + (pageSize === 10 ? ' selected' : '') + '>10 / 页</option>';
    html += '<option value="20"' + (pageSize === 20 ? ' selected' : '') + '>20 / 页</option>';
    html += '<option value="50"' + (pageSize === 50 ? ' selected' : '') + '>50 / 页</option>';
    html += '</select>';
    html += '<span class="page-jumper">跳至 <input type="text" id="jumpPage" value="' + page + '" onkeydown="if(event.key===\'Enter\')jumpToPage()"> 页</span>';
    
    html += '</div>';
    container.innerHTML = html;
}

function jumpToPage() {
    var p = parseInt(document.getElementById('jumpPage').value);
    var totalPages = Math.ceil((parseInt(document.getElementById('totalCount').textContent) || 0) / pageSize);
    if (p >= 1 && p <= totalPages) { currentPage = p; loadData(); }
}

// 切换每页条数
function changePageSize(size) {
    pageSize = parseInt(size);
    currentPage = 1;
    loadData();
}

// 更新统计
function updateStats(total, list) {
    document.getElementById('totalCount').textContent = total;
    var active = 0;
    if (list && Array.isArray(list)) {
        for (var i = 0; i < list.length; i++) {
            if (list[i].status === 1) active++;
        }
    }
    document.getElementById('activeCount').textContent = active;
}

// 跳转页面
function goPage(page) {
    currentPage = page;
    loadData();
}

// 重置搜索
function resetSearch() {
    document.getElementById('searchKeyword').value = '';
    document.getElementById('searchStatus').value = '';
    selectedDeptId = '';
    currentPage = 1;
    renderOrgTree();
    loadData();
}

// 打开添加弹窗
function openAddModal() {
    document.getElementById('adminForm').reset();
    document.getElementById('adminId').value = '';
    document.getElementById('modalTitle').textContent = '添加人员';
    
    // 隐藏编辑标识栏，显示用户名输入框
    document.getElementById('editIdentityBar').style.display = 'none';
    document.getElementById('usernameGroup').style.display = '';
    
    // 添加模式：用户名可编辑，密码必填
    document.getElementById('username').readOnly = false;
    document.getElementById('username').classList.remove('bg-light');
    document.getElementById('username').required = true;
    document.getElementById('usernameHint').textContent = '3-20个字符，创建后不可修改';
    
    document.getElementById('pwdLabel').classList.add('required');
    document.getElementById('password').required = true;
    document.getElementById('password').value = '';
    document.getElementById('password').placeholder = '请输入密码';
    document.getElementById('pwdHint').textContent = '密码至少6位';
    document.getElementById('passwordGroup').style.display = '';
    
    // 重置状态开关
    document.getElementById('adminStatusSwitch').checked = true;
    document.getElementById('adminStatusLabel').textContent = '启用';
    document.getElementById('adminStatusHidden').value = '1';
    document.querySelector('input[name="status"][value="1"]').checked = true;
    
    // 清空角色选择
    var roleSelect = document.getElementById('roleIds');
    for (var i = 0; i < roleSelect.options.length; i++) {
        roleSelect.options[i].selected = false;
    }
    
    // 重置部门
    document.getElementById('deptId').value = '';
    
    var modalEl = document.getElementById('adminModal');
    var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    modal.show();
}

// 打开编辑弹窗
async function openEditModal(id) {
    if (!id) {
        showToast('无效的管理员ID', 'error');
        return;
    }
    
    // 先重置表单（避免残留上次数据）
    document.getElementById('adminForm').reset();
    document.getElementById('adminId').value = '';
    
    try {
        var response = await fetch('/admin/admin/' + id, {
            headers: authHeaders()
        });
        
        if (!response.ok) {
            showToast('请求失败: HTTP ' + response.status, 'error');
            console.error('编辑API HTTP错误:', response.status, response.statusText);
            return;
        }
        
        var result = await response.json();
        
        if (result.code !== 200) {
            showToast(getMsg(result), 'error');
            return;
        }
        
        var data = result.data;
        if (!data) {
            showToast('返回数据为空', 'error');
            return;
        }
        
        // 防御：id 可能在 data 里是数字，也可能因为类型转换问题变成字符串0
        // 优先用 API 返回的 id，fallback 到传入的 id 参数
        var adminId = data.id ? parseInt(data.id) : parseInt(id);
        var adminUsername = data.username || '';
        
        // 设置ID和标题
        document.getElementById('adminId').value = adminId || '';
        document.getElementById('modalTitle').textContent = '编辑人员';
        
        // 显示编辑标识栏（员工ID + 用户名），隐藏用户名输入框
        document.getElementById('editIdentityBar').style.display = '';
        document.getElementById('displayAdminId').textContent = '#' + adminId;
        document.getElementById('displayUsername').textContent = adminUsername;
        document.getElementById('usernameGroup').style.display = 'none';
        
        // 隐藏字段也保留用户名（saveAdmin时可能用到）
        document.getElementById('username').value = adminUsername;
        document.getElementById('username').readOnly = true;
        document.getElementById('username').required = false;
        
        // 密码：编辑时非必填
        document.getElementById('password').value = '';
        document.getElementById('password').required = false;
        document.getElementById('password').placeholder = '不修改请留空';
        document.getElementById('pwdLabel').classList.remove('required');
        document.getElementById('pwdHint').textContent = '不修改密码请留空，修改请输入至少6位新密码';
        
        // 基本信息
        document.getElementById('nickname').value = data.nickname || '';
        document.getElementById('email').value = data.email || '';
        document.getElementById('phone').value = data.phone || '';
        
        // 部门
        if (data.dept_id && data.dept_id > 0) {
            document.getElementById('deptId').value = data.dept_id;
        } else {
            document.getElementById('deptId').value = '';
        }
        
        // 角色回选
        var roleIds = data.role_ids || [];
        var roleSelect = document.getElementById('roleIds');
        for (var i = 0; i < roleSelect.options.length; i++) {
            var optValue = parseInt(roleSelect.options[i].value);
            roleSelect.options[i].selected = roleIds.indexOf(optValue) !== -1;
        }
        
        // 状态开关
        var statusVal = parseInt(data.status);
        var isActive = statusVal !== 0;
        document.getElementById('adminStatusSwitch').checked = isActive;
        document.getElementById('adminStatusLabel').textContent = isActive ? '启用' : '禁用';
        document.getElementById('adminStatusHidden').value = statusVal;
        var radio = document.querySelector('input[name="status"][value="' + statusVal + '"]');
        if (radio) radio.checked = true;
        
        var modalEl = document.getElementById('adminModal');
        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    } catch (error) {
        console.error('编辑弹窗异常:', error);
        showToast('网络错误: ' + error.message, 'error');
    }
}

// 保存人员
async function saveAdmin() {
    var id = document.getElementById('adminId').value;
    var username = document.getElementById('username').value.trim();
    var nickname = document.getElementById('nickname').value.trim();
    var deptId = parseInt(document.getElementById('deptId').value) || 0;
    var email = document.getElementById('email').value.trim();
    var phone = document.getElementById('phone').value.trim();
    var password = document.getElementById('password').value;
    var statusRadio = document.querySelector('input[name="status"]:checked');
    var status = statusRadio ? parseInt(statusRadio.value) : 1;
    
    // 收集角色ID
    var roleIds = [];
    var roleSelect = document.getElementById('roleIds');
    for (var i = 0; i < roleSelect.selectedOptions.length; i++) {
        roleIds.push(parseInt(roleSelect.selectedOptions[i].value));
    }
    
    // 验证
    if (!username) {
        showToast('请输入用户名', 'error');
        return;
    }
    if (!id && !password) {
        showToast('请输入密码', 'error');
        return;
    }
    
    var data = {
        username: username,
        nickname: nickname,
        email: email,
        phone: phone,
        role_ids: roleIds,
        status: status
    };
    
    // 部门：空值不传
    if (deptId) {
        data.dept_id = deptId;
    }
    
    if (password) {
        data.password = password;
    }
    
    try {
        var url = id ? '/admin/admin/' + id : '/admin/admin';
        var method = id ? 'PUT' : 'POST';
        
        var response = await fetch(url, {
            method: method,
            headers: authHeaders({
                'Content-Type': 'application/json'
            }),
            body: JSON.stringify(data)
        });
        
        var result = await response.json();
        
        if (result.code === 200) {
            showToast(id ? '更新成功' : '创建成功', 'success');
            var modalEl = document.getElementById('adminModal');
            var modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) {
                modalInstance.hide();
            }
            loadData();
        } else {
            showToast(getMsg(result), 'error');
        }
    } catch (error) {
        showToast('网络错误: ' + error.message, 'error');
    }
}

// 切换状态
async function toggleStatus(id, status) {
    try {
        var response = await fetch('/admin/admin/' + id + '/status', {
            method: 'POST',
            headers: authHeaders({
                'Content-Type': 'application/json'
            }),
            body: JSON.stringify({ status: status })
        });

        if (!response.ok) {
            var text = await response.text();
            console.error('状态修改失败 HTTP ' + response.status + ':', text);
            showToast('服务器错误 HTTP ' + response.status + '，请查看控制台', 'error');
            return;
        }

        var result = await response.json();

        if (result.code === 200) {
            showToast('状态修改成功', 'success');
            loadData();
        } else {
            showToast(getMsg(result), 'error');
        }
    } catch (error) {
        showToast('网络错误: ' + error.message, 'error');
    }
}

// 删除人员
async function deleteAdmin(id, username) {
    if (!confirm('确定要删除人员 "' + username + '" 吗？此操作不可恢复！')) {
        return;
    }
    
    try {
        var response = await fetch('/admin/admin/' + id, {
            method: 'DELETE',
            headers: authHeaders()
        });
        
        var result = await response.json();
        
        if (result.code === 200) {
            showToast('删除成功', 'success');
            loadData();
        } else {
            showToast(getMsg(result), 'error');
        }
    } catch (error) {
        showToast('网络错误', 'error');
    }
}

// showToast 已由 common.js 提供

// 初始化
document.addEventListener('DOMContentLoaded', function() {
    loadOrgTree();
    loadData();
    // 根据权限控制按钮显隐
    if (parent && parent.applyButtonPermissions) {
        parent.applyButtonPermissions();
    }
    
    // 弹窗关闭时重置状态
    var adminModal = document.getElementById('adminModal');
    adminModal.addEventListener('hidden.bs.modal', function () {
        // 隐藏标识栏，恢复用户名输入框
        document.getElementById('editIdentityBar').style.display = 'none';
        document.getElementById('usernameGroup').style.display = '';
        
        document.getElementById('username').readOnly = false;
        document.getElementById('username').classList.remove('bg-light');
        document.getElementById('username').required = true;
        document.getElementById('pwdLabel').classList.add('required');
        document.getElementById('password').required = true;
        document.getElementById('password').placeholder = '请输入密码';
        document.getElementById('pwdHint').textContent = '密码至少6位';
    });
});
</script>

</body>
</html>
