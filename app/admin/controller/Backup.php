<?php
declare(strict_types=1);

namespace app\admin\controller;

use think\facade\Db;
use think\facade\Filesystem;

/**
 * 数据备份控制器
 */
class Backup extends BaseController
{
    protected $backupPath;

    public function initialize()
    {
        parent::initialize();
        $this->backupPath = root_path() . 'backup' . DIRECTORY_SEPARATOR;
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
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

        $files = [];
        if (is_dir($this->backupPath)) {
            $iterator = new \DirectoryIterator($this->backupPath);
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'sql') {
                    $files[] = [
                        'id' => md5($file->getFilename()),
                        'filename' => $file->getFilename(),
                        'size' => $this->formatBytes($file->getSize()),
                        'size_bytes' => $file->getSize(),
                        'create_time' => date('Y-m-d H:i:s', $file->getCTime()),
                    ];
                }
            }
        }

        // 按时间倒序
        usort($files, function ($a, $b) {
            return strtotime($b['create_time']) - strtotime($a['create_time']);
        });

        $total = count($files);
        $offset = ($page - 1) * $limit;
        $list = array_slice($files, $offset, $limit);

        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ]);
    }

    /**
     * 创建备份
     */
    public function backup()
    {
        $tables = $this->request->post('tables', []);

        if (empty($tables)) {
            // 获取所有表
            $tables = Db::query('SHOW TABLES');
            $database = config('database.connections.mysql.database');
            $key = 'Tables_in_' . $database;
            $tables = array_column($tables, $key);
        }

        $filename = 'backup_' . date('Ymd_His') . '.sql';
        $filepath = $this->backupPath . $filename;

        $sql = "-- EduAdmin Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: " . config('database.connections.mysql.database') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            // 获取表结构
            $create = Db::query("SHOW CREATE TABLE `{$table}`");
            $sql .= "-- ----------------------------\n";
            $sql .= "-- Table structure for {$table}\n";
            $sql .= "-- ----------------------------\n";
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $create[0]['Create Table'] . ";\n\n";

            // 获取表数据
            $rows = Db::table($table)->select();
            if (!empty($rows)) {
                $sql .= "-- ----------------------------\n";
                $sql .= "-- Records of {$table}\n";
                $sql .= "-- ----------------------------\n";

                foreach ($rows as $row) {
                    $columns = array_keys((array)$row);
                    $values = array_values((array)$row);

                    $columnStr = implode('`, `', $columns);
                    $valueStr = implode("', '", array_map(function ($v) {
                        return addslashes($v);
                    }, $values));

                    $sql .= "INSERT INTO `{$table}` (`{$columnStr}`) VALUES ('{$valueStr}');\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        // 写入文件
        file_put_contents($filepath, $sql);

        // 记录日志
        $this->log('创建备份', "创建了数据库备份: {$filename}");

        return $this->success([
            'filename' => $filename,
            'size' => $this->formatBytes(filesize($filepath)),
        ], '备份成功');
    }

    /**
     * 下载备份
     */
    public function download($id)
    {
        $filename = $this->request->param('filename', '');
        $filepath = $this->backupPath . $filename;

        if (!file_exists($filepath)) {
            return $this->error('备份文件不存在');
        }

        return download($filepath, $filename);
    }

    /**
     * 删除备份
     */
    public function delete($id)
    {
        $filename = $this->request->param('filename', '');
        $filepath = $this->backupPath . $filename;

        if (!file_exists($filepath)) {
            return $this->error('备份文件不存在');
        }

        unlink($filepath);

        // 记录日志
        $this->log('删除备份', "删除了数据库备份: {$filename}");

        return $this->success(null, '删除成功');
    }

    /**
     * 恢复备份
     */
    public function restore()
    {
        $filename = $this->request->post('filename', '');
        $filepath = $this->backupPath . $filename;

        if (!file_exists($filepath)) {
            return $this->error('备份文件不存在');
        }

        $sql = file_get_contents($filepath);
        $sql = str_replace("\r", "\n", $sql);
        $sql = explode(";\n", $sql);

        foreach ($sql as $query) {
            $query = trim($query);
            if (!empty($query) && !str_starts_with($query, '--') && !str_starts_with($query, '/*')) {
                try {
                    Db::execute($query);
                } catch (\Exception $e) {
                    return $this->error('恢复失败: ' . $e->getMessage());
                }
            }
        }

        // 记录日志
        $this->log('恢复备份', "恢复了数据库备份: {$filename}");

        return $this->success(null, '恢复成功');
    }

    /**
     * 获取数据表列表
     */
    public function tables()
    {
        $tables = Db::query('SHOW TABLES');
        $database = config('database.connections.mysql.database');
        $key = 'Tables_in_' . $database;

        $list = [];
        foreach ($tables as $table) {
            $tableName = $table[$key];
            $info = Db::query("SHOW TABLE STATUS LIKE '{$tableName}'")[0] ?? [];
            $list[] = [
                'name' => $tableName,
                'engine' => $info['Engine'] ?? '',
                'rows' => $info['Rows'] ?? 0,
                'size' => $this->formatBytes(($info['Data_length'] ?? 0) + ($info['Index_length'] ?? 0)),
                'comment' => $info['Comment'] ?? '',
            ];
        }

        return $this->success($list);
    }

    /**
     * 格式化字节
     */
    private function formatBytes($bytes)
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
