<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\CmsContent;
use app\admin\model\CmsContentVersion;
use app\admin\model\CmsChannel;
use app\admin\model\CmsModel;
use think\facade\Db;

/**
 * CMS内容服务 — 版本控制 + 工作流引擎 + 业务逻辑
 */
class ContentService
{
    protected ContentProcessorService $contentProcessor;
    protected HtmlGeneratorService $htmlGenerator;

    public function __construct()
    {
        $this->contentProcessor = app(ContentProcessorService::class);
        $this->htmlGenerator = app(HtmlGeneratorService::class);
    }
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

    // ===================== 内容创建与更新业务逻辑 =====================

    /**
     * 准备创建内容的数据
     */
    public function prepareCreateData(array $data, int $userId): array
    {
        // 自动生成 slug
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['title']);
        }

        // slug 唯一性
        if (!empty($data['slug'])) {
            $exists = CmsContent::where('slug', $data['slug'])->find();
            if ($exists) {
                $data['slug'] = $data['slug'] . '-' . date('YmdHis');
            }
        }

        // 自动从栏目继承 model_id
        if (empty($data['model_id']) && !empty($data['channel_id'])) {
            $boundChannel = CmsChannel::find($data['channel_id']);
            if ($boundChannel && $boundChannel->model_id) {
                $data['model_id'] = $boundChannel->model_id;
            }
        }

        // 设置默认值
        $data['status']       = $data['status'] ?? CmsContent::STATUS_DRAFT;
        $data['sort']         = $data['sort'] ?? 0;
        $data['views']        = 0;
        $data['created_by']   = $userId;

        // 新增字段处理
        $data['subtitle']       = $data['subtitle'] ?? '';
        $data['sub_channel_id'] = (int)($data['sub_channel_id'] ?? 0);
        $data['mobile_content'] = $data['mobile_content'] ?? '';
        $data['is_ai_generated']= (int)($data['is_ai_generated'] ?? 0);

        // flags 处理：前端以数组形式提交，后端转为逗号分隔字符串
        if (isset($data['flags']) && is_array($data['flags'])) {
            $data['flags'] = implode(',', array_filter($data['flags']));
        } elseif (!isset($data['flags'])) {
            $data['flags'] = '';
        }

        // 内容加工选项
        $localizeImages = !empty($data['_localize_images']);
        $cleanLinks     = !empty($data['_clean_links']);
        unset($data['_localize_images'], $data['_clean_links']);

        // 远程图片本地化
        if ($localizeImages && !empty($data['content'])) {
            $data['content'] = $this->contentProcessor->localizeRemoteImages($data['content'], request()->domain());
        }
        // 清除非本站链接
        if ($cleanLinks && !empty($data['content'])) {
            $data['content'] = $this->contentProcessor->cleanExternalLinks($data['content'], request()->domain());
        }

        // 发布时设置时间
        if (!empty($data['status']) && (int)$data['status'] === CmsContent::STATUS_PUBLISHED) {
            if (empty($data['published_at'])) {
                $data['published_at'] = date(config('app.datetime_format', 'Y-m-d H:i:s'));
            }
        }

        return $data;
    }

    /**
     * 准备更新内容的数据
     */
    public function prepareUpdateData(CmsContent $content, array $data, int $userId): array
    {
        // slug 自动补全
        if (isset($data['title']) && empty($data['slug']) && empty($content->slug)) {
            $data['slug'] = $this->generateSlug($data['title']);
        }

        // 状态变更时处理发布时间
        if (isset($data['status'])) {
            $newStatus = (int)$data['status'];
            if ($newStatus === CmsContent::STATUS_PUBLISHED && $content->status != CmsContent::STATUS_PUBLISHED) {
                if (empty($data['published_at']) && empty($content->published_at)) {
                    $data['published_at'] = date(config('app.datetime_format', 'Y-m-d H:i:s'));
                }
            }
        }

        // 自动从栏目继承 model_id
        if (empty($data['model_id']) && !empty($data['channel_id'])) {
            $boundChannel = CmsChannel::find($data['channel_id']);
            if ($boundChannel && $boundChannel->model_id) {
                $data['model_id'] = $boundChannel->model_id;
            }
        }

        $data['updated_by'] = $userId;

        // flags 处理
        if (isset($data['flags']) && is_array($data['flags'])) {
            $data['flags'] = implode(',', array_filter($data['flags']));
        }

        // 内容加工选项
        $localizeImages = !empty($data['_localize_images']);
        $cleanLinks     = !empty($data['_clean_links']);
        unset($data['_localize_images'], $data['_clean_links']);

        if ($localizeImages && !empty($data['content'])) {
            $data['content'] = $this->contentProcessor->localizeRemoteImages($data['content'], request()->domain());
        }
        if ($cleanLinks && !empty($data['content'])) {
            $data['content'] = $this->contentProcessor->cleanExternalLinks($data['content'], request()->domain());
        }

        return $data;
    }

    /**
     * 处理内容后置操作（标签、扩展字段、HTML生成）
     */
    public function handleContentPostOperations(CmsContent $content, array $data, bool $isNew = false): void
    {
        // 处理标签关联
        $tagNames = $data['tag_ids'] ?? null;
        if (!empty($tagNames) && is_array($tagNames)) {
            $this->contentProcessor->syncContentTagsByName($content->id, $tagNames);
        }

        // 处理自定义字段数据（写入扩展表）
        if (!empty($data['_field_data'])) {
            $modelId = $data['model_id'] ?? $content->model_id;
            if (!empty($modelId)) {
                $this->contentProcessor->saveExtendData($content->id, (int)$modelId, $data['_field_data']);
            }
        }

        // 如果是发布操作，触发 HTML 静态生成
        if ($content->status === CmsContent::STATUS_PUBLISHED) {
            $this->triggerHtmlGeneration($content);
        }
    }

    /**
     * 根据标题自动生成 slug
     */
    protected function generateSlug(string $title): string
    {
        $slug = preg_replace('/[^a-zA-Z0-9\x{4e00}-\x{9fa5}_-]/u', '-', $title);
        $slug = preg_replace('/-+/', '-', trim($slug, '-'));
        $slug = mb_substr($slug, 0, 80);

        if (empty($slug)) {
            $slug = 'content-' . date(config('app.date_format', 'Y-m-d') . 'His');
        }

        return $slug ?: 'content-' . date(config('app.date_format', 'Y-m-d') . 'His');
    }

    /**
     * 触发 HTML 静态生成
     */
    protected function triggerHtmlGeneration(CmsContent $content): void
    {
        try {
            $urlMode = \app\admin\model\SystemConfig::getConfigValue('url_mode', 'static');
            if ($urlMode !== 'static') {
                return;
            }

            $updateHomepage = \app\admin\model\SystemConfig::getConfigValue('update_homepage', '1') === '1';
            $updateChannel = \app\admin\model\SystemConfig::getConfigValue('update_channel', '1') === '1';
            $updateNeighbors = \app\admin\model\SystemConfig::getConfigValue('update_neighbors', '1') === '1';

            $this->htmlGenerator->onContentPublished($content, [
                'update_homepage'  => $updateHomepage,
                'update_channel'   => $updateChannel,
                'update_neighbors' => $updateNeighbors,
            ]);
        } catch (\Throwable $e) {
            // HTML 生成失败不影响主流程
        }
    }
}
