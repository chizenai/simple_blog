<template>
  <div class="home">
    <div class="welcome-section">
      <h1>欢迎来到我的博客</h1>
      <p>在这里分享知识、记录生活、交流思想</p>
      <el-button type="primary" size="large" @click="$router.push('/articles')">浏览文章</el-button>
    </div>

    <div class="stats-section">
      <el-row :gutter="20">
        <el-col :span="8">
          <el-card class="stats-card">
            <div class="stats-title">文章总数</div>
            <div class="stats-value">{{ articlesCount }}</div>
          </el-card>
        </el-col>
        <el-col :span="8">
          <el-card class="stats-card">
            <div class="stats-title">今日访问</div>
            <div class="stats-value">{{ visitsToday }}</div>
          </el-card>
        </el-col>
        <el-col :span="8">
          <el-card class="stats-card">
            <div class="stats-title">总访问量</div>
            <div class="stats-value">{{ totalVisits }}</div>
          </el-card>
        </el-col>
      </el-row>
    </div>

    <div class="recent-articles">
      <h2>最新文章</h2>
      <div v-if="recentArticles.length > 0" class="articles-grid">
        <div v-for="article in recentArticles" :key="article.id" class="article-card">
          <h3>{{ article.title }}</h3>
          <p class="article-meta">发布于: {{ formatDate(article.created_at) }}</p>
          <p class="article-preview">{{ article.content.substring(0, 100) }}...</p>
          <el-button type="primary" size="small" @click="$router.push(`/article/${article.id}`)">阅读全文</el-button>
        </div>
      </div>
      <div v-else class="no-articles">
        <p>暂无文章</p>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import axios from 'axios'

export default {
  name: 'Home',
  setup() {
    const articlesCount = ref(0)
    const visitsToday = ref(0)
    const totalVisits = ref(0)
    const recentArticles = ref([])

    const formatDate = (dateString) => {
      const date = new Date(dateString)
      return date.toLocaleString('zh-CN', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
      })
    }

    onMounted(() => {
      // 获取文章统计数据
      axios.get('/api/get_articles.php')
        .then(response => {
          if (response.data.success) {
            articlesCount.value = response.data.data.length
            recentArticles.value = response.data.data.slice(0, 3)
          }
        })
        .catch(error => {
          console.error('获取文章数据失败:', error)
        })

      // 获取访问统计数据
      axios.get('/api/get_stats.php')
        .then(response => {
          if (response.data.success) {
            visitsToday.value = response.data.data.visits_today || 0
            totalVisits.value = response.data.data.total_visits || 0
          }
        })
        .catch(error => {
          console.error('获取统计数据失败:', error)
        })
    })

    return {
      articlesCount,
      visitsToday,
      totalVisits,
      recentArticles,
      formatDate
    }
  }
}
</script>

<style scoped>
.home {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.welcome-section {
  text-align: center;
  padding: 40px 0;
  background: linear-gradient(135deg, #409eff, #1890ff);
  color: white;
  border-radius: 8px;
  margin-bottom: 30px;
}

.welcome-section h1 {
  font-size: 36px;
  margin-bottom: 15px;
}

.welcome-section p {
  font-size: 18px;
  margin-bottom: 25px;
}

.stats-section {
  margin-bottom: 30px;
}

.stats-card {
  text-align: center;
  padding: 20px 0;
}

.stats-title {
  font-size: 16px;
  color: #606266;
  margin-bottom: 10px;
}

.stats-value {
  font-size: 32px;
  font-weight: bold;
  color: #409eff;
}

.recent-articles h2 {
  font-size: 24px;
  margin-bottom: 20px;
  color: #303133;
}

.articles-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

.article-card {
  background-color: white;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}

.article-card h3 {
  font-size: 18px;
  margin-bottom: 10px;
  color: #303133;
}

.article-meta {
  font-size: 14px;
  color: #909399;
  margin-bottom: 15px;
}

.article-preview {
  color: #606266;
  line-height: 1.6;
  margin-bottom: 15px;
}

.no-articles {
  text-align: center;
  padding: 40px 0;
  color: #909399;
  background-color: white;
  border-radius: 8px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}
</style>
