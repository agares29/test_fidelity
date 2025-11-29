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

      <a class="header-link" href="#" v-if="!isLoggedIn">
        <img
          :src="'/images/header/registro-color.png'"
          class="header-icon"
          alt="Registro"
        />
        Regístrate
      </a>

      <a
        class="header-link-main"
        :href="route('show-login-form')"
        v-if="!isLoggedIn"
      >
        <img
          :src="'/images/header/log-blanco.png'"
          class="header-icon"
          alt="Login"
        />
        Inicia sesión
      </a>

      <a class="header-link" href="#" @click="logout" v-if="isLoggedIn">
        <img
          :src="'/images/header/log-color.png'"
          class="header-icon"
          alt="Cerrar sesión"
        />
        Cerrar sesión
      </a>
    </div>
  </header>
</template>

<script setup>
import { router, usePage } from "@inertiajs/vue3";
import { pushToDataLayer } from "../utils/dataLayer";

const page = usePage();

const isLoggedIn = page.props.isLoggedIn;

const logout = () => {
  sessionStorage.clear();

  pushToDataLayer({
    event: "cta_click",
    status: "logout",
  });

  router.get(route("logout"));
};
</script>

