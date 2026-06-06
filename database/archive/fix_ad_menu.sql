-- 修复广告管理菜单层级问题
-- 检查当前广告相关菜单的 parent_id
SELECT id, parent_id, name, code 
FROM admin_permission 
WHERE code LIKE 'ad%' AND type = 1;

-- 如果 parent_id 不正确，执行以下修复：
-- 确保广告列表的 parent_id = 30 (广告管理)
UPDATE admin_permission 
SET parent_id = 30 
WHERE id = 31 AND code = 'ad.list';

-- 确保广告位管理的 parent_id = 30 (广告管理)
UPDATE admin_permission 
SET parent_id = 30 
WHERE id = 32 AND code = 'ad.position';

-- 检查修复后的结果
SELECT id, parent_id, name, code 
FROM admin_permission 
WHERE code LIKE 'ad%' AND type = 1;
