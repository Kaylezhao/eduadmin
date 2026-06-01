<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Attachment as AttachmentModel;

/**
 * 附件管理控制器
 */
class Attachment extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        return view('attachment/index');
    }

    /**
     * 附件列表数据 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $type = $this->request->param('type', '');
        $keyword = $this->request->param('keyword', '');

        $query = AttachmentModel::order('id', 'desc');

        // 前端传 type=image/video/doc，转换为整型 1/3/2
        if (!empty($type)) {
            $typeMap = ['image' => 1, 'document' => 2, 'doc' => 2, 'video' => 3, 'audio' => 4];
            $typeVal = $typeMap[$type] ?? (is_numeric($type) ? (int)$type : 0);
            if ($typeVal > 0) {
                $query->where('type', $typeVal);
            }
        }

        if (!empty($keyword)) {
            $query->whereLike('name', "%{$keyword}%");
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        // 添加完整URL等计算字段
        $items = $list->items();
        foreach ($items as &$item) {
            $item['full_url'] = $item['url'];
            $item['original_name'] = $item['name'];
            $item['file_type'] = $item['ext'];
            $item['file_size'] = $item['size'];
        }

        return $this->paginate($list);
    }

    /**
     * 附件详情
     */
    public function read($id)
    {
        $attachment = AttachmentModel::find($id);
        if (!$attachment) {
            return $this->error('附件不存在');
        }

        $attachment['full_url'] = $attachment['url'];

        return $this->success($attachment);
    }

    /**
     * 上传文件
     */
    public function upload()
    {
        $file = $this->request->file('file');
        if (!$file) {
            return $this->error('请选择要上传的文件');
        }

        // 验证文件
        try {
            validate(['file' => [
                'fileSize' => 10 * 1024 * 1024, // 10MB
                'fileExt'  => 'jpg,jpeg,png,gif,bmp,webp,mp4,mp3,doc,docx,xls,xlsx,pdf,zip,rar',
            ]])->check(['file' => $file]);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }

        // 保存文件到 public/uploads/YYYYMMDD/
        $saveName = \think\facade\Filesystem::disk('public')
            ->putFile(date('Ymd'), $file);

        if (!$saveName) {
            return $this->error('文件上传失败');
        }

        // 计算文件路径
        $relativePath = str_replace('\\', '/', $saveName);
        $filePath = '/uploads/' . $relativePath;
        $fileUrl = $this->request->domain() . $filePath;

        // 确定文件类型分类
        $fileType = AttachmentModel::getFileType($file->getOriginalExtension());

        // 保存到数据库（字段与 attachment 表结构一致）
        $data = [
            'admin_id' => $this->getAdminId(),
            'name'     => $file->getOriginalName(),
            'path'     => $filePath,
            'url'      => $fileUrl,
            'mime'     => $file->getMime(),
            'ext'      => $file->getOriginalExtension(),
            'size'     => $file->getSize(),
            'type'     => $fileType,
            'md5'      => md5_file(public_path() . ltrim($filePath, '/')),
        ];

        $attachment = AttachmentModel::create($data);
        $attachment['full_url'] = $fileUrl;
        $attachment['original_name'] = $data['name'];

        // 记录日志
        $this->log('上传文件', '上传了文件: ' . $data['name']);

        return $this->success($attachment, '上传成功');
    }

    /**
     * 删除附件
     */
    public function delete($id)
    {
        $attachment = AttachmentModel::find($id);
        if (!$attachment) {
            return $this->error('附件不存在');
        }

        // 删除物理文件（路径穿越防护）
        $uploadsDir = realpath(public_path() . 'uploads');
        $filePath = realpath(public_path() . ltrim($attachment['path'], '/'));
        if ($filePath && $uploadsDir && str_starts_with($filePath, $uploadsDir) && file_exists($filePath)) {
            unlink($filePath);
        }

        $fileName = $attachment['name'];
        $attachment->delete();

        // 记录日志
        $this->log('删除附件', '删除了附件: ' . $fileName);

        return $this->success(null, '删除成功');
    }

    /**
     * 批量删除
     */
    public function batchDelete()
    {
        $ids = $this->request->post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要删除的附件');
        }

        $attachments = AttachmentModel::whereIn('id', $ids)->select();

        foreach ($attachments as $attachment) {
            // 删除物理文件
            $filePath = public_path() . ltrim($attachment['path'], '/');
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $attachment->delete();
        }

        // 记录日志
        $this->log('批量删除附件', '批量删除了 ' . count($ids) . ' 个附件');

        return $this->success(null, '删除成功');
    }
}
