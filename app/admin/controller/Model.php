<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\ContentModel;
use app\admin\model\ModelField;
use think\facade\Db;
use think\exception\ValidateException;

/**
 * 内容模型管理控制器
 */
class Model extends BaseController
{
    /**
     * 系统保留表名
     */
    private const SYSTEM_TABLE_NAMES = ['article', 'page', 'product'];

    /**
     * 验证表名是否安全（防止SQL注入）
     *
     * @param string $tableName
     * @return bool
     */
    private function validateTableName(string $tableName): bool
    {
        // 只允许字母、数字、下划线
        return preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $tableName) === 1;
    }

    /**
     * 验证字段名是否安全（防止SQL注入）
     *
     * @param string $fieldName
     * @return bool
     */
    private function validateFieldName(string $fieldName): bool
    {
        // 只允许字母、数字、下划线
        return preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $fieldName) === 1;
    }
    /**
     * 列表页面
     */
    public function index()
    {
        return view('model/index');
    }

    /**
     * 模型列表数据 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $keyword = $this->request->param('keyword', '');

        $query = ContentModel::order('id', 'asc');

        if (!empty($keyword)) {
            $query->whereLike('name|table_name', "%{$keyword}%");
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        // 批量获取每个模型的字段数量（避免N+1）
        $modelIds = array_column($list->items(), 'id');
        $fieldCounts = [];

        if (!empty($modelIds)) {
            // 方式1: 从 model_field 表统计（旧模型）
            $dbCounts = ModelField::whereIn('model_id', $modelIds)
                ->field('model_id, COUNT(*) as count')
                ->group('model_id')
                ->select()
                ->column('count', 'model_id');

            // 方式2: 从 cms_model.fields JSON 统计（新构建器模型）
            try {
                $jsonCounts = ContentModel::whereIn('id', $modelIds)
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
        foreach ($list->items() as &$model) {
            $model['field_count'] = $fieldCounts[$model['id']] ?? 0;

            // 如果 is_system 字段不存在或为空，通过 table_name/slug 判断
            if (!isset($model['is_system']) || $model['is_system'] === null) {
                $tableName = $model['table_name'] ?? $model['slug'] ?? '';
                $model['is_system'] = in_array($tableName, self::SYSTEM_TABLE_NAMES) ? 1 : 0;
            }
        }

        return $this->paginate($list);
    }

    /**
     * 模型详情
     */
    public function read($id)
    {
        $model = ContentModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $data = $model->toArray();
        
        // 字段计数：取 model_field 表和 JSON fields 中的较大值
        $dbCount = \app\admin\model\ModelField::where('model_id', $model->id)->count();
        $jsonFields = $model->fields;
        $jsonCount = is_array($jsonFields) ? count($jsonFields) : 0;
        $data['field_count'] = max($dbCount, $jsonCount);
        
        // 确保 table_name 有值（兼容前端）
        if (empty($data['table_name']) && !empty($data['slug'])) {
            $data['table_name'] = $data['slug'];
        }

        return $this->success($data);
    }

    /**
     * 创建模型
     */
    public function save()
    {
        $data = $this->request->post();

        try {
            validate(\app\admin\validate\ModelValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查表名是否已存在
        $exists = ContentModel::where('table_name', $data['table_name'])->find();
        if ($exists) {
            return $this->error('表名已存在');
        }

        // 检查是否为系统保留表名
        if (in_array($data['table_name'], self::SYSTEM_TABLE_NAMES)) {
            return $this->error('不能使用系统保留表名: ' . $data['table_name']);
        }

        // 验证表名安全性（防止SQL注入）
        if (!$this->validateTableName($data['table_name'])) {
            return $this->error('表名格式不正确，只允许字母、数字、下划线');
        }

        // 创建数据表
        $tableName = config('database.connections.mysql.prefix') . $data['table_name'];
        $sql = "CREATE TABLE IF NOT EXISTS `{$tableName}` (
            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
            `create_time` datetime DEFAULT NULL,
            `update_time` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        try {
            Db::execute($sql);
        } catch (\Exception $e) {
            return $this->error('创建数据表失败: ' . $e->getMessage());
        }

        $data['is_system'] = 0; // 用户创建的模型都不是系统模型
        $model = ContentModel::create($data);

        // 记录日志
        $this->log('创建内容模型', '模型名称: ' . $data['name'] . ', 表名: ' . $data['table_name']);

        return $this->success($model, '创建成功');
    }

    /**
     * 更新模型
     */
    public function update($id)
    {
        $model = ContentModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        // 系统模型不能修改（通过 is_system 字段或 table_name 判断）
        $isSystem = $model->is_system || in_array($model->table_name, self::SYSTEM_TABLE_NAMES);
        if ($isSystem) {
            return $this->error('系统模型不能修改');
        }

        $data = $this->request->put();

        try {
            validate(\app\admin\validate\ModelValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 如果修改表名，需要重命名数据表
        if (isset($data['table_name']) && $data['table_name'] != $model->table_name) {
            // 验证新旧表名安全性（防止SQL注入）
            if (!$this->validateTableName($model->table_name) || !$this->validateTableName($data['table_name'])) {
                return $this->error('表名格式不正确，只允许字母、数字、下划线');
            }

            $oldTableName = config('database.connections.mysql.prefix') . $model->table_name;
            $newTableName = config('database.connections.mysql.prefix') . $data['table_name'];

            try {
                Db::execute("RENAME TABLE `{$oldTableName}` TO `{$newTableName}`");
            } catch (\Exception $e) {
                return $this->error('重命名数据表失败: ' . $e->getMessage());
            }
        }

        $model->save($data);

        // 记录日志
        $this->log('更新内容模型', '模型ID: ' . $id . ', 模型名称: ' . $model->name);

        return $this->success($model, '更新成功');
    }

    /**
     * 删除模型
     */
    public function delete($id)
    {
        $model = ContentModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        // 系统模型不能删除（通过 is_system 字段或 table_name 判断）
        $isSystem = $model->is_system || in_array($model->table_name, self::SYSTEM_TABLE_NAMES);
        if ($isSystem) {
            return $this->error('系统模型不能删除');
        }

        // 验证表名安全性（防止SQL注入）
        if (!$this->validateTableName($model->table_name)) {
            return $this->error('表名格式不正确');
        }

        // 删除数据表
        $tableName = config('database.connections.mysql.prefix') . $model->table_name;
        try {
            Db::execute("DROP TABLE IF EXISTS `{$tableName}`");
        } catch (\Exception $e) {
            return $this->error('删除数据表失败: ' . $e->getMessage());
        }

        $modelName = $model->name;

        // 先删子表字段，再删主表模型（避免FK约束冲突）
        ModelField::where('model_id', $id)->delete();
        $model->delete();

        // 记录日志
        $this->log('删除内容模型', '模型名称: ' . $modelName . ', 表名: ' . $model->table_name);

        return $this->success(null, '删除成功');
    }

    /**
     * 切换模型状态
     */
    public function changeStatus($id)
    {
        $model = ContentModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $status = $this->request->post('status');
        if (!in_array($status, [0, 1])) {
            return $this->error('状态值无效');
        }

        $model->status = $status;
        $model->save();

        // 记录日志
        $this->log('切换模型状态', '模型名称: ' . $model->name . ', 状态: ' . ($status ? '启用' : '禁用'));

        return $this->success($model, '状态更新成功');
    }

    /**
     * 获取模型字段
     */
    public function fields($id)
    {
        $model = ContentModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $fields = ModelField::where('model_id', $id)
            ->order('sort', 'asc')
            ->select();

        // 如果 model_field 表有数据，直接返回
        if ($fields->count() > 0) {
            $result = [];
            foreach ($fields as $f) {
                $result[] = $f->toArray();
            }
            return $this->success($result);
        }

        // 回退到 cms_model.fields JSON（新构建器创建的模型）
        $jsonFields = $model->fields;
        if (is_array($jsonFields) && !empty($jsonFields)) {
            $result = [];
            foreach ($jsonFields as $jf) {
                $result[] = [
                    'id'             => 0,
                    'model_id'       => $model->id,
                    'field_label'    => $jf['label'] ?? $jf['name'] ?? '',
                    'field_name'     => $jf['name'] ?? '',
                    'field_type'     => $jf['type'] ?? 'text',
                    'length'         => $jf['length'] ?? null,
                    'default'        => $jf['default'] ?? '',
                    'is_required'    => ($jf['required'] ?? false) ? 1 : 0,
                    'is_search'      => ($jf['searchable'] ?? false) ? 1 : 0,
                    'is_list'        => ($jf['listable'] ?? false) ? 1 : 0,
                    'is_show'        => 1,
                    'sort'           => $jf['sort'] ?? 0,
                    'validate_rule'  => $jf['validate_rule'] ?? '',
                    'tips'           => $jf['tips'] ?? '',
                    'status'         => 1,
                ];
            }
            return $this->success($result);
        }

        return $this->success([]);
    }

    /**
     * 添加字段
     */
    public function addField($id)
    {
        $model = ContentModel::find($id);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $data = $this->request->post();
        $data['model_id'] = $model->id;

        // 前端字段名 → 数据库列名映射
        // field_name(显示名) → field_label, field_name_db(数据库列名) → field_name
        if (isset($data['field_name_db'])) {
            $data['field_label'] = $data['field_name'];
            $data['field_name'] = $data['field_name_db'];
            unset($data['field_name_db']);
        }

        try {
            validate(\app\admin\validate\ModelFieldValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查字段名是否已存在（用数据库字段名判断唯一性）
        $exists = ModelField::where('model_id', $model->id)
            ->where('field_name', $data['field_name'])
            ->find();
        if ($exists) {
            return $this->error('数据库字段名已存在');
        }

        // 验证字段名安全性（防止SQL注入）
        if (!$this->validateFieldName($data['field_name'])) {
            return $this->error('字段名格式不正确，只允许字母、数字、下划线');
        }

        // 验证表名安全性（防止SQL注入）
        if (!$this->validateTableName($model->table_name)) {
            return $this->error('表名格式不正确');
        }

        // 添加数据表字段
        $tableName = config('database.connections.mysql.prefix') . $model->table_name;

        // 检查表是否存在，不存在则自动创建
        try {
            $tableExists = Db::query("SHOW TABLES LIKE '{$tableName}'");
            if (empty($tableExists)) {
                $createSql = "CREATE TABLE `{$tableName}` (
                    `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                    `create_time` datetime DEFAULT NULL,
                    `update_time` datetime DEFAULT NULL,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
                Db::execute($createSql);
            }
        } catch (\Exception $e) {
            return $this->error('表检查/创建失败: ' . $e->getMessage());
        }

        $fieldType = $this->getFieldType($data['field_type']);
        $defaultValue = $data['default_value'] ?? null;

        // 安全：default_value 使用参数化查询防止SQL注入
        try {
            if ($defaultValue !== null && $defaultValue !== '') {
                $sql = "ALTER TABLE `{$tableName}` ADD COLUMN `{$data['field_name']}` {$fieldType} DEFAULT ?";
                Db::execute($sql, [$defaultValue]);
            } else {
                $sql = "ALTER TABLE `{$tableName}` ADD COLUMN `{$data['field_name']}` {$fieldType}";
                Db::execute($sql);
            }
        } catch (\Exception $e) {
            return $this->error('添加字段失败: ' . $e->getMessage());
        }

        $field = ModelField::create($data);

        return $this->success($field, '添加成功');
    }

    /**
     * 更新字段
     */
    public function updateField($id)
    {
        $field = ModelField::find($id);
        if (!$field) {
            return $this->error('字段不存在');
        }

        $data = $this->request->put();

        // 前端字段名 → 数据库列名映射
        if (isset($data['field_name_db'])) {
            $data['field_label'] = $data['field_name'];
            $data['field_name'] = $data['field_name_db'];
            unset($data['field_name_db']);
        }

        try {
            validate(\app\admin\validate\ModelFieldValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        $field->save($data);

        return $this->success($field, '更新成功');
    }

    /**
     * 删除字段
     */
    public function deleteField($id)
    {
        $field = ModelField::find($id);
        if (!$field) {
            return $this->error('字段不存在');
        }

        $model = ContentModel::find($field->model_id);
        if ($model) {
            // 验证表名和字段名安全性（防止SQL注入）
            if (!$this->validateTableName($model->table_name)) {
                return $this->error('表名格式不正确');
            }
            if (!$this->validateFieldName($field->field_name)) {
                return $this->error('字段名格式不正确');
            }

            // 删除数据表字段
            $tableName = config('database.connections.mysql.prefix') . $model->table_name;
            try {
                Db::execute("ALTER TABLE `{$tableName}` DROP COLUMN `{$field->field_name}`");
            } catch (\Exception $e) {
                return $this->error('删除字段失败: ' . $e->getMessage());
            }
        }

        $field->delete();

        return $this->success(null, '删除成功');
    }

    /**
     * 获取单个字段详情
     */
    public function readField($id)
    {
        $field = ModelField::find($id);
        if (!$field) {
            return $this->error('字段不存在');
        }

        $item = $field->toArray();
        return $this->success($item);
    }

    /**
     * 获取字段类型对应的SQL类型
     */
    private function getFieldType(string $type): string
    {
        $types = [
            'text' => 'varchar(255)',
            'textarea' => 'text',
            'editor' => 'longtext',
            'number' => 'int(11)',
            'float' => 'decimal(10,2)',
            'date' => 'date',
            'datetime' => 'datetime',
            'select' => 'varchar(100)',
            'radio' => 'varchar(50)',
            'checkbox' => 'varchar(255)',
            'image' => 'varchar(255)',
            'file' => 'varchar(255)',
            'switch' => 'tinyint(1)',
            'category' => 'int(11)', // 栏目选择
        ];

        return $types[$type] ?? 'varchar(255)';
    }

    // ==================== 内容管理 API ====================

    /**
     * 获取模型信息及字段配置（前端内容管理初始化用）
     */
    public function contentInfo($modelId)
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $fields = ModelField::where('model_id', $modelId)
            ->where('is_show', 1)
            ->order('sort', 'asc')
            ->select()
            ->toArray();

        return $this->success([
            'model' => $model->toArray(),
            'fields' => $fields,
        ]);
    }

    /**
     * 内容列表 API
     */
    public function contentList($modelId)
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        [$page, $limit] = $this->getPageParams();
        $keyword = $this->request->param('keyword', '');
        $categoryId = (int)$this->request->param('category_id', 0);

        $prefix = config('database.connections.mysql.prefix');
        $tableName = $prefix . $model->table_name;
        $isArticle = ($model->table_name === 'article');

        // 使用 SQL JOIN 直接获取栏目名称，避免 PHP COW + N+1 问题
        if ($isArticle) {
            $query = Db::table($tableName)->alias('main')
                ->field('main.*, category.name as category_name')
                ->leftJoin($prefix . 'category category', 'main.category_id = category.id')
                ->order('main.id', 'desc');
        } else {
            $query = Db::table($tableName)->order('id', 'desc');
        }

        // 栏目筛选
        if ($categoryId > 0) {
            if ($isArticle) {
                $query->where('main.category_id', $categoryId);
            } else {
                // 缓存 model_field 查询（一次性查出所有字段，避免重复查表）
                static $modelFieldCache = [];
                if (!isset($modelFieldCache[$modelId])) {
                    $modelFieldCache[$modelId] = Db::table($prefix . 'model_field')
                        ->where('model_id', $modelId)
                        ->column('field_name', 'id');
                }
                if (in_array('category', $modelFieldCache[$modelId])) {
                    $query->where('category', $categoryId);
                }
            }
        }

        // 关键字搜索：查所有 varchar 类型字段（缓存字段列表）
        if (!empty($keyword)) {
            static $searchFieldCache = [];
            if (!isset($searchFieldCache[$modelId])) {
                $searchFieldCache[$modelId] = ModelField::where('model_id', $modelId)
                    ->whereIn('field_type', ['text', 'textarea', 'select', 'radio'])
                    ->column('field_name');
            }
            $fields = $searchFieldCache[$modelId];
            if ($fields) {
                $query->where(function ($q) use ($fields, $keyword) {
                    foreach ($fields as $i => $field) {
                        if ($i === 0) {
                            $q->whereLike($field, "%{$keyword}%");
                        } else {
                            $q->whereOrLike($field, "%{$keyword}%");
                        }
                    }
                });
            }
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        // 非article模型的category_name附加（article模型已通过JOIN获取）
        if (!$isArticle) {
            $items = $list->items();
            $catIds = array_unique(array_filter(array_column($items, 'category_id')));
            if ($catIds) {
                $cats = Db::table($prefix . 'category')->whereIn('id', $catIds)->column('name', 'id');
                // 遍历修改后通过 Collection 保持修改（避免 PHP COW 导致修改丢失）
                if (method_exists($list, 'getCollection')) {
                    $list->getCollection()->transform(function ($item) use ($cats) {
                        $item['category_name'] = $cats[$item['category_id']] ?? '-';
                        return $item;
                    });
                } else {
                    foreach ($items as $k => $row) {
                        $items[$k]['category_name'] = $cats[$row['category_id']] ?? '-';
                    }
                    // 手动构建响应
                    return $this->success([
                        'list' => $items,
                        'total' => $list->total(),
                        'page' => $list->currentPage(),
                        'page_size' => $list->listRows(),
                        'limit' => $list->listRows(),
                        'last_page' => $list->lastPage(),
                    ]);
                }
            }
        }

        return $this->paginate($list);
    }

    /**
     * 获取单条内容
     */
    public function contentRead($modelId, $id)
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $tableName = config('database.connections.mysql.prefix') . $model->table_name;
        $row = Db::table($tableName)->where('id', $id)->find();

        if (!$row) {
            return $this->error('内容不存在');
        }

        return $this->success($row);
    }

    /**
     * 创建内容
     */
    public function contentSave($modelId)
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $fields = ModelField::where('model_id', $modelId)
            ->order('sort', 'asc')
            ->select();

        $data = [];
        $errors = [];

        foreach ($fields as $field) {
            $value = $this->request->post($field->field_name);

            // 必填校验
            if ($field->is_required && ($value === null || $value === '')) {
                $errors[] = ($field->field_label ?: $field->field_name) . ' 不能为空';
                continue;
            }

            // 类型处理
            $data[$field->field_name] = $this->castContentValue($field->field_type, $value);
        }

        // 接收前端传入的 category_id（栏目选择）
        $categoryId = $this->request->post('category_id');
        if ($categoryId !== null && $categoryId !== '') {
            $data['category_id'] = (int)$categoryId;
        }

        if ($errors) {
            return $this->error(implode('；', $errors));
        }

        // 自动写入创建者ID
        if ($this->admin) {
            $data['admin_id'] = $this->admin->id ?? 0;
        }

        $data['create_time'] = date('Y-m-d H:i:s');
        $data['update_time'] = date('Y-m-d H:i:s');

        $tableName = config('database.connections.mysql.prefix') . $model->table_name;

        try {
            $id = Db::table($tableName)->insertGetId($data);
        } catch (\Throwable $e) {
            return $this->error('创建失败: ' . $e->getMessage());
        }

        $this->log('创建内容', "模型[{$model->name}] ID={$id}");

        return $this->success(['id' => $id], '创建成功');
    }

    /**
     * 更新内容
     */
    public function contentUpdate($modelId, $id)
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $tableName = config('database.connections.mysql.prefix') . $model->table_name;
        $row = Db::table($tableName)->where('id', $id)->find();
        if (!$row) {
            return $this->error('内容不存在');
        }

        $fields = ModelField::where('model_id', $modelId)
            ->order('sort', 'asc')
            ->select();

        $data = [];
        $errors = [];

        foreach ($fields as $field) {
            $value = $this->request->put($field->field_name);

            // 必填校验（PUT 请求时只校验有传值的字段）
            if ($field->is_required && ($value === null || $value === '')) {
                $errors[] = ($field->field_label ?: $field->field_name) . ' 不能为空';
                continue;
            }

            if ($value !== null) {
                $data[$field->field_name] = $this->castContentValue($field->field_type, $value);
            }
        }

        // 接收前端传入的 category_id（栏目选择）
        $categoryId = $this->request->put('category_id');
        if ($categoryId !== null && $categoryId !== '') {
            $data['category_id'] = (int)$categoryId;
        }

        if ($errors) {
            return $this->error(implode('；', $errors));
        }

        $data['update_time'] = date('Y-m-d H:i:s');

        // 记录修改者
        if ($this->admin) {
            $data['admin_id'] = $this->admin->id ?? 0;
        }

        try {
            Db::table($tableName)->where('id', $id)->update($data);
        } catch (\Throwable $e) {
            return $this->error('更新失败: ' . $e->getMessage());
        }

        $this->log('更新内容', "模型[{$model->name}] ID={$id}");

        return $this->success(null, '更新成功');
    }

    /**
     * 删除内容
     */
    public function contentDelete($modelId, $id)
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $tableName = config('database.connections.mysql.prefix') . $model->table_name;
        $row = Db::table($tableName)->where('id', $id)->find();
        if (!$row) {
            return $this->error('内容不存在');
        }

        try {
            Db::table($tableName)->where('id', $id)->delete();
        } catch (\Throwable $e) {
            return $this->error('删除失败: ' . $e->getMessage());
        }

        $this->log('删除内容', "模型[{$model->name}] ID={$id}");

        return $this->success(null, '删除成功');
    }

    /**
     * 批量删除内容
     */
    public function contentBatchDelete($modelId)
    {
        $model = ContentModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        $ids = $this->request->post('ids');
        if (empty($ids)) {
            return $this->error('请选择要删除的内容');
        }

        $idArr = is_array($ids) ? $ids : explode(',', $ids);
        $idArr = array_filter(array_map('intval', $idArr));
        if (empty($idArr)) {
            return $this->error('ID 格式错误');
        }

        $tableName = config('database.connections.mysql.prefix') . $model->table_name;

        try {
            $count = Db::table($tableName)->whereIn('id', $idArr)->delete();
        } catch (\Throwable $e) {
            return $this->error('批量删除失败: ' . $e->getMessage());
        }

        $this->log('批量删除内容', "模型[{$model->name}] 删除{$count}条");

        return $this->success(['count' => $count], "已删除 {$count} 条内容");
    }

    /**
     * 根据字段类型转换值（内容管理专用）
     */
    private function castContentValue(string $type, $value)
    {
        if ($value === null || $value === '') {
            return match ($type) {
                'number', 'switch', 'category' => 0,
                'float'  => 0.00,
                default  => '',
            };
        }

        return match ($type) {
            'number', 'switch', 'category' => (int)$value,
            'float'            => (float)$value,
            'checkbox'         => is_array($value) ? implode(',', $value) : (string)$value,
            default            => (string)$value,
        };
    }
}
