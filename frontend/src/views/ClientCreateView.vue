
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import {
  UserPlus,
  User,
  Phone,
  Ticket,
  ArrowLeft,
  Check,
  Save,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { clientsApi, toursApi } from '../services/api'

const route = useRoute()
const router = useRouter()

const isEdit = computed(() => Boolean(route.params.id))

const fullName = ref('')
const phone = ref('')
const clientNumber = ref('')
const selectedTour = ref('')

const tours = ref([])
const loadingTours = ref(true)
const loadingClient = ref(false)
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
  loadingTours.value = true
  loadingClient.value = isEdit.value
  errorMessage.value = ''

  try {
    const [toursResponse, clientResponse] = await Promise.all([
      toursApi.getAll(),
      isEdit.value
        ? clientsApi.get(route.params.id)
        : Promise.resolve(null),
    ])

    tours.value = Array.isArray(toursResponse)
      ? toursResponse
      : toursResponse.data || toursResponse.tours || []

    if (isEdit.value) {
      const client =
        clientResponse.client ||
        clientResponse.data ||
        clientResponse

      fullName.value = client.full_name || ''
      phone.value = client.phone || ''
      clientNumber.value = client.number || ''

      selectedTour.value = client.tour_id
        ? String(client.tour_id)
        : client.tour?.id
          ? String(client.tour.id)
          : ''
    }
  } catch (error) {
    errorMessage.value = error.message || 'Не удалось загрузить данные.'
  } finally {
    loadingTours.value = false
    loadingClient.value = false
  }
}

async function submitClient() {
  errorMessage.value = ''
  successMessage.value = ''

  if (
    !fullName.value.trim() ||
    !phone.value.trim() ||
    !clientNumber.value.trim()
  ) {
    errorMessage.value = 'Заполните все обязательные поля.'
    return
  }

  saving.value = true

  const data = {
    full_name: fullName.value.trim(),
    phone: phone.value.trim(),
    number: clientNumber.value.trim(),
    tour_id: selectedTour.value ? Number(selectedTour.value) : null,
  }

  try {
    if (isEdit.value) {
      await clientsApi.update(route.params.id, data)
      successMessage.value = 'Данные клиента успешно обновлены.'

      setTimeout(() => {
        router.push('/clients')
      }, 700)
    } else {
      await clientsApi.create(data)

      successMessage.value = 'Клиент успешно добавлен.'

      fullName.value = ''
      phone.value = ''
      clientNumber.value = ''
      selectedTour.value = ''
    }
  } catch (error) {
    if (error.errors) {
      errorMessage.value =
        Object.values(error.errors).flat()[0] || error.message
    } else {
      errorMessage.value = error.message || 'Не удалось сохранить клиента.'
    }
  } finally {
    saving.value = false
  }
}

onMounted(loadData)
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="clients" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ КЛИЕНТАМИ</span>
          <h1>{{ isEdit ? 'Редактирование клиента' : 'Добавление клиента' }}</h1>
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
          <h2>{{ isEdit ? 'Изменение данных путешественника' : 'Новый путешественник' }}</h2>
          <p>
            {{
              isEdit
                ? 'Обновите информацию о клиенте и его туристическом предложении.'
                : 'Добавьте клиента в систему и при необходимости назначьте ему туристическое предложение.'
            }}
          </p>
        </div>
      </section>

      <section class="form-section client-form-section">
        <div class="form-heading">
          <div class="form-heading-icon">
            <UserPlus v-if="!isEdit" :size="25" :stroke-width="1.5" />
            <Save v-else :size="25" :stroke-width="1.5" />
          </div>

          <span class="section-label">
            {{ isEdit ? 'ИЗМЕНЕНИЕ ЗАПИСИ' : 'НОВАЯ ЗАПИСЬ' }}
          </span>

          <h2>Информация о клиенте</h2>
          <p>Заполните необходимые данные.</p>
        </div>

        <div v-if="loadingClient" class="form-loading">
          Загрузка информации о клиенте...
        </div>

        <form v-else class="admin-form" @submit.prevent="submitClient">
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
            @input="errorMessage = ''; successMessage = ''"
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
            @input="errorMessage = ''; successMessage = ''"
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
            @input="errorMessage = ''; successMessage = ''"
          />

          <label for="selectedTour" class="client-tour-field-label">
            <Ticket :size="15" />
            <span>Назначенный тур</span>
          </label>

          <select
            id="selectedTour"
            v-model="selectedTour"
            :disabled="loadingTours"
            @change="errorMessage = ''; successMessage = ''"
          >
            <option value="">
              {{ loadingTours ? 'Загрузка туров...' : 'Не назначать тур' }}
            </option>

            <option
              v-for="tour in tours"
              :key="tour.id"
              :value="String(tour.id)"
            >
              {{ tour.name }}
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
            <RouterLink to="/clients" class="secondary-button">
              <ArrowLeft :size="17" />
              Вернуться к списку
            </RouterLink>

            <button
              type="submit"
              class="primary-button"
              :disabled="saving || loadingTours"
            >
              <UserPlus v-if="!isEdit" :size="17" />
              <Save v-else :size="17" />

              {{
                saving
                  ? 'Сохранение...'
                  : isEdit
                    ? 'Сохранить изменения'
                    : 'Сохранить клиента'
              }}
            </button>
          </div>
        </form>
      </section>
    </main>
  </div>
</template>

<style scoped>
.form-loading {
  padding: 35px 20px;
  color: #879187;
  text-align: center;
}
</style>
