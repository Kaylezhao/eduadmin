<?php
$env = parse_ini_file(__DIR__ . '/.env');
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $env['DB_HOST'] ?? '127.0.0.1',
    $env['DB_PORT'] ?? '3306',
    $env['DB_NAME'] ?? 'eduadmin'
);

try {
    $pdo = new PDO($dsn, $env['DB_USER'] ?? 'root', $env['DB_PASS'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // 检查 CMS 表存在性
    $tables = ['cms_channel', 'cms_content', 'cms_model', 'cms_content_version', 'cms_model_version', 'cms_media'];
    echo "=== CMS 表检查 ===\n";
    foreach ($tables as $t) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$t'");
        $exists = $stmt->fetch() ? '✅' : '❌';
        echo "$exists $t\n";
    }

    // 检查 cms_channel 数据
    echo "\n=== cms_channel 数据 ===\n";
    $stmt = $pdo->query("SELECT id, parent_id, name, slug, type, status, is_hidden FROM cms_channel ORDER BY sort");
    $rows = $stmt->fetchAll();
    if ($rows) {
        foreach ($rows as $r) {
            echo "  ID={$r['id']} parent={$r['parent_id']} name={$r['name']} slug={$r['slug']} type={$r['type']} status={$r['status']} hidden={$r['is_hidden']}\n";
        }
        echo "  共 " . count($rows) . " 条记录\n";
    } else {
        echo "  ⚠️ 无数据\n";
    }

    // 检查 cms_content 数据
    echo "\n=== cms_content 数据 ===\n";
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM cms_content");
    $row = $stmt->fetch();
    echo "  总记录数: {$row['cnt']}\n";

    if ($row['cnt'] > 0) {
        $stmt = $pdo->query("SELECT id, channel_id, title, slug, status, published_at FROM cms_content ORDER BY id DESC LIMIT 5");
        $rows = $stmt->fetchAll();
        foreach ($rows as $r) {
            echo "  ID={$r['id']} channel={$r['channel_id']} title={$r['title']} slug={$r['slug']} status={$r['status']} published={$r['published_at']}\n";
        }
    }

    // 检查 cms_content 表结构
    echo "\n=== cms_content 表结构 ===\n";
    $stmt = $pdo->query("DESCRIBE cms_content");
    $cols = $stmt->fetchAll();
    foreach ($cols as $c) {
        echo "  {$c['Field']} {$c['Type']} {$c['Null']} {$c['Key']} {$c['Default']}\n";
    }

    // 检查 cms_model 数据
    echo "\n=== cms_model 数据 ===\n";
    $stmt = $pdo->query("SELECT id, name, slug, status, is_system FROM cms_model");
    $rows = $stmt->fetchAll();
    if ($rows) {
        foreach ($rows as $r) {
            echo "  ID={$r['id']} name={$r['name']} slug={$r['slug']} status={$r['status']} system={$r['is_system']}\n";
        }
    } else {
        echo "  ⚠️ 无数据\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
