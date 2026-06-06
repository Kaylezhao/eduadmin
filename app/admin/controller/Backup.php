<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\service\BackupService;

/**
 * 数据备份控制器
 * 
 * 业务逻辑已抽取到 BackupService，控制器仅负责请求参数接收和响应返回
 */
class Backup extends BaseController
{
    protected BackupService $backupService;

    public function initialize()
    {
        parent::initialize();
        $this->backupService = app(BackupService::class);
    }

    /**
     * 列表页面
     */
    public function index()
    {
        return view('backup/index');
    }

    /**
     * 备份列表数据 (API)
     */
    public function list()
    {
        $page = (int)$this->request->param('page', 1);
        $limit = (int)$this->request->param('limit', 10);

        $result = $this->backupService->listBackups($page, $limit);

        return $this->success($result);
    }

    /**
     * 创建备份
     */
    public function backup()
    {
        $tables = $this->request->post('tables', []);

        try {
            if (empty($tables)) {
                $result = $this->backupService->createBackup();
            } else {
                $result = $this->backupService->createBackupForTables($tables);
            }
        } catch (\Throwable $e) {
            return $this->error('备份失败: ' . $e->getMessage());
        }

        $this->log('创建备份', "创建了数据库备份: {$result['filename']}");

        return $this->success([
            'filename' => $result['filename'],
            'size'     => $this->formatBytes($result['size']),
        ], '备份成功');
    }

    /**
     * 下载备份
     */
    public function download($id)
    {
        $filename = $this->request->param('filename', '');

        try {
            $filepath = $this->backupService->safeBackupPath($filename);
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return download($filepath, $filename);
    }

    /**
     * 删除备份
     */
    public function delete($id)
    {
        $filename = $this->request->param('filename', '');

        try {
            $this->backupService->deleteBackup($filename);
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        $this->log('删除备份', "删除了数据库备份: {$filename}");

        return $this->success(null, '删除成功');
    }

    /**
     * 恢复备份
     */
    public function restore()
    {
        $filename = $this->request->post('filename', '');

        try {
            $executedCount = $this->backupService->restoreBackup($filename);
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage());
        } catch (\Exception $e) {
            $this->log('恢复备份失败', "恢复 {$filename} 时出错: " . $e->getMessage());
            return $this->error('恢复失败: ' . $e->getMessage());
        }

        $this->log('恢复备份', "恢复了数据库备份: {$filename}，共执行 {$executedCount} 条SQL语句");

        return $this->success(null, '恢复成功，共执行 ' . $executedCount . ' 条SQL');
    }

    /**
     * 获取数据表列表
     */
    public function tables()
    {
        return $this->success($this->backupService->listTables());
    }

    /**
     * 格式化字节
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $unitIndex = 0;
        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }
        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }
}
