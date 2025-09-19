# 简单博客系统（Vue 3 + PHP）

这是一个基于 Vue 3 和 PHP 的现代化博客系统，支持基本的文章增删改查功能。

## 系统概述

- **前端**：Vue 3 + Vue Router + Element Plus + Axios + Vite
- **后端**：PHP（原生）
- **数据库**：MySQL
- **功能**：文章的创建、查看、编辑、删除

## 安装步骤

### 1. 环境要求

- Web服务器（Apache/Nginx）
- PHP 5.6+（推荐PHP 7.x+）
- MySQL 5.6+（通过小皮面板集成环境）
- 小皮面板环境
- Node.js 14+（已安装）

### 2. 数据库配置

系统使用的数据库配置如下：

- 数据库名称：blog
- 用户名：root
- 密码：123456
- 主机：localhost

这些配置可以在 `db_config.php` 文件中修改。

### 3. 初始化数据库

1. 确保小皮面板的Apache/Nginx和MySQL服务已启动
2. 打开浏览器，访问 http://aaa/init_db.php 来初始化数据库
3. 初始化成功后，会自动创建blog数据库、articles表，并插入两篇示例文章

### 4. 前端项目安装

#### 方法一：使用启动脚本（推荐）

1. 双击 `start.bat` 文件
2. 如果是第一次运行，脚本会自动安装依赖
3. 安装完成后，开发服务器将在 http://localhost:3000 启动

#### 方法二：手动启动

1. 打开命令提示符或 PowerShell
2. 进入项目目录：`cd d:/phpstudy_pro/WWW/aaa`
3. 安装依赖（如果是第一次运行）：`npm install`
4. 启动开发服务器：`npm run dev`
5. 在浏览器中访问 http://localhost:3000

## 使用说明

### 查看文章列表

系统默认显示所有文章的列表，包括标题、发布时间、更新时间和内容摘要。

### 创建新文章

点击"写文章"按钮，填写标题和内容，然后点击"创建"按钮。

### 查看文章详情

点击文章标题或"查看"按钮，可以查看完整的文章内容。

### 编辑文章

在文章列表中，点击"编辑"按钮，可以修改文章的标题和内容，然后点击"更新"按钮。

### 删除文章

在文章列表中，点击"删除"按钮，确认后即可删除文章。

## 项目结构

```
aaa/
├── .htaccess          # Apache配置文件
├── nginx.htaccess     # Nginx配置文件
├── db_config.php      # 数据库配置文件
├── init_db.php        # 数据库初始化脚本
├── index.html         # 前端入口文件
├── js/
│   ├── App.vue        # 主应用组件
│   ├── main.js        # 应用入口文件
│   ├── router.js      # 路由配置
│   └── views/         # 页面组件
│       ├── Home.vue   # 首页
│       ├── Articles.vue # 文章列表页
│       ├── Article.vue # 文章详情页
│       ├── ArticleEdit.vue # 文章编辑页
│       └── About.vue   # 关于页面
├── package.json       # 项目依赖配置
├── vite.config.js     # Vite 配置文件
├── start.bat          # Windows 启动脚本
├── get_articles.php   # 获取文章列表API
├── get_article.php    # 获取单篇文章API
├── add_article.php    # 添加文章API
├── update_article.php # 更新文章API
└── delete_article.php # 删除文章API
```

## 注意事项

1. 本系统为演示用的简单博客系统，未包含用户认证、权限管理等高级功能
2. 在生产环境中，建议修改数据库默认密码，并加强安全措施
3. 如需修改数据库连接信息，请编辑 `db_config.php` 文件
4. 小皮面板环境下，默认端口为80，无需额外配置
5. 前端开发服务器运行在 http://localhost:3000，后端API通过代理访问