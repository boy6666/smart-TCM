<template>
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <!-- 关于我们 -->
        <div class="footer-section">
          <h3 class="section-title">智慧中医平台</h3>
          <p class="section-desc">
            传承中医文化，弘扬传统医学，为您的健康保驾护航。
          </p>
          <div class="social-links">
            <a href="#" class="social-link">微信</a>
            <a href="#" class="social-link">微博</a>
            <a href="#" class="social-link">GitHub</a>
          </div>
        </div>

        <!-- 快速链接 -->
        <div class="footer-section">
          <h4 class="section-subtitle">快速链接</h4>
          <ul class="footer-links">
            <li><router-link to="/">首页</router-link></li>
            <li><router-link to="/kepu">中医科普</router-link></li>
            <li><router-link to="/herbs">中药库</router-link></li>
            <li><router-link to="/search">搜索</router-link></li>
          </ul>
        </div>

        <!-- 联系我们 -->
        <div class="footer-section">
          <h4 class="section-subtitle">联系我们</h4>
          <ul class="contact-info">
            <li>
              <el-icon><Message /></el-icon>
              <span>邮箱: contact@tcm.com</span>
            </li>
            <li>
              <el-icon><Phone /></el-icon>
              <span>电话: 400-123-4567</span>
            </li>
            <li>
              <el-icon><Location /></el-icon>
              <span>地址: 北京市朝阳区中医路123号</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- 版权信息 -->
      <div class="footer-bottom">
        <p class="copyright">
          © 2025 智慧中医平台 版权所有 |
          <router-link to="/privacy" class="footer-link">隐私政策</router-link> |
          <router-link to="/terms" class="footer-link">服务条款</router-link>
        </p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { Message, Phone, Location } from '@element-plus/icons-vue'
</script>

<style scoped>
.footer {
  background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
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

.footer-section {
  padding: 0 15px;
}

.section-title {
  font-size: 1.5rem;
  margin-bottom: 15px;
  color: #ecf0f1;
  font-weight: bold;
}

.section-subtitle {
  font-size: 1.2rem;
  margin-bottom: 15px;
  color: #ecf0f1;
  font-weight: 600;
}

.section-desc {
  color: #bdc3c7;
  line-height: 1.6;
  margin-bottom: 20px;
}

.social-links {
  display: flex;
  gap: 15px;
}

.social-link {
  color: #3498db;
  text-decoration: none;
  padding: 5px 10px;
  border: 1px solid #3498db;
  border-radius: 4px;
  transition: all 0.3s;
}

.social-link:hover {
  background-color: #3498db;
  color: white;
}

.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 10px;
}

.footer-links a {
  color: #bdc3c7;
  text-decoration: none;
  transition: color 0.3s;
  display: block;
  padding: 2px 0;
}

.footer-links a:hover {
  color: white;
  padding-left: 5px;
}

.contact-info {
  list-style: none;
  padding: 0;
}

.contact-info li {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 12px;
  color: #bdc3c7;
}

.contact-info .el-icon {
  color: #3498db;
  font-size: 1.1rem;
}

.footer-bottom {
  border-top: 1px solid #34495e;
  padding-top: 20px;
  text-align: center;
}

.copyright {
  color: #95a5a6;
  font-size: 0.9rem;
}

.footer-link {
  color: #3498db;
  text-decoration: none;
  margin: 0 10px;
}

.footer-link:hover {
  text-decoration: underline;
}
</style>