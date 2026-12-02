
<script setup>
import { ref } from 'vue'
import { Plus, Trash2, Globe2, ArrowUpRight } from '@lucide/vue'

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
          <Plus :size="18" />
          Добавить страну
        </RouterLink>
      </section>

      <section class="countries-section">
        <div class="data-heading">
          <div>
            <span class="section-label">СПРАВОЧНИК</span>
            <h2>Все страны</h2>
          </div>

          <span class="data-count">
            Всего {{ countries.length }}
          </span>
        </div>

        <div v-if="countries.length" class="countries-grid">
          <article
            v-for="(country, index) in countries"
            :key="country.id"
            class="country-card"
          >
            <div class="country-card-top">
              <span class="country-number">
                {{ String(index + 1).padStart(2, '0') }}
              </span>

              <span class="country-icon">
                <Globe2 :size="23" :stroke-width="1.5" />
              </span>
            </div>

            <div class="country-card-content">
              <span class="country-caption">НАПРАВЛЕНИЕ</span>
              <h3>{{ country.name }}</h3>
            </div>

            <div class="country-card-bottom">
              <span class="country-status">В справочнике</span>

              <button
                class="country-delete-button"
                type="button"
                :aria-label="`Удалить страну ${country.name}`"
                @click="deleteCountry(country.id)"
              >
                <Trash2 :size="17" />
              </button>
            </div>
          </article>
        </div>

        <div v-else class="countries-empty">
          <Globe2 :size="34" :stroke-width="1.4" />
          <h3>Пока нет стран</h3>
          <p>Добавьте первое направление в справочник.</p>
          <RouterLink to="/countries/create" class="primary-button">
            <Plus :size="18" />
            Добавить страну
          </RouterLink>
        </div>
      </section>
    </main>
  </div>
</template>
