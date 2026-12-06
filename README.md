# 小吾导航

> **正在持续更新中**

小吾导航是一款简约实用的个人导航 / 书签管理器，使用 PHP + SQLite3 开发，安装简单、界面简洁、操作方便。帮你把浏览器书签集中管理起来，一处部署，随处访问。

基于 [OneNav](https://github.com/helloxz/onenav)（Apache 2.0）二次开发，保留了原项目的全部核心功能，并做了以下二开：

## 二开内容

### 安全修复（重要）

原项目 v1.3.2 仍存在已公开的任意文件删除漏洞（CVE-2026-75464、CVE-2026-88621），本次二开已修复：

- `Api::imp_link()` / `Api::import_link()`：原代码只用 `str_replace` 单次过滤 `../`，可用 `..././` 绕过，再配合末尾的 `unlink($filename)` 删除任意文件。现改为真实路径校验：只允许 `data/` 目录下真实存在的 `.html` / `.htm` 文件。
- `Api::upload()` / `Api::general_upload()`：原代码直接用用户上传的原文件名拼接保存路径，并在拒绝时 `unlink($filename)`，可删除工作目录下的任意文件。现改为文件名白名单校验（只允许字母、数字、`._-`），拒绝时只删除临时文件；上传目录限定在 `data/` 下。
- `Api::uploadImages()`：图标名未校验可目录穿越写出，现改为只允许字母、数字与 `-_`；拒绝时不再 `unlink($filename)`。
- `Api::down_theme()`：主题名未校验就拼进解压路径，现改为与删除主题相同的正则校验。

另外移除了启动时请求作者服务器（`onenav.xiaoz.top` / `onenav.rss.ink`）获取 API 地址的行为：在线主题商店、订阅验证、在线更新已移除，备份、批量检测等功能不再需要订阅，全部免费可用。

### 默认主题：minima 极简重制版

- 视觉重做：暖纸白 + 墨色 + 松绿，系统中文黑体，手机优先；不依赖 Bootstrap、Font Awesome，图标全部内联 SVG，零外部请求。
- 新功能「最近添加」：首页顶部展示最近添加的 8 条链接，带分类名与添加日期。
- 新功能「随机逛逛」：点一下随机打开一个当前页可见的书签。
- 新功能「暗色模式」：顶栏一键切换，浏览器本地记忆。
- 书签卡片显示点击次数；链接图标默认用本地字母图标，不再请求 Google 图标服务。
- 原版 default2 主题保留在仓库中，可在后台「主题设置」里一键切换回去。

### 去推广、去外链

- 种子库的 9 条推广链接换成 3 分类 12 条中性中文示例站；默认站点名改为「小吾导航」。
- 后台首页、主题设置、订阅页的推广横幅、交流群、作者博客、购买订阅、浏览器扩展等链接全部去掉；后台头像不再请求 Gravatar，改成本地首字母头像。
- 登录页、过渡页、403 页的推广链接与外链图片去掉；快速添加页的 CDN 改成本地文件。
- 图标字体（Font Awesome、Layui）已用 base64 内联进 CSS，仓库里只剩文本文件，可完整推送；占位图、站标全部换成 SVG。
- 精简：删除未使用的 default / mobile / universal 主题与 mdui、Bootstrap 4、layer、jQuery-contextMenu 等静态库，文件数从 280 减到 133。

## 功能

- 书签集中管理：分类、权重排序、拖拽排序（default2 主题）、私有分类 / 私有链接
- 书签搜索：前台顶部搜索框即时过滤；支持百度、Google、必应、搜狗、360、知乎、微博等搜索引擎跳转
- 导入导出：导入浏览器导出的 HTML 书签（自动建分类、去重），导出 HTML / JSON
- 链接检测：后台批量检测全部链接状态，快速找出死链
- 链接统计：点击次数统计，跳转页过渡页可设置停留时间
- 右键菜单（default2 主题）：打开链接、打开备用链接、复制链接、显示二维码、编辑、删除
- 移动端适配：手机主题、PWA 支持（default2 主题）
- 备份恢复：数据库一键备份、恢复、删除备份

## 部署

环境要求：PHP >= 7.2（需 `pdo_sqlite`、`openssl`、`zlib`、`curl` 扩展）+ Nginx / Apache。

```bash
# 1. 下载源码到网站目录
git clone https://github.com/xiaowucom/onenav-cn.git
cd onenav-cn

# 2. 设置目录权限（PHP 需可写 data/）
chown -R www-data:www-data data
# 或 chmod -R 755 data

# 3. Nginx 配置（根目录部署，不支持二级目录安装）
# root /var/www/onenav-cn;
# location / { try_files $uri $uri/ /index.php?$query_string; }

# 4. 打开首页，按提示设置管理员账号、密码、邮箱即可完成初始化
```

也可以用 Docker 部署，见 [docker/README.md](docker/README.md)。

初始化后可在后台「站点设置」里改标题、副标题、Logo、关键词；「主题设置」里切换 PC / 手机主题。

## 目录结构

```
├── index.php            # 入口：初始化检查、数据库复制、按 ?c= 分发
├── config.simple.php    # 初始化模板（生成 data/config.php）
├── class/               # Api.php（核心接口）、Medoo.php（数据库）
├── controller/          # 页面控制器（首页、后台、登录、API 转发等）
├── functions/           # 辅助函数（登录态、主题枚举等）
├── templates/
│   ├── minima/          # 默认前台主题（极简重制版）
│   ├── default2/        # 原版默认主题（Vue 3，可切换）
│   └── admin/           # 后台管理模板
├── static/              # jQuery、Layui、图标字体（已内联）等静态资源
├── db/
│   ├── onenav.simple.sql  # 种子库（文本版，首次运行自动重建 .db3）
│   └── sql/             # 数据库升级脚本
└── data/                # 运行数据（config.php、onenav.db3，不进仓库）
```

## 协议

Apache License 2.0，见 [LICENSE](LICENSE)。

原项目 OneNav 版权归原作者所有（Copyright (c) helloxz），LICENSE 文件已保留。本项目仅在原项目基础上做二次开发，不改变原协议。
