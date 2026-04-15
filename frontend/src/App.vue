<template>
  <div id="app">
    <!-- 导航栏 -->
    <nav class="navbar">
      <div class="container">
        <div class="navbar-content">
          <div class="navbar-brand">
            <router-link to="/" class="logo">
              <span class="logo-icon">🌿</span>
              <span class="logo-text">智慧中医平台</span>
            </router-link>
          </div>

          <div class="navbar-search">
            <el-input
                v-model="searchKeyword"
                placeholder="搜索中医科普或中药..."
                size="large"
                @keyup.enter="handleSearch"
            >
              <template #append>
                <el-button icon="Search" @click="handleSearch" />
              </template>
            </el-input>
          </div>

          <div class="navbar-menu">
            <router-link to="/" class="nav-item">首页</router-link>
            <router-link to="/kepu" class="nav-item">中医科普</router-link>
            <router-link to="/herbs" class="nav-item">中药库</router-link>

            <div v-if="userStore.isLoggedIn" class="user-info">
              <el-dropdown>
                <span class="user-dropdown">
                  <el-avatar :size="32" :src="userStore.avatar" class="user-avatar">
                    {{ userStore.username.charAt(0) }}
                  </el-avatar>
                  <span class="username">{{ userStore.username }}</span>
                  <el-icon><ArrowDown /></el-icon>
                </span>
                <template #dropdown>
                  <el-dropdown-menu>
                    <el-dropdown-item @click="goToProfile">
                      <el-icon><User /></el-icon>个人中心
                    </el-dropdown-item>
                    <el-dropdown-item @click="goToManagement">
                      <el-icon><Edit /></el-icon>内容管理
                    </el-dropdown-item>
                    <el-dropdown-item divided @click="handleLogout">
                      <el-icon><SwitchButton /></el-icon>退出登录
                    </el-dropdown-item>
                  </el-dropdown-menu>
                </template>
              </el-dropdown>
            </div>

            <div v-else class="auth-buttons">
              <el-button type="text" @click="goToLogin">登录</el-button>
              <el-button type="primary" @click="goToRegister">注册</el-button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- 主要内容 -->
    <main class="main-content">
      <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </main>

    <!-- 页脚 -->
    <footer class="footer">
      <div class="container">
        <div class="footer-content">
          <div class="footer-section">
            <h3>智慧中医平台</h3>
            <p>传承中医文化，服务人民健康</p>
          </div>
          <div class="footer-section">
            <h4>快速链接</h4>
            <router-link to="/kepu">中医科普</router-link>
            <router-link to="/herbs">中药库</router-link>
            <router-link to="/search">搜索</router-link>
          </div>
          <div class="footer-section">
            <h4>联系我们</h4>
            <p>邮箱: contact@tcm.com</p>
            <p>电话: 400-123-4567</p>
          </div>
        </div>
        <div class="footer-bottom">
          <p>© 2025 智慧中医平台 版权所有</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useUserStore } from '@/stores/user'
import { Search, User, Edit, SwitchButton, ArrowDown } from '@element-plus/icons-vue'

const router = useRouter()
const userStore = useUserStore()
const searchKeyword = ref('')

const handleSearch = () => {
  if (searchKeyword.value.trim()) {
    router.push({
      path: '/search',
      query: { keyword: searchKeyword.value }
    })
    searchKeyword.value = ''
  }
}

const goToLogin = () => router.push('/login')
const goToRegister = () => router.push('/register')
const goToProfile = () => router.push('/profile')
const goToManagement = () => router.push('/management')

const handleLogout = async () => {
  await userStore.logout()
  router.push('/')
}
</script>

<style scoped>
#app {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.navbar {
  background: linear-gradient(135deg, #1b5e20, #2e7d32);
  color: white;
  padding: 1rem 0;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 1000;
}

.navbar-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.navbar-brand .logo {
  display: flex;
  align-items: center;
  text-decoration: none;
  color: white;
  font-size: 1.5rem;
  font-weight: bold;
}

.logo-icon {
  font-size: 2rem;
  margin-right: 10px;
}

.logo-text {
  font-family: '楷体', 'KaiTi', serif;
}

.navbar-search {
  flex: 1;
  max-width: 500px;
  margin: 0 40px;
}

.navbar-menu {
  display: flex;
  align-items: center;
  gap: 30px;
}

.nav-item {
  color: white;
  text-decoration: none;
  padding: 5px 10px;
  border-radius: 4px;
  transition: background-color 0.3s;
}

.nav-item:hover {
  background-color: rgba(255, 255, 255, 0.1);
}

.nav-item.router-link-active {
  background-color: rgba(255, 255, 255, 0.2);
}

.user-dropdown {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  color: white;
}

.user-avatar {
  background-color: #4caf50;
}

.username {
  font-weight: 500;
}

.auth-buttons {
  display: flex;
  gap: 10px;
}

.main-content {
  flex: 1;
  padding: 20px 0;
  background-color: #f8f9fa;
}

.footer {
  background-color: #2c3e50;
  color: white;
  padding: 40px 0 20px;
  margin-top: auto;
}

.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 40px;
  margin-bottom: 30px;
}

.footer-section h3,
.footer-section h4 {
  margin-bottom: 15px;
  color: #ecf0f1;
}

.footer-section a {
  display: block;
  color: #bdc3c7;
  margin-bottom: 10px;
  transition: color 0.3s;
}

.footer-section a:hover {
  color: white;
}

.footer-section p {
  color: #95a5a6;
  margin-bottom: 10px;
}

.footer-bottom {
  text-align: center;
  padding-top: 20px;
  border-top: 1px solid #34495e;
  color: #7f8c8d;
}

/* 页面切换动画 */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>