-- ============================================
-- URL配置与SEO模块 - 后台菜单权限种子
-- 在"内容管理"菜单下新增 URL配置与SEO 入口
-- ============================================

-- 父菜单：URL配置与SEO (type=1, parent=10 内容管理)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(18, 10, 'URL配置与SEO', 'content.url_seo', 1, '/admin/url-config', '', 'link-45deg', 18, 1, NOW(), NOW());

-- 操作按钮权限 (type=2)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `sort`, `status`, `create_time`, `update_time`) VALUES
(181, 18, '保存配置', 'content.url_seo.save', 2, 1, 1, NOW(), NOW()),
(182, 18, '生成HTML', 'content.url_seo.generate', 2, 2, 1, NOW(), NOW()),
(183, 18, '清除HTML', 'content.url_seo.clear', 2, 3, 1, NOW(), NOW());

-- 将新权限分配给超级管理员角色 (role_id=1)
INSERT IGNORE INTO `role_permission_relation` (`role_id`, `permission_id`) VALUES
(1, 18),
(1, 181),
(1, 182),
(1, 183);
