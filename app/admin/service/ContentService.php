<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\CmsContent;
use app\admin\model\CmsContentVersion;
use think\facade\Db;

/**
 * CMS内容服务 — 版本控制 + 工作流引擎
 */
class ContentService
{
    /** 最大保留版本数 */
    const MAX_VERSIONS = 50;

    /**
     * 保存内容（新建或更新，自动创建版本快照）
     *
     * @param array $data 内容数据
     * @param int   $userId 操作者ID
     * @param string $changeLog 修改说明
     * @return int 内容ID
     */
    public function saveContent(array $data, int $userId, string $changeLog = ''): int
    {
        $contentId = $data['id'] ?? 0;

        if ($contentId > 0) {
            return $this->updateContent($contentId, $data, $userId, $changeLog);
        }
        return $this->createContent($data, $userId, $changeLog);
    }

    /**
     * 创建新内容
     */
    protected function createContent(array $data, int $userId, string $changeLog): int
    {
        Db::startTrans();
        try {
            $data['created_by'] = $userId;
            $data['create_time'] = date('Y-m-d H:i:s');

            $content = CmsContent::create($data);

            // 创建初始版本
            $this->createVersion($content->id, $data, $userId, $changeLog ?: '创建内容');

            // 处理扩展表数据
            if (!empty($data['model_id']) && !empty($data['ext_data'])) {
                $this->saveExtensionData($content->id, $data['model_id'], $data['ext_data']);
            }

            // 追加审核日志
            if ($data['status'] == CmsContent::STATUS_PENDING) {
                $this->appendAuditLog($content->id, $userId, 'submit', '提交审核');
            }

            Db::commit();
            return (int)$content->id;
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }

    /**
     * 更新内容
     */
    protected function updateContent(int $contentId, array $data, int $userId, string $changeLog): int
    {
        Db::startTrans();
        try {
            $oldData = CmsContent::find($contentId);
            if (!$oldData) {
                throw new \RuntimeException('内容不存在');
            }

            // 创建版本快照
            $this->createVersion($contentId, $oldData->toArray(), $userId, $changeLog ?: '更新内容');

            // 更新内容
            $data['updated_by'] = $userId;
            $data['update_time'] = date('Y-m-d H:i:s');
            CmsContent::where('id', $contentId)->update($data);

            // 更新扩展表
            if (!empty($data['model_id']) && !empty($data['ext_data'])) {
                $this->saveExtensionData($contentId, $data['model_id'], $data['ext_data'], true);
            }

            Db::commit();
            return $contentId;
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }

    /**
     * 创建版本快照
     */
    public function createVersion(int $contentId, array $data, int $userId, string $changeLog): void
    {
        // 获取当前最大版本号
        $lastVersion = CmsContentVersion::where('content_id', $contentId)
            ->order('version', 'desc')
            ->value('version');

        $version = $lastVersion ? $lastVersion + 1 : 1;

        // 移除不需要存储的字段
        unset($data['id']);

        CmsContentVersion::create([
            'content_id' => $contentId,
            'version'    => $version,
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'change_log' => $changeLog,
            'created_by' => $userId,
            'create_time' => date('Y-m-d H:i:s'),
        ]);

        // 清理旧版本（只保留最近 MAX_VERSIONS 个）
        $total = CmsContentVersion::where('content_id', $contentId)->count();
        if ($total > self::MAX_VERSIONS) {
            $excessCount = $total - self::MAX_VERSIONS;
            CmsContentVersion::where('content_id', $contentId)
                ->order('version', 'asc')
                ->limit($excessCount)
                ->delete();
        }
    }

    /**
     * 恢复指定版本
     */
    public function restoreVersion(int $contentId, int $version, int $userId): bool
    {
        $versionData = CmsContentVersion::where('content_id', $contentId)
            ->where('version', $version)
            ->find();

        if (!$versionData) {
            throw new \RuntimeException('版本不存在');
        }

        $data = json_decode($versionData->data, true);
        if (!$data) {
            throw new \RuntimeException('版本数据损坏');
        }

        // 先保存当前状态为新版本
        $currentData = CmsContent::find($contentId);
        if ($currentData) {
            $this->createVersion($contentId, $currentData->toArray(), $userId, '恢复至版本 ' . $version);
        }

        // 恢复数据（排除不可恢复的字段）
        unset($data['id'], $data['create_time'], $data['created_by']);
        $data['updated_by'] = $userId;
        $data['update_time'] = date('Y-m-d H:i:s');

        return CmsContent::where('id', $contentId)->update($data) > 0;
    }

    /**
     * 获取版本列表
     */
    public function getVersions(int $contentId): array
    {
        return CmsContentVersion::where('content_id', $contentId)
            ->order('version', 'desc')
            ->select()
            ->toArray();
    }

    // ===================== 工作流引擎 =====================

    /**
     * 提交审核
     */
    public function submitForReview(int $contentId, int $userId, string $comment = ''): bool
    {
        return $this->changeStatus($contentId, CmsContent::STATUS_PENDING, $userId, 'submit', $comment ?: '提交审核');
    }

    /**
     * 审核通过
     */
    public function approve(int $contentId, int $userId, string $comment = ''): bool
    {
        $content = CmsContent::find($contentId);
        if (!$content) {
            throw new \RuntimeException('内容不存在');
        }
        if ($content->status != CmsContent::STATUS_PENDING) {
            throw new \RuntimeException('只有待审核状态的内容才能审核');
        }

        $data = [
            'status'       => CmsContent::STATUS_PUBLISHED,
            'published_at' => date('Y-m-d H:i:s'),
        ];

        CmsContent::where('id', $contentId)->update($data);
        $this->appendAuditLog($contentId, $userId, 'approve', $comment ?: '审核通过');

        return true;
    }

    /**
     * 审核驳回（回到草稿状态）
     */
    public function reject(int $contentId, int $userId, string $reason): bool
    {
        $content = CmsContent::find($contentId);
        if (!$content) {
            throw new \RuntimeException('内容不存在');
        }

        CmsContent::where('id', $contentId)->update([
            'status' => CmsContent::STATUS_DRAFT,
        ]);
        $this->appendAuditLog($contentId, $userId, 'reject', $reason);

        return true;
    }

    /**
     * 设置定时发布
     */
    public function schedule(int $contentId, string $publishTime, int $userId): bool
    {
        CmsContent::where('id', $contentId)->update([
            'status'       => CmsContent::STATUS_SCHEDULED,
            'published_at' => $publishTime,
        ]);
        $this->appendAuditLog($contentId, $userId, 'schedule', "定时发布时间: {$publishTime}");

        return true;
    }

    /**
     * 移入回收站（软删除）
     */
    public function moveToTrash(int $contentId, int $userId): bool
    {
        $content = CmsContent::find($contentId);
        if (!$content) {
            throw new \RuntimeException('内容不存在');
        }

        $content->status = CmsContent::STATUS_TRASH;
        $content->save();
        $content->delete(); // 触发软删除

        $this->appendAuditLog($contentId, $userId, 'trash', '移入回收站');

        return true;
    }

    /**
     * 恢复（从回收站）
     */
    public function restore(int $contentId, int $userId): bool
    {
        // 使用 withTrashed 查询
        $content = CmsContent::withTrashed()->find($contentId);
        if (!$content) {
            throw new \RuntimeException('内容不存在');
        }

        $content->status = CmsContent::STATUS_DRAFT;
        $content->save();
        $this->appendAuditLog($contentId, $userId, 'restore', '从回收站恢复');

        return true;
    }

    /**
     * 通用状态变更
     */
    public function changeStatus(int $contentId, int $status, int $userId, string $action, string $comment): bool
    {
        $result = CmsContent::where('id', $contentId)->update(['status' => $status]);
        $this->appendAuditLog($contentId, $userId, $action, $comment);
        return $result > 0;
    }

    // ===================== 审核日志 =====================

    /**
     * 追加审核日志到 cms_content.audit_log JSON 字段
     */
    public function appendAuditLog(int $contentId, int $userId, string $action, string $comment): void
    {
        $content = CmsContent::find($contentId);
        if (!$content) {
            return;
        }

        $auditLog = $content->audit_log;
        if (!is_array($auditLog)) {
            $auditLog = json_decode($auditLog ?? '[]', true) ?: [];
        }

        $auditLog[] = [
            'time'      => date('Y-m-d H:i:s'),
            'user_id'   => $userId,
            'action'    => $action,
            'comment'   => $comment,
        ];

        CmsContent::where('id', $contentId)->update([
            'audit_log' => json_encode($auditLog, JSON_UNESCAPED_UNICODE),
        ]);
    }

    /**
     * 获取审核日志
     */
    public function getAuditLog(int $contentId): array
    {
        $content = CmsContent::find($contentId);
        if (!$content) {
            return [];
        }
        $log = $content->audit_log;
        return is_array($log) ? $log : (json_decode($log ?? '[]', true) ?: []);
    }

    // ===================== 扩展表操作 =====================

    /**
     * 保存扩展表数据
     */
    protected function saveExtensionData(int $contentId, int $modelId, array $extData, bool $isUpdate = false): void
    {
        $model = \app\admin\model\CmsModel::find($modelId);
        if (!$model) {
            return;
        }

        $tableName = 'cms_content_' . $model->slug;

        $extData['content_id'] = $contentId;

        if ($isUpdate) {
            $exists = Db::table($tableName)->where('content_id', $contentId)->find();
            if ($exists) {
                Db::table($tableName)->where('content_id', $contentId)->update($extData);
            } else {
                Db::table($tableName)->insert($extData);
            }
        } else {
            Db::table($tableName)->insert($extData);
        }
    }
}
