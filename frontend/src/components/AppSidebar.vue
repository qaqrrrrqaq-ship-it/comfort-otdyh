
<script setup>
import {
  Sparkles,
  LayoutDashboard,
  Globe,
  Users,
  Map,
  Hotel,
  House,
  LogOut,
} from '@lucide/vue'

defineProps({
  active: {
    type: String,
    default: '',
  },
})
</script>

<template>
  <aside class="sidebar">
    <RouterLink to="/" class="auth-logo">
      <Sparkles :size="19" :stroke-width="1.7" />
      Комфорт<span>Отдых</span>
    </RouterLink>

    <span class="sidebar-label">ГЛАВНОЕ МЕНЮ</span>

    <nav class="sidebar-nav">
      <RouterLink
        to="/dashboard"
        class="sidebar-link"
        :class="{ active: active === 'dashboard' }"
      >
        <LayoutDashboard :size="19" />
        <span>Панель управления</span>
      </RouterLink>

      <RouterLink
        to="/countries"
        class="sidebar-link"
        :class="{ active: active === 'countries' }"
      >
        <Globe :size="19" />
        <span>Список стран</span>
      </RouterLink>

      <RouterLink
        to="/clients"
        class="sidebar-link"
        :class="{ active: active === 'clients' }"
      >
        <Users :size="19" />
        <span>Список клиентов</span>
      </RouterLink>

      <RouterLink
        to="/tours"
        class="sidebar-link"
        :class="{ active: active === 'tours' }"
      >
        <Map :size="19" />
        <span>Список туров</span>
      </RouterLink>

      <RouterLink to="/hotels" class="sidebar-link">
        <Hotel :size="19" />
        <span>Отели и номера</span>
      </RouterLink>
    </nav>

    <div class="sidebar-bottom">
      <RouterLink to="/" class="sidebar-link">
        <House :size="19" />
        <span>На главную</span>
      </RouterLink>

      <RouterLink to="/login" class="sidebar-link logout-link">
        <LogOut :size="19" />
        <span>Выйти</span>
      </RouterLink>
    </div>
  </aside>
</template>
