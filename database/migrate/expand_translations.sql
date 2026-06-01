-- EduAdmin 多语言扩展翻译
-- 为英文添加更多翻译条目

-- ============ 通用模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'common', 'save', 'Save'),
('en', 'admin', 'common', 'cancel', 'Cancel'),
('en', 'admin', 'common', 'delete', 'Delete'),
('en', 'admin', 'common', 'edit', 'Edit'),
('en', 'admin', 'common', 'add', 'Add'),
('en', 'admin', 'common', 'search', 'Search'),
('en', 'admin', 'common', 'reset', 'Reset'),
('en', 'admin', 'common', 'submit', 'Submit'),
('en', 'admin', 'common', 'confirm', 'Confirm'),
('en', 'admin', 'common', 'success', 'Success'),
('en', 'admin', 'common', 'error', 'Error'),
('en', 'admin', 'common', 'warning', 'Warning'),
('en', 'admin', 'common', 'info', 'Information'),
('en', 'admin', 'common', 'loading', 'Loading...'),
('en', 'admin', 'common', 'no_data', 'No Data'),
('en', 'admin', 'common', 'confirm_delete', 'Are you sure to delete this item?'),
('en', 'admin', 'common', 'operate', 'Operation'),
('en', 'admin', 'common', 'status', 'Status'),
('en', 'admin', 'common', 'enabled', 'Enabled'),
('en', 'admin', 'common', 'disabled', 'Disabled'),
('en', 'admin', 'common', 'create_time', 'Created At'),
('en', 'admin', 'common', 'update_time', 'Updated At'),
('en', 'admin', 'common', 'actions', 'Actions'),
('en', 'admin', 'common', 'batch_operate', 'Batch Operation'),
('en', 'admin', 'common', 'select_all', 'Select All'),
('en', 'admin', 'common', 'export', 'Export'),
('en', 'admin', 'common', 'import', 'Import'),
('en', 'admin', 'common', 'refresh', 'Refresh'),
('en', 'admin', 'common', 'collapse', 'Collapse'),
('en', 'admin', 'common', 'expand', 'Expand'),
('en', 'admin', 'common', 'view_detail', 'View Details'),
('en', 'admin', 'common', 'copy', 'Copy'),
('en', 'admin', 'common', 'paste', 'Paste'),
('en', 'admin', 'common', 'upload', 'Upload'),
('en', 'admin', 'common', 'download', 'Download')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 文章模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'article', 'title', 'Title'),
('en', 'admin', 'article', 'content', 'Content'),
('en', 'admin', 'article', 'author', 'Author'),
('en', 'admin', 'article', 'publish_time', 'Publish Time'),
('en', 'admin', 'article', 'category', 'Category'),
('en', 'admin', 'article', 'model', 'Content Model'),
('en', 'admin', 'article', 'status', 'Status'),
('en', 'admin', 'article', 'draft', 'Draft'),
('en', 'admin', 'article', 'published', 'Published'),
('en', 'admin', 'article', 'pending_review', 'Pending Review'),
('en', 'admin', 'article', 'rejected', 'Rejected'),
('en', 'admin', 'article', 'featured', 'Featured'),
('en', 'admin', 'article', 'top', 'Sticky'),
('en', 'admin', 'article', 'tags', 'Tags'),
('en', 'admin', 'article', 'views', 'Views'),
('en', 'admin', 'article', 'likes', 'Likes'),
('en', 'admin', 'article', 'comments', 'Comments'),
('en', 'admin', 'article', 'thumb', 'Thumbnail'),
('en', 'admin', 'article', 'seo_title', 'SEO Title'),
('en', 'admin', 'article', 'seo_keywords', 'SEO Keywords'),
('en', 'admin', 'article', 'seo_description', 'SEO Description'),
('en', 'admin', 'article', 'publish', 'Publish'),
('en', 'admin', 'article', 'unpublish', 'Unpublish'),
('en', 'admin', 'article', 'move', 'Move'),
('en', 'admin', 'article', 'copy', 'Copy'),
('en', 'admin', 'article', 'batch_delete', 'Batch Delete'),
('en', 'admin', 'article', 'batch_publish', 'Batch Publish'),
('en', 'admin', 'article', 'article_list', 'Article List'),
('en', 'admin', 'article', 'add_article', 'Add Article'),
('en', 'admin', 'article', 'edit_article', 'Edit Article'),
('en', 'admin', 'article', 'article_detail', 'Article Details')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 栏目模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'category', 'name', 'Category Name'),
('en', 'admin', 'category', 'parent_id', 'Parent Category'),
('en', 'admin', 'category', 'sort', 'Sort Order'),
('en', 'admin', 'category', 'icon', 'Icon'),
('en', 'admin', 'category', 'description', 'Description'),
('en', 'admin', 'category', 'category_list', 'Category List'),
('en', 'admin', 'category', 'add_category', 'Add Category'),
('en', 'admin', 'category', 'edit_category', 'Edit Category'),
('en', 'admin', 'category', 'root_category', 'Root Category'),
('en', 'admin', 'category', 'sub_category', 'Subcategory')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 管理员模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'admin', 'username', 'Username'),
('en', 'admin', 'admin', 'password', 'Password'),
('en', 'admin', 'admin', 'realname', 'Real Name'),
('en', 'admin', 'admin', 'email', 'Email'),
('en', 'admin', 'admin', 'mobile', 'Mobile'),
('en', 'admin', 'admin', 'avatar', 'Avatar'),
('en', 'admin', 'admin', 'department', 'Department'),
('en', 'admin', 'admin', 'role', 'Role'),
('en', 'admin', 'admin', 'last_login', 'Last Login'),
('en', 'admin', 'admin', 'last_ip', 'Last Login IP'),
('en', 'admin', 'admin', 'login_count', 'Login Count'),
('en', 'admin', 'admin', 'admin_list', 'Admin List'),
('en', 'admin', 'admin', 'add_admin', 'Add Admin'),
('en', 'admin', 'admin', 'edit_admin', 'Edit Admin'),
('en', 'admin', 'admin', 'change_password', 'Change Password'),
('en', 'admin', 'admin', 'reset_password', 'Reset Password'),
('en', 'admin', 'admin', 'online', 'Online'),
('en', 'admin', 'admin', 'offline', 'Offline')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 角色模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'role', 'role_name', 'Role Name'),
('en', 'admin', 'role', 'role_code', 'Role Code'),
('en', 'admin', 'role', 'description', 'Description'),
('en', 'admin', 'role', 'permissions', 'Permissions'),
('en', 'admin', 'role', 'data_scope', 'Data Scope'),
('en', 'admin', 'role', 'role_list', 'Role List'),
('en', 'admin', 'role', 'add_role', 'Add Role'),
('en', 'admin', 'role', 'edit_role', 'Edit Role'),
('en', 'admin', 'role', 'assign_permission', 'Assign Permissions'),
('en', 'admin', 'role', 'all_data', 'All Data'),
('en', 'admin', 'role', 'department_data', 'Department Data'),
('en', 'admin', 'role', 'own_data', 'Own Data'),
('en', 'admin', 'role', 'custom_data', 'Custom Data')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 权限模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'permission', 'permission_name', 'Permission Name'),
('en', 'admin', 'permission', 'permission_code', 'Permission Code'),
('en', 'admin', 'permission', 'permission_type', 'Permission Type'),
('en', 'admin', 'permission', 'menu', 'Menu'),
('en', 'admin', 'permission', 'button', 'Button'),
('en', 'admin', 'permission', 'api', 'API'),
('en', 'admin', 'permission', 'parent_menu', 'Parent Menu'),
('en', 'admin', 'permission', 'icon', 'Icon'),
('en', 'admin', 'permission', 'route', 'Route'),
('en', 'admin', 'permission', 'permission_list', 'Permission List'),
('en', 'admin', 'permission', 'add_permission', 'Add Permission'),
('en', 'admin', 'permission', 'edit_permission', 'Edit Permission')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 日志模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'log', 'log_list', 'Log List'),
('en', 'admin', 'log', 'login_log', 'Login Log'),
('en', 'admin', 'log', 'operation_log', 'Operation Log'),
('en', 'admin', 'log', 'action', 'Action'),
('en', 'admin', 'log', 'module', 'Module'),
('en', 'admin', 'log', 'controller', 'Controller'),
('en', 'admin', 'log', 'method', 'Method'),
('en', 'admin', 'log', 'ip_address', 'IP Address'),
('en', 'admin', 'log', 'user_agent', 'User Agent'),
('en', 'admin', 'log', 'request_params', 'Request Params'),
('en', 'admin', 'log', 'response', 'Response'),
('en', 'admin', 'log', 'execute_time', 'Execute Time'),
('en', 'admin', 'log', 'login', 'Login'),
('en', 'admin', 'log', 'logout', 'Logout'),
('en', 'admin', 'log', 'create', 'Create'),
('en', 'admin', 'log', 'update', 'Update'),
('en', 'admin', 'log', 'delete', 'Delete'),
('en', 'admin', 'log', 'other', 'Other')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 语言模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'language', 'language_list', 'Language List'),
('en', 'admin', 'language', 'add_language', 'Add Language'),
('en', 'admin', 'language', 'edit_language', 'Edit Language'),
('en', 'admin', 'language', 'language_name', 'Language Name'),
('en', 'admin', 'language', 'language_code', 'Language Code'),
('en', 'admin', 'language', 'is_default', 'Default'),
('en', 'admin', 'language', 'set_default', 'Set as Default'),
('en', 'admin', 'language', 'translation_management', 'Translation Management'),
('en', 'admin', 'language', 'translation_list', 'Translation List'),
('en', 'admin', 'language', 'default_value', 'Default Value'),
('en', 'admin', 'language', 'save_all', 'Save All'),
('en', 'admin', 'language', 'export_template', 'Export Template'),
('en', 'admin', 'language', 'import_translation', 'Import Translation')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 配置模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'config', 'config_list', 'Configuration List'),
('en', 'admin', 'config', 'basic_settings', 'Basic Settings'),
('en', 'admin', 'config', 'site_name', 'Site Name'),
('en', 'admin', 'config', 'site_logo', 'Site Logo'),
('en', 'admin', 'config', 'site_url', 'Site URL'),
('en', 'admin', 'config', 'site_keywords', 'Site Keywords'),
('en', 'admin', 'config', 'site_description', 'Site Description'),
('en', 'admin', 'config', 'contact_settings', 'Contact Settings'),
('en', 'admin', 'config', 'email_settings', 'Email Settings'),
('en', 'admin', 'config', 'sms_settings', 'SMS Settings'),
('en', 'admin', 'config', 'upload_settings', 'Upload Settings'),
('en', 'admin', 'config', 'cache_settings', 'Cache Settings'),
('en', 'admin', 'config', 'seo_settings', 'SEO Settings'),
('en', 'admin', 'config', 'save_config', 'Save Configuration')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 附件模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'attachment', 'attachment_list', 'Attachment List'),
('en', 'admin', 'attachment', 'file_name', 'File Name'),
('en', 'admin', 'attachment', 'file_path', 'File Path'),
('en', 'admin', 'attachment', 'file_size', 'File Size'),
('en', 'admin', 'attachment', 'file_type', 'File Type'),
('en', 'admin', 'attachment', 'upload_time', 'Upload Time'),
('en', 'admin', 'attachment', 'uploader', 'Uploader'),
('en', 'admin', 'attachment', 'image', 'Image'),
('en', 'admin', 'attachment', 'document', 'Document'),
('en', 'admin', 'attachment', 'video', 'Video'),
('en', 'admin', 'attachment', 'audio', 'Audio'),
('en', 'admin', 'attachment', 'other', 'Other')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 广告模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'ad', 'ad_list', 'Advertisement List'),
('en', 'admin', 'ad', 'add_ad', 'Add Advertisement'),
('en', 'admin', 'ad', 'edit_ad', 'Edit Advertisement'),
('en', 'admin', 'ad', 'ad_name', 'Ad Name'),
('en', 'admin', 'ad', 'ad_position', 'Ad Position'),
('en', 'admin', 'ad', 'ad_type', 'Ad Type'),
('en', 'admin', 'ad', 'ad_content', 'Ad Content'),
('en', 'admin', 'ad', 'ad_link', 'Ad Link'),
('en', 'admin', 'ad', 'start_time', 'Start Time'),
('en', 'admin', 'ad', 'end_time', 'End Time'),
('en', 'admin', 'ad', 'click_count', 'Click Count'),
('en', 'admin', 'ad', 'view_count', 'View Count'),
('en', 'admin', 'ad', 'position_list', 'Position List'),
('en', 'admin', 'ad', 'add_position', 'Add Position'),
('en', 'admin', 'ad', 'edit_position', 'Edit Position'),
('en', 'admin', 'ad', 'position_name', 'Position Name'),
('en', 'admin', 'ad', 'position_code', 'Position Code'),
('en', 'admin', 'ad', 'position_width', 'Width'),
('en', 'admin', 'ad', 'position_height', 'Height')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 评论模块 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'comment', 'comment_list', 'Comment List'),
('en', 'admin', 'comment', 'comment_content', 'Comment Content'),
('en', 'admin', 'comment', 'commentator', 'Commentator'),
('en', 'admin', 'comment', 'article_title', 'Article Title'),
('en', 'admin', 'comment', 'comment_time', 'Comment Time'),
('en', 'admin', 'comment', 'comment_status', 'Comment Status'),
('en', 'admin', 'comment', 'approved', 'Approved'),
('en', 'admin', 'comment', 'pending', 'Pending'),
('en', 'admin', 'comment', 'spam', 'Spam'),
('en', 'admin', 'comment', 'reply', 'Reply'),
('en', 'admin', 'comment', 'reply_comment', 'Reply Comment'),
('en', 'admin', 'comment', 'audit', 'Audit'),
('en', 'admin', 'comment', 'batch_audit', 'Batch Audit'),
('en', 'admin', 'comment', 'batch_delete', 'Batch Delete')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);
