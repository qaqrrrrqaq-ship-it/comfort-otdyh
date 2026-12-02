
<script setup>
import { ref } from 'vue'
import {
  Plus,
  Ticket,
  MapPin,
  ArrowLeft,
  Check,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'

const tourName = ref('')
const tourNumber = ref('')
const selectedCountry = ref('')

const errorMessage = ref('')
const successMessage = ref('')

const countries = [
  'Италия',
  'Франция',
  'Испания',
  'Греция',
]

function submitTour() {
  errorMessage.value = ''
  successMessage.value = ''

  if (!tourName.value.trim() || !tourNumber.value.trim() || !selectedCountry.value) {
    errorMessage.value = 'Заполните все обязательные поля.'
    return
  }

  successMessage.value =
    'Форма заполнена. Сохранение тура подключим позже.'

  tourName.value = ''
  tourNumber.value = ''
  selectedCountry.value = ''
}
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="tours" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ ТУРАМИ</span>
          <h1>Добавление тура</h1>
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
          <h2>Новое путешествие.</h2>
          <p>
            Создайте туристическое предложение
            и укажите страну назначения.
          </p>
        </div>
      </section>

      <section class="form-section tour-form-section">
        <div class="form-heading">
          <div class="form-heading-icon">
            <Ticket :size="25" :stroke-width="1.5" />
          </div>

          <span class="section-label">НОВОЕ ПРЕДЛОЖЕНИЕ</span>
          <h2>Информация о туре</h2>
          <p>Заполните все обязательные поля.</p>
        </div>

        <form class="admin-form" @submit.prevent="submitTour">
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
            @change="errorMessage = ''; successMessage = ''"
          >
            <option value="" disabled>
              Выберите страну
            </option>

            <option
              v-for="country in countries"
              :key="country"
              :value="country"
            >
              {{ country }}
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

            <button type="submit" class="primary-button">
              <Plus :size="18" />
              Сохранить тур
            </button>
          </div>
        </form>
      </section>
    </main>
  </div>
</template>
