-- 博客系统数据库SQL脚本
-- 创建数据库
CREATE DATABASE IF NOT EXISTS blog DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 选择数据库
USE blog;

-- 创建文章表
CREATE TABLE IF NOT EXISTS articles (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL COMMENT '文章标题',
    content TEXT NOT NULL COMMENT '文章内容',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文章表';

-- 创建索引以提高查询性能
CREATE INDEX idx_created_at ON articles(created_at);

-- 插入示例数据
INSERT INTO articles (title, content) VALUES
('我的第一篇博客', '这是我使用Vue+PHP创建的博客系统的第一篇文章。欢迎来到我的博客！\n\n这个博客系统支持基本的文章管理功能，包括创建、查看、编辑和删除文章。\n\n前端使用Vue.js构建，后端使用PHP提供API接口，数据存储在MySQL数据库中。'),
('博客系统介绍', '这个博客系统支持基本的增删改查功能，使用Vue.js作为前端框架，PHP作为后端。\n\n## 系统特点\n\n- 简洁美观的界面设计\n- 响应式布局，适配不同设备\n- 完整的文章管理功能\n- 基于RESTful API的前后端分离架构\n\n## 技术栈\n\n- 前端：Vue.js 2.x + Element UI\n- 后端：PHP\n- 数据库：MySQL\n\n希望这个系统能满足您的基本博客需求！');

-- 显示创建结果
SELECT '博客系统数据库创建成功！' AS message;
SELECT CONCAT('已创建文章表，当前有 ', COUNT(*), ' 篇文章') AS status FROM articles;