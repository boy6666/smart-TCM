<template>
  <div class="kepu-detail">
    <div class="container">
      <!-- 返回按钮 -->
      <button class="back-btn" @click="$router.back()">← 返回</button>

      <!-- 🔴 这里需要连接数据库：从后端获取具体文章内容 -->
      <div class="article-content" v-if="article">
        <h1 class="article-title">{{ article.title }}</h1>

        <div class="article-meta">
          <span>来源：{{ article.source }}</span>
          <span>发布时间：{{ article.date }}</span>
          <span>分类：{{ article.category }}</span>
        </div>

        <div class="article-image">
          <img :src="article.image" :alt="article.title">
        </div>

        <div class="article-body">
          <!-- 🔴 文章内容应从数据库获取 -->
          <p>这里是文章详细内容...</p>
          <p>中医养生强调顺应自然、调和阴阳、平衡五行...</p>
        </div>

        <!-- 用户评论区域（需要登录） -->
        <div class="comments-section" v-if="isLoggedIn">
          <h3>评论</h3>
          <!-- 🔴 这里需要连接数据库：获取和提交评论 -->
          <div class="comment-form">
            <textarea v-model="newComment" placeholder="请输入评论..."></textarea>
            <button @click="submitComment">提交评论</button>
          </div>
        </div>
        <div v-else class="login-prompt">
          <p>登录后即可查看和发表评论</p>
          <router-link to="/login">立即登录</router-link>
        </div>
      </div>

      <div v-else class="loading">
        加载中...
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'KepuDetail',
  data() {
    return {
      article: null,
      newComment: '',
      isLoggedIn: false,
      comments: []
    }
  },
  mounted() {
    this.loadArticleDetail()
    this.checkLoginStatus()
  },
  methods: {
    loadArticleDetail() {
      const articleId = this.$route.params.id
      // 🔴 这里需要连接数据库：调用API获取文章详情
      // 示例：axios.get(`/api/kepu.php?action=detail&id=${articleId}`)

      // 静态数据
      this.article = {
        id: articleId,
        title: '中医养生之道',
        source: '中医研究院',
        date: '2025-01-15',
        category: '养生保健',
        image: '/api/placeholder/800/400'
      }
    },
    checkLoginStatus() {
      // 🔴 这里需要连接数据库：检查用户是否登录
      this.isLoggedIn = !!localStorage.getItem('user')
    },
    submitComment() {
      if (!this.newComment.trim()) return
      // 🔴 这里需要连接数据库：提交评论到后端
      console.log('提交评论:', this.newComment)
      this.newComment = ''
    }
  }
}
</script>
