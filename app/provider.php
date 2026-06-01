<?php
use app\ExceptionHandle;
use app\Request;
use app\admin\service\AdminService;
use app\admin\service\AuthService;
use app\admin\service\BackupService;
use app\admin\service\CommentService;
use app\admin\service\DataScopeService;
use app\admin\service\PermissionService;

// 容器Provider定义文件
return [
    'think\Request'          => Request::class,
    'think\exception\Handle' => ExceptionHandle::class,
    // 业务服务绑定（容器单例，替代直接 new XxxService()）
    AdminService::class       => AdminService::class,
    AuthService::class        => AuthService::class,
    BackupService::class      => BackupService::class,
    CommentService::class     => CommentService::class,
    DataScopeService::class   => DataScopeService::class,
    PermissionService::class  => PermissionService::class,
];
