<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\admin\model\Ad;
use app\admin\model\AdPosition;
use app\admin\model\SystemConfig;
use app\admin\model\Lead;

/**
 * 前台公共 API 控制器（无需认证）
 * 提供前台页面数据接口
 * 响应格式与管理后台统一：{code, message, data}
 */
class Api
{
    /**
     * 统一成功响应
     */
    private function success($data = [], string $message = '操作成功'): \think\Response
    {
        return json(['code' => 200, 'message' => $message, 'data' => $data]);
    }

    /**
     * 统一错误响应
     */
    private function error(string $message = '操作失败', int $code = 400): \think\Response
    {
        return json(['code' => $code, 'message' => $message, 'data' => null]);
    }

    /**
     * 获取导航栏目
     */
    public function navCategories()
    {
        $list = CmsChannel::getTree(0);
        return $this->success($list);
    }

    /**
     * 获取栏目列表（含子栏目）
     */
    public function categories()
    {
        $parentId = input('parent_id/d', 0);
        $list = CmsChannel::getTree($parentId);
        return $this->success($list);
    }

    /**
     * 获取内容列表（CMS）
     */
    public function contentList()
    {
        $channelId = input('channel_id/d', 0);
        $keyword   = input('keyword', '');
        $page      = input('page/d', 1);
        $limit     = input('limit/d', 10);

        $query = CmsContent::where('status', CmsContent::STATUS_PUBLISHED)
            ->whereNull('delete_time');

        if ($channelId) {
            $channelIds = CmsChannel::getChildIds($channelId);
            $query->whereIn('channel_id', $channelIds);
        }

        if ($keyword) {
            $query->where('title', 'like', '%' . $keyword . '%');
        }

        $list = $query->order('sort', 'asc')
            ->order('published_at', 'desc')
            ->order('id', 'desc')
            ->paginate([
                'list_rows' => $limit,
                'page'      => $page,
            ]);

        return $this->success([
            'list'  => $list->items(),
            'total' => $list->total(),
            'page'  => $list->currentPage(),
            'limit' => $list->listRows(),
        ]);
    }

    /**
     * 获取内容详情（CMS）
     */
    public function contentDetail($id)
    {
        $article = CmsContent::where('status', CmsContent::STATUS_PUBLISHED)
            ->whereNull('delete_time')
            ->find($id);
        if (!$article) {
            return $this->error('内容不存在', 404);
        }

        // 增加浏览量
        $article->inc('views')->save();
        $article->channel;

        return $this->success($article);
    }

    /**
     * 获取推荐内容（CMS）
     */
    public function recommendContent()
    {
        $limit = input('limit/d', 6);
        $list = CmsContent::where('status', CmsContent::STATUS_PUBLISHED)
            ->whereNull('delete_time')
            ->order('sort', 'asc')
            ->order('published_at', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();

        return $this->success($list);
    }

    /**
     * 获取热门内容（CMS）
     */
    public function hotContent()
    {
        $limit = input('limit/d', 10);
        $channelId = input('channel_id/d', 0);

        $query = CmsContent::where('status', CmsContent::STATUS_PUBLISHED)
            ->whereNull('delete_time');

        if ($channelId) {
            $channelIds = CmsChannel::getChildIds($channelId);
            $query->whereIn('channel_id', $channelIds);
        }

        $list = $query->order('views', 'desc')
            ->order('published_at', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();

        return $this->success($list);
    }

    /**
     * 获取广告列表
     */
    public function ads()
    {
        $positionCode = input('position', '');

        $query = Ad::where('status', 1)
            ->where('start_time', '<=', date('Y-m-d H:i:s'))
            ->where(function ($q) {
                $q->whereNull('end_time')
                  ->whereOr('end_time', '>=', date('Y-m-d H:i:s'));
            })
            ->order('sort', 'asc');

        if ($positionCode) {
            $position = AdPosition::where('code', $positionCode)->find();
            if ($position) {
                $query->where('position_id', $position->id);
            }
        }

        $list = $query->select()->toArray();
        return $this->success($list);
    }

    /**
     * 提交咨询表单（客户线索）
     */
    public function submitConsultation()
    {
        $data = request()->post();
        
        // 验证必填字段
        if (empty($data['name']) || empty($data['phone'])) {
            return $this->error('姓名和手机号为必填项');
        }
        
        // 验证手机号格式
        if (!preg_match('/^1[3-9]\d{9}$/', $data['phone'])) {
            return $this->error('手机号格式不正确');
        }
        
        // 防重复提交（同一手机号5分钟内只能提交1次）
        $recentLead = Lead::where('phone', $data['phone'])
            ->where('create_time', '>=', date('Y-m-d H:i:s', time() - 300))
            ->find();
        
        if ($recentLead) {
            return $this->error('请勿重复提交，我们会尽快联系您');
        }
        
        // 保存线索
        $lead = new Lead();
        $lead->name           = $data['name'];
        $lead->phone          = $data['phone'];
        $lead->email          = $data['email'] ?? '';
        $lead->wechat         = $data['wechat'] ?? '';
        $lead->target_country = !empty($data['target_country']) ? (int)$data['target_country'] : null;
        $lead->target_school  = !empty($data['target_school']) ? (int)$data['target_school'] : null;
        $lead->target_program = !empty($data['target_program']) ? (int)$data['target_program'] : null;
        $lead->education_level= $data['education_level'] ?? '';
        $lead->budget         = $data['budget'] ?? '';
        $lead->intake_time    = $data['intake_time'] ?? '';
        $lead->message        = $data['message'] ?? '';
        $lead->source         = $data['source'] ?? '官网';
        $lead->status         = Lead::STATUS_PENDING;
        
        if ($lead->save()) {
            return $this->success(['id' => $lead->id], '提交成功！我们会尽快联系您');
        }
        
        return $this->error('提交失败，请稍后重试');
    }

    /**
     * 获取系统配置
     */
    public function config()
    {
        $codes = input('codes', '');
        if ($codes) {
            $codeArr = explode(',', $codes);
            $data = [];
            foreach ($codeArr as $code) {
                $data[$code] = SystemConfig::getConfigValue(trim($code), '');
            }
        } else {
            $list = SystemConfig::column('value', 'code');
            $data = $list;
        }

        return $this->success($data);
    }
}
