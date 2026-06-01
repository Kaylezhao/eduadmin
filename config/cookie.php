<?php
// +----------------------------------------------------------------------
// | Cookie设置
// +----------------------------------------------------------------------
return [
    // cookie 保存时间
    'expire'    => 0,
    // cookie 保存路径
    'path'      => '/',
    // cookie 有效域名
    'domain'    => '',
    //  cookie 启用安全传输（生产环境应设为 true，需 HTTPS）
    'secure'    => false,
    // httponly设置（默认 true，防 XSS）
    'httponly'  => true,
    // 是否使用 setcookie
    'setcookie' => true,
    // samesite 设置，支持 'strict' 'lax'（默认 Lax 防范 CSRF）
    'samesite'  => 'Lax',
];
