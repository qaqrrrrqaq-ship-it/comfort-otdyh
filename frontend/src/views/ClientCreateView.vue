
<script setup>
import { ref } from 'vue'
import { UserPlus, User, Phone, Ticket } from '@lucide/vue'
import AppSidebar from '../components/AppSidebar.vue'

const fullName = ref('')
const phone = ref('')
const clientNumber = ref('')
const selectedTour = ref('')

const tours = [
  'Романтическая Италия',
  'Парижские каникулы',
  'Отдых на побережье',
  'Греческие острова',
]

function submitClient() {
  if (
    !fullName.value.trim() ||
    !phone.value.trim() ||
    !clientNumber.value.trim()
  ) {
    return
  }

  alert('Макет формы готов. Сохранение клиента будет реализовано позже.')

  fullName.value = ''
  phone.value = ''
  clientNumber.value = ''
  selectedTour.value = ''
}
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="clients" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ КЛИЕНТАМИ</span>
          <h1>Добавление клиента</h1>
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
          <h2>Новый путешественник.</h2>
          <p>
            Добавьте клиента в систему и при необходимости
            назначьте ему туристическое предложение.
          </p>
        </div>
      </section>

      <section class="form-section">
        <div class="form-heading">
          <span class="section-label">НОВАЯ ЗАПИСЬ</span>
          <h2>Информация о клиенте</h2>
          <p>Заполните необходимые данные.</p>
        </div>

        <form class="admin-form" @submit.prevent="submitClient">
          <label for="fullName">
            <User :size="15" />
            Фамилия, имя и отчество
          </label>

          <input
            id="fullName"
            v-model="fullName"
            type="text"
            placeholder="Введите ФИО клиента"
            maxlength="150"
            required
          />

          <label for="phone">
            <Phone :size="15" />
            Номер телефона
          </label>

          <input
            id="phone"
            v-model="phone"
            type="tel"
            placeholder="+7 900 000-00-00"
            maxlength="30"
            required
          />

          <label for="clientNumber">
            Номер клиента
          </label>

          <input
            id="clientNumber"
            v-model="clientNumber"
            type="text"
            placeholder="Например, CL-005"
            maxlength="50"
            required
          />

          <label for="selectedTour">
            <Ticket :size="15" />
            Назначенный тур
          </label>

          <select
            id="selectedTour"
            v-model="selectedTour"
          >
            <option value="">
              Не назначать тур
            </option>

            <option
              v-for="tour in tours"
              :key="tour"
              :value="tour"
            >
              {{ tour }}
            </option>
          </select>

          <div class="form-actions">
            <RouterLink to="/clients" class="secondary-button">
              Отмена
            </RouterLink>

            <button type="submit" class="primary-button">
              <UserPlus :size="16" />
              Сохранить клиента
            </button>
          </div>
        </form>
      </section>
    </main>
  </div>
</template>
