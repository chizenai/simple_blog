<template>
  <div class="articles-container">
    <div class="header">
      <h1>文章列表</h1>
      <el-button type="primary" @click="$router.push('/article/create')">创建文章</el-button>
    </div>

    <div v-if="articles.length > 0" class="articles-grid">
      <div v-for="article in articles" :key="article.id" class="article-card">
        <h3>{{ article.title }}</h3>
        <p class="article-meta">
          创建时间: {{ formatDate(article.created_at) }} | 
          更新时间: {{ formatDate(article.updated_at) }}
        </p>
        <p class="article-preview">{{ article.content.substring(0, 100) }}...</p>
        <div class="article-actions">
          <el-button type="primary" size="small" @click="viewArticle(article.id)">查看</el-button>
          <el-button type="success" size="small" @click="editArticle(article.id)">编辑</el-button>
          <el-button type="danger" size="small" @click="deleteArticle(article.id)">删除</el-button>
        </div>
      </div>
    </div>

    <div v-else class="no-articles">
      <el-empty description="暂无文章">
        <el-button type="primary" @click="$router.push('/article/create')">创建第一篇文章</el-button>
      </el-empty>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import axios from 'axios'

export default {
  name: 'Articles',
  setup() {
    const router = useRouter()
    const articles = ref([])

    const formatDate = (dateString) => {
      const date = new Date(dateString)
      return date.toLocaleString('zh-CN', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
      })
    }

    const fetchArticles = () => {
      axios.get('/api/get_articles.php')
        .then(response => {
          if (response.data.success) {
            articles.value = response.data.data
          } else {
            ElMessage.error('获取文章列表失败: ' + response.data.message)
          }
        })
        .catch(error => {
          console.error('获取文章列表失败:', error)
          ElMessage.error('获取文章列表失败')
        })
    }

    const viewArticle = (id) => {
      router.push(`/article/${id}`)
    }

    const editArticle = (id) => {
      router.push(`/article/edit/${id}`)
    }

    const deleteArticle = (id) => {
      ElMessageBox.confirm('确定要删除这篇文章吗？', '提示', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      })
        .then(() => {
          axios.post('/api/delete_article.php', { id })
            .then(response => {
              if (response.data.success) {
                ElMessage.success(response.data.message)
                fetchArticles()
              } else {
                ElMessage.error(response.data.message)
              }
            })
            .catch(error => {
              console.error('删除文章失败:', error)
              ElMessage.error('删除文章失败')
            })
        })
        .catch(() => {
          ElMessage.info('已取消删除')
        })
    }

    onMounted(() => {
      fetchArticles()
    })

    return {
      articles,
      formatDate,
      viewArticle,
      editArticle,
      deleteArticle
    }
  }
}
</script>

<style scoped>
.articles-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.header h1 {
  font-size: 28px;
  color: #303133;
  margin: 0;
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
  transition: transform 0.3s;
}

.article-card:hover {
  transform: translateY(-5px);
}

.article-card h3 {
  font-size: 20px;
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

.article-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.no-articles {
  padding: 40px;
  text-align: center;
  background-color: white;
  border-radius: 8px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}
</style>
