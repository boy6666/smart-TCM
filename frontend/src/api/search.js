import api from './index'

export default {
    // 全局搜索
    search(keyword, type = 'all') {
        return api.get(`/search.php?keyword=${encodeURIComponent(keyword)}&type=${type}`)
    },

    // 搜索历史
    getHistory() {
        return api.get('/search.php?action=history')
    },

    // 清空历史
    clearHistory() {
        return api.delete('/search.php?action=clear')
    }
}