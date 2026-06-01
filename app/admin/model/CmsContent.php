<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * CMS内容模型
 */
class CmsContent extends Model
{
    use SoftDelete;

    protected $name = 'cms_content';
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = null;

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'            => 'integer',
        'channel_id'    => 'integer',
        'sub_channel_id'=> 'integer',
        'model_id'      => 'integer',
        'status'        => 'integer',
        'views'         => 'integer',
        'likes'         => 'integer',
        'comments'      => 'integer',
        'sort'          => 'integer',
        'parent_id'     => 'integer',
        'is_ai_generated'=> 'integer',
        'seo_title'         => 'string',
        'seo_keywords'      => 'string',
        'seo_description'   => 'string',
        'created_by'    => 'integer',
        'updated_by'    => 'integer',
        'audit_log'     => 'json',
        'published_at'  => 'datetime',
        'expired_at'    => 'datetime',
        'create_time'   => 'datetime',
        'update_time'   => 'datetime',
        'delete_time'   => 'datetime',
    ];

    /** 状态常量 */
    const STATUS_DRAFT    = 0; // 草稿
    const STATUS_PENDING  = 1; // 待审核
    const STATUS_PUBLISHED = 2; // 已发布
    const STATUS_SCHEDULED = 3; // 定时发布
    const STATUS_TRASH    = 4; // 回收站

    /** 权限级别 */
    const ACCESS_PUBLIC   = 'public';
    const ACCESS_PROTECTED = 'protected';
    const ACCESS_PRIVATE  = 'private';

    /** 文档属性标记 */
    const FLAG_HEADLINE      = 'headline';      // 头条
    const FLAG_RECOMMEND     = 'recommend';     // 推荐
    const FLAG_FEATURED      = 'featured';      // 加推
    const FLAG_HAS_IMAGE     = 'has_image';     // 有图
    const FLAG_EXTERNAL_LINK = 'external_link'; // 外链

    /** 所有可用标记 */
    const FLAGS_MAP = [
        self::FLAG_HEADLINE      => '头条',
        self::FLAG_RECOMMEND     => '推荐',
        self::FLAG_FEATURED      => '加推',
        self::FLAG_HAS_IMAGE     => '有图',
        self::FLAG_EXTERNAL_LINK => '外链',
    ];

    /**
     * 关联栏目
     */
    public function channel()
    {
        return $this->belongsTo(CmsChannel::class, 'channel_id');
    }

    /**
     * 关联副栏目
     */
    public function subChannel()
    {
        return $this->belongsTo(CmsChannel::class, 'sub_channel_id');
    }

    /**
     * 关联模型
     */
    public function cmsModel()
    {
        return $this->belongsTo(CmsModel::class, 'model_id');
    }

    /**
     * 关联版本记录
     */
    public function versions()
    {
        return $this->hasMany(CmsContentVersion::class, 'content_id')->order('version', 'desc');
    }

    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data): string
    {
        $map = [
            self::STATUS_DRAFT     => '草稿',
            self::STATUS_PENDING   => '待审核',
            self::STATUS_PUBLISHED => '已发布',
            self::STATUS_SCHEDULED => '定时发布',
            self::STATUS_TRASH     => '回收站',
        ];
        return $map[$data['status']] ?? '未知';
    }

    /**
     * 获取标记数组（兼容前端多选框）
     */
    public function getFlagsArrayAttr($value, $data): array
    {
        $raw = $data['flags'] ?? '';
        if (empty($raw)) return [];
        return array_filter(explode(',', $raw));
    }

    /**
     * 搜索器：标题
     */
    public function searchTitleAttr($query, $value)
    {
        return $value ? $query->where('title', 'like', '%' . $value . '%') : $query;
    }

    /**
     * 搜索器：栏目
     */
    public function searchChannelIdAttr($query, $value)
    {
        if ($value) {
            $channelIds = CmsChannel::getChildIds((int)$value);
            return $query->whereIn('channel_id', $channelIds);
        }
        return $query;
    }

    /**
     * 搜索器：状态
     */
    public function searchStatusAttr($query, $value)
    {
        return $value !== '' ? $query->where('status', (int)$value) : $query;
    }

    /**
     * 搜索器：关键词
     */
    public function searchKeywordAttr($query, $value)
    {
        if ($value) {
            return $query->where(function ($q) use ($value) {
                $q->where('title', 'like', "%{$value}%")
                  ->whereOr('author', 'like', "%{$value}%")
                  ->whereOr('source', 'like', "%{$value}%");
            });
        }
        return $query;
    }

    /**
     * 搜索器：日期范围-start
     */
    public function searchDateStartAttr($query, $value)
    {
        return $value ? $query->where('create_time', '>=', $value) : $query;
    }

    /**
     * 关联标签（多对多）
     */
    public function tags()
    {
        return $this->belongsToMany(CmsTag::class, CmsPostTag::class, 'tag_id', 'post_id');
    }

    /**
     * 搜索器：日期范围-end
     */
    public function searchDateEndAttr($query, $value)
    {
        return $value ? $query->where('create_time', '<=', $value . ' 23:59:59') : $query;
    }
}
