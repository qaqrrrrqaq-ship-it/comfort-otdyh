
<script setup>
import {
  Hotel,
  BedDouble,
  Users,
  MapPin,
  Ticket,
} from '@lucide/vue'

import AppSidebar from '../components/AppSidebar.vue'

const hotels = [
  {
    id: 1,
    name: 'Grand Hotel Mediterraneo',
    country: 'Италия',
    tour: 'Романтическая Италия',
    rooms: [
      { number: '101', type: 'Стандартный номер', client: 'Анна Смирнова' },
      { number: '205', type: 'Люкс', client: 'Михаил Иванов' },
    ],
  },
  {
    id: 2,
    name: 'Hotel Paris Lumière',
    country: 'Франция',
    tour: 'Парижские каникулы',
    rooms: [
      { number: '304', type: 'Двухместный номер', client: 'Елена Петрова' },
    ],
  },
  {
    id: 3,
    name: 'Costa del Sol Resort',
    country: 'Испания',
    tour: 'Отдых на побережье',
    rooms: [
      { number: '112', type: 'Стандартный номер', client: 'Не назначен' },
      { number: '220', type: 'Семейный номер', client: 'Дмитрий Соколов' },
    ],
  },
]
</script>

<template>
  <div class="dashboard-layout">
    <AppSidebar />

    <main class="dashboard-main">
      <header class="dashboard-header">
        <div>
          <span class="section-label">ИНФОРМАЦИЯ О РАЗМЕЩЕНИИ</span>
          <h1>Отели и номера</h1>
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
          <h2>Комфорт в каждой поездке.</h2>
          <p>
            Просматривайте отели, номера и информацию
            о клиентах, связанных с туристическими направлениями.
          </p>
        </div>
      </section>

      <section class="hotel-summary">
        <div class="hotel-summary-card">
          <Hotel :size="22" />
          <div>
            <strong>{{ hotels.length }}</strong>
            <span>Отеля</span>
          </div>
        </div>

        <div class="hotel-summary-card">
          <BedDouble :size="22" />
          <div>
            <strong>
              {{ hotels.reduce((sum, hotel) => sum + hotel.rooms.length, 0) }}
            </strong>
            <span>Номера</span>
          </div>
        </div>

        <div class="hotel-summary-card">
          <Users :size="22" />
          <div>
            <strong>
              {{
                hotels.reduce(
                  (sum, hotel) =>
                    sum + hotel.rooms.filter((room) => room.client !== 'Не назначен').length,
                  0,
                )
              }}
            </strong>
            <span>Размещённых клиентов</span>
          </div>
        </div>
      </section>

      <section class="hotels-section">
        <div class="data-heading">
          <div>
            <span class="section-label">РАЗМЕЩЕНИЕ</span>
            <h2>Список отелей</h2>
          </div>
        </div>

        <article
          v-for="hotel in hotels"
          :key="hotel.id"
          class="hotel-card"
        >
          <div class="hotel-card-header">
            <div class="hotel-icon">
              <Hotel :size="23" />
            </div>

            <div class="hotel-title">
              <h3>{{ hotel.name }}</h3>

              <span>
                <MapPin :size="14" />
                {{ hotel.country }}
              </span>
            </div>
          </div>

          <div class="hotel-tour">
            <Ticket :size="15" />
            <span>Связанный тур</span>
            <strong>{{ hotel.tour }}</strong>
          </div>

          <div class="hotel-rooms">
            <div class="hotel-rooms-heading">
              <h4>Номера и клиенты</h4>
              <span>{{ hotel.rooms.length }} номера</span>
            </div>

            <div
              v-for="room in hotel.rooms"
              :key="room.number"
              class="hotel-room-row"
            >
              <div class="room-number">
                <BedDouble :size="17" />
                <div>
                  <strong>№ {{ room.number }}</strong>
                  <span>{{ room.type }}</span>
                </div>
              </div>

              <div class="room-client">
                <Users :size="15" />
                <span>{{ room.client }}</span>
              </div>
            </div>
          </div>
        </article>
      </section>
    </main>
  </div>
</template>
