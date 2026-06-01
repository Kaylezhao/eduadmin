<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\CmsMedia;
use think\file\UploadedFile;

/**
 * CMS媒体库服务 — 安全上传 + 缩略图 + 使用统计
 */
class MediaService
{
    /** 允许的 MIME 类型 */
    protected array $allowedMimeTypes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    /** 允许的文件扩展名 */
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx'];

    /** 最大文件大小（10MB） */
    protected int $maxFileSize = 10485760;

    /** 缩略图尺寸 */
    protected array $thumbnailSizes = [
        'small'  => [200, 200],
        'medium' => [400, 400],
        'large'  => [800, 800],
    ];

    /**
     * 安全上传文件
     * @throws \RuntimeException
     */
    public function upload(UploadedFile $file, int $userId): array
    {
        // 1. 文件类型校验
        $mimeType = $file->getMime();
        if (!in_array($mimeType, $this->allowedMimeTypes)) {
            throw new \RuntimeException('不允许的文件类型: ' . $mimeType);
        }

        // 2. 扩展名校验
        $extension = strtolower($file->getOriginalExtension());
        if (!in_array($extension, $this->allowedExtensions)) {
            throw new \RuntimeException('不允许的文件扩展名: ' . $extension);
        }

        // 3. 大小校验
        if ($file->getSize() > $this->maxFileSize) {
            throw new \RuntimeException('文件大小超过限制(10MB)');
        }

        // 4. 图片重采样（防图片木马）
        if (strpos($mimeType, 'image/') === 0) {
            $this->resampleImage($file->getRealPath());
        }

        // 5. 生成安全文件名
        $saveName = md5(uniqid((string)time(), true)) . '.' . $extension;
        $saveDir  = 'uploads/' . date('Ym') . '/';
        $savePath = public_path() . $saveDir;

        if (!is_dir($savePath)) {
            mkdir($savePath, 0755, true);
        }

        $file->move($savePath, $saveName);
        $filepath = $saveDir . $saveName;

        // 6. 判断文件类型
        $filetype = $this->detectFileType($mimeType);

        // 7. 图片生成缩略图
        $thumbnails = [];
        $width = 0;
        $height = 0;
        if ($filetype === CmsMedia::TYPE_IMAGE) {
            [$width, $height] = getimagesize($savePath . $saveName);
            $thumbnails = $this->generateThumbnails($savePath . $saveName, $extension);
        }

        // 8. 入库
        $media = CmsMedia::create([
            'filename'   => $file->getOriginalName(),
            'filepath'   => $filepath,
            'filesize'   => $file->getSize(),
            'filetype'   => $filetype,
            'mimetype'   => $mimeType,
            'width'      => $width,
            'height'     => $height,
            'thumbnails' => $thumbnails ?: null,
            'created_by' => $userId,
        ]);

        return $media->toArray();
    }

    /**
     * 删除媒体文件
     */
    public function delete(int $id): bool
    {
        $media = CmsMedia::find($id);
        if (!$media) {
            throw new \RuntimeException('文件不存在');
        }

        // 删除物理文件
        $fullPath = public_path() . $media->filepath;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        // 删除缩略图
        $thumbnails = $media->thumbnails;
        if (is_array($thumbnails)) {
            foreach ($thumbnails as $thumb) {
                $thumbPath = public_path() . $thumb;
                if (file_exists($thumbPath)) {
                    unlink($thumbPath);
                }
            }
        }

        return $media->delete() > 0;
    }

    /**
     * 增加使用计数
     */
    public function incrementUsage(int $id): void
    {
        $media = CmsMedia::find($id);
        if ($media) {
            $media->usage_count = ($media->usage_count ?? 0) + 1;
            $media->last_used_at = date('Y-m-d H:i:s');
            $media->save();
        }
    }

    /**
     * 获取文件类型
     */
    protected function detectFileType(string $mimeType): string
    {
        if (strpos($mimeType, 'image/') === 0) return CmsMedia::TYPE_IMAGE;
        if (strpos($mimeType, 'video/') === 0) return CmsMedia::TYPE_VIDEO;
        if (strpos($mimeType, 'audio/') === 0) return CmsMedia::TYPE_AUDIO;
        return CmsMedia::TYPE_DOCUMENT;
    }

    /**
     * 重采样图片（破坏可能的木马嵌入）
     */
    protected function resampleImage(string $imagePath): void
    {
        $info = getimagesize($imagePath);
        if (!$info) {
            throw new \RuntimeException('无效的图片文件');
        }

        switch ($info['mime']) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($imagePath);
                imagejpeg($image, $imagePath, 90);
                break;
            case 'image/png':
                $image = imagecreatefrompng($imagePath);
                imagepng($image, $imagePath, 9);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($imagePath);
                imagegif($image, $imagePath);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($imagePath);
                imagewebp($image, $imagePath, 90);
                break;
            default:
                throw new \RuntimeException('不支持的图片格式');
        }

        if (isset($image)) {
            imagedestroy($image);
        }
    }

    /**
     * 生成缩略图
     */
    protected function generateThumbnails(string $sourcePath, string $extension): array
    {
        $info = getimagesize($sourcePath);
        if (!$info) return [];

        $thumbnails = [];
        $sourceWidth = $info[0];
        $sourceHeight = $info[1];

        foreach ($this->thumbnailSizes as $name => [$maxW, $maxH]) {
            // 只有原图比缩略图大时才生成
            if ($sourceWidth <= $maxW && $sourceHeight <= $maxH) continue;

            $ratio = min($maxW / $sourceWidth, $maxH / $sourceHeight);
            $newW = (int)($sourceWidth * $ratio);
            $newH = (int)($sourceHeight * $ratio);

            $thumb = imagecreatetruecolor($newW, $newH);

            switch ($info['mime']) {
                case 'image/jpeg':
                    $source = imagecreatefromjpeg($sourcePath);
                    break;
                case 'image/png':
                    $source = imagecreatefrompng($sourcePath);
                    imagealphablending($thumb, false);
                    imagesavealpha($thumb, true);
                    break;
                case 'image/gif':
                    $source = imagecreatefromgif($sourcePath);
                    break;
                case 'image/webp':
                    $source = imagecreatefromwebp($sourcePath);
                    break;
                default:
                    continue 2;
            }

            imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newW, $newH, $sourceWidth, $sourceHeight);

            $thumbPath = dirname($sourcePath) . '/' . $name . '_' . basename($sourcePath);
            $relativePath = dirname(str_replace(public_path(), '', $sourcePath)) . '/' . $name . '_' . basename($sourcePath);

            switch ($info['mime']) {
                case 'image/jpeg': imagejpeg($thumb, $thumbPath, 85); break;
                case 'image/png': imagepng($thumb, $thumbPath, 8); break;
                case 'image/gif': imagegif($thumb, $thumbPath); break;
                case 'image/webp': imagewebp($thumb, $thumbPath, 85); break;
            }

            imagedestroy($thumb);
            imagedestroy($source);

            $thumbnails[$name] = $relativePath;
        }

        return $thumbnails;
    }
}
