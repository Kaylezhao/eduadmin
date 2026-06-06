<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 留学项目模型（CMS扩展表）
 * 
 * 注意：项目数据存储在 cms_content_program 表中
 * 这个模型主要用于关联查询
 */
class Project extends Model
{
    protected $name = 'cms_content_program';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'                  => 'integer',
        'content_id'          => 'integer',
        'is_recommend'        => 'integer',
        'is_hot'              => 'integer',
        'sort'                => 'integer',
        'create_time'         => 'datetime',
        'update_time'         => 'datetime',
    ];

    /**
     * 关联内容
     */
    public function content()
    {
        return $this->belongsTo(CmsContent::class, 'content_id');
    }

    /**
     * 获取推荐项目
     */
    public static function getRecommended(int $limit = 10)
    {
        return static::where('is_recommend', 1)
            ->order('sort', 'asc')
            ->order('id', 'asc')
            ->limit($limit)
            ->select();
    }

    /**
     * 获取热门项目
     */
    public static function getHot(int $limit = 10)
    {
        return static::where('is_hot', 1)
            ->order('sort', 'asc')
            ->order('id', 'asc')
            ->limit($limit)
            ->select();
    }

    /**
     * 根据分类获取项目
     */
    public static function getByCategory(string $category, int $limit = 10)
    {
        return static::alias('p')
            ->join('cms_content c', 'p.content_id = c.id')
            ->where('c.status', 2)
            ->where('p.category', $category)
            ->order('p.sort', 'asc')
            ->order('c.published_at', 'desc')
            ->limit($limit)
            ->select();
    }
}
