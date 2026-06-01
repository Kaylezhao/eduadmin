<?php

use think\migration\Seeder;

class InitData extends Seeder
{
    public function run()
    {
        $data = [];
        
        // 初始化管理员
        $data['admin'] = [
            [
                'id' => 1,
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'nickname' => '超级管理员',
                'avatar' => '',
                'email' => 'admin@example.com',
                'phone' => '',
                'status' => 1,
                'login_count' => 0,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->table('admin')->insert($data['admin'])->save();

        // 初始化角色
        $data['admin_role'] = [
            [
                'id' => 1,
                'name' => '超级管理员',
                'code' => 'super_admin',
                'description' => '拥有所有权限',
                'status' => 1,
                'sort' => 0,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 2,
                'name' => '编辑',
                'code' => 'editor',
                'description' => '内容编辑人员',
                'status' => 1,
                'sort' => 1,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 3,
                'name' => '审核员',
                'code' => 'auditor',
                'description' => '内容审核人员',
                'status' => 1,
                'sort' => 2,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->table('admin_role')->insert($data['admin_role'])->save();

        // 管理员角色关联
        $this->table('admin_role_relation')->insert([
            ['admin_id' => 1, 'role_id' => 1]
        ])->save();

        // 初始化权限菜单
        $data['admin_permission'] = [
            // 仪表盘
            ['id' => 1, 'parent_id' => 0, 'name' => '仪表盘', 'code' => 'dashboard', 'type' => 1, 'path' => '/dashboard', 'component' => 'Dashboard', 'icon' => 'dashboard', 'sort' => 1, 'status' => 1],
            
            // 内容管理
            ['id' => 10, 'parent_id' => 0, 'name' => '内容管理', 'code' => 'content', 'type' => 1, 'path' => '/content', 'component' => '', 'icon' => 'file-text', 'sort' => 10, 'status' => 1],
            ['id' => 11, 'parent_id' => 10, 'name' => '栏目管理', 'code' => 'content.category', 'type' => 1, 'path' => '/content/category', 'component' => 'content/Category', 'icon' => '', 'sort' => 1, 'status' => 1],
            ['id' => 12, 'parent_id' => 10, 'name' => '文章管理', 'code' => 'content.article', 'type' => 1, 'path' => '/content/article', 'component' => 'content/Article', 'icon' => '', 'sort' => 2, 'status' => 1],
            ['id' => 13, 'parent_id' => 10, 'name' => '单页管理', 'code' => 'content.page', 'type' => 1, 'path' => '/content/page', 'component' => 'content/Page', 'icon' => '', 'sort' => 3, 'status' => 1],
            ['id' => 14, 'parent_id' => 10, 'name' => '模型管理', 'code' => 'content.model', 'type' => 1, 'path' => '/content/model', 'component' => 'content/Model', 'icon' => '', 'sort' => 4, 'status' => 1],
            
            // 媒体管理
            ['id' => 20, 'parent_id' => 0, 'name' => '媒体管理', 'code' => 'media', 'type' => 1, 'path' => '/media', 'component' => '', 'icon' => 'image', 'sort' => 20, 'status' => 1],
            ['id' => 21, 'parent_id' => 20, 'name' => '附件管理', 'code' => 'media.attachment', 'type' => 1, 'path' => '/media/attachment', 'component' => 'media/Attachment', 'icon' => '', 'sort' => 1, 'status' => 1],
            
            // 广告管理
            ['id' => 30, 'parent_id' => 0, 'name' => '广告管理', 'code' => 'ad', 'type' => 1, 'path' => '/ad', 'component' => '', 'icon' => 'flag', 'sort' => 30, 'status' => 1],
            ['id' => 31, 'parent_id' => 30, 'name' => '广告位', 'code' => 'ad.position', 'type' => 1, 'path' => '/ad/position', 'component' => 'ad/Position', 'icon' => '', 'sort' => 1, 'status' => 1],
            ['id' => 32, 'parent_id' => 30, 'name' => '广告列表', 'code' => 'ad.list', 'type' => 1, 'path' => '/ad/list', 'component' => 'ad/Ad', 'icon' => '', 'sort' => 2, 'status' => 1],
            
            // 互动管理
            ['id' => 40, 'parent_id' => 0, 'name' => '互动管理', 'code' => 'interaction', 'type' => 1, 'path' => '/interaction', 'component' => '', 'icon' => 'message-circle', 'sort' => 40, 'status' => 1],
            ['id' => 41, 'parent_id' => 40, 'name' => '评论管理', 'code' => 'interaction.comment', 'type' => 1, 'path' => '/interaction/comment', 'component' => 'interaction/Comment', 'icon' => '', 'sort' => 1, 'status' => 1],
            ['id' => 42, 'parent_id' => 40, 'name' => '留言管理', 'code' => 'interaction.message', 'type' => 1, 'path' => '/interaction/message', 'component' => 'interaction/Message', 'icon' => '', 'sort' => 2, 'status' => 1],
            
            // 系统管理
            ['id' => 50, 'parent_id' => 0, 'name' => '系统管理', 'code' => 'system', 'type' => 1, 'path' => '/system', 'component' => '', 'icon' => 'settings', 'sort' => 50, 'status' => 1],
            ['id' => 51, 'parent_id' => 50, 'name' => '管理员', 'code' => 'system.admin', 'type' => 1, 'path' => '/system/admin', 'component' => 'system/Admin', 'icon' => '', 'sort' => 1, 'status' => 1],
            ['id' => 52, 'parent_id' => 50, 'name' => '角色管理', 'code' => 'system.role', 'type' => 1, 'path' => '/system/role', 'component' => 'system/Role', 'icon' => '', 'sort' => 2, 'status' => 1],
            ['id' => 53, 'parent_id' => 50, 'name' => '权限管理', 'code' => 'system.permission', 'type' => 1, 'path' => '/system/permission', 'component' => 'system/Permission', 'icon' => '', 'sort' => 3, 'status' => 1],
            ['id' => 54, 'parent_id' => 50, 'name' => '系统设置', 'code' => 'system.config', 'type' => 1, 'path' => '/system/config', 'component' => 'system/Config', 'icon' => '', 'sort' => 4, 'status' => 1],
            ['id' => 55, 'parent_id' => 50, 'name' => '操作日志', 'code' => 'system.log', 'type' => 1, 'path' => '/system/log', 'component' => 'system/Log', 'icon' => '', 'sort' => 5, 'status' => 1],
            ['id' => 56, 'parent_id' => 50, 'name' => '数据备份', 'code' => 'system.backup', 'type' => 1, 'path' => '/system/backup', 'component' => 'system/Backup', 'icon' => '', 'sort' => 6, 'status' => 1],
            ['id' => 57, 'parent_id' => 50, 'name' => '多语言', 'code' => 'system.language', 'type' => 1, 'path' => '/system/language', 'component' => 'system/Language', 'icon' => '', 'sort' => 7, 'status' => 1],
        ];
        
        foreach ($data['admin_permission'] as &$item) {
            $item['create_time'] = date('Y-m-d H:i:s');
            $item['update_time'] = date('Y-m-d H:i:s');
        }
        $this->table('admin_permission')->insert($data['admin_permission'])->save();

        // 超级管理员拥有所有权限
        $rolePermissions = [];
        foreach ($data['admin_permission'] as $perm) {
            $rolePermissions[] = ['role_id' => 1, 'permission_id' => $perm['id']];
        }
        $this->table('role_permission_relation')->insert($rolePermissions)->save();

        // 初始化系统配置
        $data['system_config'] = [
            ['group' => 'base', 'name' => '网站名称', 'code' => 'site_name', 'type' => 'text', 'value' => 'EduAdmin教务管理系统', 'sort' => 1],
            ['group' => 'base', 'name' => '网站Logo', 'code' => 'site_logo', 'type' => 'image', 'value' => '', 'sort' => 2],
            ['group' => 'base', 'name' => '网站图标', 'code' => 'site_favicon', 'type' => 'image', 'value' => '', 'sort' => 3],
            ['group' => 'base', 'name' => '网站版权', 'code' => 'site_copyright', 'type' => 'text', 'value' => '© 2026 EduAdmin All Rights Reserved', 'sort' => 4],
            ['group' => 'base', 'name' => '备案号', 'code' => 'site_icp', 'type' => 'text', 'value' => '', 'sort' => 5],
            ['group' => 'base', 'name' => 'SEO标题', 'code' => 'seo_title', 'type' => 'text', 'value' => 'EduAdmin - 专业教育管理系统', 'sort' => 6],
            ['group' => 'base', 'name' => 'SEO关键词', 'code' => 'seo_keywords', 'type' => 'textarea', 'value' => 'CMS,内容管理系统,ThinkPHP', 'sort' => 7],
            ['group' => 'base', 'name' => 'SEO描述', 'code' => 'seo_description', 'type' => 'textarea', 'value' => 'EduAdmin是基于ThinkPHP 8开发的教育管理系统', 'sort' => 8],
            ['group' => 'upload', 'name' => '允许上传类型', 'code' => 'upload_type', 'type' => 'textarea', 'value' => 'jpg,png,gif,jpeg,webp,mp4,mp3,doc,docx,xls,xlsx,pdf,zip,rar', 'sort' => 1],
            ['group' => 'upload', 'name' => '最大上传大小', 'code' => 'upload_size', 'type' => 'text', 'value' => '10485760', 'sort' => 2, 'remark' => '单位：字节，默认10MB'],
            ['group' => 'upload', 'name' => '图片压缩', 'code' => 'upload_compress', 'type' => 'radio', 'value' => '1', 'options' => '[{"label":"开启","value":"1"},{"label":"关闭","value":"0"}]', 'sort' => 3],
        ];
        
        foreach ($data['system_config'] as &$item) {
            $item['create_time'] = date('Y-m-d H:i:s');
            $item['update_time'] = date('Y-m-d H:i:s');
        }
        $this->table('system_config')->insert($data['system_config'])->save();

        // 初始化语言
        $data['language'] = [
            ['id' => 1, 'name' => '简体中文', 'code' => 'zh-cn', 'icon' => '', 'sort' => 1, 'is_default' => 1, 'status' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
            ['id' => 2, 'name' => 'English', 'code' => 'en', 'icon' => '', 'sort' => 2, 'is_default' => 0, 'status' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
        ];
        $this->table('language')->insert($data['language'])->save();

        // 初始化内容模型
        $data['content_model'] = [
            ['id' => 1, 'name' => '文章模型', 'table_name' => 'article', 'description' => '普通文章模型', 'sort' => 1, 'status' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
            ['id' => 2, 'name' => '产品模型', 'table_name' => 'product', 'description' => '产品展示模型', 'sort' => 2, 'status' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
        ];
        $this->table('content_model')->insert($data['content_model'])->save();

        // 初始化栏目
        $data['category'] = [
            ['id' => 1, 'parent_id' => 0, 'name' => '新闻中心', 'en_name' => 'news', 'type' => 1, 'model_id' => 1, 'sort' => 1, 'status' => 1, 'is_nav' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
            ['id' => 2, 'parent_id' => 1, 'name' => '公司新闻', 'en_name' => 'company-news', 'type' => 1, 'model_id' => 1, 'sort' => 1, 'status' => 1, 'is_nav' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
            ['id' => 3, 'parent_id' => 1, 'name' => '行业动态', 'en_name' => 'industry', 'type' => 1, 'model_id' => 1, 'sort' => 2, 'status' => 1, 'is_nav' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
            ['id' => 4, 'parent_id' => 0, 'name' => '关于我们', 'en_name' => 'about', 'type' => 2, 'model_id' => 0, 'sort' => 2, 'status' => 1, 'is_nav' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
            ['id' => 5, 'parent_id' => 0, 'name' => '产品中心', 'en_name' => 'products', 'type' => 1, 'model_id' => 2, 'sort' => 3, 'status' => 1, 'is_nav' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
        ];
        $this->table('category')->insert($data['category'])->save();

        // 初始化广告位
        $data['ad_position'] = [
            ['id' => 1, 'name' => '首页轮播', 'code' => 'home_banner', 'description' => '首页顶部轮播广告', 'width' => 1920, 'height' => 600, 'status' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
            ['id' => 2, 'name' => '侧边栏广告', 'code' => 'sidebar_ad', 'description' => '侧边栏广告位', 'width' => 300, 'height' => 250, 'status' => 1, 'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s')],
        ];
        $this->table('ad_position')->insert($data['ad_position'])->save();
    }
}
