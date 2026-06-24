<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * CMS内容验证器
 * 企业级数据校验 - 严格模式
 */
class CmsContent extends Validate
{
    protected $rule = [
        // 必填字段
        'title'      => 'require|max:200',
        'channel_id' => 'require|integer|gt:0',
        
        // 可选字段校验
        'slug'       => 'regex:/^[a-zA-Z0-9_-]+$/|max:100',
        'subtitle'   => 'max:200',
        'summary'    => 'max:500',
        'content'    => 'max:500000', // 500KB
        'status'     => 'in:0,1,2,3,4',
        'is_top'     => 'in:0,1',
        'is_recommend' => 'in:0,1',
        'is_hot'     => 'in:0,1',
        'sort'       => 'integer|between:0,9999',
        'click'      => 'integer|egt:0',
        'model_id'   => 'integer|gt:0',
        'tags'       => 'max:200',
        'seo_title'  => 'max:100',
        'seo_keywords' => 'max:200',
        'seo_description' => 'max:300',
    ];
    
    protected $message = [
        'title.require'      => '标题不能为空',
        'title.max'          => '标题长度不能超过200个字符',
        'channel_id.require' => '请选择栏目',
        'channel_id.integer' => '栏目ID格式错误',
        'channel_id.gt'      => '栏目ID无效',
        'slug.regex'         => 'URL别名只能包含字母、数字、下划线和连字符',
        'slug.max'           => 'URL别名长度不能超过100个字符',
        'subtitle.max'       => '副标题长度不能超过200个字符',
        'summary.max'        => '摘要长度不能超过500个字符',
        'content.max'        => '内容超长，请精简内容',
        'status.in'          => '状态值无效',
        'is_top.in'          => '置顶状态值无效',
        'is_recommend.in'    => '推荐状态值无效',
        'is_hot.in'          => '热门状态值无效',
        'sort.integer'       => '排序值必须为整数',
        'sort.between'       => '排序值范围为0-9999',
        'click.integer'      => '点击数必须为整数',
        'click.egt'          => '点击数不能为负数',
        'model_id.integer'   => '模型ID格式错误',
        'model_id.gt'        => '模型ID无效',
        'tags.max'           => '标签数量过多',
        'seo_title.max'      => 'SEO标题长度不能超过100个字符',
        'seo_keywords.max'   => 'SEO关键词长度不能超过200个字符',
        'seo_description.max' => 'SEO描述长度不能超过300个字符',
    ];
    
    /**
     * 创建场景
     */
    protected $scene = [
        'create' => ['title', 'channel_id', 'slug', 'subtitle', 'summary', 'content', 'status', 'model_id'],
        'update' => ['title', 'channel_id', 'slug', 'subtitle', 'summary', 'content', 'status', 'model_id'],
        'status' => ['status'],
        'sort'   => ['sort'],
    ];
    
    /**
     * 验证栏目是否存在（自定义规则）
     */
    public function checkChannelExists($value, $rule, $data = [])
    {
        if (empty($value)) {
            return true; // 由require规则处理
        }
        
        $channel = \app\admin\model\CmsChannel::find($value);
        if (!$channel) {
            return '所选栏目不存在';
        }
        
        if (!$channel->status) {
            return '所选栏目已禁用';
        }
        
        return true;
    }
}
