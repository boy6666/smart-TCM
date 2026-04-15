import { createRouter, createWebHistory } from 'vue-router'
import { useUserStore } from '@/stores/user'

const routes = [
    {
        path: '/',
        name: 'Home',
        component: () => import('@/views/home.vue'),
        meta: { title: '智慧中医平台 - 首页' }
    },
    {
        path: '/login',
        name: 'Login',
        component: () => import('@/views/auth/Login.vue'),
        meta: { title: '智慧中医平台 - 登录', guestOnly: true }
    },
    {
        path: '/register',
        name: 'Register',
        component: () => import('@/views/auth/Register.vue'),
        meta: { title: '智慧中医平台 - 注册', guestOnly: true }
    },
    {
        path: '/kepu',
        name: 'KepuList',
        component: () => import('@/views/kepu/List.vue'),
        meta: { title: '智慧中医平台 - 中医科普' }
    },
    {
        path: '/kepu/:id',
        name: 'KepuDetail',
        component: () => import('@/views/kepu/Detail.vue'),
        meta: { title: '智慧中医平台 - 科普详情', requiresAuth: true }
    },
    {
        path: '/herbs',
        name: 'HerbsList',
        component: () => import('@/views/herbs/List.vue'),
        meta: { title: '智慧中医平台 - 中药库' }
    },
    {
        path: '/herbs/:id',
        name: 'HerbDetail',
        component: () => import('@/views/herbs/Detail.vue'),
        meta: { title: '智慧中医平台 - 中药详情' }
    },
    {
        path: '/search',
        name: 'Search',
        component: () => import('@/views/Search.vue'),
        meta: { title: '智慧中医平台 - 搜索' }
    },
    {
        path: '/management',
        name: 'Management',
        component: () => import('@/views/management/Index.vue'),
        meta: { title: '智慧中医平台 - 内容管理', requiresAuth: true }
    },
    {
        path: '/profile',
        name: 'Profile',
        component: () => import('@/views/profile/Index.vue'),
        meta: { title: '智慧中医平台 - 个人中心', requiresAuth: true }
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

// 路由守卫
router.beforeEach(async (to, from, next) => {
    // 设置页面标题
    document.title = to.meta.title || '智慧中医平台'

    const userStore = useUserStore()

    // 检查登录状态
    if (!userStore.initialized) {
        await userStore.checkAuth()
    }

    // 需要登录的页面
    if (to.meta.requiresAuth && !userStore.isLoggedIn) {
        next({
            path: '/login',
            query: { redirect: to.fullPath }
        })
        return
    }

    // 只允许未登录用户访问的页面
    if (to.meta.guestOnly && userStore.isLoggedIn) {
        next('/')
        return
    }

    next()
})

export default router