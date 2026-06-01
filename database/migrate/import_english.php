<?php
/**
 * 导入英文 dashboard 翻译
 */

$config = [
    'type'     => 'mysql',
    'hostname' => '127.0.0.1',
    'hostport' => '3306',
    'database' => 'eduadmin',
    'username' => 'root',
    'password' => 'root',
    'charset'  => 'utf8mb4',
];

try {
    $pdo = new PDO(
        "mysql:host={$config['hostname']};port={$config['hostport']};dbname={$config['database']};charset={$config['charset']}",
        $config['username'],
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage() . "\n");
}

$sqlFile = __DIR__ . '/i18n_english_dashboard.sql';
$sql = file_get_contents($sqlFile);
$statements = array_filter(array_map('trim', explode(';', $sql)), function($s) {
    return !empty($s);
});

foreach ($statements as $statement) {
    $pdo->exec($statement);
}

echo "英文 dashboard 翻译导入完成\n";

// 验证
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM translation WHERE lang_code='en' AND module='dashboard'");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['cnt'];
echo "英文 dashboard 翻译: {$count} 条\n";
