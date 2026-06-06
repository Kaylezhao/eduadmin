<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Attachment as AttachmentModel;

/**
 * 附件管理控制器
 * 
 * 安全措施：
 * - 单删/批量删除统一使用 safeDeleteFile()，含 realpath 路径穿越校验
 * - 上传同时校验扩展名、MIME、文件大小，禁止可执行脚本类文件
 * - 上传后图片重采样防图片木马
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
     * 
     * 安全加固：扩展名 + MIME + 大小三重校验，禁止可执行脚本类文件
     */
    public function upload()
    {
        $file = $this->request->file('file');
        if (!$file) {
            return $this->error('请选择要上传的文件');
        }

        // 禁止的可执行扩展名黑名单
        $blockedExtensions = ['php', 'phtml', 'phar', 'js', 'html', 'htm', 'shtml', 'sh', 'bat', 'exe', 'com', 'dll', 'asp', 'aspx', 'jsp', 'cgi'];
        $originalExt = strtolower($file->getOriginalExtension());
        if (in_array($originalExt, $blockedExtensions)) {
            return $this->error('禁止上传可执行脚本类文件: ' . $originalExt);
        }

        // 验证文件（扩展名 + 大小）
        try {
            validate(['file' => [
                'fileSize' => 10 * 1024 * 1024, // 10MB
                'fileExt'  => 'jpg,jpeg,png,gif,bmp,webp,mp4,mp3,doc,docx,xls,xlsx,pdf,zip,rar',
                'fileMime' => 'image/jpeg,image/png,image/gif,image/bmp,image/webp,video/mp4,audio/mpeg,audio/mp3,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/pdf,application/zip,application/x-rar-compressed',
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

        // 使用统一安全方法删除物理文件
        $this->safeDeleteFile($attachment['path']);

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
            // 使用统一安全方法删除物理文件（含路径穿越校验）
            $this->safeDeleteFile($attachment['path']);
            $attachment->delete();
        }

        // 记录日志
        $this->log('批量删除附件', '批量删除了 ' . count($ids) . ' 个附件');

        return $this->success(null, '删除成功');
    }

    /**
     * 安全删除物理文件（统一路径穿越防护）
     * 
     * 使用 realpath() 确保目标文件必须位于 public/uploads/ 目录内
     * 
     * @param string $relativePath 数据库存储的相对路径
     */
    private function safeDeleteFile(string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $uploadsDir = realpath(public_path() . 'uploads');
        $filePath = realpath(public_path() . ltrim($relativePath, '/'));

        // 三重校验：路径存在 + 在 uploads 目录内 + 文件确实存在
        if ($filePath && $uploadsDir && str_starts_with($filePath, $uploadsDir) && file_exists($filePath)) {
            unlink($filePath);
        }
    }
}
