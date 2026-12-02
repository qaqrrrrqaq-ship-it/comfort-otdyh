
<script setup>
import { ref } from 'vue'
import { ArrowLeft, Plus, Globe2, Check } from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'

const countryName = ref('')
const errorMessage = ref('')
const successMessage = ref('')

function submitCountry() {
  const name = countryName.value.trim()

  errorMessage.value = ''
  successMessage.value = ''

  if (!name) {
    errorMessage.value = 'Введите название страны.'
    return
  }

  if (name.length < 2) {
    errorMessage.value = 'Название должно содержать не менее двух символов.'
    return
  }

  successMessage.value =
    'Форма заполнена. Сохранение в базу данных подключим позже.'

  countryName.value = ''
}
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="countries" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ СПРАВОЧНИКАМИ</span>
          <h1>Добавление страны</h1>
        </div>

        <div class="admin-profile">
          <div class="profile-avatar">А</div>
          <div>
            <strong>Администратор</strong>
            <span>Управление системой</span>
          </div>
        </div>
      </header>

      <section class="page-intro">
        <div>
          <h2>Новое направление.</h2>
          <p>
            Добавьте страну, чтобы использовать её
            при создании туристических предложений.
          </p>
        </div>
      </section>

      <section class="form-section country-form-section">
        <div class="form-heading">
          <div class="form-heading-icon">
            <Globe2 :size="25" :stroke-width="1.5" />
          </div>

          <span class="section-label">НОВАЯ ЗАПИСЬ</span>
          <h2>Информация о стране</h2>
          <p>Укажите название нового туристического направления.</p>
        </div>

        <form class="admin-form" @submit.prevent="submitCountry">
          <label for="countryName">Название страны</label>

          <input
            id="countryName"
            v-model="countryName"
            type="text"
            placeholder="Например, Италия"
            maxlength="100"
            autocomplete="off"
            required
            @input="errorMessage = ''; successMessage = ''"
          />

          <p v-if="errorMessage" class="form-message form-error">
            {{ errorMessage }}
          </p>

          <p v-if="successMessage" class="form-message form-success">
            <Check :size="17" />
            {{ successMessage }}
          </p>

          <div class="form-actions">
            <RouterLink to="/countries" class="secondary-button">
              <ArrowLeft :size="17" />
              Вернуться к списку
            </RouterLink>

            <button type="submit" class="primary-button">
              <Plus :size="18" />
              Сохранить страну
            </button>
          </div>
        </form>
      </section>
    </main>
  </div>
</template>
