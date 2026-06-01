-- =============================================
-- 首页管理菜单注册
-- 日期: 2026-05-12
-- =============================================

-- 在"内容管理"下新增"首页管理"子菜单组
INSERT IGNORE INTO `admin_menu` (`parent_id`, `title`, `url`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(0, '首页管理', '', 'bi-house-heart', 35, 1, NOW(), NOW());

-- 获取刚插入的菜单ID，用作子菜单的 parent_id
SET @home_menu_id = LAST_INSERT_ID();

-- 子菜单
INSERT IGNORE INTO `admin_menu` (`parent_id`, `title`, `url`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(@home_menu_id, '功能特性', '/admin/homepage/feature', 'bi-grid-3x3-gap', 1, 1, NOW(), NOW()),
(@home_menu_id, '解决方案', '/admin/homepage/solution', 'bi-lightbulb', 2, 1, NOW(), NOW()),
(@home_menu_id, '客户案例', '/admin/homepage/case', 'bi-chat-square-quote', 3, 1, NOW(), NOW()),
(@home_menu_id, '合作伙伴', '/admin/homepage/partner', 'bi-building', 4, 1, NOW(), NOW()),
(@home_menu_id, '数据统计', '/admin/homepage/statistic', 'bi-graph-up-arrow', 5, 1, NOW(), NOW());

-- =============================================
-- 权限注册（对应 PermissionService 中的权限映射）
-- =============================================
-- 功能特性
INSERT IGNORE INTO `admin_permission` (`name`, `slug`, `group`, `sort`, `status`, `create_time`, `update_time`) VALUES
('首页功能特性管理', 'homepage.feature', '首页管理', 1, 1, NOW(), NOW()),
('首页解决方案管理', 'homepage.solution', '首页管理', 2, 1, NOW(), NOW()),
('首页客户案例管理', 'homepage.case', '首页管理', 3, 1, NOW(), NOW()),
('首页合作伙伴管理', 'homepage.partner', '首页管理', 4, 1, NOW(), NOW()),
('首页数据统计管理', 'homepage.statistic', '首页管理', 5, 1, NOW(), NOW());
