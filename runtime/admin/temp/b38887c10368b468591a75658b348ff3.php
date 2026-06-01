<?php /*a:2:{s:69:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\config\index.html";i:1778710375;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统配置 - EduAdmin</title>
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
.config-layout {
    background: var(--color-bg-container);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-card);
    display: grid;
    grid-template-columns: 210px 1fr;
    min-height: 520px;
    overflow: hidden;
}
.config-sidebar {
    border-right: 1px solid var(--color-border-light);
    padding: 8px 0;
    background: var(--color-bg-hover);
}
.config-nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 20px;
    color: var(--color-text-secondary);
    text-decoration: none;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    font-size: 13.5px;
    font-family: var(--font);
    font-weight: 500;
    transition: all var(--transition);
    border-left: 3px solid transparent;
}
.config-nav-item i { font-size: 16px; }
.config-nav-item:hover {
    color: var(--color-primary);
    background: var(--color-primary-bg);
}
.config-nav-item.active {
    color: var(--color-primary);
    background: var(--color-primary-bg);
    border-left-color: var(--color-primary);
}
.config-content { display: none; padding: 24px; }
.config-content.active { display: block; }
.config-section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--color-border-light);
}
.config-section-title { font-size: 15px; font-weight: 600; color: var(--color-text-heading); }
.config-form-item { margin-bottom: 18px; }
.config-form-item label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: var(--color-text-secondary);
    margin-bottom: 6px;
}
.config-form-item label.required::after { content: ' *'; color: var(--color-error); }
.config-form-item .form-hint {
    font-size: 12px;
    color: var(--color-text-tertiary);
    margin-top: 5px;
}
.toggle-switch {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}
.toggle-input {
    width: 40px; height: 22px;
    appearance: none; -webkit-appearance: none;
    background: var(--color-border);
    border-radius: 11px;
    position: relative;
    cursor: pointer;
    transition: background var(--transition);
    flex-shrink: 0;
}
.toggle-input:checked { background: var(--color-primary); }
.toggle-input::after {
    content: '';
    position: absolute;
    width: 16px; height: 16px;
    border-radius: 50%;
    background: var(--color-bg-container);
    top: 3px; left: 3px;
    box-shadow: 0 1px 4px rgba(0,0,0,.15);
    transition: transform var(--transition);
}
.toggle-input:checked::after { transform: translateX(18px); }
</style>

</head>
<body>
    
<div class="config-layout">
    <!-- 左侧导航 -->
    <div class="config-sidebar">
        <button class="config-nav-item active" onclick="switchTab('base',this)">
            <i class="bi bi-gear-fill"></i> 网站信息
        </button>
        <button class="config-nav-item" onclick="switchTab('seo',this)">
            <i class="bi bi-search"></i> SEO 设置
        </button>
        <button class="config-nav-item" onclick="switchTab('upload',this)">
            <i class="bi bi-cloud-arrow-up"></i> 上传设置
        </button>
        <button class="config-nav-item" onclick="switchTab('email',this)">
            <i class="bi bi-envelope"></i> 邮件设置
        </button>
        <button class="config-nav-item" onclick="switchTab('safe',this)">
            <i class="bi bi-shield-check"></i> 安全设置
        </button>
        <button class="config-nav-item" onclick="switchTab('custom',this)">
            <i class="bi bi-braces"></i> 自定义变量
        </button>
    </div>

    <!-- 右侧内容 -->
    <div>
        <!-- 网站信息 -->
        <div id="tab-base" class="config-content active">
            <div class="config-section-header">
                <span class="config-section-title">网站信息</span>
                <button class="btn btn-primary btn-sm" onclick="saveConfig()">
                    <i class="bi bi-check-lg"></i> 保存配置
                </button>
            </div>
            <div class="config-form-item">
                <label class="required">站点状态</label>
                <label class="toggle-switch">
                    <input type="checkbox" class="toggle-input" data-code="site_status" checked onchange="document.getElementById('siteStatusLabel').textContent=this.checked?'网站正常开放':'网站已关闭'">
                    <span id="siteStatusLabel">网站正常开放</span>
                </label>
            </div>
            <div class="config-form-item">
                <label class="required">网站简称</label>
                <input type="text" class="form-control form-control-sm" data-code="site_name" value="" placeholder="例如：EduAdmin">
                <div class="form-hint">显示在浏览器标题栏和导航栏的网站名称</div>
            </div>
            <div class="config-form-item">
                <label>网站 Logo</label>
                <div style="display:flex;align-items:center;gap:12px;">
                    <img id="logoPreview" src="" style="max-width:180px;max-height:50px;display:none;border:1px solid var(--color-border);border-radius:4px;padding:4px;">
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <div>
                            <input type="file" id="logoFileInput" accept="image/*" style="display:none;" onchange="uploadLogo(this)">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('logoFileInput').click()">
                                <i class="bi bi-upload"></i> 选择上传
                            </button>
                        </div>
                        <input type="hidden" data-code="site_logo" id="siteLogoUrl" value="">
                        <input type="text" class="form-control form-control-sm" id="siteLogoText" placeholder="或手动输入 Logo URL" style="width:260px;" onchange="syncLogoInput()">
                    </div>
                </div>
                <div class="form-hint">建议尺寸 200x60px，支持 JPG/PNG/GIF/WebP/SVG</div>
            </div>
            <div class="config-form-item">
                <label>浏览器图标 (Favicon)</label>
                <div style="display:flex;align-items:center;gap:12px;">
                    <img id="faviconPreview" src="" style="width:32px;height:32px;display:none;border:1px solid var(--color-border);border-radius:4px;">
                    <div>
                        <input type="file" id="faviconFileInput" accept="image/*,.ico" style="display:none;" onchange="uploadFavicon(this)">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('faviconFileInput').click()">
                            <i class="bi bi-upload"></i> 选择上传
                        </button>
                        <input type="text" class="form-control form-control-sm mt-2" data-code="site_favicon" placeholder="/favicon.ico 或手动输入路径" style="width:260px;">
                    </div>
                </div>
                <div class="form-hint">显示在浏览器标签页上的小图标，建议 32x32px</div>
            </div>
            <div class="config-form-item">
                <label>网站网址</label>
                <input type="text" class="form-control form-control-sm" data-code="site_url" value="" placeholder="例如：https://www.example.com">
                <div class="form-hint">网站完整的访问地址，用于生成链接和 Sitemap</div>
            </div>
            <div class="config-form-item">
                <label>版权信息</label>
                <input type="text" class="form-control form-control-sm" data-code="site_copyright" value="" placeholder="Copyright © 2024 某某公司 版权所有">
            </div>
            <div class="config-form-item">
                <label>ICP 备案号</label>
                <div style="display:flex;gap:8px;align-items:center;">
                    <input type="text" class="form-control form-control-sm" data-code="site_icp" value="" placeholder="例如：京ICP备XXXXXXXX号" style="flex:1;">
                    <span style="font-size:12px;color:var(--color-text-tertiary);white-space:nowrap;">显示在网站底部</span>
                </div>
            </div>
            <div class="config-form-item">
                <label>公安备案号</label>
                <input type="text" class="form-control form-control-sm" data-code="site_gongan" value="" placeholder="例如：京公网安备 XXXXXXXXXXXX号">
                <div class="form-hint">公安机关备案号，留空则不显示</div>
            </div>
            <div class="config-form-item">
                <label>关闭提示语</label>
                <textarea class="form-control form-control-sm" rows="2" data-code="site_close_tip" placeholder="网站维护中，请稍后再访问..."></textarea>
                <div class="form-hint">网站关闭时显示的提示信息</div>
            </div>
        </div>

        <!-- SEO设置 -->
        <div id="tab-seo" class="config-content">
            <div class="config-section-header">
                <span class="config-section-title" data-i18n="config.seo_settings">SEO 设置</span>
                <button class="btn btn-primary btn-sm" onclick="saveConfig()" data-i18n="config.save_config">
                    <i class="bi bi-check-lg"></i> 保存配置
                </button>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.seo_title">网站标题</label>
                <input type="text" class="form-control form-control-sm" data-code="seo_title" value="">
            </div>
            <div class="config-form-item">
                <label data-i18n="config.seo_keywords">关键词 Keywords</label>
                <input type="text" class="form-control form-control-sm" data-code="seo_keywords" value="">
                <div class="form-hint" data-i18n="config.keywords_hint">多个关键词用英文逗号分隔</div>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.seo_description">网站描述 Description</label>
                <textarea class="form-control form-control-sm" rows="3" data-code="seo_description"></textarea>
                <div class="form-hint" data-i18n="config.seo_desc_hint">建议 120 字以内，提升搜索引擎收录</div>
            </div>
        </div>

        <!-- 上传设置 -->
        <div id="tab-upload" class="config-content">
            <div class="config-section-header">
                <span class="config-section-title" data-i18n="config.upload_settings">上传设置</span>
                <button class="btn btn-primary btn-sm" onclick="saveConfig()" data-i18n="config.save_config">
                    <i class="bi bi-check-lg"></i> 保存配置
                </button>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.upload_dir">上传目录</label>
                <input type="text" class="form-control form-control-sm" data-code="upload_dir" value="">
            </div>
            <div class="config-form-item">
                <label data-i18n="config.upload_types">允许文件类型</label>
                <input type="text" class="form-control form-control-sm" data-code="upload_types" value="">
                <div class="form-hint" data-i18n="config.upload_types_hint">多种类型用英文逗号分隔</div>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.max_file_size">最大文件大小（MB）</label>
                <input type="number" class="form-control form-control-sm" data-code="upload_max_size" value="" style="max-width:120px;">
            </div>
            <div class="config-form-item">
                <label data-i18n="config.image_compress">图片压缩</label>
                <label class="toggle-switch">
                    <input type="checkbox" class="toggle-input" data-code="upload_compress" checked>
                    <span data-i18n="config.auto_compress">上传时自动压缩图片</span>
                </label>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.image_watermark">图片水印</label>
                <label class="toggle-switch">
                    <input type="checkbox" class="toggle-input" data-code="upload_watermark">
                    <span data-i18n="config.auto_watermark">上传图片时自动添加水印</span>
                </label>
            </div>
        </div>

        <!-- 邮件设置 -->
        <div id="tab-email" class="config-content">
            <div class="config-section-header">
                <span class="config-section-title" data-i18n="config.email_settings">邮件设置</span>
                <button class="btn btn-primary btn-sm" onclick="saveConfig()" data-i18n="config.save_config">
                    <i class="bi bi-check-lg"></i> 保存配置
                </button>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 20px;">
                <div class="config-form-item">
                    <label data-i18n="config.smtp_host">SMTP 服务器</label>
                    <input type="text" class="form-control form-control-sm" data-code="smtp_host" value="">
                </div>
                <div class="config-form-item">
                    <label data-i18n="config.smtp_port">SMTP 端口</label>
                    <input type="number" class="form-control form-control-sm" data-code="smtp_port" value="">
                </div>
                <div class="config-form-item">
                    <label data-i18n="config.smtp_user">发件人邮箱</label>
                    <input type="email" class="form-control form-control-sm" data-code="smtp_user" value="">
                </div>
                <div class="config-form-item">
                    <label data-i18n="config.smtp_pass">邮箱密码</label>
                    <input type="password" class="form-control form-control-sm" data-code="smtp_pass" value="">
                </div>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.ssl_encrypt">SSL 加密</label>
                <label class="toggle-switch">
                    <input type="checkbox" class="toggle-input" data-code="smtp_ssl" checked>
                    <span data-i18n="config.ssl_enable">开启 SSL 加密传输</span>
                </label>
            </div>
            <div class="config-form-item">
                <button class="btn btn-default btn-sm" onclick="testEmail()" data-i18n="config.send_test_email">
                    <i class="bi bi-send"></i> 发送测试邮件
                </button>
            </div>
        </div>

        <!-- 安全设置 -->
        <div id="tab-safe" class="config-content">
            <div class="config-section-header">
                <span class="config-section-title" data-i18n="config.security_settings">安全设置</span>
                <button class="btn btn-primary btn-sm" onclick="saveConfig()" data-i18n="config.save_config">
                    <i class="bi bi-check-lg"></i> 保存配置
                </button>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 20px;">
                <div class="config-form-item">
                    <label data-i18n="config.login_max_attempts">登录失败上限（次）</label>
                    <input type="number" class="form-control form-control-sm" data-code="login_max_attempts" value="">
                    <div class="form-hint" data-i18n="config.login_max_hint">超过此次数将临时锁定账号</div>
                </div>
                <div class="config-form-item">
                    <label data-i18n="config.login_lock_duration">锁定时长（分钟）</label>
                    <input type="number" class="form-control form-control-sm" data-code="login_lock_duration" value="">
                </div>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.login_captcha">登录验证码</label>
                <label class="toggle-switch">
                    <input type="checkbox" class="toggle-input" data-code="login_captcha" checked>
                    <span data-i18n="config.captcha_enable">后台登录开启图形验证码</span>
                </label>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.operation_log">操作日志</label>
                <label class="toggle-switch">
                    <input type="checkbox" class="toggle-input" data-code="admin_log" checked>
                    <span data-i18n="config.log_enable">记录管理员操作日志</span>
                </label>
            </div>
            <div class="config-form-item">
                <label data-i18n="config.ip_whitelist">IP 白名单</label>
                <textarea class="form-control form-control-sm" rows="3" data-code="ip_whitelist" placeholder="每行一个 IP 地址，留空则不限制" data-i18n-placeholder="config.ip_whitelist_placeholder"></textarea>
                <div class="form-hint" data-i18n="config.ip_whitelist_hint">仅允许白名单 IP 访问后台，留空则不限制</div>
            </div>
        </div>

        <!-- 自定义变量 -->
        <div id="tab-custom" class="config-content">
            <div class="config-section-header">
                <span class="config-section-title">自定义变量</span>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshCustomVars()">
                        <i class="bi bi-arrow-repeat"></i> 刷新
                    </button>
                    <button class="btn btn-primary btn-sm" onclick="openAddCustomVar()">
                        <i class="bi bi-plus-lg"></i> 添加变量
                    </button>
                </div>
            </div>
            <div class="form-hint" style="margin-bottom:12px;">自定义键值对变量，可在模板中用 <code>{$config.code}</code> 或 <code>{:config('code')}</code> 调用</div>
            <table class="table table-hover cl-table">
                <thead>
                    <tr>
                        <th style="width:50px;">#</th>
                        <th style="width:180px;">变量名</th>
                        <th style="width:220px;">变量标识</th>
                        <th style="width:100px;">类型</th>
                        <th>变量值</th>
                        <th style="width:60px;">排序</th>
                        <th style="width:180px;">操作</th>
                    </tr>
                </thead>
                <tbody id="customVarBody">
                    <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--color-text-tertiary);">加载中...</td></tr>
                </tbody>
            </table>
            <div class="cl-pagination" id="customPagination"></div>
        </div>
    </div>
</div>

<!-- 自定义变量弹窗 -->
<div class="modal fade" id="customVarModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customVarModalTitle">添加自定义变量</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <input type="hidden" id="customVarId">
                <!-- 基本信息区 -->
                <div class="form-section-title"><i class="bi bi-info-circle"></i> 基本信息</div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">变量名称</label>
                        <input type="text" class="form-control" id="customVarName" placeholder="例如：公司地址">
                        <div class="form-hint">中文显示名，便于识别</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">变量标识</label>
                        <input type="text" class="form-control" id="customVarCode" placeholder="例如：company_address">
                        <div class="form-hint">英文唯一标识，模板调用名</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">变量类型</label>
                        <select class="form-select" id="customVarType">
                            <option value="text">文本(text)</option>
                            <option value="textarea">多行文本(textarea)</option>
                            <option value="number">数字(number)</option>
                            <option value="image">图片(image)</option>
                            <option value="url">链接(url)</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">变量分组</label>
                        <select class="form-select" id="customVarGroup">
                            <option value="custom">自定义变量</option>
                            <option value="contact">联系方式</option>
                            <option value="social">社交媒体</option>
                            <option value="other">其他</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">排序</label>
                        <input type="number" class="form-control" id="customVarSort" value="0" min="0">
                    </div>
                </div>
                <!-- 内容区 -->
                <div class="form-section-title"><i class="bi bi-pencil-square"></i> 内容</div>
                <div class="mb-3">
                    <label class="form-label">变量值</label>
                    <textarea class="form-control" id="customVarValue" rows="3" placeholder="变量值内容"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">备注说明</label>
                    <input type="text" class="form-control" id="customVarRemark" placeholder="备注说明（可选）">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary" id="btnSaveVar" onclick="saveCustomVar()">保存</button>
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
var currentGroup = 'base';

// getToken / getMsg 已由 common.js 提供

// XSS 安全的 HTML 转义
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

function escapeHtml(str) {
    if (!str) return '';
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function switchTab(tabId, btn) {
    currentGroup = tabId;
    document.querySelectorAll('.config-content').forEach(function(el) { el.classList.remove('active'); });
    document.getElementById('tab-' + tabId).classList.add('active');
    document.querySelectorAll('.config-nav-item').forEach(function(el) { el.classList.remove('active'); });
    btn.classList.add('active');
    loadGroupConfig(tabId);
}

// 按分组加载配置
function loadGroupConfig(group) {
    adminFetch('/admin/config/getByGroup/' + group)
    .then(function(r) { return r; })
    .then(function(result) {
        if (result.code === 200) {
            var configs = result.data || {};
            fillFormValues(group, configs);
        }
    })
    .catch(function() {});
}

// 填充表单值
function fillFormValues(group, configs) {
    var container = document.getElementById('tab-' + group);
    if (!container) return;
    var inputs = container.querySelectorAll('input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="hidden"], textarea');
    inputs.forEach(function(input) {
        var code = input.getAttribute('data-code');
        if (!code) return;
        if (configs[code] !== undefined && configs[code] !== null) {
            input.value = configs[code];
        }
    });
    // Logo 预览
    if (configs['site_logo']) {
        var logoPreview = document.getElementById('logoPreview');
        if (logoPreview) { logoPreview.src = configs['site_logo']; logoPreview.style.display = 'block'; }
        var logoText = document.getElementById('siteLogoText');
        if (logoText && !logoText.value) logoText.value = configs['site_logo'];
    }
    // Favicon 预览
    if (configs['site_favicon']) {
        var favPreview = document.getElementById('faviconPreview');
        if (favPreview) { favPreview.src = configs['site_favicon']; favPreview.style.display = 'block'; }
    }
    var toggles = container.querySelectorAll('input[type="checkbox"]');
    toggles.forEach(function(input) {
        var code = input.getAttribute('data-code');
        if (!code) return;
        input.checked = configs[code] == 1 || configs[code] === '1' || configs[code] === true;
    });
    // 站点状态标签同步
    var statusToggle = container.querySelector('input[data-code="site_status"]');
    if (statusToggle) {
        document.getElementById('siteStatusLabel').textContent = statusToggle.checked ? '网站正常开放' : '网站已关闭';
    }
}

// Logo 文本输入同步
function syncLogoInput() {
    var val = document.getElementById('siteLogoText').value.trim();
    document.getElementById('siteLogoUrl').value = val;
    if (val) {
        var preview = document.getElementById('logoPreview');
        preview.src = val;
        preview.style.display = 'block';
    } else {
        document.getElementById('logoPreview').style.display = 'none';
    }
}

// 保存当前分组的配置
function saveConfig() {
    var container = document.getElementById('tab-' + currentGroup);
    var data = {};
    var inputs = container.querySelectorAll('input[type="text"], input[type="email"], input[type="number"], input[type="hidden"], textarea');
    inputs.forEach(function(input) {
        var code = input.getAttribute('data-code');
        if (!code) return;
        data[code] = input.value;
    });
    var toggles = container.querySelectorAll('input[type="checkbox"]');
    toggles.forEach(function(input) {
        var code = input.getAttribute('data-code');
        if (!code) return;
        data[code] = input.checked ? 1 : 0;
    });

    adminFetch('/admin/config/batch-update', {
        method: 'POST',
        body: JSON.stringify({ data: data, group: currentGroup })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast('保存成功', 'success');
        } else {
            showToast(getMsg(result), 'error');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

function testEmail() {
    showToast('测试邮件功能开发中', 'info');
}

function uploadLogo(input) {
    var file = input.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) { showToast('Logo 不能超过 2MB', 'warning'); input.value = ''; return; }
    if (!/^image\/(jpeg|png|gif|webp|svg)/.test(file.type)) { showToast('仅支持 JPG/PNG/GIF/WebP/SVG 图片', 'warning'); input.value = ''; return; }

    var formData = new FormData();
    formData.append('file', file);

    uploadFetch('/admin/attachment/upload', formData)
    .then(function(result) {
        if (result.code === 200 && result.data && result.data.url) {
            document.getElementById('siteLogoUrl').value = result.data.url;
            var preview = document.getElementById('logoPreview');
            preview.src = result.data.url;
            preview.style.display = 'block';
            showToast('Logo 上传成功');
        } else {
            showToast(result.message || 'Logo 上传失败', 'danger');
        }
    }).catch(function() {
        showToast('网络错误', 'danger');
    });

    input.value = '';
}

/* ========== Favicon 上传 ========== */
function uploadFavicon(input) {
    var file = input.files[0];
    if (!file) return;

    if (file.size > 512 * 1024) { showToast('Favicon 不能超过 512KB', 'warning'); input.value = ''; return; }

    var formData = new FormData();
    formData.append('file', file);

    uploadFetch('/admin/attachment/upload', formData)
    .then(function(result) {
        if (result.code === 200 && result.data && result.data.url) {
            var favInputs = document.querySelectorAll('#tab-base input[data-code="site_favicon"]');
            if (favInputs.length > 0) favInputs[0].value = result.data.url;
            var preview = document.getElementById('faviconPreview');
            preview.src = result.data.url;
            preview.style.display = 'block';
            showToast('Favicon 上传成功');
        } else {
            showToast(result.message || '上传失败', 'danger');
        }
    }).catch(function() {
        showToast('网络错误', 'danger');
    });

    input.value = '';
}

/* ========== 自定义变量 CRUD ========== */
var customPage = 1;
var customPageSize = 15;

function loadCustomVars() {
    if (currentGroup !== 'custom') return;
    var url = '/admin/config/list?page=' + customPage + '&page_size=' + customPageSize + '&group=custom,contact,social,other';
    adminFetch(url)
    .then(function(result) {
        if (result.code === 200) {
            renderCustomVars(result.data.list || [], result.data.total || 0);
        } else {
            showToast(result.message || '加载失败', 'danger');
        }
    })
    .catch(function() { document.getElementById('customVarBody').innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px;color:var(--color-error);">加载失败</td></tr>'; });
}

function refreshCustomVars() {
    customPage = 1;
    loadCustomVars();
}

function renderCustomVars(list, total) {
    var tbody = document.getElementById('customVarBody');
    if (!list || list.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px;color:var(--color-text-tertiary);">暂无自定义变量，点击「添加变量」开始创建</td></tr>';
        document.getElementById('customPagination').innerHTML = '';
        return;
    }
    var html = '';
    for (var i = 0; i < list.length; i++) {
        var item = list[i];
        var displayValue = item.value || '';
        if (displayValue.length > 60) displayValue = displayValue.substring(0, 60) + '...';
        var groupLabel = item.group || 'custom';
        html += '<tr>'
            + '<td>' + item.id + '</td>'
            + '<td><strong>' + escapeHtml(item.name || '') + '</strong></td>'
            + '<td>'
            +   '<code style="cursor:pointer;background:var(--color-bg-hover);padding:2px 6px;border-radius:3px;font-size:12px;" '
            +   'title="点击复制" onclick="copyCode(\'' + escapeHtml(item.code) + '\')">{$' + escapeHtml(item.code) + '}</code>'
            +   ' <button class="btn btn-sm btn-link p-0" onclick="copyCode(\'' + escapeHtml(item.code) + '\')" title="复制标签"><i class="bi bi-clipboard"></i></button>'
            + '</td>'
            + '<td><span style="display:inline-block;padding:2px 8px;background:var(--color-bg-hover);border:1px solid var(--color-border);border-radius:4px;font-size:11px;color:var(--color-text-secondary);">' + escapeHtml(item.type || 'text') + '</span></td>'
            + '<td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;" title="' + escapeHtml(item.value || '') + '">' + displayValue + '</td>'
            + '<td>' + (item.sort || 0) + '</td>'
            + '<td>'
            +   '<button class="btn btn-sm btn-outline-primary" onclick="openEditCustomVar(' + item.id + ')"><i class="bi bi-pencil"></i> 编辑</button> '
            +   '<button class="btn btn-sm btn-outline-danger" onclick="deleteCustomVar(' + item.id + ',\'' + escAttr(item.name || '') + '\')"><i class="bi bi-trash"></i> 删除</button>'
            + '</td>'
            + '</tr>';
    }
    tbody.innerHTML = html;

    // 分页
    var totalPages = Math.ceil(total / customPageSize);
    var pagHtml = '<span class="cl-pagination-total">共 <strong>' + total + '</strong> 个变量</span>';
    if (totalPages > 1) {
        pagHtml += '<div class="cl-pagination-right"><nav><ul class="pagination pagination-sm" style="margin:0;">';
        for (var p = 1; p <= totalPages; p++) {
            pagHtml += '<li class="page-item ' + (p === customPage ? 'active' : '') + '"><a class="page-link" href="javascript:void(0)" onclick="customPage=' + p + ';loadCustomVars()">' + p + '</a></li>';
        }
        pagHtml += '</ul></nav></div>';
    }
    document.getElementById('customPagination').innerHTML = pagHtml;
}

function copyCode(code) {
    var text = '{$' + code + '}';
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
            showToast('已复制: ' + text, 'success');
        });
    } else {
        // fallback
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        showToast('已复制: ' + text, 'success');
    }
}

function openAddCustomVar() {
    document.getElementById('customVarId').value = '';
    document.getElementById('customVarModalTitle').textContent = '添加自定义变量';
    document.getElementById('customVarName').value = '';
    document.getElementById('customVarCode').value = '';
    document.getElementById('customVarValue').value = '';
    document.getElementById('customVarRemark').value = '';
    document.getElementById('customVarSort').value = 0;
    document.getElementById('customVarType').value = 'text';
    document.getElementById('customVarGroup').value = 'custom';
    document.getElementById('btnSaveVar').textContent = '保存';

    var modalEl = document.getElementById('customVarModal');
    var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    modal.show();
}

function openEditCustomVar(id) {
    adminFetch('/admin/config/' + id)
    .then(function(result) {
        if (result.code !== 200) { showToast(result.message || '加载失败', 'danger'); return; }
        var data = result.data;
        document.getElementById('customVarId').value = data.id;
        document.getElementById('customVarModalTitle').textContent = '编辑自定义变量';
        document.getElementById('customVarName').value = data.name || '';
        document.getElementById('customVarCode').value = data.code || '';
        document.getElementById('customVarValue').value = data.value || '';
        document.getElementById('customVarRemark').value = data.remark || '';
        document.getElementById('customVarSort').value = data.sort || 0;
        document.getElementById('customVarType').value = data.type || 'text';
        document.getElementById('customVarGroup').value = data.group || 'custom';
        document.getElementById('btnSaveVar').textContent = '更新';

        var modalEl = document.getElementById('customVarModal');
        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

function saveCustomVar() {
    var id = document.getElementById('customVarId').value;
    var name = document.getElementById('customVarName').value.trim();
    var code = document.getElementById('customVarCode').value.trim();
    var value = document.getElementById('customVarValue').value;
    var remark = document.getElementById('customVarRemark').value.trim();
    var sort = parseInt(document.getElementById('customVarSort').value) || 0;
    var type = document.getElementById('customVarType').value;
    var group = document.getElementById('customVarGroup').value;

    if (!name) { showToast('请输入变量名称', 'warning'); return; }
    if (!code) { showToast('请输入变量标识', 'warning'); return; }
    if (!/^[a-zA-Z_][a-zA-Z0-9_]*$/.test(code)) { showToast('变量标识只能包含字母、数字和下划线，且以字母或下划线开头', 'warning'); return; }

    var data = { name: name, code: code, value: value, remark: remark, sort: sort, type: type, group: group };

    var url = id ? '/admin/config/' + id : '/admin/config';
    var method = id ? 'PUT' : 'POST';

    document.getElementById('btnSaveVar').disabled = true;

    adminFetch(url, { method: method, body: JSON.stringify(data) })
    .then(function(result) {
        if (result.code === 200) {
            showToast(id ? '更新成功' : '创建成功', 'success');
            var modalEl = document.getElementById('customVarModal');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            refreshCustomVars();
        } else {
            showToast(result.message || '操作失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); })
    .finally(function() { document.getElementById('btnSaveVar').disabled = false; });
}

function deleteCustomVar(id, name) {
    if (!confirm('确定要删除变量「' + name + '」吗？此操作不可恢复。')) return;

    adminFetch('/admin/config/' + id, { method: 'DELETE' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('已删除', 'success');
            refreshCustomVars();
        } else {
            showToast(result.message || '删除失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

// 切换到自定义变量 tab 时自动加载
var _origSwitchTab = switchTab;
switchTab = function(tabId, btn) {
    _origSwitchTab(tabId, btn);
    if (tabId === 'custom') {
        loadCustomVars();
    }
};

// showToast 由 common.js 统一提供

document.addEventListener('DOMContentLoaded', function() {
    loadGroupConfig('base');
});
</script>

</body>
</html>
