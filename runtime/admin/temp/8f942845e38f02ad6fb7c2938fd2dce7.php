<?php /*a:2:{s:67:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\role\index.html";i:1778767607;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>角色管理 - EduAdmin</title>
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
/* permission tree */
.perm-section {
    background: var(--c-bg-card);
    border: 1px solid var(--c-border);
    border-radius: var(--r-md);
    margin-bottom: 8px;
    overflow: hidden;
}
.perm-section-header {
    display: flex; align-items: center;
    padding: 10px 14px;
    background: var(--c-bg-hover);
    cursor: pointer; user-select: none;
    gap: 8px;
    font-weight: 600; font-size: 13px;
    color: var(--c-text);
    transition: background .15s;
}
.perm-section-header:hover { background: var(--c-primary-bg); }
.perm-section-header .perm-toggle { font-size: 10px; transition: transform .2s; color: var(--c-text-tertiary); }
.perm-section.open > .perm-section-header .perm-toggle { transform: rotate(90deg); }
.perm-section-body { display: none; padding: 4px 8px 8px; }
.perm-section.open > .perm-section-body { display: block; }
.perm-section-header .perm-check-all {
    margin-left: auto; font-size: 11px; font-weight: 500;
    color: var(--c-primary); cursor: pointer;
    white-space: nowrap;
}
.perm-section-header .perm-check-all:hover { text-decoration: underline; }
.perm-node {
    display: flex; align-items: center;
    padding: 6px 10px; margin: 1px 0;
    border-radius: var(--r-sm);
    gap: 8px; font-size: 13px;
    transition: background .12s;
    cursor: pointer;
}
.perm-node:hover { background: var(--c-bg-hover); }
.perm-node .form-check-input { margin: 0; flex-shrink: 0; }
.perm-node .perm-icon { font-size: 14px; flex-shrink: 0; }
.perm-node .perm-name { flex: 1; font-weight: 500; min-width: 0; }
.perm-node .perm-code {
    font-size: 11px; color: var(--c-text-tertiary);
    font-family: 'SF Mono', 'Fira Code', monospace;
    flex-shrink: 0;
}
.perm-type {
    font-size: 10px; padding: 1px 6px; border-radius: 10px;
    font-weight: 500; flex-shrink: 0;
}
.perm-type-menu   { background: #eff6ff; color: #2563eb; }
.perm-type-button { background: #ecfdf5; color: #059669; }
.perm-type-api    { background: #fffbeb; color: #d97706; }
[data-bs-theme="dark"] .perm-type-menu   { background: #1e3a5f; color: #60a5fa; }
[data-bs-theme="dark"] .perm-type-button { background: #064e3b; color: #34d399; }
[data-bs-theme="dark"] .perm-type-api    { background: #451a03; color: #fbbf24; }
</style>
<!-- 筛选栏 -->
<div class="filter-bar" id="filterBar">
    <div class="filter-item">
        <span class="filter-label"><i class="bi bi-person-badge"></i> 角色名称</span>
        <input type="text" class="form-control form-control-sm" placeholder="请输入角色名称" id="searchName" style="min-width:150px;">
    </div>
    <div class="filter-item">
        <span class="filter-label"><i class="bi bi-hash"></i> 角色编码</span>
        <input type="text" class="form-control form-control-sm" placeholder="请输入角色编码" id="searchCode" style="min-width:150px;">
    </div>
    <div class="filter-item">
        <span class="filter-label"><i class="bi bi-toggle-on"></i> 状态</span>
        <select class="form-select form-select-sm" id="searchStatus" style="min-width:110px;">
            <option value="">全部状态</option>
            <option value="1">启用</option>
            <option value="0">停用</option>
        </select>
    </div>
    <div class="filter-item">
        <span class="filter-label"><i class="bi bi-shield"></i> 数据权限</span>
        <select class="form-select form-select-sm" id="searchScope" style="min-width:130px;">
            <option value="">全部类型</option>
            <option value="1">全部数据</option>
            <option value="2">本部门</option>
            <option value="3">本部门及以下</option>
            <option value="4">仅本人</option>
            <option value="5">自定义部门</option>
        </select>
    </div>
    <div class="filter-actions">
        <button class="btn btn-default btn-sm" onclick="resetSearch()"><i class="bi bi-arrow-clockwise"></i> 重置</button>
        <button class="btn btn-primary btn-sm" onclick="loadData()"><i class="bi bi-search"></i> 搜索</button>
    </div>
</div>

<!-- 角色列表卡片 -->
<div class="ant-card">
    <div class="ant-card-body" style="padding:0;">
        <div class="cl-toolbar">
            <div class="cl-toolbar-left">
                <button class="btn btn-primary btn-sm" onclick="openAddModal()" data-permission="system.role.add">
                    <i class="bi bi-plus-lg"></i> 新增
                </button>
                <button class="btn btn-outline-success btn-sm" onclick="batchToggleStatus(1)"><i class="bi bi-play-circle"></i> 批量启用</button>
                <button class="btn btn-outline-warning btn-sm" onclick="batchToggleStatus(0)"><i class="bi bi-pause-circle"></i> 批量停用</button>
                <button class="btn btn-outline-danger btn-sm" onclick="batchDeleteRoles()"><i class="bi bi-trash"></i> 批量删除</button>
                <span style="font-size:13px;color:var(--c-text-secondary);margin-left:8px;">
                    共 <strong id="totalCount" style="color:var(--c-primary);">0</strong> 条
                </span>
            </div>
            <div class="cl-toolbar-right">
                <button class="btn btn-default btn-sm" onclick="loadData()" title="刷新"><i class="bi bi-arrow-repeat"></i></button>
            </div>
        </div>
        <!-- 批量操作选中提示 -->
        <div class="cl-batch-bar" id="batchBar" style="display:none;padding:8px 12px;background:var(--c-bg-light);border-radius:6px;margin-bottom:8px;align-items:center;gap:8px;flex-wrap:wrap;">
            <span style="font-size:13px;font-weight:500;">已选 <strong id="batchCount" style="color:var(--c-primary);">0</strong> 项</span>
            <button class="btn btn-outline-secondary btn-sm" onclick="clearSelection()" style="margin-left:auto;"><i class="bi bi-x-lg"></i> 取消选择</button>
        </div>
        <table class="table table-hover cl-table">
            <thead>
                <tr>
                    <th style="width:44px;"><input type="checkbox" id="checkAll" onchange="toggleCheckAll()"></th>
                    <th style="width:55px;">序号</th>
                    <th>角色名</th>
                    <th style="width:120px;">角色标识</th>
                    <th style="width:130px;">描述</th>
                    <th style="width:105px;">数据权限</th>
                    <th style="width:80px;">状态</th>
                    <th style="width:175px;">操作</th>
                </tr>
            </thead>
            <tbody id="tableBody"></tbody>
        </table>
        <div class="cl-pagination" id="pagination"></div>
    </div>
</div>

<!-- 添加/编辑角色弹窗 -->
<div class="modal fade" id="roleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">添加角色</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <form id="roleForm">
                    <input type="hidden" id="roleId">
                    <!-- 基本信息区 -->
                    <div class="form-section-title"><i class="bi bi-info-circle"></i> 基本信息</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">角色名称</label>
                            <input type="text" class="form-control" id="roleName" required placeholder="请输入角色名称">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">角色标识</label>
                            <input type="text" class="form-control" id="roleCode" required placeholder="如：editor">
                            <div class="form-text">字母、数字、下划线和破折号</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">描述</label>
                        <textarea class="form-control" id="roleDesc" rows="2" placeholder="请输入角色描述"></textarea>
                    </div>
                    <!-- 权限设置区 -->
                    <div class="form-section-title"><i class="bi bi-shield-check"></i> 权限设置</div>
                    <div class="mb-3">
                        <label class="form-label required">数据权限</label>
                        <select class="form-select" id="dataScope" onchange="onDataScopeChange()">
                            <option value="1">全部数据权限</option>
                            <option value="2">本部门数据权限</option>
                            <option value="3">本部门及以下数据权限</option>
                            <option value="4">仅本人数据权限</option>
                            <option value="5">自定义部门数据权限</option>
                        </select>
                        <div class="form-text">控制该角色能查看哪些部门的数据</div>
                    </div>
                    <div class="mb-3" id="customDeptWrap" style="display:none;">
                        <label class="form-label required">选择部门</label>
                        <div id="customDeptTree" class="dept-tree-box"></div>
                    </div>
                    <!-- 其他设置区 -->
                    <div class="form-section-title"><i class="bi bi-sliders"></i> 其他设置</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">排序</label>
                            <input type="number" class="form-control" id="sort" value="0" placeholder="数字越小越靠前">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">状态</label>
                            <div class="form-check form-switch" style="padding-top:6px;">
                                <input class="form-check-input" type="checkbox" role="switch" id="statusSwitch" checked onchange="var v=this.checked?'1':'0';document.querySelector('input[name=status][value='+v+']').checked=true;document.getElementById('statusSwitchLabel').textContent=this.checked?'启用':'停用';">
                                <label class="form-check-label" for="statusSwitch" id="statusSwitchLabel">启用</label>
                            </div>
                        </div>
                    </div>
                    <!-- 隐藏 radio 用于表单提交 -->
                    <input type="hidden" name="status" value="1" id="statusHidden">
                    <input type="radio" name="status" value="1" checked style="display:none;">
                    <input type="radio" name="status" value="0" style="display:none;">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary" onclick="saveRole()">保存</button>
            </div>
        </div>
    </div>
</div>

<!-- 权限分配弹窗 -->
<div class="modal fade" id="permissionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="permModalTitle">分配权限</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <input type="hidden" id="permRoleId">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <span style="font-size:13px;color:var(--c-text-secondary);">
                        已选择 <strong id="permCheckedCount" style="color:var(--c-primary);">0</strong> 项权限
                    </span>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-default btn-sm" onclick="permSelectAll()"><i class="bi bi-check-all"></i> 全选</button>
                        <button class="btn btn-default btn-sm" onclick="permDeselectAll()"><i class="bi bi-x-lg"></i> 取消全选</button>
                        <button class="btn btn-default btn-sm" onclick="permExpandAll()"><i class="bi bi-arrows-expand"></i> 展开全部</button>
                    </div>
                </div>
                <div id="permissionTree" style="max-height:420px;overflow-y:auto;padding-right:4px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary" onclick="savePermissions()">保存</button>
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
    
<script src="/static/admin/js/common.js"></script>
<script>
var currentPage   = 1;
var pageSize      = 10;
var cachedDeptTree   = null;

var scopeLabels = {
    1: { text: '全部数据', icon: 'globe2' },
    2: { text: '本部门',   icon: 'building' },
    3: { text: '本部门及以下', icon: 'diagram-3' },
    4: { text: '仅本人',   icon: 'person' },
    5: { text: '自定义部门', icon: 'gear' }
};

document.addEventListener('DOMContentLoaded', function() {
    loadOrgTree();
    loadData();
    if (parent && parent.applyButtonPermissions) {
        parent.applyButtonPermissions();
        setTimeout(function() { parent.applyButtonPermissions(); }, 300);
    }
});

// ==================== 加载部门树（供弹窗自定义部门使用） ====================

function loadOrgTree() {
    adminFetch('/admin/department/tree')
        .then(function(result) {
            if (result.code === 200) {
                cachedDeptTree = result.data || [];
            }
        }).catch(function() {});
}

// ==================== 筛选栏 ====================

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

// 状态标签点击切换
function toggleStatusTag(el, roleId, roleName) {
    var isActive = el.textContent.trim() === '启用';
    var newStatus = isActive ? 0 : 1;
    var action = newStatus === 1 ? '启用' : '停用';
    if (!confirm('确定要' + action + '角色 "' + roleName + '" 吗？')) return;
    adminFetch('/admin/role/' + roleId, {
        method: 'PUT',
        body: JSON.stringify({ status: newStatus })
    }).then(function(result) {
        if (result.code === 200) {
            showToast(action + '成功', 'success');
            loadData();
        } else { showToast(result.message || action + '失败', 'error'); }
    }).catch(function() { showToast('网络错误', 'error'); });
}

function resetSearch() {
    document.getElementById('searchName').value = '';
    document.getElementById('searchCode').value = '';
    document.getElementById('searchStatus').value = '';
    document.getElementById('searchScope').value = '';
    currentPage = 1;
    loadData();
}

// ==================== 数据加载 ====================

function loadData() {
    var params = 'page=' + currentPage + '&page_size=' + pageSize;
    var name     = document.getElementById('searchName').value;
    var code     = document.getElementById('searchCode').value;
    var status   = document.getElementById('searchStatus').value;
    var scope    = document.getElementById('searchScope').value;

    if (name)   params += '&keyword=' + encodeURIComponent(name);
    if (code)   params += '&code=' + encodeURIComponent(code);
    if (status !== '')  params += '&status=' + status;
    if (scope !== '')   params += '&data_scope=' + scope;

    adminFetch('/admin/role/list?' + params)
        .then(function(result) {
            if (result.code === 200) {
                renderTable(result.data.list);
                renderPagination(result.data.total, result.data.page, result.data.limit);
                document.getElementById('totalCount').textContent = result.data.total || 0;
            } else {
                showToast(result.message || '加载失败', 'error');
            }
        }).catch(function() { showToast('网络错误', 'error'); });
}

// ==================== 表格渲染 ====================

function renderTable(list) {
    var tbody = document.getElementById('tableBody');
    if (!list || list.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;padding:48px;"><span class="text-muted">暂无数据</span></td></tr>';
        return;
    }

    var scopeTagClass = {
        1: 'ant-tag-blue',
        2: 'ant-tag-blue',
        3: 'ant-tag-green',
        4: 'ant-tag-orange',
        5: 'ant-tag-red'
    };

    var startIndex = (currentPage - 1) * pageSize;

    var html = '';
    for (var i = 0; i < list.length; i++) {
        var item = list[i];
        var isSuper = item.code === 'super_admin';
        var isActive = item.status === 1;
        var rowNum = startIndex + i + 1;

        // status tag (clickable toggle)
        var statusTag = isActive
            ? '<span class="ant-tag ant-tag-green" style="cursor:pointer;" onclick="toggleStatusTag(this, ' + item.id + ', \'' + escAttr(item.name) + '\')">启用</span>'
            : '<span class="ant-tag ant-tag-orange" style="cursor:pointer;" onclick="toggleStatusTag(this, ' + item.id + ', \'' + escAttr(item.name) + '\')">禁用</span>';

        // data scope badge
        var scope = scopeLabels[item.data_scope] || { text: '未设置', icon: 'question-circle' };
        var scopeTagCls = scopeTagClass[item.data_scope] || 'ant-tag-default';
        var scopeBadge = '<span class="ant-tag ' + scopeTagCls + '" style="font-size:12px;"><i class="bi bi-' + scope.icon + '"></i> ' + scope.text + '</span>';

        var desc = item.description ? '<span style="font-size:12.5px;color:var(--c-text-secondary);">' + escHtml(item.description) + '</span>' : '<span style="color:var(--c-text-tertiary);font-size:12px;">—</span>';
        var superTag = isSuper ? ' <span class="ant-tag ant-tag-default" style="font-size:11px;">系统</span>' : '';

        html += '<tr>';
        html += '<td><input type="checkbox" class="item-check" value="' + item.id + '" onchange="onCheckChange()"></td>';
        html += '<td style="font-size:12.5px;color:var(--c-text-tertiary);">' + rowNum + '</td>';
        html += '<td><span style="font-size:14px;font-weight:600;">' + escHtml(item.name) + '</span>' + superTag + '</td>';
        html += '<td><code style="font-size:12.5px;color:var(--c-text-secondary);background:var(--c-bg-hover);padding:2px 8px;border-radius:4px;">' + escHtml(item.code) + '</code></td>';
        html += '<td>' + desc + '</td>';
        html += '<td>' + scopeBadge + '</td>';
        html += '<td style="text-align:center;">' + statusTag + '</td>';
        html += '<td><div class="action-group" style="flex-wrap:nowrap;">';
        html += '<button class="btn btn-sm btn-outline-info" onclick="openPermissionModal(' + item.id + ', \'' + escAttr(item.name) + '\')" data-permission="system.role.permission"><i class="bi bi-shield-lock"></i> 权限</button>';
        html += '<button class="btn btn-sm btn-outline-primary" onclick="openEditModal(' + item.id + ')" data-permission="system.role.edit"><i class="bi bi-pencil"></i> 编辑</button>';
        if (!isSuper) {
            html += '<button class="btn btn-sm btn-outline-danger" onclick="deleteRole(' + item.id + ', \'' + escAttr(item.name) + '\')" data-permission="system.role.delete"><i class="bi bi-trash"></i> 删除</button>';
        }
        html += '</div></td>';
        html += '</tr>';
    }
    tbody.innerHTML = html;
    // 重置选择状态
    selectedIds = [];
    document.getElementById('checkAll').checked = false;
    updateBatchBar();
}

// ==================== 分页渲染 ====================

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

function changePageSize(size) { pageSize = parseInt(size); currentPage = 1; loadData(); }
function goPage(page) { currentPage = page; loadData(); }

// ==================== 全选 & 批量操作 ====================

var selectedIds = [];

function toggleCheckAll() {
    var checked = document.getElementById('checkAll').checked;
    var cbs = document.querySelectorAll('.item-check');
    selectedIds = [];
    for (var i = 0; i < cbs.length; i++) {
        cbs[i].checked = checked;
        if (checked) selectedIds.push(parseInt(cbs[i].value));
    }
    updateBatchBar();
}

function onCheckChange() {
    var cbs = document.querySelectorAll('.item-check');
    selectedIds = [];
    var allChecked = true;
    for (var i = 0; i < cbs.length; i++) {
        if (cbs[i].checked) {
            selectedIds.push(parseInt(cbs[i].value));
        } else {
            allChecked = false;
        }
    }
    var checkAll = document.getElementById('checkAll');
    checkAll.checked = allChecked && cbs.length > 0;
    checkAll.indeterminate = selectedIds.length > 0 && !allChecked;
    updateBatchBar();
}

function updateBatchBar() {
    var bar = document.getElementById('batchBar');
    var count = document.getElementById('batchCount');
    if (selectedIds.length > 0) {
        bar.style.display = 'flex';
        count.textContent = selectedIds.length;
    } else {
        bar.style.display = 'none';
    }
}

function clearSelection() {
    var checkAll = document.getElementById('checkAll');
    checkAll.checked = false;
    checkAll.indeterminate = false;
    var cbs = document.querySelectorAll('.item-check');
    for (var i = 0; i < cbs.length; i++) { cbs[i].checked = false; }
    selectedIds = [];
    updateBatchBar();
}

function batchToggleStatus(newStatus) {
    if (selectedIds.length === 0) { showToast('请先选择角色', 'warning'); return; }
    var action = newStatus === 1 ? '启用' : '停用';
    if (!confirm('确定要' + action + '选中的 ' + selectedIds.length + ' 个角色吗？')) return;
    var promises = [];
    for (var i = 0; i < selectedIds.length; i++) {
        promises.push(
            adminFetch('/admin/role/' + selectedIds[i], {
                method: 'PUT',
                body: JSON.stringify({ status: newStatus })
            })
        );
    }
    Promise.all(promises).then(function() {
        showToast('批量' + action + '成功', 'success');
        loadData();
    }).catch(function() {
        showToast('部分操作失败', 'warning');
        loadData();
    });
}

function batchDeleteRoles() {
    if (selectedIds.length === 0) { showToast('请先选择角色', 'warning'); return; }
    if (!confirm('确定要删除选中的 ' + selectedIds.length + ' 个角色吗？此操作不可恢复！')) return;
    var promises = [];
    for (var i = 0; i < selectedIds.length; i++) {
        promises.push(
            adminFetch('/admin/role/' + selectedIds[i], { method: 'DELETE' })
        );
    }
    Promise.all(promises).then(function() {
        showToast('批量删除成功', 'success');
        loadData();
    }).catch(function() {
        showToast('部分删除失败', 'warning');
        loadData();
    });
}

// ==================== 角色增删改 ====================

function openAddModal() {
    document.getElementById('roleForm').reset();
    document.getElementById('roleId').value = '';
    document.getElementById('roleCode').disabled = false;
    document.getElementById('dataScope').value = '4';
    document.getElementById('modalTitle').textContent = '添加角色';
    // 重置开关
    document.getElementById('statusSwitch').checked = true;
    document.getElementById('statusSwitchLabel').textContent = '启用';
    document.getElementById('statusHidden').value = '1';
    document.querySelector('input[name="status"][value="1"]').checked = true;
    onDataScopeChange();
    new bootstrap.Modal(document.getElementById('roleModal')).show();
}

function openEditModal(id) {
    adminFetch('/admin/role/' + id)
        .then(function(result) {
            if (result.code === 200) {
                var data = result.data;
                document.getElementById('roleId').value = data.id;
                document.getElementById('roleName').value = data.name;
                document.getElementById('roleCode').value = data.code;
                document.getElementById('roleCode').disabled = true;
                document.getElementById('roleDesc').value = data.description || '';
                document.getElementById('dataScope').value = data.data_scope || 4;
                document.getElementById('sort').value = data.sort || 0;
                // 设置开关状态
                var isActive = data.status == 1;
                document.getElementById('statusSwitch').checked = isActive;
                document.getElementById('statusSwitchLabel').textContent = isActive ? '启用' : '停用';
                document.getElementById('statusHidden').value = data.status;
                var radio = document.querySelector('input[name="status"][value="' + data.status + '"]');
                if (radio) radio.checked = true;
                document.getElementById('modalTitle').textContent = '编辑角色';
                onDataScopeChange();
                if (data.data_scope == 5 && data.custom_dept_ids && data.custom_dept_ids.length > 0) {
                    setTimeout(function() {
                        document.querySelectorAll('.dept-cb-' + id).forEach(function(cb) {
                            if (data.custom_dept_ids.indexOf(parseInt(cb.value)) !== -1) cb.checked = true;
                        });
                    }, 100);
                }
                new bootstrap.Modal(document.getElementById('roleModal')).show();
            } else { showToast(result.message || '加载失败', 'error'); }
        }).catch(function() { showToast('网络错误', 'error'); });
}

function onDataScopeChange() {
    var wrap = document.getElementById('customDeptWrap');
    wrap.style.display = parseInt(document.getElementById('dataScope').value) === 5 ? 'block' : 'none';
    if (wrap.style.display === 'block') renderCustomDeptTree();
}

function renderCustomDeptTree() {
    if (!cachedDeptTree) return;
    var id = document.getElementById('roleId').value || 'new';
    var html = renderDeptNodes(cachedDeptTree, 0, id);
    document.getElementById('customDeptTree').innerHTML = html || '<div class="text-center py-3 text-muted">暂无部门</div>';
}

function renderDeptNodes(nodes, level, roleId) {
    if (!nodes || nodes.length === 0) return '';
    var html = '';
    var indent = level * 16;
    for (var i = 0; i < nodes.length; i++) {
        var node = nodes[i];
        var prefix = level > 0 ? '<span style="color:var(--c-text-tertiary);">├─</span> ' : '';
        html += '<div style="padding:4px 0;padding-left:' + indent + 'px;">';
        html += '<label class="form-check-label" style="cursor:pointer;">';
        html += '<input class="form-check-input me-2 dept-cb-' + roleId + '" type="checkbox" value="' + node.id + '">';
        html += prefix + node.name + '</label></div>';
        if (node.children && node.children.length > 0) {
            html += renderDeptNodes(node.children, level + 1, roleId);
        }
    }
    return html;
}

function getSelectedCustomDeptIds() {
    var roleId = document.getElementById('roleId').value || 'new';
    var ids = [];
    document.querySelectorAll('.dept-cb-' + roleId + ':checked').forEach(function(cb) {
        ids.push(parseInt(cb.value));
    });
    return ids;
}

function saveRole() {
    var id = document.getElementById('roleId').value;
    var dataScope = parseInt(document.getElementById('dataScope').value);
    var data = {
        name: document.getElementById('roleName').value.trim(),
        code: document.getElementById('roleCode').value.trim(),
        description: document.getElementById('roleDesc').value.trim(),
        data_scope: dataScope,
        sort: parseInt(document.getElementById('sort').value) || 0,
        status: parseInt(document.querySelector('input[name="status"]:checked').value)
    };
    if (dataScope === 5) {
        var customIds = getSelectedCustomDeptIds();
        if (customIds.length === 0) { showToast('请选择至少一个部门', 'error'); return; }
        data.custom_dept_ids = customIds;
    }
    if (!data.name) { showToast('请输入角色名称', 'error'); return; }
    if (!id && !data.code) { showToast('请输入角色标识', 'error'); return; }

    var url = id ? '/admin/role/' + id : '/admin/role';
    adminFetch(url, {
        method: id ? 'PUT' : 'POST',
        body: JSON.stringify(data)
    }).then(function(result) {
        if (result.code === 200) {
            showToast(id ? '更新成功' : '创建成功', 'success');
            bootstrap.Modal.getInstance(document.getElementById('roleModal')).hide();
            loadData();
        } else { showToast(result.message || '保存失败', 'error'); }
    }).catch(function() { showToast('网络错误', 'error'); });
}

function deleteRole(id, name) {
    if (!confirm('确定要删除角色 "' + name + '" 吗？')) return;
    adminFetch('/admin/role/' + id, { method: 'DELETE' })
        .then(function(result) {
            if (result.code === 200) { showToast('删除成功', 'success'); loadData(); }
            else { showToast(result.message || '删除失败', 'error'); }
        }).catch(function() { showToast('网络错误', 'error'); });
}

// ==================== 权限分配 ====================

function openPermissionModal(roleId, roleName) {
    document.getElementById('permRoleId').value = roleId;
    document.getElementById('permModalTitle').textContent = '分配权限 - ' + roleName;
    document.getElementById('permCheckedCount').textContent = '0';
    Promise.all([
        adminFetch('/admin/permission/tree'),
        adminFetch('/admin/role/' + roleId + '/permissions')
    ]).then(function(results) {
        if (results[0].code !== 200) { showToast('加载权限树失败', 'error'); return; }
        var checkedIds = results[1].code === 200 ? results[1].data : [];
        window._permDescendantMap = {};
        buildPermDescendantMap(results[0].data, window._permDescendantMap);
        renderPermissionTree(results[0].data, checkedIds);
        updatePermCheckedCount();
        new bootstrap.Modal(document.getElementById('permissionModal')).show();
    }).catch(function() { showToast('网络错误', 'error'); });
}

function buildPermDescendantMap(nodes, map) {
    if (!nodes) return;
    for (var i = 0; i < nodes.length; i++) {
        if (nodes[i].children && nodes[i].children.length > 0) {
            var desc = [];
            collectAllIds(nodes[i].children, desc);
            map[nodes[i].id] = desc;
            buildPermDescendantMap(nodes[i].children, map);
        }
    }
}

function collectAllIds(nodes, result) {
    for (var i = 0; i < nodes.length; i++) {
        result.push(nodes[i].id);
        if (nodes[i].children && nodes[i].children.length > 0) collectAllIds(nodes[i].children, result);
    }
}

function onPermCheckboxChange(checkbox, nodeId) {
    var map = window._permDescendantMap || {};
    var desc = map[nodeId];
    if (!desc || desc.length === 0) return;
    var checked = checkbox.checked;
    document.querySelectorAll('.perm-checkbox').forEach(function(cb) {
        if (desc.indexOf(parseInt(cb.value)) !== -1) cb.checked = checked;
    });
    updatePermCheckedCount();
}

function updatePermCheckedCount() {
    var count = document.querySelectorAll('.perm-checkbox:checked').length;
    var el = document.getElementById('permCheckedCount');
    if (el) el.textContent = count || '0';
}

// ── 渲染权限树（分组折叠卡片） ──

function renderPermissionTree(tree, checkedIds) {
    var container = document.getElementById('permissionTree');
    if (!tree || tree.length === 0) {
        container.innerHTML = '<div class="text-center py-5" style="color:var(--c-text-tertiary);"><div style="display:inline-block;width:56px;height:56px;line-height:56px;border-radius:50%;background:var(--c-bg-hover);margin-bottom:12px;"><i class="bi bi-shield-x" style="font-size:24px;"></i></div><p style="color:var(--c-text-secondary);font-size:14px;margin:0;">暂无权限数据</p></div>';
        return;
    }
    var html = '';
    for (var i = 0; i < tree.length; i++) {
        html += renderPermSection(tree[i], checkedIds);
    }
    container.innerHTML = html;
}

function renderPermSection(node, checkedIds) {
    var hasChildren = node.children && node.children.length > 0;
    var sectionId = 'perm-sec-' + node.id;
    var icon = node.icon || 'folder';
    var typeMap = { 1: 'menu', 2: 'button', 3: 'api' };
    var typeText = { 1: '菜单', 2: '按钮', 3: '接口' };
    var typeCls = 'perm-type-' + (typeMap[node.type] || 'menu');
    var checked = checkedIds.indexOf(node.id) !== -1 ? ' checked' : '';

    var html = '<div class="perm-section open" id="' + sectionId + '">';
    html += '<div class="perm-section-header">';
    if (hasChildren) {
        html += '<i class="bi bi-chevron-right perm-toggle" onclick="event.stopPropagation();togglePermSection(\'' + sectionId + '\')" style="cursor:pointer;"></i>';
    } else {
        html += '<span style="width:14px;flex-shrink:0;"></span>';
    }
    // parent checkbox
    html += '<input class="form-check-input perm-checkbox" type="checkbox" value="' + node.id + '"' + checked + (hasChildren ? ' onchange="onPermCheckboxChange(this,' + node.id + ');updatePermCheckedCount()"' : ' onchange="updatePermCheckedCount()"') + '>';
    html += '<i class="bi bi-' + icon + '" style="color:var(--c-primary);font-size:14px;flex-shrink:0;"></i>';
    html += '<span style="flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escHtml(node.name) + '</span>';
    html += '<code style="font-size:11px;color:var(--c-text-tertiary);flex-shrink:0;margin-right:6px;">' + escHtml(node.code) + '</code>';
    html += '<span class="perm-type ' + typeCls + '">' + (typeText[node.type] || '未知') + '</span>';
    if (hasChildren) {
        html += '<span class="perm-check-all" onclick="event.stopPropagation();toggleSectionAll(\'' + sectionId + '\')">全选</span>';
    }
    html += '</div>';

    if (hasChildren) {
        html += '<div class="perm-section-body">';
        html += renderPermNodes(node.children, checkedIds, 1);
        html += '</div>';
    }
    html += '</div>';
    return html;
}

function renderPermNodes(nodes, checkedIds, level) {
    if (!nodes || nodes.length === 0) return '';
    var html = '';
    for (var i = 0; i < nodes.length; i++) {
        var node = nodes[i];
        var checked = checkedIds.indexOf(node.id) !== -1 ? ' checked' : '';
        var hasChildren = node.children && node.children.length > 0;
        var icon = node.icon || (hasChildren ? 'folder2' : 'dot');
        html += '<div class="perm-node" style="padding-left:' + (level * 22 + 8) + 'px;">';
        html += '<input class="form-check-input perm-checkbox" type="checkbox" value="' + node.id + '"' + checked + (hasChildren ? ' onchange="onPermCheckboxChange(this,' + node.id + ');updatePermCheckedCount()"' : ' onchange="updatePermCheckedCount()"') + '>';
        if (hasChildren) {
            html += '<i class="bi bi-' + icon + ' perm-icon" style="color:var(--c-text-tertiary);"></i>';
        } else {
            html += '<i class="bi bi-' + icon + ' perm-icon" style="color:var(--c-text-tertiary);font-size:6px;"></i>';
        }
        html += '<span class="perm-name">' + escHtml(node.name) + '</span>';
        html += '<code class="perm-code">' + escHtml(node.code) + '</code>';
        html += '</div>';
        if (hasChildren) {
            html += renderPermNodes(node.children, checkedIds, level + 1);
        }
    }
    return html;
}

// ── 权限树交互 ──

function togglePermSection(sectionId) {
    var section = document.getElementById(sectionId);
    if (!section) return;
    section.classList.toggle('open');
}

function toggleSectionAll(sectionId) {
    var section = document.getElementById(sectionId);
    if (!section) return;
    var checkboxes = section.querySelectorAll('.perm-checkbox');
    if (checkboxes.length === 0) return;
    var allChecked = true;
    for (var i = 0; i < checkboxes.length; i++) {
        if (!checkboxes[i].checked) { allChecked = false; break; }
    }
    var newState = !allChecked;
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = newState;
    }
    // update "全选/取消全选" text for THIS section only
    var headerCheck = section.querySelector('.perm-check-all');
    if (headerCheck) headerCheck.textContent = newState ? '取消全选' : '全选';
    updatePermCheckedCount();
}

function permSelectAll() {
    var cbs = document.querySelectorAll('.perm-checkbox');
    for (var i = 0; i < cbs.length; i++) { cbs[i].checked = true; }
    var allLinks = document.querySelectorAll('.perm-check-all');
    for (var i = 0; i < allLinks.length; i++) { allLinks[i].textContent = '取消全选'; }
    updatePermCheckedCount();
}

function permDeselectAll() {
    var cbs = document.querySelectorAll('.perm-checkbox');
    for (var i = 0; i < cbs.length; i++) { cbs[i].checked = false; }
    var allLinks = document.querySelectorAll('.perm-check-all');
    for (var i = 0; i < allLinks.length; i++) { allLinks[i].textContent = '全选'; }
    updatePermCheckedCount();
}

function permExpandAll() {
    var sections = document.querySelectorAll('.perm-section');
    for (var i = 0; i < sections.length; i++) { sections[i].classList.add('open'); }
}

function savePermissions() {
    var roleId = document.getElementById('permRoleId').value;
    var ids = [];
    document.querySelectorAll('.perm-checkbox:checked').forEach(function(cb) { ids.push(parseInt(cb.value)); });
    adminFetch('/admin/role/' + roleId + '/permissions', {
        method: 'POST',
        body: JSON.stringify({ permission_ids: ids })
    }).then(function(result) {
        if (result.code === 200) {
            showToast('权限分配成功', 'success');
            bootstrap.Modal.getInstance(document.getElementById('permissionModal')).hide();
        } else { showToast(result.message || '操作失败', 'error'); }
    }).catch(function() { showToast('网络错误', 'error'); });
}
</script>

</body>
</html>
