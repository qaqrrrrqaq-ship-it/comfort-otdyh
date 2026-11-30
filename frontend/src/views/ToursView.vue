
<script setup>
import { ref } from 'vue'
import { Plus, Trash2, MapPin, Ticket } from '@lucide/vue'
import AppSidebar from '../components/AppSidebar.vue'

const tours = ref([
  { id: 1, name: 'Романтическая Италия', number: 'TR-001', country: 'Италия' },
  { id: 2, name: 'Парижские каникулы', number: 'TR-002', country: 'Франция' },
  { id: 3, name: 'Отдых на побережье', number: 'TR-003', country: 'Испания' },
  { id: 4, name: 'Греческие острова', number: 'TR-004', country: 'Греция' },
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
          <Plus :size="17" />
          Добавить тур
        </RouterLink>
      </section>

      <section class="data-section">
        <div class="data-heading">
          <div>
            <span class="section-label">КАТАЛОГ ПРЕДЛОЖЕНИЙ</span>
            <h2>Все туры</h2>
          </div>

          <span class="data-count">
            Всего {{ tours.length }}
          </span>
        </div>

        <div class="data-table">
          <div class="data-table-header tours-table-header">
            <span>№</span>
            <span>Название тура</span>
            <span>Номер</span>
            <span>Страна</span>
            <span>Действия</span>
          </div>

          <div
            v-for="(tour, index) in tours"
            :key="tour.id"
            class="data-table-row tours-table-row"
          >
            <span class="row-number">
              {{ String(index + 1).padStart(2, '0') }}
            </span>

            <strong>{{ tour.name }}</strong>

            <span class="tour-number">
              <Ticket :size="14" />
              {{ tour.number }}
            </span>

            <span class="tour-country">
              <MapPin :size="14" />
              {{ tour.country }}
            </span>

            <button
              class="delete-button"
              type="button"
              @click="deleteTour(tour.id)"
              aria-label="Удалить тур"
            >
              <Trash2 :size="15" />
              Удалить
            </button>
          </div>

          <div v-if="tours.length === 0" class="empty-state">
            <Ticket :size="30" />
            <p>Список туров пока пуст.</p>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>
