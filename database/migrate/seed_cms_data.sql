-- ============================================
-- CMS 测试数据种子
-- ============================================

-- 栏目：新闻动态
INSERT IGNORE INTO `cms_channel` (`id`, `parent_id`, `name`, `slug`, `type`, `model_id`, `page_size`, `seo_title`, `seo_keywords`, `seo_description`, `url_rule`, `is_hidden`, `sort`, `status`) VALUES
(1, 0, '新闻动态', 'news', 'article', 0, 10, '新闻动态 - EduAdmin', '教育新闻,行业动态', '最新的教育行业新闻与动态', '', 0, 1, 1);

-- 栏目：产品服务
INSERT IGNORE INTO `cms_channel` (`id`, `parent_id`, `name`, `slug`, `type`, `model_id`, `page_size`, `seo_title`, `seo_keywords`, `seo_description`, `url_rule`, `is_hidden`, `sort`, `status`) VALUES
(2, 0, '产品服务', 'products', 'article', 0, 12, '产品服务 - EduAdmin', '教育产品,管理系统', '全面的教育管理产品与服务', '', 0, 2, 1);

-- 内容：新闻动态 - 第1篇
INSERT IGNORE INTO `cms_content` (`id`, `channel_id`, `model_id`, `title`, `slug`, `author`, `source`, `thumb`, `keywords`, `description`, `content`, `status`, `published_at`, `views`, `sort`, `created_by`) VALUES
(1, 1, 0, 'EduAdmin 全新版本发布，带来更强大的教育管理体验', 'new-version-release', '管理员', 'EduAdmin', '', '版本发布,系统更新', 'EduAdmin 教育管理系统迎来全新版本升级，在教务管理、数据分析、用户体验等方面都有重大提升。', '<p>经过数月的研发与测试，EduAdmin 教育管理系统全新版本正式发布。本次更新聚焦于以下几个核心方向：</p><h3>1. 全新的 CMS 内容管理系统</h3><p>基于拖拽式模型构建器，您可以自由定义内容类型，无需编写代码即可创建文章、产品、课程等多种内容模型。支持版本控制、工作流审核和定时发布。</p><h3>2. 智能数据分析看板</h3><p>全新的数据可视化大屏，实时展示招生趋势、营收变化、学员活跃度等核心指标。支持自定义报表和导出功能。</p><h3>3. 多语言国际化支持</h3><p>系统内置中英文双语支持，管理员可在后台自由切换语言。翻译管理模块让您可以轻松添加更多语言。</p><h3>4. 性能与安全升级</h3><p>底层框架升级至 ThinkPHP 8.0，全面优化数据库查询性能。新增数据权限范围控制，确保敏感数据安全。</p><p>欢迎登录后台体验全新版本，如有任何问题或建议，请通过意见反馈功能联系我们。</p>', 2, '2026-04-25 10:00:00', 128, 1, 1);

-- 内容：新闻动态 - 第2篇
INSERT IGNORE INTO `cms_content` (`id`, `channel_id`, `model_id`, `title`, `slug`, `author`, `source`, `thumb`, `keywords`, `description`, `content`, `status`, `published_at`, `views`, `sort`, `created_by`) VALUES
(2, 1, 0, '教育行业数字化转型趋势分析', 'digital-transformation-trends', '分析师', '行业报告', '', '数字化转型,教育科技,行业趋势', '深入分析2026年教育行业数字化转型的核心趋势与技术应用。', '<p>随着人工智能、大数据、云计算等技术的成熟，教育行业的数字化转型正在加速推进。以下是2026年几个关键趋势：</p><h3>个性化学习路径</h3><p>AI驱动的自适应学习系统能够根据每个学生的学习进度、知识掌握情况和学习偏好，自动调整学习内容和难度。</p><h3>数据驱动的管理决策</h3><p>越来越多的教育机构开始建立数据中台，将招生、教学、财务、运营等数据打通，实现精细化管理。</p><h3>线上线下融合教学</h3><p>OMO（Online-Merge-Offline）模式成为主流，教育机构需要一套系统同时支持线下授课和在线教学。</p><p>EduAdmin 紧跟行业趋势，持续迭代产品功能，助力教育机构实现数字化升级。</p>', 2, '2026-04-24 14:30:00', 256, 2, 1);

-- 内容：新闻动态 - 第3篇
INSERT IGNORE INTO `cms_content` (`id`, `channel_id`, `model_id`, `title`, `slug`, `author`, `source`, `thumb`, `keywords`, `description`, `content`, `status`, `published_at`, `views`, `sort`, `created_by`) VALUES
(3, 1, 0, '用户案例：某K12培训机构如何实现管理效率翻倍', 'k12-case-study', '客户成功', '用户投稿', '', '用户案例,K12,管理效率', '了解某知名K12培训机构使用EduAdmin后的实际效果。', '<p>某全国连锁K12培训机构在全国拥有50+校区，学员超过20000人。在使用EduAdmin之前，各校区独立使用不同的管理系统，数据无法打通，管理层难以掌握全局运营情况。</p><h3>痛点</h3><ul><li>招生数据分散，无法追踪转化率</li><li>排课效率低，经常出现冲突</li><li>家校沟通依赖微信群，信息管理混乱</li><li>财务报表手工制作，耗时且容易出错</li></ul><h3>解决方案</h3><p>全面部署EduAdmin教育管理系统，实现：</p><ul><li>统一招生管理平台，全流程追踪线索转化</li><li>智能排课引擎，自动检测冲突并提供最优方案</li><li>家长端小程序，实时推送课程通知和学员报告</li><li>自动生成财务报表，支持多维度数据分析</li></ul><h3>效果</h3><p>上线三个月后，招生转化率提升35%，排课效率提升60%，财务核算时间从3天缩短至2小时。</p>', 2, '2026-04-23 09:15:00', 512, 3, 1);

-- 内容：产品服务 - 第1篇
INSERT IGNORE INTO `cms_content` (`id`, `channel_id`, `model_id`, `title`, `slug`, `author`, `source`, `thumb`, `keywords`, `description`, `content`, `status`, `published_at`, `views`, `sort`, `created_by`) VALUES
(4, 2, 0, '招生管理模块', 'enrollment-management', '产品经理', 'EduAdmin', '', '招生管理,CRM,线索转化', '从线索获取、跟进、签约到入学，全流程数字化管理。', '<p>招生管理是教育机构最核心的业务环节之一。EduAdmin 招生管理模块提供以下功能：</p><h3>线索管理</h3><p>多渠道线索接入（官网、微信、电话、地推），自动分配顾问跟进，全程记录沟通历史。</p><h3>跟进提醒</h3><p>智能提醒顾问及时跟进线索，避免流失。支持自定义跟进策略和自动化任务分配。</p><h3>签约管理</h3><p>在线签约、电子合同、收费管理一体化。支持分期付款、优惠券等多种收费方式。</p><h3>数据分析</h3><p>招生漏斗分析、渠道ROI计算、顾问业绩排名，数据驱动招生策略优化。</p>', 2, '2026-04-22 11:00:00', 89, 1, 1);
