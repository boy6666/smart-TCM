<template>
  <div class="management-container">
    <div class="management">
      <div class="container">
        <h1>内容管理</h1>

        <div class="management-tabs">
          <button :class="{ active: activeTab === 'kepu' }" @click="activeTab = 'kepu'">
            中医科普管理
          </button>
          <button :class="{ active: activeTab === 'herbs' }" @click="activeTab = 'herbs'">
            中药库管理
          </button>
        </div>

        <!-- 中医科普管理 -->
        <div v-if="activeTab === 'kepu'" class="tab-content">
          <div class="action-bar">
            <button @click="showAddKepuForm = true">+ 添加科普文章</button>
            <input type="text" v-model="kepuSearch" placeholder="搜索文章...">
          </div>

          <!-- 文章列表 -->
          <div class="kepu-list">
            <table>
              <thead>
              <tr>
                <th>ID</th>
                <th>标题</th>
                <th>状态</th>
                <th>发布时间</th>
                <th>操作</th>
              </tr>
              </thead>
              <tbody>
              <!-- 简单的文章列表 -->
              <tr v-for="article in kepuArticles" :key="article.id">
                <td>{{ article.id }}</td>
                <td>{{ article.title }}</td>
                <td>{{ article.status }}</td>
                <td>{{ article.created_at }}</td>
                <td>
                  <button @click="editKepu(article)">编辑</button>
                  <button @click="deleteKepu(article.id)">删除</button>
                </td>
              </tr>
              </tbody>
            </table>
          </div>

          <!-- 添加/编辑表单 -->
          <div v-if="showAddKepuForm" class="form-modal">
            <div>
              <h3>{{ editingKepu ? '编辑文章' : '添加文章' }}</h3>
              <form action="http://localhost/smart-tcm/backend/api/kepu.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="status" value="published">
                <input type="hidden" name="author" value="管理员">
                <input type="hidden" name="category" value="1">
                <input type="hidden" name="id" v-if="editingKepu" :value="editingKepu.id">
                <input type="hidden" name="action" :value="editingKepu ? 'update' : 'create'">
                标题：<input type="text" name="title" :value="editingKepu ? editingKepu.title : ''" placeholder="标题" required><br>
                内容：<textarea name="content" :value="editingKepu ? editingKepu.content : ''" placeholder="内容" rows="10" required></textarea><br>
                简介：<input type="text" name="description" :value="editingKepu ? editingKepu.description : ''" placeholder="简介"><br>
                来源：<input type="text" name="source" :value="editingKepu ? editingKepu.source : ''" placeholder="来源"><br>
                图片：<input type="file" name="image"><br>
                <div class="form-actions">
                  <input type="submit" value="保存">
                  <input type="button" value="取消" @click="cancelKepu">
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- 中药库管理 -->
        <div v-else class="tab-content">
          <div class="action-bar">
            <button @click="showAddHerbForm = true">+ 添加中药</button>
            <input type="text" v-model="herbSearch" placeholder="搜索中药...">
          </div>

          <!-- 中药列表 -->
          <div class="kepu-list">
            <table>
              <thead>
              <tr>
                <th>ID</th>
                <th>中药名</th>
                <th>拉丁名</th>
                <th>别名</th>
                <th>更新时间</th>
                <th>操作</th>
              </tr>
              </thead>
              <tbody>
              <!-- 简单的中药列表 -->
              <tr v-for="herb in herbs" :key="herb.id">
                <td>{{ herb.id }}</td>
                <td>{{ herb.name }}</td>
                <td>{{ herb.latin }}</td>
                <td>{{ herb.alias }}</td>
                <td>{{ herb.updated_at }}</td>
                <td>
                  <button @click="editHerb(herb)">编辑</button>
                  <button @click="deleteHerb(herb.id)">删除</button>
                </td>
              </tr>
              </tbody>
            </table>
          </div>

          <!-- 添加/编辑表单 -->
          <div v-if="showAddHerbForm" class="form-modal">
            <div>
              <h3>{{ editingHerb ? '编辑中药' : '添加中药' }}</h3>
              <form action="http://localhost/smart-tcm/backend/api/herbs.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" v-if="editingHerb" :value="editingHerb.id">
                <input type="hidden" name="action" :value="editingHerb ? 'update' : 'create'">
                中药名：<input type="text" name="name" :value="editingHerb ? editingHerb.name : ''" placeholder="中药名" required><br>
                拉丁名：<input type="text" name="latin" :value="editingHerb ? editingHerb.latin : ''" placeholder="拉丁名"><br>
                别名：<input type="text" name="alias" :value="editingHerb ? editingHerb.alias : ''" placeholder="别名"><br>
                功效：<textarea name="efficacy" :value="editingHerb ? editingHerb.efficacy : ''" placeholder="功效" rows="5" required></textarea><br>
                性味：<input type="text" name="taste" :value="editingHerb ? editingHerb.taste : ''" placeholder="性味"><br>
                归经：<input type="text" name="channels" :value="editingHerb ? editingHerb.channels : ''" placeholder="归经"><br>
                用法用量：<input type="text" name="usage_dosage" :value="editingHerb ? editingHerb.usage_dosage : ''" placeholder="用法用量"><br>
                禁忌：<input type="text" name="contraindications" :value="editingHerb ? editingHerb.contraindications : ''" placeholder="禁忌"><br>
                热门度：<input type="number" name="popularity" :value="editingHerb ? editingHerb.popularity : 0" placeholder="热门度" value="0"><br>
                图片：<input type="file" name="image"><br>
                <div class="form-actions">
                  <input type="submit" value="保存">
                  <input type="button" value="取消" @click="cancelHerb">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

export default {
  name: 'Management',
  data() {
    return {
      activeTab: 'kepu',
      // 中医科普管理
      showAddKepuForm: false,
      kepuSearch: '',
      editingKepu: null,
      kepuArticles: [],
      // 中药库管理
      showAddHerbForm: false,
      herbSearch: '',
      editingHerb: null,
      herbs: []
    }
  },
  mounted() {
    this.fetchKepuArticles();
    this.fetchHerbs();
  },
  methods: {
    // 获取中医科普文章列表
    fetchKepuArticles() {
      const xhr = new XMLHttpRequest();
      xhr.open('GET', 'http://localhost/smart-tcm/backend/api/kepu.php?action=list', true);
      xhr.onload = () => {
        console.log('API响应状态:', xhr.status);
        console.log('API响应内容:', xhr.responseText);
        
        if (xhr.status === 200) {
          this.kepuArticles = [];
          
          try {
            // 尝试解析JSON响应
            const response = JSON.parse(xhr.responseText);
            console.log('解析JSON成功:', response);
            
            if (response.success && Array.isArray(response.articles)) {
              this.kepuArticles = response.articles.map(article => ({
                id: article.id,
                title: article.title || '无标题',
                excerpt: article.excerpt || '',
                content: article.content || '',
                category: article.category || '',
                author: article.author || '',
                status: article.is_published ? 'published' : 'draft',
                created_at: article.created_at || '未知时间'
              }));
              console.log('JSON解析后文章列表:', this.kepuArticles);
            } else {
              console.error('JSON响应格式不正确:', response);
            }
          } catch (e) {
            console.error('JSON解析失败，尝试解析文本格式:', e);
            
            // 解析管道分隔的文本响应，不严格检查格式
            const lines = xhr.responseText.split('\n');
            console.log('解析后的行总数:', lines.length);
            
            // 尝试解析所有行，跳过明显的错误行
            for (let i = 0; i < lines.length; i++) {
              const line = lines[i].trim();
              console.log(`处理行 ${i}: "${line}"`);
              
              // 跳过字段名行、空行、错误行和调试信息行
              if (line && !line.startsWith('error:') && !line.startsWith('debug:') && !line.includes('id|title|excerpt|content|category|author|is_published|views|comments|created_at')) {
                const parts = line.split('|');
                console.log(`行 ${i} 分割后有 ${parts.length} 个部分:`, parts);
                
                // 确保有ID且是有效数字
                if (parts[0] && !isNaN(parseInt(parts[0]))) {
                  // 确保至少有基本字段
                  const id = parseInt(parts[0]);
                  const title = parts[1] || '无标题';
                  // 猜测状态字段位置（第7个字段，索引6）
                  const statusIndex = 6;
                  const status = parts[statusIndex] === '1' ? 'published' : 'draft';
                  // 猜测创建时间字段位置（第10个字段，索引9）
                  const createdAtIndex = 9;
                  const createdAt = parts[createdAtIndex] || '未知时间';
                  
                  this.kepuArticles.push({
                    id: id,
                    title: title,
                    excerpt: parts[2] || '',
                    content: parts[3] || '',
                    category: parts[4] || '',
                    author: parts[5] || '',
                    status: status,
                    created_at: createdAt
                  });
                  console.log(`行 ${i} 成功添加到列表（ID: ${id}, 标题: ${title}）`);
                } else {
                  console.log(`行 ${i} 格式不正确或ID无效，跳过`);
                }
              } else {
                console.log(`行 ${i} 是字段名行或空行或错误行，跳过`);
              }
            }
          }
          
          console.log('最终文章列表:', this.kepuArticles);
          console.log('最终文章数量:', this.kepuArticles.length);
        }
      };
      xhr.send();
    },
    // 获取中药列表
    fetchHerbs() {
      const xhr = new XMLHttpRequest();
      xhr.open('GET', 'http://localhost/smart-tcm/backend/api/herbs.php?action=list', true);
      xhr.onload = () => {
        console.log('中药API响应状态:', xhr.status);
        console.log('中药API响应内容:', xhr.responseText);
        
        if (xhr.status === 200) {
          this.herbs = [];
          
          try {
            // 尝试解析JSON响应
            const response = JSON.parse(xhr.responseText);
            console.log('中药JSON解析成功:', response);
            
            if (response.success && Array.isArray(response.herbs)) {
              this.herbs = response.herbs.map(herb => ({
                id: herb.id,
                name: herb.name || '无名称',
                latin: herb.latin || '',
                alias: herb.alias || '',
                efficacy: herb.efficacy || '',
                taste: herb.taste || '',
                channels: herb.channels || '',
                usage_dosage: herb.usage_dosage || '',
                contraindications: herb.contraindications || '',
                image: herb.image || '',
                popularity: herb.popularity || 0,
                updated_at: herb.created_at || herb.updated_at || '未知时间'
              }));
              console.log('JSON解析后中药列表:', this.herbs);
            } else {
              console.error('中药JSON响应格式不正确:', response);
            }
          } catch (e) {
            console.error('中药JSON解析失败，尝试解析文本格式:', e);
            
            // 解析管道分隔的文本响应，不严格检查格式
            const lines = xhr.responseText.split('\n');
            console.log('中药解析后的行总数:', lines.length);
            
            // 尝试解析所有行，跳过明显的错误行
            for (let i = 0; i < lines.length; i++) {
              const line = lines[i].trim();
              console.log(`中药处理行 ${i}: "${line}"`);
              
              // 跳过字段名行、空行、错误行和调试信息行
              if (line && !line.startsWith('error:') && !line.startsWith('debug:') && !line.includes('id|name|latin|alias|efficacy|taste|channels|usage_dosage|contraindications|image|popularity|created_at')) {
                const parts = line.split('|');
                console.log(`中药行 ${i} 分割后有 ${parts.length} 个部分:`, parts);
                
                // 确保有ID且是有效数字
                if (parts[0] && !isNaN(parseInt(parts[0]))) {
                  // 确保至少有基本字段
                  const id = parseInt(parts[0]);
                  const name = parts[1] || '无名称';
                  // 猜测popularity字段位置（第11个字段，索引10）
                  const popularityIndex = 10;
                  const popularity = parts[popularityIndex] ? parseInt(parts[popularityIndex]) : 0;
                  // 猜测updated_at字段位置（第12个字段，索引11）
                  const updatedAtIndex = 11;
                  const updatedAt = parts[updatedAtIndex] || '未知时间';
                  
                  this.herbs.push({
                    id: id,
                    name: name,
                    latin: parts[2] || '',
                    alias: parts[3] || '',
                    efficacy: parts[4] || '',
                    taste: parts[5] || '',
                    channels: parts[6] || '',
                    usage_dosage: parts[7] || '',
                    contraindications: parts[8] || '',
                    image: parts[9] || '',
                    popularity: isNaN(popularity) ? 0 : popularity,
                    updated_at: updatedAt
                  });
                  console.log(`中药行 ${i} 成功添加到列表（ID: ${id}, 名称: ${name}）`);
                } else {
                  console.log(`中药行 ${i} 格式不正确或ID无效，跳过`);
                }
              } else {
                console.log(`中药行 ${i} 是字段名行或空行或错误行，跳过`);
              }
            }
          }
          
          console.log('中药最终列表:', this.herbs);
          console.log('中药最终数量:', this.herbs.length);
        }
      };
      xhr.send();
    },
    // 中医科普管理方法
    editKepu(article) {
      this.editingKepu = article;
      this.showAddKepuForm = true;
    },
    cancelKepu() {
      this.showAddKepuForm = false;
      this.editingKepu = null;
    },
    deleteKepu(id) {
      if (confirm('确定删除吗？')) {
        window.location.href = `http://localhost/smart-tcm/backend/api/kepu.php?action=delete&id=${id}`;
      }
    },
    // 中药库管理方法
    editHerb(herb) {
      this.editingHerb = herb;
      this.showAddHerbForm = true;
    },
    cancelHerb() {
      this.showAddHerbForm = false;
      this.editingHerb = null;
    },
    deleteHerb(id) {
      if (confirm('确定删除吗？')) {
        window.location.href = `http://localhost/smart-tcm/backend/api/herbs.php?action=delete&id=${id}`;
      }
    }
  }
}
</script>

<style scoped>
.management {
  min-height: 100vh;
  background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
  padding: 30px 20px;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  background: white;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
  padding: 40px;
}

h1 {
  color: #2c3e50;
  text-align: center;
  margin-bottom: 40px;
  font-size: 2.5rem;
  font-weight: 600;
  position: relative;
  padding-bottom: 15px;
}

h1::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 80px;
  height: 4px;
  background: linear-gradient(90deg, #3498db, #2ecc71);
  border-radius: 2px;
}

.management-tabs {
  display: flex;
  gap: 20px;
  margin-bottom: 40px;
  border-bottom: 2px solid #f0f0f0;
  padding-bottom: 10px;
}

.management-tabs button {
  padding: 14px 36px;
  font-size: 16px;
  font-weight: 500;
  border: none;
  background: transparent;
  color: #7f8c8d;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
}

.management-tabs button:hover {
  color: #3498db;
  background: rgba(52, 152, 219, 0.05);
}

.management-tabs button.active {
  color: #fff;
  background: linear-gradient(135deg, #3498db, #2980b9);
  box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.management-tabs button.active::after {
  content: '';
  position: absolute;
  bottom: -12px;
  left: 50%;
  transform: translateX(-50%);
  width: 8px;
  height: 8px;
  background: #3498db;
  border-radius: 50%;
}

.action-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  padding: 20px;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f8ff 100%);
  border-radius: 15px;
  border: 1px solid #e8f4fc;
}

.action-bar button {
  padding: 12px 28px;
  background: linear-gradient(135deg, #2ecc71, #27ae60);
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 4px 15px rgba(46, 204, 113, 0.2);
}

.action-bar button:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(46, 204, 113, 0.3);
}

.action-bar input {
  flex: 1;
  max-width: 300px;
  padding: 12px 20px;
  border: 2px solid #e0e6ed;
  border-radius: 10px;
  font-size: 15px;
  transition: all 0.3s ease;
  background: white;
}

.action-bar input:focus {
  outline: none;
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.kepu-list table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.kepu-list thead {
  background: linear-gradient(135deg, #34495e, #2c3e50);
}

.kepu-list th {
  padding: 18px 20px;
  text-align: left;
  color: white;
  font-weight: 500;
  font-size: 16px;
  border: none;
}

.kepu-list tbody tr {
  transition: all 0.3s ease;
  border-bottom: 1px solid #f0f0f0;
}

.kepu-list tbody tr:hover {
  background: #f8fafc;
  transform: translateX(5px);
}

.kepu-list td {
  padding: 18px 20px;
  color: #2c3e50;
  font-size: 15px;
  border: none;
}

.kepu-list td:nth-child(2) {
  font-weight: 500;
  color: #3498db;
}

.kepu-list td:nth-child(3) {
  font-weight: 500;
}

.kepu-list td:nth-child(3):contains('published') {
  color: #2ecc71;
}

.kepu-list td:nth-child(3):contains('draft') {
  color: #f39c12;
}

.kepu-list button {
  padding: 8px 16px;
  margin-right: 8px;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.kepu-list button:first-of-type {
  background: linear-gradient(135deg, #3498db, #2980b9);
  color: white;
}

.kepu-list button:first-of-type:hover {
  background: linear-gradient(135deg, #2980b9, #2573a7);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
}

.kepu-list button:last-of-type {
  background: linear-gradient(135deg, #e74c3c, #c0392b);
  color: white;
}

.kepu-list button:last-of-type:hover {
  background: linear-gradient(135deg, #c0392b, #a93226);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
}

.form-modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  backdrop-filter: blur(5px);
}

.form-modal > div {
  background: white;
  width: 90%;
  max-width: 800px;
  max-height: 90vh;
  overflow-y: auto;
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: modalSlideIn 0.4s ease;
}

@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(-30px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.form-modal h3 {
  color: #2c3e50;
  margin-bottom: 30px;
  font-size: 1.8rem;
  font-weight: 600;
  text-align: center;
  position: relative;
  padding-bottom: 15px;
}

.form-modal h3::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 3px;
  background: linear-gradient(90deg, #3498db, #2ecc71);
  border-radius: 1.5px;
}

.form-modal form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-modal input,
.form-modal textarea {
  padding: 14px 20px;
  border: 2px solid #e0e6ed;
  border-radius: 12px;
  font-size: 15px;
  transition: all 0.3s ease;
  background: white;
}

.form-modal input:focus,
.form-modal textarea:focus {
  outline: none;
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.form-modal textarea {
  min-height: 100px;
  resize: vertical;
  line-height: 1.6;
}

.form-modal input[type="file"] {
  padding: 12px;
  border: 2px dashed #3498db;
  background: rgba(52, 152, 219, 0.05);
  text-align: center;
  cursor: pointer;
}

.form-modal input[type="file"]:hover {
  background: rgba(52, 152, 219, 0.1);
}

.form-actions {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 30px;
}

.form-actions input {
  padding: 14px 36px;
  font-size: 16px;
  font-weight: 500;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.form-actions input[type="submit"] {
  background: linear-gradient(135deg, #2ecc71, #27ae60);
  color: white;
  box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
}

.form-actions input[type="submit"]:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
}

.form-actions input[type="button"] {
  background: #f0f0f0;
  color: #7f8c8d;
}

.form-actions input[type="button"]:hover {
  background: #e0e0e0;
  transform: translateY(-2px);
}

/* 响应式设计 */
@media (max-width: 768px) {
  .container {
    padding: 20px;
  }

  .management-tabs {
    flex-direction: column;
    gap: 10px;
  }

  .action-bar {
    flex-direction: column;
    gap: 15px;
    align-items: stretch;
  }

  .action-bar input {
    max-width: 100%;
  }

  .kepu-list {
    overflow-x: auto;
  }

  .form-modal > div {
    width: 95%;
    padding: 25px;
  }

  .form-actions {
    flex-direction: column;
  }
}
</style>
