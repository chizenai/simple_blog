<template>
  <div class="not-found">
    <div class="content">
      <h1>404</h1>
      <h2>页面未找到</h2>
      <p>抱歉，您访问的页面不存在。</p>
      <el-button type="primary" @click="$router.push('/')">返回首页</el-button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'NotFound'
}
</script>

<style scoped>
.not-found {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  text-align: center;
}

.content {
  background-color: white;
  border-radius: 8px;
  padding: 40px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}

h1 {
  font-size: 120px;
  color: #409eff;
  margin: 0;
  line-height: 1;
}

h2 {
  font-size: 32px;
  color: #303133;
  margin: 10px 0 20px;
}

p {
  font-size: 18px;
  color: #606266;
  margin-bottom: 30px;
}
</style>
