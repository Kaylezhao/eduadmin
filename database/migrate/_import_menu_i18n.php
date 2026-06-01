<?php
/**
 * 导入菜单和 UI 翻译数据
 */

require __DIR__ . '/../../vendor/autoload.php';

$app = new \think\App(__DIR__ . '/../..');
$app->initialize();
echo "ThinkPHP 环境初始化成功\n";

$sqlFiles = ['i18n_menu_and_ui.sql', 'i18n_view_supplement.sql', 'i18n_phase3_supplement.sql', 'i18n_phase4_supplement.sql'];
$count = 0;
foreach ($sqlFiles as $fileName) {
    $sqlFile = __DIR__ . '/' . $fileName;
    echo "处理 {$fileName}...\n";
    $sql = file_get_contents($sqlFile);

    $statements = array_filter(array_map('trim', explode(';', $sql)), function($s) {
        return !empty($s) && strpos($s, 'INSERT INTO') !== false;
    });

    foreach ($statements as $statement) {
        try {
            \think\facade\Db::execute($statement);
            $count++;
            echo ".";
        } catch (\Exception $e) {
            echo "X (" . $e->getMessage() . ")\n";
        }
    }
    echo "\n";
}

echo "\n已处理 {$count} 条翻译语句。\n";

// 验证
$enMenu = \think\facade\Db::query("SELECT COUNT(*) as cnt FROM translation WHERE lang_code='en' AND module='menu'");
$enCommon = \think\facade\Db::query("SELECT COUNT(*) as cnt FROM translation WHERE lang_code='en' AND module='common'");
echo "英文 菜单翻译: {$enMenu[0]['cnt']} 条\n";
echo "英文 公共UI翻译: {$enCommon[0]['cnt']} 条\n";

$jaMenu = \think\facade\Db::query("SELECT COUNT(*) as cnt FROM translation WHERE lang_code='ja' AND module='menu'");
$koMenu = \think\facade\Db::query("SELECT COUNT(*) as cnt FROM translation WHERE lang_code='ko' AND module='menu'");
echo "日语 菜单翻译: {$jaMenu[0]['cnt']} 条\n";
echo "韩语 菜单翻译: {$koMenu[0]['cnt']} 条\n";
