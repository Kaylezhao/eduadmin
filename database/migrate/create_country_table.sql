-- 留学国家表
CREATE TABLE IF NOT EXISTS `country` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '国家名（中文）',
  `en_name` varchar(100) NOT NULL DEFAULT '' COMMENT '英文名',
  `flag_image` varchar(500) NOT NULL DEFAULT '' COMMENT '国旗图片',
  `banner_image` varchar(500) NOT NULL DEFAULT '' COMMENT '顶部 Banner',
  `thumbnail` varchar(500) NOT NULL DEFAULT '' COMMENT '列表缩略图',
  `description` text COMMENT '简介',
  `education_system` text COMMENT '教育体系介绍',
  `advantages` text COMMENT '留学优势',
  `cost_range` varchar(100) NOT NULL DEFAULT '' COMMENT '费用范围',
  `visa_info` text COMMENT '签证信息',
  `climate` varchar(200) NOT NULL DEFAULT '' COMMENT '气候',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 0禁用 1启用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='留学国家';
