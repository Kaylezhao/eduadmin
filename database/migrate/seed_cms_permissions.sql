-- ============================================
-- CMS 后台菜单权限种子
-- 在"内容管理"菜单下新增 CMS 栏目和 CMS 内容
-- ============================================

-- 父菜单：CMS 栏目管理 (type=1, parent=10)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`) VALUES
(15, 10, 'CMS栏目', 'cms.channel', 1, '/admin/cms-channel', '', 'folder', 15, 1);

-- 父菜单：CMS 内容管理 (type=1, parent=10)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`) VALUES
(16, 10, 'CMS内容', 'cms.content', 1, '/admin/cms-content', '', 'file-earmark-text', 16, 1);

-- CMS栏目 - 操作按钮 (type=2)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `sort`, `status`) VALUES
(151, 15, '新增栏目', 'cms.channel.add', 2, 1, 1),
(152, 15, '编辑栏目', 'cms.channel.edit', 2, 2, 1),
(153, 15, '删除栏目', 'cms.channel.delete', 2, 3, 1);

-- CMS内容 - 操作按钮 (type=2)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `sort`, `status`) VALUES
(161, 16, '新增内容', 'cms.content.add', 2, 1, 1),
(162, 16, '编辑内容', 'cms.content.edit', 2, 2, 1),
(163, 16, '删除内容', 'cms.content.delete', 2, 3, 1),
(164, 16, '发布内容', 'cms.content.publish', 2, 4, 1);
