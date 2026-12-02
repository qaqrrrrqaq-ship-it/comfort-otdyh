
<script setup>
import {
  Globe,
  Map,
  Users,
  Hotel,
  ArrowUpRight,
  Sparkles,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'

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
          <div class="profile-avatar">А</div>
          <div>
            <strong>Администратор</strong>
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
