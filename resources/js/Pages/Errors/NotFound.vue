<template>
  <layout>
    <div class="error-page">
      <h1 class="error-title">404</h1>
      <h2 class="error-message">La página que buscas no existe.</h2>
      <p class="error-desc">Verifica la URL o regresa al inicio.</p>
      <a :href="route('show-login-form')" class="error-link">Ir al inicio</a>
    </div>
  </layout>
</template>
