<?php

use think\migration\Migrator;
use think\migration\db\Column;

class CreateAdminTables extends Migrator
{
    public function change()
    {
        // 管理员表
        $table = $this->table('admin', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('username', 'string', ['limit' => 50, 'null' => false, 'comment' => '用户名'])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false, 'comment' => '密码'])
            ->addColumn('nickname', 'string', ['limit' => 50, 'null' => true, 'comment' => '昵称'])
            ->addColumn('avatar', 'string', ['limit' => 255, 'null' => true, 'comment' => '头像'])
            ->addColumn('email', 'string', ['limit' => 100, 'null' => true, 'comment' => '邮箱'])
            ->addColumn('phone', 'string', ['limit' => 20, 'null' => true, 'comment' => '手机号'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态:0禁用,1启用'])
            ->addColumn('last_login_time', 'datetime', ['null' => true, 'comment' => '最后登录时间'])
            ->addColumn('last_login_ip', 'string', ['limit' => 50, 'null' => true, 'comment' => '最后登录IP'])
            ->addColumn('login_count', 'integer', ['default' => 0, 'comment' => '登录次数'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addColumn('delete_time', 'datetime', ['null' => true])
            ->addIndex(['username'], ['unique' => true])
            ->addIndex(['email'], ['unique' => true])
            ->create();

        // 角色表
        $table = $this->table('admin_role', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('name', 'string', ['limit' => 50, 'null' => false, 'comment' => '角色名称'])
            ->addColumn('code', 'string', ['limit' => 50, 'null' => false, 'comment' => '角色标识'])
            ->addColumn('description', 'string', ['limit' => 255, 'null' => true, 'comment' => '描述'])
            ->addColumn('data_scope', 'integer', ['default' => 1, 'comment' => '数据权限范围:1全部,2本部门,3本部门及以下,4仅本人,5自定义'])
            ->addColumn('custom_dept_ids', 'string', ['limit' => 500, 'null' => true, 'comment' => '自定义部门ID（逗号分隔）'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['code'], ['unique' => true])
            ->create();

        // 权限表
        $table = $this->table('admin_permission', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('parent_id', 'integer', ['default' => 0, 'comment' => '父级ID'])
            ->addColumn('name', 'string', ['limit' => 50, 'null' => false, 'comment' => '权限名称'])
            ->addColumn('code', 'string', ['limit' => 100, 'null' => false, 'comment' => '权限标识'])
            ->addColumn('type', 'integer', ['default' => 1, 'comment' => '类型:1菜单,2按钮,3接口'])
            ->addColumn('path', 'string', ['limit' => 255, 'null' => true, 'comment' => '路由路径'])
            ->addColumn('component', 'string', ['limit' => 255, 'null' => true, 'comment' => '组件'])
            ->addColumn('icon', 'string', ['limit' => 50, 'null' => true, 'comment' => '图标'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['code'], ['unique' => true])
            ->addIndex(['parent_id'])
            ->create();

        // 管理员-角色关联表
        $table = $this->table('admin_role_relation', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('admin_id', 'integer', ['null' => false, 'comment' => '管理员ID'])
            ->addColumn('role_id', 'integer', ['null' => false, 'comment' => '角色ID'])
            ->addIndex(['admin_id', 'role_id'], ['unique' => true])
            ->create();

        // 角色-权限关联表
        $table = $this->table('role_permission_relation', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('role_id', 'integer', ['null' => false, 'comment' => '角色ID'])
            ->addColumn('permission_id', 'integer', ['null' => false, 'comment' => '权限ID'])
            ->addIndex(['role_id', 'permission_id'], ['unique' => true])
            ->create();
    }
}
