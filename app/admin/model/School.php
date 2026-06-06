<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * 院校模型（CMS扩展表）
 * 
 * 注意：院校数据存储在 cms_content_school 表中
 * 这个模型主要用于关联查询
 */
class School extends Model
{
    protected $name = 'cms_content_school';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'                  => 'integer',
        'content_id'          => 'integer',
        'country_id'          => 'integer',
        'qs_ranking'          => 'integer',
        'us_news_ranking'     => 'integer',
        'times_ranking'       => 'integer',
        'established_year'    => 'integer',
        'is_recommend'        => 'integer',
        'is_hot'              => 'integer',
        'sort'                => 'integer',
        'create_time'         => 'datetime',
        'update_time'         => 'datetime',
    ];

    /**
     * 关联国家
     */
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /**
     * 关联内容
     */
    public function content()
    {
        return $this->belongsTo(CmsContent::class, 'content_id');
    }

    /**
     * 获取推荐院校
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
     * 获取热门院校
     */
    public static function getHot(int $limit = 10)
    {
        return static::where('is_hot', 1)
            ->order('sort', 'asc')
            ->order('id', 'asc')
            ->limit($limit)
            ->select();
    }
}
