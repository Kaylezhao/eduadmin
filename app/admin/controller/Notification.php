<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Notification as NotificationModel;

/**
 * 站内通知管理
 */
class Notification extends BaseController
{
    /**
     * 通知列表数据 (API)
     */
    public function list()
    {
        $adminId = $this->getAdminId();

        [$page, $limit] = $this->getPageParams();
        $type    = $this->request->param('type/s', '');
        $isRead  = $this->request->param('is_read/s', '');

        $where = function ($query) use ($adminId, $type, $isRead) {
            $query->whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId]);

            if ($type !== '') {
                $query->where('type', $type);
            }
            if ($isRead !== '') {
                $query->where('is_read', (int)$isRead);
            }
        };

        $list = NotificationModel::where($where)
            ->order('id', 'desc')
            ->paginate($limit, false, ['page' => $page]);

        $unreadCount = NotificationModel::whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId])
            ->where('is_read', 0)
            ->count();

        return $this->paginate($list, [
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * 获取未读数（供铃铛调用）
     */
    public function unreadCount()
    {
        $adminId = $this->getAdminId();
        $count   = NotificationModel::whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId])
            ->where('is_read', 0)
            ->count();

        return $this->success(['count' => $count]);
    }

    /**
     * 获取最近通知（铃铛下拉列表用，最多10条）
     */
    public function recent()
    {
        $adminId = $this->getAdminId();

        $list = NotificationModel::whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId])
            ->orderRaw('is_read ASC, id DESC')
            ->limit(10)
            ->select()
            ->toArray();

        $unreadCount = NotificationModel::whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId])
            ->where('is_read', 0)
            ->count();

        return $this->success([
            'list'        => $list,
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * 标记单条已读
     */
    public function read()
    {
        $id      = (int) $this->request->param('id');
        $adminId = $this->getAdminId();

        $notification = NotificationModel::where('id', $id)
            ->whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId])
            ->find();

        if (!$notification) {
            return $this->error('通知不存在');
        }

        $notification->is_read  = 1;
        $notification->read_time = date('Y-m-d H:i:s');
        $notification->save();

        return $this->success();
    }

    /**
     * 标记全部已读
     */
    public function readAll()
    {
        $adminId = $this->getAdminId();

        NotificationModel::whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId])
            ->where('is_read', 0)
            ->update([
                'is_read'  => 1,
                'read_time' => date('Y-m-d H:i:s'),
            ]);

        return $this->success();
    }

    /**
     * 删除通知
     */
    public function delete()
    {
        $id      = (int) $this->request->param('id');
        $adminId = $this->getAdminId();

        $notification = NotificationModel::where('id', $id)
            ->whereRaw('(admin_id = 0 OR admin_id = ?)', [$adminId])
            ->find();

        if (!$notification) {
            return $this->error('通知不存在');
        }

        $notification->delete();
        return $this->success();
    }

    /**
     * 发送通知（仅超级管理员）
     */
    public function send()
    {
        if ($this->getAdminId() !== 1) {
            return $this->error('无权限');
        }

        $adminId = (int) $this->request->param('admin_id', 0);
        $title   = trim($this->request->param('title/s', ''));
        $content = trim($this->request->param('content/s', ''));
        $type    = trim($this->request->param('type/s', NotificationModel::TYPE_SYSTEM));
        $link    = trim($this->request->param('link/s', ''));

        if (empty($title)) {
            return $this->error('通知标题不能为空');
        }

        if ($adminId > 0) {
            NotificationModel::send($adminId, $title, $content, $type, $link ?: null);
        } else {
            NotificationModel::sendToAll($title, $content, $type, $link ?: null);
        }

        return $this->success();
    }

    /**
     * 管理员列表（发送通知时选择接收人）
     */
    public function adminList()
    {
        $keyword = trim($this->request->param('keyword/s', ''));

        $where = function ($query) use ($keyword) {
            if ($keyword !== '') {
                $query->whereLike('username|realname', "%{$keyword}%");
            }
        };

        $list = \app\admin\model\Admin::where($where)
            ->field('id,username,realname')
            ->order('id', 'asc')
            ->select()
            ->toArray();

        array_unshift($list, ['id' => 0, 'username' => '', 'realname' => '全体管理员']);

        return $this->success($list);
    }
}
