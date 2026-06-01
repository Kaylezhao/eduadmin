-- ============================================
-- 修复菜单层级结构问题
-- 问题：广告列表和广告位管理被错误地挂载到附件管理下
-- 修复：将它们的 parent_id 从 21 改回 30
-- ============================================

-- 1. 首先检查当前广告相关菜单的状态
SELECT '修复前状态' as info;
SELECT id, parent_id, name, code, type 
FROM admin_permission 
WHERE code LIKE 'ad%' OR id IN (30, 31, 32)
ORDER BY id;

-- 2. 修复广告列表的 parent_id
UPDATE admin_permission 
SET parent_id = 30 
WHERE id = 31 AND code = 'ad.list';

-- 3. 修复广告位管理的 parent_id
UPDATE admin_permission 
SET parent_id = 30 
WHERE id = 32 AND code = 'ad.position';

-- 4. 验证修复结果
SELECT '修复后状态' as info;
SELECT id, parent_id, name, code, type 
FROM admin_permission 
WHERE code LIKE 'ad%' OR id IN (30, 31, 32)
ORDER BY id;

-- 5. 检查媒体管理下的子菜单（应该只有附件管理）
SELECT '媒体管理下的子菜单' as info;
SELECT id, parent_id, name, code 
FROM admin_permission 
WHERE parent_id = 20 OR parent_id = 21
ORDER BY parent_id, id;

-- 6. 检查广告管理下的子菜单（应该有广告列表和广告位管理）
SELECT '广告管理下的子菜单' as info;
SELECT id, parent_id, name, code 
FROM admin_permission 
WHERE parent_id = 30 OR code LIKE 'ad%'
ORDER BY id;
