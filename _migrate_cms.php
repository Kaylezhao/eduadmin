<?php
require __DIR__ . '/vendor/autoload.php';
$app = new think\App();
$app->initialize();

$sqls = [
    "ALTER TABLE cms_content ADD COLUMN subtitle varchar(200) DEFAULT '' COMMENT '副标题' AFTER title",
    "ALTER TABLE cms_content ADD COLUMN sub_channel_id int(11) DEFAULT 0 COMMENT '副栏目ID' AFTER channel_id",
    "ALTER TABLE cms_content ADD COLUMN flags varchar(100) DEFAULT '' COMMENT '文档属性标记' AFTER keywords",
    "ALTER TABLE cms_content ADD COLUMN mobile_content longtext COMMENT '手机端正文' AFTER content",
    "ALTER TABLE cms_content ADD COLUMN is_ai_generated tinyint(1) DEFAULT 0 COMMENT 'AI创作声明' AFTER expired_at",
];

foreach ($sqls as $sql) {
    try {
        think\facade\Db::execute($sql);
        echo "OK: " . substr($sql, 0, 60) . PHP_EOL;
    } catch (\Exception $e) {
        // 字段已存在也算成功
        if (str_contains($e->getMessage(), 'Duplicate column')) {
            echo "SKIP (exists): " . substr($sql, 0, 60) . PHP_EOL;
        } else {
            echo "ERR: " . $e->getMessage() . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Current columns ===" . PHP_EOL;
$cols = think\facade\Db::query('SHOW COLUMNS FROM cms_content');
foreach ($cols as $c) {
    echo $c['Field'] . ' | ' . $c['Type'] . PHP_EOL;
}
echo "DONE" . PHP_EOL;
