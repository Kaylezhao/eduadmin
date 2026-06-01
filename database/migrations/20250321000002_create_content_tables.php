<?php

use think\migration\Migrator;
use think\migration\db\Column;

class CreateContentTables extends Migrator
{
    public function change()
    {
        // 栏目分类表
        $table = $this->table('category', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('parent_id', 'integer', ['default' => 0, 'comment' => '父级ID'])
            ->addColumn('name', 'string', ['limit' => 100, 'null' => false, 'comment' => '栏目名称'])
            ->addColumn('en_name', 'string', ['limit' => 100, 'null' => true, 'comment' => '英文名称'])
            ->addColumn('type', 'integer', ['default' => 1, 'comment' => '类型:1列表,2单页,3链接'])
            ->addColumn('model_id', 'integer', ['default' => 0, 'comment' => '模型ID'])
            ->addColumn('seo_title', 'string', ['limit' => 255, 'null' => true, 'comment' => 'SEO标题'])
            ->addColumn('seo_keywords', 'string', ['limit' => 255, 'null' => true, 'comment' => 'SEO关键词'])
            ->addColumn('seo_description', 'text', ['null' => true, 'comment' => 'SEO描述'])
            ->addColumn('template_list', 'string', ['limit' => 100, 'null' => true, 'comment' => '列表模板'])
            ->addColumn('template_detail', 'string', ['limit' => 100, 'null' => true, 'comment' => '详情模板'])
            ->addColumn('cover', 'string', ['limit' => 255, 'null' => true, 'comment' => '封面图'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('is_nav', 'boolean', ['default' => true, 'comment' => '是否导航显示'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['parent_id'])
            ->addIndex(['status'])
            ->create();

        // 内容模型表
        $table = $this->table('content_model', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('name', 'string', ['limit' => 50, 'null' => false, 'comment' => '模型名称'])
            ->addColumn('table_name', 'string', ['limit' => 50, 'null' => false, 'comment' => '数据表名'])
            ->addColumn('description', 'string', ['limit' => 255, 'null' => true, 'comment' => '描述'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['table_name'], ['unique' => true])
            ->create();

        // 模型字段表
        $table = $this->table('model_field', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('model_id', 'integer', ['null' => false, 'comment' => '模型ID'])
            ->addColumn('name', 'string', ['limit' => 50, 'null' => false, 'comment' => '字段名称'])
            ->addColumn('field', 'string', ['limit' => 50, 'null' => false, 'comment' => '字段标识'])
            ->addColumn('type', 'string', ['limit' => 30, 'null' => false, 'comment' => '字段类型'])
            ->addColumn('length', 'integer', ['null' => true, 'comment' => '长度'])
            ->addColumn('default', 'string', ['limit' => 255, 'null' => true, 'comment' => '默认值'])
            ->addColumn('is_required', 'boolean', ['default' => false, 'comment' => '是否必填'])
            ->addColumn('is_search', 'boolean', ['default' => false, 'comment' => '是否可搜索'])
            ->addColumn('is_list', 'boolean', ['default' => false, 'comment' => '列表显示'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['model_id'])
            ->create();

        // 文章主表
        $table = $this->table('article', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('category_id', 'integer', ['null' => false, 'comment' => '栏目ID'])
            ->addColumn('model_id', 'integer', ['default' => 1, 'comment' => '模型ID'])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false, 'comment' => '标题'])
            ->addColumn('subtitle', 'string', ['limit' => 255, 'null' => true, 'comment' => '副标题'])
            ->addColumn('author', 'string', ['limit' => 50, 'null' => true, 'comment' => '作者'])
            ->addColumn('source', 'string', ['limit' => 100, 'null' => true, 'comment' => '来源'])
            ->addColumn('cover', 'string', ['limit' => 255, 'null' => true, 'comment' => '封面图'])
            ->addColumn('summary', 'text', ['null' => true, 'comment' => '摘要'])
            ->addColumn('content', 'longtext', ['null' => true, 'comment' => '内容'])
            ->addColumn('seo_title', 'string', ['limit' => 255, 'null' => true, 'comment' => 'SEO标题'])
            ->addColumn('seo_keywords', 'string', ['limit' => 255, 'null' => true, 'comment' => 'SEO关键词'])
            ->addColumn('seo_description', 'text', ['null' => true, 'comment' => 'SEO描述'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'integer', ['default' => 1, 'comment' => '状态:0草稿,1发布,2审核中'])
            ->addColumn('is_top', 'boolean', ['default' => false, 'comment' => '是否置顶'])
            ->addColumn('is_recommend', 'boolean', ['default' => false, 'comment' => '是否推荐'])
            ->addColumn('is_hot', 'boolean', ['default' => false, 'comment' => '是否热门'])
            ->addColumn('view_count', 'integer', ['default' => 0, 'comment' => '浏览次数'])
            ->addColumn('like_count', 'integer', ['default' => 0, 'comment' => '点赞数'])
            ->addColumn('comment_count', 'integer', ['default' => 0, 'comment' => '评论数'])
            ->addColumn('publish_time', 'datetime', ['null' => true, 'comment' => '发布时间'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addColumn('delete_time', 'datetime', ['null' => true])
            ->addIndex(['category_id'])
            ->addIndex(['status'])
            ->addIndex(['is_top'])
            ->addIndex(['is_recommend'])
            ->create();

        // 单页内容表
        $table = $this->table('page', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('category_id', 'integer', ['null' => false, 'comment' => '栏目ID'])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false, 'comment' => '标题'])
            ->addColumn('content', 'longtext', ['null' => true, 'comment' => '内容'])
            ->addColumn('template', 'string', ['limit' => 100, 'null' => true, 'comment' => '模板'])
            ->addColumn('seo_title', 'string', ['limit' => 255, 'null' => true, 'comment' => 'SEO标题'])
            ->addColumn('seo_keywords', 'string', ['limit' => 255, 'null' => true, 'comment' => 'SEO关键词'])
            ->addColumn('seo_description', 'text', ['null' => true, 'comment' => 'SEO描述'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['category_id'], ['unique' => true])
            ->create();
    }
}
