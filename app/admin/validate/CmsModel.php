<?php
declare(strict_types=1);

namespace app\admin\validate;

use think\Validate;

/**
 * CMS模型验证器
 * 企业级数据校验 - 严格模式
 */
class CmsModel extends Validate
{
    protected $rule = [
        // 必填字段
        'name'      => 'require|max:50',
        'table_name' => 'require|regex:/^[a-z][a-z0-9_]*$/|max:50|unique:cms_model,table_name',
        
        // 可选字段校验
        'title'     => 'max:100',
        'subtitle'  => 'max:200',
        'status'    => 'in:0,1',
        'sort'      => 'integer|between:0,9999',
        'template_list' => 'max:100',
        'template_detail' => 'max:100',
        'description' => 'max:500',
    ];
    
    protected $message = [
        'name.require'        => '模型名称不能为空',
        'name.max'            => '模型名称长度不能超过50个字符',
        'table_name.require'  => '数据表名不能为空',
        'table_name.regex'    => '数据表名只能包含小写字母、数字和下划线，且必须以小写字母开头',
        'table_name.max'      => '数据表名长度不能超过50个字符',
        'table_name.unique'   => '数据表名已存在',
        'title.max'           => '模型标题长度不能超过100个字符',
        'subtitle.max'        => '模型副标题长度不能超过200个字符',
        'status.in'           => '状态值无效',
        'sort.integer'        => '排序值必须为整数',
        'sort.between'        => '排序值范围为0-9999',
        'template_list.max'   => '列表模板路径超长',
        'template_detail.max' => '详情模板路径超长',
        'description.max'     => '模型描述长度不能超过500个字符',
    ];
    
    /**
     * 创建场景
     */
    protected $scene = [
        'create' => ['name', 'table_name', 'title', 'status', 'sort'],
        'update' => ['name', 'table_name', 'title', 'status', 'sort'],
        'status' => ['status'],
    ];
}
