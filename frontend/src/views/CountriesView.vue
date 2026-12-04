
<script setup>
import { ref, computed, onMounted } from 'vue'
import {
  Plus,
  Trash2,
  Globe2,
  Pencil,
  Eye,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { countriesApi } from '../services/api'

const countries = ref([])
const loading = ref(true)
const deletingId = ref(null)
const errorMessage = ref('')
const successMessage = ref('')

const currentUser = computed(() => {
  try {
    return JSON.parse(localStorage.getItem('auth_user') || '{}')
  } catch {
    return {}
  }
})

const userName = computed(() => {
  return currentUser.value.name || 'Администратор'
})

const userInitial = computed(() => {
  return userName.value.charAt(0).toUpperCase()
})

async function loadCountries() {
  loading.value = true
  errorMessage.value = ''

  try {
    countries.value = await countriesApi.getAll()
  } catch (error) {
    errorMessage.value =
      error.message || 'Не удалось загрузить список стран.'
  } finally {
    loading.value = false
  }
}

async function deleteCountry(id) {
  const country = countries.value.find((item) => item.id === id)

  if (!country) return

  const confirmed = window.confirm(
    `Вы действительно хотите удалить страну «${country.name}»?`,
  )

  if (!confirmed) return

  deletingId.value = id
  errorMessage.value = ''
  successMessage.value = ''

  try {
    await countriesApi.delete(id)

    countries.value = countries.value.filter(
      (item) => item.id !== id,
    )

    successMessage.value = `Страна «${country.name}» успешно удалена.`
  } catch (error) {
    if (error.status === 422) {
      errorMessage.value =
        error.message ||
        'Нельзя удалить страну, к которой привязаны туры.'
    } else {
      errorMessage.value =
        error.message || 'Не удалось удалить страну.'
    }
  } finally {
    deletingId.value = null
  }
}

onMounted(loadCountries)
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
          <div class="profile-avatar">{{ userInitial }}</div>
          <div>
            <strong>{{ userName }}</strong>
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

        <p v-if="errorMessage" class="auth-error" role="alert">
          {{ errorMessage }}
        </p>

        <p v-if="successMessage" class="country-success" role="status">
          {{ successMessage }}
        </p>

        <div v-if="loading" class="countries-empty">
          Загружаем список стран...
        </div>

        <div
          v-else-if="countries.length"
          class="countries-grid"
        >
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
              <span class="country-status">
                {{ country.tours_count ?? 0 }}
                {{ country.tours_count === 1 ? 'тур' : 'туров' }}
              </span>

              <div class="country-card-actions">
                <RouterLink
                  :to="`/countries/${country.id}`"
                  class="country-edit-button"
                  :aria-label="`Подробнее о стране ${country.name}`"
                >
                  <Eye :size="17" />
                </RouterLink>

                <RouterLink
                  :to="`/countries/${country.id}/edit`"
                  class="country-edit-button"
                  :aria-label="`Редактировать страну ${country.name}`"
                >
                  <Pencil :size="17" />
                </RouterLink>

                <button
                  class="country-delete-button"
                  type="button"
                  :aria-label="`Удалить страну ${country.name}`"
                  :disabled="deletingId === country.id"
                  @click="deleteCountry(country.id)"
                >
                  <Trash2 :size="17" />
                </button>
              </div>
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
