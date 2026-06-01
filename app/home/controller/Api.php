<?php
declare(strict_types=1);

namespace app\home\controller;

use app\admin\model\CmsContent;
use app\admin\model\CmsChannel;
use app\admin\model\Ad;
use app\admin\model\AdPosition;
use app\admin\model\SystemConfig;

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
