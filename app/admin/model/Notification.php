<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;

/**
 * 站内通知模型
 */
class Notification extends Model
{
    protected $name = 'notification';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'       => 'integer',
        'admin_id' => 'integer',
        'is_read'  => 'integer',
    ];

    // 通知类型
    const TYPE_SYSTEM     = 'system';
    const TYPE_COMMENT    = 'comment';
    const TYPE_LOGIN      = 'login';
    const TYPE_CONTENT    = 'content';

    /**
     * 获取类型选项
     */
    public static function getTypeOptions(): array
    {
        return [
            self::TYPE_SYSTEM  => '系统通知',
            self::TYPE_COMMENT => '评论通知',
            self::TYPE_LOGIN   => '登录通知',
            self::TYPE_CONTENT => '内容通知',
        ];
    }

    /**
     * 发送通知
     *
     * @param int    $adminId 接收人ID，0为全员
     * @param string $title   标题
     * @param string $content 内容
     * @param string $type    类型
     * @param string|null $link 跳转链接
     * @return Notification
     */
    public static function send(
        int    $adminId,
        string $title,
        string $content = '',
        string $type = self::TYPE_SYSTEM,
        ?string $link = null
    ): Notification {
        return self::create([
            'admin_id' => $adminId,
            'type'     => $type,
            'title'    => $title,
            'content'  => $content,
            'link'     => $link,
            'is_read'  => 0,
        ]);
    }

    /**
     * 发送给多个管理员
     */
    public static function sendToUsers(array $adminIds, string $title, string $content = '', string $type = self::TYPE_SYSTEM, ?string $link = null): int
    {
        $count = 0;
        foreach ($adminIds as $adminId) {
            self::send($adminId, $title, $content, $type, $link);
            $count++;
        }
        return $count;
    }

    /**
     * 发送给所有管理员（全员通知）
     */
    public static function sendToAll(string $title, string $content = '', string $type = self::TYPE_SYSTEM, ?string $link = null): int
    {
        $admins = Admin::column('id');
        return self::sendToUsers($admins, $title, $content, $type, $link);
    }

    /**
     * 获取未读数
     */
    public static function unreadCount(int $adminId): int
    {
        return self::where('admin_id', $adminId)
            ->where('is_read', 0)
            ->count();
    }

    /**
     * 搜索器：通知类型
     */
    public function searchTypeAttr($query, $value)
    {
        return $value ? $query->where('type', $value) : $query;
    }

    /**
     * 搜索器：是否已读
     */
    public function searchIsReadAttr($query, $value)
    {
        if ($value !== '' && $value !== null) {
            return $query->where('is_read', (int)$value);
        }
        return $query;
    }

    /**
     * 搜索器：管理员ID
     */
    public function searchAdminIdAttr($query, $value)
    {
        return $value ? $query->where('admin_id', $value) : $query;
    }

    /**
     * 关联管理员
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'id');
    }

    /**
     * 获取类型文本
     */
    public function getTypeTextAttr($value, $data)
    {
        $types = self::getTypeOptions();
        return $types[$data['type']] ?? '系统通知';
    }
}
