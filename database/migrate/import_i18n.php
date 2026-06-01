<?php
/**
 * 导入多语言翻译数据
 */

// 手动初始化数据库连接
$config = [
    'type'     => 'mysql',
    'hostname' => '127.0.0.1',
    'hostport' => '3306',
    'database' => 'eduadmin',
    'username' => 'root',
    'password' => 'root',
    'charset'  => 'utf8mb4',
    'prefix'   => '',
];

try {
    $pdo = new PDO(
        "mysql:host={$config['hostname']};port={$config['hostport']};dbname={$config['database']};charset={$config['charset']}",
        $config['username'],
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "数据库连接成功\n";
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage() . "\n");
}

// 读取 SQL 文件
$sqlFile = __DIR__ . '/i18n_japanese_korean.sql';
$sql = file_get_contents($sqlFile);

// 分割 SQL 语句
$statements = array_filter(array_map('trim', explode(';', $sql)), function($s) {
    return !empty($s) && strpos($s, 'INSERT INTO') !== false;
});

$count = 0;
foreach ($statements as $statement) {
    try {
        $pdo->exec($statement);
        $count++;
        echo ".";
    } catch (PDOException $e) {
        echo "X (" . $e->getMessage() . ")\n";
    }
}

echo "\n已处理 {$count} 条翻译语句。\n";

// 验证数据
$jaStmt = $pdo->query("SELECT COUNT(*) as cnt FROM translation WHERE lang_code='ja'");
$jaCount = $jaStmt->fetch(PDO::FETCH_ASSOC)['cnt'];

$koStmt = $pdo->query("SELECT COUNT(*) as cnt FROM translation WHERE lang_code='ko'");
$koCount = $koStmt->fetch(PDO::FETCH_ASSOC)['cnt'];

echo "日语翻译: {$jaCount} 条\n";
echo "韩语翻译: {$koCount} 条\n";
