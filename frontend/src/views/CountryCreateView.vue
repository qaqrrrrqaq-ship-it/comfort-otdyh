<script setup>
import { ref } from 'vue'
import AppSidebar from '../components/AppSidebar.vue'
const countryName = ref('')

function submitCountry() {
  if (!countryName.value.trim()) return

  alert('Макет формы готов. Сохранение в базу данных будет реализовано позже.')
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

      <section class="form-section">
        <div class="form-heading">
          <span class="section-label">НОВАЯ ЗАПИСЬ</span>
          <h2>Информация о стране</h2>
          <p>Заполните обязательное поле ниже.</p>
        </div>

        <form class="admin-form" @submit.prevent="submitCountry">
          <label for="countryName">Название страны</label>

          <input
            id="countryName"
            v-model="countryName"
            type="text"
            placeholder="Например, Италия"
            maxlength="100"
            required
          />

          <div class="form-actions">
            <RouterLink to="/countries" class="secondary-button">
              Отмена
            </RouterLink>

            <button type="submit" class="primary-button">
              Сохранить страну
            </button>
          </div>
        </form>
      </section>
    </main>
  </div>
</template>
