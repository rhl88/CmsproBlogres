-- ============================================================================
-- 数据库变更脚本
-- ============================================================================
-- 版本号: V2026092103
-- 变更描述: 新增建站资源频道两张表（资源分类 + 资源主表）
-- 影响表: app_cmspro_blogres_categories、app_cmspro_blogres_resources（均为新建）
-- 变更类型: DDL (结构变更)
-- 作者: CmsPro Blogres 应用
-- 创建日期: 2026-09-21
-- 关联需求: blog123.cn 建站资源频道（新建应用 cmspro.blogres）
-- 预计执行时间: < 1秒
-- 风险等级: 低
-- ============================================================================

-- ---------- 正向变更 1：资源分类表 ----------
CREATE TABLE IF NOT EXISTS `app_cmspro_blogres_categories` (
    `id`          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT COMMENT '主键ID',
    `name`        VARCHAR(50)      NOT NULL                COMMENT '分类名称',
    `slug`        VARCHAR(50)      NOT NULL                COMMENT '分类别名（URL友好标识）',
    `icon`        VARCHAR(100)     NULL DEFAULT NULL       COMMENT '分类图标（FontAwesome 类名）',
    `description` VARCHAR(255)     NULL DEFAULT NULL       COMMENT '分类描述',
    `sort`        INT UNSIGNED     NOT NULL DEFAULT 0      COMMENT '排序值，越小越靠前',
    `status`      TINYINT UNSIGNED NOT NULL DEFAULT 1      COMMENT '状态：0-禁用 1-启用',
    `create_time` TIMESTAMP        NULL DEFAULT NULL       COMMENT '创建时间',
    `update_time` TIMESTAMP        NULL DEFAULT NULL       COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_blogres_categories_slug` (`slug`),
    KEY `idx_blogres_categories_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='建站资源分类表';

-- ---------- 正向变更 2：资源主表 ----------
CREATE TABLE IF NOT EXISTS `app_cmspro_blogres_resources` (
    `id`             BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT COMMENT '主键ID',
    `category_id`    BIGINT UNSIGNED  NULL DEFAULT NULL       COMMENT '分类ID，关联 app_cmspro_blogres_categories 表',
    `title`          VARCHAR(150)     NOT NULL                COMMENT '资源名称',
    `description`    TEXT             NULL                    COMMENT '资源简介',
    `cover`          VARCHAR(500)     NULL DEFAULT NULL       COMMENT '封面图地址',
    `demo_url`       VARCHAR(500)     NULL DEFAULT NULL       COMMENT '演示地址',
    `download_url`   VARCHAR(1000)    NULL DEFAULT NULL       COMMENT '下载地址（外链）',
    `file_path`      VARCHAR(500)     NULL DEFAULT NULL       COMMENT '本站文件路径（自有资源，可为空）',
    `version`        VARCHAR(50)      NULL DEFAULT NULL       COMMENT '版本号',
    `license`        VARCHAR(100)     NULL DEFAULT NULL       COMMENT '授权方式（如 MIT/免费/商业授权）',
    `author_name`    VARCHAR(100)     NULL DEFAULT NULL       COMMENT '作者/提供方名称',
    `author_url`     VARCHAR(500)     NULL DEFAULT NULL       COMMENT '作者/提供方主页',
    `tags`           VARCHAR(255)     NULL DEFAULT NULL       COMMENT '标签，逗号分隔',
    `download_count` INT UNSIGNED     NOT NULL DEFAULT 0      COMMENT '下载次数',
    `view_count`     INT UNSIGNED     NOT NULL DEFAULT 0      COMMENT '浏览次数',
    `is_recommend`   TINYINT UNSIGNED NOT NULL DEFAULT 0      COMMENT '是否推荐：0-否 1-是',
    `sort`           INT UNSIGNED     NOT NULL DEFAULT 0      COMMENT '排序值，越小越靠前',
    `status`         TINYINT UNSIGNED NOT NULL DEFAULT 1      COMMENT '状态：0-下架 1-上架',
    `create_time`    TIMESTAMP        NULL DEFAULT NULL       COMMENT '创建时间',
    `update_time`    TIMESTAMP        NULL DEFAULT NULL       COMMENT '更新时间',
    PRIMARY KEY (`id`),
    KEY `idx_blogres_resources_category_id` (`category_id`),
    KEY `idx_blogres_resources_status` (`status`),
    KEY `idx_blogres_resources_is_recommend` (`is_recommend`),
    KEY `idx_blogres_resources_sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='建站资源表';

-- ---------- 数据回填 ----------
-- 仅当分类表为空时写入默认分类，避免覆盖运营已维护的分类。
INSERT INTO `app_cmspro_blogres_categories` (`name`, `slug`, `icon`, `description`, `sort`, `status`, `create_time`, `update_time`)
SELECT * FROM (
    SELECT '主题模板' AS name, 'themes' AS slug, 'fa fa-paint-brush' AS icon, '博客主题与模板' AS description, 1 AS sort, 1 AS status, NOW() AS create_time, NOW() AS update_time
    UNION ALL SELECT '插件扩展', 'plugins', 'fa fa-plug', '功能插件与扩展', 2, 1, NOW(), NOW()
    UNION ALL SELECT '建站服务商', 'providers', 'fa fa-server', '云服务器、域名与托管服务', 3, 1, NOW(), NOW()
    UNION ALL SELECT '设计素材', 'assets', 'fa fa-picture-o', '图标、字体与图片素材', 4, 1, NOW(), NOW()
    UNION ALL SELECT '建站工具', 'tools', 'fa fa-wrench', '部署、备份与运维工具', 5, 1, NOW(), NOW()
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `app_cmspro_blogres_categories`);

-- ---------- 数据验证 ----------
SELECT `id`, `name`, `slug`, `sort`, `status` FROM `app_cmspro_blogres_categories` ORDER BY `sort` ASC;
SHOW CREATE TABLE `app_cmspro_blogres_resources`;

-- ---------- 回滚方案 ----------
-- DROP TABLE IF EXISTS `app_cmspro_blogres_resources`;
-- DROP TABLE IF EXISTS `app_cmspro_blogres_categories`;

-- ---------- 说明 ----------
-- 资源以「外链 + 说明」为主：download_url 指向作者或发布方的官方地址，
-- 本站不托管第三方资源包，规避授权与版权风险；file_path 仅用于自有资源上传。