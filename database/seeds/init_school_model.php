<?php
/**
 * 院校库CMS模型初始化脚本
 * 执行方式: php database/seeds/init_school_model.php
 * 
 * 说明：使用CMS模型构建器创建"院校"内容模型，
 *       这样可以复用CMS的内容管理、栏目管理、前台展示等功能
 */

use app\admin\model\CmsModel;
use app\admin\model\CmsChannel;

// 引入ThinkPHP框架
require __DIR__ . '/../../vendor/autoload.php';

$app = new \think\App(__DIR__ . '/../../');
$app->initialize();

echo "=== 开始初始化院校库CMS模型 ===\n\n";

// 1. 创建"院校"内容模型
echo "[1/2] 创建院校内容模型...\n";

try {
    // 检查是否已存在
    $existing = CmsModel::where('slug', 'school')->find();
    if ($existing) {
        echo "✓ 院校模型已存在，跳过创建\n\n";
    } else {
        // 院校字段定义（JSON格式）
        $fields = [
            // 基础信息
            ['name' => 'name', 'label' => '院校名称', 'type' => 'text', 'required' => true, 'sort' => 1],
            ['name' => 'slug', 'label' => 'URL别名', 'type' => 'text', 'required' => true, 'sort' => 2, 'placeholder' => '英文小写，如：harvard-university'],
            ['name' => 'country_id', 'label' => '所在国家', 'type' => 'select', 'required' => true, 'sort' => 3, 'options_source' => 'country'],
            ['name' => 'city', 'label' => '所在城市', 'type' => 'text', 'sort' => 4],
            ['name' => 'logo', 'label' => '院校Logo', 'type' => 'image', 'sort' => 5],
            ['name' => 'cover', 'label' => '封面图片', 'type' => 'image', 'sort' => 6],
            
            // 排名信息
            ['name' => 'qs_ranking', 'label' => 'QS世界排名', 'type' => 'number', 'sort' => 7],
            ['name' => 'us_news_ranking', 'label' => 'US News排名', 'type' => 'number', 'sort' => 8],
            ['name' => 'times_ranking', 'label' => 'THE泰晤士排名', 'type' => 'number', 'sort' => 9],
            
            // 学术信息
            ['name' => 'established_year', 'label' => '建校年份', 'type' => 'number', 'sort' => 10],
            ['name' => 'student_faculty_ratio', 'label' => '师生比', 'type' => 'text', 'sort' => 11, 'placeholder' => '如：7:1'],
            ['name' => 'international_students', 'label' => '国际学生比例', 'type' => 'text', 'sort' => 12, 'placeholder' => '如：35%'],
            
            // 费用信息
            ['name' => 'tuition_range', 'label' => '学费范围', 'type' => 'text', 'sort' => 13, 'placeholder' => '如：$40,000-$60,000/年'],
            ['name' => 'living_cost', 'label' => '生活成本', 'type' => 'text', 'sort' => 14, 'placeholder' => '如：$1,500/月'],
            
            // 申请信息
            ['name' => 'application_deadline', 'label' => '申请截止日期', 'type' => 'date', 'sort' => 15],
            ['name' => 'admission_rate', 'label' => '录取率', 'type' => 'text', 'sort' => 16, 'placeholder' => '如：5%'],
            ['name' => 'language_requirement', 'label' => '语言要求', 'type' => 'textarea', 'sort' => 17, 'placeholder' => '如：雅思7.0或托福100'],
            
            // 详细介绍
            ['name' => 'introduction', 'label' => '院校简介', 'type' => 'editor', 'sort' => 18],
            ['name' => 'features', 'label' => '院校特色', 'type' => 'textarea', 'sort' => 19, 'placeholder' => '每行一个特色'],
            ['name' => 'accommodation', 'label' => '住宿信息', 'type' => 'textarea', 'sort' => 20],
            ['name' => 'popular_programs', 'label' => '热门专业', 'type' => 'textarea', 'sort' => 21, 'placeholder' => '每行一个专业'],
            
            // 联系信息
            ['name' => 'official_website', 'label' => '官方网站', 'type' => 'url', 'sort' => 22],
            ['name' => 'address', 'label' => '详细地址', 'type' => 'text', 'sort' => 23],
            ['name' => 'campus_area', 'label' => '校园面积', 'type' => 'text', 'sort' => 24, 'placeholder' => '如：146英亩'],
            
            // 状态
            ['name' => 'is_recommend', 'label' => '推荐院校', 'type' => 'switch', 'sort' => 25],
            ['name' => 'is_hot', 'label' => '热门院校', 'type' => 'switch', 'sort' => 26],
            ['name' => 'sort', 'label' => '排序', 'type' => 'number', 'sort' => 27, 'default' => 100],
        ];
        
        // 列表显示字段
        $listFields = ['id', 'name', 'slug', 'country_id', 'qs_ranking', 'is_recommend', 'is_hot', 'status', 'create_time'];
        
        $schoolModel = CmsModel::create([
            'name' => '院校模型',
            'slug' => 'school',
            'description' => '用于管理合作院校信息，包含院校基本信息、排名、学费、申请要求等',
            'fields' => $fields,
            'form_layout' => 'horizontal',
            'form_columns' => 2,
            'list_fields' => $listFields,
            'list_sort' => 'sort asc, id desc',
            'settings' => [
                'icon' => 'bi-building',
                'table_name' => 'cms_content_school',
                'has_category' => false,
                'has_tag' => true,
            ],
            'status' => 1,
            'is_system' => 0,
            'sort' => 10,
        ]);
        
        echo "✓ 院校模型创建成功 (ID: {$schoolModel->id})\n\n";
    }
} catch (\Exception $e) {
    echo "✗ 创建失败: {$e->getMessage()}\n";
    exit(1);
}

// 2. 创建"院校库"栏目
echo "[2/2] 创建院校库栏目...\n";

try {
    // 获取刚创建的模型
    $schoolModel = CmsModel::where('slug', 'school')->find();
    
    $existingChannel = CmsChannel::where('slug', 'schools')->find();
    if ($existingChannel) {
        echo "✓ 院校库栏目已存在，跳过创建\n\n";
    } else {
        $channel = CmsChannel::create([
            'name' => '院校库',
            'slug' => 'schools',
            'model_id' => $schoolModel->id,
            'parent_id' => 0,
            'description' => '展示所有合作院校信息',
            'template_list' => 'school/list',
            'template_detail' => 'school/detail',
            'seo_title' => '合作院校 - 留学咨询',
            'seo_keywords' => '留学,院校,大学,海外留学',
            'seo_description' => '浏览我们的合作院校库，包含QS排名前100的海外大学',
            'status' => 1,
            'sort' => 10,
        ]);
        
        echo "✓ 院校库栏目创建成功 (ID: {$channel->id})\n\n";
    }
} catch (\Exception $e) {
    echo " 创建失败: {$e->getMessage()}\n";
    exit(1);
}

echo "=== 院校库CMS模型初始化完成 ===\n\n";
echo "下一步操作：\n";
echo "1. 后台登录: http://your-domain/admin/login\n";
echo "2. 进入: 内容管理 → 院校库，开始添加院校数据\n";
echo "3. 前台访问: http://your-domain/schools\n";
echo "\n提示: 院校数据存储在 cms_content_school 表中\n";
