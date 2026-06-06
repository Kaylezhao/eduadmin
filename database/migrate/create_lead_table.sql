-- 客户线索表（咨询表单）
-- 执行时间: 2026-06-06

CREATE TABLE IF NOT EXISTS `lead` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '姓名',
  `phone` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
  `email` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱',
  `wechat` varchar(100) NOT NULL DEFAULT '' COMMENT '微信号',
  `target_country` int(11) DEFAULT NULL COMMENT '目标国家ID',
  `target_school` int(11) DEFAULT NULL COMMENT '目标院校ID',
  `target_program` int(11) DEFAULT NULL COMMENT '目标项目ID',
  `education_level` varchar(50) NOT NULL DEFAULT '' COMMENT '当前学历(高中/本科/硕士)',
  `budget` varchar(100) NOT NULL DEFAULT '' COMMENT '预算范围',
  `intake_time` varchar(50) NOT NULL DEFAULT '' COMMENT '计划入学时间',
  `message` text COMMENT '留言内容',
  `source` varchar(100) NOT NULL DEFAULT '' COMMENT '来源渠道(首页/院校详情/文章页等)',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态(0待跟进/1已联系/2已签约/3已流失)',
  `assign_to` int(11) DEFAULT NULL COMMENT '分配给顾问ID',
  `follow_up_notes` text COMMENT '跟进记录JSON',
  `first_contact_time` datetime DEFAULT NULL COMMENT '首次联系时间',
  `last_contact_time` datetime DEFAULT NULL COMMENT '最后联系时间',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  `delete_time` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_assign` (`assign_to`),
  KEY `idx_create` (`create_time`),
  KEY `idx_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='客户线索表';
