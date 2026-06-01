ALTER TABLE `model_field`
  ADD COLUMN `is_show` tinyint(1) DEFAULT 1 COMMENT '是否在表单中显示' AFTER `is_required`,
  ADD COLUMN `validate_rule` varchar(255) DEFAULT NULL COMMENT '验证规则' AFTER `sort`,
  ADD COLUMN `tips` varchar(255) DEFAULT NULL COMMENT '提示信息' AFTER `validate_rule`;
