<?php
/**
 * 英文翻译种子数据
 * 执行方式: php think migrate:run 或直接在命令行执行此文件
 * 
 * 覆盖范围:
 * - menu.*  : 侧边栏菜单名称
 * - common.*: 通用按钮/标签/提示文字
 */

declare(strict_types=1);

use think\facade\Db;

// ===================== 确保 English 语言存在 =====================
$en = Db::table('language')->where('code', 'en')->find();
if (!$en) {
    $maxSort = Db::table('language')->max('sort') ?: 0;
    Db::table('language')->insert([
        'name'       => 'English',
        'code'       => 'en',
        'icon'       => 'flag-icon-us',
        'sort'       => $maxSort + 1,
        'status'     => 1,
        'is_default' => 0,
        'create_time' => date('Y-m-d H:i:s'),
        'update_time' => date('Y-m-d H:i:s'),
    ]);
    echo "[seed] Created language: English (en)\n";
}

// ===================== 核心翻译数据 =====================
$now = date('Y-m-d H:i:s');

$translations = [
    // ---- 菜单翻译 (menu.*) ----
    // 中文菜单名作为 key，英文作为 value
    ['module' => 'menu', 'lang_key' => '仪表盘',       'lang_value' => 'Dashboard'],
    ['module' => 'menu', 'lang_key' => '控制台',       'lang_value' => 'Console'],
    ['module' => 'menu', 'lang_key' => '内容管理',     'lang_value' => 'Content'],
    ['module' => 'menu', 'lang_key' => '文章管理',     'lang_value' => 'Articles'],
    ['module' => 'menu', 'lang_key' => '栏目分类',     'lang_value' => 'Categories'],
    ['module' => 'menu', 'lang_key' => '广告管理',     'lang_value' => 'Ads'],
    ['module' => 'menu', 'lang_key' => '广告位管理',   'lang_value' => 'Ad Positions'],
    ['module' => 'menu', 'lang_key' => '页面管理',     'lang_value' => 'Pages'],
    ['module' => 'menu', 'lang_key' => '模型管理',     'lang_value' => 'Models'],
    ['module' => 'menu', 'lang_key' => '附件管理',     'lang_value' => 'Attachments'],
    ['module' => 'menu', 'lang_key' => '用户管理',     'lang_value' => 'Users & Permissions'],
    ['module' => 'menu', 'lang_key' => '管理员管理',   'lang_value' => 'Administrators'],
    ['module' => 'menu', 'lang_key' => '角色管理',     'lang_value' => 'Roles'],
    ['module' => 'menu', 'lang_key' => '权限管理',     'lang_value' => 'Permissions'],
    ['module' => 'menu', 'lang_key' => '部门管理',     'lang_value' => 'Departments'],
    ['module' => 'menu', 'lang_key' => '系统设置',     'lang_value' => 'System'],
    ['module' => 'menu', 'lang_key' => '系统配置',     'lang_value' => 'Configuration'],
    ['module' => 'menu', 'lang_key' => '备份还原',     'lang_value' => 'Backup & Restore'],
    ['module' => 'menu', 'lang_key' => '操作日志',     'lang_value' => 'Activity Logs'],
    ['module' => 'menu', 'lang_key' => '多语言管理',   'lang_value' => 'Languages'],
    ['module' => 'menu', 'lang_key' => '字段管理',     'lang_value' => 'Fields'],
    ['module' => 'menu', 'lang_key' => '互动管理',     'lang_value' => 'Interactions'],
    ['module' => 'menu', 'lang_key' => '评论管理',     'lang_value' => 'Comments'],
    ['module' => 'menu', 'lang_key' => '留言管理',     'lang_value' => 'Messages'],
    ['module' => 'menu', 'lang_key' => '通知管理',     'lang_value' => 'Notifications'],
    ['module' => 'menu', 'lang_key' => '个人中心',     'lang_value' => 'Profile'],
    ['module' => 'menu', 'lang_key' => '账号设置',     'lang_value' => 'Account Settings'],

    // ---- 通用 UI (common.*) ----
    ['module' => 'common', 'lang_key' => '保存',         'lang_value' => 'Save'],
    ['module' => 'common', 'lang_key' => '取消',         'lang_value' => 'Cancel'],
    ['module' => 'common', 'lang_key' => '删除',         'lang_value' => 'Delete'],
    ['module' => 'common', 'lang_key' => '确认',         'lang_value' => 'Confirm'],
    ['module' => 'common', 'lang_key' => '编辑',         'lang_value' => 'Edit'],
    ['module' => 'common', 'lang_key' => '创建',         'lang_value' => 'Create'],
    ['module' => 'common', 'lang_key' => '搜索',         'lang_value' => 'Search'],
    ['module' => 'common', 'lang_key' => '重置',         'lang_value' => 'Reset'],
    ['module' => 'common', 'lang_key' => '导出',         'lang_value' => 'Export'],
    ['module' => 'common', 'lang_key' => '导入',         'lang_value' => 'Import'],
    ['module' => 'common', 'lang_key' => '关闭',         'lang_value' => 'Close'],
    ['module' => 'common', 'lang_key' => '返回',         'lang_value' => 'Back'],
    ['module' => 'common', 'lang_key' => '首页',         'lang_value' => 'Home'],
    ['module' => 'common', 'lang_key' => '控制台',       'lang_value' => 'Console'],
    ['module' => 'common', 'lang_key' => '通知中心',     'lang_value' => 'Notifications'],
    ['module' => 'common', 'lang_key' => '通知',         'lang_value' => 'Notification'],
    ['module' => 'common', 'lang_key' => '全部已读',     'lang_value' => 'Mark All Read'],
    ['module' => 'common', 'lang_key' => '查看全部通知', 'lang_value' => 'View All'],
    ['module' => 'common', 'lang_key' => '暂无通知',     'lang_value' => 'No Notifications'],
    ['module' => 'common', 'lang_key' => '暂无菜单',     'lang_value' => 'No Menu Available'],
    ['module' => 'common', 'lang_key' => '请检查用户权限配置', 'lang_value' => 'Please check user permissions'],
    ['module' => 'common', 'lang_key' => '收起菜单',     'lang_value' => 'Collapse'],
    ['module' => 'common', 'lang_key' => '展开',         'lang_value' => 'Expand'],
    ['module' => 'common', 'lang_key' => '切换语言',     'lang_value' => 'Switch Language'],
    ['module' => 'common', 'lang_key' => '暗色模式',     'lang_value' => 'Dark Mode'],
    ['module' => 'common', 'lang_key' => '全屏',         'lang_value' => 'Fullscreen'],
    ['module' => 'common', 'lang_key' => '加载中...',    'lang_value' => 'Loading...'],
    ['module' => 'common', 'lang_key' => '系统',         'lang_value' => 'System'],
    ['module' => 'common', 'lang_key' => '评论',         'lang_value' => 'Comment'],
    ['module' => 'common', 'lang_key' => '登录',         'lang_value' => 'Login'],
    ['module' => 'common', 'lang_key' => '内容',         'lang_value' => 'Content'],
    ['module' => 'common', 'lang_key' => '语言切换成功', 'lang_value' => 'Language switched successfully'],
    ['module' => 'common', 'lang_key' => '个人中心',     'lang_value' => 'Profile'],
    ['module' => 'common', 'lang_key' => '账号设置',     'lang_value' => 'Account Settings'],
    ['module' => 'common', 'lang_key' => '退出登录',     'lang_value' => 'Sign Out'],
    ['module' => 'common', 'lang_key' => '操作失败',     'lang_value' => 'Operation failed'],
    ['module' => 'common', 'lang_key' => '操作成功',     'lang_value' => 'Operation successful'],
];

// ===================== 批量插入 (UPSERT) =====================
$inserted = 0;
$skipped = 0;

foreach ($translations as $t) {
    $exists = Db::table('translation')
        ->where('lang_code', 'en')
        ->where('app', 'admin')
        ->where('module', $t['module'])
        ->where('lang_key', $t['lang_key'])
        ->find();

    if ($exists) {
        // 更新已有翻译
        Db::table('translation')
            ->where('id', $exists['id'])
            ->update([
                'lang_value'  => $t['lang_value'],
                'update_time' => $now,
            ]);
        $skipped++;
    } else {
        // 插入新翻译
        Db::table('translation')->insert([
            'lang_code'   => 'en',
            'app'         => 'admin',
            'module'      => $t['module'],
            'lang_key'    => $t['lang_key'],
            'lang_value'  => $t['lang_value'],
            'create_time' => $now,
            'update_time' => $now,
        ]);
        $inserted++;
    }
}

echo "[seed] English translations: {$inserted} inserted, {$skipped} updated.\n";
echo "[seed] Done.\n";
