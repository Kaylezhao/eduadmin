<?php
/**
 * CMS 模型数据迁移脚本 v1.0
 * 
 * 功能:
 * 1. 给 cms_model 表添加 table_name 列（兼容旧代码）
 * 2. 处理 ID 冲突（将 cms_model 测试数据移到临时ID）
 * 3. 将 content_model 数据迁移到 cms_model
 * 4. 将 model_field 数据聚合为 JSON 写入 cms_model.fields
 * 5. 验证迁移结果
 */

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=eduadmin;charset=utf8mb4', 'root', 'root', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

echo "========================================\n";
echo "  CMS 模型数据迁移脚本\n";
echo "========================================\n\n";

// ============ 步骤 1: 检查并添加 table_name 列 ============
echo "[步骤1] 检查 cms_model.table_name 列...\n";
$cols = $pdo->query('SHOW COLUMNS FROM cms_model LIKE "table_name"')->fetchAll();
if (empty($cols)) {
    $pdo->exec('ALTER TABLE cms_model ADD COLUMN table_name varchar(50) DEFAULT NULL AFTER slug');
    echo "  ✓ 已添加 table_name 列\n";
} else {
    echo "  ✓ table_name 列已存在\n";
}

// 添加 sort 字段到 settings（如果缺失）
echo "\n[步骤2] 检查并添加 index 列...\n";
$cols = $pdo->query('SHOW COLUMNS FROM cms_model LIKE "sort"')->fetchAll();
if (empty($cols)) {
    $pdo->exec('ALTER TABLE cms_model ADD COLUMN sort int(11) DEFAULT 0 AFTER is_system');
    echo "  ✓ 已添加 sort 列\n";
} else {
    echo "  ✓ sort 列已存在\n";
}

// ============ 步骤 3: 分析现有数据冲突 ============
echo "\n[步骤3] 检查 ID 冲突...\n";

$contentModels = $pdo->query('SELECT * FROM content_model ORDER BY id')->fetchAll();
$cmsModels = $pdo->query('SELECT * FROM cms_model ORDER BY id')->fetchAll();

echo "  content_model: " . count($contentModels) . " 条\n";
foreach ($contentModels as $m) {
    echo "    ID={$m['id']} name={$m['name']} table={$m['table_name']}\n";
}
echo "  cms_model: " . count($cmsModels) . " 条\n";
foreach ($cmsModels as $m) {
    echo "    ID={$m['id']} name={$m['name']} slug={$m['slug']}\n";
}

// 查找冲突
$cmsIds = array_column($cmsModels, 'id');
$conflicts = [];
foreach ($contentModels as $cm) {
    if (in_array($cm['id'], $cmsIds)) {
        $conflicts[] = $cm['id'];
    }
}

if (!empty($conflicts)) {
    echo "\n  ⚠ ID 冲突: " . implode(', ', $conflicts) . "\n";
    
    // 策略：将 cms_model 冲突行移到 ID=1000+
    $maxContentId = max(array_column($contentModels, 'id'));
    $newId = max(1000, $maxContentId + 100);
    
    foreach ($conflicts as $cid) {
        // 先查版本表是否有引用
        $versions = $pdo->prepare('SELECT COUNT(*) as cnt FROM cms_model_version WHERE model_id = ?');
        $versions->execute([$cid]);
        $vCount = $versions->fetch()['cnt'];
        
        // 更新版本表引用
        if ($vCount > 0) {
            $pdo->prepare('UPDATE cms_model_version SET model_id = ? WHERE model_id = ?')->execute([$newId, $cid]);
            echo "  → 已更新 cms_model_version 中的 model_id={$cid} → {$newId}\n";
        }
        
        // 移动冲突行到临时ID
        $pdo->prepare('UPDATE cms_model SET id = ? WHERE id = ?')->execute([$newId, $cid]);
        echo "  → 已移动 cms_model ID={$cid} → {$newId}\n";
        $newId++;
    }
}

// ============ 步骤 4: 迁移 content_model 数据到 cms_model ============
echo "\n[步骤4] 迁移 content_model → cms_model...\n";

// 获取所有 model_field 数据（按 model_id 分组）
$allFields = $pdo->query('SELECT * FROM model_field ORDER BY model_id, sort')->fetchAll();
$fieldsByModel = [];
foreach ($allFields as $f) {
    $fieldsByModel[$f['model_id']][] = $f;
}

$migrated = 0;
$skipped = 0;

foreach ($contentModels as $cm) {
    // 检查是否已存在同名 slug
    $exists = $pdo->prepare('SELECT id FROM cms_model WHERE slug = ?');
    $exists->execute([$cm['table_name']]);
    $existingId = $exists->fetchColumn();
    
    if ($existingId) {
        echo "  跳过 ID={$cm['id']} '{$cm['name']}': slug='{$cm['table_name']}' 已存在 (ID={$existingId})\n";
        $skipped++;
        continue;
    }

    // 为这个模型构建 fields JSON
    $fields = $fieldsByModel[$cm['id']] ?? [];
    $fieldsJson = [];
    foreach ($fields as $f) {
        $fieldsJson[] = [
            'name'     => $f['field_name'],
            'label'    => $f['field_label'],
            'type'     => $f['field_type'],
            'required' => (bool)($f['is_required'] ?? 0),
            'default'  => $f['default'] ?? '',
            'searchable' => (bool)($f['is_search'] ?? 0),
            'listable'  => (bool)($f['is_list'] ?? 0),
            'sort'      => (int)($f['sort'] ?? 0),
            'length'    => $f['length'] ?? null,
            'validate_rule' => $f['validate_rule'] ?? '',
            'tips'      => $f['tips'] ?? '',
        ];
    }

    $insert = $pdo->prepare('
        INSERT INTO cms_model 
        (id, name, slug, table_name, description, fields, status, is_system, sort, form_layout, form_columns, list_sort, create_time, update_time)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    
    // is_system: content_model 中 null 的，用 table_name 判断
    $isSystem = isset($cm['is_system']) ? (int)$cm['is_system'] : 0;
    if ($isSystem === 0 && in_array($cm['table_name'], ['article', 'page', 'product'])) {
        $isSystem = 1;
    }
    
    $insert->execute([
        $cm['id'],
        $cm['name'],
        $cm['table_name'],           // slug = old table_name
        $cm['table_name'],           // table_name 保持（兼容旧代码）
        $cm['description'] ?? '',
        json_encode($fieldsJson, JSON_UNESCAPED_UNICODE),
        $cm['status'] ?? 1,
        $isSystem,
        $cm['sort'] ?? 0,
        'horizontal',                // form_layout 默认
        1,                           // form_columns 默认
        'id desc',                   // list_sort 默认
        $cm['create_time'] ?? date('Y-m-d H:i:s'),
        $cm['update_time'] ?? date('Y-m-d H:i:s'),
    ]);

    $fieldCount = count($fieldsJson);
    echo "  ✓ ID={$cm['id']} '{$cm['name']}' (slug={$cm['table_name']}, {$fieldCount}字段)\n";
    $migrated++;
}

echo "\n  迁移完成: 成功 {$migrated}, 跳过 {$skipped}\n";

// ============ 步骤 5: 重置 AUTO_INCREMENT ============
echo "\n[步骤5] 重置 AUTO_INCREMENT...\n";
$maxId = $pdo->query('SELECT MAX(id) FROM cms_model')->fetchColumn();
$nextId = (int)$maxId + 1;
$pdo->exec("ALTER TABLE cms_model AUTO_INCREMENT = {$nextId}");
echo "  ✓ AUTO_INCREMENT = {$nextId}\n";

// ============ 步骤 6: 验证迁移结果 ============
echo "\n========================================\n";
echo "  迁移结果验证\n";
echo "========================================\n\n";

$finalModels = $pdo->query('SELECT id, name, slug, table_name, is_system, status, JSON_LENGTH(fields) as field_count FROM cms_model ORDER BY id')->fetchAll();
echo "cms_model 最终数据:\n";
foreach ($finalModels as $m) {
    $fc = $m['field_count'];
    $sys = $m['is_system'] ? '系统' : '自定义';
    echo "  ID={$m['id']} | {$m['name']} | slug={$m['slug']} | table={$m['table_name']} | {$sys} | {$fc}字段\n";
}

echo "\n========================================\n";
echo "  ✅ 迁移完成！\n";
echo "========================================\n";
echo "\n后续步骤:\n";
echo "  1. 修改 ContentModel 模型指向 cms_model 表\n";
echo "  2. 更新相关控制器代码\n";
echo "  3. 清除缓存并测试\n";
