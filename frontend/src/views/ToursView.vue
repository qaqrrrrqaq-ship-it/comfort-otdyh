
<script setup>
import { ref } from 'vue'
import {
  Plus,
  Trash2,
  MapPin,
  Ticket,
  ArrowUpRight,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'

const tours = ref([
  {
    id: 1,
    name: 'Романтическая Италия',
    number: 'TR-001',
    country: 'Италия',
  },
  {
    id: 2,
    name: 'Парижские каникулы',
    number: 'TR-002',
    country: 'Франция',
  },
  {
    id: 3,
    name: 'Отдых на побережье',
    number: 'TR-003',
    country: 'Испания',
  },
  {
    id: 4,
    name: 'Греческие острова',
    number: 'TR-004',
    country: 'Греция',
  },
])

function deleteTour(id) {
  tours.value = tours.value.filter((tour) => tour.id !== id)
}
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="tours" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ ТУРАМИ</span>
          <h1>Список туров</h1>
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
          <h2>Путешествия начинаются здесь.</h2>
          <p>
            Управляйте туристическими предложениями,
            номерами и направлениями.
          </p>
        </div>

        <RouterLink to="/tours/create" class="primary-button">
          <Plus :size="18" />
          Добавить тур
        </RouterLink>
      </section>

      <section class="tours-section">
        <div class="data-heading">
          <div>
            <span class="section-label">КАТАЛОГ ПРЕДЛОЖЕНИЙ</span>
            <h2>Все туры</h2>
          </div>

          <span class="data-count">
            Всего {{ tours.length }}
          </span>
        </div>

        <div v-if="tours.length" class="tours-grid">
          <article
            v-for="tour in tours"
            :key="tour.id"
            class="tour-card"
          >
            <div class="tour-card-top">
              <span class="tour-card-number">
                {{ tour.number }}
              </span>

              <span class="tour-card-icon">
                <Ticket :size="23" :stroke-width="1.5" />
              </span>
            </div>

            <div class="tour-card-content">
              <span class="tour-caption">ТУРИСТИЧЕСКОЕ ПРЕДЛОЖЕНИЕ</span>
              <h3>{{ tour.name }}</h3>

              <div class="tour-card-country">
                <MapPin :size="16" />
                <span>{{ tour.country }}</span>
              </div>
            </div>

            <div class="tour-card-bottom">
              <span class="tour-status">В каталоге</span>

              <button
                class="tour-delete-button"
                type="button"
                :aria-label="`Удалить тур ${tour.name}`"
                @click="deleteTour(tour.id)"
              >
                <Trash2 :size="17" />
              </button>
            </div>
          </article>
        </div>

        <div v-else class="tours-empty">
          <Ticket :size="34" :stroke-width="1.4" />
          <h3>Пока нет туров</h3>
          <p>Добавьте первое туристическое предложение.</p>

          <RouterLink to="/tours/create" class="primary-button">
            <Plus :size="18" />
            Добавить тур
          </RouterLink>
        </div>
      </section>
    </main>
  </div>
</template>
