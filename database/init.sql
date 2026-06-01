-- EduAdmin 数据库初始化脚本
-- MySQL 8.0+
-- 创建数据库: CREATE DATABASE eduadmin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- 管理员表
-- ----------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL COMMENT '用户名',
  `password` varchar(255) NOT NULL COMMENT '密码',
  `nickname` varchar(50) DEFAULT NULL COMMENT '昵称',
  `avatar` varchar(255) DEFAULT NULL COMMENT '头像',
  `email` varchar(100) DEFAULT NULL COMMENT '邮箱',
  `phone` varchar(20) DEFAULT NULL COMMENT '手机号',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态:0禁用,1启用',
  `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) DEFAULT NULL COMMENT '最后登录IP',
  `login_count` int(11) DEFAULT 0 COMMENT '登录次数',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `delete_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员表';

-- ----------------------------
-- 角色表
-- ----------------------------
DROP TABLE IF EXISTS `admin_role`;
CREATE TABLE `admin_role` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '角色名称',
  `code` varchar(50) NOT NULL COMMENT '角色标识',
  `description` varchar(255) DEFAULT NULL COMMENT '描述',
  `data_scope` tinyint(1) NOT NULL DEFAULT '1' COMMENT '数据权限范围:1全部数据,2本部门数据,3本部门及以下数据,4仅本人数据,5自定义部门',
  `custom_dept_ids` varchar(500) DEFAULT NULL COMMENT '自定义部门ID（逗号分隔，data_scope=5时使用）',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='角色表';

-- ----------------------------
-- 权限表
-- ----------------------------
DROP TABLE IF EXISTS `admin_permission`;
CREATE TABLE `admin_permission` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT 0 COMMENT '父级ID',
  `name` varchar(50) NOT NULL COMMENT '权限名称',
  `code` varchar(100) NOT NULL COMMENT '权限标识',
  `type` tinyint(1) DEFAULT 1 COMMENT '类型:1菜单,2按钮,3接口',
  `path` varchar(255) DEFAULT NULL COMMENT '路由路径',
  `component` varchar(255) DEFAULT NULL COMMENT '组件',
  `icon` varchar(50) DEFAULT NULL COMMENT '图标',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='权限表';

-- ----------------------------
-- 管理员-角色关联表
-- ----------------------------
DROP TABLE IF EXISTS `admin_role_relation`;
CREATE TABLE `admin_role_relation` (
  `admin_id` int(11) NOT NULL COMMENT '管理员ID',
  `role_id` int(11) NOT NULL COMMENT '角色ID',
  UNIQUE KEY `admin_role` (`admin_id`,`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员角色关联表';

-- ----------------------------
-- 角色-权限关联表
-- ----------------------------
DROP TABLE IF EXISTS `role_permission_relation`;
CREATE TABLE `role_permission_relation` (
  `role_id` int(11) NOT NULL COMMENT '角色ID',
  `permission_id` int(11) NOT NULL COMMENT '权限ID',
  UNIQUE KEY `role_permission` (`role_id`,`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='角色权限关联表';

-- ----------------------------
-- 栏目分类表
-- ----------------------------
DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT 0 COMMENT '父级ID',
  `name` varchar(100) NOT NULL COMMENT '栏目名称',
  `en_name` varchar(100) DEFAULT NULL COMMENT '英文名称',
  `type` tinyint(1) DEFAULT 1 COMMENT '类型:1列表,2单页,3链接',
  `model_id` int(11) DEFAULT 0 COMMENT '模型ID',
  `seo_title` varchar(255) DEFAULT NULL COMMENT 'SEO标题',
  `seo_keywords` varchar(255) DEFAULT NULL COMMENT 'SEO关键词',
  `seo_description` text COMMENT 'SEO描述',
  `template_list` varchar(100) DEFAULT NULL COMMENT '列表模板',
  `template_detail` varchar(100) DEFAULT NULL COMMENT '详情模板',
  `cover` varchar(255) DEFAULT NULL COMMENT '封面图',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `is_nav` tinyint(1) DEFAULT 1 COMMENT '是否导航显示',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='栏目分类表';

-- ----------------------------
-- 内容模型表
-- ----------------------------
DROP TABLE IF EXISTS `content_model`;
CREATE TABLE `content_model` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '模型名称',
  `table_name` varchar(50) NOT NULL COMMENT '数据表名',
  `description` varchar(255) DEFAULT NULL COMMENT '描述',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='内容模型表';

-- ----------------------------
-- 模型字段表
-- ----------------------------
DROP TABLE IF EXISTS `model_field`;
CREATE TABLE `model_field` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `model_id` int(11) NOT NULL COMMENT '模型ID',
  `name` varchar(50) NOT NULL COMMENT '字段名称',
  `field` varchar(50) NOT NULL COMMENT '字段标识',
  `type` varchar(30) NOT NULL COMMENT '字段类型',
  `length` int(11) DEFAULT NULL COMMENT '长度',
  `default` varchar(255) DEFAULT NULL COMMENT '默认值',
  `is_required` tinyint(1) DEFAULT 0 COMMENT '是否必填',
  `is_search` tinyint(1) DEFAULT 0 COMMENT '是否可搜索',
  `is_list` tinyint(1) DEFAULT 0 COMMENT '列表显示',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `model_id` (`model_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='模型字段表';

-- ----------------------------
-- 文章主表
-- ----------------------------
DROP TABLE IF EXISTS `article`;
CREATE TABLE `article` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL COMMENT '栏目ID',
  `model_id` int(11) DEFAULT 1 COMMENT '模型ID',
  `title` varchar(255) NOT NULL COMMENT '标题',
  `subtitle` varchar(255) DEFAULT NULL COMMENT '副标题',
  `author` varchar(50) DEFAULT NULL COMMENT '作者',
  `source` varchar(100) DEFAULT NULL COMMENT '来源',
  `cover` varchar(255) DEFAULT NULL COMMENT '封面图',
  `summary` text COMMENT '摘要',
  `content` longtext COMMENT '内容',
  `seo_title` varchar(255) DEFAULT NULL COMMENT 'SEO标题',
  `seo_keywords` varchar(255) DEFAULT NULL COMMENT 'SEO关键词',
  `seo_description` text COMMENT 'SEO描述',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `type` varchar(20) DEFAULT 'article' COMMENT '类型:article文章,page单页',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态:0草稿,1发布,2审核中',
  `is_top` tinyint(1) DEFAULT 0 COMMENT '是否置顶',
  `is_recommend` tinyint(1) DEFAULT 0 COMMENT '是否推荐',
  `is_hot` tinyint(1) DEFAULT 0 COMMENT '是否热门',
  `view_count` int(11) DEFAULT 0 COMMENT '浏览次数',
  `like_count` int(11) DEFAULT 0 COMMENT '点赞数',
  `comment_count` int(11) DEFAULT 0 COMMENT '评论数',
  `publish_time` datetime DEFAULT NULL COMMENT '发布时间',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `delete_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `status` (`status`),
  KEY `is_top` (`is_top`),
  KEY `is_recommend` (`is_recommend`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='文章主表';

-- ----------------------------
-- 单页内容表
-- ----------------------------
DROP TABLE IF EXISTS `page`;
CREATE TABLE `page` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL COMMENT '栏目ID',
  `title` varchar(255) NOT NULL COMMENT '标题',
  `content` longtext COMMENT '内容',
  `template` varchar(100) DEFAULT NULL COMMENT '模板',
  `seo_title` varchar(255) DEFAULT NULL COMMENT 'SEO标题',
  `seo_keywords` varchar(255) DEFAULT NULL COMMENT 'SEO关键词',
  `seo_description` text COMMENT 'SEO描述',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='单页内容表';

-- ----------------------------
-- 系统配置表
-- ----------------------------
DROP TABLE IF EXISTS `system_config`;
CREATE TABLE `system_config` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(50) DEFAULT 'base' COMMENT '配置分组',
  `name` varchar(100) NOT NULL COMMENT '配置名称',
  `code` varchar(100) NOT NULL COMMENT '配置标识',
  `type` varchar(30) DEFAULT 'text' COMMENT '类型',
  `value` text COMMENT '配置值',
  `options` text COMMENT '选项',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `remark` varchar(255) DEFAULT NULL COMMENT '备注',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `group` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='系统配置表';

-- ----------------------------
-- 附件表
-- ----------------------------
DROP TABLE IF EXISTS `attachment`;
CREATE TABLE `attachment` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL COMMENT '上传者ID',
  `name` varchar(255) NOT NULL COMMENT '原始文件名',
  `path` varchar(500) NOT NULL COMMENT '存储路径',
  `url` varchar(500) NOT NULL COMMENT '访问URL',
  `mime` varchar(100) DEFAULT NULL COMMENT 'MIME类型',
  `ext` varchar(20) DEFAULT NULL COMMENT '文件扩展名',
  `size` int(11) DEFAULT 0 COMMENT '文件大小(字节)',
  `md5` varchar(32) DEFAULT NULL COMMENT '文件MD5',
  `type` tinyint(1) DEFAULT 1 COMMENT '类型:1图片,2文档,3视频,4音频,5其他',
  `module` varchar(50) DEFAULT 'common' COMMENT '所属模块',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `md5` (`md5`),
  KEY `type` (`type`),
  KEY `module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='附件表';

-- ----------------------------
-- 广告位表
-- ----------------------------
DROP TABLE IF EXISTS `ad_position`;
CREATE TABLE `ad_position` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT '广告位名称',
  `code` varchar(50) NOT NULL COMMENT '广告位标识',
  `description` varchar(255) DEFAULT NULL COMMENT '描述',
  `width` int(11) DEFAULT NULL COMMENT '宽度',
  `height` int(11) DEFAULT NULL COMMENT '高度',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='广告位表';

-- ----------------------------
-- 广告表
-- ----------------------------
DROP TABLE IF EXISTS `ad`;
CREATE TABLE `ad` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `position_id` int(11) NOT NULL COMMENT '广告位ID',
  `title` varchar(255) NOT NULL COMMENT '广告标题',
  `type` tinyint(1) DEFAULT 1 COMMENT '类型:1图片,2文字,3代码',
  `image` varchar(255) DEFAULT NULL COMMENT '图片',
  `content` text COMMENT '内容/代码',
  `link` varchar(500) DEFAULT NULL COMMENT '链接地址',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `start_time` datetime DEFAULT NULL COMMENT '开始时间',
  `end_time` datetime DEFAULT NULL COMMENT '结束时间',
  `click_count` int(11) DEFAULT 0 COMMENT '点击次数',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `position_id` (`position_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='广告表';

-- ----------------------------
-- 留言/评论表
-- ----------------------------
DROP TABLE IF EXISTS `comment`;
CREATE TABLE `comment` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT 0 COMMENT '父级ID',
  `module` varchar(50) DEFAULT 'article' COMMENT '所属模块',
  `content_id` int(11) NOT NULL COMMENT '内容ID',
  `type` tinyint(1) DEFAULT 1 COMMENT '类型:1评论,2留言',
  `nickname` varchar(50) DEFAULT NULL COMMENT '昵称',
  `email` varchar(100) DEFAULT NULL COMMENT '邮箱',
  `phone` varchar(20) DEFAULT NULL COMMENT '手机',
  `content` text NOT NULL COMMENT '内容',
  `ip` varchar(50) DEFAULT NULL COMMENT 'IP地址',
  `status` tinyint(1) DEFAULT 0 COMMENT '状态:0待审核,1通过,2拒绝',
  `reply` text COMMENT '回复内容',
  `reply_time` datetime DEFAULT NULL COMMENT '回复时间',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `module_content` (`module`,`content_id`),
  KEY `status` (`status`),
  KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='留言/评论表';

-- ----------------------------
-- 操作日志表
-- ----------------------------
DROP TABLE IF EXISTS `admin_log`;
CREATE TABLE `admin_log` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL COMMENT '管理员ID',
  `title` varchar(255) DEFAULT NULL COMMENT '操作标题',
  `content` text COMMENT '操作内容',
  `type` tinyint(1) DEFAULT 6 COMMENT '类型:1登录2登出3创建4更新5删除6其他',
  `username` varchar(50) DEFAULT NULL COMMENT '用户名',
  `module` varchar(50) DEFAULT NULL COMMENT '模块',
  `controller` varchar(50) DEFAULT NULL COMMENT '控制器',
  `action` varchar(50) DEFAULT NULL COMMENT '方法',
  `url` varchar(500) DEFAULT NULL COMMENT 'URL',
  `method` varchar(10) DEFAULT NULL COMMENT '请求方式',
  `params` text COMMENT '请求参数',
  `ip` varchar(50) DEFAULT NULL COMMENT 'IP地址',
  `user_agent` varchar(500) DEFAULT NULL COMMENT 'UserAgent',
  `response` text COMMENT '响应内容',
  `execute_time` int(11) DEFAULT NULL COMMENT '执行时间(ms)',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  KEY `type` (`type`),
  KEY `module_controller_action` (`module`,`controller`,`action`),
  KEY `create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='操作日志表';

-- ----------------------------
-- 多语言表
-- ----------------------------
DROP TABLE IF EXISTS `language`;
CREATE TABLE `language` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '语言名称',
  `code` varchar(10) NOT NULL COMMENT '语言代码',
  `icon` varchar(100) DEFAULT NULL COMMENT '图标',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `is_default` tinyint(1) DEFAULT 0 COMMENT '是否默认',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='多语言表';

-- ----------------------------
-- 数据备份表
-- ----------------------------
DROP TABLE IF EXISTS `database_backup`;
CREATE TABLE `database_backup` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT '备份名称',
  `filename` varchar(255) NOT NULL COMMENT '文件名',
  `path` varchar(500) NOT NULL COMMENT '存储路径',
  `size` int(11) DEFAULT 0 COMMENT '文件大小',
  `tables` text COMMENT '备份的表',
  `admin_id` int(11) DEFAULT NULL COMMENT '操作人',
  `remark` varchar(255) DEFAULT NULL COMMENT '备注',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='数据备份表';

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------
-- 初始化数据
-- ----------------------------

-- 管理员
INSERT INTO `admin` (`id`, `username`, `password`, `nickname`, `avatar`, `email`, `phone`, `status`, `login_count`, `create_time`, `update_time`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '超级管理员', '', 'admin@example.com', '', 1, 0, NOW(), NOW());
-- 密码: password

-- 角色
INSERT INTO `admin_role` (`id`, `name`, `code`, `description`, `data_scope`, `status`, `sort`, `create_time`, `update_time`) VALUES
(1, '超级管理员', 'super_admin', '拥有所有权限', 1, 1, 0, NOW(), NOW()),
(2, '编辑', 'editor', '内容编辑人员', 4, 1, 1, NOW(), NOW()),
(3, '审核员', 'auditor', '内容审核人员', 4, 1, 2, NOW(), NOW());

-- 管理员角色关联
INSERT INTO `admin_role_relation` (`admin_id`, `role_id`) VALUES (1, 1);

-- 权限菜单（菜单+按钮两级）
-- type: 1=菜单, 2=按钮
-- path: 菜单路径（带 /admin 前缀，与实际路由一致）
INSERT INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
-- 控制台
(1, 0, '控制台', 'dashboard', 1, '/admin/dashboard', '', 'speedometer2', 1, 1, NOW(), NOW()),

-- 内容管理
(10, 0, '内容管理', 'content', 1, '/admin/article', '', 'file-earmark-text', 10, 1, NOW(), NOW()),
(11, 10, '文章管理', 'content.article', 1, '/admin/article', '', 'file-earmark-text', 1, 1, NOW(), NOW()),
(111, 11, '新增内容', 'content.article.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(112, 11, '编辑内容', 'content.article.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(113, 11, '删除内容', 'content.article.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(114, 11, '发布内容', 'content.article.publish', 2, '', '', '', 4, 1, NOW(), NOW()),
(12, 10, '栏目管理', 'content.category', 1, '/admin/category', '', 'folder', 2, 1, NOW(), NOW()),
(121, 12, '新增栏目', 'content.category.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(122, 12, '编辑栏目', 'content.category.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(123, 12, '删除栏目', 'content.category.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(13, 10, '单页管理', 'content.page', 1, '/admin/page', '', 'file-earmark', 3, 1, NOW(), NOW()),
(131, 13, '编辑单页', 'content.page.edit', 2, '', '', '', 1, 1, NOW(), NOW()),
(14, 10, '内容模型', 'content.model', 1, '/admin/model', '', 'layers', 4, 1, NOW(), NOW()),
(141, 14, '新增模型', 'content.model.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(142, 14, '编辑模型', 'content.model.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(143, 14, '删除模型', 'content.model.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

-- 媒体管理
(20, 0, '媒体管理', 'media', 1, '/admin/attachment', '', 'paperclip', 20, 1, NOW(), NOW()),
(21, 20, '附件管理', 'media.attachment', 1, '/admin/attachment', '', 'paperclip', 1, 1, NOW(), NOW()),
(211, 21, '上传附件', 'media.attachment.upload', 2, '', '', '', 1, 1, NOW(), NOW()),
(212, 21, '删除附件', 'media.attachment.delete', 2, '', '', '', 2, 1, NOW(), NOW()),

-- 广告管理
(30, 0, '广告管理', 'ad', 1, '/admin/ad', '', 'badge-ad', 30, 1, NOW(), NOW()),
(31, 30, '广告列表', 'ad.list', 1, '/admin/ad', '', 'badge-ad', 1, 1, NOW(), NOW()),
(311, 31, '新增广告', 'ad.list.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(312, 31, '编辑广告', 'ad.list.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(313, 31, '删除广告', 'ad.list.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(32, 30, '广告位管理', 'ad.position', 1, '/admin/ad-position', '', 'layout-text-sidebar-reverse', 2, 1, NOW(), NOW()),
(321, 32, '新增广告位', 'ad.position.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(322, 32, '编辑广告位', 'ad.position.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(323, 32, '删除广告位', 'ad.position.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

-- 互动管理
(40, 0, '互动管理', 'interaction', 1, '/admin/comment', '', 'chat-dots', 40, 1, NOW(), NOW()),
(41, 40, '评论管理', 'interaction.comment', 1, '/admin/comment', '', 'chat-dots', 1, 1, NOW(), NOW()),
(411, 41, '审核评论', 'interaction.comment.audit', 2, '', '', '', 1, 1, NOW(), NOW()),
(412, 41, '删除评论', 'interaction.comment.delete', 2, '', '', '', 2, 1, NOW(), NOW()),
(413, 41, '回复评论', 'interaction.comment.reply', 2, '', '', '', 3, 1, NOW(), NOW()),

-- 权限管理
(50, 0, '权限管理', 'system', 1, '/admin/department', '', 'shield-check', 50, 1, NOW(), NOW()),
(51, 50, '部门管理', 'system.department', 1, '/admin/department', '', 'building', 1, 1, NOW(), NOW()),
(511, 51, '新增部门', 'system.department.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(512, 51, '编辑部门', 'system.department.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(513, 51, '删除部门', 'system.department.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(52, 50, '人员管理', 'system.admin', 1, '/admin/admin', '', 'person-gear', 2, 1, NOW(), NOW()),
(521, 52, '新增人员', 'system.admin.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(522, 52, '编辑人员', 'system.admin.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(523, 52, '删除人员', 'system.admin.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(53, 50, '角色管理', 'system.role', 1, '/admin/role', '', 'person-badge', 3, 1, NOW(), NOW()),
(531, 53, '新增角色', 'system.role.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(532, 53, '编辑角色', 'system.role.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(533, 53, '删除角色', 'system.role.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(534, 53, '分配权限', 'system.role.permission', 2, '', '', '', 4, 1, NOW(), NOW()),
(54, 50, '权限管理', 'system.permission', 1, '/admin/permission', '', 'shield-check', 4, 1, NOW(), NOW()),
(541, 54, '新增权限', 'system.permission.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(542, 54, '编辑权限', 'system.permission.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(543, 54, '删除权限', 'system.permission.delete', 2, '', '', '', 3, 1, NOW(), NOW()),

-- 系统配置
(60, 0, '系统配置', 'config', 1, '/admin/config', '', 'gear', 60, 1, NOW(), NOW()),
(61, 60, '系统设置', 'config.system', 1, '/admin/config', '', 'gear', 1, 1, NOW(), NOW()),
(611, 61, '修改设置', 'config.system.edit', 2, '', '', '', 1, 1, NOW(), NOW()),
(62, 60, '操作日志', 'config.log', 1, '/admin/log', '', 'clock-history', 2, 1, NOW(), NOW()),
(621, 62, '删除日志', 'config.log.delete', 2, '', '', '', 1, 1, NOW(), NOW()),
(63, 60, '数据备份', 'config.backup', 1, '/admin/backup', '', 'database', 3, 1, NOW(), NOW()),
(631, 63, '创建备份', 'config.backup.create', 2, '', '', '', 1, 1, NOW(), NOW()),
(632, 63, '恢复备份', 'config.backup.restore', 2, '', '', '', 2, 1, NOW(), NOW()),
(633, 63, '删除备份', 'config.backup.delete', 2, '', '', '', 3, 1, NOW(), NOW()),
(64, 60, '多语言', 'config.language', 1, '/admin/language', '', 'translate', 4, 1, NOW(), NOW()),
(641, 64, '新增语言', 'config.language.add', 2, '', '', '', 1, 1, NOW(), NOW()),
(642, 64, '编辑语言', 'config.language.edit', 2, '', '', '', 2, 1, NOW(), NOW()),
(643, 64, '删除语言', 'config.language.delete', 2, '', '', '', 3, 1, NOW(), NOW());

-- 超级管理员拥有所有权限
INSERT INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 1, id FROM `admin_permission`;

-- 编辑角色：内容相关权限
INSERT INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 2, id FROM `admin_permission` WHERE `code` LIKE 'content.%' OR `code` IN ('dashboard', 'media', 'media.attachment', 'media.attachment.upload');

-- 审核员角色：内容查看 + 评论审核
INSERT INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 3, id FROM `admin_permission` WHERE `code` IN (
    'dashboard', 'content', 'content.article', 'content.page', 'content.model',
    'content.category', 'interaction', 'interaction.comment',
    'interaction.comment.audit', 'interaction.comment.reply',
    'content.article.edit', 'content.article.publish'
);

-- 系统配置
INSERT INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `sort`, `remark`, `create_time`, `update_time`) VALUES
('base', '网站名称', 'site_name', 'text', 'EduAdmin教务管理系统', 1, '', NOW(), NOW()),
('base', '网站Logo', 'site_logo', 'image', '', 2, '', NOW(), NOW()),
('base', '网站图标', 'site_favicon', 'image', '', 3, '', NOW(), NOW()),
('base', '网站版权', 'site_copyright', 'text', '© 2026 EduAdmin All Rights Reserved', 4, '', NOW(), NOW()),
('base', '备案号', 'site_icp', 'text', '', 5, '', NOW(), NOW()),
('base', '网站网址', 'site_url', 'text', 'http://localhost', 6, '完整访问地址，用于生成链接和Sitemap', NOW(), NOW()),
('base', '公安备案号', 'site_gongan', 'text', '', 7, '公安机关备案号，留空不显示', NOW(), NOW()),
('base', '站点状态', 'site_status', 'radio', '1', 0, '1=开放 0=关闭', NOW(), NOW()),
('base', '关闭提示语', 'site_close_tip', 'textarea', '网站维护中，请稍后再访问...', 8, '网站关闭时显示的提示信息', NOW(), NOW()),
('seo', 'SEO标题', 'seo_title', 'text', 'EduAdmin - 专业教育管理系统', 1, '', NOW(), NOW()),
('seo', 'SEO关键词', 'seo_keywords', 'textarea', 'CMS,内容管理系统,ThinkPHP', 2, '', NOW(), NOW()),
('seo', 'SEO描述', 'seo_description', 'textarea', 'EduAdmin是基于ThinkPHP 8开发的教育管理系统', 3, '', NOW(), NOW()),
('upload', '允许上传类型', 'upload_types', 'textarea', 'jpg,png,gif,jpeg,webp,mp4,mp3,doc,docx,xls,xlsx,pdf,zip,rar', 1, '', NOW(), NOW()),
('upload', '最大上传大小', 'upload_max_size', 'text', '10485760', 2, '单位：字节，默认10MB', NOW(), NOW()),
('upload', '图片压缩', 'upload_compress', 'radio', '1', 3, '[{"label":"开启","value":"1"},{"label":"关闭","value":"0"}]', NOW(), NOW()),
('upload', '上传目录', 'upload_dir', 'text', 'uploads', 0, '附件上传根目录', NOW(), NOW()),
('upload', '图片水印', 'upload_watermark', 'radio', '0', 4, '0=关闭 1=开启', NOW(), NOW()),
('email', 'SMTP服务器', 'smtp_host', 'text', '', 1, '', NOW(), NOW()),
('email', 'SMTP端口', 'smtp_port', 'number', '465', 2, '', NOW(), NOW()),
('email', '发件人邮箱', 'smtp_user', 'text', '', 3, '', NOW(), NOW()),
('email', '邮箱密码', 'smtp_pass', 'text', '', 4, '', NOW(), NOW()),
('email', 'SSL加密', 'smtp_ssl', 'radio', '1', 5, '', NOW(), NOW()),
('safe', '登录失败上限', 'login_max_attempts', 'number', '5', 1, '超过此次数将临时锁定账号', NOW(), NOW()),
('safe', '锁定时长(分钟)', 'login_lock_duration', 'number', '30', 2, '锁定持续分钟数', NOW(), NOW()),
('safe', '登录验证码', 'login_captcha', 'radio', '1', 3, '1=开启 0=关闭', NOW(), NOW()),
('safe', '操作日志', 'admin_log', 'radio', '1', 4, '1=记录操作 0=关闭', NOW(), NOW()),
('safe', 'IP白名单', 'ip_whitelist', 'textarea', '', 5, '每行一个IP，留空不限制', NOW(), NOW());

-- 多语言
INSERT INTO `language` (`id`, `name`, `code`, `icon`, `sort`, `is_default`, `status`, `create_time`, `update_time`) VALUES
(1, '简体中文', 'zh-cn', '', 1, 1, 1, NOW(), NOW()),
(2, 'English', 'en', '', 2, 0, 1, NOW(), NOW());

-- 内容模型
INSERT INTO `content_model` (`id`, `name`, `table_name`, `description`, `sort`, `status`, `create_time`, `update_time`) VALUES
(1, '文章模型', 'article', '普通文章模型', 1, 1, NOW(), NOW()),
(2, '产品模型', 'product', '产品展示模型', 2, 1, NOW(), NOW());

-- 初始化栏目
INSERT INTO `category` (`id`, `parent_id`, `name`, `en_name`, `type`, `model_id`, `sort`, `status`, `is_nav`, `create_time`, `update_time`) VALUES
(1, 0, '新闻中心', 'news', 1, 1, 1, 1, 1, NOW(), NOW()),
(2, 1, '公司新闻', 'company-news', 1, 1, 1, 1, 1, NOW(), NOW()),
(3, 1, '行业动态', 'industry', 1, 1, 2, 1, 1, NOW(), NOW()),
(4, 0, '关于我们', 'about', 2, 0, 2, 1, 1, NOW(), NOW()),
(5, 0, '产品中心', 'products', 1, 2, 3, 1, 1, NOW(), NOW());

-- 初始化广告位
INSERT INTO `ad_position` (`id`, `name`, `code`, `description`, `width`, `height`, `status`, `create_time`, `update_time`) VALUES
(1, '首页轮播', 'home_banner', '首页顶部轮播广告', 1920, 600, 1, NOW(), NOW()),
(2, '侧边栏广告', 'sidebar_ad', '侧边栏广告位', 300, 250, 1, NOW(), NOW());
