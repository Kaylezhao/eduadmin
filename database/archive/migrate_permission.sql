-- EduAdmin 权限系统重建 SQL
-- 执行时间: 2026-03-31
-- 说明: 重建权限表数据，使权限与实际路由完全对应

SET NAMES utf8mb4;

-- 1. 清空旧权限数据
TRUNCATE TABLE `role_permission_relation`;
TRUNCATE TABLE `admin_permission`;

-- 2. 插入新的权限数据（菜单+按钮+接口三级）
-- type: 1=目录/菜单, 2=按钮, 3=接口
-- path: 菜单路径（带 /admin 前缀，与实际路由一致）
-- code: 权限标识（用于程序匹配）

INSERT INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES

-- ========== 控制台 ==========
(1, 0, '控制台', 'dashboard', 1, '/admin/dashboard', '', 'speedometer2', 1, 1, NOW(), NOW()),

-- ========== 内容管理 ==========
(10, 0, '内容管理', 'content', 1, '/admin/article', '', 'file-earmark-text', 10, 1, NOW(), NOW()),
(11, 10, '文章管理', 'content.article', 1, '/admin/article', '', 'file-earmark-text', 1, 1, NOW(), NOW()),
(111, 11, '新增内容', 'content.article.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(112, 11, '编辑内容', 'content.article.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(113, 11, '删除内容', 'content.article.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(114, 11, '发布内容', 'content.article.publish', 2, '', '', '', 4, 1, NOW(), NOW()),

(12, 10, '栏目管理', 'content.category', 1, '/admin/category', '', 'folder', 2, 1, NOW(), NOW()),
(121, 12, '新增栏目', 'content.category.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(122, 12, '编辑栏目', 'content.category.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(123, 12, '删除栏目', 'content.category.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

(13, 10, '单页管理', 'content.page', 1, '/admin/page', '', 'file-earmark', 3, 1, NOW(), NOW()),
(131, 13, '编辑单页', 'content.page.edit', 2, '', '', '', 1, 1, NOW(), NOW()),

(14, 10, '内容模型', 'content.model', 1, '/admin/model', '', 'layers', 4, 1, NOW(), NOW()),
(141, 14, '新增模型', 'content.model.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(142, 14, '编辑模型', 'content.model.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(143, 14, '删除模型', 'content.model.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

-- ========== 媒体管理 ==========
(20, 0, '媒体管理', 'media', 1, '/admin/attachment', '', 'paperclip', 20, 1, NOW(), NOW()),
(21, 20, '附件管理', 'media.attachment', 1, '/admin/attachment', '', 'paperclip', 1, 1, NOW(), NOW()),
(211, 21, '上传附件', 'media.attachment.upload', 2, '', '', '', 1, 1, NOW(), NOW()),
(212, 21, '删除附件', 'media.attachment.delete', 2, '', '', '', 2, 1, NOW(), NOW()),

-- ========== 广告管理 ==========
(30, 0, '广告管理', 'ad', 1, '/admin/ad', '', 'badge-ad', 30, 1, NOW(), NOW()),
(31, 30, '广告列表', 'ad.list', 1, '/admin/ad', '', 'badge-ad', 1, 1, NOW(), NOW()),
(311, 31, '新增广告', 'ad.list.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(312, 31, '编辑广告', 'ad.list.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(313, 31, '删除广告', 'ad.list.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

(32, 30, '广告位管理', 'ad.position', 1, '/admin/ad-position', '', 'layout-text-sidebar-reverse', 2, 1, NOW(), NOW()),
(321, 32, '新增广告位', 'ad.position.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(322, 32, '编辑广告位', 'ad.position.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(323, 32, '删除广告位', 'ad.position.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

-- ========== 互动管理 ==========
(40, 0, '互动管理', 'interaction', 1, '/admin/comment', '', 'chat-dots', 40, 1, NOW(), NOW()),
(41, 40, '评论管理', 'interaction.comment', 1, '/admin/comment', '', 'chat-dots', 1, 1, NOW(), NOW()),
(411, 41, '审核评论', 'interaction.comment.audit', 2, '', '', '', 1, 1, NOW(), NOW()),
(412, 41, '删除评论', 'interaction.comment.delete', 2, '', '', '', 2, 1, NOW(), NOW()),
(413, 41, '回复评论', 'interaction.comment.reply', 2, '', '', '', 3, 1, NOW(), NOW()),

-- ========== 权限管理 ==========
(50, 0, '权限管理', 'system', 1, '/admin/department', '', 'shield-check', 50, 1, NOW(), NOW()),
(51, 50, '部门管理', 'system.department', 1, '/admin/department', '', 'building', 1, 1, NOW(), NOW()),
(511, 51, '新增部门', 'system.department.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(512, 51, '编辑部门', 'system.department.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(513, 51, '删除部门', 'system.department.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

(52, 50, '人员管理', 'system.admin', 1, '/admin/admin', '', 'person-gear', 2, 1, NOW(), NOW()),
(521, 52, '新增人员', 'system.admin.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(522, 52, '编辑人员', 'system.admin.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(523, 52, '删除人员', 'system.admin.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

(53, 50, '角色管理', 'system.role', 1, '/admin/role', '', 'person-badge', 3, 1, NOW(), NOW()),
(531, 53, '新增角色', 'system.role.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(532, 53, '编辑角色', 'system.role.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(533, 53, '删除角色', 'system.role.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(534, 53, '分配权限', 'system.role.permission', 2, '', '', '', 4, 1, NOW(), NOW()),

(54, 50, '权限管理', 'system.permission', 1, '/admin/permission', '', 'shield-check', 4, 1, NOW(), NOW()),
(541, 54, '新增权限', 'system.permission.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(542, 54, '编辑权限', 'system.permission.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(543, 54, '删除权限', 'system.permission.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

-- ========== 系统配置 ==========
(60, 0, '系统配置', 'config', 1, '/admin/config', '', 'gear', 60, 1, NOW(), NOW()),
(61, 60, '系统设置', 'config.system', 1, '/admin/config', '', 'gear', 1, 1, NOW(), NOW()),
(611, 61, '修改设置', 'config.system.edit', 2, '', '', '', 1, 1, NOW(), NOW()),

(62, 60, '操作日志', 'config.log', 1, '/admin/log', '', 'clock-history', 2, 1, NOW(), NOW()),
(621, 62, '删除日志', 'config.log.delete', 2, '', '', '', 1, 1, NOW(), NOW()),

(63, 60, '数据备份', 'config.backup', 1, '/admin/backup', '', 'database', 3, 1, NOW(), NOW()),
(631, 63, '创建备份', 'config.backup.create', 2, '', '', '', 1, 1, NOW(), NOW()),
(632, 63, '恢复备份', 'config.backup.restore', 2, '', '', '', 2, 1, NOW(), NOW()),
(633, 63, '删除备份', 'config.backup.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

(64, 60, '多语言', 'config.language', 1, '/admin/language', '', 'translate', 4, 1, NOW(), NOW()),
(641, 64, '新增语言', 'config.language.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(642, 64, '编辑语言', 'config.language.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(643, 64, '删除语言', 'config.language.delete', 2, '', '', '', 3, 1, NOW(), NOW());

-- 3. 重新绑定超级管理员所有权限
INSERT INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 1, id FROM `admin_permission`;

-- 4. 编辑角色权限：只给内容相关权限
INSERT INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 2, id FROM `admin_permission` WHERE `code` LIKE 'content.%' OR `code` IN ('dashboard', 'media', 'media.attachment', 'media.attachment.upload');

-- 5. 审核员角色权限：内容查看 + 评论审核
INSERT INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 3, id FROM `admin_permission` WHERE `code` IN (
    'dashboard', 'content', 'content.article', 'content.page', 'content.model',
    'content.category', 'interaction', 'interaction.comment',
    'interaction.comment.audit', 'interaction.comment.reply',
    'content.article.edit', 'content.article.publish'
);
