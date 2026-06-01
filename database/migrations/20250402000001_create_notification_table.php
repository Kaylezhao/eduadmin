<?php

use think\migration\Migrator;
use think\migration\db\Column;

class CreateNotificationTable extends Migrator
{
    public function change()
    {
        $table = $this->table('notification', [
            'engine' => 'InnoDB',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '站内通知表',
        ]);

        $table->addColumn('admin_id', 'integer', ['default' => 0, 'comment' => '接收人管理员ID，0为全员通知'])
            ->addColumn('type', 'string', ['limit' => 30, 'default' => 'system', 'comment' => '通知类型: system/system_content/comment/login'])
            ->addColumn('title', 'string', ['limit' => 200, 'null' => false, 'comment' => '通知标题'])
            ->addColumn('content', 'text', ['null' => true, 'comment' => '通知内容'])
            ->addColumn('link', 'string', ['limit' => 500, 'null' => true, 'comment' => '跳转链接'])
            ->addColumn('is_read', 'boolean', ['default' => false, 'comment' => '是否已读'])
            ->addColumn('read_time', 'datetime', ['null' => true, 'comment' => '阅读时间'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->create();
    }
}
