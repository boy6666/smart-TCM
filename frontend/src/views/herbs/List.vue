<template>
  <div class="herbs-list">
    <div class="container">
      <div class="page-header">
        <h1>中药库</h1>
        <p>收录常用中药材，了解功效主治</p>
      </div>

      <!-- 搜索和筛选 -->
      <div class="controls">
        <div class="search-section">
          <input
              type="text"
              v-model="searchKeyword"
              placeholder="搜索中药名、别名或功效..."
              @keyup.enter="performSearch"
          >
          <button @click="performSearch" class="search-btn">
            🔍 搜索
          </button>
        </div>

        <div class="filters">
          <div class="filter-group">
            <label>按分类筛选：</label>
            <select v-model="selectedCategory">
              <option value="">全部分类</option>
              <!-- 🔴 需要连接数据库：获取中药分类 -->
              <option v-for="cat in categories" :value="cat" :key="cat">
                {{ cat }}
              </option>
            </select>
          </div>

          <div class="filter-group">
            <label>排序方式：</label>
            <select v-model="sortBy">
              <option value="name">按名称排序</option>
              <option value="popular">常用度</option>
            </select>
          </div>
        </div>
      </div>

      <!-- 热门搜索 -->
      <div class="hot-searches">
        <span>热门搜索：</span>
        <button
            v-for="tag in hotTags"
            :key="tag"
            @click="searchByTag(tag)"
        >
          {{ tag }}
        </button>
      </div>

      <!-- 中药列表 -->
      <div v-if="loading" class="loading">加载中...</div>

      <div v-else class="herbs-container">
        <!-- 表格视图 -->
        <div class="table-view" v-if="viewMode === 'table'">
          <table class="herbs-table">
            <thead>
            <tr>
              <th @click="sortByColumn('name')" class="sortable">
                中药名
                <span v-if="sortBy === 'name'">▼</span>
              </th>
              <th>别名</th>
              <th>功效主治</th>
              <th>分类</th>
              <th>操作</th>
            </tr>
            </thead>
            <tbody>
            <!-- 🔴 需要连接数据库：获取中药列表 -->
            <tr v-for="herb in herbs" :key="herb.id">
              <td>
                <div class="herb-name">
                  <span class="herb-icon">🌿</span>
                  {{ herb.name }}
                </div>
              </td>
              <td>{{ herb.alias }}</td>
              <td class="efficacy-cell">
                {{ herb.main_efficacy }}
                <span v-if="herb.detailed_efficacy" class="more-info">...</span>
              </td>
              <td>
                <span class="category-tag">{{ herb.category }}</span>
              </td>
              <td class="actions">
                <button @click="viewHerbDetail(herb.id)" class="btn-view">查看详情</button>
                <button
                    v-if="isLoggedIn"
                    @click="toggleFavorite(herb.id)"
                    class="btn-fav"
                >
                  {{ isFavorite(herb.id) ? '取消收藏' : '收藏' }}
                </button>
              </td>
            </tr>
            </tbody>
          </table>
        </div>

        <!-- 网格视图 -->
        <div v-else class="grid-view">
          <div class="herbs-grid">
            <div class="herb-card" v-for="herb in herbs" :key="herb.id">
              <div class="herb-image" v-if="herb.image">
                <img :src="herb.image" :alt="herb.name">
              </div>
              <div class="herb-content">
                <h3>{{ herb.name }}</h3>
                <p class="herb-alias">{{ herb.alias }}</p>
                <p class="herb-effic">{{ herb.main_efficacy }}</p>
                <div class="herb-meta">
                  <span class="category">{{ herb.category }}</span>
                </div>
                <div class="herb-actions">
                  <button @click="viewHerbDetail(herb.id)" class="btn-view">查看详情</button>
                  <button
                      v-if="isLoggedIn"
                      @click="toggleFavorite(herb.id)"
                      class="btn-fav"
                  >
                    {{ isFavorite(herb.id) ? '❤️' : '🤍' }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 视图切换 -->
        <div class="view-toggle">
          <button
              :class="{ active: viewMode === 'table' }"
              @click="viewMode = 'table'"
              title="表格视图"
          >
            📋
          </button>
          <button
              :class="{ active: viewMode === 'grid' }"
              @click="viewMode = 'grid'"
              title="网格视图"
          >
            🏞️
          </button>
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

        <span class="page-info">
          第 {{ currentPage }} 页 / 共 {{ totalPages }} 页
        </span>

        <button
            :disabled="currentPage === totalPages"
            @click="changePage(currentPage + 1)"
        >
          下一页
        </button>
      </div>

      <!-- 添加中药按钮（管理员可见） -->
      <div v-if="isAdmin" class="admin-actions">
        <router-link to="/management?tab=herbs" class="btn-add">
          + 添加新中药
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'HerbsList',
  data() {
    return {
      loading: false,
      searchKeyword: '',
      selectedCategory: '',
      sortBy: 'name',
      viewMode: 'table',
      currentPage: 1,
      pageSize: 20,
      totalPages: 3,
      // 🔴 需要连接数据库：获取中药数据
      herbs: [
        {
          id: 1,
          name: '黄芪',
          alias: '黄耆、绵黄芪',
          main_efficacy: '补气固表，利尿托毒',
          detailed_efficacy: '用于气虚乏力，食少便溏...',
          category: '补气药',
          image: '/api/placeholder/200/150'
        },
        {
          id: 2,
          name: '当归',
          alias: '干归、秦归',
          main_efficacy: '补血活血，调经止痛',
          detailed_efficacy: '用于血虚萎黄，眩晕心悸...',
          category: '补血药',
          image: '/api/placeholder/200/150'
        },
        {
          id: 3,
          name: '枸杞',
          alias: '枸杞子、甘枸杞',
          main_efficacy: '滋补肝肾，益精明目',
          detailed_efficacy: '用于虚劳精亏，腰膝酸痛...',
          category: '补阴药',
          image: '/api/placeholder/200/150'
        },
        {
          id: 4,
          name: '人参',
          alias: '山参、园参',
          main_efficacy: '大补元气，复脉固脱',
          detailed_efficacy: '用于体虚欲脱，肢冷脉微...',
          category: '补气药',
          image: '/api/placeholder/200/150'
        }
      ],
      // 🔴 需要连接数据库：获取分类和热门标签
      categories: ['补气药', '补血药', '补阴药', '补阳药', '清热药', '解表药'],
      hotTags: ['补气', '活血', '清热', '解毒', '安神', '利水'],
      favorites: [1, 3], // 用户收藏的中药ID
      isLoggedIn: false,
      isAdmin: false
    }
  },
  mounted() {
    this.loadHerbs()
    this.checkLoginStatus()
  },
  watch: {
    selectedCategory() {
      this.currentPage = 1
      this.loadHerbs()
    },
    sortBy() {
      this.loadHerbs()
    },
    currentPage() {
      this.loadHerbs()
    }
  },
  methods: {
    checkLoginStatus() {
      // 🔴 需要连接数据库：检查登录状态和权限
      this.isLoggedIn = !!localStorage.getItem('user')
      this.isAdmin = localStorage.getItem('role') === 'admin'
    },
    async loadHerbs() {
      this.loading = true
      try {
        // 🔴 需要连接数据库：调用API获取中药
        // const params = {
        //   page: this.currentPage,
        //   limit: this.pageSize,
        //   category: this.selectedCategory,
        //   sort: this.sortBy,
        //   search: this.searchKeyword
        // }
        // const response = await axios.get('/api/herbs.php', { params })
        // this.herbs = response.data.herbs
        // this.totalPages = response.data.pagination.pages

        // 模拟排序
        if (this.sortBy === 'name') {
          this.herbs.sort((a, b) => a.name.localeCompare(b.name))
        }

        // 模拟分类筛选
        if (this.selectedCategory) {
          this.herbs = this.herbs.filter(h => h.category === this.selectedCategory)
        }

        // 模拟搜索
        if (this.searchKeyword) {
          const keyword = this.searchKeyword.toLowerCase()
          this.herbs = this.herbs.filter(h =>
              h.name.toLowerCase().includes(keyword) ||
              h.alias.toLowerCase().includes(keyword) ||
              h.main_efficacy.toLowerCase().includes(keyword)
          )
        }

        setTimeout(() => {
          this.loading = false
        }, 300)
      } catch (error) {
        console.error('加载中药失败:', error)
        this.loading = false
      }
    },
    performSearch() {
      this.currentPage = 1
      this.loadHerbs()
    },
    searchByTag(tag) {
      this.searchKeyword = tag
      this.performSearch()
    },
    sortByColumn(column) {
      this.sortBy = column
    },
    viewHerbDetail(id) {
      this.$router.push(`/herbs/${id}`)
    },
    isFavorite(id) {
      return this.favorites.includes(id)
    },
    toggleFavorite(id) {
      // 🔴 需要连接数据库：添加/移除收藏
      if (this.isFavorite(id)) {
        this.favorites = this.favorites.filter(favId => favId !== id)
      } else {
        this.favorites.push(id)
      }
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
.controls {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 30px;
}
.search-section {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}
.search-section input {
  flex: 1;
  padding: 12px 15px;
  border: 2px solid #1b5e20;
  border-radius: 6px;
  font-size: 1rem;
}
.search-btn {
  padding: 12px 30px;
  background: #1b5e20;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
}
.filters {
  display: flex;
  gap: 30px;
  align-items: center;
}
.filter-group {
  display: flex;
  align-items: center;
  gap: 10px;
}
.filter-group label {
  font-weight: 500;
}
.filter-group select {
  padding: 8px 15px;
  border: 1px solid #ddd;
  border-radius: 4px;
  min-width: 150px;
}
.hot-searches {
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}
.hot-searches button {
  padding: 6px 12px;
  background: #e8f5e9;
  color: #1b5e20;
  border: none;
  border-radius: 15px;
  cursor: pointer;
  font-size: 0.9rem;
}
.herbs-container {
  margin-bottom: 40px;
  position: relative;
}
.herbs-table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.herbs-table th {
  background: #f8f9fa;
  padding: 15px;
  text-align: left;
  border-bottom: 2px solid #1b5e20;
  font-weight: 600;
}
.herbs-table td {
  padding: 15px;
  border-bottom: 1px solid #eee;
}
.herbs-table tr:hover {
  background: #f8f9fa;
}
.sortable {
  cursor: pointer;
}
.herb-name {
  display: flex;
  align-items: center;
  gap: 10px;
  font-weight: 500;
}
.herb-icon {
  font-size: 1.2rem;
}
.efficacy-cell {
  max-width: 300px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.more-info {
  color: #1b5e20;
  cursor: help;
}
.category-tag {
  background: #e8f5e9;
  color: #1b5e20;
  padding: 3px 10px;
  border-radius: 12px;
  font-size: 0.85rem;
}
.actions {
  display: flex;
  gap: 8px;
}
.btn-view {
  padding: 6px 12px;
  background: #1b5e20;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.9rem;
}
.btn-fav {
  padding: 6px 12px;
  background: #fff3e0;
  color: #ff9800;
  border: 1px solid #ff9800;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.9rem;
}
.herbs-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}
.herb-card {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  transition: transform 0.3s;
}
.herb-card:hover {
  transform: translateY(-5px);
}
.herb-image {
  height: 150px;
  overflow: hidden;
}
.herb-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.herb-content {
  padding: 15px;
}
.herb-content h3 {
  margin-bottom: 5px;
  font-size: 1.1rem;
}
.herb-alias {
  color: #666;
  font-size: 0.9rem;
  margin-bottom: 10px;
}
.herb-effic {
  color: #333;
  font-size: 0.95rem;
  margin-bottom: 15px;
  line-height: 1.4;
}
.herb-meta {
  margin-bottom: 15px;
}
.category {
  background: #e8f5e9;
  color: #1b5e20;
  padding: 2px 8px;
  border-radius: 10px;
  font-size: 0.8rem;
}
.herb-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.view-toggle {
  position: absolute;
  top: -50px;
  right: 0;
  display: flex;
  gap: 5px;
}
.view-toggle button {
  padding: 8px 12px;
  background: white;
  border: 1px solid #ddd;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1.2rem;
}
.view-toggle button.active {
  background: #1b5e20;
  color: white;
  border-color: #1b5e20;
}
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  margin: 40px 0;
}
.pagination button {
  padding: 10px 20px;
  background: white;
  border: 1px solid #1b5e20;
  color: #1b5e20;
  border-radius: 4px;
  cursor: pointer;
}
.pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
.admin-actions {
  text-align: center;
  margin-top: 30px;
}
.btn-add {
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