<template>
  <div class="home-page">
    <!-- 🔴 顶部导航栏 -->
    <header class="main-header">
      <div class="container">
        <div class="header-content">
          <!-- Logo区域 -->
          <div class="logo-section">
            <div class="logo">
              <span class="logo-icon">🌿</span>
              <div class="logo-text">
                <h1>智慧中医</h1>
                <p>Wisdom TCM Platform</p>
              </div>
            </div>
          </div>

          <!-- 主导航 -->
          <nav class="main-nav">
            <router-link to="/" class="nav-item active">
              <i class="nav-icon">🏠</i>
              <span>首页</span>
            </router-link>
            <router-link to="/kepu" class="nav-item">
              <i class="nav-icon">📚</i>
              <span>中医科普</span>
            </router-link>
            <router-link to="/herbs" class="nav-item">
              <i class="nav-icon">🌱</i>
              <span>中药库</span>
            </router-link>
            <router-link to="/search" class="nav-item">
              <i class="nav-icon">🔍</i>
              <span>搜索</span>
            </router-link>
          </nav>

          <!-- 用户操作区 -->
          <div class="user-section">
            <!-- 搜索框 -->
            <div class="search-box">
              <input
                  type="text"
                  v-model="searchKeyword"
                  placeholder="搜索中医知识..."
                  @keyup.enter="handleSearch"
              >
              <button @click="handleSearch" class="search-btn">
                <i class="search-icon">🔍</i>
              </button>
            </div>

            <!-- 用户信息（登录后显示） -->
            <div v-if="user" class="user-info">
              <div class="user-avatar">
                <img :src="user.avatar || '/default-avatar.png'" :alt="user.username">
                <span class="username">{{ user.username }}</span>
              </div>
            </div>

            <!-- 登录注册按钮（未登录显示） -->
            <div v-else class="auth-buttons">
              <button @click="$router.push('/login')" class="btn-login">登录</button>
              <button @click="$router.push('/register')" class="btn-register">注册</button>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- 🔴 英雄区域（大图展示区域） -->
    <section class="hero-section">
      <div class="container">
        <div class="hero-content">
          <div class="hero-text">
            <h2 class="hero-title">
              传承中医智慧
              <span class="highlight">守护健康生活</span>
            </h2>
            <p class="hero-subtitle">
              探索千年中医文化，学习养生保健知识，<br>
              掌握中药功效用法，体验智能中医服务
            </p>
            <div class="hero-actions">
              <button @click="$router.push('/kepu')" class="btn-primary">
                <i>📚</i> 开始学习
              </button>
              <button @click="$router.push('/herbs')" class="btn-secondary">
                <i>🌿</i> 探索中药
              </button>
            </div>
          </div>
          <div class="hero-image">
            <div class="image-placeholder">
              <div class="chinese-character">醫</div>
              <div class="herb-pattern"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 🔴 特色功能区域 -->
    <section class="features-section">
      <div class="container">
        <div class="section-header">
          <h3 class="section-title">平台特色</h3>
          <p class="section-subtitle">全方位的中医学习与管理体验</p>
        </div>
        <div class="features-grid">
          <div class="feature-card" v-for="feature in features" :key="feature.id">
            <div class="feature-icon" :style="{ backgroundColor: feature.color }">
              <i>{{ feature.icon }}</i>
            </div>
            <h4 class="feature-title">{{ feature.title }}</h4>
            <p class="feature-desc">{{ feature.description }}</p>
            <router-link :to="feature.link" class="feature-link">
              了解更多 →
            </router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- 🔴 最新中医科普区域 -->
    <section class="articles-section">
      <div class="container">
        <div class="section-header">
          <h3 class="section-title">最新中医科普</h3>
          <router-link to="/kepu" class="view-all">
            查看全部 <i>→</i>
          </router-link>
        </div>
        <div class="articles-grid">
          <!-- 🔴 数据库交互点：这里的数据应该从后端API获取 -->
          <article class="article-card" v-for="article in articles" :key="article.id">
            <div class="article-image">
              <img :src="article.image || '/api/placeholder/400/250'" :alt="article.title">
              <div class="article-category">{{ article.category }}</div>
            </div>
            <div class="article-content">
              <div class="article-meta">
                <span class="article-author">{{ article.author }}</span>
                <span class="article-date">{{ article.created_at }}</span>
              </div>
              <h4 class="article-title">{{ article.title }}</h4>
              <p class="article-excerpt">{{ article.excerpt }}</p>
              <div class="article-footer">
                <div class="article-stats">
                  <span class="stat-item"><i>👁️</i> {{ article.views }}浏览</span>
                  <span class="stat-item"><i>💬</i> {{ article.comments || 0 }}评论</span>
                </div>
                <button @click="viewArticle(article.id)" class="btn-read">
                  阅读全文
                </button>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 🔴 热门中药区域 -->
    <section class="herbs-section">
      <div class="container">
        <div class="section-header">
          <h3 class="section-title">热门中药推荐</h3>
          <router-link to="/herbs" class="view-all">
            查看全部 <i>→</i>
          </router-link>
        </div>
        <div class="herbs-slider">
          <!-- 🔴 数据库交互点：这里的数据应该从后端API获取 -->
          <div class="herb-card" v-for="herb in herbs" :key="herb.id">
            <div class="herb-image">
              <img :src="herb.image" :alt="herb.name">
            </div>
            <div class="herb-content">
              <div class="herb-header">
                <h4 class="herb-name">{{ herb.name }}</h4>
                <span class="herb-latin">{{ herb.latin }}</span>
              </div>
              <p class="herb-alias">{{ herb.alias }}</p>
              <div class="herb-properties">
                <div class="property">
                  <span class="property-label">性味</span>
                  <span class="property-value">{{ herb.properties.taste }}</span>
                </div>
                <div class="property">
                  <span class="property-label">归经</span>
                  <span class="property-value">{{ herb.properties.channels }}</span>
                </div>
              </div>
              <p class="herb-effic">{{ herb.efficacy }}</p>
              <div class="herb-actions">
                <button @click="viewHerb(herb.id)" class="btn-detail">
                  查看详情
                </button>
                <button v-if="user" @click="toggleFavorite(herb.id)" class="btn-favorite">
                  <i>{{ isFavorite(herb.id) ? '❤️' : '🤍' }}</i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 统计数据区域 -->
    <section class="stats-section">
      <div class="container">
        <div class="stats-grid">
          <div class="stat-item">
            <div class="stat-number">1,234+</div>
            <div class="stat-label">中医科普文章</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">500+</div>
            <div class="stat-label">中药材库</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">10,000+</div>
            <div class="stat-label">注册用户</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">在线服务</div>
          </div>
        </div>
      </div>
    </section>

    <!-- 🔴 底部行动号召区域 -->
    <section class="cta-section">
      <div class="container">
        <div class="cta-content">
          <h3 class="cta-title">立即加入智慧中医平台</h3>
          <p class="cta-text">开启你的中医学习之旅，传承千年智慧，守护家人健康</p>
          <div class="cta-actions">
            <button @click="$router.push('/register')" class="btn-cta-primary">
              免费注册
            </button>
            <button @click="$router.push('/login')" class="btn-cta-secondary">
              立即登录
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- 页脚 -->
    <footer class="main-footer">
      <div class="container">
        <div class="footer-content">
          <div class="footer-section">
            <div class="footer-logo">
              <span class="logo-icon">🌿</span>
              <div class="logo-text">
                <h4>智慧中医</h4>
                <p>Wisdom TCM</p>
              </div>
            </div>
            <p class="footer-desc">
              传承中医文化，弘扬传统医学，<br>
              为您的健康保驾护航。
            </p>
          </div>

          <div class="footer-section">
            <h5 class="footer-title">快速链接</h5>
            <ul class="footer-links">
              <li><router-link to="/">首页</router-link></li>
              <li><router-link to="/kepu">中医科普</router-link></li>
              <li><router-link to="/herbs">中药库</router-link></li>
              <li><router-link to="/search">搜索</router-link></li>
            </ul>
          </div>

          <div class="footer-section">
            <h5 class="footer-title">联系我们</h5>
            <ul class="contact-info">
              <li><i>📍</i> 北京市朝阳区中医路123号</li>
              <li><i>📞</i> 400-123-4567</li>
              <li><i>📧</i> contact@tcm.com</li>
            </ul>
          </div>
        </div>

        <div class="footer-bottom">
          <p class="copyright">
            © 2025 智慧中医平台 版权所有
          </p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import kepuApi from '@/api/kepu'
import herbsApi from '@/api/herbs'
import axios from 'axios'

export default {
  name: 'Home',
  data() {
    return {
      searchKeyword: '',
      // 🔴 数据库交互点：用户信息（登录后应从后端API获取）
      user: null, // 实际应该从: /api/auth.php?action=check 获取

      // 🔴 数据库交互点：特色功能（静态数据，一般不需要修改）
      features: [
        {
          id: 1,
          icon: '📚',
          title: '中医知识库',
          description: '系统学习中医理论，掌握养生保健知识',
          color: '#e8f5e9',
          link: '/kepu'
        },
        {
          id: 2,
          icon: '🌿',
          title: '中药查询',
          description: '快速查找中药功效、用法及配伍禁忌',
          color: '#f1f8e9',
          link: '/herbs'
        },
        {
          id: 3,
          icon: '🔍',
          title: '智能搜索',
          description: '精准搜索中医知识和中药信息',
          color: '#fff3e0',
          link: '/search'
        },
        {
          id: 4,
          icon: '👤',
          title: '个性化学习',
          description: '根据个人需求定制学习路径和内容',
          color: '#fce4ec',
          link: '/profile'
        }
      ],

      // 🔴 数据库交互点：文章数据（应从后端API获取）
      articles: [], // 从/api/kepu.php?action=list获取浏览量前6的文章

      // 🔴 数据库交互点：中药数据（应从后端API获取）
      herbs: [], // 从/api/herbs.php?action=listhot获取热门中药

      // 🔴 数据库交互点：用户收藏（登录用户应从后端API获取）
      // 应该调用: /api/users.php?action=favorites
      favorites: [1, 3] // 用户收藏的中药ID
    }
  },
  mounted() {
    // 🔴 数据库交互点：页面加载时检查用户登录状态
    // 实际应该调用: axios.get('/api/auth.php?action=check')
    this.checkLoginStatus()

    // 🔴 数据库交互点：页面加载时获取首页数据
    this.loadHomeData()
  },
  methods: {
    // 🔴 数据库交互点：检查用户登录状态
    checkLoginStatus() {
      // 实际代码：
      // try {
      //   const response = await axios.get('/api/auth.php?action=check')
      //   if (response.data.isLoggedIn) {
      //     this.user = response.data.user
      //     // 如果用户已登录，加载收藏数据
      //     this.loadFavorites()
      //   }
      // } catch (error) {
      //   console.error('检查登录状态失败:', error)
      // }

      // 静态模拟：检查本地存储
      const userData = localStorage.getItem('user')
      if (userData) {
        this.user = JSON.parse(userData)
      }
    },

    // 🔴 数据库交互点：加载首页数据
    async loadHomeData() {
      try {
        console.log('开始加载首页数据...')
        
        // 直接测试API URL
        const articlesUrl = 'http://localhost/smart-tcm/backend/api/kepu.php?action=list&limit=6&sort=views&order=DESC'
        const herbsUrl = 'http://localhost/smart-tcm/backend/api/herbs.php?action=listhot&limit=4'
        
        console.log('请求文章URL:', articlesUrl)
        const articlesRes = await axios.get(articlesUrl)
        console.log('文章API请求结果:', articlesRes.data)
        
        if (articlesRes.data.success) {
          this.articles = articlesRes.data.articles
          console.log('文章数据:', this.articles)
        } else {
          console.error('文章API返回失败:', articlesRes.data.message)
          this.articles = []
        }
        
        console.log('请求中药URL:', herbsUrl)
        const herbsRes = await axios.get(herbsUrl)
        console.log('中药API请求结果:', herbsRes.data)
        
        if (herbsRes.data.success) {
          this.herbs = herbsRes.data.herbs.map(herb => ({
            id: herb.id,
            name: herb.name,
            latin: herb.latin,
            alias: herb.alias,
            efficacy: herb.efficacy,
            properties: {
              taste: herb.taste,
              channels: herb.channels
            },
            image: herb.image || '/api/placeholder/150/150'
          }))
          console.log('中药数据:', this.herbs)
        } else {
          console.error('中药API返回失败:', herbsRes.data.message)
          this.herbs = []
        }
      } catch (error) {
        console.error('加载首页数据失败:', error)
        console.error('错误名称:', error.name)
        console.error('错误消息:', error.message)
        console.error('错误堆栈:', error.stack)
        console.error('响应数据:', error.response?.data)
        console.error('响应状态:', error.response?.status)
        console.error('响应头:', error.response?.headers)
        console.error('请求配置:', error.config)
        
        this.articles = []
        this.herbs = []
      }
    },

    // 🔴 数据库交互点：加载用户收藏
    async loadFavorites() {
      // 实际代码：
      // if (!this.user) return
      // try {
      //   const response = await axios.get('/api/users.php?action=favorites')
      //   if (response.data.success) {
      //     this.favorites = response.data.favorites
      //   }
      // } catch (error) {
      //   console.error('加载收藏失败:', error)
      // }
    },

    // 搜索功能
    handleSearch() {
      if (this.searchKeyword.trim()) {
        this.$router.push({
          path: '/search',
          query: { keyword: this.searchKeyword }
        })
        this.searchKeyword = ''
      }
    },

    // 查看文章详情
    viewArticle(id) {
      this.$router.push(`/kepu/${id}`)
    },

    // 查看中药详情
    viewHerb(id) {
      this.$router.push(`/herbs/${id}`)
    },

    // 🔴 数据库交互点：添加/移除收藏
    toggleFavorite(herbId) {
      // 实际代码：
      // if (!this.user) {
      //   this.$router.push('/login')
      //   return
      // }
      //
      // try {
      //   const response = await axios.post('/api/users.php?action=toggle_favorite', {
      //     item_id: herbId,
      //     item_type: 'herb'
      //   })
      //   if (response.data.success) {
      //     // 更新本地收藏状态
      //     if (this.isFavorite(herbId)) {
      //       this.favorites = this.favorites.filter(id => id !== herbId)
      //     } else {
      //       this.favorites.push(herbId)
      //     }
      //   }
      // } catch (error) {
      //   console.error('收藏操作失败:', error)
      // }

      // 静态模拟
      if (this.isFavorite(herbId)) {
        this.favorites = this.favorites.filter(id => id !== herbId)
      } else {
        this.favorites.push(herbId)
      }
    },

    // 检查是否已收藏
    isFavorite(id) {
      return this.favorites.includes(id)
    }
  }
}
</script>

<style scoped>
/* ==================== 基础样式 ==================== */
.home-page {
  font-family: 'PingFang SC', 'Microsoft YaHei', sans-serif;
  color: #333;
  line-height: 1.6;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

/* ==================== 顶部导航栏样式 ==================== */
.main-header {
  background: white;
  box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
  position: sticky;
  top: 0;
  z-index: 1000;
}

.header-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 15px 0;
}

/* Logo样式 */
.logo-section {
  flex: 1;
}

.logo {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-icon {
  font-size: 32px;
  color: #1b5e20;
}

.logo-text h1 {
  font-size: 24px;
  font-weight: 600;
  color: #1b5e20;
  margin: 0;
  font-family: '楷体', 'STKaiti', serif;
}

.logo-text p {
  font-size: 12px;
  color: #666;
  margin: 2px 0 0;
  opacity: 0.7;
}

/* 主导航样式 */
.main-nav {
  display: flex;
  gap: 40px;
  flex: 2;
  justify-content: center;
}

.nav-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-decoration: none;
  color: #666;
  transition: all 0.3s ease;
  padding: 8px 16px;
  border-radius: 8px;
}

.nav-item:hover,
.nav-item.active {
  color: #1b5e20;
  background: rgba(27, 94, 32, 0.05);
}

.nav-icon {
  font-size: 20px;
  margin-bottom: 4px;
}

.nav-item span {
  font-size: 14px;
  font-weight: 500;
}

/* 用户操作区样式 */
.user-section {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 20px;
}

.search-box {
  position: relative;
  flex: 1;
  max-width: 300px;
}

.search-box input {
  width: 100%;
  padding: 10px 15px;
  padding-right: 40px;
  border: 1px solid #e0e0e0;
  border-radius: 20px;
  font-size: 14px;
  transition: all 0.3s ease;
}

.search-box input:focus {
  outline: none;
  border-color: #1b5e20;
  box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.1);
}

.search-btn {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  color: #666;
}

/* 登录注册按钮 */
.auth-buttons {
  display: flex;
  gap: 10px;
}

.btn-login,
.btn-register {
  padding: 8px 20px;
  border-radius: 20px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-login {
  background: white;
  border: 1px solid #1b5e20;
  color: #1b5e20;
}

.btn-register {
  background: #1b5e20;
  border: 1px solid #1b5e20;
  color: white;
}

.btn-login:hover {
  background: rgba(27, 94, 32, 0.05);
}

.btn-register:hover {
  background: #2e7d32;
}

/* 用户头像 */
.user-info {
  display: flex;
  align-items: center;
}

.user-avatar {
  display: flex;
  align-items: center;
  gap: 10px;
}

.user-avatar img {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #e0e0e0;
}

.username {
  font-size: 14px;
  font-weight: 500;
  color: #333;
}

/* ==================== 英雄区域样式 ==================== */
.hero-section {
  background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
  color: white;
  padding: 80px 0;
  position: relative;
  overflow: hidden;
}

.hero-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.hero-content {
  display: flex;
  align-items: center;
  gap: 60px;
  position: relative;
  z-index: 1;
}

.hero-text {
  flex: 1;
}

.hero-title {
  font-size: 48px;
  font-weight: 700;
  line-height: 1.2;
  margin-bottom: 20px;
}

.highlight {
  color: #fff9c4;
  display: block;
  font-family: '楷体', 'STKaiti', serif;
}

.hero-subtitle {
  font-size: 18px;
  opacity: 0.9;
  margin-bottom: 30px;
  line-height: 1.6;
}

.hero-actions {
  display: flex;
  gap: 20px;
}

.btn-primary,
.btn-secondary {
  padding: 14px 32px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: all 0.3s ease;
}

.btn-primary {
  background: white;
  color: #1b5e20;
  border: none;
}

.btn-secondary {
  background: transparent;
  color: white;
  border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-primary:hover {
  background: #f5f5f5;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.btn-secondary:hover {
  background: rgba(255, 255, 255, 0.1);
  border-color: white;
  transform: translateY(-2px);
}

/* 英雄图片区域 */
.hero-image {
  flex: 1;
  display: flex;
  justify-content: center;
}

.image-placeholder {
  width: 300px;
  height: 300px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  border: 2px solid rgba(255, 255, 255, 0.2);
}

.chinese-character {
  font-size: 120px;
  font-family: '楷体', 'STKaiti', serif;
  color: rgba(255, 255, 255, 0.8);
  z-index: 1;
}

.herb-pattern {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-image:
      radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.1) 2px, transparent 2px),
      radial-gradient(circle at 80% 70%, rgba(255, 255, 255, 0.1) 2px, transparent 2px),
      radial-gradient(circle at 40% 80%, rgba(255, 255, 255, 0.1) 2px, transparent 2px);
  background-size: 100px 100px;
}

/* ==================== 特色功能区域样式 ==================== */
.features-section {
  padding: 80px 0;
  background: #fafafa;
}

.section-header {
  text-align: center;
  margin-bottom: 50px;
}

.section-title {
  font-size: 36px;
  font-weight: 600;
  color: #1b5e20;
  margin-bottom: 10px;
}

.section-subtitle {
  font-size: 18px;
  color: #666;
  max-width: 600px;
  margin: 0 auto;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
}

.feature-card {
  background: white;
  border-radius: 12px;
  padding: 30px;
  text-align: center;
  transition: all 0.3s ease;
  border: 1px solid #f0f0f0;
}

.feature-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
  border-color: #1b5e20;
}

.feature-icon {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 30px;
}

.feature-title {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 12px;
  color: #333;
}

.feature-desc {
  color: #666;
  margin-bottom: 20px;
  line-height: 1.6;
}

.feature-link {
  color: #1b5e20;
  text-decoration: none;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  transition: gap 0.3s ease;
}

.feature-link:hover {
  gap: 10px;
}

/* ==================== 文章区域样式 ==================== */
.articles-section {
  padding: 80px 0;
}

.view-all {
  color: #1b5e20;
  text-decoration: none;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

.articles-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 30px;
}

.article-card {
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease;
}

.article-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
}

.article-image {
  position: relative;
  height: 200px;
  overflow: hidden;
}

.article-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.article-card:hover .article-image img {
  transform: scale(1.05);
}

.article-category {
  position: absolute;
  top: 15px;
  left: 15px;
  background: rgba(27, 94, 32, 0.9);
  color: white;
  padding: 5px 12px;
  border-radius: 15px;
  font-size: 12px;
  font-weight: 500;
}

.article-content {
  padding: 25px;
}

.article-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
  font-size: 14px;
  color: #888;
}

.article-title {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 12px;
  color: #333;
  line-height: 1.4;
}

.article-excerpt {
  color: #666;
  margin-bottom: 20px;
  line-height: 1.6;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.article-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.article-stats {
  display: flex;
  gap: 20px;
}

.stat-item {
  display: flex;
  align-items: center;
  gap: 5px;
  color: #888;
  font-size: 14px;
}

.btn-read {
  background: #1b5e20;
  color: white;
  border: none;
  padding: 8px 20px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
}

.btn-read:hover {
  background: #2e7d32;
  transform: translateY(-1px);
}

/* ==================== 中药区域样式 ==================== */
.herbs-section {
  padding: 80px 0;
  background: #f8f9fa;
}

.herbs-slider {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
}

.herb-card {
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
  transition: all 0.3s ease;
}

.herb-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.herb-image {
  height: 200px;
  overflow: hidden;
}

.herb-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.herb-card:hover .herb-image img {
  transform: scale(1.05);
}

.herb-content {
  padding: 20px;
}

.herb-header {
  margin-bottom: 10px;
}

.herb-name {
  font-size: 20px;
  font-weight: 600;
  color: #1b5e20;
  margin: 0 0 5px 0;
}

.herb-latin {
  font-size: 12px;
  color: #888;
  font-style: italic;
  display: block;
}

.herb-alias {
  color: #666;
  font-size: 14px;
  margin-bottom: 15px;
  padding-bottom: 15px;
  border-bottom: 1px solid #eee;
}

.herb-properties {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
  margin-bottom: 15px;
}

.property {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 12px;
  background: #f8f9fa;
  border-radius: 6px;
}

.property-label {
  font-size: 12px;
  color: #888;
  font-weight: 500;
}

.property-value {
  font-size: 14px;
  color: #333;
  font-weight: 500;
}

.herb-effic {
  color: #666;
  font-size: 14px;
  line-height: 1.5;
  margin-bottom: 20px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.herb-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.btn-detail {
  background: #1b5e20;
  color: white;
  border: none;
  padding: 8px 20px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
}

.btn-detail:hover {
  background: #2e7d32;
  transform: translateY(-1px);
}

.btn-favorite {
  background: none;
  border: 1px solid #e0e0e0;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.btn-favorite:hover {
  background: #fff5f5;
  border-color: #ff6b6b;
}

/* ==================== 统计数据区域样式 ==================== */
.stats-section {
  padding: 60px 0;
  background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
  color: white;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 30px;
  text-align: center;
}

.stat-item {
  padding: 20px;
}

.stat-number {
  font-size: 48px;
  font-weight: 700;
  margin-bottom: 10px;
  color: #fff9c4;
  font-family: 'Arial', sans-serif;
}

.stat-label {
  font-size: 16px;
  opacity: 0.9;
}

/* ==================== CTA区域样式 ==================== */
.cta-section {
  padding: 80px 0;
  background: #f8f9fa;
}

.cta-content {
  text-align: center;
  max-width: 600px;
  margin: 0 auto;
}

.cta-title {
  font-size: 36px;
  font-weight: 600;
  color: #1b5e20;
  margin-bottom: 20px;
}

.cta-text {
  font-size: 18px;
  color: #666;
  margin-bottom: 40px;
  line-height: 1.6;
}

.cta-actions {
  display: flex;
  gap: 20px;
  justify-content: center;
}

.btn-cta-primary,
.btn-cta-secondary {
  padding: 16px 40px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-cta-primary {
  background: #1b5e20;
  color: white;
  border: none;
}

.btn-cta-secondary {
  background: white;
  color: #1b5e20;
  border: 2px solid #1b5e20;
}

.btn-cta-primary:hover {
  background: #2e7d32;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(27, 94, 32, 0.3);
}

.btn-cta-secondary:hover {
  background: #f0f9f1;
  transform: translateY(-2px);
}

/* ==================== 页脚样式 ==================== */
.main-footer {
  background: #263238;
  color: #fff;
  padding: 60px 0 30px;
}

.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 40px;
  margin-bottom: 40px;
}

.footer-logo {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
}

.footer-logo .logo-icon {
  font-size: 28px;
}

.footer-logo h4 {
  font-size: 20px;
  font-weight: 600;
  margin: 0 0 5px 0;
  font-family: '楷体', 'STKaiti', serif;
}

.footer-logo p {
  font-size: 12px;
  opacity: 0.7;
  margin: 0;
}

.footer-desc {
  font-size: 14px;
  line-height: 1.6;
  opacity: 0.8;
  max-width: 300px;
}

.footer-title {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 20px;
  color: #fff9c4;
}

.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 12px;
}

.footer-links a {
  color: #ccc;
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-links a:hover {
  color: #4caf50;
}

.contact-info {
  list-style: none;
  padding: 0;
}

.contact-info li {
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  opacity: 0.8;
}

.footer-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  padding-top: 30px;
  text-align: center;
}

.copyright {
  font-size: 14px;
  opacity: 0.6;
}

/* ==================== 响应式设计 ==================== */
@media (max-width: 768px) {
  .header-content {
    flex-direction: column;
    gap: 20px;
  }

  .main-nav {
    gap: 15px;
  }

  .hero-content {
    flex-direction: column;
    text-align: center;
  }

  .hero-title {
    font-size: 36px;
  }

  .hero-actions {
    justify-content: center;
    flex-wrap: wrap;
  }

  .articles-grid {
    grid-template-columns: 1fr;
  }

  .herbs-slider {
    grid-template-columns: 1fr;
  }

  .cta-actions {
    flex-direction: column;
    align-items: center;
  }

  .footer-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
}

@media (max-width: 480px) {
  .nav-item span {
    display: none;
  }

  .nav-icon {
    font-size: 24px;
  }

  .hero-title {
    font-size: 28px;
  }

  .hero-subtitle {
    font-size: 16px;
  }

  .section-title {
    font-size: 28px;
  }

  .stat-number {
    font-size: 36px;
  }
}
</style>