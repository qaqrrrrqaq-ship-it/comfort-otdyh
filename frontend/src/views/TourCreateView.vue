
<script setup>
import { ref } from 'vue'
import { Plus, Ticket, MapPin } from '@lucide/vue'
import AppSidebar from '../components/AppSidebar.vue'

const tourName = ref('')
const tourNumber = ref('')
const selectedCountry = ref('')

const countries = [
  'Италия',
  'Франция',
  'Испания',
  'Греция',
]

function submitTour() {
  if (
    !tourName.value.trim() ||
    !tourNumber.value.trim() ||
    !selectedCountry.value
  ) {
    return
  }

  alert('Макет формы готов. Сохранение тура будет реализовано позже.')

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

      <section class="form-section">
        <div class="form-heading">
          <span class="section-label">НОВОЕ ПРЕДЛОЖЕНИЕ</span>
          <h2>Информация о туре</h2>
          <p>Заполните все обязательные поля.</p>
        </div>

        <form class="admin-form" @submit.prevent="submitTour">
          <label for="tourName">
            <Ticket :size="15" />
            Название тура
          </label>

          <input
            id="tourName"
            v-model="tourName"
            type="text"
            placeholder="Например, Романтическая Италия"
            maxlength="150"
            required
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
          />

          <label for="selectedCountry">
            <MapPin :size="15" />
            Страна назначения
          </label>

          <select
            id="selectedCountry"
            v-model="selectedCountry"
            required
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

          <div class="form-actions">
            <RouterLink to="/tours" class="secondary-button">
              Отмена
            </RouterLink>

            <button type="submit" class="primary-button">
              <Plus :size="16" />
              Сохранить тур
            </button>
          </div>
        </form>
      </section>
    </main>
  </div>
</template>
