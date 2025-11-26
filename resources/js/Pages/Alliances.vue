<template>
  <div>
    <div v-for="alliance in alliances" :key="alliance.id">
      {{ alliance.name }}

      <v-btn @click="markUsage(alliance.id)">Obtener Alianza</v-btn>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { onMounted, ref } from "vue";

const alliances = ref([]);

onMounted(() => {
  if (!sessionStorage.getItem("api_token")) setApiToken();

  getAlliances();
});

const getAlliances = () => {
  axios
    .get(route("api.alliances.index"), {
      headers: {
        Authorization: `Bearer ${sessionStorage.getItem("api_token")}`,
      },
    })
    .then((response) => {
      alliances.value = response.data.alliances;
      console.log(response.data);
    });
};

const setApiToken = () => {
  axios
    .post(route("api.login"), {
      username: "operator",
      password: "operator",
    })
    .then((response) => {
      console.log(response.data.token);
      sessionStorage.setItem("api_token", response.data.token);
    });
};

const markUsage = (allianceId) => {
  axios
    .post(
      route("api.alliances.mark-usage", allianceId),
      {},
      {
        headers: {
          Authorization: `Bearer ${sessionStorage.getItem("api_token")}`,
        },
      }
    )
    .then((response) => {
      console.log(response.data);
    });
};
</script>
