
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

import {
  ArrowLeft,
  Plus,
  Globe2,
  Check,
  Pencil,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { countriesApi } from '../services/api'

const route = useRoute()
const router = useRouter()

const countryName = ref('')
const errorMessage = ref('')
const loading = ref(false)
const saving = ref(false)

const isEdit = computed(() => Boolean(route.params.id))

const pageTitle = computed(() =>
  isEdit.value ? 'Редактирование страны' : 'Добавление страны',
)

const pageSubtitle = computed(() =>
  isEdit.value
    ? 'Измените название туристического направления.'
    : 'Добавьте страну, чтобы использовать её при создании туристических предложений.',
)

const user = computed(() => {
  try {
    return JSON.parse(localStorage.getItem('auth_user') || '{}')
  } catch {
    return {}
  }
})

const userName = computed(() => user.value.name || 'Администратор')
const userInitial = computed(() => userName.value.charAt(0).toUpperCase())

async function loadCountry() {
  if (!isEdit.value) return

  loading.value = true
  errorMessage.value = ''

  try {
    const response = await countriesApi.get(route.params.id)
    countryName.value = response.country.name
  } catch (error) {
    errorMessage.value =
      error.message || 'Не удалось загрузить информацию о стране.'
  } finally {
    loading.value = false
  }
}

async function submitCountry() {
  const name = countryName.value.trim()

  errorMessage.value = ''

  if (!name) {
    errorMessage.value = 'Введите название страны.'
    return
  }

  if (name.length < 2) {
    errorMessage.value =
      'Название должно содержать не менее двух символов.'
    return
  }

  saving.value = true

  try {
    if (isEdit.value) {
      await countriesApi.update(route.params.id, { name })
    } else {
      await countriesApi.create({ name })
    }

    router.push('/countries')
  } catch (error) {
    if (error.status === 422) {
      errorMessage.value =
        Object.values(error.errors || {}).flat()[0] ||
        error.message ||
        'Проверьте правильность введённых данных.'
    } else {
      errorMessage.value =
        error.message || 'Не удалось сохранить страну.'
    }
  } finally {
    saving.value = false
  }
}

onMounted(loadCountry)
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="countries" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ СПРАВОЧНИКАМИ</span>
          <h1>{{ pageTitle }}</h1>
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
          <h2>
            {{ isEdit ? 'Обновление направления.' : 'Новое направление.' }}
          </h2>
          <p>{{ pageSubtitle }}</p>
        </div>
      </section>

      <section class="form-section country-form-section">
        <div class="form-heading">
          <div class="form-heading-icon">
            <Globe2 :size="25" :stroke-width="1.5" />
          </div>

          <span class="section-label">
            {{ isEdit ? 'ИЗМЕНЕНИЕ ЗАПИСИ' : 'НОВАЯ ЗАПИСЬ' }}
          </span>

          <h2>Информация о стране</h2>

          <p>
            {{ isEdit
              ? 'Укажите новое название туристического направления.'
              : 'Укажите название нового туристического направления.'
            }}
          </p>
        </div>

        <div v-if="loading" class="countries-empty">
          Загружаем информацию о стране...
        </div>

        <form v-else class="admin-form" @submit.prevent="submitCountry">
          <label for="countryName">Название страны</label>

          <input
            id="countryName"
            v-model.trim="countryName"
            type="text"
            placeholder="Например, Италия"
            maxlength="100"
            autocomplete="off"
            required
            @input="errorMessage = ''"
          />

          <p v-if="errorMessage" class="form-message form-error" role="alert">
            {{ errorMessage }}
          </p>

          <div class="form-actions">
            <RouterLink to="/countries" class="secondary-button">
              <ArrowLeft :size="17" />
              Вернуться к списку
            </RouterLink>

            <button
              type="submit"
              class="primary-button"
              :disabled="saving"
            >
              <Pencil v-if="isEdit" :size="17" />
              <Plus v-else :size="18" />

              {{
                saving
                  ? 'Сохранение...'
                  : isEdit
                    ? 'Сохранить изменения'
                    : 'Сохранить страну'
              }}
            </button>
          </div>
        </form>
      </section>
    </main>
  </div>
</template>
