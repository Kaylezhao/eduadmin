<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\CmsModel;
use app\admin\model\CmsModelVersion;
use think\facade\Db;

/**
 * 模型构建器服务 — 动态建表 + ALTER TABLE + 版本管理
 * 
 * 安全加固：
 * - slug/字段名只允许小写字母 + 数字 + 下划线，不能以数字开头
 * - 字段类型使用固定白名单映射，不允许前端传 SQL 片段
 * - 禁止使用数据库保留字
 * - comment 中的单引号转义防 SQL 注入
 */
class ModelBuilderService
{
    /** MySQL 保留字黑名单（常用） */
    private const RESERVED_WORDS = [
        'add', 'all', 'alter', 'and', 'as', 'asc', 'between', 'by', 'call', 'case',
        'check', 'column', 'condition', 'constraint', 'create', 'cross', 'current',
        'database', 'default', 'delete', 'desc', 'describe', 'distinct', 'drop',
        'else', 'end', 'exists', 'false', 'fetch', 'for', 'foreign', 'from', 'full',
        'group', 'having', 'if', 'in', 'index', 'inner', 'insert', 'into', 'is',
        'join', 'key', 'left', 'like', 'limit', 'lock', 'long', 'match', 'not',
        'null', 'on', 'or', 'order', 'out', 'primary', 'range', 'references',
        'rename', 'replace', 'right', 'select', 'set', 'show', 'table', 'then',
        'to', 'trigger', 'true', 'union', 'unique', 'unlock', 'update', 'using',
        'values', 'when', 'where', 'with',
    ];

    /**
     * 校验 slug/表名片段是否安全
     * 规则：只允许小写字母 + 数字 + 下划线，不能以数字开头
     */
    protected function validateSlug(string $slug): void
    {
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $slug)) {
            throw new \RuntimeException('模型标识(slug)只允许小写字母、数字、下划线，且不能以数字开头: ' . $slug);
        }
        if (in_array(strtolower($slug), self::RESERVED_WORDS)) {
            throw new \RuntimeException('模型标识不能使用数据库保留字: ' . $slug);
        }
    }

    /**
     * 校验字段名是否安全
     * 规则：只允许小写字母 + 数字 + 下划线，不能以数字开头
     */
    protected function validateFieldName(string $name): void
    {
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $name)) {
            throw new \RuntimeException('字段名只允许小写字母、数字、下划线，且不能以数字开头: ' . $name);
        }
        if (in_array(strtolower($name), self::RESERVED_WORDS)) {
            throw new \RuntimeException('字段名不能使用数据库保留字: ' . $name);
        }
    }
    /**
     * 创建模型（含建表 + 初始版本）
     */
    public function createModel(array $data, int $userId): array
    {
        Db::startTrans();
        try {
            // 1. 创建模型记录
            $model = CmsModel::create([
                'name'         => $data['name'],
                'slug'         => $data['slug'],
                'description'  => $data['description'] ?? '',
                'fields'       => $data['fields'],
                'form_layout'  => $data['form_layout'] ?? 'horizontal',
                'form_columns' => $data['form_columns'] ?? 1,
                'list_fields'  => $data['list_fields'] ?? null,
                'list_sort'    => $data['list_sort'] ?? 'id desc',
            ]);

            // 2. 创建扩展表
            $this->createExtensionTable($model->id, $model->slug, $data['fields']);

            // 3. 创建初始版本
            $this->createVersion($model->id, $data['fields'], $userId, '初始版本');

            Db::commit();
            return $model->toArray();
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }

    /**
     * 更新模型（含 ALTER TABLE + 版本快照）
     */
    public function updateModel(int $modelId, array $data, int $userId): array
    {
        $oldModel = CmsModel::find($modelId);
        if (!$oldModel) {
            throw new \RuntimeException('模型不存在');
        }

        Db::startTrans();
        try {
            $oldFields = is_array($oldModel->fields) ? $oldModel->fields : json_decode($oldModel->fields, true);
            $newFields = $data['fields'];

            // 1. 更新模型记录
            $oldModel->save([
                'name'         => $data['name'] ?? $oldModel->name,
                'slug'         => $data['slug'] ?? $oldModel->slug,
                'description'  => $data['description'] ?? $oldModel->description,
                'fields'       => $newFields,
                'form_layout'  => $data['form_layout'] ?? $oldModel->form_layout,
                'form_columns' => $data['form_columns'] ?? $oldModel->form_columns,
                'list_fields'  => $data['list_fields'] ?? $oldModel->list_fields,
                'list_sort'    => $data['list_sort'] ?? $oldModel->list_sort,
            ]);

            // 2. 更新扩展表结构
            $this->updateExtensionTable($oldModel->slug, $data['slug'] ?? $oldModel->slug, $oldFields, $newFields);

            // 3. 创建新版本
            $this->createVersion($modelId, $newFields, $userId, $data['change_log'] ?? '更新模型');

            Db::commit();
            return $oldModel->fresh()->toArray();
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }

    /**
     * 创建扩展表
     */
    public function createExtensionTable(int $modelId, string $slug, array $fields): void
    {
        // 安全校验 slug
        $this->validateSlug($slug);

        $tableName = 'cms_content_' . $slug;

        // 检查表是否存在
        $exists = Db::query("SHOW TABLES LIKE '{$tableName}'");
        if (!empty($exists)) {
            throw new \RuntimeException('扩展表已存在: ' . $tableName);
        }

        // 构建建表 SQL
        $columns = [
            "`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT",
            "`content_id` int(11) NOT NULL COMMENT '关联内容ID'",
        ];

        // 校验所有字段名安全性
        foreach ($fields as $field) {
            $this->validateFieldName($field['name']);
            $columns[] = $this->buildColumnSql($field);
        }

        $columns[] = "PRIMARY KEY (`id`)";
        $columns[] = "UNIQUE KEY `uk_content` (`content_id`)";

        $sql = sprintf(
            "CREATE TABLE `%s` (\n  %s\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='扩展模型表: %s'",
            $tableName,
            implode(",\n  ", $columns),
            $slug
        );

        Db::execute($sql);
    }

    /**
     * 更新扩展表结构（新增字段 + 重命名表）
     */
    public function updateExtensionTable(string $oldSlug, string $newSlug, array $oldFields, array $newFields): void
    {
        // 安全校验 slug
        $this->validateSlug($newSlug);
        if ($oldSlug !== $newSlug) {
            $this->validateSlug($oldSlug);
        }
        // 重命名表（如果 slug 变更）
        if ($oldSlug !== $newSlug) {
            $oldTable = 'cms_content_' . $oldSlug;
            $newTable = 'cms_content_' . $newSlug;
            $exists = Db::query("SHOW TABLES LIKE '{$newTable}'");
            if (!empty($exists)) {
                throw new \RuntimeException('新扩展表已存在: ' . $newTable);
            }
            Db::execute("RENAME TABLE `{$oldTable}` TO `{$newTable}`");
        }

        $tableName = 'cms_content_' . $newSlug;

        // 构建旧字段映射
        $oldFieldMap = [];
        foreach ($oldFields as $f) {
            $oldFieldMap[$f['name']] = $f;
        }
        $newFieldMap = [];
        foreach ($newFields as $f) {
            $newFieldMap[$f['name']] = $f;
        }

        // 新增字段（校验字段名安全性）
        $addedFields = array_diff_key($newFieldMap, $oldFieldMap);
        foreach ($addedFields as $field) {
            $this->validateFieldName($field['name']);
            $colSql = $this->buildColumnSql($field);
            Db::execute("ALTER TABLE `{$tableName}` ADD COLUMN {$colSql}");
        }

        // 删除字段（警告模式，不自动删除）
        $deletedFields = array_diff_key($oldFieldMap, $newFieldMap);
        if (!empty($deletedFields)) {
            $names = implode(', ', array_keys($deletedFields));
            throw new \RuntimeException("检测到字段删除: {$names}。请手动确认后执行 ALTER TABLE DROP COLUMN。");
        }
    }

    /**
     * 根据字段类型构建 SQL 列定义
     */
    protected function buildColumnSql(array $field): string
    {
        $name = $field['name'];
        // comment 中的单引号转义，防止 SQL 注入
        $comment = addslashes($field['label'] ?? $name);

        $typeMap = [
            'text'      => "varchar(255) DEFAULT ''",
            'textarea'  => 'text',
            'number'    => "decimal(10,2) DEFAULT 0.00",
            'date'      => 'date DEFAULT NULL',
            'datetime'  => 'datetime DEFAULT NULL',
            'radio'     => "varchar(100) DEFAULT ''",
            'select'    => "varchar(100) DEFAULT ''",
            'checkbox'  => 'json DEFAULT NULL',
            'image'     => "varchar(500) DEFAULT ''",
            'file'      => "varchar(500) DEFAULT ''",
            'images'    => 'json DEFAULT NULL',
            'editor'    => 'longtext',
            'switch'    => "tinyint(1) DEFAULT 0",
            'color'     => "varchar(20) DEFAULT ''",
            'relation'  => "int(11) DEFAULT 0",
        ];

        $colType = $typeMap[$field['type']] ?? "varchar(255) DEFAULT ''";

        return sprintf("`%s` %s COMMENT '%s'", $name, $colType, $comment);
    }

    /**
     * 创建模型版本快照
     */
    public function createVersion(int $modelId, array $fields, int $userId, string $changeLog): void
    {
        $lastVersion = CmsModelVersion::where('model_id', $modelId)
            ->order('version', 'desc')
            ->value('version');

        $version = $lastVersion ? $lastVersion + 1 : 1;

        CmsModelVersion::create([
            'model_id'   => $modelId,
            'version'    => $version,
            'fields'     => $fields,
            'change_log' => $changeLog,
            'created_by' => $userId,
        ]);
    }

    /**
     * 导出模型为 JSON
     */
    public function exportModel(int $modelId): array
    {
        $model = CmsModel::find($modelId);
        if (!$model) {
            throw new \RuntimeException('模型不存在');
        }

        return [
            'name'         => $model->name,
            'slug'         => $model->slug,
            'description'  => $model->description,
            'fields'       => $model->fields,
            'form_layout'  => $model->form_layout,
            'form_columns' => $model->form_columns,
            'list_fields'  => $model->list_fields,
            'list_sort'    => $model->list_sort,
        ];
    }
}

