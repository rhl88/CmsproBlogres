# CmsPro-建站资源应用文档

> 版本：v1.0.0 | 创建日期：2026-09-21
> 适用系统：CmsPro v5.0.0+
> 应用 ID：`cmspro.blogres`

---

## 一、应用概述

### 1.1 应用定位

建站资源（Blogres）是 blog123.cn 的**建站资源库频道**：分类收录博客主题模板、插件扩展、建站服务商与设计素材，提供演示地址、下载入口、版本与授权说明，并统计浏览次数与下载次数。

### 1.2 版权设计原则（重要）

**资源以「外链 + 说明」为主，本站默认不托管第三方资源包。**

- `download_url` 填写作者或发布方的**官方地址**，下载时 302 跳转过去；
- `file_path` 仅用于**自有资源**（本站原创或已获授权分发），文件按系统附件规范存放于 `public/uploads/cmspro.blogres/{年}/{月}/{日}/`；
- 下载优先级：`file_path` > `download_url` > `demo_url`。

这样设计的原因：第三方主题/插件普遍带授权条款，擅自托管分发容易引发版权纠纷；以索引导向官方来源既合规，也给作者带去流量。

前台页脚固定声明「资源版权归原作者或发布方所有，本站仅作收录与推荐」。

---

## 二、功能说明

### 2.1 功能模块

| 模块 | 说明 |
| --- | --- |
| 分类管理 | 名称/别名/图标/描述/排序/启停，别名唯一（URL 标识） |
| 资源管理 | 增删改查、上下架、推荐标记、标签（逗号分隔） |
| 前台首页 | 分类导航条 + 推荐资源区 + 全部资源分页网格 |
| 分类页 | `/res/category/{slug}`，按分类筛选 |
| 详情页 | 封面、简介、版本、授权、作者、标签、同类推荐；累加浏览次数 |
| 下载跳转 | `/res/resources/{id}/download`，累加下载次数后 302 跳转 |
| 频道设置 | 标题、副标题、每页数、首页推荐数、访问模式 |

默认安装时写入 5 个分类：主题模板（themes）、插件扩展（plugins）、建站服务商（providers）、设计素材（assets）、建站工具（tools）。

---

## 三、访问方式

| 模式 | 地址 |
| --- | --- |
| `path`（默认） | `/res/`、`/res/category/{slug}`、`/res/resources/{id}` |
| `domain` | `res.blog123.cn` 等（需 DNS 解析 + `.env` 的 `SESSION_DOMAIN`） |

> 不提供根路径模式：主域名 `/` 由博客联盟独占。

后台路由前缀：`/admin/cmspro/blogres`

| 路由 | 说明 |
| --- | --- |
| `GET resources` / `GET resources/form` | 资源列表页 / 表单页 |
| `resources/api/{list,store,update/{id},destroy/{id},status/{id},{id}}` | 资源 CRUD API |
| `GET categories` / `categories/api/*` | 分类管理 |
| `GET|POST settings` | 设置 |

---

## 四、数据结构

### 4.1 `app_cmspro_blogres_categories`

`id` / `name` / `slug`(唯一) / `icon` / `description` / `sort` / `status` / 时间字段。

### 4.2 `app_cmspro_blogres_resources`

| 字段 | 类型 | 说明 |
| --- | --- | --- |
| `category_id` | bigint | 分类ID，逻辑关联分类表 |
| `title` | varchar(150) | 资源名称 |
| `description` | text | 简介 |
| `cover` | varchar(500) | 封面图地址 |
| `demo_url` | varchar(500) | 演示地址 |
| `download_url` | varchar(1000) | 下载地址（外链，**未建索引**故长度可放宽） |
| `file_path` | varchar(500) | 本站文件路径（自有资源） |
| `version` / `license` | varchar | 版本号 / 授权方式 |
| `author_name` / `author_url` | varchar | 作者或提供方及其主页 |
| `tags` | varchar(255) | 标签，逗号分隔 |
| `download_count` / `view_count` | int | 下载 / 浏览次数 |
| `is_recommend` | tinyint | 是否推荐 |
| `sort` / `status` | int/tinyint | 排序 / 0-下架 1-上架 |

索引：`category_id`、`status`、`is_recommend`、`sort`。

### 4.3 安全约定

- 所有 URL 字段使用 `not_regex:/^\s*javascript:/i` 校验，**拒绝 `javascript:` 协议**，防止存储型 XSS 通过下载/演示链接触发；
- 前台所有输出使用 Blade `{{ }}` 转义；
- 分类下有资源时**拒绝删除**，避免孤儿数据。

---

## 五、扩展点

| 钩子 | 触发时机 |
| --- | --- |
| `blogres.after_download` | 资源被下载/跳转后 |
| `blogres.after_resource_status_change` | 资源上下架状态变更后 |

后续可接入：下载限流、付费资源、CPS 返佣统计（建站服务商类资源适合做云厂商返佣）。

---

## 六、测试

```bash
php artisan test app/Apps/CmsproBlogres/Tests
```

共 22 个用例（63 断言），覆盖：建表、首页/分类/详情渲染、下架不可见、推荐区、浏览与下载计数、下载优先级（本站文件 > 外链）、无地址时不可下载、后台 CRUD、`javascript:` 协议拒绝、分类删除保护、模型作用域与标签解析、未登录拦截。

---

## 七、文件结构

```
app/Apps/CmsproBlogres/
├── manifest.json / icon.svg / ServiceProvider.php / Install.php / Hooks.php / helpers.php
├── Config/blogres.php
├── Models/{Category,Resource}.php
├── Migrations/                # 2 张表
├── Routes/{admin,home}.php
├── Controllers/Admin/{Resource,Category,Setting}Controller.php
├── Controllers/Home/ResourceController.php
├── Views/layouts/home.blade.php
├── Views/Home/{index,detail}.blade.php + partials/card.blade.php
├── Views/Admin/{resources,categories,settings}/
├── Tests/{TestCase.php,Feature/ResourceTest.php}
└── sql/V2026092103__create_blogres_tables.sql
```