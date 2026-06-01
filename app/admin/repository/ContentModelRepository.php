<?php
namespace app\admin\repository;

use app\admin\model\ContentModel as ContentModelModel;
use app\admin\model\ModelField;
use think\facade\Db;
use think\db\Query;

/**
 * 内容模型 Repository
 * 封装内容模型的复杂业务逻辑
 */
class ContentModelRepository
{
    /**
     * 系统保留表名
     */
    const SYSTEM_TABLE_NAMES = ['article', 'page', 'product'];

    /**
     * 获取模型列表
     *
     * @param int $page
     * @param int $limit
     * @param string $keyword
     * @return array ['list' => [], 'total' => 0, 'page' => 1, 'limit' => 10]
     */
    public function getList(int $page = 1, int $limit = 10, string $keyword = ''): array
    {
        $query = ContentModelModel::order('id', 'asc');

        if (!empty($keyword)) {
            $query->whereLike('name|table_name', "%{$keyword}%");
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        // 批量获取每个模型的字段数量（避免N+1）
        $modelIds = array_column($list->items(), 'id');
        $fieldCounts = [];

        if (!empty($modelIds)) {
            // 方式1: 从 model_field 表统计
            $dbCounts = ModelField::whereIn('model_id', $modelIds)
                ->field('model_id, COUNT(*) as count')
                ->group('model_id')
                ->select()
                ->column('count', 'model_id');

            // 方式2: 从 cms_model.fields JSON 统计
            try {
                $jsonCounts = ContentModelModel::whereIn('id', $modelIds)
                    ->fieldRaw('id, JSON_LENGTH(fields) as count')
                    ->select()
                    ->column('count', 'id');
            } catch (\Exception $e) {
                $jsonCounts = [];
            }

            // 合并：取两者中的较大值
            foreach ($modelIds as $mid) {
                $cnt1 = $dbCounts[$mid] ?? 0;
                $cnt2 = $jsonCounts[$mid] ?? 0;
                $fieldCounts[$mid] = max($cnt1, $cnt2);
            }
        }

        // 计算每个模型的字段数量和判断是否为系统模型
        $items = $list->items();
        foreach ($items as &$model) {
            $model['field_count'] = $fieldCounts[$model['id']] ?? 0;

            // 如果 is_system 字段不存在或为空，通过 table_name 判断
            if (!isset($model['is_system']) || $model['is_system'] === null) {
                $tableName = $model['table_name'] ?? $model['slug'] ?? '';
                $model['is_system'] = in_array($tableName, self::SYSTEM_TABLE_NAMES) ? 1 : 0;
            }
        }

        return [
            'list' => $items,
            'total' => $list->total(),
            'page' => $page,
            'limit' => $limit,
        ];
    }

    /**
     * 获取模型详情
     *
     * @param int $id
     * @return ContentModelModel|null
     */
    public function getById(int $id): ?ContentModelModel
    {
        return ContentModelModel::find($id);
    }

    /**
     * 根据表名获取模型
     *
     * @param string $tableName
     * @return ContentModelModel|null
     */
    public function getByTableName(string $tableName): ?ContentModelModel
    {
        return ContentModelModel::where('table_name', $tableName)->find();
    }

    /**
     * 创建模型
     *
     * @param array $data
     * @return ContentModelModel
     * @throws \Exception 创建失败时抛出异常
     */
    public function create(array $data): ContentModelModel
    {
        // 检查是否为系统保留表名
        if (in_array($data['table_name'], self::SYSTEM_TABLE_NAMES)) {
            throw new \Exception('不能使用系统保留表名: ' . $data['table_name']);
        }

        // 验证表名安全性
        if (!$this->validateTableName($data['table_name'])) {
            throw new \Exception('表名格式不正确，只允许字母、数字、下划线');
        }

        // 检查表名是否已存在
        $exists = $this->getByTableName($data['table_name']);
        if ($exists) {
            throw new \Exception('表名已存在');
        }

        // 创建数据表（DDL会隐式提交，放在事务外）
        $this->createTable($data['table_name']);

        // 保存模型记录
        $data['is_system'] = 0;
        $model = ContentModelModel::create($data);

        return $model;
    }

    /**
     * 更新模型
     *
     * @param int $id
     * @param array $data
     * @return ContentModelModel
     * @throws \Exception 更新失败时抛出异常
     */
    public function update(int $id, array $data): ContentModelModel
    {
        $model = $this->getById($id);
        if (!$model) {
            throw new \Exception('模型不存在');
        }

        // 系统模型不能修改
        $isSystem = $model->is_system || in_array($model->table_name, self::SYSTEM_TABLE_NAMES);
        if ($isSystem) {
            throw new \Exception('系统模型不能修改');
        }

        // 重命名数据表（DDL隐式提交，放事务外）
        if (isset($data['table_name']) && $data['table_name'] != $model->table_name) {
            // 验证表名安全性
            if (!$this->validateTableName($model->table_name) || !$this->validateTableName($data['table_name'])) {
                throw new \Exception('表名格式不正确，只允许字母、数字、下划线');
            }

            // 检查新表名是否已存在
            $exists = $this->getByTableName($data['table_name']);
            if ($exists && $exists->id != $id) {
                throw new \Exception('表名已存在');
            }

            $this->renameTable($model->table_name, $data['table_name']);
        }

        // DML操作加事务保护
        Db::transaction(function () use ($model, $data) {
            $model->save($data);
        });
        return $model;
    }

    /**
     * 删除模型
     *
     * @param int $id
     * @return bool
     * @throws \Exception 删除失败时抛出异常
     */
    public function delete(int $id): bool
    {
        $model = $this->getById($id);
        if (!$model) {
            throw new \Exception('模型不存在');
        }

        // 系统模型不能删除
        $isSystem = $model->is_system || in_array($model->table_name, self::SYSTEM_TABLE_NAMES);
        if ($isSystem) {
            throw new \Exception('系统模型不能删除');
        }

        // 验证表名安全性
        if (!$this->validateTableName($model->table_name)) {
            throw new \Exception('表名格式不正确');
        }

        // 删除数据表（DDL隐式提交，放事务外）
        $this->dropTable($model->table_name);

        // DML操作加事务保护
        Db::transaction(function () use ($model, $id) {
            ModelField::where('model_id', $id)->delete();
            $model->delete();
        });
        return true;
    }

    /**
     * 切换模型状态
     *
     * @param int $id
     * @param int $status
     * @return ContentModelModel
     * @throws \Exception 操作失败时抛出异常
     */
    public function changeStatus(int $id, int $status): ContentModelModel
    {
        $model = $this->getById($id);
        if (!$model) {
            throw new \Exception('模型不存在');
        }

        if (!in_array($status, [0, 1])) {
            throw new \Exception('状态值无效');
        }

        $model->status = $status;
        $model->save();

        return $model;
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
     * 创建数据表
     *
     * @param string $tableName
     * @return void
     * @throws \Exception 创建失败时抛出异常
     */
    private function createTable(string $tableName): void
    {
        $fullTableName = config('database.connections.mysql.prefix') . $tableName;
        $sql = "CREATE TABLE IF NOT EXISTS `{$fullTableName}` (
            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
            `create_time` datetime DEFAULT NULL,
            `update_time` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        try {
            Db::execute($sql);
        } catch (\Exception $e) {
            throw new \Exception('创建数据表失败: ' . $e->getMessage());
        }
    }

    /**
     * 重命名数据表
     *
     * @param string $oldTableName
     * @param string $newTableName
     * @return void
     * @throws \Exception 重命名失败时抛出异常
     */
    private function renameTable(string $oldTableName, string $newTableName): void
    {
        $prefix = config('database.connections.mysql.prefix');
        $oldFullTableName = $prefix . $oldTableName;
        $newFullTableName = $prefix . $newTableName;

        try {
            Db::execute("RENAME TABLE `{$oldFullTableName}` TO `{$newFullTableName}`");
        } catch (\Exception $e) {
            throw new \Exception('重命名数据表失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除数据表
     *
     * @param string $tableName
     * @return void
     * @throws \Exception 删除失败时抛出异常
     */
    private function dropTable(string $tableName): void
    {
        $fullTableName = config('database.connections.mysql.prefix') . $tableName;

        try {
            Db::execute("DROP TABLE IF EXISTS `{$fullTableName}`");
        } catch (\Exception $e) {
            throw new \Exception('删除数据表失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取启用的自定义模型列表
     *
     * @return array
     */
    public function getEnabledCustomModels(): array
    {
        return ContentModelModel::where('is_system', 0)
            ->where('status', 1)
            ->order('id', 'asc')
            ->select()
            ->toArray();
    }
}
