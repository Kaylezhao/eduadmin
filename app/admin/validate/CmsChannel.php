<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * CMS栏目验证器
 * 企业级数据校验 - 严格模式
 */
class CmsChannel extends Validate
{
    protected $rule = [
        // 必填字段
        'name'      => 'require|max:50',
        'slug'      => 'require|regex:/^[a-zA-Z0-9_-]+$/|max:50|unique:cms_channel,slug',
        
        // 可选字段校验
        'parent_id' => 'integer|egt:0',
        'model_id'  => 'integer|gt:0',
        'sort'      => 'integer|between:0,9999',
        'status'    => 'in:0,1',
        'is_list'   => 'in:0,1',
        'is_detail' => 'in:0,1',
        'list_rows' => 'integer|between:1,100',
        'template_list' => 'max:100',
        'template_detail' => 'max:100',
        'seo_title' => 'max:100',
        'seo_keywords' => 'max:200',
        'seo_description' => 'max:300',
        'content'   => 'max:50000', // 50KB
    ];
    
    protected $message = [
        'name.require'        => '栏目名称不能为空',
        'name.max'            => '栏目名称长度不能超过50个字符',
        'slug.require'        => 'URL别名不能为空',
        'slug.regex'          => 'URL别名只能包含字母、数字、下划线和连字符',
        'slug.max'            => 'URL别名长度不能超过50个字符',
        'slug.unique'         => 'URL别名已存在',
        'parent_id.integer'   => '父栏目ID格式错误',
        'parent_id.egt'       => '父栏目ID不能为负数',
        'model_id.integer'    => '模型ID格式错误',
        'model_id.gt'         => '模型ID无效',
        'sort.integer'        => '排序值必须为整数',
        'sort.between'        => '排序值范围为0-9999',
        'status.in'           => '状态值无效',
        'is_list.in'          => '列表页状态值无效',
        'is_detail.in'        => '详情页状态值无效',
        'list_rows.integer'   => '每页记录数必须为整数',
        'list_rows.between'   => '每页记录数范围为1-100',
        'template_list.max'   => '列表模板路径超长',
        'template_detail.max' => '详情模板路径超长',
        'seo_title.max'       => 'SEO标题长度不能超过100个字符',
        'seo_keywords.max'    => 'SEO关键词长度不能超过200个字符',
        'seo_description.max' => 'SEO描述长度不能超过300个字符',
        'content.max'         => '栏目内容超长',
    ];
    
    /**
     * 创建场景
     */
    protected $scene = [
        'create' => ['name', 'slug', 'parent_id', 'model_id', 'sort', 'status'],
        'update' => ['name', 'slug', 'parent_id', 'model_id', 'sort', 'status'],
        'status' => ['status'],
        'sort'   => ['sort'],
    ];
    
    /**
     * 验证父栏目不能是自身
     */
    public function checkParentNotSelf($value, $rule, $data = [])
    {
        if (empty($data['id'])) {
            return true; // 创建时不需要检查
        }
        
        if ($value == $data['id']) {
            return '父栏目不能是自身';
        }
        
        return true;
    }
    
    /**
     * 验证父栏目是否存在
     */
    public function checkParentExists($value, $rule, $data = [])
    {
        if (empty($value)) {
            return true; // 顶级栏目
        }
        
        $parent = \app\admin\model\CmsChannel::find($value);
        if (!$parent) {
            return '父栏目不存在';
        }
        
        return true;
    }
    
    /**
     * 验证模型是否存在
     */
    public function checkModelExists($value, $rule, $data = [])
    {
        if (empty($value)) {
            return true; // 未绑定模型
        }
        
        $model = \app\admin\model\CmsModel::find($value);
        if (!$model) {
            return '关联模型不存在';
        }
        
        if (!$model->status) {
            return '关联模型已禁用';
        }
        
        return true;
    }
}
