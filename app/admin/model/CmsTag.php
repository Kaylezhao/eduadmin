<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * CMS 标签模型
 */
class CmsTag extends Model
{
    protected $name = 'cms_tag';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    protected $type = [
        'id'    => 'integer',
        'count' => 'integer',
        'create_time' => 'datetime',
    ];

    /**
     * 关联内容
     */
    public function posts()
    {
        return $this->belongsToMany(CmsContent::class, CmsPostTag::class, 'tag_id', 'post_id');
    }

    /**
     * 根据名称查找或创建标签（自动生成 slug）
     */
    public static function findOrCreateByName(string $name): self
    {
        $name = trim($name);
        if (empty($name)) {
            throw new \InvalidArgumentException('标签名不能为空');
        }

        $tag = static::where('name', $name)->find();
        if ($tag) {
            return $tag;
        }

        // 生成 slug：英文字母数字+短横线保持，中文转拼音首字母，兜底用时间戳
        $slug = preg_replace('/[^a-zA-Z0-9_-]+/u', '-', $name);
        $slug = trim($slug, '-');
        if (empty($slug) || preg_match('/^[\x{4e00}-\x{9fa5}]+$/u', $slug)) {
            // 纯中文或无有效字符时用时间戳兜底
            $slug = 'tag-' . substr(md5($name), 0, 8);
        }
        $slug = strtolower($slug);

        // 确保 slug 唯一
        $baseSlug = $slug;
        $i = 1;
        while (static::where('slug', $slug)->find()) {
            $slug = $baseSlug . '-' . $i;
            $i++;
        }

        return static::create([
            'name' => $name,
            'slug' => $slug,
            'count' => 0,
        ]);
    }

    /**
     * 更新标签引用计数
     */
    public static function syncCount(int $tagId): void
    {
        $count = CmsPostTag::where('tag_id', $tagId)->count();
        static::where('id', $tagId)->update(['count' => $count]);
    }

    /**
     * 批量同步所有标签计数
     */
    public static function syncAllCounts(): void
    {
        $tags = static::select();
        foreach ($tags as $tag) {
            static::syncCount($tag->id);
        }
    }

    /**
     * 搜索器：标签名
     */
    public function searchNameAttr($query, $value)
    {
        return $value ? $query->where('name', 'like', '%' . $value . '%') : $query;
    }
}
