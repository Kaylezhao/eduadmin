-- =============================================
-- 系统配置种子数据修复与补全
-- 修复：分组对齐、代码统一、新增缺失配置项
-- =============================================

-- 1. 修复 SEO 配置分组：从 base 移到 seo
UPDATE `system_config` SET `group` = 'seo' WHERE `code` IN ('seo_title', 'seo_keywords', 'seo_description') AND `group` = 'base';

-- 2. 重命名 upload 配置代码以匹配表单
UPDATE `system_config` SET `code` = 'upload_types', `name` = '允许上传类型' WHERE `code` = 'upload_type';
UPDATE `system_config` SET `code` = 'upload_max_size', `name` = '最大文件大小(MB)' WHERE `code` = 'upload_size';

-- 3. 补全网站信息 (base) 缺失配置
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `sort`, `remark`, `create_time`, `update_time`) VALUES
('base', '站点状态', 'site_status', 'radio', '1', 0, '1=开放 0=关闭', NOW(), NOW()),
('base', '网站网址', 'site_url', 'text', 'http://localhost', 6, '完整访问地址，用于生成链接和Sitemap', NOW(), NOW()),
('base', '公安备案号', 'site_gongan', 'text', '', 8, '公安机关备案号，留空不显示', NOW(), NOW()),
('base', '关闭提示语', 'site_close_tip', 'textarea', '网站维护中，请稍后再访问...', 9, '网站关闭时显示的提示信息', NOW(), NOW());

-- 4. 补全上传设置 (upload) 缺失配置
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `sort`, `remark`, `create_time`, `update_time`) VALUES
('upload', '上传目录', 'upload_dir', 'text', 'uploads', 0, '附件上传根目录', NOW(), NOW()),
('upload', '图片水印', 'upload_watermark', 'radio', '0', 4, '0=关闭 1=开启', NOW(), NOW());

-- 5. 邮件设置 (email) 初始配置
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `sort`, `remark`, `create_time`, `update_time`) VALUES
('email', 'SMTP服务器', 'smtp_host', 'text', '', 1, '例如 smtp.qq.com', NOW(), NOW()),
('email', 'SMTP端口', 'smtp_port', 'number', '465', 2, 'SSL默认465，TLS默认587', NOW(), NOW()),
('email', '发件人邮箱', 'smtp_user', 'text', '', 3, '', NOW(), NOW()),
('email', '邮箱密码/授权码', 'smtp_pass', 'text', '', 4, 'QQ邮箱请填写授权码', NOW(), NOW()),
('email', 'SSL加密', 'smtp_ssl', 'radio', '1', 5, '1=开启 0=关闭', NOW(), NOW());

-- 6. 安全设置 (safe) 初始配置
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `sort`, `remark`, `create_time`, `update_time`) VALUES
('safe', '登录失败上限', 'login_max_attempts', 'number', '5', 1, '超过此次数将临时锁定账号', NOW(), NOW()),
('safe', '锁定时长(分钟)', 'login_lock_duration', 'number', '30', 2, '锁定持续分钟数', NOW(), NOW()),
('safe', '登录验证码', 'login_captcha', 'radio', '1', 3, '1=开启图形验证码 0=关闭', NOW(), NOW()),
('safe', '操作日志', 'admin_log', 'radio', '1', 4, '1=记录管理员操作 0=关闭', NOW(), NOW()),
('safe', 'IP白名单', 'ip_whitelist', 'textarea', '', 5, '每行一个IP地址，留空不限制', NOW(), NOW());
