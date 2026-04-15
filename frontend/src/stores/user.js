import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import auth from '@/api/auth'

export const useUserStore = defineStore('user', () => {
    const user = ref(null)
    const isLoggedIn = ref(false)
    const initialized = ref(false)
    const loading = ref(false)

    // 静态用户数据 - 可以在这里添加多个测试用户
    const staticUsers = [
        {
            id: 1,
            username: 'testuser',
            password: '123456', // 测试用密码
            email: 'test@example.com',
            avatar: '/default-avatar.png',
            name: '测试用户'
        },
        {
            id: 2,
            username: 'admin',
            password: 'admin123',
            email: 'admin@example.com',
            avatar: '/admin-avatar.png',
            name: '管理员'
        }
    ]

    // 计算属性
    const username = computed(() => user.value?.username || '')
    const avatar = computed(() => user.value?.avatar || '/default-avatar.png')

    // 检查登录状态
    async function checkAuth() {
        try {
            // 先尝试正常API检查
            const response = await auth.checkAuth()
            if (response.data?.user) {
                user.value = response.data.user
                isLoggedIn.value = true
                initialized.value = true
                return isLoggedIn.value
            }
        } catch (error) {
            console.log('API检查失败，尝试本地存储检查')
        }

        // 如果API检查失败，检查本地存储
        const token = localStorage.getItem('token')
        const savedUser = localStorage.getItem('user')

        if (token && savedUser) {
            try {
                user.value = JSON.parse(savedUser)
                isLoggedIn.value = true
            } catch (e) {
                console.error('解析用户数据失败:', e)
            }
        }

        initialized.value = true
        return isLoggedIn.value
    }

    // 登录 - 支持静态用户和API登录
    async function login(credentials) {
        loading.value = true
        try {
            // 1. 首先尝试静态用户验证
            const staticUser = staticUsers.find(
                u => u.username === credentials.username && u.password === credentials.password
            )

            if (staticUser) {
                // 创建用户对象（不包含密码）
                const userData = {
                    id: staticUser.id,
                    username: staticUser.username,
                    email: staticUser.email,
                    avatar: staticUser.avatar,
                    name: staticUser.name,
                    isStaticUser: true // 标记为静态用户
                }

                user.value = userData
                isLoggedIn.value = true

                // 保存到本地存储（实际项目中不应在前端存储密码）
                localStorage.setItem('token', 'static-token-' + Date.now())
                localStorage.setItem('user', JSON.stringify(userData))

                return {
                    success: true,
                    data: {
                        user: userData,
                        token: 'static-token-' + Date.now()
                    },
                    message: '静态用户登录成功'
                }
            }

            // 2. 如果静态验证失败，尝试API登录
            console.log('静态用户验证失败，尝试API登录')
            const response = await auth.login(credentials)
            user.value = response.data.user
            isLoggedIn.value = true

            return { success: true, data: response.data }
        } catch (error) {
            return {
                success: false,
                message: error.message || '用户名或密码错误',
                isStaticUser: false
            }
        } finally {
            loading.value = false
        }
    }

    // 注册 - 静态用户模式下可以简化处理
    async function register(userData) {
        loading.value = true
        try {
            // 检查用户名是否已存在（静态用户）
            const userExists = staticUsers.some(u => u.username === userData.username)
            if (userExists) {
                return {
                    success: false,
                    message: '用户名已存在'
                }
            }

            // 如果是静态用户模式，直接创建并自动登录
            const newStaticUser = {
                id: staticUsers.length + 1,
                username: userData.username,
                password: userData.password,
                email: userData.email || '',
                avatar: userData.avatar || '/default-avatar.png',
                name: userData.name || userData.username
            }

            // 这里可以添加静态用户（注意：实际不会修改原数组，需要持久化存储）
            console.log('静态用户注册:', newStaticUser)

            // 自动登录
            const loginResult = await login({
                username: userData.username,
                password: userData.password
            })

            if (loginResult.success) {
                return {
                    success: true,
                    data: loginResult.data,
                    message: '注册并登录成功'
                }
            }

            return {
                success: false,
                message: '注册失败，请稍后重试'
            }
        } catch (error) {
            return {
                success: false,
                message: error.message || '注册失败'
            }
        } finally {
            loading.value = false
        }
    }

    // 登出
    async function logout() {
        try {
            // 如果是静态用户，也调用API登出（如果有）
            if (!user.value?.isStaticUser) {
                await auth.logout()
            }

            // 清除用户数据
            user.value = null
            isLoggedIn.value = false
            localStorage.removeItem('token')
            localStorage.removeItem('user')

            return { success: true }
        } catch (error) {
            console.error('登出失败:', error)
            return { success: false, message: error.message }
        }
    }

    // 获取静态用户列表（开发调试用）
    function getStaticUsers() {
        return staticUsers.map(({ password, ...user }) => user) // 不返回密码
    }

    return {
        user,
        isLoggedIn,
        initialized,
        loading,
        username,
        avatar,
        checkAuth,
        login,
        register,
        logout,
        getStaticUsers // 可选：用于调试查看静态用户
    }
})