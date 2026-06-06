-- 修复 model_field 表结构
-- 将旧列名映射到代码使用的列名，并添加缺失列

-- 1. 重命名 name → field_label（显示名称）
ALTER TABLE `model_field` CHANGE COLUMN `name` `field_label` varchar(50) NOT NULL COMMENT '字段标题';

-- 2. 重命名 field → field_name（数据库字段名）
ALTER TABLE `model_field` CHANGE COLUMN `field` `field_name` varchar(50) NOT NULL COMMENT '字段名';

-- 3. 重命名 type → field_type（字段类型）
ALTER TABLE `model_field` CHANGE COLUMN `type` `field_type` varchar(30) NOT NULL COMMENT '字段类型';

-- 4. 删除旧列（如果存在）
ALTER TABLE `model_field` DROP COLUMN IF EXISTS `length`;
ALTER TABLE `model_field` DROP COLUMN IF EXISTS `status`;

-- 5. 修改 default 列名（保留关键字冲突）
ALTER TABLE `model_field` CHANGE COLUMN `default` `default_value` varchar(255) DEFAULT NULL COMMENT '默认值';

-- 6. 添加缺失列
ALTER TABLE `model_field` ADD COLUMN IF NOT EXISTS `options` text DEFAULT NULL COMMENT '选项值' AFTER `default_value`;
ALTER TABLE `model_field` ADD COLUMN IF NOT EXISTS `is_show` tinyint(1) DEFAULT 1 COMMENT '是否显示' AFTER `is_required`;
ALTER TABLE `model_field` ADD COLUMN IF NOT EXISTS `validate_rule` varchar(255) DEFAULT NULL COMMENT '验证规则' AFTER `sort`;
ALTER TABLE `model_field` ADD COLUMN IF NOT EXISTS `tips` varchar(255) DEFAULT NULL COMMENT '提示信息' AFTER `validate_rule`;
