
<script setup>
import { ref, computed, onMounted } from 'vue'

import {
  Globe,
  Map,
  Users,
  Hotel,
  ArrowUpRight,
  Sparkles,
  CalendarDays,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import {
  countriesApi,
  toursApi,
  clientsApi,
} from '../services/api'

const sections = [
  {
    number: '01',
    title: 'Страны',
    description: 'Просмотр и управление списком стран',
    link: '/countries',
    icon: Globe,
  },
  {
    number: '02',
    title: 'Туры',
    description: 'Управление туристическими направлениями',
    link: '/tours',
    icon: Map,
  },
  {
    number: '03',
    title: 'Клиенты',
    description: 'Просмотр информации о клиентах',
    link: '/clients',
    icon: Users,
  },
  {
    number: '04',
    title: 'Отели и номера',
    description: 'Просмотр отелей, номеров и клиентов',
    link: '/hotels',
    icon: Hotel,
  },
]

const countriesCount = ref(0)
const toursCount = ref(0)
const clientsCount = ref(0)

const tours = ref([])
const loading = ref(true)
const errorMessage = ref('')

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

const recentTours = computed(() => {
  return [...tours.value]
    .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
    .slice(0, 4)
})

async function loadDashboard() {
  loading.value = true
  errorMessage.value = ''

  try {
    const [countriesData, toursData, clientsData] = await Promise.all([
      countriesApi.getAll(),
      toursApi.getAll(),
      clientsApi.getAll(),
    ])

    countriesCount.value = countriesData.length
    toursCount.value = toursData.length
    clientsCount.value = clientsData.length

    tours.value = toursData
  } catch (error) {
    errorMessage.value =
      error.message || 'Не удалось загрузить данные панели управления.'
  } finally {
    loading.value = false
  }
}

function formatDate(date) {
  if (!date) return 'Дата не указана'

  return new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(date))
}

onMounted(loadDashboard)
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="dashboard" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">РАБОЧЕЕ ПРОСТРАНСТВО</span>
          <h1>Панель управления</h1>
        </div>

        <div class="admin-profile">
          <div class="profile-avatar">{{ userInitial }}</div>
          <div>
            <strong>{{ userName }}</strong>
            <span>Управление системой</span>
          </div>
        </div>
      </header>

      <section class="dashboard-welcome">
        <div>
          <span>ДОБРО ПОЖАЛОВАТЬ</span>
          <h2>Всё для комфортного отдыха.</h2>
          <p>
            Управляйте странами, турами и клиентами
            в одном удобном пространстве.
          </p>
        </div>

        <div class="welcome-decoration">
          <Sparkles :size="48" :stroke-width="1.2" />
        </div>
      </section>

      <section class="dashboard-stats">
        <article class="dashboard-stat">
          <div class="stat-icon">
            <Globe :size="21" />
          </div>
          <div>
            <span>Всего стран</span>
            <strong>{{ loading ? '—' : countriesCount }}</strong>
          </div>
        </article>

        <article class="dashboard-stat">
          <div class="stat-icon">
            <Map :size="21" />
          </div>
          <div>
            <span>Всего туров</span>
            <strong>{{ loading ? '—' : toursCount }}</strong>
          </div>
        </article>

        <article class="dashboard-stat">
          <div class="stat-icon">
            <Users :size="21" />
          </div>
          <div>
            <span>Всего клиентов</span>
            <strong>{{ loading ? '—' : clientsCount }}</strong>
          </div>
        </article>
      </section>

      <p v-if="errorMessage" class="auth-error" role="alert">
        {{ errorMessage }}
      </p>

      <section class="dashboard-section">
        <div class="dashboard-section-heading">
          <div>
            <span class="section-label">УПРАВЛЕНИЕ</span>
            <h2>Разделы приложения</h2>
          </div>
        </div>

        <div class="dashboard-grid">
          <RouterLink
            v-for="section in sections"
            :key="section.number"
            :to="section.link"
            class="dashboard-card"
          >
            <div class="card-top">
              <span class="card-number">{{ section.number }}</span>

              <span class="card-icon">
                <component
                  :is="section.icon"
                  :size="24"
                  :stroke-width="1.6"
                />
              </span>
            </div>

            <h3>{{ section.title }}</h3>
            <p>{{ section.description }}</p>

            <span class="card-link">
              Перейти
              <ArrowUpRight :size="17" :stroke-width="1.8" />
            </span>
          </RouterLink>
        </div>
      </section>
    </main>
  </div>
</template>
