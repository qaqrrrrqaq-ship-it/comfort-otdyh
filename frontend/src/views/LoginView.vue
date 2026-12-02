
<script setup>
import { ref } from 'vue'
import { Sparkles, ArrowLeft } from '@lucide/vue'

const email = ref('')
const password = ref('')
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

      <form class="auth-form" @submit.prevent>
        <label for="email">Электронная почта</label>
        <input
          id="email"
          v-model="email"
          type="email"
          placeholder="example@mail.com"
          required
        />

        <label for="password">Пароль</label>
        <input
          id="password"
          v-model="password"
          type="password"
          placeholder="Введите пароль"
          required
        />

        <button type="submit" class="auth-button">
          Войти в аккаунт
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
