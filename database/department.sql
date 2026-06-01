-- 创建部门表
CREATE TABLE IF NOT EXISTS `department` (
    `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
    `parent_id` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '父级部门ID',
    `name` varchar(100) NOT NULL COMMENT '部门名称',
    `code` varchar(50) NOT NULL COMMENT '部门编码',
    `leader_id` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '部门负责人ID',
    `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
    `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态:0禁用,1启用',
    `create_time` datetime DEFAULT NULL,
    `update_time` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `code` (`code`),
    KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='部门表';

-- 修改管理员表，添加部门ID字段
ALTER TABLE `admin` 
    ADD COLUMN `dept_id` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '部门ID' AFTER `id`,
    ADD KEY `dept_id` (`dept_id`);