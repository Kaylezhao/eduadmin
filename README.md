# EduAdmin 教育管理系统

基于 ThinkPHP 8.0 构建的通用教育/内容管理后台系统，采用多应用架构，集成了 RBAC 权限管理、内容模型构建器、多语言国际化等核心能力。

## 技术栈

| 层级 | 技术 |
|------|------|
| 后端框架 | ThinkPHP 8.0 + think-orm 3.0 |
| 运行环境 | PHP 8.0+ / MySQL 5.7+ |
| 前端框架 | Bootstrap 5.3.3 + Bootstrap Icons |
| 富文本编辑器 | WangEditor 5 |
| 认证方案 | JWT (httpOnly Cookie) + CSRF Token |
| 多语言 | 内置中/英/日/韩四语支持 |

## 控制台命令

| 命令 | 说明 |
|------|------|
| `php think cms:publish` | 自动发布定时内容（建议 cron 每 5 分钟执行） |
| `php think cms:check` | CMS 系统诊断（检查表存在性、数据量、一致性） |
| `php think cms:check --table` | 诊断并显示表结构详情 |
| `php think migrate:run` | 执行数据库迁移 |

## 目录结构

```
eduadmin/
├── app/
│   ├── admin/          # 后台管理应用（RBAC + CMS + 系统管理）
│   ├── home/           # 前台应用
│   └── common/         # 公共函数库
├── config/             # 全局配置
├── database/
│   ├── init.sql        # 核心 Schema（首次安装导入）
│   ├── migrations/     # ThinkPHP 数据库迁移
│   ├── migrate/        # 增量 SQL 迁移脚本
│   ├── seeds/          # 种子数据
│   └── archive/        # 已归档的历史迁移脚本
├── public/static/      # 静态资源（CSS/JS/上传文件）
├── route/              # 全局路由
└── view/               # 前台视图模板
```

## 功能模块

### 权限与组织

- **管理员管理** — 账户 CRUD、状态控制、角色分配
- **角色管理** — RBAC 角色定义、数据权限范围（全部/本部门/自定义/本人）
- **权限管理** — 菜单/按钮/接口三级权限树，前端 `data-permission` 属性自动控制按钮显隐
- **部门管理** — 无限层级部门树、负责人关联

### 内容管理

- **栏目管理** — 无限层级分类树、关联内容模型
- **内容模型** — 可视化字段构建器（文本/数字/编辑器/图片/日期等），动态生成数据表
- **文章管理** — 文章 CRUD、多栏目发布、草稿/发布状态
- **单页管理** — 独立页面（关于我们、联系方式等）
- **评论管理** — 评论审核、回复、状态控制
- **广告管理** — 广告位 + 广告内容，支持图片/链接类型

### 系统管理

- **系统配置** — 分组化配置管理（站点/上传/邮件/安全等）
- **操作日志** — 管理员操作审计、日志清理
- **数据库备份** — 在线备份/下载/还原
- **多语言管理** — 语言包在线编辑、快速翻译、导入导出
- **附件管理** — 上传文件管理、批量删除、图片预览
- **消息通知** — 站内通知推送、已读/未读状态

### 个人中心

- **账号设置** — 修改密码、登录日志
- **个人资料** — 昵称/头像/联系方式编辑

## 快速开始

### 环境要求

- PHP >= 8.0
- MySQL >= 5.7（建议 utf8mb4 字符集）
- Composer 2.x

### 安装步骤

```bash
# 1. 克隆项目并进入目录
cd /path/to/eduadmin

# 2. 安装依赖
composer install

# 3. 配置环境变量
cp .example.env .env
# 编辑 .env，填写数据库连接信息和 JWT 密钥
# JWT 密钥生成: php -r "echo bin2hex(random_bytes(32));"

# 4. 初始化数据库
# 4a. 创建数据库（utf8mb4 字符集）
#     CREATE DATABASE eduadmin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
# 4b. 导入核心 Schema
#     mysql -u root -p eduadmin < database/init.sql
# 4c. 执行增量迁移（可选，根据版本需要）
#     php think migrate:run

# 5. 启动开发服务器
php think run

# 6. 访问
# 后台：http://localhost:8000/admin
# 前台：http://localhost:8000/
```

### 默认账号

| 角色 | 用户名 | 密码 |
|------|--------|------|
| 超级管理员 | admin | admin123 |

> **安全提醒：** 默认账号仅用于本地开发环境。生产部署后请立即修改默认密码。
> JWT 密钥不能为空且不能少于 32 位，否则系统将拒绝启动。

## API 约定

所有接口返回统一 JSON 格式：

```json
{
  "code": 200,
  "message": "操作成功",
  "data": {}
}
```

| code | 含义 |
|------|------|
| 200 | 成功 |
| 400 | 参数错误 |
| 401 | 未登录/Token 过期 |
| 403 | 无权限 |
| 404 | 资源不存在 |
| 500 | 服务器错误 |

## 安全特性

- **JWT 认证** — Token 存储于 httpOnly Cookie，防止 XSS 窃取
- **CSRF 防护** — 状态变更请求需携带 CSRF Token（Double Submit Cookie）
- **RBAC 权限** — 控制器方法级权限校验，`data-permission` 前端按钮控制
- **操作审计** — 管理员关键操作自动记录日志
- **密码加密** — bcrypt 哈希存储
- **路径安全** — 备份/附件删除统一路径穿越防护
- **SSRF 防护** — 远程图片本地化时阻止内网 IP 访问
- **动态建表加固** — 表名/字段名正则白名单 + 保留字黑名单

## 开发规范

- 遵循 PSR-2 编码风格、PSR-4 自动加载
- 前端统一使用 `adminFetch()` 封装请求（自动处理 CSRF/401/403）
- 视图模板使用 ThinkPHP 模板引擎，后台采用 iframe 单页布局
- 业务逻辑优先放在 Service 层，控制器保持简洁

## 许可证

本项目基于 Apache-2.0 协议发布。ThinkPHP® 商标归上海顶想信息科技有限公司所有。

更多细节参阅 [LICENSE.txt](LICENSE.txt)
