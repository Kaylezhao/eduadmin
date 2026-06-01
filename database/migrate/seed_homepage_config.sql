-- 前台官网动态内容配置项（group=homepage, type=text）
-- 联系方式
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '联系电话', 'contact_phone', 'text', '400-888-8888', '页脚联系电话', 10),
('homepage', '联系邮箱', 'contact_email', 'text', 'contact@eduadmin.com', '页脚联系邮箱', 11),
('homepage', '联系地址', 'contact_address', 'text', '北京市海淀区中关村', '页脚联系地址', 12),
('homepage', '微信二维码', 'contact_wechat', 'text', '', '微信二维码或公众号', 13),
('homepage', '微博链接', 'contact_weibo', 'text', '', '微博链接', 14);

-- 页脚
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '页脚描述', 'footer_description', 'text', '专业的教育管理系统，帮助教育机构实现数字化、智能化管理，提升教学质量和运营效率。', '页脚描述文字', 20),
('homepage', '备案号', 'beian_number', 'text', '京ICP备XXXXXXXX号', '备案号', 21),
('homepage', '备案链接', 'beian_url', 'text', 'https://beian.miit.gov.cn', '备案链接', 22);

-- Hero 区域
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', 'Hero徽章', 'hero_badge', 'text', '教育数字化解决方案', 'Hero徽章文字', 30),
('homepage', 'Hero标题行1', 'hero_title_line1', 'text', '轻松管理', 'Hero标题第一行', 31),
('homepage', 'Hero标题行2', 'hero_title_line2', 'text', '智慧教育 未来', 'Hero标题高亮行', 32),
('homepage', 'Hero描述', 'hero_description', 'text', '专业的教育管理系统，集成招生管理、课程管理、学员管理、财务管理等核心功能，助力教育机构实现数字化转型升级。', 'Hero描述文字', 33),
('homepage', 'Hero按钮1文字', 'hero_btn1_text', 'text', '了解更多', 'Hero按钮1文字', 34),
('homepage', 'Hero按钮1链接', 'hero_btn1_url', 'text', '/article', 'Hero按钮1链接', 35),
('homepage', 'Hero按钮2文字', 'hero_btn2_text', 'text', '立即体验', 'Hero按钮2文字', 36),
('homepage', 'Hero按钮2链接', 'hero_btn2_url', 'text', '/admin/login', 'Hero按钮2链接', 37),
('homepage', 'Hero统计1数字', 'hero_stat1_num', 'text', '500+', 'Hero统计数字1', 38),
('homepage', 'Hero统计1标签', 'hero_stat1_label', 'text', '教育机构', 'Hero统计标签1', 39),
('homepage', 'Hero统计2数字', 'hero_stat2_num', 'text', '99.9%', 'Hero统计数字2', 40),
('homepage', 'Hero统计2标签', 'hero_stat2_label', 'text', '服务可用性', 'Hero统计标签2', 41),
('homepage', 'Hero统计3数字', 'hero_stat3_num', 'text', '10W+', 'Hero统计数字3', 42),
('homepage', 'Hero统计3标签', 'hero_stat3_label', 'text', '日均访问', 'Hero统计标签3', 43);

-- 功能特性区块
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '功能特性标签', 'features_tag', 'text', '核心功能', '功能特性区块标签', 50),
('homepage', '功能特性标题', 'features_title', 'text', '一站式教育管理解决方案', '功能特性区块标题', 51),
('homepage', '功能特性描述', 'features_desc', 'text', '覆盖招生、运营、教学、财务全流程，让管理更高效', '功能特性区块描述', 52);

-- 数据统计区块
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '数据统计标签', 'statistics_tag', 'text', '数据亮点', '数据统计区块标签', 55),
('homepage', '数据统计标题', 'statistics_title', 'text', '用数据见证实力', '数据统计区块标题', 56),
('homepage', '数据统计描述', 'statistics_desc', 'text', '多项核心指标持续增长，服务品质获得行业认可', '数据统计区块描述', 57);

-- 解决方案区块
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '解决方案标签', 'solutions_tag', 'text', '解决方案', '解决方案区块标签', 60),
('homepage', '解决方案标题', 'solutions_title', 'text', '适用各类教育机构', '解决方案区块标题', 61),
('homepage', '解决方案描述', 'solutions_desc', 'text', '针对不同类型的教育机构，提供专业化解决方案', '解决方案区块描述', 62);

-- 客户案例区块
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '客户案例标签', 'cases_tag', 'text', '客户案例', '客户案例区块标签', 65),
('homepage', '客户案例标题', 'cases_title', 'text', '他们都在用EduAdmin', '客户案例区块标题', 66),
('homepage', '客户案例描述', 'cases_desc', 'text', '来自教育行业客户的真实评价，用实力赢得信任', '客户案例区块描述', 67);

-- CTA 区域
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', 'CTA标题', 'cta_title', 'text', '准备好提升您的教育管理水平了吗？', 'CTA标题', 70),
('homepage', 'CTA描述', 'cta_description', 'text', '立即开始14天免费试用，体验完整功能，无需绑定信用卡', 'CTA描述', 71),
('homepage', 'CTA按钮1文字', 'cta_btn1_text', 'text', '免费试用', 'CTA按钮1文字', 72),
('homepage', 'CTA按钮1链接', 'cta_btn1_url', 'text', '/admin/login', 'CTA按钮1链接', 73),
('homepage', 'CTA按钮2文字', 'cta_btn2_text', 'text', '了解更多', 'CTA按钮2文字', 74),
('homepage', 'CTA按钮2链接', 'cta_btn2_url', 'text', '/article', 'CTA按钮2链接', 75);

-- 新闻动态区块
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '新闻标签', 'news_tag', 'text', '新闻动态', '新闻区块标签', 80),
('homepage', '新闻标题', 'news_title', 'text', '了解更多', '新闻区块标题', 81),
('homepage', '新闻描述', 'news_desc', 'text', '产品更新、行业资讯、使用技巧，持续为您带来有价值的内容', '新闻区块描述', 82);

-- 合作伙伴区块
INSERT IGNORE INTO `system_config` (`group`, `name`, `code`, `type`, `value`, `remark`, `sort`) VALUES
('homepage', '合作伙伴标签', 'partners_tag', 'text', '合作伙伴', '合作伙伴区块标签', 85),
('homepage', '合作伙伴标题', 'partners_title', 'text', '携手共创教育未来', '合作伙伴区块标题', 86),
('homepage', '合作伙伴描述', 'partners_desc', 'text', '与行业领先机构建立深度合作，共同推动教育数字化', '合作伙伴区块描述', 87);
