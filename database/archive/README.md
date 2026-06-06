# database/archive/ - 已归档的历史迁移脚本

此目录包含已完成使命的一次性迁移/修复脚本，保留用于历史追溯，**新项目初始化不需要执行这些文件**。

## 标准初始化路径

1. 导入核心 Schema：`database/init.sql`
2. 执行数据库迁移：`php think migrate:run`
3. 执行种子数据（可选）：`database/seeds/InitData.php`

## 归档文件说明

| 文件 | 说明 |
|------|------|
| `run_migrate.php` | 早期迁移运行脚本（硬编码凭证，已废弃） |
| `_check_cms.php` | CMS 诊断脚本（已转为 `php think cms:check` 命令） |
| `_migrate_cms.php` | CMS 表字段补充脚本（一次性 ALTER TABLE） |
| `add_cms_builder_menu.sql` | 添加 CMS 构建器菜单权限 |
| `add_field_columns.sql` | 字段表增加列 |
| `add_token_version.sql` | 增加 token_version 字段 |
| `admin_role_relation.sql` | 管理员角色关联数据 |
| `cms_migration.sql` | CMS 表结构迁移 |
| `cms_tag.sql` | 标签表创建 |
| `create_content_models.php` | 内容模型创建脚本 |
| `data_scope.sql` | 数据权限范围配置 |
| `department.sql` | 部门表创建 |
| `fix_ad_menu.sql` | 广告菜单修复 |
| `fix_config_seed.sql` | 配置种子数据修复 |
| `fix_content_model_table.sql` | 内容模型表修复 |
| `fix_menu_structure.sql` | 菜单结构修复 |
| `fix_model_field_table.sql` | 模型字段表修复 |
| `fix_permission_data.sql` | 权限数据修复 |
| `migrate_cms_model.php` | CMS 模型迁移脚本 |
| `migrate_permission.sql` | 权限数据迁移 |
