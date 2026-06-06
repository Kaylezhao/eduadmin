-- 管理员角色关联表
CREATE TABLE IF NOT EXISTS `admin_role_relation` (
    `admin_id` int(11) unsigned NOT NULL COMMENT '管理员ID',
    `role_id` int(11) unsigned NOT NULL COMMENT '角色ID',
    PRIMARY KEY (`admin_id`, `role_id`),
    KEY `admin_id` (`admin_id`),
    KEY `role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员角色关联表';
