-- 添加通知管理权限
-- 先检查是否已存在
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(70, 40, '通知管理', 'notification', 1, '/notification', 'notification/index', 'bell', 3, 1, NOW(), NOW());

-- 通知列表（按钮）
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(71, 70, '通知列表', 'notification.list', 1, '/notification/list', '', '', 1, 1, NOW(), NOW());

-- 发送通知（按钮）
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(72, 70, '发送通知', 'notification.send', 2, '/notification/send', '', '', 2, 1, NOW(), NOW());

-- 删除通知（按钮）
INSERT IGNORE INTO `admin_permission` (`id`, `parent_id`, `name`, `code`, `type`, `path`, `component`, `icon`, `sort`, `status`, `create_time`, `update_time`) VALUES
(73, 70, '删除通知', 'notification.delete', 2, '/notification/delete', '', '', 3, 1, NOW(), NOW());
