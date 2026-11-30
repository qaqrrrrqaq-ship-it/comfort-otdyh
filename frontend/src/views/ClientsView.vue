
<script setup>
import { ref } from 'vue'
import { Users, Trash2, Pencil, Plus, Phone, Ticket } from '@lucide/vue'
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
          <h2>Наши путешественники.</h2>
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

      <section class="data-section">
        <div class="data-heading">
          <div>
            <span class="section-label">КЛИЕНТСКАЯ БАЗА</span>
            <h2>Все клиенты</h2>
          </div>

          <span class="data-count">
            Всего {{ clients.length }}
          </span>
        </div>

        <div class="data-table clients-table">
          <div class="data-table-header clients-table-header">
            <span>№</span>
            <span>Клиент</span>
            <span>Телефон</span>
            <span>Номер</span>
            <span>Назначенный тур</span>
            <span>Действия</span>
          </div>

          <div
            v-for="(client, index) in clients"
            :key="client.id"
            class="data-table-row clients-table-row"
          >
            <span class="row-number">
              {{ String(index + 1).padStart(2, '0') }}
            </span>

            <strong>{{ client.name }}</strong>

            <span class="client-phone">
              <Phone :size="14" />
              {{ client.phone }}
            </span>

            <span class="client-number">
              {{ client.number }}
            </span>

            <div class="client-tour">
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
                <span>
                  <Ticket :size="14" />
                  {{ client.tour }}
                </span>

                <button
                  class="icon-action"
                  type="button"
                  aria-label="Изменить назначенный тур"
                  @click="startEditing(client)"
                >
                  <Pencil :size="15" />
                </button>
              </template>
            </div>

            <button
              class="delete-button"
              type="button"
              @click="deleteClient(client.id)"
            >
              <Trash2 :size="15" />
              Удалить
            </button>
          </div>

          <div v-if="clients.length === 0" class="empty-state">
            <Users :size="30" />
            <p>Список клиентов пока пуст.</p>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>
