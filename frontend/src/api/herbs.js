import api from './index'

export default {
    // 获取列表
    getList(params = {}) {
        // 默认添加action=list参数，如果params中已有action则使用params中的值
        const action = params.action || 'list';
        return api.get(`/herbs.php?action=${action}`, { params })
    },

    // 获取详情
    getDetail(id) {
        return api.get(`/herbs.php?id=${id}`)
    },

    // 搜索
    search(keyword) {
        return api.get(`/herbs.php?search=${encodeURIComponent(keyword)}`)
    },

    // 添加
    add(data) {
        return api.post('/herbs.php', data)
    },

    // 更新
    update(id, data) {
        return api.post(`/herbs.php?id=${id}`, data)
    },

    // 删除
    delete(id) {
        return api.delete(`/herbs.php?id=${id}`)
    }
}