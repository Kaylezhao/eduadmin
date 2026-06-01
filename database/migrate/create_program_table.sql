-- 留学项目表
CREATE TABLE IF NOT EXISTS `program` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL DEFAULT '' COMMENT '项目名',
  `icon` varchar(100) NOT NULL DEFAULT '' COMMENT 'Bootstrap图标名',
  `short_desc` varchar(500) NOT NULL DEFAULT '' COMMENT '简短描述',
  `description` text COMMENT '详细介绍',
  `features` text COMMENT '服务特色(JSON)',
  `price_range` varchar(100) NOT NULL DEFAULT '' COMMENT '价格范围',
  `process_steps` text COMMENT '流程步骤(JSON)',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 0禁用 1启用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='留学项目';
