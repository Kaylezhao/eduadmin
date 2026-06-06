<?php
/**
 * 留学国家CMS模型初始化脚本
 * 执行方式: php database/seeds/init_country_model.php
 * 
 * 说明：使用CMS模型构建器创建"留学国家"内容模型，
 *       包含国家基本信息、教育体系、签证信息、生活成本等
 */

use app\admin\model\CmsModel;
use app\admin\model\CmsChannel;

// 引入ThinkPHP框架
require __DIR__ . '/../../vendor/autoload.php';

$app = new \think\App(__DIR__ . '/../../');
$app->initialize();

echo "=== 开始初始化留学国家CMS模型 ===\n\n";

// 1. 创建"留学国家"内容模型
echo "[1/2] 创建留学国家内容模型...\n";

try {
    // 检查是否已存在
    $existing = CmsModel::where('slug', 'country')->find();
    if ($existing) {
        echo "✓ 留学国家模型已存在，跳过创建\n\n";
    } else {
        // 国家字段定义（JSON格式）
        $fields = [
            // 基础信息
            ['name' => 'name', 'label' => '国家名称', 'type' => 'text', 'required' => true, 'placeholder' => '如：美国、英国、澳大利亚'],
            ['name' => 'slug', 'label' => 'URL别名', 'type' => 'text', 'required' => true, 'placeholder' => '英文，如：usa、uk、australia'],
            ['name' => 'english_name', 'label' => '英文名称', 'type' => 'text', 'required' => false, 'placeholder' => '如：United States'],
            ['name' => 'flag_emoji', 'label' => '国旗', 'type' => 'text', 'required' => false, 'placeholder' => '国旗emoji，如：🇺🇸'],
            ['name' => 'cover_image', 'label' => '封面图', 'type' => 'image', 'required' => false],
            ['name' => 'banner_image', 'label' => 'Banner图', 'type' => 'image', 'required' => false],

            // 基本信息
            ['name' => 'capital', 'label' => '首都', 'type' => 'text', 'required' => false, 'placeholder' => '如：华盛顿'],
            ['name' => 'official_language', 'label' => '官方语言', 'type' => 'text', 'required' => false, 'placeholder' => '如：英语'],
            ['name' => 'currency', 'label' => '货币', 'type' => 'text', 'required' => false, 'placeholder' => '如：美元(USD)'],
            ['name' => 'timezone', 'label' => '时区', 'type' => 'text', 'required' => false, 'placeholder' => '如：UTC-5 ~ UTC-10'],
            ['name' => 'climate', 'label' => '气候', 'type' => 'text', 'required' => false, 'placeholder' => '简述气候特点'],
            ['name' => 'population', 'label' => '人口', 'type' => 'text', 'required' => false],

            // 留学信息
            ['name' => 'education_system', 'label' => '教育体系', 'type' => 'richtext', 'required' => false, 'placeholder' => '介绍该国教育体系特点'],
            ['name' => 'education_advantages', 'label' => '留学优势', 'type' => 'richtext', 'required' => false, 'placeholder' => '留学该国的核心优势'],
            ['name' => 'popular_majors', 'label' => '热门专业', 'type' => 'textarea', 'required' => false, 'placeholder' => '每行一个专业名称'],
            ['name' => 'top_schools', 'label' => '知名院校', 'type' => 'textarea', 'required' => false, 'placeholder' => '每行一个院校名称'],

            // 费用信息
            ['name' => 'tuition_range', 'label' => '学费范围(年)', 'type' => 'text', 'required' => false, 'placeholder' => '如：$20,000 - $50,000'],
            ['name' => 'living_cost', 'label' => '生活费(月)', 'type' => 'text', 'required' => false, 'placeholder' => '如：$800 - $1,500'],
            ['name' => 'total_budget', 'label' => '总预算(年)', 'type' => 'text', 'required' => false, 'placeholder' => '如：¥25万 - ¥45万'],
            ['name' => 'scholarship_info', 'label' => '奖学金信息', 'type' => 'richtext', 'required' => false],

            // 签证信息
            ['name' => 'visa_type', 'label' => '签证类型', 'type' => 'text', 'required' => false, 'placeholder' => '如：F1学生签证'],
            ['name' => 'visa_info', 'label' => '签证指南', 'type' => 'richtext', 'required' => false, 'placeholder' => '签证申请流程和注意事项'],
            ['name' => 'visa_success_rate', 'label' => '签证通过率', 'type' => 'text', 'required' => false, 'placeholder' => '如：95%'],
            ['name' => 'work_policy', 'label' => '打工政策', 'type' => 'richtext', 'required' => false, 'placeholder' => '留学期间和毕业后的工作政策'],

            // 生活信息
            ['name' => 'accommodation', 'label' => '住宿方式', 'type' => 'richtext', 'required' => false],
            ['name' => 'transportation', 'label' => '交通出行', 'type' => 'richtext', 'required' => false],
            ['name' => 'safety', 'label' => '安全情况', 'type' => 'richtext', 'required' => false],
            ['name' => 'culture_tips', 'label' => '文化贴士', 'type' => 'richtext', 'required' => false],

            // SEO & 展示
            ['name' => 'seo_keywords', 'label' => 'SEO关键词', 'type' => 'text', 'required' => false],
            ['name' => 'seo_description', 'label' => 'SEO描述', 'type' => 'textarea', 'required' => false],
            ['name' => 'is_hot', 'label' => '热门国家', 'type' => 'switch', 'required' => false, 'default' => 0],
            ['name' => 'is_recommend', 'label' => '推荐国家', 'type' => 'switch', 'required' => false, 'default' => 0],
            ['name' => 'sort', 'label' => '排序', 'type' => 'number', 'required' => false, 'default' => 0],
            ['name' => 'status', 'label' => '状态', 'type' => 'select', 'required' => true, 'default' => 1, 'options' => ['隐藏', '显示']],
        ];

        $model = CmsModel::create([
            'name'        => '留学国家模型',
            'slug'        => 'country',
            'description' => '管理留学国家信息，包含教育体系、签证指南、费用、生活信息等',
            'icon'        => 'globe',
            'fields'      => json_encode($fields, JSON_UNESCAPED_UNICODE),
            'status'      => 1,
            'sort'        => 20,
            'create_time' => date('Y-m-d H:i:s'),
            'update_time' => date('Y-m-d H:i:s'),
        ]);

        if ($model) {
            echo "✓ 留学国家模型创建成功 (ID: {$model->id})\n\n";
        } else {
            echo "✗ 留学国家模型创建失败\n\n";
        }
    }

    // 2. 创建"留学国家"栏目
    echo "[2/2] 创建留学国家栏目...\n";

    $channelExists = CmsChannel::where('slug', 'countries')->find();
    if ($channelExists) {
        echo "✓ 留学国家栏目已存在，跳过创建\n\n";
    } else {
        // 获取国家模型ID
        $countryModel = CmsModel::where('slug', 'country')->find();
        $modelId = $countryModel ? $countryModel->id : 0;

        $channel = CmsChannel::create([
            'name'            => '留学国家',
            'slug'            => 'countries',
            'parent_id'       => 0,
            'model_id'        => $modelId,
            'list_template'   => 'country/index',
            'detail_template' => 'country/detail',
            'page_size'       => 20,
            'seo_title'       => '留学国家_留学目的地推荐',
            'seo_keywords'    => '留学国家,留学目的地,海外留学,出国留学',
            'seo_description' => '为您提供全球热门留学国家的详细介绍，包括教育体系、签证指南、费用预算等信息',
            'status'          => 1,
            'sort'            => 20,
            'create_time'     => date('Y-m-d H:i:s'),
            'update_time'     => date('Y-m-d H:i:s'),
        ]);

        if ($channel) {
            echo "✓ 留学国家栏目创建成功 (ID: {$channel->id})\n\n";
        } else {
            echo "✗ 留学国家栏目创建失败\n\n";
        }
    }

    echo "=== 留学国家CMS模型初始化完成 ===\n\n";
    echo "下一步操作：\n";
    echo "1. 后台登录: http://your-domain/admin/login\n";
    echo "2. 进入: 内容管理 → 留学国家，开始添加国家数据\n";
    echo "3. 前台访问: http://your-domain/countries\n\n";
    echo "提示: 国家数据存储在 cms_content_country 表中\n";

} catch (\Exception $e) {
    echo "✗ 错误: " . $e->getMessage() . "\n";
    echo "文件: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
