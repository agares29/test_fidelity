<template>
  <nav class="main-menu">
    <ul class="menu-list">
      <li>
        <a href="#" class="menu-link">Inicio</a>
      </li>
      <li>
        <a
          :href="route('rewards-catalog.index')"
          @click.prevent="navigate(route('rewards-catalog.index'))"
          class="menu-link"
          :class="{ active: route().current() === 'rewards-catalog.index' }"
          >Catálogo de premios</a
        >
      </li>
      <li>
        <a
          :href="route('alliances.index')"
          @click.prevent="navigate(route('alliances.index'))"
          class="menu-link"
          :class="{ active: route().current() === 'alliances.index' }"
          >Alianzas</a
        >
      </li>
    </ul>
  </nav>
</template>
