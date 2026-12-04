
<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { Sparkles } from '@lucide/vue'
import { authApi } from '../services/api'

const router = useRouter()

const email = ref('')
const password = ref('')
const loading = ref(false)
const errorMessage = ref('')

async function login() {
  errorMessage.value = ''
  loading.value = true

  try {
    const response = await authApi.login({
      email: email.value,
      password: password.value,
    })

    localStorage.setItem('auth_token', response.token)
    localStorage.setItem('auth_user', JSON.stringify(response.user))

    router.push({ name: 'dashboard' })
  } catch (error) {
    if (error.status === 422) {
      errorMessage.value =
        Object.values(error.errors).flat()[0] ||
        'Проверьте правильность введённых данных.'
    } else if (error.status === 401) {
      errorMessage.value = 'Неверная электронная почта или пароль.'
    } else {
      errorMessage.value =
        error.message || 'Не удалось выполнить вход. Попробуйте ещё раз.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="auth-page">
    <section class="auth-card">
      <RouterLink to="/" class="auth-logo">
        <Sparkles :size="21" :stroke-width="1.6" />
        Комфорт<span>Отдых</span>
      </RouterLink>

      <span class="section-label">РАДЫ ВАС ВИДЕТЬ</span>

      <h1>С возвращением</h1>

      <p class="auth-description">
        Войдите в аккаунт, чтобы продолжить работу.
      </p>

      <form class="auth-form" @submit.prevent="login">
        <label for="email">Электронная почта</label>
        <input
          id="email"
          v-model.trim="email"
          type="email"
          placeholder="example@mail.com"
          autocomplete="email"
          required
        />

        <label for="password">Пароль</label>
        <input
          id="password"
          v-model="password"
          type="password"
          placeholder="Введите пароль"
          autocomplete="current-password"
          required
        />

        <p v-if="errorMessage" class="auth-error" role="alert">
          {{ errorMessage }}
        </p>

        <button
          type="submit"
          class="auth-button"
          :disabled="loading"
        >
          {{ loading ? 'Выполняется вход...' : 'Войти в аккаунт' }}
        </button>
      </form>

      <p class="auth-footer">
        Ещё нет аккаунта?
        <RouterLink to="/register">Зарегистрироваться</RouterLink>
      </p>

      <RouterLink to="/" class="back-home">
        Вернуться на главную
      </RouterLink>
    </section>
  </main>
</template>
