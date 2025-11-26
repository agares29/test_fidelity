<template>
  <header>
    <div>
      <img :src="'/images/logo-conecta.png'" class="logo" alt="Conecta Logo" />
    </div>

    <div class="header-right">
      <a class="header-link" href="#">
        <img
          :src="'/images/header/tel-color.png'"
          class="header-icon"
          alt="Teléfono"
        />
        999 999 9999
      </a>

      <a class="header-link" href="#">
        <img
          :src="'/images/header/registro-color.png'"
          class="header-icon"
          alt="Registro"
        />
        Regístrate
      </a>

      <a class="header-link-main" href="#">
        <img
          :src="'/images/header/log-blanco.png'"
          class="header-icon"
          alt="Login"
        />
        Inicia sesión
      </a>
    </div>
  </header>
</template>

<script setup>
</script>

