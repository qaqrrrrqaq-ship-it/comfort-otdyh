
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import {
  Plus,
  Ticket,
  MapPin,
  ArrowLeft,
  Check,
  Pencil,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { toursApi, countriesApi } from '../services/api'

const route = useRoute()

const isEdit = computed(() => Boolean(route.params.id))

const tourName = ref('')
const tourNumber = ref('')
const selectedCountry = ref('')

const countries = ref([])
const loading = ref(true)
const saving = ref(false)

const errorMessage = ref('')
const successMessage = ref('')

const currentUser = computed(() => {
  try {
    return JSON.parse(localStorage.getItem('auth_user') || '{}')
  } catch {
    return {}
  }
})

const userName = computed(() => currentUser.value.name || 'Администратор')
const userInitial = computed(() => userName.value.charAt(0).toUpperCase())

async function loadData() {
  loading.value = true
  errorMessage.value = ''

  try {
    const countriesResponse = await countriesApi.getAll()

    countries.value = Array.isArray(countriesResponse)
      ? countriesResponse
      : countriesResponse.data || []

    if (isEdit.value) {
      const response = await toursApi.get(route.params.id)
      const tour = response.tour || response.data || response

      tourName.value = tour.name || ''
      tourNumber.value = tour.number || ''
      selectedCountry.value = String(tour.country_id || tour.country?.id || '')
    }
  } catch (error) {
    errorMessage.value = error.message || 'Не удалось загрузить данные.'
  } finally {
    loading.value = false
  }
}

async function submitTour() {
  errorMessage.value = ''
  successMessage.value = ''

  if (!tourName.value.trim() || !tourNumber.value.trim() || !selectedCountry.value) {
    errorMessage.value = 'Заполните все обязательные поля.'
    return
  }

  saving.value = true

  const data = {
    name: tourName.value.trim(),
    number: tourNumber.value.trim(),
    country_id: Number(selectedCountry.value),
  }

  try {
    if (isEdit.value) {
      await toursApi.update(route.params.id, data)
      successMessage.value = 'Изменения успешно сохранены.'
    } else {
      await toursApi.create(data)

      successMessage.value = 'Тур успешно добавлен.'
      tourName.value = ''
      tourNumber.value = ''
      selectedCountry.value = ''
    }
  } catch (error) {
    if (error.errors) {
      errorMessage.value = Object.values(error.errors).flat()[0] || error.message
    } else {
      errorMessage.value = error.message || 'Не удалось сохранить тур.'
    }
  } finally {
    saving.value = false
  }
}

onMounted(loadData)
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="tours" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ ТУРАМИ</span>
          <h1>{{ isEdit ? 'Редактирование тура' : 'Добавление тура' }}</h1>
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
          <h2>{{ isEdit ? 'Изменение предложения.' : 'Новое путешествие.' }}</h2>
          <p>
            {{ isEdit
              ? 'Обновите информацию о туристическом предложении.'
              : 'Создайте туристическое предложение и укажите страну назначения.'
            }}
          </p>
        </div>
      </section>

      <section class="form-section tour-form-section">
        <div class="form-heading">
          <div class="form-heading-icon">
            <Pencil v-if="isEdit" :size="25" :stroke-width="1.5" />
            <Ticket v-else :size="25" :stroke-width="1.5" />
          </div>

          <span class="section-label">
            {{ isEdit ? 'ИЗМЕНЕНИЕ ДАННЫХ' : 'НОВОЕ ПРЕДЛОЖЕНИЕ' }}
          </span>
          <h2>Информация о туре</h2>
          <p>Заполните все обязательные поля.</p>
        </div>

        <div v-if="loading" class="form-message">
          Загружаем данные...
        </div>

        <form v-else class="admin-form" @submit.prevent="submitTour">
          <label for="tourName">
            Название тура
          </label>

          <input
            id="tourName"
            v-model="tourName"
            type="text"
            placeholder="Например, Романтическая Италия"
            maxlength="150"
            required
            @input="errorMessage = ''; successMessage = ''"
          />

          <label for="tourNumber">
            Номер тура
          </label>

          <input
            id="tourNumber"
            v-model="tourNumber"
            type="text"
            placeholder="Например, TR-005"
            maxlength="50"
            required
            @input="errorMessage = ''; successMessage = ''"
          />

          <label for="selectedCountry" class="country-field-label">
            <MapPin :size="15" />
            <span>Страна назначения</span>
          </label>

          <select
            id="selectedCountry"
            v-model="selectedCountry"
            required
            :disabled="countries.length === 0"
            @change="errorMessage = ''; successMessage = ''"
          >
            <option value="" disabled>
              Выберите страну
            </option>

            <option
              v-for="country in countries"
              :key="country.id"
              :value="String(country.id)"
            >
              {{ country.name }}
            </option>
          </select>

          <p v-if="errorMessage" class="form-message form-error">
            {{ errorMessage }}
          </p>

          <p v-if="successMessage" class="form-message form-success">
            <Check :size="17" />
            {{ successMessage }}
          </p>

          <div class="form-actions">
            <RouterLink to="/tours" class="secondary-button">
              <ArrowLeft :size="17" />
              Вернуться к списку
            </RouterLink>

            <button
              type="submit"
              class="primary-button"
              :disabled="saving || countries.length === 0"
            >
              <Check v-if="isEdit" :size="18" />
              <Plus v-else :size="18" />
              {{ saving ? 'Сохранение...' : isEdit ? 'Сохранить изменения' : 'Сохранить тур' }}
            </button>
          </div>
        </form>

        <p v-if="!loading && !countries.length" class="form-message form-error">
          Сначала добавьте хотя бы одну страну назначения.
        </p>
      </section>
    </main>
  </div>
</template>
