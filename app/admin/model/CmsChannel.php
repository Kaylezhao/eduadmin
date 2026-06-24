<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * CMS栏目模型
 */
class CmsChannel extends Model
{
    protected $name = 'cms_channel';
    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'          => 'integer',
        'parent_id'   => 'integer',
        'model_id'    => 'integer',
        'page_size'   => 'integer',
        'sort'        => 'integer',
        'is_hidden'   => 'integer',
        'is_external' => 'integer',
        'status'      => 'integer',
        'settings'    => 'json',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
    ];

    /**
     * 关联父栏目
     */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * 关联子栏目
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->order('sort', 'asc');
    }

    /**
     * 关联模型
     */
    public function cmsModel()
    {
        return $this->belongsTo(CmsModel::class, 'model_id');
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
     * 获取所有子栏目ID（含自身）
     * 优化：使用闭包查询替代递归，避免N+1问题
     */
    public static function getChildIds(int $parentId): array
    {
        $ids = [$parentId];
        $allChildren = self::where('status', 1)->column('id', 'parent_id');
        
        // 构建树形映射
        $treeMap = [];
        foreach ($allChildren as $pid => $cid) {
            if (!isset($treeMap[$pid])) {
                $treeMap[$pid] = [];
            }
            $treeMap[$pid][] = $cid;
        }
        
        // 广度优先遍历
        $queue = [$parentId];
        while (!empty($queue)) {
            $current = array_shift($queue);
            if (isset($treeMap[$current])) {
                foreach ($treeMap[$current] as $childId) {
                    if (!in_array($childId, $ids)) {
                        $ids[] = $childId;
                        $queue[] = $childId;
                    }
                }
            }
        }
        
        return $ids;
    }

    /**
     * 搜索器：栏目名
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
        return $value !== '' ? $query->where('status', (int)$value) : $query;
    }
}
