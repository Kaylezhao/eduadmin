<?php
declare(strict_types=1);

namespace app\admin\command;

use think\console\Command;
use think\console\Input;
use think\console\Output;
use think\facade\Db;

/**
 * CMS定时发布命令
 * 用法: php think cms:publish
 * Cron: every 5 minutes: cd /path && php think cms:publish
 */
class CmsPublish extends Command
{
    protected function configure()
    {
        $this->setName('cms:publish')
             ->setDescription('自动发布定时内容（将状态3已到期内容改为状态2已发布）');
    }

    protected function execute(Input $input, Output $output)
    {
        // 查找需要发布的定时内容
        $contents = Db::name('cms_content')
            ->where('status', 3)  // STATUS_SCHEDULED
            ->where('published_at', '<=', date('Y-m-d H:i:s'))
            ->select()
            ->toArray();

        if (empty($contents)) {
            $output->writeln('<info>没有需要发布的定时内容</info>');
            return;
        }

        $publishedCount = 0;
        foreach ($contents as $content) {
            Db::name('cms_content')
                ->where('id', $content['id'])
                ->update([
                    'status'       => 2,  // STATUS_PUBLISHED
                    'update_time'  => date('Y-m-d H:i:s'),
                    'published_at' => date('Y-m-d H:i:s'),
                ]);

            // 追加审核日志
            $this->appendAutoLog($content['id']);

            $publishedCount++;
        }

        $output->writeln("<info>已发布 {$publishedCount} 条定时内容</info>");

        // 同时处理过期内容（已过期但仍在已发布状态，改为草稿）
        $expiredContents = Db::name('cms_content')
            ->where('status', 2)
            ->where('expired_at', '<=', date('Y-m-d H:i:s'))
            ->where('expired_at', '<>', null)
            ->select()
            ->toArray();

        if (!empty($expiredContents)) {
            $expiredCount = 0;
            foreach ($expiredContents as $content) {
                Db::name('cms_content')
                    ->where('id', $content['id'])
                    ->update([
                        'status'      => 0,  // STATUS_DRAFT
                        'update_time' => date('Y-m-d H:i:s'),
                    ]);
                $this->appendAutoLog($content['id'], 'auto_unpublish', '自动过期下线');
                $expiredCount++;
            }
            $output->writeln("<comment>已过期下线 {$expiredCount} 条内容</comment>");
        }
    }

    /**
     * 追加系统自动操作日志
     */
    protected function appendAutoLog(int $contentId, string $action = 'auto_publish', string $comment = '定时发布'): void
    {
        $content = Db::name('cms_content')->find($contentId);
        if (!$content) {
            return;
        }

        $auditLog = json_decode($content['audit_log'] ?? '[]', true) ?: [];
        $auditLog[] = [
            'time'    => date('Y-m-d H:i:s'),
            'user_id' => 0,
            'action'  => $action,
            'comment' => $comment,
        ];

        Db::name('cms_content')
            ->where('id', $contentId)
            ->update(['audit_log' => json_encode($auditLog, JSON_UNESCAPED_UNICODE)]);
    }
}
