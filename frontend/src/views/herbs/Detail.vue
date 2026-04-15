<template>
  <div class="herb-detail">
    <div class="container">
      <button class="back-btn" @click="$router.back()">← 返回</button>

      <!-- 🔴 这里需要连接数据库：从后端获取中药详细信息 -->
      <div class="herb-content" v-if="herb">
        <div class="herb-header">
          <h1 class="herb-name">{{ herb.name }}</h1>
          <p class="herb-alias">别名：{{ herb.alias }}</p>
          <p class="herb-latin">拉丁名：{{ herb.latin_name }}</p>
        </div>

        <div class="herb-image">
          <img :src="herb.image" :alt="herb.name">
        </div>

        <div class="herb-info">
          <h2>基本信息</h2>
          <div class="info-grid">
            <div class="info-item">
              <h3>主要功效</h3>
              <p>{{ herb.main_efficacy }}</p>
            </div>
            <div class="info-item">
              <h3>详细功效</h3>
              <p>{{ herb.detailed_efficacy }}</p>
            </div>
            <div class="info-item">
              <h3>药理学</h3>
              <p>{{ herb.pharmacology }}</p>
            </div>
            <div class="info-item">
              <h3>用法用量</h3>
              <p>{{ herb.usage }}</p>
            </div>
            <div class="info-item">
              <h3>禁忌</h3>
              <p>{{ herb.contraindications }}</p>
            </div>
          </div>
        </div>

        <!-- 相关中医科普 -->
        <div class="related-articles">
          <h2>相关中医科普</h2>
          <!-- 🔴 这里需要连接数据库：根据中药名搜索相关文章 -->
          <div class="articles-grid">
            <div class="article-card" v-for="article in relatedArticles" :key="article.id">
              <h3>{{ article.title }}</h3>
              <p>{{ article.description }}</p>
              <router-link :to="`/kepu/${article.id}`">阅读全文</router-link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'HerbDetail',
  data() {
    return {
      herb: null,
      relatedArticles: []
    }
  },
  mounted() {
    this.loadHerbDetail()
    this.loadRelatedArticles()
  },
  methods: {
    loadHerbDetail() {
      const herbId = this.$route.params.id
      // 🔴 这里需要连接数据库：调用API获取中药详情
      // 示例：axios.get(`/api/herbs.php?id=${herbId}`)

      // 静态数据
      this.herb = {
        id: herbId,
        name: '黄芪',
        alias: '黄耆、绵黄芪',
        latin_name: 'Astragalus membranaceus',
        image: '/api/placeholder/400/300',
        main_efficacy: '补气固表，利尿托毒',
        detailed_efficacy: '用于气虚乏力，食少便溏...',
        pharmacology: '增强免疫力，抗疲劳...',
        usage: '煎服，9-30g',
        contraindications: '实证及阴虚阳亢者忌服'
      }
    },
    loadRelatedArticles() {
      // 🔴 这里需要连接数据库：搜索包含该中药名的文章
      this.relatedArticles = [
        { id: 1, title: '黄芪的临床应用', description: '介绍黄芪在中医临床的应用' },
        { id: 2, title: '补气中药大全', description: '各种补气中药的介绍和比较' }
      ]
    }
  }
}
</script>