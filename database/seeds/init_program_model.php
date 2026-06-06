<?php
/**
 * 留学项目CMS模型初始化脚本
 * 执行方式: php database/seeds/init_program_model.php
 * 
 * 说明：使用CMS模型构建器创建"留学项目"内容模型，
 *       包含本科申请、硕士申请、博士申请、语言培训等服务
 */

use app\admin\model\CmsModel;
use app\admin\model\CmsChannel;

// 引入ThinkPHP框架
require __DIR__ . '/../../vendor/autoload.php';

$app = new \think\App(__DIR__ . '/../../');
$app->initialize();

echo "=== 开始初始化留学项目CMS模型 ===\n\n";

// 1. 创建"留学项目"内容模型
echo "[1/2] 创建留学项目内容模型...\n";

try {
    // 检查是否已存在
    $existing = CmsModel::where('slug', 'program')->find();
    if ($existing) {
        echo "✓ 留学项目模型已存在，跳过创建\n\n";
    } else {
        // 留学项目字段定义（JSON格式）
        $fields = [
            // 基础信息
            ['name' => 'name', 'label' => '项目名称', 'type' => 'text', 'required' => true, 'sort' => 1],
            ['name' => 'slug', 'label' => 'URL别名', 'type' => 'text', 'required' => true, 'sort' => 2, 'placeholder' => '英文小写，如：undergraduate-application'],
            ['name' => 'icon', 'label' => '项目图标', 'type' => 'image', 'sort' => 3, 'placeholder' => '建议使用SVG图标'],
            ['name' => 'cover', 'label' => '封面图片', 'type' => 'image', 'sort' => 4],
            
            // 项目分类
            ['name' => 'category', 'label' => '项目分类', 'type' => 'select', 'required' => true, 'sort' => 5, 'options' => ['本科申请', '硕士申请', '博士申请', '语言培训', '预科课程', '游学项目', '背景提升']],
            ['name' => 'degree_level', 'label' => '学位层次', 'type' => 'select', 'sort' => 6, 'options' => ['高中', '本科', '硕士', '博士', '博士后', '其他']],
            
            // 时间信息
            ['name' => 'duration', 'label' => '项目时长', 'type' => 'text', 'sort' => 7, 'placeholder' => '如：1-4年'],
            ['name' => 'intake_month', 'label' => '入学月份', 'type' => 'text', 'sort' => 8, 'placeholder' => '如：9月、2月'],
            ['name' => 'application_deadline', 'label' => '申请截止日期', 'type' => 'date', 'sort' => 9],
            
            // 费用信息
            ['name' => 'tuition', 'label' => '学费', 'type' => 'text', 'sort' => 10, 'placeholder' => '如：$25,000-$35,000/年'],
            ['name' => 'service_fee', 'label' => '服务费', 'type' => 'text', 'sort' => 11, 'placeholder' => '我们的服务费用'],
            ['name' => 'other_costs', 'label' => '其他费用', 'type' => 'textarea', 'sort' => 12, 'placeholder' => '住宿费、生活费、保险费等'],
            
            // 申请条件
            ['name' => 'academic_requirement', 'label' => '学术要求', 'type' => 'textarea', 'sort' => 13, 'placeholder' => 'GPA、学历背景等要求'],
            ['name' => 'language_requirement', 'label' => '语言要求', 'type' => 'textarea', 'sort' => 14, 'placeholder' => '雅思/托福成绩要求'],
            ['name' => 'other_requirements', 'label' => '其他要求', 'type' => 'textarea', 'sort' => 15, 'placeholder' => '推荐信、个人陈述、作品集等'],
            
            // 课程设置
            ['name' => 'curriculum', 'label' => '课程设置', 'type' => 'editor', 'sort' => 16],
            ['name' => 'courses', 'label' => '核心课程', 'type' => 'textarea', 'sort' => 17, 'placeholder' => '每行一个核心课程'],
            
            // 就业前景
            ['name' => 'career_prospects', 'label' => '就业前景', 'type' => 'textarea', 'sort' => 18],
            ['name' => 'salary_range', 'label' => '薪资范围', 'type' => 'text', 'sort' => 19, 'placeholder' => '如：$60,000-$80,000/年'],
            
            // 详细介绍
            ['name' => 'introduction', 'label' => '项目简介', 'type' => 'editor', 'sort' => 20],
            ['name' => 'features', 'label' => '项目特色', 'type' => 'textarea', 'sort' => 21, 'placeholder' => '每行一个特色'],
            ['name' => 'service_content', 'label' => '服务内容', 'type' => 'textarea', 'sort' => 22, 'placeholder' => '我们提供的具体服务'],
            
            // 合作院校
            ['name' => 'partner_schools', 'label' => '合作院校', 'type' => 'textarea', 'sort' => 23, 'placeholder' => '每行一个院校名称'],
            
            // 成功案例
            ['name' => 'success_cases', 'label' => '成功案例', 'type' => 'textarea', 'sort' => 24, 'placeholder' => '每行一个成功案例描述'],
            
            // 常见问题
            ['name' => 'faq', 'label' => '常见问题', 'type' => 'textarea', 'sort' => 25, 'placeholder' => 'Q: 问题\nA: 答案（多组用空行分隔）'],
            
            // 状态
            ['name' => 'is_recommend', 'label' => '推荐项目', 'type' => 'switch', 'sort' => 26],
            ['name' => 'is_hot', 'label' => '热门项目', 'type' => 'switch', 'sort' => 27],
            ['name' => 'sort', 'label' => '排序', 'type' => 'number', 'sort' => 28, 'default' => 100],
        ];
        
        // 列表显示字段
        $listFields = ['id', 'name', 'slug', 'category', 'degree_level', 'duration', 'is_recommend', 'is_hot', 'status', 'create_time'];
        
        $programModel = CmsModel::create([
            'name' => '留学项目模型',
            'slug' => 'program',
            'description' => '用于管理留学服务项目，包含本科/硕士/博士申请、语言培训、背景提升等服务',
            'fields' => $fields,
            'form_layout' => 'horizontal',
            'form_columns' => 2,
            'list_fields' => $listFields,
            'list_sort' => 'sort asc, id desc',
            'settings' => [
                'icon' => 'bi-book',
                'table_name' => 'cms_content_program',
                'has_category' => false,
                'has_tag' => true,
            ],
            'status' => 1,
            'is_system' => 0,
            'sort' => 20,
        ]);
        
        echo "✓ 留学项目模型创建成功 (ID: {$programModel->id})\n\n";
    }
} catch (\Exception $e) {
    echo "✗ 创建失败: {$e->getMessage()}\n";
    exit(1);
}

// 2. 创建"留学项目"栏目
echo "[2/2] 创建留学项目栏目...\n";

try {
    // 获取刚创建的模型
    $programModel = CmsModel::where('slug', 'program')->find();
    
    $existingChannel = CmsChannel::where('slug', 'programs')->find();
    if ($existingChannel) {
        echo "✓ 留学项目栏目已存在，跳过创建\n\n";
    } else {
        $channel = CmsChannel::create([
            'name' => '留学项目',
            'slug' => 'programs',
            'model_id' => $programModel->id,
            'parent_id' => 0,
            'description' => '展示各类留学服务项目，包括本科/硕士/博士申请、语言培训等',
            'template_list' => 'program/list',
            'template_detail' => 'program/detail',
            'seo_title' => '留学项目 - 本科/硕士/博士申请服务',
            'seo_keywords' => '留学,本科申请,硕士申请,博士申请,语言培训,留学服务',
            'seo_description' => '提供全面的留学服务项目，包括美国/英国/澳洲本科申请、硕士申请、博士申请、语言培训等',
            'status' => 1,
            'sort' => 20,
        ]);
        
        echo "✓ 留学项目栏目创建成功 (ID: {$channel->id})\n\n";
    }
} catch (\Exception $e) {
    echo "✗ 创建失败: {$e->getMessage()}\n";
    exit(1);
}

echo "=== 留学项目CMS模型初始化完成 ===\n\n";
echo "下一步操作：\n";
echo "1. 后台登录: http://your-domain/admin/login\n";
echo "2. 进入: 内容管理 → 留学项目，开始添加项目数据\n";
echo "3. 前台访问: http://your-domain/programs\n";
echo "\n提示: 项目数据存储在 cms_content_program 表中\n";
