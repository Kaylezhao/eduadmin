<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 权限模型
 */
class AdminPermission extends Model
{
    protected $name = 'admin_permission';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id' => 'integer',
        'parent_id' => 'integer',
        'type' => 'integer',
        'sort' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    /**
     * 关联角色
     */
    public function roles()
    {
        return $this->belongsToMany(AdminRole::class, 'role_permission_relation', 'role_id', 'permission_id');
    }

    /**
     * 获取树形结构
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
     * 获取所有子权限ID
     */
    public static function getChildIds(int $parentId): array
    {
        $ids = [$parentId];
        $children = self::where('parent_id', $parentId)->column('id');
        foreach ($children as $childId) {
            $ids = array_merge($ids, self::getChildIds($childId));
        }
        return $ids;
    }

    /**
     * 搜索器：权限名称
     */
    public function searchNameAttr($query, $value)
    {
        return $value ? $query->where('name', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：类型
     */
    public function searchTypeAttr($query, $value)
    {
        return $value !== '' ? $query->where('type', $value) : $query;
    }
}
