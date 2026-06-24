<?php
// +----------------------------------------------------------------------
// | 应用设置
// +----------------------------------------------------------------------

return [
    // 应用地址
    'app_host'         => env('APP_HOST', ''),
    // 应用的命名空间
    'app_namespace'    => '',
    // 是否启用路由
    'with_route'       => true,
    // 默认应用
    'default_app'      => 'home',
    // 默认时区
    'default_timezone' => 'Asia/Shanghai',

    // 应用映射（自动多应用模式有效）
    'app_map'          => [],
    // 快速模式：找不到应用目录时，直接使用默认应用处理（关键！）
    // 开启后，/article /page 等路径不存在对应应用目录时，直接由 home 应用路由处理
    'app_express'      => true,
    // 域名绑定（自动多应用模式有效）
    'domain_bind'      => [],
    // 禁止URL访问的应用列表（自动多应用模式有效）
    'deny_app_list'    => [],

    // 异常页面的模板文件
    'exception_tmpl'   => app()->getThinkPath() . 'tpl/think_exception.tpl',

    // 错误显示信息,非调试模式有效
    'error_message'    => '页面错误！请稍后再试～',
    // 显示错误信息
    'show_error_msg'   => false,
    
    // JWT密钥 - 必须通过 .env 文件配置 JWT_SECRET，不提供任何默认值以确保安全
    // 生产环境强制要求：长度 >= 32 位的随机字符串，AuthService 构造函数会校验
    'jwt_secret'       => env('JWT_SECRET', ''),

    // ==================== CMS 配置 ====================
    // 默认分页大小
    'default_page_size' => env('CMS_DEFAULT_PAGE_SIZE', 12),
    
    // 日期时间格式
    'datetime_format'   => 'Y-m-d H:i:s',
    'date_format'       => 'Y-m-d',
    
    // HTML 静态生成配置
    'html_output_dir'   => 'html',
    'url_html_suffix'   => '.html',
];
