
<script setup>
import { ref, computed, onMounted } from 'vue'
import {
  Users,
  Trash2,
  Pencil,
  Plus,
  Phone,
  Ticket,
  UserRound,
  Check,
  X,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { clientsApi, toursApi } from '../services/api'

const clients = ref([])
const tours = ref([])

const loading = ref(true)
const errorMessage = ref('')
const deletingId = ref(null)
const editingClient = ref(null)
const selectedTour = ref('')
const savingTour = ref(false)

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
    const [clientsResponse, toursResponse] = await Promise.all([
      clientsApi.getAll(),
      toursApi.getAll(),
    ])

    clients.value = Array.isArray(clientsResponse)
      ? clientsResponse
      : clientsResponse.data || []

    tours.value = Array.isArray(toursResponse)
      ? toursResponse
      : toursResponse.data || []
  } catch (error) {
    errorMessage.value = error.message || 'Не удалось загрузить данные.'
  } finally {
    loading.value = false
  }
}

function startEditing(client) {
  editingClient.value = client.id
  selectedTour.value = client.tour_id ? String(client.tour_id) : ''
  errorMessage.value = ''
}

function cancelEditing() {
  editingClient.value = null
  selectedTour.value = ''
}

async function saveTour(client) {
  errorMessage.value = ''
  savingTour.value = true

  try {
    await clientsApi.update(client.id, {
      full_name: client.full_name,
      phone: client.phone,
      number: client.number,
      tour_id: selectedTour.value ? Number(selectedTour.value) : null,
    })

    const response = await clientsApi.get(client.id)
    const updatedClient = response.client || response

    clients.value = clients.value.map((item) =>
      item.id === client.id ? updatedClient : item,
    )

    cancelEditing()
  } catch (error) {
    if (error.errors) {
      errorMessage.value = Object.values(error.errors).flat()[0] || error.message
    } else {
      errorMessage.value = error.message || 'Не удалось изменить назначенный тур.'
    }
  } finally {
    savingTour.value = false
  }
}

async function deleteClient(id) {
  const client = clients.value.find((item) => item.id === id)

  if (!client) return

  if (!confirm(`Вы действительно хотите удалить клиента «${client.full_name}»?`)) {
    return
  }

  errorMessage.value = ''
  deletingId.value = id

  try {
    await clientsApi.delete(id)
    clients.value = clients.value.filter((item) => item.id !== id)

    if (editingClient.value === id) {
      cancelEditing()
    }
  } catch (error) {
    errorMessage.value = error.message || 'Не удалось удалить клиента.'
  } finally {
    deletingId.value = null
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
          <h1>Список клиентов</h1>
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
          <h2>Наши путешественники</h2>
          <p>
            Просматривайте информацию о клиентах
            и управляйте назначенными турами.
          </p>
        </div>

        <RouterLink to="/clients/create" class="primary-button">
          <Plus :size="17" />
          Добавить клиента
        </RouterLink>
      </section>

      <section class="clients-section">
        <div class="data-heading">
          <div>
            <span class="section-label">КЛИЕНТСКАЯ БАЗА</span>
            <h2>Все клиенты</h2>
          </div>

          <span class="data-count">
            Всего {{ clients.length }}
          </span>
        </div>

        <div v-if="errorMessage" class="form-error">
          {{ errorMessage }}
        </div>

        <div v-if="loading" class="clients-empty">
          <p>Загружаем список клиентов...</p>
        </div>

        <div v-else-if="clients.length" class="clients-grid">
          <article
            v-for="(client, index) in clients"
            :key="client.id"
            class="client-card"
          >
            <div class="client-card-top">
              <div class="client-avatar">
                <UserRound :size="23" :stroke-width="1.5" />
              </div>

              <span class="client-card-number">
                {{ client.number }}
              </span>
            </div>

            <div class="client-card-content">
              <span class="client-card-index">
                КЛИЕНТ {{ String(index + 1).padStart(2, '0') }}
              </span>

              <h3>{{ client.full_name }}</h3>

              <div class="client-card-phone">
                <Phone :size="15" />
                <span>{{ client.phone }}</span>
              </div>
            </div>

            <div class="client-card-tour">
              <span class="client-tour-label">НАЗНАЧЕННЫЙ ТУР</span>

              <template v-if="editingClient === client.id">
                <select
                  v-model="selectedTour"
                  class="inline-tour-select"
                >
                  <option value="">Не назначен</option>

                  <option
                    v-for="tour in tours"
                    :key="tour.id"
                    :value="String(tour.id)"
                  >
                    {{ tour.name }}
                  </option>
                </select>

                <div class="inline-tour-actions">
                  <button
                    class="save-tour-button"
                    type="button"
                    :disabled="savingTour"
                    @click="saveTour(client)"
                  >
                    
                    {{ savingTour ? 'Сохранение...' : 'Сохранить' }}
                  </button>

                  <button
                    class="cancel-tour-button"
                    type="button"
                    :disabled="savingTour"
                    aria-label="Отменить изменение"
                    @click="cancelEditing"
                  >
                    <X :size="16" />
                  </button>
                </div>
              </template>

              <template v-else>
                <div class="client-tour-value">
                  <Ticket :size="16" />
                  <span>{{ client.tour?.name || 'Не назначен' }}</span>
                </div>
              </template>
            </div>

            <div class="client-card-actions">
              <RouterLink
                :to="`/clients/${client.id}/edit`"
                class="client-edit-button"
              >
                <Pencil :size="15" />
                Редактировать
              </RouterLink>

              <button
                v-if="editingClient !== client.id"
                class="client-edit-button"
                type="button"
                @click="startEditing(client)"
              >
                <Ticket :size="15" />
                Изменить тур
              </button>

              <button
                class="client-delete-button"
                type="button"
                :aria-label="`Удалить клиента ${client.full_name}`"
                :disabled="deletingId === client.id"
                @click="deleteClient(client.id)"
              >
                <Trash2 :size="16" />
              </button>
            </div>
          </article>
        </div>

        <div v-else-if="!loading" class="clients-empty">
          <Users :size="32" :stroke-width="1.5" />
          <h3>Список клиентов пока пуст</h3>
          <p>Добавьте первого клиента, чтобы начать работу.</p>

          <RouterLink to="/clients/create" class="primary-button">
            <Plus :size="17" />
            Добавить клиента
          </RouterLink>
        </div>
      </section>
    </main>
  </div>
</template>
