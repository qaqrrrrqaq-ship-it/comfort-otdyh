
<script setup>
import { ref } from 'vue'
import {
  Sparkles,
  ArrowUpRight,
  Compass,
  ShieldCheck,
  HeartHandshake,
  Menu,
  X,
} from '@lucide/vue'

const menuOpen = ref(false)

function closeMenu() {
  menuOpen.value = false
}
</script>

<template>
  <div class="app">
    <header class="header" :class="{ 'menu-open': menuOpen }">
      <RouterLink to="/" class="logo" @click="closeMenu">
        <Sparkles :size="22" :stroke-width="1.6" />
        <span>КомфортОтдых</span>
      </RouterLink>

      <button
        class="menu-toggle"
        type="button"
        :aria-label="menuOpen ? 'Закрыть меню' : 'Открыть меню'"
        :aria-expanded="menuOpen"
        @click="menuOpen = !menuOpen"
      >
        <X v-if="menuOpen" :size="25" />
        <Menu v-else :size="25" />
      </button>

      <div class="header-menu">
        <nav class="navigation">
          <a href="#about" @click="closeMenu">О компании</a>
        </nav>

        <div class="header-actions">
          <RouterLink to="/login" class="login-link" @click="closeMenu">
            Войти
          </RouterLink>

          <RouterLink
            to="/register"
            class="header-button"
            @click="closeMenu"
          >
            Регистрация
            <ArrowUpRight :size="16" />
          </RouterLink>
        </div>
      </div>
    </header>

    <main>
      <section class="hero">
        <div class="hero-content">
          <span class="eyebrow">
            ВАШЕ ПУТЕШЕСТВИЕ НАЧИНАЕТСЯ ЗДЕСЬ
          </span>

          <h1>Мир ближе, чем кажется</h1>

          <p>
            Откройте новые места, наполните жизнь яркими впечатлениями
            и найдите направление для отдыха, к которому захочется вернуться.
          </p>

          <div class="hero-actions">
            <RouterLink to="/register" class="primary-button">
              Начать путешествие
              <ArrowUpRight :size="18" />
            </RouterLink>
          </div>

          <div class="hero-note">
            <span class="note-line"></span>
            <span>Путешествуйте с удовольствием</span>
          </div>
        </div>

        <div class="hero-image">
          <div class="image-label">
            <span class="label-dot"></span>
            <span>ВРЕМЯ ОТКРЫВАТЬ НОВОЕ</span>
          </div>

          <div class="image-caption">
            <span>КОМФОРТ ОТДЫХА</span>
            <span>Вдохновение начинается с путешествия</span>
          </div>
        </div>
      </section>

      <section id="about" class="about-section">
        <div class="about-heading">
          <span class="section-label">КОМФОРТ ОТДЫХА</span>
          <h2>Путешествие должно приносить радость</h2>
        </div>

        <div class="about-content">
          <p>
            Отдых — это не просто смена обстановки. Это новые впечатления,
            время для себя и возможность увидеть мир с другой стороны.
          </p>

          <p>
            Мы стремимся сделать организацию путешествий понятной,
            а ваш отдых — комфортным и наполненным приятными моментами.
          </p>
        </div>
      </section>

      <section class="advantages-section">
        <div class="advantages-heading">
          <span class="section-label">ПОЧЕМУ КОМФОРТ ОТДЫХА</span>
          <h2>Всё важное — в деталях</h2>
        </div>

        <div class="advantage-list">
          <article class="advantage-item">
            <div class="advantage-icon">
              <Compass :size="23" :stroke-width="1.5" />
            </div>

            <div class="advantage-copy">
              <h3>Продуманные путешествия</h3>
              <p>
                Помогаем ориентироваться в направлениях и возможностях отдыха.
              </p>
            </div>

            <ArrowUpRight class="advantage-arrow" :size="19" />
          </article>

          <article class="advantage-item">
            <div class="advantage-icon">
              <ShieldCheck :size="23" :stroke-width="1.5" />
            </div>

            <div class="advantage-copy">
              <h3>Внимание к деталям</h3>
              <p>
                Стремимся сделать каждый этап организации удобным и понятным.
              </p>
            </div>

            <ArrowUpRight class="advantage-arrow" :size="19" />
          </article>

          <article class="advantage-item">
            <div class="advantage-icon">
              <HeartHandshake :size="23" :stroke-width="1.5" />
            </div>

            <div class="advantage-copy">
              <h3>Забота о комфорте</h3>
              <p>
                Создаём условия, чтобы вы могли сосредоточиться на отдыхе.
              </p>
            </div>

            <ArrowUpRight class="advantage-arrow" :size="19" />
          </article>
        </div>
      </section>

      <section class="closing-section">
        <span class="section-label">ВАША СЛЕДУЮЩАЯ ИСТОРИЯ</span>
        <h2>Пора открыть для себя что-то новое</h2>

        <RouterLink to="/register" class="primary-button">
          Присоединиться
          <ArrowUpRight :size="18" />
        </RouterLink>
      </section>
    </main>

    <footer class="footer">
      <RouterLink to="/" class="logo">
        <Sparkles :size="20" :stroke-width="1.6" />
        <span>КомфортОтдых</span>
      </RouterLink>

      <span>Путешествуйте с удовольствием</span>
      <span>© 2026 КомфортОтдых</span>
    </footer>
  </div>
</template>
