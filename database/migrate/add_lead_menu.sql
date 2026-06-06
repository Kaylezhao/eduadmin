-- ============================================
-- 客户线索管理菜单权限种子
-- 在后台侧边栏新增"客户管理"菜单组
-- ============================================

-- 父菜单：客户管理 (type=1, 顶级菜单)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`) VALUES
(60, 0, '客户管理', 'customer', 1, '/customer', '', 'people', 35, 1);

-- 子菜单：客户线索 (type=1, parent=60)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`) VALUES
(61, 60, '客户线索', 'customer.lead', 1, '/admin/lead', '', 'person-lines-fill', 1, 1);

-- 客户线索 - 操作按钮 (type=2)
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `sort`, `status`) VALUES
(611, 61, '查看线索', 'customer.lead.view', 2, 1, 1),
(612, 61, '编辑线索', 'customer.lead.edit', 2, 2, 1),
(613, 61, '删除线索', 'customer.lead.delete', 2, 3, 1),
(614, 61, '分配顾问', 'customer.lead.assign', 2, 4, 1),
(615, 61, '导出数据', 'customer.lead.export', 2, 5, 1);

-- 为超级管理员角色(id=1)自动添加新权限
INSERT IGNORE INTO `role_permission_relation` (`role_id`, `permission_id`) VALUES
(1, 60), (1, 61), (1, 611), (1, 612), (1, 613), (1, 614), (1, 615);
