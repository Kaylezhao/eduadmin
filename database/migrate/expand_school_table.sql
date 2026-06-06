-- 扩展院校库表字段（留学咨询机构版本）
-- 执行时间: 2026-06-06
-- 说明: 在原有 school 表基础上增加更多实用字段

ALTER TABLE `school` 
ADD COLUMN `city` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '所在城市' AFTER `country_id`,
ADD COLUMN `qs_ranking` INT DEFAULT NULL COMMENT 'QS世界排名' AFTER `ranking`,
ADD COLUMN `us_news_ranking` INT DEFAULT NULL COMMENT 'US News排名' AFTER `qs_ranking`,
ADD COLUMN `times_ranking` INT DEFAULT NULL COMMENT 'THE泰晤士排名' AFTER `us_news_ranking`,
ADD COLUMN `tuition_min` DECIMAL(10,2) DEFAULT NULL COMMENT '最低学费(年/美元)' AFTER `tuition_range`,
ADD COLUMN `tuition_max` DECIMAL(10,2) DEFAULT NULL COMMENT '最高学费(年/美元)' AFTER `tuition_min`,
ADD COLUMN `application_deadline` DATE DEFAULT NULL COMMENT '申请截止日期' AFTER `accommodation`,
ADD COLUMN `admission_rate` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '录取率' AFTER `application_deadline`,
ADD COLUMN `popular_programs` TEXT COMMENT '热门专业JSON' AFTER `admission_rate`,
ADD COLUMN `established_year` INT DEFAULT NULL COMMENT '建校年份' AFTER `popular_programs`,
ADD COLUMN `student_faculty_ratio` VARCHAR(50) NOT NULL DEFAULT '' COMMENT '师生比' AFTER `established_year`,
ADD COLUMN `international_students` VARCHAR(50) NOT NULL DEFAULT '' COMMENT '国际学生比例' AFTER `student_faculty_ratio`,
ADD COLUMN `campus_area` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '校园面积' AFTER `international_students`,
ADD COLUMN `address` VARCHAR(300) NOT NULL DEFAULT '' COMMENT '详细地址' AFTER `campus_area`,
ADD COLUMN `slug` VARCHAR(100) NOT NULL DEFAULT '' COMMENT 'URL别名' AFTER `name`,
ADD UNIQUE KEY `idx_slug` (`slug`);

-- 更新索引
ALTER TABLE `school`
ADD KEY `idx_qs_ranking` (`qs_ranking`),
ADD KEY `idx_city` (`city`);
