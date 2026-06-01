<?php
declare(strict_types=1);

namespace app\admin\model;

use think\model\Pivot;

/**
 * CMS 内容-标签关联模型（中间表）
 */
class CmsPostTag extends Pivot
{
    protected $name = 'cms_post_tag';
    protected $autoWriteTimestamp = false;
}
