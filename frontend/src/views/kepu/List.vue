<template>
  <div class="kepu-list">
    <div class="container">
      <div class="page-header">
        <h1>中医科普</h1>
        <p>学习中医知识，了解养生保健</p>
      </div>

      <!-- 分类筛选 -->
      <div class="categories">
        <button
            :class="{ active: selectedCategory === null }"
            @click="selectedCategory = null"
        >
          全部
        </button>
        <!-- 🔴 需要连接数据库：获取分类列表 -->
        <button
            v-for="cat in categories"
            :key="cat.id"
            :class="{ active: selectedCategory === cat.id }"
            @click="selectedCategory = cat.id"
        >
          {{ cat.name }}
        </button>
      </div>

      <!-- 搜索和排序 -->
      <div class="controls">
        <div class="search-box">
          <input
              type="text"
              v-model="searchKeyword"
              placeholder="搜索科普文章..."
              @keyup.enter="performSearch"
          >
          <button @click="performSearch">搜索</button>
        </div>
        <div class="sorting">
          <select v-model="sortBy">
            <option value="newest">最新发布</option>
            <option value="popular">最多浏览</option>
            <option value="title">按标题排序</option>
          </select>
        </div>
      </div>

      <!-- 文章列表 -->
      <div v-if="loading" class="loading">加载中...</div>

      <div v-else class="articles-grid">
        <!-- 🔴 需要连接数据库：获取文章列表 -->
        <div class="article-card" v-for="article in articles" :key="article.id">
          <div class="article-image" v-if="article.thumbnail">
            <img :src="article.thumbnail" :alt="article.title">
          </div>
          <div class="article-content">
            <h3>{{ article.title }}</h3>
            <p class="description">{{ article.description }}</p>
            <div class="article-meta">
              <span class="category">{{ article.category_name }}</span>
              <span class="author">{{ article.author }}</span>
              <span class="date">{{ formatDate(article.created_at) }}</span>
              <span class="views">👁️ {{ article.view_count }}</span>
            </div>
            <router-link :to="`/kepu/${article.id}`" class="read-more">阅读全文 →</router-link>
          </div>
        </div>
      </div>

      <!-- 分页 -->
      <div v-if="totalPages > 1" class="pagination">
        <button
            :disabled="currentPage === 1"
            @click="changePage(currentPage - 1)"
        >
          上一页
        </button>

        <button
            v-for="page in pageNumbers"
            :key="page"
            :class="{ active: page === currentPage }"
            @click="changePage(page)"
        >
          {{ page }}
        </button>

        <button
            :disabled="currentPage === totalPages"
            @click="changePage(currentPage + 1)"
        >
          下一页
        </button>

        <span class="page-info">
          第 {{ currentPage }} 页 / 共 {{ totalPages }} 页
        </span>
      </div>

      <!-- 发布按钮（已登录用户可见） -->
      <div v-if="isLoggedIn" class="action-bar">
        <router-link to="/management" class="publish-btn">
          + 发布新文章
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'KepuList',
  data() {
    return {
      loading: false,
      searchKeyword: '',
      selectedCategory: null,
      sortBy: 'newest',
      currentPage: 1,
      pageSize: 12,
      totalPages: 1,
      // 🔴 需要连接数据库：获取文章数据
      articles: [
        {
          id: 1,
          title: '中医养生之道',
          description: '了解中医养生的基本原则和方法',
          thumbnail: '/api/placeholder/300/200',
          category_name: '养生保健',
          author: '中医研究院',
          created_at: '2025-01-15',
          view_count: 1234
        },
        {
          id: 2,
          title: '四季养生要点',
          description: '不同季节的养生方法和注意事项',
          thumbnail: '/api/placeholder/300/200',
          category_name: '季节养生',
          author: '养生协会',
          created_at: '2025-01-14',
          view_count: 892
        }
      ],
      // 🔴 需要连接数据库：获取分类数据
      categories: [
        { id: 1, name: '养生保健' },
        { id: 2, name: '中药知识' },
        { id: 3, name: '针灸推拿' },
        { id: 4, name: '中医内科' },
        { id: 5, name: '中医儿科' }
      ],
      isLoggedIn: false
    }
  },
  computed: {
    pageNumbers() {
      const pages = []
      const start = Math.max(1, this.currentPage - 2)
      const end = Math.min(this.totalPages, start + 4)

      for (let i = start; i <= end; i++) {
        pages.push(i)
      }
      return pages
    }
  },
  mounted() {
    this.loadArticles()
    this.checkLoginStatus()
  },
  watch: {
    selectedCategory() {
      this.currentPage = 1
      this.loadArticles()
    },
    sortBy() {
      this.loadArticles()
    },
    currentPage() {
      this.loadArticles()
    }
  },
  methods: {
    formatDate(dateString) {
      return dateString.split(' ')[0]
    },
    checkLoginStatus() {
      // 🔴 需要连接数据库：检查登录状态
      this.isLoggedIn = !!localStorage.getItem('user')
    },
    async loadArticles() {
      this.loading = true
      try {
        // 🔴 需要连接数据库：调用API获取文章
        // const params = {
        //   page: this.currentPage,
        //   limit: this.pageSize,
        //   category_id: this.selectedCategory,
        //   sort: this.sortBy,
        //   search: this.searchKeyword
        // }
        // const response = await axios.get('/api/kepu.php?action=list', { params })
        // this.articles = response.data.articles
        // this.totalPages = response.data.pagination.pages

        // 模拟加载
        setTimeout(() => {
          this.loading = false
        }, 300)
      } catch (error) {
        console.error('加载文章失败:', error)
        this.loading = false
      }
    },
    performSearch() {
      this.currentPage = 1
      this.loadArticles()
    },
    changePage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page
      }
    }
  }
}
</script>

<style scoped>
.page-header {
  text-align: center;
  margin-bottom: 40px;
}
.page-header h1 {
  color: #1b5e20;
  font-size: 2.5rem;
}
.categories {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 30px;
  justify-content: center;
}
.categories button {
  padding: 8px 20px;
  border: 1px solid #1b5e20;
  background: white;
  color: #1b5e20;
  border-radius: 20px;
  cursor: pointer;
}
.categories button.active {
  background: #1b5e20;
  color: white;
}
.controls {
  display: flex;
  justify-content: space-between;
  margin-bottom: 30px;
  align-items: center;
}
.search-box {
  display: flex;
  gap: 10px;
}
.search-box input {
  padding: 10px 15px;
  border: 1px solid #ddd;
  border-radius: 4px;
  width: 300px;
}
.search-box button {
  padding: 10px 20px;
  background: #1b5e20;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.sorting select {
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
}
.articles-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 30px;
  margin-bottom: 40px;
}
.article-card {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  transition: transform 0.3s;
}
.article-card:hover {
  transform: translateY(-5px);
}
.article-image {
  height: 200px;
  overflow: hidden;
}
.article-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.article-content {
  padding: 20px;
}
.article-content h3 {
  margin-bottom: 10px;
  font-size: 1.2rem;
  line-height: 1.4;
}
.description {
  color: #666;
  margin-bottom: 15px;
  line-height: 1.5;
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}
.article-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  font-size: 0.85rem;
  color: #888;
  margin-bottom: 15px;
}
.category {
  background: #e8f5e9;
  color: #1b5e20;
  padding: 2px 8px;
  border-radius: 12px;
}
.read-more {
  color: #1b5e20;
  text-decoration: none;
  font-weight: 500;
}
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  margin: 40px 0;
}
.pagination button {
  padding: 8px 15px;
  border: 1px solid #ddd;
  background: white;
  border-radius: 4px;
  cursor: pointer;
}
.pagination button.active {
  background: #1b5e20;
  color: white;
  border-color: #1b5e20;
}
.pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
.page-info {
  margin-left: 20px;
  color: #666;
}
.action-bar {
  text-align: center;
  margin-top: 40px;
}
.publish-btn {
  display: inline-block;
  background: #1b5e20;
  color: white;
  padding: 12px 30px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
}
.loading {
  text-align: center;
  padding: 50px;
  color: #666;
}
</style>