import api from './index'

export default {
    // 登录
    login(data) {
        return api.post('/auth.php?action=login', data)
    },

    // 注册
    register(data) {
        return api.post('/auth.php?action=register', data)
    },

    // 登出
    logout() {
        return api.post('/auth.php?action=logout')
    },

    // 检查登录状态
    checkAuth() {
        return api.get('/auth.php?action=check')
    },

    // 获取用户信息
    getUserInfo() {
        return api.get('/auth.php?action=info')
    }
}