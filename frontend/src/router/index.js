
import { createRouter, createWebHistory } from 'vue-router'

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
    },
    {
      path: '/register',
      name: 'register',
      component: RegisterView,
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: DashboardView,
    },
    {
      path: '/countries',
      name: 'countries',
      component: CountriesView,
    },
    {
      path: '/countries/create',
      name: 'country-create',
      component: CountryCreateView,
    },
    {
      path: '/tours',
      name: 'tours',
      component: ToursView,
    },
    {
      path: '/tours/create',
      name: 'tour-create',
      component: TourCreateView,
    },
    {
      path: '/clients',
      name: 'clients',
      component: ClientsView,
    },
    {
      path: '/clients/create',
      name: 'client-create',
      component: ClientCreateView,
    },
    {
      path: '/hotels',
      name: 'hotels',
      component: HotelsView,
    },
  ],
})

export default router
