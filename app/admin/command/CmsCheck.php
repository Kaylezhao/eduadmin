<?php
declare(strict_types=1);

namespace app\admin\command;

use think\console\Command;
use think\console\Input;
use think\console\Output;
use think\facade\Db;

/**
 * CMS 系统诊断命令
 * 用法: php think cms:check [--table]
 */
class CmsCheck extends Command
{
    protected function configure()
    {
        $this->setName('cms:check')
             ->addOption('table', null, \think\console\input\Option::VALUE_NONE, '显示表结构详情')
             ->setDescription('CMS 系统诊断：检查表存在性、数据量和基本一致性');
    }

    protected function execute(Input $input, Output $output)
    {
        $output->writeln('<info>=== CMS 系统诊断 ===</info>');
        $output->writeln('');

        // 1. 核心表检查
        $coreTables = [
            'cms_channel'         => '栏目表',
            'cms_content'         => '内容表',
            'cms_model'           => '内容模型表',
            'cms_model_field'     => '模型字段表',
            'cms_content_version' => '内容版本表',
            'cms_model_version'   => '模型版本表',
            'cms_tag'             => '标签表',
            'cms_content_tag'     => '内容标签关联表',
            'cms_media'           => '媒体资源表',
        ];

        $output->writeln('<comment>[核心表状态]</comment>');
        $allExist = true;
        foreach ($coreTables as $table => $label) {
            $exists = $this->tableExists($table);
            $icon = $exists ? '<info>OK</info>' : '<error>MISSING</error>';
            $output->writeln("  $icon  $table ($label)");
            if (!$exists) {
                $allExist = false;
            }
        }
        $output->writeln('');

        if (!$allExist) {
            $output->writeln('<error>部分核心表缺失，请先执行数据库初始化: database/init.sql</error>');
            return;
        }

        // 2. 数据统计
        $output->writeln('<comment>[数据统计]</comment>');
        $stats = [
            'cms_channel'     => '栏目数',
            'cms_content'     => '内容总数',
            'cms_model'       => '模型数',
            'cms_model_field' => '字段数',
            'cms_tag'         => '标签数',
        ];
        foreach ($stats as $table => $label) {
            try {
                $count = Db::name($table)->count();
                $output->writeln("  $label: $count");
            } catch (\Exception $e) {
                $output->writeln("  <error>$label: 查询失败 - {$e->getMessage()}</error>");
            }
        }

        // 内容状态分布
        $output->writeln('');
        $output->writeln('<comment>[内容状态分布]</comment>');
        $statusMap = [0 => '草稿', 1 => '待审核', 2 => '已发布', 3 => '定时发布', -1 => '回收站'];
        foreach ($statusMap as $status => $label) {
            $count = Db::name('cms_content')->where('status', $status)->count();
            if ($count > 0) {
                $output->writeln("  $label ($status): $count");
            }
        }

        // 3. 一致性检查
        $output->writeln('');
        $output->writeln('<comment>[一致性检查]</comment>');

        // 孤儿内容（关联栏目不存在）
        $orphanContent = Db::name('cms_content')
            ->alias('c')
            ->leftJoin('cms_channel ch', 'c.channel_id = ch.id')
            ->whereNull('ch.id')
            ->where('c.channel_id', '>', 0)
            ->count();
        $icon = $orphanContent > 0 ? '<error>!</error>' : '<info>OK</info>';
        $output->writeln("  $icon  孤儿内容（栏目不存在）: $orphanContent 条");

        // 空模型（无字段定义）
        $emptyModels = Db::name('cms_model')
            ->alias('m')
            ->leftJoin('cms_model_field f', 'm.id = f.model_id')
            ->whereNull('f.id')
            ->group('m.id')
            ->count();
        $icon = $emptyModels > 0 ? '<comment>!</comment>' : '<info>OK</info>';
        $output->writeln("  $icon  空模型（无字段）: $emptyModels 个");

        // 4. 可选：表结构详情
        if ($input->getOption('table')) {
            $output->writeln('');
            $output->writeln('<comment>[cms_content 表结构]</comment>');
            $columns = Db::query('SHOW COLUMNS FROM cms_content');
            foreach ($columns as $col) {
                $output->writeln("  {$col['Field']} | {$col['Type']} | {$col['Null']} | {$col['Default']}");
            }
        }

        $output->writeln('');
        $output->writeln('<info>诊断完成</info>');
    }

    private function tableExists(string $table): bool
    {
        try {
            Db::query("SHOW TABLES LIKE '$table'");
            $result = Db::query("SELECT 1 FROM `$table` LIMIT 0");
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
