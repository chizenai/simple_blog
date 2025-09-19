<template>
  <div class="article-container">
    <div class="article-header">
      <el-button class="back-button" @click="$router.back()">返回</el-button>
      <h1 v-if="article">{{ article.title }}</h1>
      <div v-else class="loading">
        <el-skeleton :rows="3" animated />
      </div>
    </div>

    <div v-if="article" class="article-content">
      <div class="article-meta">
        <span>创建时间: {{ formatDate(article.created_at) }}</span>
        <span v-if="article.updated_at !== article.created_at">
          | 更新时间: {{ formatDate(article.updated_at) }}
        </span>
      </div>

      <div class="article-body">
        <pre>{{ article.content }}</pre>
      </div>

      <div class="article-actions">
        <el-button type="primary" @click="editArticle">编辑文章</el-button>
      </div>
    </div>

    <div v-else-if="error" class="error-message">
      <el-empty description="文章不存在或已被删除">
        <el-button type="primary" @click="$router.push('/articles')">返回文章列表</el-button>
      </el-empty>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import axios from 'axios'

export default {
  name: 'Article',
  setup() {
    const router = useRouter()
    const article = ref(null)
    const error = ref(false)
    const articleId = router.currentRoute.value.params.id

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

    const fetchArticle = () => {
      axios.get('/api/get_article.php', {
        params: { id: articleId }
      })
        .then(response => {
          if (response.data.success) {
            article.value = response.data.data
          } else {
            error.value = true
            ElMessage.error('获取文章失败: ' + response.data.message)
          }
        })
        .catch(error => {
          console.error('获取文章失败:', error)
          error.value = true
          ElMessage.error('获取文章失败')
        })
    }

    const editArticle = () => {
      router.push(`/article/edit/${articleId}`)
    }

    onMounted(() => {
      fetchArticle()
    })

    return {
      article,
      error,
      formatDate,
      editArticle
    }
  }
}
</script>

<style scoped>
.article-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.article-header {
  margin-bottom: 30px;
}

.back-button {
  margin-bottom: 15px;
}

.article-header h1 {
  font-size: 28px;
  color: #303133;
  margin: 0;
  padding-bottom: 15px;
  border-bottom: 1px solid #ebeef5;
}

.article-meta {
  color: #909399;
  font-size: 14px;
  margin-bottom: 20px;
}

.article-body {
  background-color: white;
  border-radius: 8px;
  padding: 25px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
  margin-bottom: 20px;
  line-height: 1.8;
  white-space: pre-wrap;
  font-size: 16px;
  color: #303133;
}

.article-actions {
  display: flex;
  justify-content: flex-end;
}

.error-message {
  padding: 40px;
  text-align: center;
  background-color: white;
  border-radius: 8px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}

.loading {
  padding: 20px 0;
}
</style>
