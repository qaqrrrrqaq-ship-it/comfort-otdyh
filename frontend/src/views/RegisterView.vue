
<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { Sparkles } from '@lucide/vue'
import { authApi } from '../services/api'

const router = useRouter()

const fullName = ref('')
const email = ref('')
const phone = ref('')
const password = ref('')
const passwordConfirmation = ref('')

const loading = ref(false)
const errorMessage = ref('')

async function register() {
  errorMessage.value = ''
  loading.value = true

  if (password.value !== passwordConfirmation.value) {
    errorMessage.value = 'Пароли не совпадают.'
    loading.value = false
    return
  }

  try {
    const response = await authApi.register({
      name: fullName.value,
      email: email.value,
      phone: phone.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    })

    localStorage.setItem('auth_token', response.token)
    localStorage.setItem('auth_user', JSON.stringify(response.user))

    router.push({ name: 'dashboard' })
  } catch (error) {
    if (error.status === 422) {
      errorMessage.value =
        Object.values(error.errors).flat()[0] ||
        'Проверьте правильность введённых данных.'
    } else {
      errorMessage.value =
        error.message || 'Не удалось создать аккаунт. Попробуйте ещё раз.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="auth-page">
    <section class="auth-card register-card">
      <RouterLink to="/" class="auth-logo">
        <Sparkles :size="21" :stroke-width="1.6" />
        Комфорт<span>Отдых</span>
      </RouterLink>

      <span class="section-label">НАЧНИТЕ СВОЁ ПУТЕШЕСТВИЕ</span>

      <h1>Создайте аккаунт</h1>

      <p class="auth-description">
        Зарегистрируйтесь, чтобы получить доступ к возможностям сервиса.
      </p>

      <form class="auth-form" @submit.prevent="register">
        <label for="fullName">ФИО</label>
        <input
          id="fullName"
          v-model.trim="fullName"
          type="text"
          placeholder="Иванов Иван Иванович"
          autocomplete="name"
          required
        />

        <label for="email">Электронная почта</label>
        <input
          id="email"
          v-model.trim="email"
          type="email"
          placeholder="example@mail.com"
          autocomplete="email"
          required
        />

        <label for="phone">Номер телефона</label>
        <input
          id="phone"
          v-model.trim="phone"
          type="tel"
          placeholder="+7 (___) ___-__-__"
          autocomplete="tel"
          required
        />

        <label for="password">Пароль</label>
        <input
          id="password"
          v-model="password"
          type="password"
          placeholder="Придумайте пароль"
          autocomplete="new-password"
          minlength="8"
          required
        />

        <label for="passwordConfirmation">Повторите пароль</label>
        <input
          id="passwordConfirmation"
          v-model="passwordConfirmation"
          type="password"
          placeholder="Повторите пароль"
          autocomplete="new-password"
          minlength="8"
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
          {{ loading ? 'Создаём аккаунт...' : 'Создать аккаунт' }}
        </button>
      </form>

      <p class="auth-footer">
        Уже есть аккаунт?
        <RouterLink to="/login">Войти</RouterLink>
      </p>

      <RouterLink to="/" class="back-home">
        Вернуться на главную
      </RouterLink>
    </section>
  </main>
</template>
