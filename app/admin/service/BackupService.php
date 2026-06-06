<?php
declare(strict_types=1);

namespace app\admin\service;

use think\facade\Db;

/**
 * 备份服务
 * 
 * 封装数据库备份/恢复的核心逻辑，供 Backup 控制器调用
 * 
 * 安全措施：
 * - 文件名白名单：backup_YYYYMMDD_HHMMSS.sql
 * - realpath() 路径穿越校验
 * - SQL 导出使用 Db::quote() 转义
 * - 恢复前自动创建快照
 */
class BackupService
{
    /** 备份文件名格式白名单 */
    public const FILENAME_PATTERN = '/^backup_\d{8}_\d{6}(?:_pre_restore)?\.sql$/';

    protected string $backupPath;

    public function __construct()
    {
        $this->backupPath = root_path() . 'backup' . DIRECTORY_SEPARATOR;
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * 安全解析备份文件路径
     * 
     * @param string $filename 文件名
     * @return string 安全的绝对路径
     * @throws \RuntimeException
     */
    public function safeBackupPath(string $filename): string
    {
        if (!preg_match(self::FILENAME_PATTERN, $filename)) {
            throw new \RuntimeException('非法文件名格式，仅允许 backup_YYYYMMDD_HHMMSS.sql');
        }

        $filepath = realpath($this->backupPath . $filename);
        $backupDir = realpath($this->backupPath);

        if (!$filepath) {
            throw new \RuntimeException('备份文件不存在');
        }
        if (!$backupDir || !str_starts_with($filepath, $backupDir)) {
            throw new \RuntimeException('路径越界访问被拒绝');
        }

        return $filepath;
    }

    /**
     * 获取备份目录路径
     */
    public function getBackupPath(): string
    {
        return $this->backupPath;
    }

    /**
     * 创建完整数据库备份
     * 
     * @param string|null $filename 自定义文件名，为 null 时自动生成
     * @return array ['filename' => ..., 'size' => ...]
     */
    public function createBackup(?string $filename = null): array
    {
        $filename = $filename ?? ('backup_' . date('Ymd_His') . '.sql');
        $filepath = $this->backupPath . $filename;

        $database = config('database.connections.mysql.database');
        $tables = Db::query('SHOW TABLES');
        $key = 'Tables_in_' . $database;
        $tableNames = array_column($tables, $key);

        $sql = $this->buildDumpSql($tableNames, $database);
        file_put_contents($filepath, $sql);

        return [
            'filename' => $filename,
            'size'     => filesize($filepath),
        ];
    }

    /**
     * 指定表创建备份
     * 
     * @param array $tables 表名数组
     * @return array
     */
    public function createBackupForTables(array $tables): array
    {
        $filename = 'backup_' . date('Ymd_His') . '.sql';
        $filepath = $this->backupPath . $filename;
        $database = config('database.connections.mysql.database');

        $sql = $this->buildDumpSql($tables, $database);
        file_put_contents($filepath, $sql);

        return [
            'filename' => $filename,
            'size'     => filesize($filepath),
        ];
    }

    /**
     * 恢复数据库备份
     * 
     * @param string $filename 备份文件名
     * @param bool   $createSnapshot 恢复前是否创建快照
     * @return int 执行的 SQL 语句数
     */
    public function restoreBackup(string $filename, bool $createSnapshot = true): int
    {
        $filepath = $this->safeBackupPath($filename);

        // 恢复前自动快照
        if ($createSnapshot) {
            try {
                $this->createBackup('backup_' . date('Ymd_His') . '_pre_restore.sql');
            } catch (\Throwable $e) {
                \think\facade\Log::warning('恢复前快照创建失败: ' . $e->getMessage());
            }
        }

        $sql = file_get_contents($filepath);
        $sql = str_replace("\r", "\n", $sql);
        $statements = explode(";\n", $sql);

        $executedCount = 0;
        foreach ($statements as $query) {
            $query = trim($query);
            if (!empty($query) && !str_starts_with($query, '--') && !str_starts_with($query, '/*')) {
                Db::execute($query);
                $executedCount++;
            }
        }

        return $executedCount;
    }

    /**
     * 删除备份文件
     * 
     * @param string $filename 文件名
     */
    public function deleteBackup(string $filename): void
    {
        $filepath = $this->safeBackupPath($filename);
        unlink($filepath);
    }

    /**
     * 获取备份文件列表
     * 
     * @param int $page  页码
     * @param int $limit 每页数量
     * @return array ['list' => ..., 'total' => ...]
     */
    public function listBackups(int $page = 1, int $limit = 10): array
    {
        $files = [];
        if (is_dir($this->backupPath)) {
            foreach (new \DirectoryIterator($this->backupPath) as $file) {
                if ($file->isFile() && $file->getExtension() === 'sql') {
                    $files[] = [
                        'id'         => md5($file->getFilename()),
                        'filename'   => $file->getFilename(),
                        'size'       => $this->formatBytes($file->getSize()),
                        'size_bytes' => $file->getSize(),
                        'create_time' => date('Y-m-d H:i:s', $file->getCTime()),
                    ];
                }
            }
        }

        usort($files, fn($a, $b) => strtotime($b['create_time']) - strtotime($a['create_time']));

        $total = count($files);
        $offset = ($page - 1) * $limit;

        return [
            'list'  => array_slice($files, $offset, $limit),
            'total' => $total,
            'page'  => $page,
            'limit' => $limit,
        ];
    }

    /**
     * 获取数据库表列表
     */
    public function listTables(): array
    {
        $tables = Db::query('SHOW TABLES');
        $database = config('database.connections.mysql.database');
        $key = 'Tables_in_' . $database;

        $list = [];
        foreach ($tables as $table) {
            $tableName = $table[$key];
            $info = Db::query("SHOW TABLE STATUS LIKE '{$tableName}'")[0] ?? [];
            $list[] = [
                'name'    => $tableName,
                'engine'  => $info['Engine'] ?? '',
                'rows'    => $info['Rows'] ?? 0,
                'size'    => $this->formatBytes(($info['Data_length'] ?? 0) + ($info['Index_length'] ?? 0)),
                'comment' => $info['Comment'] ?? '',
            ];
        }

        return $list;
    }

    /**
     * 构建 SQL Dump 内容
     */
    protected function buildDumpSql(array $tableNames, string $database): string
    {
        $sql = "-- EduAdmin Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: " . $database . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tableNames as $table) {
            $create = Db::query("SHOW CREATE TABLE `{$table}`");
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $create[0]['Create Table'] . ";\n\n";

            $rows = Db::table($table)->select();
            if (!empty($rows)) {
                foreach ($rows as $row) {
                    $columns = array_keys((array)$row);
                    $values = array_values((array)$row);
                    $columnStr = implode('`, `', $columns);
                    $quotedValues = array_map(function ($v) {
                        $quoted = Db::quote((string)$v);
                        return substr($quoted, 1, -1);
                    }, $values);
                    $valueStr = implode("', '", $quotedValues);
                    $sql .= "INSERT INTO `{$table}` (`{$columnStr}`) VALUES ('{$valueStr}');\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        return $sql;
    }

    /**
     * 格式化字节
     */
    protected function formatBytes(int $bytes): string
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