
<script setup>
import { ref } from 'vue'
import {
  Users,
  Trash2,
  Pencil,
  Plus,
  Phone,
  Ticket,
  UserRound,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'

const clients = ref([
  {
    id: 1,
    name: 'Анна Смирнова',
    phone: '+7 900 123-45-67',
    number: 'CL-001',
    tour: 'Романтическая Италия',
  },
  {
    id: 2,
    name: 'Михаил Иванов',
    phone: '+7 901 234-56-78',
    number: 'CL-002',
    tour: 'Парижские каникулы',
  },
  {
    id: 3,
    name: 'Елена Петрова',
    phone: '+7 902 345-67-89',
    number: 'CL-003',
    tour: 'Отдых на побережье',
  },
  {
    id: 4,
    name: 'Дмитрий Соколов',
    phone: '+7 903 456-78-90',
    number: 'CL-004',
    tour: 'Не назначен',
  },
])

const tours = [
  'Романтическая Италия',
  'Парижские каникулы',
  'Отдых на побережье',
  'Греческие острова',
]

const editingClient = ref(null)
const selectedTour = ref('')

function startEditing(client) {
  editingClient.value = client.id
  selectedTour.value = client.tour
}

function saveTour(client) {
  client.tour = selectedTour.value
  editingClient.value = null
}

function deleteClient(id) {
  clients.value = clients.value.filter(
    (client) => client.id !== id,
  )
}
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
          <div class="profile-avatar">А</div>
          <div>
            <strong>Администратор</strong>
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

        <div v-if="clients.length" class="clients-grid">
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

              <h3>{{ client.name }}</h3>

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
                  <option value="Не назначен">Не назначен</option>

                  <option
                    v-for="tour in tours"
                    :key="tour"
                    :value="tour"
                  >
                    {{ tour }}
                  </option>
                </select>

                <button
                  class="save-tour-button"
                  type="button"
                  @click="saveTour(client)"
                >
                  Сохранить
                </button>
              </template>

              <template v-else>
                <div class="client-tour-value">
                  <Ticket :size="16" />
                  <span>{{ client.tour }}</span>
                </div>
              </template>
            </div>

            <div class="client-card-actions">
              <button
                v-if="editingClient !== client.id"
                class="client-edit-button"
                type="button"
                @click="startEditing(client)"
              >
                <Pencil :size="15" />
                Изменить тур
              </button>

              <button
                class="client-delete-button"
                type="button"
                aria-label="Удалить клиента"
                @click="deleteClient(client.id)"
              >
                <Trash2 :size="16" />
              </button>
            </div>
          </article>
        </div>

        <div v-else class="clients-empty">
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
