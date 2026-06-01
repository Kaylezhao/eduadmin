-- 确保 content_model 表有 is_system 和 icon 列
ALTER TABLE `content_model` ADD COLUMN IF NOT EXISTS `is_system` tinyint(1) DEFAULT 0 COMMENT '是否系统模型 1=系统 0=自定义' AFTER `sort`;
ALTER TABLE `content_model` ADD COLUMN IF NOT EXISTS `icon` varchar(100) DEFAULT NULL COMMENT '图标' AFTER `description`;

-- 检查 model_field 表结构是否正确，确保列名对齐代码
-- 如果是旧表结构（name/field/type），先重命名
-- 已通过 fix_model_field_table.sql 处理
