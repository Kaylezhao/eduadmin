<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 部门模型
 */
class Department extends Model
{
    protected $name = 'department';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id' => 'integer',
        'parent_id' => 'integer',
        'leader_id' => 'integer',
        'sort' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    /**
     * 关联父级部门
     */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * 关联子部门
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * 关联部门成员
     */
    public function admins()
    {
        return $this->hasMany(Admin::class, 'dept_id');
    }

    /**
     * 关联部门负责人
     */
    public function leader()
    {
        return $this->belongsTo(Admin::class, 'leader_id');
    }

    /**
     * 获取部门树
     */
    public static function getTree(int $parentId = 0): array
    {
        $list = self::where('status', 1)
            ->order('sort', 'asc')
            ->select()
            ->toArray();
        
        return self::buildTree($list, $parentId);
    }

    /**
     * 构建树形结构
     */
    protected static function buildTree(array $list, int $parentId = 0): array
    {
        $tree = [];
        foreach ($list as $item) {
            if ($item['parent_id'] == $parentId) {
                $children = self::buildTree($list, $item['id']);
                if (!empty($children)) {
                    $item['children'] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }

    /**
     * 获取所有子部门ID（包含自身）
     */
    public static function getChildIds(int $deptId): array
    {
        $ids = [$deptId];
        $children = self::where('parent_id', $deptId)->column('id');
        foreach ($children as $childId) {
            $ids = array_merge($ids, self::getChildIds($childId));
        }
        return $ids;
    }

    /**
     * 搜索器：部门名称
     */
    public function searchNameAttr($query, $value)
    {
        return $value ? $query->where('name', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：状态
     */
    public function searchStatusAttr($query, $value)
    {
        return $value !== '' ? $query->where('status', $value) : $query;
    }
}