-- ============================================
-- CMS内容发布增强 - 数据库迁移
-- 新增字段：副标题、副栏目、文档属性标记、手机端正文、AI声明
-- 日期: 2026-04-26
-- ============================================

-- 副标题
ALTER TABLE `cms_content` 
  ADD COLUMN IF NOT EXISTS `subtitle` varchar(200) DEFAULT '' COMMENT '副标题' AFTER `title`;

-- 副栏目（次要分类，0表示无）
ALTER TABLE `cms_content` 
  ADD COLUMN IF NOT EXISTS `sub_channel_id` int(11) DEFAULT 0 COMMENT '副栏目ID' AFTER `channel_id`;

-- 文档属性标记（逗号分隔：headline,recommend,featured,has_image,external_link）
ALTER TABLE `cms_content` 
  ADD COLUMN IF NOT EXISTS `flags` varchar(100) DEFAULT '' COMMENT '文档属性标记' AFTER `keywords`;

-- 手机端正文
ALTER TABLE `cms_content` 
  ADD COLUMN IF NOT EXISTS `mobile_content` longtext COMMENT '手机端正文' AFTER `content`;

-- AI创作声明
ALTER TABLE `cms_content` 
  ADD COLUMN IF NOT EXISTS `is_ai_generated` tinyint(1) DEFAULT 0 COMMENT 'AI创作声明:0否1是' AFTER `expired_at`;
