
<script setup>
import { ref } from 'vue'

import {
  Sparkles,
  LayoutDashboard,
  Globe,
  Users,
  Map,
  Hotel,
  House,
  LogOut,
  Menu,
  X,
} from '@lucide/vue'

defineProps({
  active: {
    type: String,
    default: '',
  },
})

const menuOpen = ref(false)

function closeMenu() {
  menuOpen.value = false
}
</script>

<template>
  <header class="mobile-sidebar-header">
    <RouterLink to="/" class="auth-logo" @click="closeMenu">
      <Sparkles :size="19" :stroke-width="1.7" />
      Комфорт<span>Отдых</span>
    </RouterLink>

    <button
      class="mobile-menu-button"
      type="button"
      :aria-label="menuOpen ? 'Закрыть меню' : 'Открыть меню'"
      @click="menuOpen = !menuOpen"
    >
      <X v-if="menuOpen" :size="24" />
      <Menu v-else :size="24" />
    </button>
  </header>

  <button
    v-if="menuOpen"
    class="sidebar-overlay"
    type="button"
    aria-label="Закрыть меню"
    @click="closeMenu"
  />

  <aside class="sidebar" :class="{ 'sidebar-open': menuOpen }">
    <RouterLink to="/" class="auth-logo" @click="closeMenu">
      <Sparkles :size="19" :stroke-width="1.7" />
      Комфорт<span>Отдых</span>
    </RouterLink>

    <span class="sidebar-label">ГЛАВНОЕ МЕНЮ</span>

    <nav class="sidebar-nav">
      <RouterLink
        to="/dashboard"
        class="sidebar-link"
        :class="{ active: active === 'dashboard' }"
        @click="closeMenu"
      >
        <LayoutDashboard :size="19" />
        <span>Панель управления</span>
      </RouterLink>

      <RouterLink
        to="/countries"
        class="sidebar-link"
        :class="{ active: active === 'countries' }"
        @click="closeMenu"
      >
        <Globe :size="19" />
        <span>Список стран</span>
      </RouterLink>

      <RouterLink
        to="/clients"
        class="sidebar-link"
        :class="{ active: active === 'clients' }"
        @click="closeMenu"
      >
        <Users :size="19" />
        <span>Список клиентов</span>
      </RouterLink>

      <RouterLink
        to="/tours"
        class="sidebar-link"
        :class="{ active: active === 'tours' }"
        @click="closeMenu"
      >
        <Map :size="19" />
        <span>Список туров</span>
      </RouterLink>

      <RouterLink
        to="/hotels"
        class="sidebar-link"
        :class="{ active: active === 'hotels' }"
        @click="closeMenu"
      >
        <Hotel :size="19" />
        <span>Отели и номера</span>
      </RouterLink>
    </nav>

    <div class="sidebar-bottom">
      <RouterLink to="/" class="sidebar-link" @click="closeMenu">
        <House :size="19" />
        <span>На главную</span>
      </RouterLink>

      <RouterLink to="/login" class="sidebar-link logout-link" @click="closeMenu">
        <LogOut :size="19" />
        <span>Выйти</span>
      </RouterLink>
    </div>
  </aside>
</template>
