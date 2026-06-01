<?php

use think\migration\Migrator;
use think\migration\db\Column;

class CreateSystemTables extends Migrator
{
    public function change()
    {
        // 系统配置表
        $table = $this->table('system_config', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('group', 'string', ['limit' => 50, 'default' => 'base', 'comment' => '配置分组'])
            ->addColumn('name', 'string', ['limit' => 100, 'null' => false, 'comment' => '配置名称'])
            ->addColumn('code', 'string', ['limit' => 100, 'null' => false, 'comment' => '配置标识'])
            ->addColumn('type', 'string', ['limit' => 30, 'default' => 'text', 'comment' => '类型:text,textarea,select,radio,checkbox,image,file'])
            ->addColumn('value', 'text', ['null' => true, 'comment' => '配置值'])
            ->addColumn('options', 'text', ['null' => true, 'comment' => '选项'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['code'], ['unique' => true])
            ->addIndex(['group'])
            ->create();

        // 附件表
        $table = $this->table('attachment', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('admin_id', 'integer', ['null' => true, 'comment' => '上传者ID'])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false, 'comment' => '原始文件名'])
            ->addColumn('path', 'string', ['limit' => 500, 'null' => false, 'comment' => '存储路径'])
            ->addColumn('url', 'string', ['limit' => 500, 'null' => false, 'comment' => '访问URL'])
            ->addColumn('mime', 'string', ['limit' => 100, 'null' => true, 'comment' => 'MIME类型'])
            ->addColumn('ext', 'string', ['limit' => 20, 'null' => true, 'comment' => '文件扩展名'])
            ->addColumn('size', 'integer', ['default' => 0, 'comment' => '文件大小(字节)'])
            ->addColumn('md5', 'string', ['limit' => 32, 'null' => true, 'comment' => '文件MD5'])
            ->addColumn('type', 'integer', ['default' => 1, 'comment' => '类型:1图片,2文档,3视频,4音频,5其他'])
            ->addColumn('module', 'string', ['limit' => 50, 'default' => 'common', 'comment' => '所属模块'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addIndex(['md5'])
            ->addIndex(['type'])
            ->addIndex(['module'])
            ->create();

        // 广告位表
        $table = $this->table('ad_position', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('name', 'string', ['limit' => 100, 'null' => false, 'comment' => '广告位名称'])
            ->addColumn('code', 'string', ['limit' => 50, 'null' => false, 'comment' => '广告位标识'])
            ->addColumn('description', 'string', ['limit' => 255, 'null' => true, 'comment' => '描述'])
            ->addColumn('width', 'integer', ['null' => true, 'comment' => '宽度'])
            ->addColumn('height', 'integer', ['null' => true, 'comment' => '高度'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['code'], ['unique' => true])
            ->create();

        // 广告表
        $table = $this->table('ad', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table            ->addColumn('position_id', 'integer', ['null' => false, 'comment' => '广告位ID'])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false, 'comment' => '广告标题'])
            ->addColumn('type', 'integer', ['default' => 1, 'comment' => '类型:1图片,2文字,3代码'])
            ->addColumn('image', 'string', ['limit' => 255, 'null' => true, 'comment' => '图片'])
            ->addColumn('content', 'text', ['null' => true, 'comment' => '内容/代码'])
            ->addColumn('link', 'string', ['limit' => 500, 'null' => true, 'comment' => '链接地址'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('start_time', 'datetime', ['null' => true, 'comment' => '开始时间'])
            ->addColumn('end_time', 'datetime', ['null' => true, 'comment' => '结束时间'])
            ->addColumn('click_count', 'integer', ['default' => 0, 'comment' => '点击次数'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['position_id'])
            ->addIndex(['status'])
            ->create();

        // 留言/评论表
        $table = $this->table('comment', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('parent_id', 'integer', ['default' => 0, 'comment' => '父级ID'])
            ->addColumn('module', 'string', ['limit' => 50, 'default' => 'article', 'comment' => '所属模块'])
            ->addColumn('content_id', 'integer', ['null' => false, 'comment' => '内容ID'])
            ->addColumn('type', 'integer', ['default' => 1, 'comment' => '类型:1评论,2留言'])
            ->addColumn('nickname', 'string', ['limit' => 50, 'null' => true, 'comment' => '昵称'])
            ->addColumn('email', 'string', ['limit' => 100, 'null' => true, 'comment' => '邮箱'])
            ->addColumn('phone', 'string', ['limit' => 20, 'null' => true, 'comment' => '手机'])
            ->addColumn('content', 'text', ['null' => false, 'comment' => '内容'])
            ->addColumn('ip', 'string', ['limit' => 50, 'null' => true, 'comment' => 'IP地址'])
            ->addColumn('status', 'integer', ['default' => 0, 'comment' => '状态:0待审核,1通过,2拒绝'])
            ->addColumn('reply', 'text', ['null' => true, 'comment' => '回复内容'])
            ->addColumn('reply_time', 'datetime', ['null' => true, 'comment' => '回复时间'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addIndex(['module', 'content_id'])
            ->addIndex(['status'])
            ->addIndex(['type'])
            ->create();

        // 操作日志表
        $table = $this->table('admin_log', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('admin_id', 'integer', ['null' => true, 'comment' => '管理员ID'])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => true, 'comment' => '操作标题'])
            ->addColumn('content', 'text', ['null' => true, 'comment' => '操作内容'])
            ->addColumn('type', 'integer', ['null' => true, 'default' => 6, 'comment' => '类型:1登录2登出3创建4更新5删除6其他'])
            ->addColumn('username', 'string', ['limit' => 50, 'null' => true, 'comment' => '用户名'])
            ->addColumn('module', 'string', ['limit' => 50, 'null' => true, 'comment' => '模块'])
            ->addColumn('controller', 'string', ['limit' => 50, 'null' => true, 'comment' => '控制器'])
            ->addColumn('action', 'string', ['limit' => 50, 'null' => true, 'comment' => '方法'])
            ->addColumn('url', 'string', ['limit' => 500, 'null' => true, 'comment' => 'URL'])
            ->addColumn('method', 'string', ['limit' => 10, 'null' => true, 'comment' => '请求方式'])
            ->addColumn('params', 'text', ['null' => true, 'comment' => '请求参数'])
            ->addColumn('ip', 'string', ['limit' => 50, 'null' => true, 'comment' => 'IP地址'])
            ->addColumn('user_agent', 'string', ['limit' => 500, 'null' => true, 'comment' => 'UserAgent'])
            ->addColumn('response', 'text', ['null' => true, 'comment' => '响应内容'])
            ->addColumn('execute_time', 'integer', ['null' => true, 'comment' => '执行时间(ms)'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addIndex(['admin_id'])
            ->addIndex(['type'])
            ->addIndex(['module', 'controller', 'action'])
            ->addIndex(['create_time'])
            ->create();

        // 多语言表
        $table = $this->table('language', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('name', 'string', ['limit' => 50, 'null' => false, 'comment' => '语言名称'])
            ->addColumn('code', 'string', ['limit' => 10, 'null' => false, 'comment' => '语言代码'])
            ->addColumn('icon', 'string', ['limit' => 100, 'null' => true, 'comment' => '图标'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('is_default', 'boolean', ['default' => false, 'comment' => '是否默认'])
            ->addColumn('status', 'boolean', ['default' => true, 'comment' => '状态'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->addColumn('update_time', 'datetime', ['null' => true])
            ->addIndex(['code'], ['unique' => true])
            ->create();

        // 数据备份表
        $table = $this->table('database_backup', ['engine' => 'InnoDB', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
        $table->addColumn('name', 'string', ['limit' => 255, 'null' => false, 'comment' => '备份名称'])
            ->addColumn('filename', 'string', ['limit' => 255, 'null' => false, 'comment' => '文件名'])
            ->addColumn('path', 'string', ['limit' => 500, 'null' => false, 'comment' => '存储路径'])
            ->addColumn('size', 'integer', ['default' => 0, 'comment' => '文件大小'])
            ->addColumn('tables', 'text', ['null' => true, 'comment' => '备份的表'])
            ->addColumn('admin_id', 'integer', ['null' => true, 'comment' => '操作人'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('create_time', 'datetime', ['null' => true])
            ->create();
    }
}
