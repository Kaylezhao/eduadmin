<?php /*a:2:{s:74:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\cms_content\index.html";i:1778767652;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS内容管理 - EduAdmin</title>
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
    
<!-- 筛选栏 -->
<div class="filter-bar" id="filterBar">
    <div class="filter-item">
        <span class="filter-label">栏目</span>
        <select class="form-select form-select-sm" id="searchChannel" style="width:150px;">
            <option value="">所有栏目</option>
        </select>
    </div>
    <div class="filter-item">
        <span class="filter-label">状态</span>
        <select class="form-select form-select-sm" id="searchStatus" style="width:110px;">
            <option value="">所有状态</option>
            <option value="0">草稿</option>
            <option value="1">待审核</option>
            <option value="2">已发布</option>
            <option value="3">定时发布</option>
            <option value="4">回收站</option>
        </select>
    </div>
    <div class="filter-item">
        <span class="filter-label">关键词</span>
        <input type="text" class="form-control form-control-sm" placeholder="搜索关键词..." id="searchKeyword" style="min-width:160px;" onkeydown="if(event.key==='Enter') loadData()">
    </div>
    <div class="filter-item">
        <span class="filter-label">时间</span>
        <input type="date" class="form-control form-control-sm" id="searchStart" style="width:140px;">
        <span style="margin:0 4px;color:var(--color-text-tertiary);">—</span>
        <input type="date" class="form-control form-control-sm" id="searchEnd" style="width:140px;">
    </div>
    <div class="filter-actions">
        <button class="btn btn-primary btn-sm" onclick="loadData()"><i class="bi bi-search"></i> 查询</button>
        <button class="btn btn-default btn-sm" onclick="resetSearch()"><i class="bi bi-arrow-clockwise"></i> 重置</button>
    </div>
</div>

<div class="ant-card">
    <div class="ant-card-body" style="padding:0;">
        <div class="cl-toolbar">
            <div class="cl-toolbar-left">
                <button class="btn btn-primary btn-sm" onclick="openAddModal()">
                    <i class="bi bi-plus-lg"></i> 发布内容
                </button>
                <button class="btn btn-outline-success btn-sm" onclick="batchPublish()"><i class="bi bi-send-check"></i> 批量发布</button>
                <button class="btn btn-outline-danger btn-sm" onclick="batchTrash()"><i class="bi bi-trash"></i> 批量删除</button>
                <button class="btn btn-outline-warning btn-sm" onclick="showBatchMoveModal()"><i class="bi bi-arrows-move"></i> 批量移动</button>
                <span style="font-size:13px;color:var(--color-text-secondary);margin-left:4px;">
                    内容总数 <strong id="totalCount" style="color:var(--color-primary);">0</strong>
                </span>
            </div>
            <div class="cl-toolbar-right">
                <button class="btn btn-default btn-sm" onclick="loadData()" title="刷新">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
            </div>
        </div>

        <!-- 批量操作选中提示 -->
        <div class="cl-batch-bar" id="batchBar" style="display:none;padding:8px 12px;background:var(--c-bg-light);border-radius:6px;margin-bottom:8px;align-items:center;gap:8px;flex-wrap:wrap;">
            <span style="font-size:13px;font-weight:500;">已选 <strong id="selectedCount" style="color:var(--color-primary);">0</strong> 项</span>
            <button class="btn btn-outline-secondary btn-sm" onclick="clearSelection()" style="margin-left:auto;"><i class="bi bi-x-lg"></i> 取消选择</button>
        </div>

        <table class="table table-hover cl-table">
            <thead>
                <tr>
                    <th style="width:40px;"><input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)" title="全选"></th>
                    <th style="width:56px;">ID</th>
                    <th>标题</th>
                    <th style="width:110px;">栏目</th>
                    <th style="width:90px;">模型</th>
                    <th style="width:80px;">状态</th>
                    <th style="width:150px;">发布时间</th>
                    <th style="width:220px;">操作</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr><td colspan="8" style="text-align:center;padding:48px;"><span class="text-muted">加载中...</span></td></tr>
            </tbody>
        </table>

        <div class="cl-pagination" id="pagination"></div>
    </div>
</div>

<!-- 添加/编辑内容弹窗 -->
<div class="modal fade" id="contentModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">发布内容</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="max-height:70vh;overflow-y:auto;">
                <form id="contentForm">
                    <input type="hidden" id="contentId">
                    <input type="hidden" id="modelId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">栏目 <span class="text-danger">*</span></label>
                            <select class="form-select" id="channelId" required onchange="onChannelChange()">
                                <option value="">请选择栏目</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">副栏目</label>
                            <select class="form-select" id="subChannelId">
                                <option value="">请选择副栏目（可选）</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">标题 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="chTitle" required placeholder="请输入内容标题">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">副标题</label>
                            <input type="text" class="form-control" id="chSubtitle" placeholder="副标题（可选）">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">URL别名</label>
                            <input type="text" class="form-control" id="chSlug" placeholder="留空自动生成">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">作者</label>
                            <input type="text" class="form-control" id="chAuthor" placeholder="作者">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">来源</label>
                            <input type="text" class="form-control" id="chSource" placeholder="来源">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">发布时间</label>
                            <input type="datetime-local" class="form-control" id="publishedAt">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">排序</label>
                            <input type="number" class="form-control" id="chSort" value="0" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">状态</label>
                            <select class="form-select" id="chStatus">
                                <option value="0">草稿</option>
                                <option value="1">待审核</option>
                                <option value="2">已发布</option>
                                <option value="3">定时发布</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">封面图片</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="chThumb" placeholder="图片URL或点击选择" oninput="previewThumb()">
                            <button class="btn btn-outline-secondary" type="button" onclick="selectImage('chThumb')"><i class="bi bi-image"></i> 选择</button>
                        </div>
                        <div id="thumbPreview" class="mt-2" style="display:none;">
                            <img id="thumbPreviewImg" src="" style="max-width:200px;max-height:120px;border-radius:6px;border:1px solid var(--color-border);">
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="clearThumb()" style="vertical-align:top;">&times; 清除</button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">文档属性</label>
                        <div class="d-flex flex-wrap gap-2">
                            <label class="flag-check"><input type="checkbox" name="flags[]" value="headline"> 头条</label>
                            <label class="flag-check"><input type="checkbox" name="flags[]" value="recommend"> 推荐</label>
                            <label class="flag-check"><input type="checkbox" name="flags[]" value="featured"> 加推</label>
                            <label class="flag-check"><input type="checkbox" name="flags[]" value="has_image"> 有图</label>
                            <label class="flag-check"><input type="checkbox" name="flags[]" value="external_link"> 外链</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">关键词</label>
                        <input type="text" class="form-control" id="chKeywords" placeholder="多个关键词用逗号分隔">
                    </div>
                    <hr>
                    <h6 class="mb-3"><i class="bi bi-search"></i> SEO 设置</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">SEO标题</label>
                            <input type="text" class="form-control" id="chSeoTitle" placeholder="留空则使用内容标题">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">SEO关键词</label>
                            <input type="text" class="form-control" id="chSeoKeywords" placeholder="多个关键词用逗号分隔">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">SEO描述</label>
                            <input type="text" class="form-control" id="chSeoDesc" placeholder="留空则使用内容摘要">
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">标签 <a href="javascript:void(0)" onclick="loadCommonTags()" style="font-size:12px;margin-left:8px;">显示常用标签</a></label>
                        <div id="commonTagsList" style="display:none;margin-bottom:6px;padding:8px;background:var(--c-bg-light);border-radius:6px;"></div>
                        <div id="tagInputContainer">
                            <input type="text" class="form-control" id="chTags" placeholder="输入标签后按回车添加">
                            <div id="tagChips" style="margin-top:6px;display:flex;flex-wrap:wrap;gap:4px;"></div>
                        </div>
                    </div>
                    <div class="mb-3" id="dynamicFieldsContainer" style="display:none;border:1px solid var(--color-border);border-radius:8px;padding:12px;background:var(--c-bg-light);">
                        <h6 style="margin-bottom:12px;font-weight:600;color:var(--color-primary);">自定义字段</h6>
                        <div id="dynamicFields"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">摘要</label>
                        <textarea class="form-control" id="chDesc" rows="2" placeholder="内容摘要，留空自动截取正文"></textarea>
                    </div>
                    <!-- 双端编辑 Tabs -->
                    <ul class="nav nav-tabs mb-3" id="contentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pc-tab" data-bs-toggle="tab" data-bs-target="#pcContent" type="button" role="tab">PC端详情</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="mobile-tab" data-bs-toggle="tab" data-bs-target="#mobileContent" type="button" role="tab">手机端详情</button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="pcContent" role="tabpanel">
                            <div class="mb-3">
                                <div id="editor-container" style="border:1px solid var(--c-border);border-radius:0.25rem;"></div>
                            </div>
                            <!-- 处理选项 -->
                            <div class="d-flex flex-wrap gap-3 mb-2" style="font-size:13px;">
                                <label class="form-check"><input class="form-check-input" type="checkbox" id="chLocalizeImages" checked> 远程图片本地化</label>
                                <label class="form-check"><input class="form-check-input" type="checkbox" id="chCleanLinks"> 清除非本站链接</label>
                                <label class="form-check"><input class="form-check-input" type="checkbox" id="chAiGenerated"> AI创作声明</label>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="mobileContent" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label">手机端正文</label>
                                <textarea class="form-control" id="chMobileContent" rows="12" placeholder="手机端独立内容，留空则使用PC端内容"></textarea>
                                <div class="form-text">可独立设置手机端展示的内容，留空将自动使用PC端正文</div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <span class="text-muted me-auto" style="font-size:12px;">提示：正文编辑器支持直接粘贴图片</span>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                <button type="button" class="btn btn-outline-success" id="btnPublish" onclick="saveContent(2)" style="display:none;">保存并发布</button>
                <button type="button" class="btn btn-primary" id="btnSave" onclick="saveContent(0)">保存草稿</button>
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
    
<link href="https://unpkg.com/@wangeditor/editor@latest/dist/css/style.css" rel="stylesheet">
<script src="https://unpkg.com/@wangeditor/editor@latest/dist/index.js"></script>
<script src="/static/admin/js/common.js"></script>

<script>
var currentPage = 1;
var pageSize = 15;
var editor = null;

function authHeaders(extra) {
    var headers = extra || {};
    var csrf = getCsrfToken();
    if (csrf) headers['X-CSRF-TOKEN'] = csrf;
    headers['Accept'] = 'application/json';
    return headers;
}

document.addEventListener('DOMContentLoaded', function() {
    loadChannels();
    initEditor();
    loadData();
});

/* ========== 栏目加载 ========== */
function onChannelChange() {
    var select = document.getElementById('channelId');
    var selectedOption = select.options[select.selectedIndex];
    if (selectedOption) {
        var modelId = parseInt(selectedOption.getAttribute('data-model-id')) || 0;
        document.getElementById('modelId').value = modelId;
        renderDynamicFields(modelId);
    }
}

function loadChannels() {
    adminFetch('/admin/cms-channel/options')
    .then(function(result) {
        if (result.code === 200) {
            var list = result.data || [];
            var searchHtml = '<option value="">所有栏目</option>';
            var formHtml = '<option value="">请选择栏目</option>';
            var subHtml = '<option value="">请选择副栏目（可选）</option>';
            for (var i = 0; i < list.length; i++) {
                var item = list[i];
                var prefix = '';
                for (var j = 0; j < (item._level || 0); j++) prefix += '--';
                var label = prefix + (prefix ? ' ' : '') + item.name;
                searchHtml += '<option value="' + item.id + '">' + label + '</option>';
                formHtml += '<option value="' + item.id + '" data-model-id="' + (item.model_id || 0) + '">' + label + '</option>';
                subHtml += '<option value="' + item.id + '">' + label + '</option>';
            }
            document.getElementById('searchChannel').innerHTML = searchHtml;
            document.getElementById('channelId').innerHTML = formHtml;
            document.getElementById('subChannelId').innerHTML = subHtml;
        }
    })
    .catch(function() {});
}

/* ========== 富文本编辑器 ========== */
function initEditor() {
    if (!window.wangEditor) { return; }
    var { createEditor, createToolbar } = window.wangEditor;
    var uploadHeaders = authHeaders();

    editor = createEditor({
        selector: '#editor-container',
        html: '',
        config: {
            placeholder: '请输入正文内容...',
            MENU_CONF: {
                uploadImage: {
                    server: '/admin/attachment/upload',
                    fieldName: 'file',
                    headers: uploadHeaders,
                    customInsert(res, insertFn) {
                        if (res.code === 200 && res.data && res.data.url) {
                            insertFn(res.data.url);
                        } else {
                            showToast('图片上传失败', 'danger');
                        }
                    }
                }
            }
        },
        mode: 'default'
    });

    createToolbar({
        editor: editor,
        selector: '#editor-container',
        config: {
            toolbarKeys: [
                'headerSelect', 'divider',
                'bold', 'italic', 'underline', 'through', '|',
                'fontSize', 'fontFamily', 'lineHeight', 'color', 'bgColor', '|',
                'bulletedList', 'numberedList', 'todo', '|',
                'emotion', 'insertLink', 'uploadImage', 'insertTable', 'codeBlock', 'divider',
                'undo', 'redo', 'fullScreen'
            ]
        },
        mode: 'default'
    });
}

function getEditorContent() { return editor ? editor.getHtml() : ''; }
function setEditorContent(html) { if (editor) editor.setHtml(html || ''); }

/* ========== 列表加载 ========== */
function loadData() {
    var channelId = document.getElementById('searchChannel').value;
    var status = document.getElementById('searchStatus').value;
    var keyword = document.getElementById('searchKeyword').value.trim();
    var startTime = document.getElementById('searchStart').value;
    var endTime = document.getElementById('searchEnd').value;

    var url = '/admin/cms-content/list?page=' + currentPage + '&page_size=' + pageSize;
    if (channelId) url += '&channel_id=' + channelId;
    if (status !== '') url += '&status=' + status;
    if (keyword) url += '&keyword=' + encodeURIComponent(keyword);
    if (startTime) url += '&start_time=' + startTime;
    if (endTime) url += '&end_time=' + endTime;

    adminFetch(url)
    .then(function(result) {
        if (result.code === 200) {
            var list = result.data.list || [];
            renderTable(list);
            renderPagination(result.data.total || 0);
            document.getElementById('totalCount').textContent = result.data.total || 0;
        } else {
            showToast(result.message || '加载失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 表格渲染 ========== */
function renderTable(list) {
    var tbody = document.getElementById('tableBody');
    if (!list || list.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:48px;"><span class="text-muted">暂无数据</span></td></tr>';
        return;
    }

    var statusMap = {
        0: ['草稿', 'default'],
        1: ['待审核', 'warning'],
        2: ['已发布', 'success'],
        3: ['定时发布', 'info'],
        4: ['回收站', 'danger']
    };

    var html = '';
    for (var i = 0; i < list.length; i++) {
        var item = list[i];
        var id = item.id || 0;
        var title = item.title || '无标题';
        var safeTitle = title.replace(/'/g, "\\'").replace(/"/g, '&quot;');

        var channelName = '';
        if (item.channel) {
            channelName = item.channel.name || '';
        }
        if (!channelName) channelName = 'ID:' + (item.channel_id || '-');

        var modelName = '';
        if (item.cms_model) {
            modelName = item.cms_model.name || '';
        }
        if (!modelName) modelName = '—';
        var modelHtml = '<span style="font-size:12px;color:var(--color-text-secondary);">' + modelName + '</span>';

        var s = statusMap[item.status] || ['未知', 'default'];
        var statusHtml = '<span class="ant-tag ant-tag-' + s[1] + '">' + s[0] + '</span>';

        var pubTime = item.published_at || item.create_time || '-';
        if (pubTime && pubTime.length > 16) pubTime = pubTime.substring(0, 16);
        if (pubTime === '-') pubTime = '—';

        // 状态操作按钮
        var actionBtns = '';
        if (item.status === 0) { // 草稿
            actionBtns += '<button class="btn btn-sm btn-outline-warning" onclick="changeStatus(' + id + ',1)">提交审核</button> ';
            actionBtns += '<button class="btn btn-sm btn-outline-success" onclick="changeStatus(' + id + ',2)">发布</button> ';
        } else if (item.status === 1) { // 待审核
            actionBtns += '<button class="btn btn-sm btn-outline-success" onclick="changeStatus(' + id + ',2)">通过</button> ';
            actionBtns += '<button class="btn btn-sm btn-outline-secondary" onclick="changeStatus(' + id + ',0)">驳回</button> ';
        } else if (item.status === 2) { // 已发布
            actionBtns += '<button class="btn btn-sm btn-outline-secondary" onclick="changeStatus(' + id + ',0)">撤回</button> ';
        } else if (item.status === 4) { // 回收站
            actionBtns += '<button class="btn btn-sm btn-outline-info" onclick="changeStatus(' + id + ',0)">恢复</button> ';
            actionBtns += '<button class="btn btn-sm btn-outline-danger" onclick="permanentDeleteContent(' + id + ', \'' + safeTitle + '\')">永久删除</button> ';
        }

        html += '<tr>'
            + '<td><input type="checkbox" class="row-checkbox" value="' + id + '" onchange="updateBatchBar()"></td>'
            + '<td>#' + id + '</td>'
            + '<td><span style="font-weight:500;">' + title + '</span></td>'
            + '<td><span class="ant-tag ant-tag-blue">' + channelName + '</span></td>'
            + '<td>' + modelHtml + '</td>'
            + '<td>' + statusHtml + '</td>'
            + '<td style="font-size:13px;color:var(--color-text-secondary);">' + pubTime + '</td>'
            + '<td><div class="action-group">'
            + actionBtns
            + '<button class="btn btn-sm btn-outline-primary" onclick="openEditModal(' + id + ')">编辑</button> '
            + (item.status === 2 ? '<button class="btn btn-sm btn-outline-info" onclick="previewContent(' + id + ')">预览</button> ' : '')
            + '<button class="btn btn-sm btn-outline-danger" onclick="deleteContent(' + id + ', \'' + safeTitle + '\')">删除</button>'
            + '</div></td>'
            + '</tr>';
    }
    tbody.innerHTML = html;
}

function changeStatus(id, newStatus) {
    adminFetch('/admin/cms-content/' + id + '/status', {
        method: 'PUT',
        body: JSON.stringify({ status: newStatus })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast(result.message || '状态已更新', 'success');
            loadData();
        } else {
            showToast(result.message || '操作失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 分页 ========== */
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
    html += '<span class="page-jumper">跳至 <input type="text" id="jumpPage" value="' + currentPage + '" onkeydown="if(event.key===\'Enter\')jumpToPage()"> 页</span>';
    html += '</div>';
    container.innerHTML = html;
}

function goPage(page) { currentPage = page; loadData(); }
function jumpToPage() {
    var p = parseInt(document.getElementById('jumpPage').value);
    var totalPages = Math.ceil((parseInt(document.getElementById('totalCount').textContent) || 0) / pageSize);
    if (p >= 1 && p <= totalPages) { currentPage = p; loadData(); }
}
function changePageSize(size) { pageSize = parseInt(size); currentPage = 1; loadData(); }
function resetSearch() {
    document.getElementById('searchKeyword').value = '';
    document.getElementById('searchChannel').value = '';
    document.getElementById('searchStatus').value = '';
    document.getElementById('searchStart').value = '';
    document.getElementById('searchEnd').value = '';
    currentPage = 1;
    loadData();
}

/* ========== 添加/编辑弹窗 ========== */
function openAddModal() {
    document.getElementById('contentForm').reset();
    document.getElementById('contentId').value = '';
    document.getElementById('modalTitle').textContent = '发布内容';
    document.getElementById('chStatus').value = 0;
    document.getElementById('chSort').value = 0;
    document.getElementById('btnPublish').style.display = 'inline-block';
    document.getElementById('btnSave').textContent = '保存草稿';
    document.getElementById('thumbPreview').style.display = 'none';
    setEditorContent('');
    clearTagInput();
    clearDynamicFields();

    var modalEl = document.getElementById('contentModal');
    var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    modal.show();
}

function openEditModal(id) {
    adminFetch('/admin/cms-content/' + id)
    .then(function(result) {
        if (result.code !== 200) { showToast(result.message || '加载失败', 'danger'); return; }
        var data = result.data;
        if (!data) { showToast('数据为空', 'danger'); return; }

        document.getElementById('contentId').value = data.id;
        document.getElementById('modalTitle').textContent = '编辑内容';
        document.getElementById('channelId').value = data.channel_id || '';
        document.getElementById('subChannelId').value = data.sub_channel_id || '';
        document.getElementById('chTitle').value = data.title || '';
        document.getElementById('chSubtitle').value = data.subtitle || '';
        document.getElementById('chSlug').value = data.slug || '';
        document.getElementById('chAuthor').value = data.author || '';
        document.getElementById('chSource').value = data.source || '';
        document.getElementById('chThumb').value = data.thumb || '';
        document.getElementById('chKeywords').value = data.keywords || '';
        document.getElementById('chSeoTitle').value = data.seo_title || '';
        document.getElementById('chSeoKeywords').value = data.seo_keywords || '';
        document.getElementById('chSeoDesc').value = data.seo_description || '';
        document.getElementById('chDesc').value = data.description || '';
        document.getElementById('chSort').value = data.sort || 0;
        document.getElementById('chStatus').value = data.status != null ? data.status : 0;
        document.getElementById('modelId').value = data.model_id || 0;

        // 手机端内容
        document.getElementById('chMobileContent').value = data.mobile_content || '';
        // AI声明
        document.getElementById('chAiGenerated').checked = (data.is_ai_generated == 1);

        // 文档属性 flags
        var flagsStr = data.flags || '';
        var flagsArr = flagsStr ? flagsStr.split(',') : [];
        document.querySelectorAll('input[name="flags[]"]').forEach(function(cb) {
            cb.checked = flagsArr.indexOf(cb.value) !== -1;
        });

        if (data.published_at) {
            var dt = data.published_at.replace(' ', 'T');
            if (dt.length > 16) dt = dt.substring(0, 16);
            document.getElementById('publishedAt').value = dt;
        }

        document.getElementById('btnPublish').style.display = (data.status !== 2) ? 'inline-block' : 'none';
        document.getElementById('btnSave').textContent = '保存';

        setEditorContent(data.content || '');

        // 封面预览
        previewThumb();

        // 填充标签
        if (data.tags && Array.isArray(data.tags)) {
            setTagChips(data.tags);
        } else {
            clearTagInput();
        }

        // 渲染并填充自定义字段
        var modelId = parseInt(data.model_id) || 0;
        if (modelId > 0) {
            renderDynamicFields(modelId, data.extend_fields || {});
        } else {
            clearDynamicFields();
        }

        var modalEl = document.getElementById('contentModal');
        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 保存内容 ========== */
function saveContent(publishNow) {
    var id = document.getElementById('contentId').value;
    var channelId = parseInt(document.getElementById('channelId').value) || 0;
    var subChannelId = parseInt(document.getElementById('subChannelId').value) || 0;
    var title = document.getElementById('chTitle').value.trim();
    var subtitle = document.getElementById('chSubtitle').value.trim();
    var slug = document.getElementById('chSlug').value.trim();
    var author = document.getElementById('chAuthor').value.trim();
    var source = document.getElementById('chSource').value.trim();
    var thumb = document.getElementById('chThumb').value.trim();
    var keywords = document.getElementById('chKeywords').value.trim();
    var seoTitle = document.getElementById('chSeoTitle').value.trim();
    var seoKeywords = document.getElementById('chSeoKeywords').value.trim();
    var seoDesc = document.getElementById('chSeoDesc').value.trim();
    var description = document.getElementById('chDesc').value.trim();
    var content = getEditorContent();
    var mobileContent = document.getElementById('chMobileContent').value.trim();
    var sort = parseInt(document.getElementById('chSort').value) || 0;
    var status = publishNow ? 2 : parseInt(document.getElementById('chStatus').value);
    var publishedAt = document.getElementById('publishedAt').value;
    var isAiGenerated = document.getElementById('chAiGenerated').checked ? 1 : 0;
    var localizeImages = document.getElementById('chLocalizeImages').checked ? 1 : 0;
    var cleanLinks = document.getElementById('chCleanLinks').checked ? 1 : 0;

    if (!title) { showToast('请输入标题', 'danger'); return; }
    if (!channelId) { showToast('请选择栏目', 'danger'); return; }

    var modelId = parseInt(document.getElementById('modelId').value) || 0;

    // 收集文档属性 flags
    var flagsArr = [];
    document.querySelectorAll('input[name="flags[]"]:checked').forEach(function(cb) {
        flagsArr.push(cb.value);
    });

    var data = {
        channel_id: channelId, sub_channel_id: subChannelId,
        title: title, subtitle: subtitle, content: content,
        mobile_content: mobileContent, is_ai_generated: isAiGenerated,
        model_id: modelId,
        author: author, source: source, thumb: thumb,
        keywords: keywords, description: description,
        flags: flagsArr,
        seo_title: seoTitle, seo_keywords: seoKeywords, seo_description: seoDesc,
        sort: sort, status: status,
        _localize_images: localizeImages, _clean_links: cleanLinks
    };
    if (slug) data.slug = slug;
    if (publishedAt) data.published_at = publishedAt.replace('T', ' ') + ':00';

    // 收集标签
    var tagIds = collectTagIds();
    if (tagIds.length > 0) data.tag_ids = tagIds;

    // 收集自定义字段数据
    var fieldData = getDynamicFieldValues();
    if (Object.keys(fieldData).length > 0) data._field_data = fieldData;

    var url = id ? '/admin/cms-content/' + id : '/admin/cms-content';
    var method = id ? 'PUT' : 'POST';

    var saveBtn = publishNow ? document.getElementById('btnPublish') : document.getElementById('btnSave');
    saveBtn.disabled = true;

    adminFetch(url, { method: method, body: JSON.stringify(data) })
    .then(function(result) {
        if (result.code === 200) {
            showToast(id ? '更新成功' : '发布成功', 'success');
            var modalEl = document.getElementById('contentModal');
            var modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
            loadData();
        } else {
            showToast(result.message || '保存失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); })
    .finally(function() { saveBtn.disabled = false; });
}

/* ========== 删除内容 ========== */
function deleteContent(id, title) {
    if (!confirm('确定要删除 "' + title + '" 吗？此操作将移入回收站。')) return;

    adminFetch('/admin/cms-content/' + id, { method: 'DELETE' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('删除成功', 'success');
            loadData();
        } else {
            showToast(result.message || '删除失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 永久删除内容 ========== */
function permanentDeleteContent(id, title) {
    if (!confirm('确定要永久删除 "' + title + '" 吗？此操作不可恢复！')) return;

    adminFetch('/admin/cms-content/' + id + '/permanent', { method: 'DELETE' })
    .then(function(result) {
        if (result.code === 200) {
            showToast('已永久删除', 'success');
            loadData();
        } else {
            showToast(result.message || '操作失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 内容预览 ========== */
function previewContent(id) {
    // 通过 API 获取内容详情，提取 slug 和 channel 信息构建前台 URL
    adminFetch('/admin/cms-content/' + id)
    .then(function(result) {
        if (result.code === 200 && result.data) {
            var item = result.data;
            var channelSlug = '';
            if (item.channel && item.channel.slug) {
                channelSlug = item.channel.slug;
            }
            var slug = item.slug || id;
            var url = '/' + channelSlug + '/' + slug + '.html';
            window.open(url, '_blank');
        } else {
            showToast('无法获取内容信息', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 批量选择 ========== */
function toggleSelectAll(checkbox) {
    var checkboxes = document.querySelectorAll('.row-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = checkbox.checked;
    }
    updateBatchBar();
}

function updateBatchBar() {
    var checked = document.querySelectorAll('.row-checkbox:checked');
    var count = checked.length;
    var bar = document.getElementById('batchBar');
    var selectAll = document.getElementById('selectAll');

    document.getElementById('selectedCount').textContent = count;
    bar.style.display = count > 0 ? 'flex' : 'none';

    // 更新全选框状态
    var allCheckboxes = document.querySelectorAll('.row-checkbox');
    selectAll.checked = allCheckboxes.length > 0 && count === allCheckboxes.length;
    selectAll.indeterminate = count > 0 && count < allCheckboxes.length;
}

function getSelectedIds() {
    var checked = document.querySelectorAll('.row-checkbox:checked');
    var ids = [];
    for (var i = 0; i < checked.length; i++) {
        ids.push(parseInt(checked[i].value));
    }
    return ids;
}

function clearSelection() {
    var checkboxes = document.querySelectorAll('.row-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = false;
    }
    document.getElementById('selectAll').checked = false;
    updateBatchBar();
}

/* ========== 批量发布 ========== */
function batchPublish() {
    var ids = getSelectedIds();
    if (ids.length === 0) { showToast('请先选择内容', 'warning'); return; }
    if (!confirm('确定要批量发布选中的 ' + ids.length + ' 条内容吗？')) return;

    adminFetch('/admin/cms-content/batch-publish', {
        method: 'POST',
        body: JSON.stringify({ ids: ids })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast(result.message || '发布成功', 'success');
            clearSelection();
            loadData();
        } else {
            showToast(result.message || '操作失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 批量删除 ========== */
function batchTrash() {
    var ids = getSelectedIds();
    if (ids.length === 0) { showToast('请先选择内容', 'warning'); return; }
    if (!confirm('确定要批量删除选中的 ' + ids.length + ' 条内容吗？此操作将移入回收站。')) return;

    adminFetch('/admin/cms-content/batch-delete', {
        method: 'POST',
        body: JSON.stringify({ ids: ids })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast(result.message || '删除成功', 'success');
            clearSelection();
            loadData();
        } else {
            showToast(result.message || '操作失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 批量移动栏目 ========== */
function showBatchMoveModal() {
    var ids = getSelectedIds();
    if (ids.length === 0) { showToast('请先选择内容', 'warning'); return; }

    // 动态创建一个简单的移动弹窗
    var modalHtml = '<div class="modal fade" id="batchMoveModal" tabindex="-1">'
        + '<div class="modal-dialog modal-sm"><div class="modal-content">'
        + '<div class="modal-header"><h5 class="modal-title">批量移动栏目</h5>'
        + '<button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>'
        + '<div class="modal-body">'
        + '<p class="text-muted" style="font-size:13px;">将选中的 <strong>' + ids.length + '</strong> 条内容移动到：</p>'
        + '<select class="form-select" id="batchTargetChannel"></select>'
        + '</div>'
        + '<div class="modal-footer">'
        + '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>'
        + '<button type="button" class="btn btn-primary" onclick="batchMove()">确定移动</button>'
        + '</div></div></div></div>';

    // 移除旧弹窗
    var oldModal = document.getElementById('batchMoveModal');
    if (oldModal) oldModal.remove();

    // 插入新弹窗
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // 加载栏目选项
    adminFetch('/admin/cms-channel/options')
    .then(function(result) {
        if (result.code === 200) {
            var list = result.data || [];
            var html = '<option value="">请选择目标栏目</option>';
            for (var i = 0; i < list.length; i++) {
                var item = list[i];
                var prefix = '';
                for (var j = 0; j < (item._level || 0); j++) prefix += '--';
                html += '<option value="' + item.id + '">' + prefix + (prefix ? ' ' : '') + item.name + '</option>';
            }
            document.getElementById('batchTargetChannel').innerHTML = html;
        }
    });

    var modalEl = document.getElementById('batchMoveModal');
    var modal = new bootstrap.Modal(modalEl);
    modal.show();
}

function batchMove() {
    var ids = getSelectedIds();
    var targetChannelId = parseInt(document.getElementById('batchTargetChannel').value) || 0;

    if (!targetChannelId) { showToast('请选择目标栏目', 'warning'); return; }

    adminFetch('/admin/cms-content/batch-move', {
        method: 'POST',
        body: JSON.stringify({ ids: ids, target_channel_id: targetChannelId })
    })
    .then(function(result) {
        if (result.code === 200) {
            showToast(result.message || '移动成功', 'success');
            // 关闭弹窗
            var modalEl = document.getElementById('batchMoveModal');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            clearSelection();
            loadData();
        } else {
            showToast(result.message || '操作失败', 'danger');
        }
    })
    .catch(function() { showToast('网络错误', 'danger'); });
}

/* ========== 封面预览 ========== */
function previewThumb() {
    var url = document.getElementById('chThumb').value.trim();
    var preview = document.getElementById('thumbPreview');
    var img = document.getElementById('thumbPreviewImg');
    if (url) {
        img.src = url;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}

function clearThumb() {
    document.getElementById('chThumb').value = '';
    document.getElementById('thumbPreview').style.display = 'none';
}

// 图片选择：触发隐藏的文件上传
function selectImage(targetId) {
    // 创建临时文件上传控件
    var input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.onchange = function() {
        var file = input.files[0];
        if (!file) return;
        var formData = new FormData();
        formData.append('file', file);
        var headers = authHeaders();
        // FormData 不需要 Content-Type，浏览器自动设置
        fetch('/admin/attachment/upload', {
            method: 'POST',
            headers: headers,
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(result) {
            if (result.code === 200 && result.data && result.data.url) {
                document.getElementById(targetId).value = result.data.url;
                if (targetId === 'chThumb') previewThumb();
                showToast('图片上传成功', 'success');
            } else {
                showToast(result.message || '上传失败', 'danger');
            }
        })
        .catch(function() { showToast('上传失败', 'danger'); });
    };
    input.click();
}

/* ========== 常用标签加载 ========== */
function loadCommonTags() {
    var listDiv = document.getElementById('commonTagsList');
    // 切换显示
    if (listDiv.style.display === 'block') {
        listDiv.style.display = 'none';
        return;
    }

    // 如果已加载过，直接显示
    if (listDiv.getAttribute('data-loaded') === '1') {
        listDiv.style.display = 'block';
        return;
    }

    listDiv.style.display = 'block';
    listDiv.innerHTML = '<span class="text-muted" style="font-size:12px;">加载中...</span>';

    adminFetch('/admin/cms-content/tags')
    .then(function(result) {
        if (result.code === 200 && result.data && Array.isArray(result.data)) {
            var tags = result.data;
            if (tags.length === 0) {
                listDiv.innerHTML = '<span class="text-muted" style="font-size:12px;">暂无常用标签</span>';
                return;
            }
            var html = '';
            for (var i = 0; i < tags.length; i++) {
                var tag = tags[i];
                var name = tag.name || tag;
                html += '<span class="tag-chip" style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;background:var(--c-bg-light);color:var(--color-primary);border:1px solid var(--color-primary);border-radius:12px;font-size:12px;cursor:pointer;margin:2px;" onclick="addTagChip(\'' + name.replace(/'/g, "\\'") + '\')">' + name + '</span>';
            }
            listDiv.innerHTML = html;
        } else {
            listDiv.innerHTML = '<span class="text-muted" style="font-size:12px;">暂无常用标签</span>';
        }
    })
    .catch(function() {
        listDiv.innerHTML = '<span class="text-muted" style="font-size:12px;">加载失败</span>';
    });

    listDiv.setAttribute('data-loaded', '1');
}

/* ========== 标签输入 ========== */
var currentTagIds = []; // 当前已选标签ID列表（编辑时回填）

document.addEventListener('DOMContentLoaded', function() {
    var tagInput = document.getElementById('chTags');
    if (tagInput) {
        tagInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTagChip(this.value.trim());
                this.value = '';
            }
        });
    }
});

function addTagChip(name) {
    if (!name) return;
    // 异步创建标签（后端支持 findOrCreateByName）
    adminFetch('/admin/cms-content/fields?model_id=0&_tag_create=' + encodeURIComponent(name))
    .then(function(r) {
        // 触发标签保存（通过临时存储）
    });
    // 前端直接显示芯片
    var existing = document.querySelectorAll('#tagChips .tag-chip');
    for (var i = 0; i < existing.length; i++) {
        if (existing[i].getAttribute('data-tag') === name) return;
    }
    var chip = document.createElement('span');
    chip.className = 'tag-chip';
    chip.setAttribute('data-tag', name);
    chip.style.cssText = 'display:inline-flex;align-items:center;gap:4px;padding:2px 8px;background:var(--color-primary);color:#fff;border-radius:12px;font-size:12px;cursor:pointer;';
    chip.innerHTML = name + '<span style="margin-left:2px;opacity:0.7;" onclick="event.stopPropagation();removeTagChip(this.parentElement)">&times;</span>';
    document.getElementById('tagChips').appendChild(chip);
}

function removeTagChip(chip) {
    chip.remove();
}

function setTagChips(tags) {
    clearTagInput();
    if (!tags) return;
    for (var i = 0; i < tags.length; i++) {
        var name = tags[i].name || tags[i];
        addTagChip(typeof name === 'string' ? name : String(name));
    }
}

function clearTagInput() {
    document.getElementById('chTags').value = '';
    document.getElementById('tagChips').innerHTML = '';
    currentTagIds = [];
}

function collectTagIds() {
    // 收集所有标签名称，前端用 tag_names 传给后端
    var names = [];
    var chips = document.querySelectorAll('#tagChips .tag-chip');
    for (var i = 0; i < chips.length; i++) {
        names.push(chips[i].getAttribute('data-tag'));
    }
    return names; // 返回名称数组，后端通过 findOrCreateByName 处理
}

/* ========== 自定义字段动态渲染 ========== */
var _cachedFieldDefs = null; // 缓存字段定义
var _currentModelId = 0;

function renderDynamicFields(modelId, extendData) {
    if (!modelId || modelId === 0) {
        clearDynamicFields();
        return;
    }

    document.getElementById('dynamicFieldsContainer').style.display = 'block';
    var container = document.getElementById('dynamicFields');
    container.innerHTML = '<div class="text-center text-muted" style="padding:16px;">加载字段定义中...</div>';

    adminFetch('/admin/cms-content/fields?model_id=' + modelId)
    .then(function(result) {
        if (result.code !== 200) {
            container.innerHTML = '<div class="text-muted" style="padding:8px;">无法加载字段定义</div>';
            return;
        }

        var fields = result.data.fields || [];
        if (fields.length === 0) {
            document.getElementById('dynamicFieldsContainer').style.display = 'none';
            return;
        }

        _cachedFieldDefs = fields;
        _currentModelId = modelId;

        // 按 sort 排序
        fields.sort(function(a, b) { return (a.sort || 0) - (b.sort || 0); });

        var html = '';
        for (var i = 0; i < fields.length; i++) {
            var field = fields[i];
            var fieldValue = extendData && extendData[field.name] !== undefined ? extendData[field.name] : (field.default || '');
            html += buildFieldControl(field, fieldValue);
        }
        container.innerHTML = html;
    })
    .catch(function() {
        container.innerHTML = '<div class="text-danger" style="padding:8px;">加载字段失败</div>';
    });
}

function buildFieldControl(field, value) {
    var required = field.required ? ' <span class="text-danger">*</span>' : '';
    var tips = field.tips ? '<div class="form-text">' + field.tips + '</div>' : '';
    var inputId = 'field_' + field.name;
    var inputHtml = '';
    var html = '<div class="mb-2"><label class="form-label" style="font-size:13px;">' + (field.label || field.name) + required + '</label>';

    var val = value || '';
    if (typeof val === 'object') val = JSON.stringify(val);

    switch (field.type) {
        case 'text':
        case 'number':
            inputHtml = '<input type="' + (field.type === 'number' ? 'number' : 'text') + '" class="form-control form-control-sm" id="' + inputId + '" value="' + escapeHtml(val) + '" placeholder="' + (field.placeholder || '') + '">';
            break;
        case 'textarea':
            inputHtml = '<textarea class="form-control form-control-sm" id="' + inputId + '" rows="3" placeholder="' + (field.placeholder || '') + '">' + escapeHtml(val) + '</textarea>';
            break;
        case 'editor':
            inputHtml = '<textarea class="form-control form-control-sm field-editor" id="' + inputId + '" rows="5" placeholder="' + (field.placeholder || '') + '">' + escapeHtml(val) + '</textarea>';
            break;
        case 'date':
            inputHtml = '<input type="date" class="form-control form-control-sm" id="' + inputId + '" value="' + escapeHtml(val) + '">';
            break;
        case 'radio':
            var options = field.options || [];
            inputHtml = '<div style="display:flex;gap:12px;flex-wrap:wrap;">';
            for (var oi = 0; oi < options.length; oi++) {
                var opt = options[oi];
                var optLabel = typeof opt === 'string' ? opt : (opt.label || opt.value || opt);
                var optValue = typeof opt === 'string' ? opt : (opt.value || opt.label || opt);
                inputHtml += '<label style="font-size:13px;margin:0;"><input type="radio" name="' + inputId + '" value="' + escapeHtml(optValue) + '"' + (val === optValue ? ' checked' : '') + '> ' + optLabel + '</label>';
            }
            inputHtml += '</div>';
            break;
        case 'select':
            var selOpts = field.options || [];
            inputHtml = '<select class="form-select form-select-sm" id="' + inputId + '">';
            inputHtml += '<option value="">请选择</option>';
            for (var si = 0; si < selOpts.length; si++) {
                var sopt = selOpts[si];
                var sLabel = typeof sopt === 'string' ? sopt : (sopt.label || sopt.value || sopt);
                var sValue = typeof sopt === 'string' ? sopt : (sopt.value || sopt.label || sopt);
                inputHtml += '<option value="' + escapeHtml(sValue) + '"' + (val === sValue ? ' selected' : '') + '>' + sLabel + '</option>';
            }
            inputHtml += '</select>';
            break;
        case 'file':
        case 'image':
            inputHtml = '<input type="text" class="form-control form-control-sm" id="' + inputId + '" value="' + escapeHtml(val) + '" placeholder="文件URL或上传路径">';
            break;
        default:
            inputHtml = '<input type="text" class="form-control form-control-sm" id="' + inputId + '" value="' + escapeHtml(val) + '" placeholder="' + (field.placeholder || '') + '">';
    }

    html += inputHtml + tips + '</div>';
    return html;
}

function escapeHtml(str) {
    if (typeof str !== 'string') str = String(str || '');
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function getDynamicFieldValues() {
    var fields = _cachedFieldDefs || [];
    var data = {};
    for (var i = 0; i < fields.length; i++) {
        var field = fields[i];
        var inputId = 'field_' + field.name;

        if (field.type === 'radio') {
            var checked = document.querySelector('input[name="' + inputId + '"]:checked');
            data[field.name] = checked ? checked.value : '';
        } else {
            var el = document.getElementById(inputId);
            if (el) {
                data[field.name] = el.value;
            }
        }
    }
    return data;
}

function clearDynamicFields() {
    document.getElementById('dynamicFieldsContainer').style.display = 'none';
    document.getElementById('dynamicFields').innerHTML = '';
    _cachedFieldDefs = null;
    _currentModelId = 0;
}
</script>

</body>
</html>
