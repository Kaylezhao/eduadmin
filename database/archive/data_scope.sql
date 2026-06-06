-- ========================================
-- 数据权限功能 - 数据库变更
-- ========================================

-- 角色表添加数据权限字段
ALTER TABLE `admin_role`
    ADD COLUMN `data_scope` tinyint(1) NOT NULL DEFAULT '1' COMMENT '数据权限范围:1全部数据,2本部门数据,3本部门及以下数据,4仅本人数据,5自定义部门' AFTER `description`,
    ADD COLUMN `custom_dept_ids` varchar(500) DEFAULT NULL COMMENT '自定义部门ID（逗号分隔，data_scope=5时使用）' AFTER `data_scope`;

-- 更新超级管理员角色为全部数据权限
UPDATE `admin_role` SET `data_scope` = 1 WHERE `code` = 'super_admin';
