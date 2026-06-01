-- ============================================================
-- 站内通知表
-- ============================================================
DROP TABLE IF EXISTS `notification`;
CREATE TABLE `notification` (
    `id`          int(11)      NOT NULL AUTO_INCREMENT COMMENT '通知ID',
    `admin_id`    int(11)      NOT NULL DEFAULT 0 COMMENT '接收人管理员ID，0为全员通知',
    `type`        varchar(30)  NOT NULL DEFAULT 'system' COMMENT '通知类型: system/comment/login/content',
    `title`       varchar(200) NOT NULL COMMENT '通知标题',
    `content`     text         COMMENT '通知内容',
    `link`        varchar(500) COMMENT '跳转链接',
    `is_read`     tinyint(1)   NOT NULL DEFAULT 0 COMMENT '是否已读: 0-未读 1-已读',
    `read_time`   datetime     COMMENT '阅读时间',
    `create_time` datetime     DEFAULT NULL,
    `update_time` datetime     DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_admin_id` (`admin_id`),
    KEY `idx_type` (`type`),
    KEY `idx_is_read` (`is_read`),
    KEY `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='站内通知表';
