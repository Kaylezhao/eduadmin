<?php /*a:2:{s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\model\builder.html";i:1778680052;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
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
