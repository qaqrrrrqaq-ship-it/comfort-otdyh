<script setup>
const sections = [
  {
    number: '01',
    title: 'Страны',
    description: 'Просмотр и управление списком стран',
    link: '/countries',
    icon: '◎',
  },
  {
    number: '02',
    title: 'Туры',
    description: 'Управление туристическими направлениями',
    link: '/tours',
    icon: '✧',
  },
  {
    number: '03',
    title: 'Клиенты',
    description: 'Просмотр информации о клиентах',
    link: '/clients',
    icon: '♧',
  },
  {
    number: '04',
    title: 'Отели и номера',
    description: 'Просмотр отелей, номеров и клиентов',
    link: '/hotels',
    icon: '⌂',
  },
]
</script>

<template>
  <div class="dashboard-layout">
    <aside class="sidebar">
      <RouterLink to="/" class="auth-logo">
        ✦ Комфорт<span>Отдых</span>
      </RouterLink>

      <span class="sidebar-label">ГЛАВНОЕ МЕНЮ</span>

      <nav class="sidebar-nav">
        <RouterLink to="/dashboard" class="sidebar-link active">
          <span>▦</span>
          Панель управления
        </RouterLink>

        <RouterLink to="/countries" class="sidebar-link">
          <span>◎</span>
          Список стран
        </RouterLink>

        <RouterLink to="/clients" class="sidebar-link">
          <span>♧</span>
          Список клиентов
        </RouterLink>

        <RouterLink to="/tours" class="sidebar-link">
          <span>✧</span>
          Список туров
        </RouterLink>
      </nav>

      <div class="sidebar-bottom">
        <RouterLink to="/" class="sidebar-link">
          <span>↗</span>
          На главную
        </RouterLink>

        <RouterLink to="/login" class="sidebar-link logout-link">
          <span>↪</span>
          Выйти
        </RouterLink>
      </div>
    </aside>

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
        <div class="welcome-decoration">✦</div>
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
              <span class="card-icon">{{ section.icon }}</span>
            </div>

            <h3>{{ section.title }}</h3>
            <p>{{ section.description }}</p>

            <span class="card-link">Перейти <span>↗</span></span>
          </RouterLink>
        </div>
      </section>
    </main>
  </div>
</template>
