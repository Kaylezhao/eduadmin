<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * 留学国家模型
 */
class Country extends Model
{
    use SoftDelete;

    protected $name = 'country';
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = null;

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'          => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'create_time' => 'datetime',
        'update_time' => 'datetime',
        'delete_time' => 'datetime',
    ];

    /**
     * 关联院校
     */
    public function schools()
    {
        return $this->hasMany(School::class, 'country_id');
    }

    /**
     * 获取热门国家
     */
    public static function getHotCountries(int $limit = 10)
    {
        return static::where('status', 1)
            ->order('sort', 'asc')
            ->order('id', 'asc')
            ->limit($limit)
            ->select();
    }

    /**
     * 根据国家ID获取名称
     */
    public static function getNameById(int $id): string
    {
        $country = static::find($id);
        return $country ? $country->name : '';
    }
}
