<?php
declare(strict_types=1);

namespace app\admin\model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * 客户线索模型
 */
class Lead extends Model
{
    use SoftDelete;

    protected $name = 'lead';
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = null;

    protected $autoWriteTimestamp = true;

    protected $type = [
        'id'                  => 'integer',
        'target_country'      => 'integer',
        'target_school'       => 'integer',
        'target_program'      => 'integer',
        'status'              => 'integer',
        'assign_to'           => 'integer',
        'follow_up_notes'     => 'json',
        'first_contact_time'  => 'datetime',
        'last_contact_time'   => 'datetime',
        'create_time'         => 'datetime',
        'update_time'         => 'datetime',
        'delete_time'         => 'datetime',
    ];

    // 状态常量
    const STATUS_PENDING   = 0; // 待跟进
    const STATUS_CONTACTED = 1; // 已联系
    const STATUS_SIGNED    = 2; // 已签约
    const STATUS_LOST      = 3; // 已流失

    /**
     * 获取状态文字
     */
    public function getStatusTextAttr($value, $data): string
    {
        $status = [
            self::STATUS_PENDING   => '待跟进',
            self::STATUS_CONTACTED => '已联系',
            self::STATUS_SIGNED    => '已签约',
            self::STATUS_LOST      => '已流失',
        ];
        return $status[$data['status']] ?? '未知';
    }

    /**
     * 获取状态颜色
     */
    public function getStatusColorAttr($value, $data): string
    {
        $colors = [
            self::STATUS_PENDING   => 'warning',
            self::STATUS_CONTACTED => 'info',
            self::STATUS_SIGNED    => 'success',
            self::STATUS_LOST      => 'danger',
        ];
        return $colors[$data['status']] ?? 'secondary';
    }

    /**
     * 关联目标国家
     */
    public function country()
    {
        return $this->belongsTo(CmsContent::class, 'target_country');
    }

    /**
     * 关联目标院校
     */
    public function school()
    {
        return $this->belongsTo(CmsContent::class, 'target_school');
    }

    /**
     * 关联目标项目
     */
    public function program()
    {
        return $this->belongsTo(CmsContent::class, 'target_program');
    }

    /**
     * 关联负责顾问
     */
    public function assignee()
    {
        return $this->belongsTo(Admin::class, 'assign_to');
    }

    /**
     * 添加跟进记录
     */
    public function addFollowUp(string $content, int $adminId): bool
    {
        $notes = $this->follow_up_notes ?: [];
        $notes[] = [
            'content'    => $content,
            'admin_id'   => $adminId,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $this->follow_up_notes = $notes;
        $this->last_contact_time = date('Y-m-d H:i:s');
        return $this->save();
    }
}
