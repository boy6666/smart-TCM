<template>
  <div class="register-page">
    <div class="register-container">
      <el-card class="register-card">
        <template #header>
          <div class="card-header">
            <h2>用户注册</h2>
            <p>加入智慧中医平台，探索中医奥秘</p>
          </div>
        </template>

        <el-form
            ref="registerFormRef"
            :model="registerForm"
            :rules="registerRules"
            @submit.prevent="handleRegister"
        >
          <el-row :gutter="20">
            <el-col :span="12">
              <el-form-item prop="username">
                <el-input
                    v-model="registerForm.username"
                    placeholder="请输入用户名（字母开头）"
                    :prefix-icon="User"
                    @blur="validateUsernameFormat"
                />
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item prop="email">
                <el-input
                    v-model="registerForm.email"
                    placeholder="请输入邮箱"
                    :prefix-icon="Message"
                />
              </el-form-item>
            </el-col>
          </el-row>

          <el-row :gutter="20">
            <el-col :span="12">
              <el-form-item prop="password">
                <el-input
                    v-model="registerForm.password"
                    type="password"
                    placeholder="请输入密码（6-8位）"
                    :prefix-icon="Lock"
                    show-password
                />
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item prop="confirmPassword">
                <el-input
                    v-model="registerForm.confirmPassword"
                    type="password"
                    placeholder="请确认密码"
                    :prefix-icon="Lock"
                    show-password
                />
              </el-form-item>
            </el-col>
          </el-row>

          <el-form-item prop="address">
            <el-input
                v-model="registerForm.address"
                placeholder="请输入常用地址（选填）"
                :prefix-icon="Location"
            />
          </el-form-item>

          <el-form-item prop="agreement">
            <el-checkbox v-model="registerForm.agreement">
              我已阅读并同意
              <el-link type="primary" :underline="false">《用户协议》</el-link>
              和
              <el-link type="primary" :underline="false">《隐私政策》</el-link>
            </el-checkbox>
          </el-form-item>

          <el-form-item>
            <el-button
                type="primary"
                size="large"
                :loading="loading"
                @click="handleRegister"
                class="register-btn"
            >
              注册
            </el-button>
          </el-form-item>
        </el-form>

        <div class="register-footer">
          <p>已有账号？ <el-link type="primary" @click="goToLogin">立即登录</el-link></p>
        </div>
      </el-card>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { User, Lock, Message, Location } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'

const router = useRouter()
const userStore = useUserStore()
const registerFormRef = ref()

const registerForm = reactive({
  username: '',
  email: '',
  password: '',
  confirmPassword: '',
  address: '',
  agreement: false
})

const loading = ref(false)

// 自定义验证规则
const validateUsername = (rule, value, callback) => {
  if (!value) {
    callback(new Error('请输入用户名'))
  } else if (!/^[a-zA-Z]/.test(value)) {
    callback(new Error('用户名必须以字母开头'))
  } else if (value.length < 3 || value.length > 20) {
    callback(new Error('用户名长度在3-20个字符'))
  } else {
    callback()
  }
}

const validatePassword = (rule, value, callback) => {
  if (!value) {
    callback(new Error('请输入密码'))
  } else if (value.length < 6 || value.length > 8) {
    callback(new Error('密码长度必须在6-8位之间'))
  } else {
    callback()
  }
}

const validateConfirmPassword = (rule, value, callback) => {
  if (!value) {
    callback(new Error('请确认密码'))
  } else if (value !== registerForm.password) {
    callback(new Error('两次输入的密码不一致'))
  } else {
    callback()
  }
}

const registerRules = {
  username: [
    { validator: validateUsername, trigger: 'blur' }
  ],
  email: [
    { required: true, message: '请输入邮箱', trigger: 'blur' },
    { type: 'email', message: '请输入正确的邮箱地址', trigger: 'blur' }
  ],
  password: [
    { validator: validatePassword, trigger: 'blur' }
  ],
  confirmPassword: [
    { validator: validateConfirmPassword, trigger: 'blur' }
  ],
  agreement: [
    {
      validator: (rule, value, callback) => {
        if (!value) {
          callback(new Error('请同意用户协议'))
        } else {
          callback()
        }
      },
      trigger: 'change'
    }
  ]
}

function validateUsernameFormat() {
  // 前端验证用户名格式
  if (registerForm.username && !/^[a-zA-Z]/.test(registerForm.username)) {
    ElMessage.warning('用户名必须以字母开头')
  }
}

async function handleRegister() {
  try {
    await registerFormRef.value.validate()
    loading.value = true

    const result = await userStore.register(registerForm)

    if (result.success) {
      ElMessage.success('注册成功！请登录')
      router.push('/login')
    } else {
      ElMessage.error(result.message || '注册失败')
    }
  } catch (error) {
    ElMessage.error('注册失败，请检查表单')
  } finally {
    loading.value = false
  }
}

function goToLogin() {
  router.push('/login')
}
</script>

<style scoped>
.register-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.register-container {
  width: 100%;
  max-width: 600px;
}

.register-card {
  border-radius: 15px;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
}

.card-header {
  text-align: center;
  padding: 10px 0;
}

.card-header h2 {
  color: #333;
  font-size: 24px;
  margin-bottom: 8px;
}

.card-header p {
  color: #666;
  font-size: 14px;
}

.register-btn {
  width: 100%;
  height: 48px;
  font-size: 16px;
  background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
  border: none;
  border-radius: 8px;
}

.register-btn:hover {
  opacity: 0.9;
}

.register-footer {
  text-align: center;
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid #eee;
  color: #666;
}
</style>