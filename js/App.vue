<template>
  <div id="app">
    <el-container>
      <el-header>
        <div class="logo">
          <h1>我的博客</h1>
        </div>
        <el-menu 
          :default-active="activeIndex" 
          class="el-menu-demo" 
          mode="horizontal"
          @select="handleSelect"
        >
          <el-menu-item index="/">首页</el-menu-item>
          <el-menu-item index="/articles">文章</el-menu-item>
          <el-menu-item index="/about">关于</el-menu-item>
        </el-menu>
      </el-header>

      <el-main>
        <router-view></router-view>
      </el-main>

      <el-footer>
        <p>&copy; 2023 我的博客. All rights reserved.</p>
      </el-footer>
    </el-container>
  </div>
</template>

<script>
export default {
  name: 'App',
  data() {
    return {
      activeIndex: '/'
    }
  },
  methods: {
    handleSelect(key) {
      this.activeIndex = key;
    }
  },
  watch: {
    $route(to) {
      this.activeIndex = to.path;
    }
  }
}
</script>

<style>
#app {
  font-family: 'Microsoft YaHei', Arial, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  color: #2c3e50;
}

.el-container {
  min-height: 100vh;
}

.el-header {
  background-color: #409eff;
  color: #fff;
  line-height: 60px;
  padding: 0 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo h1 {
  margin: 0;
  font-size: 24px;
}

.el-menu-demo {
  background-color: transparent;
  border: none;
}

.el-footer {
  text-align: center;
  background-color: #f5f7fa;
  padding: 20px;
  color: #909399;
}

.el-main {
  background-color: #f5f7fa;
  padding: 20px;
}
</style>
