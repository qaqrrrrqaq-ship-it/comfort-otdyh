
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'

import {
  ArrowLeft,
  Globe2,
  Map,
  Users,
  UserRound,
  Phone,
  Hash,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { countriesApi } from '../services/api'

const route = useRoute()

const country = ref(null)
const loading = ref(true)
const errorMessage = ref('')

const currentUser = computed(() => {
  try {
    return JSON.parse(localStorage.getItem('auth_user') || '{}')
  } catch {
    return {}
  }
})

const userName = computed(() => currentUser.value.name || 'Администратор')
const userInitial = computed(() => userName.value.charAt(0).toUpperCase())

const clientsCount = computed(() => {
  return country.value?.tours?.reduce(
    (total, tour) => total + (tour.clients?.length || 0),
    0,
  ) || 0
})

async function loadCountry() {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await countriesApi.get(route.params.id)
    country.value = response.country
  } catch (error) {
    errorMessage.value =
      error.message || 'Не удалось загрузить информацию о стране.'
  } finally {
    loading.value = false
  }
}

onMounted(loadCountry)
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar active="countries" />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">УПРАВЛЕНИЕ СПРАВОЧНИКАМИ</span>
          <h1>Информация о стране</h1>
        </div>

        <div class="admin-profile">
          <div class="profile-avatar">{{ userInitial }}</div>
          <div>
            <strong>{{ userName }}</strong>
            <span>Управление системой</span>
          </div>
        </div>
      </header>

      <RouterLink to="/countries" class="country-back-link">
        <ArrowLeft :size="17" />
        Вернуться к списку стран
      </RouterLink>

      <div v-if="loading" class="countries-empty">
        Загружаем информацию о стране...
      </div>

      <div v-else-if="errorMessage" class="auth-error" role="alert">
        {{ errorMessage }}
      </div>

      <template v-else-if="country">
        <section class="country-detail-hero">
          <div class="country-detail-icon">
            <Globe2 :size="34" :stroke-width="1.4" />
          </div>

          <div>
            <span class="section-label">ТУРИСТИЧЕСКОЕ НАПРАВЛЕНИЕ</span>
            <h2>{{ country.name }}</h2>
            <p>Информация о турах и клиентах этого направления.</p>
          </div>
        </section>

        <section class="country-detail-stats">
          <article class="country-detail-stat">
            <div class="stat-icon">
              <Map :size="21" />
            </div>
            <div>
              <span>Всего туров</span>
              <strong>{{ country.tours?.length || 0 }}</strong>
            </div>
          </article>

          <article class="country-detail-stat">
            <div class="stat-icon">
              <Users :size="21" />
            </div>
            <div>
              <span>Всего клиентов</span>
              <strong>{{ clientsCount }}</strong>
            </div>
          </article>
        </section>

        <section class="country-detail-section">
          <div class="data-heading">
            <div>
              <span class="section-label">ТУРИСТИЧЕСКИЕ ПРЕДЛОЖЕНИЯ</span>
              <h2>Туры в стране</h2>
            </div>

            <span class="data-count">
              {{ country.tours?.length || 0 }} туров
            </span>
          </div>

          <div
            v-if="!country.tours?.length"
            class="dashboard-empty"
          >
            Для этой страны пока не создано ни одного тура.
          </div>

          <div v-else class="country-detail-tours">
            <article
              v-for="tour in country.tours"
              :key="tour.id"
              class="country-detail-tour"
            >
              <div class="country-tour-heading">
                <div class="recent-tour-icon">
                  <Map :size="21" />
                </div>

                <div class="recent-tour-info">
                  <strong>{{ tour.name }}</strong>
                  <span>Тур № {{ tour.number }}</span>
                </div>

                <span class="country-tour-clients-count">
                  {{ tour.clients?.length || 0 }}
                  {{
                    tour.clients?.length === 1
                      ? 'клиент'
                      : 'клиентов'
                  }}
                </span>
              </div>

              <div class="country-tour-clients">
                <span class="country-clients-label">
                  <Users :size="15" />
                  Клиенты тура
                </span>

                <div
                  v-if="!tour.clients?.length"
                  class="country-no-clients"
                >
                  Пока нет записанных клиентов.
                </div>

                <div
                  v-else
                  class="country-clients-list"
                >
                  <div
                    v-for="client in tour.clients"
                    :key="client.id"
                    class="country-client-item"
                  >
                    <div class="country-client-avatar">
                      <UserRound :size="17" />
                    </div>

                    <div class="country-client-info">
                      <strong>{{ client.full_name }}</strong>
                      <span>
                        <Phone :size="13" />
                        {{ client.phone }}
                      </span>
                    </div>

                    <span class="country-client-number">
                      <Hash :size="13" />
                      {{ client.number }}
                    </span>
                  </div>
                </div>
              </div>
            </article>
          </div>
        </section>
      </template>
    </main>
  </div>
</template>
