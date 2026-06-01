-- ============================================
-- EduAdmin CMS 内容管理系统 v2.0 数据表迁移
-- 基于 CONTENT_MANAGEMENT_OPTIMIZATION.md 设计
-- 日期: 2026-05-03
-- ============================================

-- 1. 内容主表（替代 article 表，支持多模型+工作流+SEO+软删除）
CREATE TABLE IF NOT EXISTS `cms_content` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_id` int(11) NOT NULL COMMENT '栏目ID',
  `model_id` int(11) NOT NULL DEFAULT 0 COMMENT '扩展模型ID',
  `title` varchar(200) NOT NULL COMMENT '标题',
  `slug` varchar(200) DEFAULT '' COMMENT 'URL别名',
  `author` varchar(50) DEFAULT '' COMMENT '作者',
  `source` varchar(100) DEFAULT '' COMMENT '来源',
  `thumb` varchar(255) DEFAULT '' COMMENT '封面图',
  `keywords` varchar(200) DEFAULT '' COMMENT '关键词',
  `description` varchar(500) DEFAULT '' COMMENT '摘要',
  `content` longtext COMMENT '正文',
  -- 状态与工作流: 0草稿 1待审 2已发布 3定时 4回收站
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0草稿 1待审 2已发布 3定时 4回收站',
  `audit_log` json DEFAULT NULL COMMENT '审核日志',
  -- SEO字段
  `seo_title` varchar(200) DEFAULT '' COMMENT 'SEO标题',
  `seo_keywords` varchar(200) DEFAULT '' COMMENT 'SEO关键词',
  `seo_description` varchar(500) DEFAULT '' COMMENT 'SEO描述',
  -- 发布控制
  `published_at` datetime DEFAULT NULL COMMENT '计划发布时间',
  `expired_at` datetime DEFAULT NULL COMMENT '过期时间',
  -- 统计字段
  `views` int(11) DEFAULT 0 COMMENT '浏览量',
  `likes` int(11) DEFAULT 0 COMMENT '点赞数',
  `comments` int(11) DEFAULT 0 COMMENT '评论数',
  -- 排序与关联
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `parent_id` int(11) DEFAULT 0 COMMENT '父级ID（用于关联内容）',
  `relation_ids` varchar(500) DEFAULT '' COMMENT '关联内容ID，逗号分隔',
  -- 数据权限
  `access_level` varchar(20) DEFAULT 'public' COMMENT 'public,protected,private',
  `allowed_roles` varchar(255) DEFAULT '' COMMENT '允许访问的角色ID',
  -- 操作记录
  `created_by` int(11) NOT NULL COMMENT '创建者',
  `updated_by` int(11) DEFAULT NULL COMMENT '最后修改者',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT NULL,
  `delete_time` datetime DEFAULT NULL COMMENT '软删除',
  PRIMARY KEY (`id`),
  KEY `idx_channel_status` (`channel_id`,`status`),
  KEY `idx_published` (`published_at`,`status`),
  KEY `idx_slug` (`slug`),
  KEY `idx_create_time` (`create_time`),
  KEY `idx_delete_time` (`delete_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='内容主表';


-- 2. 内容版本表（每次保存自动快照，保留最近50个版本）
CREATE TABLE IF NOT EXISTS `cms_content_version` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_id` int(11) NOT NULL COMMENT '内容ID',
  `version` int(11) NOT NULL COMMENT '版本号',
  `data` longtext NOT NULL COMMENT '完整数据（JSON格式）',
  `diff` longtext DEFAULT NULL COMMENT '差异数据（可选）',
  `change_log` varchar(500) DEFAULT '' COMMENT '修改说明',
  `created_by` int(11) NOT NULL,
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_content_version` (`content_id`,`version`),
  KEY `idx_content` (`content_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='内容版本表';


-- 3. 栏目表（替代 category 表，支持无限级+URL规则+模板绑定）
CREATE TABLE IF NOT EXISTS `cms_channel` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT 0 COMMENT '父级栏目',
  `name` varchar(50) NOT NULL COMMENT '栏目名称',
  `slug` varchar(50) DEFAULT '' COMMENT '栏目别名',
  `type` varchar(20) DEFAULT 'article' COMMENT 'article,product,photo,page,link',
  `model_id` int(11) DEFAULT 0 COMMENT '绑定的扩展模型ID',
  -- 展示控制
  `template` varchar(100) DEFAULT '' COMMENT '页面模板',
  `list_template` varchar(100) DEFAULT '' COMMENT '列表页模板',
  `detail_template` varchar(100) DEFAULT '' COMMENT '详情页模板',
  `page_size` int(11) DEFAULT 15 COMMENT '列表页每页条数',
  -- SEO字段
  `seo_title` varchar(200) DEFAULT '' COMMENT 'SEO标题',
  `seo_keywords` varchar(200) DEFAULT '' COMMENT 'SEO关键词',
  `seo_description` varchar(500) DEFAULT '' COMMENT 'SEO描述',
  -- URL规则
  `url_rule` varchar(200) DEFAULT '' COMMENT 'URL生成规则',
  `url_example` varchar(200) DEFAULT '' COMMENT 'URL示例',
  -- 权限控制
  `is_hidden` tinyint(1) DEFAULT 0 COMMENT '是否隐藏',
  `is_external` tinyint(1) DEFAULT 0 COMMENT '是否外部链接',
  `external_url` varchar(500) DEFAULT '' COMMENT '外部链接地址',
  -- 排序与状态
  `sort` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1 COMMENT '1启用 0禁用',
  -- 扩展属性
  `settings` json DEFAULT NULL COMMENT '扩展配置',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_parent` (`parent_id`),
  KEY `idx_type` (`type`),
  KEY `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CMS栏目表';


-- 4. 扩展模型表（替代 content_model 表，支持JSON字段定义+拖拽构建）
CREATE TABLE IF NOT EXISTS `cms_model` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '模型名称',
  `slug` varchar(50) NOT NULL COMMENT '模型标识',
  `description` varchar(200) DEFAULT '' COMMENT '模型描述',
  -- 字段定义（JSON格式）
  `fields` json NOT NULL COMMENT '字段定义',
  -- 表单布局
  `form_layout` varchar(20) DEFAULT 'horizontal' COMMENT 'horizontal,vertical',
  `form_columns` int(11) DEFAULT 1 COMMENT '表单列数',
  -- 列表显示
  `list_fields` json DEFAULT NULL COMMENT '列表页显示的字段',
  `list_sort` varchar(100) DEFAULT 'id desc' COMMENT '默认排序',
  -- 扩展属性
  `settings` json DEFAULT NULL COMMENT '扩展配置',
  -- 状态
  `status` tinyint(1) DEFAULT 1 COMMENT '1启用 0禁用',
  `is_system` tinyint(1) DEFAULT 0 COMMENT '是否系统内置（不可删除）',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='内容模型表';


-- 5. 媒体库表（统一管理上传文件）
CREATE TABLE IF NOT EXISTS `cms_media` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL COMMENT '原始文件名',
  `filepath` varchar(500) NOT NULL COMMENT '存储路径',
  `filesize` int(11) DEFAULT 0 COMMENT '文件大小（字节）',
  `filetype` varchar(20) DEFAULT '' COMMENT '文件类型（image,video,audio,document）',
  `mimetype` varchar(100) DEFAULT '' COMMENT 'MIME类型',
  -- 图片专用字段
  `width` int(11) DEFAULT 0,
  `height` int(11) DEFAULT 0,
  `thumbnails` json DEFAULT NULL COMMENT '缩略图路径列表',
  -- 使用统计
  `usage_count` int(11) DEFAULT 0 COMMENT '被引用次数',
  `last_used_at` datetime DEFAULT NULL COMMENT '最后使用时间',
  `created_by` int(11) NOT NULL,
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_filetype` (`filetype`),
  KEY `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='媒体库表';


-- 6. 模型版本表（记录模型变更历史）
CREATE TABLE IF NOT EXISTS `cms_model_version` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `model_id` int(11) NOT NULL COMMENT '模型ID',
  `version` int(11) NOT NULL COMMENT '版本号',
  `fields` json NOT NULL COMMENT '字段定义（快照）',
  `change_log` varchar(500) DEFAULT '' COMMENT '变更说明',
  `created_by` int(11) NOT NULL,
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_model_version` (`model_id`,`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='模型版本表';
