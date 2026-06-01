<?php /*a:2:{s:75:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\notification\index.html";i:1778680961;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>通知管理 - EduAdmin</title>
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
/* ===== 通知管理专属样式 ===== */

/* 通知列表行样式 */
.notif-row { transition: background var(--transition); }
.notif-row.unread {
    background: var(--color-primary-bg);
    border-left: 3px solid var(--color-primary) !important;
}
.notif-row.unread td:first-child { padding-left: 11px; }
.notif-row:hover { background: var(--color-bg-hover) !important; }
.notif-row.unread:hover { background: #dde4ff !important; }
[data-bs-theme="dark"] .notif-row.unread { background: #1a2540; }
[data-bs-theme="dark"] .notif-row.unread:hover { background: #1f2d4a !important; }

/* 类型图标圆圈 */
.type-dot {
    width: 36px; height: 36px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0;
}
.type-dot.system  { background: #eff6ff; color: #3b82f6; }
.type-dot.comment { background: #ecfdf5; color: #10b981; }
.type-dot.login   { background: #fffbeb; color: #f59e0b; }
.type-dot.content { background: #f5f3ff; color: #7c3aed; }
[data-bs-theme="dark"] .type-dot.system  { background: #1e293b; color: #60a5fa; }
[data-bs-theme="dark"] .type-dot.comment { background: #064e3b; color: #34d399; }
[data-bs-theme="dark"] .type-dot.login   { background: #78350f; color: #fbbf24; }
[data-bs-theme="dark"] .type-dot.content { background: #3b1f6e; color: #a78bfa; }

/* 未读小圆点 */
.unread-dot {
    display: inline-block; width: 7px; height: 7px;
    border-radius: 50%; background: var(--color-primary);
    margin-right: 6px; vertical-align: middle;
    flex-shrink: 0;
}

/* 标题行 */
.notif-title {
    font-weight: 500; color: var(--color-text-heading);
    display: flex; align-items: center; gap: 6px;
    margin-bottom: 3px; line-height: 1.4;
}
.notif-row.unread .notif-title { font-weight: 600; }

/* 内容预览 */
.notif-preview {
    font-size: 12.5px; color: var(--color-text-secondary);
    max-width: 520px; overflow: hidden;
    text-overflow: ellipsis; white-space: nowrap;
    line-height: 1.4;
}

/* 时间文本 */
.notif-time {
    font-size: 12px; color: var(--color-text-secondary);
    white-space: nowrap;
}

/* 快捷筛选标签 */
.quick-filters {
    display: flex; gap: 4px;
}
.filter-pill {
    padding: 4px 12px; font-size: 12px; font-weight: 500;
    border-radius: 20px; border: 1px solid var(--color-border);
    background: var(--color-bg-container); color: var(--color-text-secondary);
    cursor: pointer; transition: all var(--transition);
    white-space: nowrap; user-select: none;
    font-family: var(--font);
}
.filter-pill:hover {
    border-color: var(--color-primary); color: var(--color-primary);
    background: var(--color-primary-bg);
}
.filter-pill.active {
    background: var(--color-primary); color: #fff;
    border-color: var(--color-primary);
}

/* 批量操作栏 */
.batch-bar {
    display: none; align-items: center; gap: 10px;
    padding: 10px 18px; background: var(--color-primary-bg);
    border-bottom: 1px solid var(--color-primary-border);
}
.batch-bar.show { display: flex; }
.batch-bar .batch-count {
    font-size: 13px; font-weight: 500; color: var(--color-primary);
    flex: 1;
}

/* 操作按钮组 - 统一使用 .action-group（iframe_layout 定义） */

/* 发送弹窗 - 类型选择卡片 */
.type-selector {
    display: grid; grid-template-columns: 1fr 1fr; gap: 8px;
}
.type-option {
    padding: 10px 12px; border: 2px solid var(--color-border);
    border-radius: var(--radius-md); cursor: pointer;
    display: flex; align-items: center; gap: 8px;
    transition: all var(--transition); font-size: 13px;
    background: var(--color-bg-container);
}
.type-option:hover { border-color: var(--color-primary-border); background: var(--color-primary-bg); }
.type-option.selected { border-color: var(--color-primary); background: var(--color-primary-bg); }
.type-option .type-radio {
    width: 18px; height: 18px; border-radius: 50%;
    border: 2px solid var(--color-border); flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    transition: all var(--transition);
}
.type-option.selected .type-radio {
    border-color: var(--color-primary); background: var(--color-primary);
}
.type-option.selected .type-radio::after {
    content: ''; width: 6px; height: 6px; border-radius: 50%;
    background: #fff;
}

/* 通知详情弹窗 */
.detail-meta {
    display: flex; gap: 16px; flex-wrap: wrap;
    padding: 12px 16px; background: var(--color-bg-hover);
    border-radius: var(--radius-md); margin-bottom: 16px;
    font-size: 12.5px;
}
.detail-meta-item {
    display: flex; align-items: center; gap: 5px;
    color: var(--color-text-secondary);
}
.detail-meta-item i { font-size: 14px; opacity: .7; }
.detail-content {
    padding: 16px; background: var(--color-bg-hover);
    border-radius: var(--radius-md); font-size: 14px;
    line-height: 1.7; color: var(--color-text-base);
    min-height: 60px; word-break: break-word;
}

/* 响应式 */
@media (max-width: 767px) {
    .notif-preview { max-width: 200px; }
    .quick-filters { flex-wrap: wrap; }
    .type-selector { grid-template-columns: 1fr; }
    .batch-bar { flex-wrap: wrap; }
}
</style>

</head>
<body>
    
<!-- 数据表格 -->
<div class="ant-card">
    <div class="ant-card-head">
        <div class="ant-card-title" data-i18n="notification.notification_list">通知列表</div>
        <div class="ant-card-extra">
            <span style="font-size:12px;color:var(--color-text-secondary);margin-right:8px;">
                <span data-i18n="notification.total_count">总数</span> <strong id="totalCount" style="color:var(--color-primary);">0</strong>
                &nbsp;|&nbsp; <span data-i18n="notification.unread_count">未读</span> <strong id="unreadCount" style="color:var(--color-warning);">0</strong>
                &nbsp;|&nbsp; <span data-i18n="notification.read_count">已读</span> <strong id="readCount" style="color:var(--color-success);">0</strong>
            </span>
            <!-- 快捷筛选标签 -->
            <div class="quick-filters">
                <span class="filter-pill active" data-type="" data-read="" onclick="switchFilter('','')" data-i18n="common.all">全部</span>
                <span class="filter-pill" data-type="system" data-read="" onclick="switchFilter('system','')" data-i18n="notification.type_system">
                    <i class="bi bi-info-circle"></i> 系统
                </span>
                <span class="filter-pill" data-type="comment" data-read="" onclick="switchFilter('comment','')" data-i18n="notification.type_comment">
                    <i class="bi bi-chat-dots"></i> 评论
                </span>
                <span class="filter-pill" data-type="content" data-read="" onclick="switchFilter('content','')" data-i18n="notification.type_content">
                    <i class="bi bi-journal-text"></i> 内容
                </span>
                <span class="filter-pill" data-type="login" data-read="" onclick="switchFilter('login','')" data-i18n="notification.type_login">
                    <i class="bi bi-shield-check"></i> 登录
                </span>
            </div>
            <div style="width:1px;height:26px;background:var(--color-border);margin:0 4px;flex-shrink:0;"></div>
            <!-- 已读/未读切换 -->
            <select class="form-select form-select-sm" id="filterRead" style="width:110px;" onchange="onReadFilterChange()">
                <option value="" data-i18n="notification.all_status">全部状态</option>
                <option value="0" data-i18n="notification.unread">未读</option>
                <option value="1" data-i18n="notification.read">已读</option>
            </select>
            <button class="btn btn-default btn-sm" onclick="markAllRead()" data-i18n="notification.mark_all_read">
                <i class="bi bi-check2-all"></i> 全部已读
            </button>
            <span id="headerActions"></span>
            <button class="btn btn-default btn-sm" onclick="resetFilter()" data-i18n="common.reset">
                <i class="bi bi-arrow-clockwise"></i> 重置
            </button>
        </div>
    </div>
    <!-- 批量操作栏 -->
    <div class="batch-bar" id="batchBar">
        <span class="batch-count" id="batchCount">已选 0 项</span>
        <button class="btn btn-default btn-sm" onclick="batchMarkRead()" data-i18n="notification.mark_read"><i class="bi bi-check2"></i> 标记已读</button>
        <button class="btn btn-sm btn-outline-danger" onclick="batchDelete()" data-i18n="common.delete"><i class="bi bi-trash"></i> 删除</button>
        <button class="btn btn-default btn-sm" onclick="clearSelection()" data-i18n="notification.cancel_selection">取消选择</button>
    </div>
    <div class="ant-card-body" style="padding:0;">
        <table class="table table-hover cl-table" style="margin:0;">
            <thead>
                <tr>
                    <th style="width:40px;">
                        <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleSelectAll(this)" style="margin:0;">
                    </th>
                    <th style="width:52px;" data-i18n="notification.column_type">类型</th>
                    <th data-i18n="notification.column_info">通知信息</th>
                    <th style="width:140px;" data-i18n="notification.column_time">发送时间</th>
                    <th style="width:100px;" data-i18n="common.operation">操作</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr><td colspan="5" style="text-align:center;padding:48px 20px;"><div style="display:inline-block;width:64px;height:64px;line-height:64px;border-radius:50%;background:var(--color-bg-hover);margin-bottom:12px;"><i class="bi bi-hourglass-split" style="font-size:26px;color:var(--color-text-tertiary);"></i></div><p style="color:var(--color-text-secondary);font-size:13px;margin:0;">加载中...</p></td></tr>
            </tbody>
        </table>
        <div class="cl-pagination" id="pagination"></div>
    </div>
</div>

<!-- 通知详情弹窗 -->
<div class="modal fade" id="detailModal" tabindex="-1" style="display:none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailTitle" data-i18n="notification.notification_detail">通知详情</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <div class="detail-meta">
                    <div class="detail-meta-item"><i class="bi bi-tag"></i> <span id="detailType">-</span></div>
                    <div class="detail-meta-item"><i class="bi bi-clock"></i> <span id="detailTime">-</span></div>
                    <div class="detail-meta-item"><i class="bi bi-eye"></i> <span id="detailStatus">-</span></div>
                </div>
                <div class="detail-content" id="detailContent">-</div>
            </div>
            <div class="modal-footer" style="justify-content:space-between;">
                <div>
                    <a href="#" id="detailLink" class="btn btn-sm btn-outline-primary" style="display:none;" target="_top" data-i18n="notification.view_related">
                        <i class="bi bi-box-arrow-up-right"></i> 查看关联页面
                    </a>
                </div>
                <div>
                    <button type="button" class="btn btn-default btn-sm" data-bs-dismiss="modal" data-i18n="common.close">关闭</button>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="detailDeleteBtn" onclick="deleteDetailNotif()" data-i18n="common.delete">
                        <i class="bi bi-trash"></i> 删除
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 发送通知弹窗 -->
<div class="modal fade" id="sendModal" tabindex="-1" style="display:none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" data-i18n="notification.send_notification"><i class="bi bi-send"></i> 发送通知</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <!-- 基本信息区 -->
                <div class="form-section-title"><i class="bi bi-info-circle"></i> 基本信息</div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" data-i18n="notification.recipient">接收人</label>
                        <select class="form-select" id="sendAdminId">
                            <option value="0" data-i18n="notification.all_admins">全体管理员</option>
                        </select>
                        <div class="form-text" data-i18n="notification.all_admins_hint">选择"全体管理员"将向所有管理员发送通知</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" data-i18n="notification.notification_type">通知类型</label>
                        <div class="type-selector">
                            <div class="type-option selected" data-type="system" onclick="selectSendType('system', this)">
                                <div class="type-radio"></div>
                                <i class="bi bi-info-circle" style="color:#3b82f6;"></i> <span data-i18n="notification.type_system">系统通知</span>
                            </div>
                            <div class="type-option" data-type="comment" onclick="selectSendType('comment', this)">
                                <div class="type-radio"></div>
                                <i class="bi bi-chat-dots" style="color:#10b981;"></i> <span data-i18n="notification.type_comment">评论通知</span>
                            </div>
                            <div class="type-option" data-type="content" onclick="selectSendType('content', this)">
                                <div class="type-radio"></div>
                                <i class="bi bi-journal-text" style="color:#7c3aed;"></i> <span data-i18n="notification.type_content">内容通知</span>
                            </div>
                            <div class="type-option" data-type="login" onclick="selectSendType('login', this)">
                                <div class="type-radio"></div>
                                <i class="bi bi-shield-check" style="color:#f59e0b;"></i> <span data-i18n="notification.type_login">登录通知</span>
                            </div>
                        </div>
                        <input type="hidden" id="sendType" value="system">
                    </div>
                </div>
                <!-- 内容区 -->
                <div class="form-section-title"><i class="bi bi-pencil-square"></i> 内容</div>
                <div class="mb-3">
                    <label class="form-label required" data-i18n="common.title">通知标题</label>
                    <input type="text" class="form-control" id="sendTitle" placeholder="请输入通知标题" maxlength="100" data-i18n-placeholder="notification.title_placeholder">
                    <div class="form-text" data-i18n="notification.title_hint">简洁明了，不超过100字</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" data-i18n="common.content">内容</label>
                    <textarea class="form-control" id="sendContent" rows="4" placeholder="请输入通知内容（可选，支持纯文本）" data-i18n-placeholder="notification.content_placeholder"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" data-i18n="notification.jump_link">跳转链接</label>
                    <input type="text" class="form-control" id="sendLink" placeholder="如：/admin/article（可选，点击通知时跳转）" data-i18n-placeholder="notification.link_placeholder">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-bs-dismiss="modal" data-i18n="common.cancel">取消</button>
                <button type="button" class="btn btn-primary btn-sm" onclick="submitSend()" data-i18n="common.send">
                    <i class="bi bi-send"></i> 发送
                </button>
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
/* ===== 全局状态 ===== */
var currentPage = 1;
var pageSize = 15;
var currentType = '';    // 当前筛选类型
var selectedIds = [];     // 批量选中的ID列表
var currentDetailId = null; // 当前查看详情的通知ID
var notifCache = {};        // 通知数据缓存 { id: item }

/* ===== 类型配置 ===== */
var typeConfig = {
    system:  { label: '系统通知', icon: 'bi-info-circle',   cls: 'system' },
    comment: { label: '评论通知', icon: 'bi-chat-dots',     cls: 'comment' },
    login:   { label: '登录通知', icon: 'bi-shield-check',  cls: 'login' },
    content: { label: '内容通知', icon: 'bi-journal-text',  cls: 'content' }
};

var typeBadgeColors = {
    system: 'var(--color-primary)',
    comment: 'var(--color-success)',
    login: 'var(--color-warning)',
    content: '#7c3aed'
};

/* ===== 工具函数 ===== */

/** 相对时间格式化 */
function relativeTime(dt) {
    if (!dt) return '-';
    var d = new Date(dt.replace(/-/g, '/'));
    var diff = Math.floor((Date.now() - d.getTime()) / 1000);
    if (diff < 60) return '刚刚';
    if (diff < 3600) return Math.floor(diff / 60) + ' 分钟前';
    if (diff < 86400) return Math.floor(diff / 3600) + ' 小时前';
    if (diff < 604800) return Math.floor(diff / 86400) + ' 天前';
    return dt.substring(0, 16);
}

/** 截断文本 */
function truncateText(text, maxLen) {
    maxLen = maxLen || 60;
    if (!text) return '';
    return text.length > maxLen ? text.substring(0, maxLen) + '...' : text;
}

/** HTML转义 - XSS安全（DOM textContent） */
function escHtml(str) {
    if (!str) return '';
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

/** 属性转义 - onclick等属性上下文安全 */
function escAttr(str) {
    if (!str) return '';
    return str.replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

/* ===== 数据加载 ===== */

function loadData() {
    var isRead = document.getElementById('filterRead').value;
    var url = '/admin/notification/list?page=' + currentPage + '&limit=' + pageSize;
    if (currentType) url += '&type=' + currentType;
    if (isRead !== '') url += '&is_read=' + isRead;

    // 显示骨架屏
    document.getElementById('tableBody').innerHTML = '<tr><td colspan="5" style="text-align:center;padding:48px 20px;"><div style="display:inline-block;width:64px;height:64px;line-height:64px;border-radius:50%;background:var(--color-bg-hover);margin-bottom:12px;"><i class="bi bi-hourglass-split" style="font-size:26px;color:var(--color-text-tertiary);"></i></div><p style="color:var(--color-text-secondary);font-size:13px;margin:0;">加载中...</p></td></tr>';

    adminFetch(url)
    .then(function(result) {
        if (result.code === 200) {
            var data = result.data;
            renderTable(data.list || []);
            renderPagination(data.total || 0);
            // 更新统计
            document.getElementById('totalCount').textContent = data.total || 0;
            document.getElementById('unreadCount').textContent = data.unreadCount || 0;
            document.getElementById('readCount').textContent = (data.total || 0) - (data.unreadCount || 0);
            // 重置选择
            clearSelection(false);
        } else {
            showToast(result.msg || '加载失败', 'danger');
            document.getElementById('tableBody').innerHTML = '<tr><td colspan="5" style="text-align:center;padding:40px;" class="text-muted">加载失败，请重试</td></tr>';
        }
    })
    .catch(function() {
        showToast('网络错误', 'danger');
        document.getElementById('tableBody').innerHTML = '<tr><td colspan="5" style="text-align:center;padding:40px;" class="text-muted">网络错误，请重试</td></tr>';
    });
}

/* ===== 表格渲染 ===== */

function renderTable(list) {
    var tbody = document.getElementById('tableBody');
    if (!list || list.length === 0) {
        var emptyMsg = '';
        var emptyIcon = 'bi-bell-slash';
        if (currentType) {
            var cfg = typeConfig[currentType];
            emptyMsg = '暂无' + (cfg ? cfg.label : '该类型') + '通知';
            emptyIcon = 'bi-' + (cfg ? cfg.icon : 'bell-slash');
        } else if (document.getElementById('filterRead').value === '0') {
            emptyMsg = '所有通知都已读';
            emptyIcon = 'bi-check2-all';
        } else {
            emptyMsg = '暂无通知';
            emptyIcon = 'bi-bell';
        }
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:60px 20px;"><div style="display:inline-block;width:64px;height:64px;line-height:64px;border-radius:50%;background:var(--color-bg-hover);margin-bottom:12px;"><i class="bi ' + emptyIcon + '" style="font-size:28px;color:var(--color-text-tertiary);"></i></div><p style="color:var(--color-text-secondary);font-size:14px;margin:0 0 4px;">' + emptyMsg + '</p><p style="color:var(--color-text-tertiary);font-size:12px;margin:0;">当有新的通知消息时会显示在这里</p></td></tr>';
        return;
    }

    var html = '';
    for (var i = 0; i < list.length; i++) {
        var item = list[i];
        var id = item.id;
        var type = item.type || 'system';
        var cfg = typeConfig[type] || typeConfig.system;
        var isUnread = item.is_read == 0;
        var title = item.title || '(无标题)';
        var content = item.content || '';
        var createTime = item.create_time || '-';
        var checked = selectedIds.indexOf(id) !== -1 ? ' checked' : '';

        // 时间格式化
        var displayTime = createTime.length > 16 ? createTime.substring(0, 16) : createTime;
        var relTime = relativeTime(createTime);

        html += '<tr class="notif-row' + (isUnread ? ' unread' : '') + '" id="notifRow' + id + '">';

        // 复选框
        html += '<td style="vertical-align:middle;">';
        html += '<input type="checkbox" class="form-check-input notif-checkbox" value="' + id + '"' + checked + ' onchange="onCheckChange(' + id + ', this)" style="margin:0;">';
        html += '</td>';

        // 类型图标
        html += '<td style="vertical-align:middle;">';
        html += '<div class="type-dot ' + cfg.cls + '" title="' + cfg.label + '"><i class="bi ' + cfg.icon + '"></i></div>';
        html += '</td>';

        // 通知信息（可点击查看详情）
        html += '<td style="vertical-align:middle;cursor:pointer;" onclick="openDetailModal(' + id + ')">';
        html += '<div class="notif-title">';
        if (isUnread) html += '<span class="unread-dot"></span>';
        html += escHtml(title);
        html += '</div>';
        if (content) {
            html += '<div class="notif-preview" title="' + escHtml(content) + '">' + escHtml(truncateText(content, 70)) + '</div>';
        }
        html += '</td>';

        // 时间
        html += '<td style="vertical-align:middle;">';
        html += '<span class="notif-time" title="' + displayTime + '">' + relTime + '</span>';
        html += '</td>';

        // 操作
        html += '<td style="vertical-align:middle;">';
        html += '<div class="action-group">';
        if (isUnread) {
            html += '<button class="btn btn-sm btn-outline-success" onclick="event.stopPropagation();markRead(' + id + ')"><i class="bi bi-check2"></i> 已读</button>';
        }
        html += '<button class="btn btn-sm btn-outline-info" onclick="event.stopPropagation();openDetailModal(' + id + ')"><i class="bi bi-eye"></i> 详情</button>';
        html += '<button class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation();deleteNotif(' + id + ')"><i class="bi bi-trash"></i> 删除</button>';
        html += '</div>';
        html += '</td>';

        html += '</tr>';
    }
    tbody.innerHTML = html;

    // 缓存数据
    for (var i = 0; i < list.length; i++) {
        notifCache[list[i].id] = list[i];
    }

    // 更新全选状态
    updateSelectAllState();
    updateBatchBar();
}

/* ===== 分页 ===== */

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
    html += '<option value="15"' + (pageSize === 15 ? ' selected' : '') + '>15 / 页</option>';
    html += '<option value="30"' + (pageSize === 30 ? ' selected' : '') + '>30 / 页</option>';
    html += '<option value="50"' + (pageSize === 50 ? ' selected' : '') + '>50 / 页</option>';
    html += '</select>';
    html += '</div>';
    container.innerHTML = html;
}

function goPage(p) { currentPage = p; loadData(); }
function changePageSize(size) { pageSize = parseInt(size); currentPage = 1; loadData(); }

/* ===== 筛选 ===== */

function switchFilter(type, read) {
    currentType = type || '';
    currentPage = 1;

    // 更新快捷筛选标签
    var pills = document.querySelectorAll('.quick-filters .filter-pill');
    for (var i = 0; i < pills.length; i++) {
        var pill = pills[i];
        var pillType = pill.getAttribute('data-type') || '';
        if (pillType === currentType) {
            pill.classList.add('active');
        } else {
            pill.classList.remove('active');
        }
    }

    // 更新已读筛选
    if (read !== undefined) {
        document.getElementById('filterRead').value = read;
    }

    loadData();
}

function onReadFilterChange() {
    currentPage = 1;
    loadData();
}

function resetFilter() {
    currentType = '';
    currentPage = 1;
    document.getElementById('filterRead').value = '';
    // 重置快捷标签
    var pills = document.querySelectorAll('.quick-filters .filter-pill');
    for (var i = 0; i < pills.length; i++) {
        pills[i].classList.remove('active');
        if (pills[i].getAttribute('data-type') === '' && pills[i].getAttribute('data-read') === '') {
            pills[i].classList.add('active');
        }
    }
    loadData();
}

/* ===== 批量操作 ===== */

function toggleSelectAll(checkbox) {
    selectedIds = [];
    var checkboxes = document.querySelectorAll('.notif-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = checkbox.checked;
        if (checkbox.checked) {
            selectedIds.push(parseInt(checkboxes[i].value));
        }
    }
    updateBatchBar();
}

function onCheckChange(id, checkbox) {
    if (checkbox.checked) {
        if (selectedIds.indexOf(id) === -1) selectedIds.push(id);
    } else {
        var idx = selectedIds.indexOf(id);
        if (idx !== -1) selectedIds.splice(idx, 1);
    }
    updateSelectAllState();
    updateBatchBar();
}

function updateSelectAllState() {
    var checkboxes = document.querySelectorAll('.notif-checkbox');
    var allCheckbox = document.getElementById('selectAll');
    if (checkboxes.length === 0) {
        allCheckbox.checked = false;
        allCheckbox.indeterminate = false;
        return;
    }
    var allChecked = true;
    var anyChecked = false;
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) { anyChecked = true; } else { allChecked = false; }
    }
    allCheckbox.checked = allChecked;
    allCheckbox.indeterminate = anyChecked && !allChecked;
}

function updateBatchBar() {
    var bar = document.getElementById('batchBar');
    var count = document.getElementById('batchCount');
    if (selectedIds.length > 0) {
        bar.classList.add('show');
        count.textContent = '已选 ' + selectedIds.length + ' 项';
    } else {
        bar.classList.remove('show');
    }
}

function clearSelection(resetCheckboxes) {
    if (resetCheckboxes !== false) {
        var allCheckbox = document.getElementById('selectAll');
        if (allCheckbox) { allCheckbox.checked = false; allCheckbox.indeterminate = false; }
        var checkboxes = document.querySelectorAll('.notif-checkbox');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = false;
        }
    }
    selectedIds = [];
    updateBatchBar();
}

function batchMarkRead() {
    if (selectedIds.length === 0) { showToast('请先选择通知', 'warning'); return; }
    var promises = [];
    for (var i = 0; i < selectedIds.length; i++) {
        promises.push(
            adminFetch('/admin/notification/read/' + selectedIds[i], { method: 'PUT' })
        );
    }
    Promise.all(promises)
    .then(function() {
        showToast('已标记 ' + selectedIds.length + ' 条通知为已读', 'success');
        loadData();
    })
    .catch(function() {
        showToast('部分操作失败', 'warning');
        loadData();
    });
}

function batchDelete() {
    if (selectedIds.length === 0) { showToast('请先选择通知', 'warning'); return; }
    if (!confirm('确定要删除选中的 ' + selectedIds.length + ' 条通知吗？此操作不可恢复！')) return;
    var promises = [];
    for (var i = 0; i < selectedIds.length; i++) {
        promises.push(
            adminFetch('/admin/notification/' + selectedIds[i], { method: 'DELETE' })
        );
    }
    Promise.all(promises)
    .then(function() {
        showToast('已删除 ' + selectedIds.length + ' 条通知', 'success');
        loadData();
    })
    .catch(function() {
        showToast('部分删除失败', 'warning');
        loadData();
    });
}

/* ===== 单条操作 ===== */

function markRead(id) {
    adminFetch('/admin/notification/read/' + id, { method: 'PUT' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('已标记为已读', 'success');
            // 局部更新行样式
            var row = document.getElementById('notifRow' + id);
            if (row) {
                row.classList.remove('unread');
                // 移除未读圆点
                var dot = row.querySelector('.unread-dot');
                if (dot) dot.remove();
                // 移除已读按钮
                var checkBtn = row.querySelector('button[onclick*="markRead"]');
                if (checkBtn) checkBtn.remove();
                // 更新标题字重
                var titleEl = row.querySelector('.notif-title');
                if (titleEl) titleEl.style.fontWeight = '500';
            }
            // 更新统计
            var total = parseInt(document.getElementById('totalCount').textContent) || 0;
            var unread = parseInt(document.getElementById('unreadCount').textContent) || 0;
            document.getElementById('unreadCount').textContent = Math.max(0, unread - 1);
            document.getElementById('readCount').textContent = total - Math.max(0, unread - 1);
        } else {
            showToast(result.msg || '操作失败', 'danger');
        }
    });
}

function markAllRead() {
    if (!confirm('确定将所有通知标记为已读吗？')) return;
    adminFetch('/admin/notification/read-all', { method: 'PUT' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('全部已读', 'success');
            loadData();
        } else {
            showToast(result.msg || '操作失败', 'danger');
        }
    });
}

function deleteNotif(id) {
    if (!confirm('确定要删除该通知吗？此操作不可恢复！')) return;
    adminFetch('/admin/notification/' + id, { method: 'DELETE' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('删除成功', 'success');
            var row = document.getElementById('notifRow' + id);
            if (row) {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                row.style.transition = 'all 0.3s ease';
                setTimeout(function() { loadData(); }, 300);
            } else {
                loadData();
            }
        } else {
            showToast(result.msg || '删除失败', 'danger');
        }
    });
}

/* ===== 详情弹窗 ===== */

var detailModal = null;
function openDetailModal(id) {
    if (!detailModal) detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
    currentDetailId = id;

    // 优先从缓存获取
    var item = notifCache[id];
    if (item) {
        showDetailContent(id, item);
        return;
    }

    // 缓存未命中，通过API获取
    adminFetch('/admin/notification/list?page=1&limit=1&keyword=' + id)
    .then(function(result) {
        if (result.code === 200 && result.data.list && result.data.list.length > 0) {
            var found = null;
            var list = result.data.list;
            for (var i = 0; i < list.length; i++) {
                if (list[i].id == id) { found = list[i]; break; }
            }
            if (found) {
                notifCache[id] = found;
                showDetailContent(id, found);
            } else {
                showToast('通知不存在', 'danger');
            }
        } else {
            showToast('通知不存在', 'danger');
        }
    })
    .catch(function() { showToast('加载详情失败', 'danger'); });
}

function showDetailContent(id, item) {
    var cfg = typeConfig[item.type] || typeConfig.system;
    document.getElementById('detailTitle').textContent = item.title || '通知详情';
    document.getElementById('detailType').textContent = cfg.label;
    document.getElementById('detailTime').textContent = item.create_time || '-';
    document.getElementById('detailStatus').textContent = item.is_read == 0 ? '未读' : '已读';
    document.getElementById('detailContent').textContent = item.content || '(无内容)';

    // 跳转链接
    var linkEl = document.getElementById('detailLink');
    if (item.link) {
        linkEl.href = item.link;
        linkEl.style.display = '';
    } else {
        linkEl.style.display = 'none';
    }

    // 自动标记已读
    if (item.is_read == 0) {
        adminFetch('/admin/notification/read/' + id, { method: 'PUT' })
        .then(function() {
            if (notifCache[id]) notifCache[id].is_read = 1;
            var row = document.getElementById('notifRow' + id);
            if (row) {
                row.classList.remove('unread');
                var dot = row.querySelector('.unread-dot');
                if (dot) dot.remove();
                var checkBtn = row.querySelector('button[onclick*="markRead"]');
                if (checkBtn) checkBtn.remove();
            }
            // 更新统计
            var total = parseInt(document.getElementById('totalCount').textContent) || 0;
            var unread = parseInt(document.getElementById('unreadCount').textContent) || 0;
            document.getElementById('unreadCount').textContent = Math.max(0, unread - 1);
            document.getElementById('readCount').textContent = total - Math.max(0, unread - 1);
        })
        .catch(function() {});
    }

    detailModal.show();
}

function deleteDetailNotif() {
    if (!currentDetailId) return;
    if (!confirm('确定要删除该通知吗？此操作不可恢复！')) return;
    adminFetch('/admin/notification/' + currentDetailId, { method: 'DELETE' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('删除成功', 'success');
            detailModal.hide();
            loadData();
        } else {
            showToast(result.msg || '删除失败', 'danger');
        }
    });
}

/* ===== 发送通知 ===== */

var sendModal = null;

function selectSendType(type, el) {
    document.getElementById('sendType').value = type;
    var options = document.querySelectorAll('.type-option');
    for (var i = 0; i < options.length; i++) {
        options[i].classList.remove('selected');
    }
    el.classList.add('selected');
}

function openSendModal() {
    if (!sendModal) sendModal = new bootstrap.Modal(document.getElementById('sendModal'));
    // 重置表单
    document.getElementById('sendTitle').value = '';
    document.getElementById('sendContent').value = '';
    document.getElementById('sendLink').value = '';
    // 重置类型选择
    selectSendType('system', document.querySelector('.type-option[data-type="system"]'));
    // 加载管理员列表
    adminFetch('/admin/notification/admin-list')
    .then(function(result) {
        if (result.code === 200) {
            var sel = document.getElementById('sendAdminId');
            sel.innerHTML = '';
            for (var i = 0; i < result.data.length; i++) {
                var a = result.data[i];
                var opt = document.createElement('option');
                opt.value = a.id;
                var label = a.id === 0 ? '全体管理员' : (a.realname || a.username) + ' (ID:' + a.id + ')';
                opt.textContent = label;
                sel.appendChild(opt);
            }
        }
    });
    sendModal.show();
}

function submitSend() {
    var adminId = document.getElementById('sendAdminId').value;
    var type = document.getElementById('sendType').value;
    var title = document.getElementById('sendTitle').value.trim();
    var content = document.getElementById('sendContent').value.trim();
    var link = document.getElementById('sendLink').value.trim();

    if (!title) { showToast('通知标题不能为空', 'danger'); return; }

    var sendBtn = document.querySelector('#sendModal .btn-primary');
    sendBtn.disabled = true;
    sendBtn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:14px;height:14px;"></span> 发送中...';

    adminFetch('/admin/notification/send', {
        method: 'POST',
        body: JSON.stringify({ admin_id: parseInt(adminId), type: type, title: title, content: content, link: link })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast('发送成功', 'success');
            sendModal.hide();
            loadData();
        } else {
            showToast(result.msg || '发送失败', 'danger');
        }
    })
    .catch(function() {
        showToast('网络错误', 'danger');
    })
    .finally(function() {
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="bi bi-send"></i> 发送';
    });
}

/* ===== 初始化 ===== */

document.addEventListener('DOMContentLoaded', function() {
    loadData();

    // 检查是否超级管理员，添加发送按钮
    try {
        var userInfo = JSON.parse(localStorage.getItem('admin_user') || '{}');
        // 如果 localStorage 没有，尝试从父页面读取
        if (!userInfo.id) {
            var parentPerms = localStorage.getItem('admin_permissions');
            if (parentPerms) {
                var perms = JSON.parse(parentPerms);
                // 如果有通知发送权限或超级管理员标志
                userInfo.is_super_admin = perms.indexOf('notification.send') !== -1 || perms.indexOf('*') !== -1;
            }
        }
        if (userInfo.is_super_admin) {
            var actions = document.getElementById('headerActions');
            var btn = document.createElement('button');
            btn.className = 'btn btn-primary btn-sm';
            btn.innerHTML = '<i class="bi bi-send"></i> 发送通知';
            btn.onclick = openSendModal;
            actions.insertBefore(btn, actions.firstChild);
        }
    } catch(e) {}
});
</script>

</body>
</html>
