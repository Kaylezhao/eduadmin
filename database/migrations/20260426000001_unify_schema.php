<?php
declare(strict_types=1);

use think\migration\Migrator;
use think\migration\db\Column;

/**
 * 统一 Schema 迁移
 * 
 * 整合所有从 init.sql、data_scope.sql、fix_model_field_table.sql 等
 * 补充 SQL 中分散的 Schema 变更，确保迁移文件是一致且完整的。
 */
class UnifySchema extends Migrator
{
    public function change()
    {
        // ==================== 1. admin_role: 添加数据权限字段 ====================
        $table = $this->table('admin_role');
        if (!$table->hasColumn('data_scope')) {
            $table->addColumn('data_scope', 'integer', [
                'default' => 1,
                'comment' => '数据权限:1全部2本部门3本部门及以下4仅本人5自定义',
                'after' => 'description'
            ])->update();
        }
        if (!$table->hasColumn('custom_dept_ids')) {
            $table->addColumn('custom_dept_ids', 'string', [
                'limit' => 500,
                'null' => true,
                'comment' => '自定义部门ID(逗号分隔,data_scope=5时使用)',
                'after' => 'data_scope'
            ])->update();
        }

        // ==================== 2. content_model: 添加缺失字段 ====================
        $table = $this->table('content_model');
        if (!$table->hasColumn('is_system')) {
            $table->addColumn('is_system', 'boolean', [
                'default' => false,
                'comment' => '是否系统模型',
                'after' => 'sort'
            ])->update();
        }
        if (!$table->hasColumn('icon')) {
            $table->addColumn('icon', 'string', [
                'limit' => 100,
                'null' => true,
                'comment' => '图标',
                'after' => 'description'
            ])->update();
        }

        // ==================== 3. model_field: 对齐列名 + 添加缺失列 ====================
        // 旧列名 → 新列名（如果旧列存在则重命名）
        $table = $this->table('model_field');
        if ($table->hasColumn('name') && !$table->hasColumn('field_label')) {
            $this->execute("ALTER TABLE `model_field` CHANGE COLUMN `name` `field_label` varchar(50) NOT NULL COMMENT '字段标题'");
        }
        if ($table->hasColumn('field') && !$table->hasColumn('field_name')) {
            $this->execute("ALTER TABLE `model_field` CHANGE COLUMN `field` `field_name` varchar(50) NOT NULL COMMENT '字段名'");
        }
        if ($table->hasColumn('type') && !$table->hasColumn('field_type')) {
            $this->execute("ALTER TABLE `model_field` CHANGE COLUMN `type` `field_type` varchar(30) NOT NULL COMMENT '字段类型'");
        }
        if ($table->hasColumn('default') && !$table->hasColumn('default_value')) {
            $this->execute("ALTER TABLE `model_field` CHANGE COLUMN `default` `default_value` varchar(255) DEFAULT NULL COMMENT '默认值'");
        }

        // 添加缺失列
        if (!$table->hasColumn('options')) {
            $table->addColumn('options', 'text', [
                'null' => true,
                'comment' => '选项值(换行分隔,格式:值|标签)',
                'after' => 'default_value'
            ])->update();
        }
        if (!$table->hasColumn('is_show')) {
            $table->addColumn('is_show', 'boolean', [
                'default' => true,
                'comment' => '是否在表单中显示',
                'after' => 'is_required'
            ])->update();
        }
        if (!$table->hasColumn('validate_rule')) {
            $table->addColumn('validate_rule', 'string', [
                'limit' => 255,
                'null' => true,
                'comment' => '验证规则',
                'after' => 'sort'
            ])->update();
        }
        if (!$table->hasColumn('tips')) {
            $table->addColumn('tips', 'string', [
                'limit' => 255,
                'null' => true,
                'comment' => '提示信息',
                'after' => 'validate_rule'
            ])->update();
        }

        // ==================== 4. article: 添加 type 字段 ====================
        $table = $this->table('article');
        if (!$table->hasColumn('type')) {
            $table->addColumn('type', 'string', [
                'limit' => 20,
                'default' => 'article',
                'comment' => '类型:article文章,page单页',
                'after' => 'sort'
            ])->update();
        }

        // ==================== 5. 创建 translation 翻译表 ====================
        if (!$this->hasTable('translation')) {
            $table = $this->table('translation', [
                'engine' => 'InnoDB',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'comment' => '翻译表',
            ]);
            $table->addColumn('lang_code', 'string', ['limit' => 10, 'null' => false, 'comment' => '语言代码'])
                ->addColumn('app', 'string', ['limit' => 20, 'default' => 'admin', 'comment' => '应用'])
                ->addColumn('module', 'string', ['limit' => 50, 'null' => false, 'comment' => '模块'])
                ->addColumn('lang_key', 'string', ['limit' => 100, 'null' => false, 'comment' => '翻译键'])
                ->addColumn('lang_value', 'text', ['null' => true, 'comment' => '翻译值'])
                ->addColumn('create_time', 'datetime', ['null' => true])
                ->addColumn('update_time', 'datetime', ['null' => true])
                ->addIndex(['lang_code', 'app', 'module', 'lang_key'], ['unique' => true, 'name' => 'uk_translation'])
                ->addIndex(['lang_code', 'app'])
                ->create();
        }

        // ==================== 6. admin_role_relation: 确保主键 ====================
        $this->execute("ALTER TABLE `admin_role_relation` ADD PRIMARY KEY IF NOT EXISTS (`admin_id`, `role_id`)");
    }

    public function down()
    {
        // 不回滚列重命名和新增（避免数据丢失），仅回滚 translation 表
        if ($this->hasTable('translation')) {
            $this->table('translation')->drop();
        }
    }
}
