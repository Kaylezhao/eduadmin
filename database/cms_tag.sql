-- CMS 标签系统数据表
-- 日期: 2026-04-26

-- 标签表
CREATE TABLE IF NOT EXISTS `cms_tag` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '标签名称',
  `slug` varchar(100) NOT NULL COMMENT 'URL别名',
  `count` int(11) DEFAULT 0 COMMENT '引用次数',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_name` (`name`),
  UNIQUE KEY `uk_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CMS标签表';

-- 内容-标签关联表
CREATE TABLE IF NOT EXISTS `cms_post_tag` (
  `post_id` int(11) NOT NULL COMMENT '内容ID',
  `tag_id` int(11) NOT NULL COMMENT '标签ID',
  PRIMARY KEY (`post_id`, `tag_id`),
  KEY `idx_tag_id` (`tag_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='内容-标签关联表';
