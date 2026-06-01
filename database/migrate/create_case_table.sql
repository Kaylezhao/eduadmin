-- 成功案例表
CREATE TABLE IF NOT EXISTS `case` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_name` varchar(100) NOT NULL DEFAULT '' COMMENT '学生姓名',
  `avatar` varchar(500) NOT NULL DEFAULT '' COMMENT '头像',
  `target_country_id` int(11) NOT NULL DEFAULT 0 COMMENT '录取国家',
  `target_school_id` int(11) NOT NULL DEFAULT 0 COMMENT '录取院校',
  `major` varchar(200) NOT NULL DEFAULT '' COMMENT '录取专业',
  `description` text COMMENT '案例描述',
  `content` longtext COMMENT '详细内容',
  `offer_image` varchar(500) NOT NULL DEFAULT '' COMMENT 'offer截图',
  `tags` varchar(300) NOT NULL DEFAULT '' COMMENT '标签',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否精选',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 0禁用 1启用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_country` (`target_country_id`),
  KEY `idx_school` (`target_school_id`),
  KEY `idx_status` (`status`),
  KEY `idx_sort` (`sort`),
  KEY `idx_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='成功案例';
