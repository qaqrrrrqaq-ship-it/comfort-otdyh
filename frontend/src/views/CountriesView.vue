<script setup>
import { ref } from 'vue'
import AppSidebar from '../components/AppSidebar.vue'

const countries = ref([
  { id: 1, name: 'Италия' },
  { id: 2, name: 'Франция' },
  { id: 3, name: 'Испания' },
  { id: 4, name: 'Греция' },
])

function deleteCountry(id) {
  countries.value = countries.value.filter(
    (country) => country.id !== id,
  )
}
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="countries" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ СПРАВОЧНИКАМИ</span>
          <h1>Список стран</h1>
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
          <h2>Страны для путешествий.</h2>
          <p>
            Просматривайте список доступных стран
            и управляйте направлениями отдыха.
          </p>
        </div>

        <RouterLink to="/countries/create" class="primary-button">
          <span>+</span> Добавить страну
        </RouterLink>
      </section>

      <section class="data-section">
        <div class="data-heading">
          <div>
            <span class="section-label">СПРАВОЧНИК</span>
            <h2>Все страны</h2>
          </div>

          <span class="data-count">
            Всего {{ countries.length }}
          </span>
        </div>

        <div class="data-table">
          <div class="data-table-header">
            <span>№</span>
            <span>Название страны</span>
            <span>Действия</span>
          </div>

          <div
            v-for="(country, index) in countries"
            :key="country.id"
            class="data-table-row"
          >
            <span class="row-number">
              {{ String(index + 1).padStart(2, '0') }}
            </span>

            <strong>{{ country.name }}</strong>

            <button
              class="delete-button"
              type="button"
              @click="deleteCountry(country.id)"
            >
              Удалить
            </button>
          </div>

          <div v-if="countries.length === 0" class="empty-state">
            <span>✧</span>
            <p>Список стран пока пуст.</p>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>
