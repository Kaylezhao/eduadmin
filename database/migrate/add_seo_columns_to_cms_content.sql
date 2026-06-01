-- 为 cms_content 表添加 SEO 字段（如果不存在）
-- 日期: 2026-04-26

-- 检查并添加 seo_title
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cms_content' AND COLUMN_NAME = 'seo_title';
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `cms_content` ADD COLUMN `seo_title` varchar(200) DEFAULT '''' COMMENT ''SEO标题'' AFTER `description`',
    'SELECT ''seo_title already exists'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 检查并添加 seo_keywords
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cms_content' AND COLUMN_NAME = 'seo_keywords';
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `cms_content` ADD COLUMN `seo_keywords` varchar(200) DEFAULT '''' COMMENT ''SEO关键词'' AFTER `seo_title`',
    'SELECT ''seo_keywords already exists'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 检查并添加 seo_description
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cms_content' AND COLUMN_NAME = 'seo_description';
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `cms_content` ADD COLUMN `seo_description` varchar(500) DEFAULT '''' COMMENT ''SEO描述'' AFTER `seo_keywords`',
    'SELECT ''seo_description already exists'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
