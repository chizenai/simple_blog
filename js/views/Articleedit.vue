<template>
  <div class="article-edit-container">
    <div class="header">
      <el-button class="back-button" @click="$router.back()">返回</el-button>
      <h1>{{ isEdit ? '编辑文章' : '创建文章' }}</h1>
    </div>

    <el-form 
      ref="formRef" 
      :model="form" 
      :rules="rules" 
      label-width="80px" 
      class="article-form"
    >
      <el-form-item label="标题" prop="title">
        <el-input v-model="form.title" placeholder="请输入文章标题"></el-input>
      </el-form-item>

      <el-form-item label="内容" prop="content">
        <el-input 
          v-model="form.content" 
          type="textarea" 
          :rows="15" 
          placeholder="请输入文章内容"
        ></el-input>
      </el-form-item>

      <el-form-item>
        <el-button type="primary" @click="saveArticle">保存</el-button>
        <el-button @click="$router.back()">取消</el-button>
      </el-form-item>
    </el-form>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import axios from 'axios'

export default {
  name: 'ArticleEdit',
  setup() {
    const router = useRouter()
    const formRef = ref(null)
    const isEdit = ref(false)
    const form = ref({
      id: null,
      title: '',
      content: ''
    })

    const rules = {
      title: [
        { required: true, message: '请输入文章标题', trigger: 'blur' },
        { min: 2, max: 100, message: '标题长度应在2-100个字符之间', trigger: 'blur' }
      ],
      content: [
        { required: true, message: '请输入文章内容', trigger: 'blur' },
        { min: 10, message: '内容至少需要10个字符', trigger: 'blur' }
      ]
    }

    // 获取文章详情（编辑模式下）
    const fetchArticle = () => {
      const articleId = router.currentRoute.value.params.id
      axios.get('/api/get_article.php', {
        params: { id: articleId }
      })
        .then(response => {
          if (response.data.success) {
            form.value = {
              id: response.data.data.id,
              title: response.data.data.title,
              content: response.data.data.content
            }
          } else {
            ElMessage.error('获取文章失败: ' + response.data.message)
            router.push('/articles')
          }
        })
        .catch(error => {
          console.error('获取文章失败:', error)
          ElMessage.error('获取文章失败')
          router.push('/articles')
        })
    }

    // 保存文章
    const saveArticle = () => {
      formRef.value.validate((valid) => {
        if (valid) {
          const url = form.value.id ? '/api/update_article.php' : '/api/add_article.php'

          axios.post(url, form.value)
            .then(response => {
              if (response.data.success) {
                ElMessage.success(response.data.message)
                router.push('/articles')
              } else {
                ElMessage.error(response.data.message)
              }
            })
            .catch(error => {
              console.error('保存文章失败:', error)
              ElMessage.error('保存文章失败')
            })
        }
      })
    }

    onMounted(() => {
      const path = router.currentRoute.value.path
      if (path.includes('/edit')) {
        isEdit.value = true
        fetchArticle()
      }
    })

    return {
      formRef,
      isEdit,
      form,
      rules,
      saveArticle
    }
  }
}
</script>

<style scoped>
.article-edit-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.header {
  margin-bottom: 30px;
  display: flex;
  align-items: center;
}

.back-button {
  margin-right: 15px;
}

.header h1 {
  font-size: 24px;
  color: #303133;
  margin: 0;
}

.article-form {
  background-color: white;
  border-radius: 8px;
  padding: 25px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}

.el-form-item {
  margin-bottom: 20px;
}

.el-textarea {
  font-family: 'Consolas', 'Monaco', monospace;
}
</style>
