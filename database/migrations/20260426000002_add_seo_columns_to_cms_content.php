<?php
declare(strict_types=1);

use think\migration\Migrator;

/**
 * 为 cms_content 表添加 SEO 字段
 * 日期: 2026-04-26
 */
class AddSeoColumnsToCmsContent extends Migrator
{
    public function change(): void
    {
        $table = $this->table('cms_content');

        if (!$table->hasColumn('seo_title')) {
            $table->addColumn('seo_title', 'string', [
                'limit'   => 200,
                'default' => '',
                'comment' => 'SEO标题',
                'after'   => 'description',
            ]);
        }

        if (!$table->hasColumn('seo_keywords')) {
            $table->addColumn('seo_keywords', 'string', [
                'limit'   => 200,
                'default' => '',
                'comment' => 'SEO关键词',
                'after'   => 'seo_title',
            ]);
        }

        if (!$table->hasColumn('seo_description')) {
            $table->addColumn('seo_description', 'string', [
                'limit'   => 500,
                'default' => '',
                'comment' => 'SEO描述',
                'after'   => 'seo_keywords',
            ]);
        }

        $table->update();
    }
}
