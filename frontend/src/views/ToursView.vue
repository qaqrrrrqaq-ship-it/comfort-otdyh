
<script setup>
import { ref, computed, onMounted } from 'vue'
import {
  Plus,
  Trash2,
  MapPin,
  Ticket,
  Pencil,
  Eye,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { toursApi } from '../services/api'

const tours = ref([])
const loading = ref(true)
const errorMessage = ref('')
const deletingId = ref(null)

const currentUser = computed(() => {
  try {
    return JSON.parse(localStorage.getItem('auth_user') || '{}')
  } catch {
    return {}
  }
})

const userName = computed(() => currentUser.value.name || 'Администратор')
const userInitial = computed(() => userName.value.charAt(0).toUpperCase())

async function loadTours() {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await toursApi.getAll()
    tours.value = Array.isArray(response) ? response : response.data || []
  } catch (error) {
    errorMessage.value = error.message || 'Не удалось загрузить список туров.'
  } finally {
    loading.value = false
  }
}

async function deleteTour(id) {
  const tour = tours.value.find((item) => item.id === id)

  if (!tour) return

  if (!confirm(`Вы действительно хотите удалить тур «${tour.name}»?`)) {
    return
  }

  deletingId.value = id
  errorMessage.value = ''

  try {
    await toursApi.delete(id)
    tours.value = tours.value.filter((item) => item.id !== id)
  } catch (error) {
    errorMessage.value = error.message || 'Не удалось удалить тур.'
  } finally {
    deletingId.value = null
  }
}

onMounted(loadTours)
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
          <div class="profile-avatar">{{ userInitial }}</div>
          <div>
            <strong>{{ userName }}</strong>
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

        <div v-if="errorMessage" class="form-error">
          {{ errorMessage }}
        </div>

        <div v-if="loading" class="tours-empty">
          <p>Загружаем список туров...</p>
        </div>

        <div v-else-if="tours.length" class="tours-grid">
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
                <span>{{ tour.country?.name || 'Страна не указана' }}</span>
              </div>
            </div>

            <div class="tour-card-bottom">
              <span class="tour-status">
                Клиентов: {{ tour.clients_count ?? 0 }}
              </span>

              <div class="tour-card-actions">
                <RouterLink
                  :to="`/tours/${tour.id}`"
                  class="tour-edit-button"
                  :aria-label="`Посмотреть тур ${tour.name}`"
                >
                  <Eye :size="17" />
                </RouterLink>

                <RouterLink
                  :to="`/tours/${tour.id}/edit`"
                  class="tour-edit-button"
                  :aria-label="`Редактировать тур ${tour.name}`"
                >
                  <Pencil :size="17" />
                </RouterLink>

                <button
                  class="tour-delete-button"
                  type="button"
                  :aria-label="`Удалить тур ${tour.name}`"
                  :disabled="deletingId === tour.id"
                  @click="deleteTour(tour.id)"
                >
                  <Trash2 :size="17" />
                </button>
              </div>
            </div>
          </article>
        </div>

        <div v-else-if="!loading" class="tours-empty">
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
