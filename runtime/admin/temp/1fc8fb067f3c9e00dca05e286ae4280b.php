<?php /*a:2:{s:73:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\attachment\index.html";i:1778680054;s:70:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\iframe_layout.html";i:1778680051;}*/ ?>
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
    box-shadow: 0 4px 12px rgba(59,130,246,.10);
    transform: translateY(-2px);
}
.attachment-card.selected {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 2px rgba(59,130,246,.2);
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
            + '<button class="btn btn-sm btn-outline-info" onclick="copyUrl(\'' + (item.full_url || item.file_path) + '\')"><i class="bi bi-link-45deg"></i> 复制</button>'
            + '<button class="btn btn-sm btn-outline-danger" onclick="deleteFile(' + item.id + ')"><i class="bi bi-trash"></i> 删除</button>'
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
