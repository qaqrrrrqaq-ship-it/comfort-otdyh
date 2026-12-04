
import { createRouter, createWebHistory } from 'vue-router'
import { authApi } from '../services/api'

import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import DashboardView from '../views/DashboardView.vue'
import CountriesView from '../views/CountriesView.vue'
import CountryCreateView from '../views/CountryCreateView.vue'
import ToursView from '../views/ToursView.vue'
import TourCreateView from '../views/TourCreateView.vue'
import ClientsView from '../views/ClientsView.vue'
import ClientCreateView from '../views/ClientCreateView.vue'
import HotelsView from '../views/HotelsView.vue'
import CountryView from '../views/CountryView.vue'
import TourView from '../views/TourView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: { guestOnly: true },
    },
    {
      path: '/register',
      name: 'register',
      component: RegisterView,
      meta: { guestOnly: true },
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: DashboardView,
      meta: { requiresAuth: true },
    },
    {
      path: '/countries',
      name: 'countries',
      component: CountriesView,
      meta: { requiresAuth: true },
    },
    {
      path: '/countries/create',
      name: 'country-create',
      component: CountryCreateView,
      meta: { requiresAuth: true },
    },
    {
      path: '/countries/:id/edit',
      name: 'country-edit',
      component: CountryCreateView,
      meta: { requiresAuth: true },
    },
    {
      path: '/countries/:id',
      name: 'country-detail',
      component: CountryView,
      meta: { requiresAuth: true },
    },
    {
      path: '/tours',
      name: 'tours',
      component: ToursView,
      meta: { requiresAuth: true },
    },
    {
      path: '/tours/create',
      name: 'tour-create',
      component: TourCreateView,
      meta: { requiresAuth: true },
    },
    {
      path: '/tours/:id/edit',
      name: 'tour-edit',
      component: TourCreateView,
      meta: { requiresAuth: true },
    },
    {
      path: '/tours/:id',
      name: 'tour-detail',
      component: TourView,
      meta: { requiresAuth: true },
    },
    {
      path: '/clients',
      name: 'clients',
      component: ClientsView,
      meta: { requiresAuth: true },
    },
    {
      path: '/clients/create',
      name: 'client-create',
      component: ClientCreateView,
      meta: { requiresAuth: true },
    },
    {
      path: '/clients/:id/edit',
      name: 'client-edit',
      component: ClientCreateView,
      meta: { requiresAuth: true },
    },
    {
      path: '/hotels',
      name: 'hotels',
      component: HotelsView,
      meta: { requiresAuth: true },
    },
  ],
})

let checkedToken = null
let authValid = false

async function checkAuthentication() {
  const token = localStorage.getItem('auth_token')

  if (!token) {
    checkedToken = null
    authValid = false
    return false
  }

  if (token === checkedToken) {
    return authValid
  }

  checkedToken = token

  try {
    await authApi.user()
    authValid = true
    return true
  } catch {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('auth_user')

    authValid = false
    return false
  }
}

router.beforeEach(async (to) => {
  const isAuthenticated = await checkAuthentication()

  if (to.meta.requiresAuth && !isAuthenticated) {
    return { name: 'login' }
  }

  if (to.meta.guestOnly && isAuthenticated) {
    return { name: 'dashboard' }
  }
})

export default router
