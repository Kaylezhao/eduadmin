<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\CmsContent as CmsContentModel;
use app\admin\model\CmsChannel;
use app\admin\model\CmsTag;
use app\admin\model\CmsPostTag;
use app\admin\model\CmsModel;
use app\admin\service\HtmlGeneratorService;
use think\facade\Db;

/**
 * CMS 内容管理控制器
 * 
 * 管理 cms_content 表的内容，含完整工作流：
 *   草稿(0) → 待审核(1) → 已发布(2) / 定时发布(3) / 回收站(4)
 */
class CmsContent extends BaseController
{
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
            $content->extend_fields = $this->getExtendData((int)$content->id, $content->cmsModel->slug);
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
            $data['content'] = $this->localizeRemoteImages($data['content']);
        }
        // 清除非本站链接
        if ($cleanLinks && !empty($data['content'])) {
            $data['content'] = $this->cleanExternalLinks($data['content']);
        }

        // 处理发布时间
        if (!empty($data['status']) && (int)$data['status'] === CmsContentModel::STATUS_PUBLISHED) {
            if (empty($data['published_at'])) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
        }

        $content = CmsContentModel::create($data);

        // 处理标签关联
        $tagNames = $data['tag_ids'] ?? null;
        if (!empty($tagNames) && is_array($tagNames)) {
            $this->syncContentTagsByName($content->id, $tagNames);
        }
        // 处理自定义字段数据（写入扩展表）
        if (!empty($data['_field_data']) && !empty($data['model_id'])) {
            $this->saveExtendData($content->id, $data['model_id'], $data['_field_data']);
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
            $data['content'] = $this->localizeRemoteImages($data['content']);
        }
        if ($cleanLinks && !empty($data['content'])) {
            $data['content'] = $this->cleanExternalLinks($data['content']);
        }

        $content->save($data);

        // 处理标签关联
        $tagNames = $data['tag_ids'] ?? null;
        if (!empty($tagNames) && is_array($tagNames)) {
            $this->syncContentTagsByName($content->id, $tagNames);
        }
        // 处理自定义字段数据（更新扩展表）
        if (isset($data['_field_data'])) {
            $modelId = $data['model_id'] ?? $content->model_id;
            if (!empty($modelId)) {
                $this->saveExtendData($content->id, $modelId, $data['_field_data']);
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
     * 同步内容标签关联
     */
    protected function syncContentTags(int $contentId, $tagIds): void
    {
        // 移除旧关联
        CmsPostTag::where('post_id', $contentId)->delete();

        if (is_string($tagIds)) {
            $tagIds = json_decode($tagIds, true);
        }

        if (empty($tagIds) || !is_array($tagIds)) {
            return;
        }

        $tagIds = array_unique(array_filter(array_map('intval', $tagIds)));
        foreach ($tagIds as $tagId) {
            CmsPostTag::create(['post_id' => $contentId, 'tag_id' => $tagId]);
            CmsTag::syncCount($tagId);
        }
    }

    /**
     * 通过标签名称同步内容标签关联（前端传标签名称）
     */
    protected function syncContentTagsByName(int $contentId, array $tagNames): void
    {
        // 移除旧关联
        CmsPostTag::where('post_id', $contentId)->delete();

        if (empty($tagNames)) {
            return;
        }

        foreach ($tagNames as $name) {
            $name = trim((string)$name);
            if (empty($name)) continue;

            try {
                $tag = CmsTag::findOrCreateByName($name);
                CmsPostTag::create(['post_id' => $contentId, 'tag_id' => $tag->id]);
                CmsTag::syncCount($tag->id);
            } catch (\Throwable $e) {
                // 标签创建失败不阻断主流程
            }
        }
    }

    /**
     * 保存自定义字段数据到扩展表
     */
    protected function saveExtendData(int $contentId, int $modelId, $fieldData): void
    {
        $model = CmsModel::find($modelId);
        if (!$model || empty($model->slug)) {
            return;
        }

        $tableName = 'cms_content_' . $model->slug;

        if (is_string($fieldData)) {
            $fieldData = json_decode($fieldData, true);
        }

        if (empty($fieldData) || !is_array($fieldData)) {
            return;
        }

        try {
            // 检查扩展表是否存在
            $exists = count(Db::query("SHOW TABLES LIKE '{$tableName}'")) > 0;
            if (!$exists) {
                // 扩展表不存在则跳过（模型可能未部署物理表）
                return;
            }

            $record = Db::name($tableName)->where('content_id', $contentId)->find();

            $saveData = array_merge($fieldData, ['content_id' => $contentId]);

            if ($record) {
                Db::name($tableName)->where('content_id', $contentId)->update($saveData);
            } else {
                Db::name($tableName)->insert($saveData);
            }
        } catch (\Throwable $e) {
            // 扩展表写入失败不阻断主流程
        }
    }

    /**
     * 获取自定义字段数据（从扩展表读取）
     */
    protected function getExtendData(int $contentId, string $modelSlug): array
    {
        $tableName = 'cms_content_' . $modelSlug;
        try {
            $record = Db::name($tableName)->where('content_id', $contentId)->find();
            if ($record) {
                unset($record['content_id'], $record['id']);
                return $record ?: [];
            }
        } catch (\Throwable $e) {}
        return [];
    }

    /**
     * 根据标题自动生成 slug（拼音首字母 + 时间戳兜底）
     */
    protected function generateSlug(string $title): string
    {
        // 简单处理：取标题前50字符，替换非字母数字为短横线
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
            // 检查是否启用了静态生成
            $urlMode = \app\admin\model\SystemConfig::getConfigValue('url_mode', 'static');
            if ($urlMode !== 'static') {
                return;
            }

            // 获取更新策略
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

    /**
     * 远程图片本地化：将正文中的外部图片下载到本地
     */
    protected function localizeRemoteImages(string $html): string
    {
        $domain = $this->request->domain();
        $uploadBase = public_path() . 'uploads';

        return preg_replace_callback(
            '/<img[^>]+src=["\'](https?:\/\/[^"\']+)["\']/i',
            function ($matches) use ($domain, $uploadBase) {
                $url = $matches[1];
                // 跳过本站图片
                if (str_starts_with($url, $domain) || str_starts_with($url, '/')) {
                    return $matches[0];
                }
                try {
                    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
                    if (empty($ext) || strlen($ext) > 5) $ext = 'jpg';
                    $allowed = ['jpg','jpeg','png','gif','webp','bmp','svg'];
                    if (!in_array(strtolower($ext), $allowed)) $ext = 'jpg';

                    $dateDir = date('Ymd');
                    $saveDir = $uploadBase . '/' . $dateDir;
                    if (!is_dir($saveDir)) mkdir($saveDir, 0755, true);

                    $fileName = md5($url) . '.' . $ext;
                    $savePath = $saveDir . '/' . $fileName;
                    $localUrl = '/uploads/' . $dateDir . '/' . $fileName;

                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_TIMEOUT        => 10,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_USERAGENT      => 'Mozilla/5.0',
                    ]);
                    $imgData = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    if ($httpCode === 200 && $imgData && strlen($imgData) > 100) {
                        file_put_contents($savePath, $imgData);
                        return str_replace($url, $localUrl, $matches[0]);
                    }
                } catch (\Throwable $e) {
                    // 单张图片失败不中断
                }
                return $matches[0];
            },
            $html
        ) ?: $html;
    }

    /**
     * 清除非本站链接：将正文中的外部链接转为纯文本
     */
    protected function cleanExternalLinks(string $html): string
    {
        $domain = $this->request->domain();
        $host = parse_url($domain, PHP_URL_HOST);

        return preg_replace_callback(
            '/<a[^>]+href=["\'](https?:\/\/[^"\']+)["\'][^>]*>(.*?)<\/a>/is',
            function ($matches) use ($domain, $host) {
                $url = $matches[1];
                // 保留本站链接、相对链接、锚点
                if (
                    str_starts_with($url, '/') ||
                    str_starts_with($url, '#') ||
                    str_starts_with($url, 'javascript:') ||
                    str_starts_with($url, $domain) ||
                    ($host && str_contains(parse_url($url, PHP_URL_HOST) ?: '', $host))
                ) {
                    return $matches[0];
                }
                // 外链：仅保留链接文字，去除 <a> 标签
                return $matches[2];
            },
            $html
        ) ?: $html;
    }
}
