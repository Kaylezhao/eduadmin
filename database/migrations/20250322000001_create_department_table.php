<?php

use think\migration\Migrator;
use think\migration\db\Column;

class CreateDepartmentTable extends Migrator
{
    public function change()
    {
        // 部门表
        $table = $this->table('department', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('parent_id', 'integer', ['default' => 0, 'comment' => '父级部门ID'])
            ->addColumn('name', 'string', ['limit' => 100, 'null' => false, 'comment' => '部门名称'])
            ->addColumn('code', 'string', ['limit' => 50, 'null' => false, 'comment' => '部门编码'])
            ->addColumn('leader_id', 'integer', ['default' => 0, 'comment' => '部门负责人ID'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'boolean', ['default' => 1, 'comment' => '状态:0禁用,1启用'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['code'], ['unique' => true])
            ->addIndex(['parent_id'])
            ->create();

        // 修改管理员表，添加部门ID字段
        $this->table('admin')
            ->addColumn('dept_id', 'integer', ['default' => 0, 'comment' => '部门ID', 'after' => 'id'])
            ->addIndex(['dept_id'])
            ->update();
    }

    public function down()
    {
        $this->table('admin')->removeColumn('dept_id')->update();
        $this->table('department')->drop();
    }
}