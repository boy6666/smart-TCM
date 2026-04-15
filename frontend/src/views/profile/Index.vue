<template>
  <div class="profile">
    <div class="container">
      <div class="profile-header">
        <h1>个人中心</h1>
        <router-link to="/">返回首页</router-link>
      </div>

      <div class="profile-content">
        <!-- 左侧菜单 -->
        <div class="sidebar">
          <div class="user-info">
            <div class="avatar">
              <img :src="user.avatar || '/default-avatar.png'" alt="用户头像">
            </div>
            <h3>{{ user.username }}</h3>
            <p>{{ user.email }}</p>
          </div>

          <nav class="profile-nav">
            <a :class="{ active: activeTab === 'info' }" @click="activeTab = 'info'">
              <span>👤</span> 个人信息
            </a>
            <a :class="{ active: activeTab === 'kepu' }" @click="activeTab = 'kepu'">
              <span>📚</span> 我的科普
            </a>
            <a :class="{ active: activeTab === 'fav' }" @click="activeTab = 'fav'">
              <span>❤️</span> 我的收藏
            </a>
            <a :class="{ active: activeTab === 'history' }" @click="activeTab = 'history'">
              <span>🕒</span> 浏览历史
            </a>
            <a :class="{ active: activeTab === 'security' }" @click="activeTab = 'security'">
              <span>🔒</span> 账户安全
            </a>
          </nav>
        </div>

        <!-- 右侧内容 -->
        <div class="main-content">
          <!-- 个人信息 -->
          <div v-if="activeTab === 'info'" class="tab-content">
            <h2>个人信息</h2>
            <div class="info-form">
              <div class="form-group">
                <label>用户名</label>
                <input type="text" v-model="userForm.username" disabled>
              </div>
              <div class="form-group">
                <label>邮箱</label>
                <input type="email" v-model="userForm.email">
              </div>
              <div class="form-group">
                <label>常用地址</label>
                <input type="text" v-model="userForm.address" placeholder="请输入您的常用地址">
              </div>
              <div class="form-group">
                <label>个人简介</label>
                <textarea v-model="userForm.bio" placeholder="介绍一下自己..."></textarea>
              </div>
              <button @click="updateProfile" class="save-btn">保存修改</button>
            </div>
          </div>

          <!-- 我的科普 -->
          <div v-if="activeTab === 'kepu'" class="tab-content">
            <h2>我的科普文章</h2>
            <div class="action-bar">
              <router-link to="/management" class="btn-primary">+ 发布新文章</router-link>
            </div>

            <div v-if="myArticles.length === 0" class="empty-state">
              <p>你还没有发布过文章</p>
              <router-link to="/management" class="btn">去发布</router-link>
            </div>

            <div v-else class="articles-list">
              <div class="article-item" v-for="article in myArticles" :key="article.id">
                <div class="article-info">
                  <h3>{{ article.title }}</h3>
                  <p>{{ article.description }}</p>
                  <div class="article-meta">
                    <span>状态: {{ getStatusText(article.status) }}</span>
                    <span>发布时间: {{ article.created_at }}</span>
                    <span>浏览: {{ article.view_count }}次</span>
                  </div>
                </div>
                <div class="article-actions">
                  <router-link :to="`/kepu/${article.id}`">查看</router-link>
                  <router-link :to="`/management?edit=${article.id}`">编辑</router-link>
                  <button @click="deleteArticle(article.id)" class="btn-danger">删除</button>
                </div>
              </div>
            </div>
          </div>

          <!-- 我的收藏 -->
          <div v-if="activeTab === 'fav'" class="tab-content">
            <h2>我的收藏</h2>
            <!-- 🔴 需要连接数据库：获取收藏列表 -->
            <div class="favorites">
              <div class="fav-item" v-for="item in favorites" :key="item.id">
                <div class="fav-type">{{ item.type === 'kepu' ? '科普' : '中药' }}</div>
                <div class="fav-content">
                  <h3>{{ item.title || item.name }}</h3>
                  <p>{{ item.description || item.efficacy }}</p>
                </div>
                <div class="fav-actions">
                  <router-link :to="item.type === 'kepu' ? `/kepu/${item.id}` : `/herbs/${item.id}`">
                    查看
                  </router-link>
                  <button @click="removeFavorite(item.id, item.type)">取消收藏</button>
                </div>
              </div>
            </div>
          </div>

          <!-- 浏览历史 -->
          <div v-if="activeTab === 'history'" class="tab-content">
            <h2>浏览历史</h2>
            <!-- 🔴 需要连接数据库：获取浏览历史 -->
            <div class="history-list">
              <div class="history-item" v-for="item in history" :key="item.id">
                <div class="history-type">{{ item.type === 'kepu' ? '文章' : '中药' }}</div>
                <div class="history-content">
                  <h3>{{ item.title || item.name }}</h3>
                  <p>浏览时间: {{ item.viewed_at }}</p>
                </div>
                <div class="history-actions">
                  <router-link :to="item.type === 'kepu' ? `/kepu/${item.id}` : `/herbs/${item.id}`">
                    再次查看
                  </router-link>
                  <button @click="clearHistoryItem(item.id)">删除</button>
                </div>
              </div>
            </div>
          </div>

          <!-- 账户安全 -->
          <div v-if="activeTab === 'security'" class="tab-content">
            <h2>账户安全</h2>
            <div class="security-form">
              <div class="form-group">
                <label>旧密码</label>
                <input type="password" v-model="password.old">
              </div>
              <div class="form-group">
                <label>新密码</label>
                <input type="password" v-model="password.new">
              </div>
              <div class="form-group">
                <label>确认新密码</label>
                <input type="password" v-model="password.confirm">
              </div>
              <button @click="changePassword" class="save-btn">修改密码</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Profile',
  data() {
    return {
      activeTab: 'info',
      user: {
        username: '示例用户',
        email: 'user@example.com',
        avatar: '',
        address: '',
        bio: ''
      },
      userForm: {
        username: '',
        email: '',
        address: '',
        bio: ''
      },
      // 🔴 需要连接数据库：获取我的文章
      myArticles: [
        {
          id: 1,
          title: '我的第一篇文章',
          description: '这是一篇测试文章',
          status: 'published',
          created_at: '2025-01-15',
          view_count: 123
        }
      ],
      // 🔴 需要连接数据库：获取收藏
      favorites: [
        { id: 1, type: 'kepu', title: '中医养生之道', description: '了解中医养生' },
        { id: 2, type: 'herb', name: '黄芪', efficacy: '补气固表' }
      ],
      // 🔴 需要连接数据库：获取历史
      history: [
        { id: 1, type: 'kepu', title: '四季养生', viewed_at: '2025-01-15 10:30' }
      ],
      password: {
        old: '',
        new: '',
        confirm: ''
      }
    }
  },
  mounted() {
    // 🔴 需要连接数据库：获取用户信息
    this.loadUserInfo()
    this.loadMyArticles()
  },
  methods: {
    loadUserInfo() {
      // 模拟数据
      this.user = {
        username: '示例用户',
        email: 'user@example.com',
        address: '北京市',
        bio: '中医爱好者'
      }
      this.userForm = { ...this.user }
    },
    loadMyArticles() {
      // 🔴 需要连接数据库：调用API获取我的文章
      // axios.get('/api/users.php?action=my_articles')
    },
    getStatusText(status) {
      const statusMap = {
        draft: '草稿',
        published: '已发布',
        archived: '已归档'
      }
      return statusMap[status] || status
    },
    updateProfile() {
      // 🔴 需要连接数据库：更新用户信息
      console.log('更新信息:', this.userForm)
      alert('信息已更新')
    },
    deleteArticle(id) {
      if (confirm('确定删除这篇文章吗？')) {
        // 🔴 需要连接数据库：删除文章
        console.log('删除文章:', id)
      }
    },
    removeFavorite(id, type) {
      // 🔴 需要连接数据库：取消收藏
      console.log('取消收藏:', id, type)
    },
    clearHistoryItem(id) {
      // 🔴 需要连接数据库：清除历史记录
      console.log('清除历史:', id)
    },
    changePassword() {
      if (this.password.new !== this.password.confirm) {
        alert('两次输入的新密码不一致')
        return
      }
      // 🔴 需要连接数据库：修改密码
      console.log('修改密码')
      alert('密码修改成功')
      this.password = { old: '', new: '', confirm: '' }
    }
  }
}
</script>

<style scoped>
.profile {
  padding: 20px 0;
}
.profile-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}
.profile-content {
  display: flex;
  gap: 30px;
}
.sidebar {
  width: 250px;
  background: #f8f9fa;
  border-radius: 8px;
  padding: 20px;
}
.user-info {
  text-align: center;
  margin-bottom: 30px;
}
.avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  overflow: hidden;
  margin: 0 auto 15px;
}
.avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.profile-nav {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.profile-nav a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 15px;
  border-radius: 6px;
  cursor: pointer;
  text-decoration: none;
  color: #333;
}
.profile-nav a:hover,
.profile-nav a.active {
  background: #e8f5e9;
  color: #1b5e20;
}
.main-content {
  flex: 1;
  background: white;
  border-radius: 8px;
  padding: 30px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.tab-content h2 {
  margin-bottom: 20px;
  color: #1b5e20;
}
.form-group {
  margin-bottom: 20px;
}
.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: 500;
}
.form-group input,
.form-group textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
}
.form-group textarea {
  min-height: 100px;
  resize: vertical;
}
.save-btn {
  background: #1b5e20;
  color: white;
  padding: 10px 30px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.btn-primary {
  background: #1b5e20;
  color: white;
  padding: 8px 20px;
  border-radius: 4px;
  text-decoration: none;
}
.empty-state {
  text-align: center;
  padding: 40px;
  color: #666;
}
.articles-list {
  margin-top: 20px;
}
.article-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px;
  border-bottom: 1px solid #eee;
}
.article-meta {
  display: flex;
  gap: 20px;
  margin-top: 10px;
  font-size: 0.9em;
  color: #666;
}
.article-actions {
  display: flex;
  gap: 10px;
}
.btn-danger {
  background: #f44336;
  color: white;
  padding: 5px 10px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.fav-item,
.history-item {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 15px;
  border-bottom: 1px solid #eee;
}
.fav-type,
.history-type {
  background: #e8f5e9;
  color: #1b5e20;
  padding: 5px 10px;
  border-radius: 4px;
  font-size: 0.8em;
}
.fav-content,
.history-content {
  flex: 1;
}
</style>