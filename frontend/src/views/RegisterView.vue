
<script setup>
import { ref } from 'vue'
import { Sparkles, ArrowLeft } from '@lucide/vue'

const fullName = ref('')
const email = ref('')
const phone = ref('')
const password = ref('')
const passwordConfirmation = ref('')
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

      <form class="auth-form" @submit.prevent>
        <label for="fullName">ФИО</label>
        <input
          id="fullName"
          v-model="fullName"
          type="text"
          placeholder="Иванов Иван Иванович"
          required
        />

        <label for="email">Электронная почта</label>
        <input
          id="email"
          v-model="email"
          type="email"
          placeholder="example@mail.com"
          required
        />

        <label for="phone">Номер телефона</label>
        <input
          id="phone"
          v-model="phone"
          type="tel"
          placeholder="+7 (___) ___-__-__"
          required
        />

        <label for="password">Пароль</label>
        <input
          id="password"
          v-model="password"
          type="password"
          placeholder="Придумайте пароль"
          required
        />

        <label for="passwordConfirmation">Повторите пароль</label>
        <input
          id="passwordConfirmation"
          v-model="passwordConfirmation"
          type="password"
          placeholder="Повторите пароль"
          required
        />

        <button type="submit" class="auth-button">
          Создать аккаунт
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
