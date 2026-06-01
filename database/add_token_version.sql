-- 添加 token_version 字段（密码修改后旧Token自动失效）
ALTER TABLE `admin` ADD COLUMN `token_version` INT NOT NULL DEFAULT 0 COMMENT 'Token版本号（密码修改后+1，使旧Token失效）';
