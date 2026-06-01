-- CMS模型构建器 权限菜单
-- 父级菜单项（挂在"内容管理" id=10 下）
INSERT INTO `admin_permission` (`parent_id`, `name`, `code`, `type`, `path`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(10, 'CMS模型构建器', 'cms.model', 1, '/admin/cms-model', 'boxes', 5, 1, NOW(), NOW());

-- 获取刚插入的ID作为 parent
SET @cms_model_id = LAST_INSERT_ID();

-- 子菜单项
INSERT INTO `admin_permission` (`parent_id`, `name`, `code`, `type`, `path`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(@cms_model_id, '模型列表', 'cms.model.index', 1, '/admin/cms-model/index', 'list', 1, 1, NOW(), NOW()),
(@cms_model_id, '构建器', 'cms.model.builder', 1, '/admin/cms-model/builder', 'grid-3x3', 2, 1, NOW(), NOW());

-- 超级管理员角色关联新权限到 role_permission_relation
INSERT INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 1, id FROM `admin_permission` WHERE code IN ('cms.model', 'cms.model.index', 'cms.model.builder');
