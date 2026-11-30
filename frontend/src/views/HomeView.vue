<script setup>
</script>

<template>
  <div class="app">
    <header class="header">
      <a href="/" class="logo">
        <span class="logo-icon">✦</span>
        <span>Комфорт<span class="logo-accent">Отдых</span></span>
      </a>

      <nav class="navigation">
        <a href="#destinations">Направления</a>
        <a href="#about">О компании</a>
        <a href="#advantages">Преимущества</a>
      </nav>

      <div class="header-actions">
        <a href="/login" class="login-link">Войти</a>
        <a href="/register" class="header-button">Регистрация</a>
      </div>
    </header>

    <main>
      <section class="hero">
        <div class="hero-content">
          <span class="eyebrow">ВАШЕ ПУТЕШЕСТВИЕ НАЧИНАЕТСЯ ЗДЕСЬ</span>

          <h1>
            Мир ближе,<br />
            чем <span>кажется.</span>
          </h1>

          <p>
            Откройте для себя новые места, незабываемые впечатления
            и отдых, который останется в памяти навсегда.
          </p>

          <div class="hero-actions">
            <a href="#destinations" class="primary-button">
              Открыть направления <span>↗</span>
            </a>
            <a href="#about" class="secondary-button">
              Узнать о нас
            </a>
          </div>

          <div class="hero-note">
            <span class="note-line"></span>
            <span>Путешествуйте с удовольствием</span>
          </div>
        </div>

        <div class="hero-image">
          <div class="image-label">
            <span class="label-dot"></span>
            <span>МЕСТО ДЛЯ НОВЫХ ВПЕЧАТЛЕНИЙ</span>
          </div>
          <div class="image-caption">
            <span>01 / 04</span>
            <span>Вдохновение начинается с путешествия</span>
          </div>
        </div>
      </section>

      <section id="destinations" class="intro-section">
        <div>
          <span class="section-label">ВАШ СЛЕДУЮЩИЙ МАРШРУТ</span>
          <h2>Путешествия, которые<br />становятся историями.</h2>
        </div>
        <p>
          Мы верим, что настоящий отдых — это возможность
          остановиться, вдохнуть полной грудью и открыть
          для себя что-то новое.
        </p>
      </section>

      <section id="about" class="about-section">
        <span class="section-label">КОМФОРТ ОТДЫХА</span>
        <h2>Больше, чем просто поездка.</h2>
        <p>
          Создаём возможности для путешествий, в которых
          каждая деталь продумана для вашего комфорта.
        </p>
      </section>

      <section id="advantages" class="advantages-section">
        <div>
          <span class="section-label">НАШИ ПРЕИМУЩЕСТВА</span>
          <h2>Ваш комфорт — наш приоритет.</h2>
        </div>
        <div class="advantage-list">
          <div class="advantage-item">
            <span>01</span>
            <p>Продуманные направления</p>
          </div>
          <div class="advantage-item">
            <span>02</span>
            <p>Внимание к каждой детали</p>
          </div>
          <div class="advantage-item">
            <span>03</span>
            <p>Отдых с заботой о вас</p>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer">
      <a href="/" class="logo">
        <span class="logo-icon">✦</span>
        <span>Комфорт<span class="logo-accent">Отдых</span></span>
      </a>
      <span>Путешествуйте с удовольствием.</span>
      <span>© 2026 КомфортОтдых</span>
    </footer>
  </div>
</template>


