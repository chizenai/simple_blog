// Vue应用
new Vue({
    el: '#app',
    data: {
        view: 'list', // list, detail, create, edit
        articles: [],
        currentArticle: null,
        form: {
            id: null,
            title: '',
            content: ''
        }
    },
    mounted() {
        // 页面加载时获取文章列表
        this.getArticles();
    },
    methods: {
        // 格式化日期
        formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString('zh-CN', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        // 获取文章列表
        getArticles() {
            axios.get('get_articles.php')
                .then(response => {
                    if (response.data.success) {
                        this.articles = response.data.data;
                    } else {
                        this.$message.error('获取文章列表失败: ' + response.data.message);
                    }
                })
                .catch(error => {
                    console.error('获取文章列表时发生错误:', error);
                    this.$message.error('获取文章列表失败');
                });
        },

        // 获取单篇文章详情
        getArticleDetail(id) {
            // 首先将currentArticle设为null，避免旧数据显示
            this.currentArticle = null;
            axios.get('get_article.php', {
                params: {
                    id: id
                }
            })
            .then(response => {
                if (response.data.success) {
                    this.currentArticle = response.data.data;
                } else {
                    this.$message.error('获取文章详情失败: ' + response.data.message);
                    this.currentArticle = null;
                }
            })
            .catch(error => {
                console.error('获取文章详情时发生错误:', error);
                this.$message.error('获取文章详情失败');
                this.currentArticle = null;
            });
        },

        // 显示文章列表
        showArticleList() {
            this.view = 'list';
            this.getArticles();
        },

        // 显示文章详情
        showArticleDetail(id) {
            this.view = 'detail';
            // 确保视图切换完成后再获取数据
            const self = this;
            setTimeout(function() {
                self.getArticleDetail(id);
            }, 100);
        },

        // 显示创建文章表单
        showCreateForm() {
            this.view = 'create';
            this.form = {
                id: null,
                title: '',
                content: ''
            };
        },

        // 显示编辑文章表单
        showEditForm(id) {
            // 查找要编辑的文章
            const article = this.articles.find(a => a.id === id);
            if (article) {
                this.view = 'edit';
                this.form = {
                    id: article.id,
                    title: article.title,
                    content: article.content
                };
            } else {
                this.$message.error('未找到要编辑的文章');
            }
        },

        // 保存文章（创建或更新）
        saveArticle() {
            if (!this.form.title || !this.form.content) {
                this.$message.warning('标题和内容不能为空');
                return;
            }

            let url = '';
            if (this.view === 'create') {
                url = 'add_article.php';
            } else {
                url = 'update_article.php';
            }

            axios.post(url, this.form)
                .then(response => {
                    if (response.data.success) {
                        this.$message.success(response.data.message);
                        this.showArticleList();
                    } else {
                        this.$message.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.error('保存文章时发生错误:', error);
                    this.$message.error('保存文章失败');
                });
        },

        // 删除文章
        deleteArticle(id) {
            this.$confirm('确定要删除这篇文章吗？', '提示', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'warning'
            })
            .then(() => {
                axios.post('delete_article.php', {
                    id: id
                })
                .then(response => {
                    if (response.data.success) {
                        this.$message.success(response.data.message);
                        this.getArticles();
                    } else {
                        this.$message.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.error('删除文章时发生错误:', error);
                    this.$message.error('删除文章失败');
                });
            })
            .catch(() => {
                this.$message.info('已取消删除');
            });
        }
    }
});