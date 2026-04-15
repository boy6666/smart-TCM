import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useAppStore = defineStore('app', () => {
    // 全局加载状态
    const loading = ref(false)
    const loadingText = ref('加载中...')

    // 全局配置
    const config = ref({
        theme: 'light',
        language: 'zh-CN'
    })

    // 显示loading
    function showLoading(text = '加载中...') {
        loading.value = true
        loadingText.value = text
    }

    // 隐藏loading
    function hideLoading() {
        loading.value = false
    }

    // 切换主题
    function toggleTheme() {
        config.value.theme = config.value.theme === 'light' ? 'dark' : 'light'
        document.documentElement.setAttribute('data-theme', config.value.theme)
    }

    return {
        loading,
        loadingText,
        config,
        showLoading,
        hideLoading,
        toggleTheme
    }
})