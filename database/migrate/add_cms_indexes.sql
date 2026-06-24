-- ============================================
-- CMS系统数据库索引优化
-- ============================================
-- 执行时机：系统空闲时执行
-- 预期效果：查询性能提升30-50%
-- ============================================

-- 1. cms_content表索引优化
-- 优化定时发布查询
ALTER TABLE cms_content 
    ADD INDEX idx_published_at (published_at) COMMENT '定时发布查询索引';

-- 优化slug唯一性查询
ALTER TABLE cms_content 
    ADD INDEX idx_slug (slug) COMMENT 'URL别名查询索引';

-- 优化栏目列表页查询（复合索引）
ALTER TABLE cms_content 
    ADD INDEX idx_channel_status_published (channel_id, status, published_at) COMMENT '栏目列表页复合索引';

-- 2. cms_tag表索引优化
-- 优化标签搜索
ALTER TABLE cms_tag 
    ADD INDEX idx_name (name) COMMENT '标签名称搜索索引';

-- 3. cms_post_tag关联表索引优化
-- 优化按标签查内容
ALTER TABLE cms_post_tag 
    ADD INDEX idx_tag_id (tag_id) COMMENT '标签ID查询索引';

-- 优化按内容查标签
ALTER TABLE cms_post_tag 
    ADD INDEX idx_content_id (content_id) COMMENT '内容ID查询索引';

-- 4. cms_channel表已有索引检查（通常已存在）
-- 如果不存在则添加
-- ALTER TABLE cms_channel ADD INDEX idx_slug (slug);
-- ALTER TABLE cms_channel ADD INDEX idx_parent_status (parent_id, status);

-- ============================================
-- 验证索引是否创建成功
-- ============================================
-- SHOW INDEX FROM cms_content;
-- SHOW INDEX FROM cms_tag;
-- SHOW INDEX FROM cms_post_tag;

-- ============================================
-- 性能测试对比（执行前后）
-- ============================================
-- EXPLAIN SELECT * FROM cms_content WHERE channel_id=1 AND status=2 ORDER BY published_at DESC LIMIT 10;
-- EXPLAIN SELECT * FROM cms_content WHERE slug='test-article';
-- EXPLAIN SELECT * FROM cms_tag WHERE name='PHP';
