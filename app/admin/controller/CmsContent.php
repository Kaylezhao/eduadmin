<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\CmsContent as CmsContentModel;
use app\admin\model\CmsChannel;
use app\admin\model\CmsTag;
use app\admin\model\CmsPostTag;
use app\admin\model\CmsModel;
use app\admin\service\HtmlGeneratorService;
use app\admin\service\ContentProcessorService;
use think\facade\Db;

/**
 * CMS 内容管理控制器
 * 
 * 管理 cms_content 表的内容，含完整工作流：
 *   草稿(0) → 待审核(1) → 已发布(2) / 定时发布(3) / 回收站(4)
 */
class CmsContent extends BaseController
{
    protected ContentProcessorService $contentProcessor;

    protected function initialize()
    {
        parent::initialize();
        $this->contentProcessor = app(ContentProcessorService::class);
    }
    /**
     * 内容列表页面
     */
    public function index()
    {
        return view('cms_content/index');
    }

    /**
     * 内容列表 (API)
     */
    public function list()
    {
        [$page, $pageSize] = $this->getPageParams();

        $keyword    = $this->request->get('keyword', '');
        $channelId  = $this->request->get('channel_id', '');
        $status     = $this->request->get('status', '');
        $startTime  = $this->request->get('start_time', '');
        $endTime    = $this->request->get('end_time', '');

        $query = CmsContentModel::with(['channel', 'cmsModel', 'tags'])
            ->order('sort', 'asc')
            ->order('id', 'desc');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->whereOr('author', 'like', "%{$keyword}%")
                  ->whereOr('source', 'like', "%{$keyword}%");
            });
        }

        if ($channelId) {
            // 含子栏目
            $childIds = CmsChannel::getChildIds((int)$channelId);
            $query->whereIn('channel_id', $childIds);
        }

        if ($status !== '') {
            $query->where('status', (int)$status);
        }

        if ($startTime) {
            $query->where('create_time', '>=', $startTime);
        }
        if ($endTime) {
            $query->where('create_time', '<=', $endTime . ' 23:59:59');
        }

        $list = $query->paginate($pageSize, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 内容详情 (API)
     */
    public function read($id)
    {
        $content = CmsContentModel::with(['channel', 'cmsModel', 'tags'])->find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        // 扩展字段数据
        if ($content->cmsModel && !empty($content->cmsModel->slug)) {
            $content->extend_fields = $this->contentProcessor->getExtendData((int)$content->id, $content->cmsModel->slug);
        } else {
            $content->extend_fields = [];
        }

        return $this->success($content);
    }

    /**
     * 创建内容 (API)
     */
    public function save()
    {
        $data = $this->request->post();

        // 验证
        if (empty($data['title'])) {
            return $this->error('标题不能为空');
        }
        if (empty($data['channel_id'])) {
            return $this->error('请选择栏目');
        }

        // 检查栏目存在
        $channel = CmsChannel::find($data['channel_id']);
        if (!$channel || !$channel->status) {
            return $this->error('所选栏目不存在或已禁用');
        }

        // 自动生成 slug
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['title']);
        }

        // slug 唯一性
        if (!empty($data['slug'])) {
            $exists = CmsContentModel::where('slug', $data['slug'])->find();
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
        $data['status']       = $data['status'] ?? CmsContentModel::STATUS_DRAFT;
        $data['sort']         = $data['sort'] ?? 0;
        $data['views']        = 0;
        $data['created_by']   = $this->getAdminId();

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
            $data['content'] = $this->contentProcessor->localizeRemoteImages($data['content'], $this->request->domain());
        }
        // 清除非本站链接
        if ($cleanLinks && !empty($data['content'])) {
            $data['content'] = $this->contentProcessor->cleanExternalLinks($data['content'], $this->request->domain());
        }
        if (!empty($data['status']) && (int)$data['status'] === CmsContentModel::STATUS_PUBLISHED) {
            if (empty($data['published_at'])) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
        }

        $content = CmsContentModel::create($data);

        // 处理标签关联
        $tagNames = $data['tag_ids'] ?? null;
        if (!empty($tagNames) && is_array($tagNames)) {
            $this->contentProcessor->syncContentTagsByName($content->id, $tagNames);
        }
        // 处理自定义字段数据（写入扩展表）
        if (!empty($data['_field_data']) && !empty($data['model_id'])) {
            $this->contentProcessor->saveExtendData($content->id, (int)$data['model_id'], $data['_field_data']);
        }

        $this->log('创建CMS内容', "创建内容《{$data['title']}》(ID:{$content->id})");

        return $this->success($content, '创建成功');
    }

    /**
     * 更新内容 (API)
     */
    public function update($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        $data = $this->request->put();

        // 标题验证
        if (isset($data['title']) && empty($data['title'])) {
            return $this->error('标题不能为空');
        }

        // slug 自动补全
        if (isset($data['title']) && empty($data['slug']) && empty($content->slug)) {
            $data['slug'] = $this->generateSlug($data['title']);
        }

        // 状态变更时处理发布时间
        if (isset($data['status'])) {
            $newStatus = (int)$data['status'];
            if ($newStatus === CmsContentModel::STATUS_PUBLISHED && $content->status != CmsContentModel::STATUS_PUBLISHED) {
                if (empty($data['published_at']) && empty($content->published_at)) {
                    $data['published_at'] = date('Y-m-d H:i:s');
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

        $data['updated_by'] = $this->getAdminId();

        // 新增字段 flags 处理（前端数组 → 逗号分隔）
        if (isset($data['flags']) && is_array($data['flags'])) {
            $data['flags'] = implode(',', array_filter($data['flags']));
        }

        // 内容加工选项
        $localizeImages = !empty($data['_localize_images']);
        $cleanLinks     = !empty($data['_clean_links']);
        unset($data['_localize_images'], $data['_clean_links']);

        if ($localizeImages && !empty($data['content'])) {
            $data['content'] = $this->contentProcessor->localizeRemoteImages($data['content'], $this->request->domain());
        }
        if ($cleanLinks && !empty($data['content'])) {
            $data['content'] = $this->contentProcessor->cleanExternalLinks($data['content'], $this->request->domain());
        }

        $content->save($data);

        // 处理标签关联
        $tagNames = $data['tag_ids'] ?? null;
        if (!empty($tagNames) && is_array($tagNames)) {
            $this->contentProcessor->syncContentTagsByName($content->id, $tagNames);
        }
        // 处理自定义字段数据（更新扩展表）
        if (isset($data['_field_data'])) {
            $modelId = $data['model_id'] ?? $content->model_id;
            if (!empty($modelId)) {
                $this->contentProcessor->saveExtendData($content->id, (int)$modelId, $data['_field_data']);
            }
        }

        $this->log('更新CMS内容', "更新内容《{$content->title}》(ID:{$id})");

        return $this->success($content, '更新成功');
    }

    /**
     * 删除内容 (API) — 软删除
     */
    public function delete($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        $title = $content->title;
        $content->delete();

        $this->log('删除CMS内容', "删除内容《{$title}》(ID:{$id})");

        return $this->success(null, '删除成功');
    }

    /**
     * 批量删除 (API)
     */
    public function batchDelete()
    {
        $ids = $this->request->post('ids', []);

        if (empty($ids)) {
            return $this->error('请选择要删除的内容');
        }

        $count = CmsContentModel::whereIn('id', $ids)->delete();

        $this->log('批量删除CMS内容', "批量删除了 {$count} 条内容");

        return $this->success(['count' => $count], "已删除 {$count} 条内容");
    }

    /**
     * 修改状态 (API) — 工作流操作
     */
    public function changeStatus($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        $newStatus = (int)$this->request->post('status', 0);

        // 状态流转合法性检查
        $allowMap = [
            CmsContentModel::STATUS_DRAFT     => [CmsContentModel::STATUS_PENDING, CmsContentModel::STATUS_PUBLISHED, CmsContentModel::STATUS_TRASH],
            CmsContentModel::STATUS_PENDING   => [CmsContentModel::STATUS_PUBLISHED, CmsContentModel::STATUS_DRAFT, CmsContentModel::STATUS_TRASH],
            CmsContentModel::STATUS_PUBLISHED => [CmsContentModel::STATUS_DRAFT, CmsContentModel::STATUS_TRASH],
            CmsContentModel::STATUS_TRASH     => [CmsContentModel::STATUS_DRAFT],
        ];

        $allowed = $allowMap[$content->status] ?? [];
        if (!in_array($newStatus, $allowed)) {
            return $this->error('不允许的状态变更');
        }

        $content->status = $newStatus;

        // 发布时设置时间
        if ($newStatus === CmsContentModel::STATUS_PUBLISHED && empty($content->published_at)) {
            $content->published_at = date('Y-m-d H:i:s');
        }

        $content->save();

        $statusLabels = [
            CmsContentModel::STATUS_DRAFT     => '草稿',
            CmsContentModel::STATUS_PENDING   => '待审核',
            CmsContentModel::STATUS_PUBLISHED => '已发布',
            CmsContentModel::STATUS_SCHEDULED => '定时发布',
            CmsContentModel::STATUS_TRASH     => '回收站',
        ];
        $label = $statusLabels[$newStatus] ?? '未知';

        $this->log('修改CMS内容状态', "修改内容《{$content->title}》状态为{$label}(ID:{$id})");

        // 如果发布操作，触发 HTML 静态生成
        if ($newStatus === CmsContentModel::STATUS_PUBLISHED) {
            $this->triggerHtmlGeneration($content);
        }

        return $this->success(null, "状态已变更为「{$label}」");
    }

    /**
     * 快速发布 (API)
     */
    public function publish($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        $content->status = CmsContentModel::STATUS_PUBLISHED;

        if (empty($content->published_at)) {
            $content->published_at = date('Y-m-d H:i:s');
        }

        $content->save();

        $this->log('发布CMS内容', "发布内容《{$content->title}》(ID:{$id})");

        // 触发 HTML 静态生成
        $this->triggerHtmlGeneration($content);

        return $this->success(null, '发布成功');
    }

    /**
     * 批量发布 (API)
     */
    public function batchPublish()
    {
        $ids = $this->request->post('ids', []);

        if (empty($ids)) {
            return $this->error('请选择要发布的内容');
        }

        $count = 0;
        foreach ($ids as $id) {
            $content = CmsContentModel::find($id);
            if ($content && $content->status != CmsContentModel::STATUS_PUBLISHED) {
                $content->status = CmsContentModel::STATUS_PUBLISHED;
                if (empty($content->published_at)) {
                    $content->published_at = date('Y-m-d H:i:s');
                }
                $content->save();
                $count++;
            }
        }

        $this->log('批量发布CMS内容', "批量发布了 {$count} 条内容");

        return $this->success(['count' => $count], "已发布 {$count} 条内容");
    }

    /**
     * 批量移动栏目 (API)
     */
    public function batchMoveChannel()
    {
        $ids = $this->request->post('ids', []);
        $targetChannelId = (int)$this->request->post('target_channel_id', 0);

        if (empty($ids)) {
            return $this->error('请选择要移动的内容');
        }
        if (!$targetChannelId) {
            return $this->error('请选择目标栏目');
        }

        // 检查目标栏目是否存在
        $targetChannel = CmsChannel::find($targetChannelId);
        if (!$targetChannel || !$targetChannel->status) {
            return $this->error('目标栏目不存在或已禁用');
        }

        $count = CmsContentModel::whereIn('id', $ids)
            ->update(['channel_id' => $targetChannelId]);

        $this->log('批量移动CMS内容', "批量移动了 {$count} 条内容到栏目「{$targetChannel->name}」");

        return $this->success(['count' => $count], "已移动 {$count} 条内容");
    }

    /**
     * 永久删除 (API) — 从回收站中彻底删除
     */
    public function permanentDelete($id)
    {
        $content = CmsContentModel::find($id);

        if (!$content) {
            return $this->error('内容不存在');
        }

        if ($content->status != CmsContentModel::STATUS_TRASH) {
            return $this->error('只有回收站中的内容才能永久删除');
        }

        $title = $content->title;
        // 真正从数据库删除
        CmsContentModel::destroy($id);

        $this->log('永久删除CMS内容', "永久删除内容《{$title}》(ID:{$id})");

        return $this->success(null, '已永久删除');
    }

    /**
     * 获取模型的字段定义 (API) — 用于前端动态渲染自定义字段表单
     */
    public function fields()
    {
        $modelId = $this->request->get('model_id', 0);
        if (empty($modelId)) {
            return $this->error('请指定模型ID');
        }

        $model = CmsModel::find($modelId);
        if (!$model) {
            return $this->error('模型不存在');
        }

        return $this->success([
            'model_id'   => $model->id,
            'model_name' => $model->name,
            'model_slug' => $model->slug,
            'fields'     => $model->fields,
        ]);
    }

    /**
     * 获取常用标签列表 (API)
     */
    public function tags()
    {
        $tags = CmsTag::order('count', 'desc')
            ->limit(50)
            ->select();

        return $this->success($tags);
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
            $slug = 'content-' . date('YmdHis');
        }

        return $slug ?: 'content-' . date('YmdHis');
    }

    /**
     * 触发 HTML 静态生成（发布内容时调用）
     */
    protected function triggerHtmlGeneration($content): void
    {
        try {
            $urlMode = \app\admin\model\SystemConfig::getConfigValue('url_mode', 'static');
            if ($urlMode !== 'static') {
                return;
            }

            $updateHomepage = \app\admin\model\SystemConfig::getConfigValue('update_homepage', '1') === '1';
            $updateChannel = \app\admin\model\SystemConfig::getConfigValue('update_channel', '1') === '1';
            $updateNeighbors = \app\admin\model\SystemConfig::getConfigValue('update_neighbors', '1') === '1';

            $generator = new HtmlGeneratorService();
            $generator->onContentPublished($content, [
                'update_homepage'  => $updateHomepage,
                'update_channel'   => $updateChannel,
                'update_neighbors' => $updateNeighbors,
            ]);
        } catch (\Throwable $e) {
            // HTML 生成失败不影响主流程
        }
    }
}
