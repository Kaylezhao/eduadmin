<?php
namespace app\admin\repository;

use app\admin\model\ModelField;
use app\admin\model\ContentModel;
use think\facade\Db;

/**
 * 模型字段 Repository
 * 封装模型字段的业务逻辑
 */
class ModelFieldRepository
{
    /**
     * 获取模型的字段列表
     *
     * @param int $modelId
     * @return array
     */
    public function getListByModelId(int $modelId): array
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            throw new \Exception('模型不存在');
        }

        $fields = ModelField::where('model_id', $modelId)
            ->order('sort', 'asc')
            ->select();

        // 映射字段名：数据库 field_name → 前端 field_name_db，数据库 field_label → 前端 field_name
        $result = [];
        foreach ($fields as $f) {
            $item = $f->toArray();
            $item['field_name_db'] = $item['field_name'];
            $item['field_name'] = $item['field_label'] ?? $item['field_name'];
            $result[] = $item;
        }

        return $result;
    }

    /**
     * 获取字段详情
     *
     * @param int $id
     * @return ModelField|null
     */
    public function getById(int $id): ?ModelField
    {
        return ModelField::find($id);
    }

    /**
     * 添加字段
     *
     * @param int $modelId
     * @param array $data
     * @return ModelField
     * @throws \Exception 添加失败时抛出异常
     */
    public function create(int $modelId, array $data): ModelField
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            throw new \Exception('模型不存在');
        }

        $data['model_id'] = $model->id;

        // 前端字段名 → 数据库列名映射
        if (isset($data['field_name_db'])) {
            $data['field_label'] = $data['field_name'];
            $data['field_name'] = $data['field_name_db'];
            unset($data['field_name_db']);
        }

        // 检查字段名是否已存在
        $exists = ModelField::where('model_id', $model->id)
            ->where('field_name', $data['field_name'])
            ->find();
        if ($exists) {
            throw new \Exception('数据库字段名已存在');
        }

        // 验证字段名和表名安全性
        if (!$this->validateFieldName($data['field_name'])) {
            throw new \Exception('字段名格式不正确，只允许字母、数字、下划线');
        }
        if (!$this->validateTableName($model->table_name)) {
            throw new \Exception('表名格式不正确');
        }

        // 添加数据表字段
        $this->addFieldToTable($model->table_name, $data['field_name'], $data['field_type'], $data['default_value'] ?? '');

        $field = ModelField::create($data);
        return $field;
    }

    /**
     * 更新字段
     *
     * @param int $id
     * @param array $data
     * @return ModelField
     * @throws \Exception 更新失败时抛出异常
     */
    public function update(int $id, array $data): ModelField
    {
        $field = $this->getById($id);
        if (!$field) {
            throw new \Exception('字段不存在');
        }

        // 前端字段名 → 数据库列名映射
        if (isset($data['field_name_db'])) {
            $data['field_label'] = $data['field_name'];
            $data['field_name'] = $data['field_name_db'];
            unset($data['field_name_db']);
        }

        $field->save($data);
        return $field;
    }

    /**
     * 删除字段
     *
     * @param int $id
     * @return bool
     * @throws \Exception 删除失败时抛出异常
     */
    public function delete(int $id): bool
    {
        $field = $this->getById($id);
        if (!$field) {
            throw new \Exception('字段不存在');
        }

        $model = ContentModel::find($field->model_id);
        if ($model) {
            // 验证表名和字段名安全性
            if (!$this->validateTableName($model->table_name)) {
                throw new \Exception('表名格式不正确');
            }
            if (!$this->validateFieldName($field->field_name)) {
                throw new \Exception('字段名格式不正确');
            }

            // 删除数据表字段
            $this->dropFieldFromTable($model->table_name, $field->field_name);
        }

        $field->delete();
        return true;
    }

    /**
     * 验证字段名是否安全
     *
     * @param string $fieldName
     * @return bool
     */
    private function validateFieldName(string $fieldName): bool
    {
        return preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $fieldName) === 1;
    }

    /**
     * 验证表名是否安全
     *
     * @param string $tableName
     * @return bool
     */
    private function validateTableName(string $tableName): bool
    {
        return preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $tableName) === 1;
    }

    /**
     * 获取字段类型对应的数据库类型
     *
     * @param string $fieldType
     * @return string
     * @throws \Exception 不支持的字段类型时抛出异常
     */
    private function getFieldType(string $fieldType): string
    {
        $typeMap = [
            'text' => 'varchar(255)',
            'textarea' => 'text',
            'editor' => 'text',
            'number' => 'int(11)',
            'float' => 'decimal(10,2)',
            'date' => 'date',
            'datetime' => 'datetime',
            'select' => 'varchar(255)',
            'radio' => 'varchar(255)',
            'checkbox' => 'text',
            'image' => 'varchar(500)',
            'file' => 'varchar(500)',
            'switch' => 'tinyint(1)',
            'category' => 'int(11)',
        ];

        if (!isset($typeMap[$fieldType])) {
            throw new \Exception('不支持的字段类型: ' . $fieldType);
        }

        return $typeMap[$fieldType];
    }

    /**
     * 向数据表添加字段
     *
     * @param string $tableName
     * @param string $fieldName
     * @param string $fieldType
     * @param string $defaultValue
     * @return void
     * @throws \Exception 添加失败时抛出异常
     */
    private function addFieldToTable(string $tableName, string $fieldName, string $fieldType, string $defaultValue = ''): void
    {
        $fullTableName = config('database.connections.mysql.prefix') . $tableName;
        $dbFieldType = $this->getFieldType($fieldType);
        $default = !empty($defaultValue) ? "DEFAULT '{$defaultValue}'" : '';

        $sql = "ALTER TABLE `{$fullTableName}` ADD COLUMN `{$fieldName}` {$dbFieldType} {$default}";

        try {
            Db::execute($sql);
        } catch (\Exception $e) {
            throw new \Exception('添加字段失败: ' . $e->getMessage());
        }
    }

    /**
     * 从数据表删除字段
     *
     * @param string $tableName
     * @param string $fieldName
     * @return void
     * @throws \Exception 删除失败时抛出异常
     */
    private function dropFieldFromTable(string $tableName, string $fieldName): void
    {
        $fullTableName = config('database.connections.mysql.prefix') . $tableName;

        try {
            Db::execute("ALTER TABLE `{$fullTableName}` DROP COLUMN `{$fieldName}`");
        } catch (\Exception $e) {
            throw new \Exception('删除字段失败: ' . $e->getMessage());
        }
    }
}
