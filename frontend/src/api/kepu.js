import api from './index'

export default {
    // 获取列表
    getList(params = {}) {
        // 默认添加action=list参数
        return api.get('/kepu.php?action=list', { params })
    },

    // 获取详情
    getDetail(id) {
        return api.get(`/kepu.php?action=detail&id=${id}`)
    },

    // 添加
    add(data) {
        return api.post('/kepu.php?action=add', data)
    },

    // 更新
    update(id, data) {
        return api.post(`/kepu.php?action=update&id=${id}`, data)
    },

    // 删除
    delete(id) {
        return api.post(`/kepu.php?action=delete&id=${id}`)
    },

    // 获取分类
    getCategories() {
        return api.get('/kepu.php?action=categories')
    }
}