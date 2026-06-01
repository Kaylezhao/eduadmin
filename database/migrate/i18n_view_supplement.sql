-- EduAdmin 多语言：模块视图翻译补充
-- 为英文(en)、日语(ja)、韩语(ko) 添加视图翻译

-- ============ 英文 - 文章模块补充 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'article', 'article_manage', 'Content Management'),
('en', 'admin', 'article', 'article_manage_desc', 'Manage all website content, auto-match model by category'),
('en', 'admin', 'article', 'publish_content', 'Publish Content'),
('en', 'admin', 'article', 'publish_desc', 'After selecting a category, fields will be dynamically displayed based on the associated model'),
('en', 'admin', 'article', 'edit_desc', 'Modify content information, category changes will reload field configuration'),
('en', 'admin', 'article', 'total_count', 'Total Content'),
('en', 'admin', 'article', 'article_model', 'Article Model'),
('en', 'admin', 'article', 'content_info', 'Content Information'),
('en', 'admin', 'article', 'search_placeholder', 'Search keywords...')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 英文 - 栏目模块补充 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'category', 'category_manage', 'Category Management'),
('en', 'admin', 'category', 'category_manage_desc', 'Manage website content category structure, supports multi-level categories'),
('en', 'admin', 'category', 'total_count', 'Total Categories'),
('en', 'admin', 'category', 'active_count', 'Active'),
('en', 'admin', 'category', 'expand_all', 'Expand All'),
('en', 'admin', 'category', 'en_name', 'English Name'),
('en', 'admin', 'category', 'en_name_placeholder', 'English name (for URL)'),
('en', 'admin', 'category', 'en_name_hint', 'Only letters, numbers, underscores, and hyphens'),
('en', 'admin', 'category', 'model_id', 'Associated Model'),
('en', 'admin', 'category', 'name_placeholder', 'Enter category name')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 英文 - 角色模块补充 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'role', 'role_manage', 'Role Management'),
('en', 'admin', 'role', 'role_manage_desc', 'Manage system roles, assign functional and data permissions'),
('en', 'admin', 'role', 'total_count', 'Total Roles'),
('en', 'admin', 'role', 'active_count', 'Active'),
('en', 'admin', 'role', 'search_placeholder', 'Search role name...'),
('en', 'admin', 'role', 'name_placeholder', 'Enter role name'),
('en', 'admin', 'role', 'code_placeholder', 'Enter role code, e.g.: editor'),
('en', 'admin', 'role', 'code_hint', 'Only letters, numbers, underscores and hyphens'),
('en', 'admin', 'role', 'desc_placeholder', 'Enter role description'),
('en', 'admin', 'role', 'scope_all', 'All Data'),
('en', 'admin', 'role', 'scope_dept', 'Department Data'),
('en', 'admin', 'role', 'scope_dept_sub', 'Department & Sub-department Data'),
('en', 'admin', 'role', 'scope_self', 'Own Data Only'),
('en', 'admin', 'role', 'scope_custom', 'Custom Department Data')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 英文 - 权限模块补充 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'permission', 'permission_manage', 'Permission Management'),
('en', 'admin', 'permission', 'permission_manage_desc', 'Manage menus and operation permissions, control accessible menus and operations for roles'),
('en', 'admin', 'permission', 'total_count', 'Total Permissions'),
('en', 'admin', 'permission', 'menu_count', 'Menus'),
('en', 'admin', 'permission', 'button_count', 'Buttons/Operations'),
('en', 'admin', 'permission', 'api_count', 'APIs'),
('en', 'admin', 'permission', 'expand_all', 'Expand/Collapse All'),
('en', 'admin', 'permission', 'permission_tree', 'Permission Tree'),
('en', 'admin', 'permission', 'path_component', 'Path/Component'),
('en', 'admin', 'permission', 'search_placeholder', 'Search permission name/code...'),
('en', 'admin', 'permission', 'type_menu', 'Menu'),
('en', 'admin', 'permission', 'type_button', 'Button/Operation'),
('en', 'admin', 'permission', 'type_api', 'API'),
('en', 'admin', 'permission', 'root_permission', 'Root Permission'),
('en', 'admin', 'permission', 'parent_hint', 'Menu type can be used as parent for other permissions'),
('en', 'admin', 'permission', 'name_placeholder', 'e.g.: Article Management'),
('en', 'admin', 'permission', 'code_placeholder', 'e.g.: content.article'),
('en', 'admin', 'permission', 'code_hint', 'Unique identifier, use module.controller format'),
('en', 'admin', 'permission', 'perm_type_menu', 'Menu — Left navigation menu item'),
('en', 'admin', 'permission', 'perm_type_button', 'Button/Operation — Page operation button permission'),
('en', 'admin', 'permission', 'perm_type_api', 'API — API interface access permission'),
('en', 'admin', 'permission', 'path_placeholder', 'e.g.: /system/admin'),
('en', 'admin', 'permission', 'path_hint', 'URL path for menu or API'),
('en', 'admin', 'permission', 'component', 'Component Path'),
('en', 'admin', 'permission', 'component_placeholder', 'e.g.: system/Admin'),
('en', 'admin', 'permission', 'component_hint', 'Frontend component path (menu type only)'),
('en', 'admin', 'permission', 'icon_placeholder', 'e.g.: people'),
('en', 'admin', 'permission', 'icon_hint', 'Bootstrap Icons name (menu type only), e.g.: people, shield, gear')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 英文 - 公共模块补充 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('en', 'admin', 'common', 'back', 'Back'),
('en', 'admin', 'common', 'loading_data', 'Loading data...'),
('en', 'admin', 'common', 'save_changes', 'Save Changes'),
('en', 'admin', 'common', 'all_type', 'All Types'),
('en', 'admin', 'common', 'all_category', 'All Categories'),
('en', 'admin', 'common', 'please_select_category', 'Please select a category'),
('en', 'admin', 'common', 'please_select_category_first', 'Please select a category first'),
('en', 'admin', 'common', 'please_select_model', 'Please select a model'),
('en', 'admin', 'common', 'list', 'List'),
('en', 'admin', 'common', 'page', 'Page'),
('en', 'admin', 'common', 'link', 'Link'),
('en', 'admin', 'common', 'sort_placeholder', 'Lower number first')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 日语 - 补充 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('ja', 'admin', 'article', 'article_manage', 'コンテンツ管理'),
('ja', 'admin', 'article', 'publish_content', 'コンテンツ公開'),
('ja', 'admin', 'article', 'total_count', '総コンテンツ数'),
('ja', 'admin', 'article', 'content_info', 'コンテンツ情報'),
('ja', 'admin', 'category', 'category_manage', 'カテゴリ管理'),
('ja', 'admin', 'category', 'total_count', '総カテゴリ数'),
('ja', 'admin', 'category', 'expand_all', 'すべて展開'),
('ja', 'admin', 'category', 'en_name', '英語名'),
('ja', 'admin', 'role', 'role_manage', 'ロール管理'),
('ja', 'admin', 'role', 'total_count', '総ロール数'),
('ja', 'admin', 'role', 'scope_all', '全データ'),
('ja', 'admin', 'role', 'scope_dept', '部門データ'),
('ja', 'admin', 'role', 'scope_self', '本人データのみ'),
('ja', 'admin', 'permission', 'permission_manage', '権限管理'),
('ja', 'admin', 'permission', 'total_count', '総権限数'),
('ja', 'admin', 'permission', 'menu_count', 'メニュー'),
('ja', 'admin', 'permission', 'expand_all', 'すべて展開/折りたたみ'),
('ja', 'admin', 'permission', 'permission_tree', '権限ツリー'),
('ja', 'admin', 'common', 'back', '戻る'),
('ja', 'admin', 'common', 'save_changes', '変更を保存'),
('ja', 'admin', 'common', 'loading_data', 'データ読み込み中...'),
('ja', 'admin', 'common', 'please_select_category', 'カテゴリを選択してください'),
('ja', 'admin', 'common', 'please_select_category_first', '先にカテゴリを選択してください')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);

-- ============ 韩语 - 补充 ============
INSERT INTO `translation` (`lang_code`, `app`, `module`, `lang_key`, `lang_value`) VALUES
('ko', 'admin', 'article', 'article_manage', '콘텐츠 관리'),
('ko', 'admin', 'article', 'publish_content', '콘텐츠 게시'),
('ko', 'admin', 'article', 'total_count', '총 콘텐츠 수'),
('ko', 'admin', 'article', 'content_info', '콘텐츠 정보'),
('ko', 'admin', 'category', 'category_manage', '카테고리 관리'),
('ko', 'admin', 'category', 'total_count', '총 카테고리 수'),
('ko', 'admin', 'category', 'expand_all', '모두 펼치기'),
('ko', 'admin', 'category', 'en_name', '영문명'),
('ko', 'admin', 'role', 'role_manage', '역할 관리'),
('ko', 'admin', 'role', 'total_count', '총 역할 수'),
('ko', 'admin', 'role', 'scope_all', '전체 데이터'),
('ko', 'admin', 'role', 'scope_dept', '부서 데이터'),
('ko', 'admin', 'role', 'scope_self', '본인 데이터만'),
('ko', 'admin', 'permission', 'permission_manage', '권한 관리'),
('ko', 'admin', 'permission', 'total_count', '총 권한 수'),
('ko', 'admin', 'permission', 'menu_count', '메뉴'),
('ko', 'admin', 'permission', 'expand_all', '모두 펼치기/접기'),
('ko', 'admin', 'permission', 'permission_tree', '권한 트리'),
('ko', 'admin', 'common', 'back', '뒤로'),
('ko', 'admin', 'common', 'save_changes', '변경사항 저장'),
('ko', 'admin', 'common', 'loading_data', '데이터 로딩 중...'),
('ko', 'admin', 'common', 'please_select_category', '카테고리를 선택해주세요'),
('ko', 'admin', 'common', 'please_select_category_first', '먼저 카테고리를 선택해주세요')
ON DUPLICATE KEY UPDATE `lang_value` = VALUES(`lang_value`);
