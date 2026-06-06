<?php

// 创建内容模型表
$contentModelSql = <<<'SQL'
CREATE TABLE IF NOT EXISTS `content_model` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '模型名称',
  `table_name` varchar(50) NOT NULL COMMENT '数据表名',
  `description` varchar(255) DEFAULT NULL COMMENT '描述',
  `icon` varchar(100) DEFAULT NULL COMMENT '图标',
  `is_system` tinyint(1) DEFAULT 0 COMMENT '是否系统模型',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='内容模型';
SQL;

// 创建模型字段表
$modelFieldSql = <<<'SQL'
CREATE TABLE IF NOT EXISTS `model_field` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `model_id` int(11) unsigned NOT NULL COMMENT '模型ID',
  `field_name` varchar(50) NOT NULL COMMENT '字段名',
  `field_label` varchar(50) NOT NULL COMMENT '字段标题',
  `field_type` varchar(20) NOT NULL COMMENT '字段类型',
  `field_length` int(11) DEFAULT NULL COMMENT '字段长度',
  `is_required` tinyint(1) DEFAULT 0 COMMENT '是否必填',
  `default_value` varchar(255) DEFAULT NULL COMMENT '默认值',
  `options` text DEFAULT NULL COMMENT '选项值（用于select/radio/checkbox）',
  `sort` int(11) DEFAULT 0 COMMENT '排序',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `model_id` (`model_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='模型字段';
SQL;

// 插入系统模型数据
$systemModelsSql = <<<'SQL'
INSERT INTO `content_model` (`id`, `name`, `table_name`, `description`, `is_system`, `status`, `sort`, `create_time`, `update_time`) VALUES
(1, '文章模型', 'article', '文章内容管理模型，包含标题、内容、作者等字段', 1, 1, 1, NOW(), NOW()),
(2, '页面模型', 'page', '单页内容管理模型，适合关于我们、联系我们等静态页面', 1, 2, 2, NOW(), NOW()),
(3, '产品模型', 'product', '产品信息管理模型，包含价格、库存、规格等字段', 1, 3, 3, NOW(), NOW());
SQL;

// 插入模型字段数据（文章模型）
$articleFieldsSql = <<<'SQL'
INSERT INTO `model_field` (`model_id`, `field_name`, `field_label`, `field_type`, `is_required`, `default_value`, `sort`, `create_time`, `update_time`) VALUES
(1, 'title', '文章标题', 'text', 1, '', 1, NOW(), NOW()),
(1, 'content', '文章内容', 'editor', 1, '', 2, NOW(), NOW()),
(1, 'author', '作者', 'text', 0, '', 3, NOW(), NOW()),
(1, 'category_id', '分类', 'select', 0, '', 4, NOW(), NOW()),
(1, 'cover_image', '封面图', 'image', 0, '', 5, NOW(), NOW()),
(1, 'status', '状态', 'switch', 1, '1', 6, NOW(), NOW()),
(1, 'create_time', '创建时间', 'datetime', 0, '', 7, NOW(), NOW());
SQL;

// 插入模型字段数据（页面模型）
$pageFieldsSql = <<<'SQL'
INSERT INTO `model_field` (`model_id`, `field_name`, `field_label`, `field_type`, `is_required`, `default_value`, `sort`, `create_time`, `update_time`) VALUES
(2, 'title', '页面标题', 'text', 1, '', 1, NOW(), NOW()),
(2, 'content', '页面内容', 'editor', 1, '', 2, NOW(), NOW()),
(2, 'status', '状态', 'switch', 1, '1', 3, NOW(), NOW()),
(2, 'create_time', '创建时间', 'datetime', 0, '', 4, NOW(), NOW());
SQL;

// 插入模型字段数据（产品模型）
$productFieldsSql = <<<'SQL'
INSERT INTO `model_field` (`model_id`, `field_name`, `field_label`, `field_type`, `is_required`, `default_value`, `sort`, `create_time`, `update_time`) VALUES
(3, 'name', '产品名称', 'text', 1, '', 1, NOW(), NOW()),
(3, 'description', '产品描述', 'textarea', 1, '', 2, NOW(), NOW()),
(3, 'price', '价格', 'float', 1, '0.00', 3, NOW(), NOW()),
(3, 'stock', '库存', 'number', 0, '0', 4, NOW(), NOW()),
(3, 'cover_image', '封面图', 'image', 0, '', 5, NOW(), NOW()),
(3, 'status', '状态', 'switch', 1, '1', 6, NOW(), NOW()),
(3, 'create_time', '创建时间', 'datetime', 0, '', 7, NOW(), NOW());
SQL;

// 执行SQL
try {
    // 创建表
    \think\facade\Db::execute($contentModelSql);
    \think\facade\Db::execute($modelFieldSql);
    
    // 插入系统模型数据
    \think\facade\Db::execute($systemModelsSql);
    
    // 插入模型字段数据
    \think\facade\Db::execute($articleFieldsSql);
    \think\facade\Db::execute($pageFieldsSql);
    \think\facade\Db::execute($productFieldsSql);
    
    echo "数据库表创建成功！\n";
    echo "已创建内容模型：文章模型、页面模型、产品模型\n";
    echo "每个模型都预置了7个字段\n";
} catch (\Exception $e) {
    echo "创建失败：" . $e->getMessage() . "\n";
}
