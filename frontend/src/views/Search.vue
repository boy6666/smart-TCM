<template>
  <div class="search-page">
    <div class="container">
      <!-- 搜索框 -->
      <div class="search-header">
        <div class="search-box-large">
          <input
              type="text"
              v-model="searchKeyword"
              placeholder="搜索中医科普或中药..."
              @keyup.enter="performSearch"
              ref="searchInput"
          >
          <button @click="performSearch" class="search-btn-large">
            🔍 搜索
          </button>
        </div>

        <!-- 搜索类型 -->
        <div class="search-types">
          <button
              :class="{ active: searchType === 'all' }"
              @click="setSearchType('all')"
          >
            全部
          </button>
          <button
              :class="{ active: searchType === 'kepu' }"
              @click="setSearchType('kepu')"
          >
            中医科普
          </button>
          <button
              :class="{ active: searchType === 'herbs' }"
              @click="setSearchType('herbs')"
          >
            中药
          </button>
        </div>
      </div>

      <!-- 搜索建议 -->
      <div v-if="showSuggestions && suggestions.length > 0" class="suggestions">
        <div class="suggestion-title">搜索建议：</div>
        <div class="suggestion-list">
          <button
              v-for="suggestion in suggestions"
              :key="suggestion"
              @click="selectSuggestion(suggestion)"
          >
            {{ suggestion }}
          </button>
        </div>
      </div>

      <!-- 热门搜索 -->
      <div class="hot-searches" v-if="!searchResults">
        <h3>热门搜索</h3>
        <div class="hot-tags">
          <button
              v-for="tag in hotTags"
              :key="tag"
              @click="searchByTag(tag)"
          >
            {{ tag }}
          </button>
        </div>
      </div>

      <!-- 搜索结果 -->
      <div v-if="searchResults" class="search-results">
        <!-- 搜索结果统计 -->
        <div class="results-header">
          <h2>
            找到 {{ totalResults }} 个结果
            <span v-if="searchKeyword">关于 "{{ searchKeyword }}"</span>
          </h2>
          <div class="results-filter">
            <span>排序方式：</span>
            <select v-model="resultsSort">
              <option value="relevance">相关性</option>
              <option value="newest">最新</option>
              <option value="popular">热门</option>
            </select>
          </div>
        </div>

        <!-- 搜索结果列表 -->
        <div class="results-container">
          <!-- 中医科普结果 -->
          <div v-if="searchType === 'all' || searchType === 'kepu'" class="results-section">
            <h3>中医科普 ({{ results.kepu.length }})</h3>
            <div v-if="results.kepu.length === 0" class="empty-results">
              没有找到相关的中医科普
            </div>
            <div v-else class="kepu-results">
              <div class="result-item" v-for="article in results.kepu" :key="article.id">
                <div class="result-content">
                  <h4 @click="viewKepuDetail(article.id)" class="result-title">
                    {{ highlightKeyword(article.title) }}
                  </h4>
                  <p class="result-desc">{{ highlightKeyword(article.description) }}</p>
                  <div class="result-meta">
                    <span>{{ article.source }}</span>
                    <span>{{ formatDate(article.created_at) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 中药结果 -->
          <div v-if="searchType === 'all' || searchType === 'herbs'" class="results-section">
            <h3>中药 ({{ results.herbs.length }})</h3>
            <div v-if="results.herbs.length === 0" class="empty-results">
              没有找到相关的中药
            </div>
            <div v-else class="herb-results">
              <div class="result-item" v-for="herb in results.herbs" :key="herb.id">
                <div class="result-content">
                  <h4 @click="viewHerbDetail(herb.id)" class="result-title">
                    {{ highlightKeyword(herb.name) }}
                  </h4>
                  <p class="result-desc">
                    <strong>别名：</strong>{{ highlightKeyword(herb.alias) }}
                  </p>
                  <p class="result-effic">
                    <strong>功效：</strong>{{ highlightKeyword(herb.main_efficacy) }}
                  </p>
                </div>
              </div>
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
      </div>

      <!-- 搜索历史 -->
      <div class="search-history" v-if="searchHistory.length > 0 && !searchResults">
        <h3>搜索历史</h3>
        <div class="history-list">
          <div class="history-item" v-for="item in searchHistory" :key="item.id">
            <span @click="searchByHistory(item.keyword)" class="history-keyword">
              {{ item.keyword }}
            </span>
            <span class="history-time">{{ formatTime(item.time) }}</span>
            <button @click="removeHistory(item.id)" class="remove-btn">×</button>
          </div>
        </div>
        <button @click="clearHistory" class="clear-history">清除历史记录</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Search',
  data() {
    return {
      searchKeyword: '',
      searchType: 'all',
      showSuggestions: false,
      loading: false,
      searchResults: null,
      resultsSort: 'relevance',
      currentPage: 1,
      totalPages: 1,
      // 🔴 需要连接数据库：获取热门标签
      hotTags: ['养生', '补气', '活血', '清热', '感冒', '失眠', '血压', '糖尿病'],
      // 🔴 需要连接数据库：获取搜索建议
      suggestions: ['中医养生', '中药配方', '穴位按摩', '四季养生', '中药禁忌'],
      // 🔴 需要连接数据库：获取搜索历史
      searchHistory: [
        { id: 1, keyword: '养生', time: new Date('2025-01-15 10:30') },
        { id: 2, keyword: '补气', time: new Date('2025-01-14 15:20') }
      ]
    }
  },
  computed: {
    totalResults() {
      if (!this.searchResults) return 0
      return this.searchResults.kepu.length + this.searchResults.herbs.length
    }
  },
  mounted() {
    // 从URL参数获取搜索关键词
    const keyword = this.$route.query.keyword
    if (keyword) {
      this.searchKeyword = keyword
      this.performSearch()
    }

    // 聚焦搜索框
    this.$nextTick(() => {
      this.$refs.searchInput?.focus()
    })
  },
  watch: {
    searchKeyword() {
      this.showSuggestions = this.searchKeyword.length > 0
      if (this.searchKeyword) {
        this.updateSuggestions()
      }
    },
    '$route.query.keyword'(newKeyword) {
      if (newKeyword && newKeyword !== this.searchKeyword) {
        this.searchKeyword = newKeyword
        this.performSearch()
      }
    }
  },
  methods: {
    setSearchType(type) {
      this.searchType = type
      if (this.searchKeyword) {
        this.performSearch()
      }
    },
    updateSuggestions() {
      // 🔴 需要连接数据库：根据输入获取搜索建议
      // 这里使用静态数据
      this.suggestions = this.hotTags.filter(tag =>
          tag.includes(this.searchKeyword)
      ).slice(0, 5)
    },
    selectSuggestion(suggestion) {
      this.searchKeyword = suggestion
      this.performSearch()
    },
    searchByTag(tag) {
      this.searchKeyword = tag
      this.performSearch()
    },
    searchByHistory(keyword) {
      this.searchKeyword = keyword
      this.performSearch()
    },
    async performSearch() {
      if (!this.searchKeyword.trim()) {
        this.searchResults = null
        return
      }

      this.loading = true
      this.currentPage = 1

      try {
        // 🔴 需要连接数据库：调用搜索API
        // const params = {
        //   keyword: this.searchKeyword,
        //   type: this.searchType,
        //   page: this.currentPage,
        //   sort: this.resultsSort
        // }
        // const response = await axios.get('/api/search.php', { params })
        // this.searchResults = response.data.results
        // this.totalPages = Math.ceil(response.data.total / 10)

        // 模拟搜索结果
        this.searchResults = {
          kepu: [
            {
              id: 1,
              title: '中医养生之道',
              description: '了解中医养生的基本原则和方法',
              source: '中医研究院',
              created_at: '2025-01-15'
            },
            {
              id: 2,
              title: '四季养生要点',
              description: '不同季节的养生方法和注意事项',
              source: '养生协会',
              created_at: '2025-01-14'
            }
          ],
          herbs: [
            {
              id: 1,
              name: '黄芪',
              alias: '黄耆、绵黄芪',
              main_efficacy: '补气固表，利尿托毒'
            },
            {
              id: 2,
              name: '当归',
              alias: '干归、秦归',
              main_efficacy: '补血活血，调经止痛'
            }
          ]
        }

        // 保存搜索历史
        this.saveSearchHistory()

        // 更新URL
        this.$router.push({
          path: '/search',
          query: { keyword: this.searchKeyword }
        })
      } catch (error) {
        console.error('搜索失败:', error)
      } finally {
        this.loading = false
      }
    },
    saveSearchHistory() {
      // 🔴 需要连接数据库：保存搜索历史
      const existing = this.searchHistory.find(item => item.keyword === this.searchKeyword)
      if (!existing) {
        this.searchHistory.unshift({
          id: Date.now(),
          keyword: this.searchKeyword,
          time: new Date()
        })

        // 限制历史记录数量
        if (this.searchHistory.length > 10) {
          this.searchHistory.pop()
        }
      }
    },
    removeHistory(id) {
      this.searchHistory = this.searchHistory.filter(item => item.id !== id)
    },
    clearHistory() {
      if (confirm('确定清除所有搜索历史吗？')) {
        this.searchHistory = []
      }
    },
    highlightKeyword(text) {
      if (!text || !this.searchKeyword) return text
      const keyword = this.searchKeyword
      const regex = new RegExp(`(${keyword})`, 'gi')
      return text.toString().replace(regex, '<mark>$1</mark>')
    },
    formatDate(dateString) {
      return dateString ? dateString.split(' ')[0] : ''
    },
    formatTime(date) {
      return date.toLocaleTimeString('zh-CN', { hour: '2-digit', minute: '2-digit' })
    },
    viewKepuDetail(id) {
      this.$router.push(`/kepu/${id}`)
    },
    viewHerbDetail(id) {
      this.$router.push(`/herbs/${id}`)
    },
    changePage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page
        this.performSearch()
      }
    }
  }
}
</script>

<style scoped>
.search-header {
  margin-bottom: 30px;
}
.search-box-large {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}
.search-box-large input {
  flex: 1;
  padding: 15px 20px;
  border: 2px solid #1b5e20;
  border-radius: 8px;
  font-size: 1.1rem;
}
.search-btn-large {
  padding: 15px 40px;
  background: #1b5e20;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1.1rem;
  font-weight: 500;
}
.search-types {
  display: flex;
  gap: 10px;
  justify-content: center;
}
.search-types button {
  padding: 8px 25px;
  background: white;
  border: 1px solid #1b5e20;
  color: #1b5e20;
  border-radius: 20px;
  cursor: pointer;
}
.search-types button.active {
  background: #1b5e20;
  color: white;
}
.suggestions {
  background: white;
  border-radius: 8px;
  padding: 15px;
  margin-bottom: 20px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.suggestion-title {
  font-weight: 500;
  margin-bottom: 10px;
  color: #666;
}
.suggestion-list {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}
.suggestion-list button {
  padding: 6px 15px;
  background: #f8f9fa;
  border: 1px solid #ddd;
  border-radius: 15px;
  cursor: pointer;
}
.hot-searches {
  margin-bottom: 40px;
}
.hot-searches h3 {
  margin-bottom: 15px;
  color: #666;
}
.hot-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}
.hot-tags button {
  padding: 8px 20px;
  background: #e8f5e9;
  color: #1b5e20;
  border: none;
  border-radius: 20px;
  cursor: pointer;
  font-size: 1rem;
}
.search-results {
  margin-top: 30px;
}
.results-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  padding-bottom: 15px;
  border-bottom: 2px solid #f0f0f0;
}
.results-header h2 {
  color: #333;
  font-size: 1.5rem;
}
.results-filter {
  display: flex;
  align-items: center;
  gap: 10px;
}
.results-filter select {
  padding: 8px 15px;
  border: 1px solid #ddd;
  border-radius: 4px;
}
.results-section {
  margin-bottom: 40px;
}
.results-section h3 {
  margin-bottom: 20px;
  padding-bottom: 10px;
  border-bottom: 1px solid #eee;
  color: #1b5e20;
}
.result-item {
  padding: 20px;
  border-bottom: 1px solid #f5f5f5;
  cursor: pointer;
}
.result-item:hover {
  background: #f8f9fa;
}
.result-title {
  font-size: 1.2rem;
  margin-bottom: 10px;
  color: #1b5e20;
}
.result-desc {
  color: #666;
  margin-bottom: 10px;
  line-height: 1.5;
}
.result-effic {
  color: #444;
  margin-bottom: 10px;
}
.result-meta {
  display: flex;
  gap: 20px;
  font-size: 0.9rem;
  color: #888;
}
mark {
  background: #fff9c4;
  padding: 2px;
}
.empty-results {
  text-align: center;
  padding: 40px;
  color: #999;
  font-style: italic;
}
.search-history {
  margin-top: 40px;
}
.search-history h3 {
  margin-bottom: 15px;
  color: #666;
}
.history-list {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  margin-bottom: 15px;
}
.history-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 20px;
  border-bottom: 1px solid #f5f5f5;
}
.history-keyword {
  flex: 1;
  cursor: pointer;
  color: #1b5e20;
}
.history-keyword:hover {
  text-decoration: underline;
}
.history-time {
  color: #888;
  font-size: 0.9rem;
  margin-right: 15px;
}
.remove-btn {
  background: none;
  border: none;
  color: #999;
  cursor: pointer;
  font-size: 1.2rem;
  width: 24px;
  height: 24px;
  border-radius: 50%;
}
.remove-btn:hover {
  background: #f5f5f5;
  color: #f44336;
}
.clear-history {
  color: #666;
  background: none;
  border: none;
  cursor: pointer;
  text-decoration: underline;
}
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  margin: 40px 0;
  padding-top: 20px;
  border-top: 1px solid #eee;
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
.page-info {
  color: #666;
}
</style>