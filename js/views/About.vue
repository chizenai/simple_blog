<template>
  <div class="about-container">
    <div class="about-header">
      <h1>关于我的博客</h1>
    </div>

    <div class="about-content">
      <el-card>
        <h2>博客简介</h2>
        <p>这是一个基于 Vue.js 和 PHP 开发的个人博客系统，用于记录生活、分享知识和交流思想。</p>

        <h2>技术栈</h2>
        <ul>
          <li>前端：Vue 3 + Vue Router + Element Plus + Axios</li>
          <li>后端：PHP + MySQL</li>
          <li>构建工具：Vite</li>
        </ul>

        <h2>功能特点</h2>
        <ul>
          <li>文章的增删改查</li>
          <li>响应式设计，适配各种设备</li>
          <li>简洁美观的用户界面</li>
          <li>文章分类和标签（可扩展）</li>
        </ul>

        <h2>联系方式</h2>
        <p>如有任何问题或建议，请通过以下方式联系我：</p>
        <p>邮箱：example@example.com</p>
      </el-card>
    </div>
  </div>
</template>

<script>
export default {
  name: 'About'
}
</script>

<style scoped>
.about-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.about-header {
  margin-bottom: 30px;
  text-align: center;
}

.about-header h1 {
  font-size: 32px;
  color: #303133;
  margin: 0;
}

.about-content {
  background-color: white;
  border-radius: 8px;
  padding: 30px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}

.about-content h2 {
  font-size: 24px;
  color: #409eff;
  margin-top: 30px;
  margin-bottom: 15px;
  padding-bottom: 10px;
  border-bottom: 1px solid #ebeef5;
}

.about-content h2:first-child {
  margin-top: 0;
}

.about-content ul {
  padding-left: 20px;
  line-height: 1.8;
}

.about-content p {
  line-height: 1.8;
  margin-bottom: 15px;
}
</style>
