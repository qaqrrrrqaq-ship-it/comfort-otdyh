
<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import {
  ArrowLeft,
  MapPin,
  Ticket,
  Users,
  Pencil,
  Phone,
  UserRound,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'
import { toursApi } from '../services/api'

const route = useRoute()

const tour = ref(null)
const loading = ref(true)
const errorMessage = ref('')

const user = JSON.parse(localStorage.getItem('auth_user') || '{}')

const userName = user.name || 'Пользователь'
const userInitial = userName.charAt(0).toUpperCase()

async function loadTour() {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await toursApi.get(route.params.id)
    tour.value = response.tour || response.data || response
  } catch (error) {
    errorMessage.value = error.message || 'Не удалось загрузить информацию о туре'
  } finally {
    loading.value = false
  }
}

onMounted(loadTour)
</script>

<template>
  <div class="app-layout">
    <AppSidebar />

    <main class="main-content">
      <header class="page-header">
        <div>
          <span class="page-eyebrow">Управление турами</span>
          <h1>Информация о туре</h1>
          <p>Подробности тура и список его клиентов</p>
        </div>

        <div class="profile-avatar">{{ userInitial }}</div>
      </header>

      <div class="tour-detail-content">
        <RouterLink to="/tours" class="back-link">
          <ArrowLeft :size="18" />
          Вернуться к турам
        </RouterLink>

        <div v-if="loading" class="detail-state">
          Загрузка информации о туре...
        </div>

        <div v-else-if="errorMessage" class="detail-state error-state">
          {{ errorMessage }}
        </div>

        <template v-else-if="tour">
          <section class="tour-detail-card">
            <div class="tour-detail-heading">
              <div class="tour-detail-icon">
                <Ticket :size="25" />
              </div>

              <RouterLink
                :to="`/tours/${tour.id}/edit`"
                class="tour-detail-edit"
              >
                <Pencil :size="16" />
                Редактировать
              </RouterLink>
            </div>

            <span class="detail-label">Название тура</span>
            <h2>{{ tour.name }}</h2>

            <div class="tour-detail-info">
              <div class="detail-info-item">
                <span>Номер тура</span>
                <strong>{{ tour.number }}</strong>
              </div>

              <div class="detail-info-item">
                <span>Страна назначения</span>
                <strong>
                  <MapPin :size="16" />
                  {{ tour.country?.name || 'Не указана' }}
                </strong>
              </div>

              <div class="detail-info-item">
                <span>Количество клиентов</span>
                <strong>
                  <Users :size="16" />
                  {{ tour.clients?.length ?? tour.clients_count ?? 0 }}
                </strong>
              </div>
            </div>
          </section>

          <section class="tour-clients-section">
            <div class="section-heading">
              <div>
                <span class="page-eyebrow">Участники поездки</span>
                <h2>Клиенты тура</h2>
              </div>

              <span class="clients-count">
                {{ tour.clients?.length ?? 0 }}
              </span>
            </div>

            <div
              v-if="!tour.clients || tour.clients.length === 0"
              class="empty-clients"
            >
              <Users :size="28" />
              <h3>Пока нет клиентов</h3>
              <p>К этому туру ещё не прикреплён ни один клиент.</p>
            </div>

            <div v-else class="tour-clients-list">
              <article
                v-for="client in tour.clients"
                :key="client.id"
                class="tour-client-card"
              >
                <div class="client-avatar">
                  <UserRound :size="20" />
                </div>

                <div class="client-info">
                  <strong>{{ client.full_name }}</strong>
                  <span>
                    <Phone :size="14" />
                    {{ client.phone }}
                  </span>
                </div>

                <span class="client-number">
                  № {{ client.number }}
                </span>
              </article>
            </div>
          </section>
        </template>
      </div>
    </main>
  </div>
</template>

<style scoped>
.tour-detail-content {
  max-width: 1050px;
  margin: 0 auto;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  margin-bottom: 25px;
  color: #647568;
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
  transition: color 0.2s;
}

.back-link:hover {
  color: #294d37;
}

.detail-state {
  padding: 45px 20px;
  text-align: center;
  color: #748075;
  background: #fff;
  border: 1px solid #e9ece5;
  border-radius: 18px;
}

.error-state {
  color: #b94a48;
}

.tour-detail-card {
  padding: 32px;
  background: #fff;
  border: 1px solid #e9ece5;
  border-radius: 20px;
}

.tour-detail-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 28px;
}

.tour-detail-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 52px;
  height: 52px;
  color: #41634b;
  background: #edf2eb;
  border-radius: 15px;
}

.tour-detail-edit {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 15px;
  color: #41634b;
  background: #edf2eb;
  border-radius: 10px;
  text-decoration: none;
  font-size: 13px;
  font-weight: 600;
  transition: background 0.2s;
}

.tour-detail-edit:hover {
  background: #e1eadf;
}

.detail-label {
  color: #879187;
  font-size: 13px;
}

.tour-detail-card h2 {
  margin: 8px 0 30px;
  color: #263b32;
  font-family: 'Playfair Display', serif;
  font-size: 32px;
  font-weight: 600;
}

.tour-detail-info {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  padding-top: 24px;
  border-top: 1px solid #edf0e9;
}

.detail-info-item {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.detail-info-item > span {
  color: #879187;
  font-size: 13px;
}

.detail-info-item strong {
  display: flex;
  align-items: center;
  gap: 7px;
  color: #344b3b;
  font-size: 15px;
}

.tour-clients-section {
  margin-top: 38px;
}

.section-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20px;
}

.section-heading h2 {
  margin: 7px 0 0;
  color: #263b32;
  font-family: 'Playfair Display', serif;
  font-size: 25px;
  font-weight: 600;
}

.clients-count {
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 34px;
  height: 34px;
  padding: 0 10px;
  color: #41634b;
  background: #edf2eb;
  border-radius: 10px;
  font-weight: 600;
}

.empty-clients {
  padding: 40px 20px;
  text-align: center;
  color: #879187;
  background: #fff;
  border: 1px dashed #dce3d9;
  border-radius: 18px;
}

.empty-clients h3 {
  margin: 13px 0 7px;
  color: #344b3b;
  font-size: 16px;
}

.empty-clients p {
  margin: 0;
  font-size: 13px;
}

.tour-clients-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.tour-client-card {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 17px 20px;
  background: #fff;
  border: 1px solid #e9ece5;
  border-radius: 15px;
}

.client-avatar {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 42px;
  height: 42px;
  flex-shrink: 0;
  color: #41634b;
  background: #edf2eb;
  border-radius: 12px;
}

.client-info {
  display: flex;
  flex: 1;
  flex-direction: column;
  gap: 6px;
  min-width: 0;
}

.client-info strong {
  color: #344b3b;
  font-size: 14px;
}

.client-info span {
  display: flex;
  align-items: center;
  gap: 6px;
  color: #879187;
  font-size: 13px;
}

.client-number {
  color: #879187;
  font-size: 13px;
}

@media (max-width: 700px) {
  .tour-detail-card {
    padding: 22px;
  }

  .tour-detail-card h2 {
    font-size: 25px;
  }

  .tour-detail-info {
    grid-template-columns: 1fr;
    gap: 18px;
  }

  .tour-client-card {
    padding: 14px;
  }

  .client-number {
    display: none;
  }
}

@media (max-width: 420px) {
  .tour-detail-heading {
    align-items: flex-start;
    gap: 12px;
  }

  .tour-detail-edit {
    padding: 9px;
    font-size: 12px;
  }
}
</style>
