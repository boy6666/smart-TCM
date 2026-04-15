import axios from 'axios'
import router from '@/router'

// 创建axios实例
const api = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
    timeout: 30000,
    headers: {
        'Content-Type': 'application/json'
    },
    withCredentials: true
})

// 请求拦截器
api.interceptors.request.use(
    config => {
        // 显示loading
        if (window.showLoading) window.showLoading()

        // 添加token
        const token = localStorage.getItem('token')
        if (token) {
            config.headers.Authorization = `Bearer ${token}`
        }

        return config
    },
    error => {
        if (window.hideLoading) window.hideLoading()
        return Promise.reject(error)
    }
)

// 响应拦截器
api.interceptors.response.use(
    response => {
        if (window.hideLoading) window.hideLoading()

        // 处理返回数据
        const res = response.data
        if (res.success === false) {
            return Promise.reject(new Error(res.message || '操作失败'))
        }
        return res
    },
    error => {
        if (window.hideLoading) window.hideLoading()

        if (error.response) {
            switch (error.response.status) {
                case 401:
                    // token过期或未登录
                    localStorage.removeItem('token')
                    localStorage.removeItem('user')
                    router.push('/login')
                    break
                case 403:
                    alert('权限不足')
                    break
                case 404:
                    console.error('请求的资源不存在')
                    break
                case 500:
                    alert('服务器内部错误')
                    break
                default:
                    console.error('请求错误:', error.message)
            }
        } else if (error.request) {
            alert('网络连接失败，请检查网络')
        } else {
            console.error('请求配置错误:', error.message)
        }

        return Promise.reject(error)
    }
)

// 文件上传方法
api.upload = function(url, file, data = {}) {
    const formData = new FormData()
    formData.append('file', file)
    Object.keys(data).forEach(key => {
        formData.append(key, data[key])
    })

    return this.post(url, formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    })
}

export default api