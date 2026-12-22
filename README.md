# 建站资源 应用文档

> 应用ID：`cmspro.blogres` | 文档版本：1.0.0 | 应用版本：1.0.0 | 依赖：PHP ≥ 8.3, CmsPro ≥ 5.0.0

- 官方地址：https://www.cmspro.cn/apps/cmspro.blogres
- 本应用建站资源，基于 CMSPRO 运行，请先安装 [CMSPRO](https://www.cmspro.cn/help/2)

## 1. 应用概述

独立博客建站资源库。分类收录主题模板、插件扩展、建站服务商与设计素材，支持演示地址、下载地址、版本与授权说明，记录下载次数，为站长提供一站式建站资源导航。

## 2. 目录结构

```
CmsproBlogres/
├── Config/                       # 默认配置值
├── Controllers/                  # 控制器
├── doc/                          # 应用文档
├── Migrations/                   # 应用表迁移
├── Models/                       # 数据模型
├── Routes/                       # 路由（admin / home / user / 各 API）
├── sql/                          # SQL 升级脚本
├── Tests/                        # 应用功能测试
├── Views/                        # 视图
├── helpers.php                   # 辅助函数
├── Hooks.php                     # 钩子注册
├── icon.svg                      # 应用图标
├── Install.php                   # 安装/卸载/升级逻辑
├── manifest.json                 # 应用元数据唯一声明源
└── ServiceProvider.php           # 路由/视图等注册
```

## 3. 应用文档

| 文档 | 说明 |
|------|------|
| [CmsPro-建站资源应用文档.md](doc/CmsPro-建站资源应用文档.md) | 应用文档 |