<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\Notification;
use app\admin\model\Admin;

/**
 * 通知服务
 *
 * 用法示例：
 *   NotificationService::sendToUser($adminId, '您有新评论', '文章《xxx》收到了新评论', 'comment');
 *   NotificationService::sendToAll('系统升级通知', '系统将于今晚22:00进行升级维护');
 *   NotificationService::loginNotice($adminId, '异地登录提醒', $ip, $location);
 */
class NotificationService
{
    /**
     * 发送通知给指定用户
     */
    public static function sendToUser(int $adminId, string $title, string $content = '', string $type = Notification::TYPE_SYSTEM, ?string $link = null): Notification
    {
        return Notification::send($adminId, $title, $content, $type, $link);
    }

    /**
     * 发送通知给全体管理员
     */
    public static function sendToAll(string $title, string $content = '', string $type = Notification::TYPE_SYSTEM, ?string $link = null): int
    {
        return Notification::sendToAll($title, $content, $type, $link);
    }

    /**
     * 登录通知（推送给用户自己）
     */
    public static function loginNotice(int $adminId, string $title = '登录提醒', string $content = '', ?string $link = null): Notification
    {
        $title = $title ?: '登录提醒';
        if (empty($content)) {
            $content = '您的账号刚进行了登录操作，如果不是您本人操作，请立即修改密码。';
        }
        return self::sendToUser($adminId, $title, $content, Notification::TYPE_LOGIN, $link);
    }

    /**
     * 内容通知（如新文章发布时推送给所有内容编辑）
     */
    public static function contentNotice(string $title, string $content = '', ?string $link = null): int
    {
        return self::sendToAll($title, $content, Notification::TYPE_CONTENT, $link);
    }

    /**
     * 评论通知（推送给内容作者）
     */
    public static function commentNotice(int $adminId, string $articleTitle, string $commentContent = '', ?string $link = null): Notification
    {
        $content = empty($commentContent)
            ? '您的文章《' . $articleTitle . '》收到了新评论'
            : '您的文章《' . $articleTitle . '》收到了新评论：' . mb_substr($commentContent, 0, 50);
        return self::sendToUser($adminId, '您有新评论', $content, Notification::TYPE_COMMENT, $link);
    }

    /**
     * 系统通知（推送给指定角色下的所有管理员）
     */
    public static function sendToRole(int $roleId, string $title, string $content = '', string $type = Notification::TYPE_SYSTEM, ?string $link = null): int
    {
        $adminIds = Admin::whereRaw('FIND_IN_SET(?, role_ids)', [$roleId])->column('id');
        $count = 0;
        foreach ($adminIds as $adminId) {
            self::sendToUser($adminId, $title, $content, $type, $link);
            $count++;
        }
        return $count;
    }

    /**
     * 批量发送通知给多个用户
     */
    public static function sendToUsers(array $adminIds, string $title, string $content = '', string $type = Notification::TYPE_SYSTEM, ?string $link = null): int
    {
        return Notification::sendToUsers($adminIds, $title, $content, $type, $link);
    }
}
