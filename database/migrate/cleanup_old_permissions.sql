-- ============================================
-- 清理旧文章/栏目/单页 权限菜单
-- 移除旧系统权限(ID 11-13 及其子权限)
-- 重新绑定超级管理员权限
-- ============================================

-- 1. 删除旧的权限关联（文章管理、栏目管理、单页管理）
DELETE FROM `role_permission_relation` WHERE `permission_id` IN (11, 111, 112, 113, 114, 12, 121, 122, 123, 13, 131);

-- 2. 删除旧权限菜单条目
DELETE FROM `admin_permission` WHERE `id` IN (11, 111, 112, 113, 114, 12, 121, 122, 123, 13, 131);

-- 3. 重新绑定超级管理员(role_id=1)所有剩余权限
INSERT IGNORE INTO `role_permission_relation` (`role_id`, `permission_id`)
SELECT 1, id FROM `admin_permission`;
