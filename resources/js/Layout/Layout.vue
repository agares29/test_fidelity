<template>
  <Header></Header>
  <Menu v-if="isLoggedIn"></Menu>

  <slot />

  <Footer></Footer>
</template>

<script setup>
import { usePage } from "@inertiajs/vue3";
import Header from "./Header.vue";
import Menu from "./Menu.vue";
import Footer from "./Footer.vue";

const page = usePage();

const isLoggedIn = page.props.isLoggedIn;
</script>
