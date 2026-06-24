<?php
use app\ExceptionHandle;
use app\Request;
use app\admin\service\AdminService;
use app\admin\service\AuthService;
use app\admin\service\BackupService;
use app\admin\service\CacheService;
use app\admin\service\CommentService;
use app\admin\service\ContentProcessorService;
use app\admin\service\ContentService;
use app\admin\service\DataScopeService;
use app\admin\service\HtmlGeneratorService;
use app\admin\service\MediaService;
use app\admin\service\ModelBuilderService;
use app\admin\service\PermissionService;
use app\admin\service\SitemapService;
use app\admin\service\TranslateService;

// 容器Provider定义文件
return [
    'think\Request'          => Request::class,
    'think\exception\Handle' => ExceptionHandle::class,
    // 业务服务绑定（容器单例，替代直接 new XxxService()）
    AdminService::class       => AdminService::class,
    AuthService::class        => AuthService::class,
    BackupService::class      => BackupService::class,
    CacheService::class       => CacheService::class,
    CommentService::class     => CommentService::class,
    ContentProcessorService::class => ContentProcessorService::class,
    ContentService::class     => ContentService::class,
    DataScopeService::class   => DataScopeService::class,
    HtmlGeneratorService::class => HtmlGeneratorService::class,
    MediaService::class       => MediaService::class,
    ModelBuilderService::class => ModelBuilderService::class,
    PermissionService::class  => PermissionService::class,
    SitemapService::class     => SitemapService::class,
    TranslateService::class   => TranslateService::class,
];
