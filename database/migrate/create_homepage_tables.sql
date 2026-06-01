-- =============================================
-- 首页动态内容管理 — 5张表+种子数据
-- 日期: 2026-05-12
-- =============================================

-- 1. 功能特性卡片
DROP TABLE IF EXISTS `home_feature`;
CREATE TABLE `home_feature` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL COMMENT '标题',
  `description` varchar(500) NOT NULL DEFAULT '' COMMENT '描述',
  `icon_image` varchar(255) DEFAULT '' COMMENT '图标图片URL',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`, `sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='首页功能特性卡片';

INSERT INTO `home_feature` (`title`, `description`, `icon_image`, `sort`, `status`, `create_time`, `update_time`) VALUES
('招生管理', '从线索获取、跟进、签约到入学，全流程数字化管理。自动分析招生数据，提升转化率。', '', 1, 1, NOW(), NOW()),
('课程管理', '灵活配置课程体系、班级课表、教师排课。支持多校区管理，满足各类教学场景需求。', '', 2, 1, NOW(), NOW()),
('在线学习', '支持视频课程、直播教学、作业布置、在线考试。学员随时随地学习，学习进度可视化。', '', 3, 1, NOW(), NOW()),
('财务管理', '收入支出明细、发票管理、欠费提醒、自动对账。财务报表一键生成，财务状况一目了然。', '', 4, 1, NOW(), NOW()),
('数据分析', '多维度数据看板，招生报表、业绩统计、学员分析。用数据驱动决策，让管理有据可依。', '', 5, 1, NOW(), NOW()),
('权限安全', '精细化角色权限控制，数据权限隔离。操作日志全程记录，保障系统数据安全合规。', '', 6, 1, NOW(), NOW());

-- 2. 解决方案卡片
DROP TABLE IF EXISTS `home_solution`;
CREATE TABLE `home_solution` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL COMMENT '标题',
  `description` varchar(500) NOT NULL DEFAULT '' COMMENT '描述',
  `features` json DEFAULT NULL COMMENT '特性列表 JSON数组',
  `icon_image` varchar(255) DEFAULT '' COMMENT '图标图片URL',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0 COMMENT '热门推荐 1是 0否',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`, `sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='首页解决方案卡片';

INSERT INTO `home_solution` (`title`, `description`, `features`, `icon_image`, `is_featured`, `sort`, `status`, `create_time`, `update_time`) VALUES
('K12培训机构', '针对中小学辅导、素质教育的综合管理方案。支持课程顾问、试听管理、续费提醒等场景。', '["招生线索管理","排课冲突检测","家校互通","续费预警"]', '', 0, 1, 1, NOW(), NOW()),
('职业技能培训', '面向IT、设计、语言等职业技能培训机构的数字化管理平台。课程体系灵活，支持多种班型。', '["多班型管理","在线题库考试","证书发放","就业跟踪"]', '', 1, 2, 1, NOW(), NOW()),
('艺术体育培训', '针对音乐、美术、体育等特长培训的管理系统。支持考勤打卡、赛事管理、考级记录。', '["智能考勤","赛事管理","考级记录","成长档案"]', '', 0, 3, 1, NOW(), NOW());

-- 3. 客户案例/评价
DROP TABLE IF EXISTS `home_case`;
CREATE TABLE `home_case` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `client_name` varchar(50) NOT NULL COMMENT '客户名称',
  `client_avatar` varchar(255) DEFAULT '' COMMENT '客户头像URL',
  `company` varchar(100) DEFAULT '' COMMENT '公司/机构名称',
  `position` varchar(50) DEFAULT '' COMMENT '职位',
  `content` text COMMENT '评价内容',
  `rating` tinyint(1) NOT NULL DEFAULT 5 COMMENT '星级评分 1-5',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`, `sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='首页客户案例';

INSERT INTO `home_case` (`client_name`, `company`, `position`, `content`, `rating`, `sort`, `status`, `create_time`, `update_time`) VALUES
('张校长', '新东方教育', '校区负责人', 'EduAdmin帮助我们实现了招生流程的全面数字化，招生效率提升了40%，学员信息管理也更加规范。', 5, 1, 1, NOW(), NOW()),
('李老师', '好未来教育', '教务主管', '课程排课和教师管理功能非常实用，多校区统一管理让我们的运营效率大幅提升。', 5, 2, 1, NOW(), NOW()),
('王经理', '达内科技', '运营总监', '数据分析功能让我们能够实时掌握各校区的运营状况，数据驱动的决策让管理更加科学。', 4, 3, 1, NOW(), NOW());

-- 4. 合作伙伴Logo
DROP TABLE IF EXISTS `home_partner`;
CREATE TABLE `home_partner` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT '合作伙伴名称',
  `logo_image` varchar(255) NOT NULL DEFAULT '' COMMENT 'Logo图片URL',
  `website_url` varchar(255) DEFAULT '' COMMENT '官网链接',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`, `sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='首页合作伙伴';

-- 合作伙伴种子数据为空，由后台添加

-- 5. 数据统计
DROP TABLE IF EXISTS `home_statistic`;
CREATE TABLE `home_statistic` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(50) NOT NULL COMMENT '统计标签',
  `value` varchar(30) NOT NULL COMMENT '统计数值',
  `suffix` varchar(10) DEFAULT '' COMMENT '数值后缀如+、%、W+',
  `icon_class` varchar(50) DEFAULT '' COMMENT '图标类名',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`, `sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='首页数据统计';

INSERT INTO `home_statistic` (`label`, `value`, `suffix`, `icon_class`, `sort`, `status`, `create_time`, `update_time`) VALUES
('服务教育机构', '500', '+', 'bi-building', 1, 1, NOW(), NOW()),
('服务可用性', '99.9', '%', 'bi-shield-check', 2, 1, NOW(), NOW()),
('日均访问量', '10', 'W+', 'bi-graph-up', 3, 1, NOW(), NOW()),
('学员总数', '50', 'W+', 'bi-people-fill', 4, 1, NOW(), NOW());
