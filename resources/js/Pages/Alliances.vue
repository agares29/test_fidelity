<template>
  <layout>
    <!-- <div>
      <div v-for="alliance in alliances" :key="alliance.id">
        {{ alliance.name }}

        <v-btn @click="markUsage(alliance.id)">Obtener Alianza</v-btn>
      </div>
    </div> -->

    <section class="alliances-section container">
      <p class="alliances-description">
        Con las Alianzas Conecta encontrarás múltiples opciones para cada
        <b>momento de tu vida</b>. Podrás: <b>hacer, comprar, ir y saber</b>.
        ¡Descúbrelas y disfruta!
      </p>

      <div class="row">
        <div class="col-4" v-for="alliance in alliances" :key="alliance.id">
          <div class="alliance-card-flip">
            <div class="alliance-card-inner">
              <!-- Front -->
              <div class="alliance-card-front">
                <img
                  :src="'images/alianza.jpg'"
                  alt="MundoAventura"
                  class="alliance-img"
                />
                <h2 class="alliance-title">{{ alliance.name }}</h2>
              </div>
              <!-- Back -->
              <div class="alliance-card-back">
                <h2 class="alliance-title">{{ alliance.name }}</h2>
                <p class="alliance-desc">
                  {{ alliance.description }}
                </p>
                <button @click="markUsage(alliance)" class="alliance-link">
                  OBTENER ALIANZA
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="alliances-results">1 – 6 de 21 Resultados</div>
      <div class="catalog-pagination">
        <button @click="goToPage(1)" :disabled="currentPage === 1">
          &laquo;
        </button>
        <button
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage === 1"
        >
          &lt;
        </button>
        <span
          v-for="page in totalPages"
          :key="page"
          :class="{ active: page === currentPage }"
          @click="goToPage(page)"
        >
          {{ page }}
        </span>
        <button
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage === totalPages"
        >
          &gt;
        </button>
        <button
          @click="goToPage(totalPages)"
          :disabled="currentPage === totalPages"
        >
          &raquo;
        </button>
      </div>
    </section>

    <div v-if="showDialog" class="modal-overlay">
      <div class="modal-dialog">
        <h2 class="modal-title">Alianza obtenida</h2>
        <h3 class="modal-subtitle">{{ dialogData.name }}</h3>
        <p class="modal-desc">
          {{ dialogData.description }}<br />
          <span v-if="dialogData.folio"
            >utilizando el folio {{ dialogData.folio }}</span
          >
        </p>
        <button class="modal-btn" @click="showDialog = false">Cerrar</button>
      </div>
    </div>
  </layout>
</template>

<script setup>
import axios from "axios";
import { onMounted, ref } from "vue";
import { pushToDataLayer } from "../utils/dataLayer";

const alliances = ref([]);

onMounted(() => {
  pushToDataLayer({
    event: "page_view_custom",
    page_url: route("alliances.index"),
    page_name: "Alliances",
  });

  if (!sessionStorage.getItem("api_token")) setApiToken();

  getAlliances();
});

const setApiToken = () => {
  axios
    .post(route("api.login"), {
      username: "operator",
      password: "operator",
    })
    .then((response) => {
      sessionStorage.setItem("api_token", response.data.token);
    });
};

const currentPage = ref(1);
const totalPages = ref(0);
const totalAlliances = ref(0);
const perPage = ref(0);

const getAlliances = () => {
  axios
    .get(
      route("api.alliances.index", {
        page: currentPage.value,
      }),
      {
        headers: {
          Authorization: `Bearer ${sessionStorage.getItem("api_token")}`,
        },
      }
    )
    .then((response) => {
      alliances.value = response.data.alliances.data;
      totalPages.value = response.data.alliances.last_page;
      totalAlliances.value = response.data.alliances.total;
      perPage.value = response.data.alliances.per_page;

      if (currentPage.value > totalPages.value) {
        currentPage.value = totalPages.value;
      }
    });
};

const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return;
  currentPage.value = page;

  getAlliances();
};

const markUsage = (alliance) => {
  axios
    .post(
      route("api.alliances.mark-usage", alliance.id),
      {},
      {
        headers: {
          Authorization: `Bearer ${sessionStorage.getItem("api_token")}`,
        },
      }
    )
    .then((response) => {
      pushToDataLayer({
        event: "cta_click",
        status: "success_redeem",
        price_name: alliance.name,
      });

      showDialog.value = true;

      totalAlliances.value -= 1;
      totalPages.value = Math.ceil(totalAlliances.value / perPage.value);

      if (currentPage.value > totalPages.value) {
        currentPage.value = totalPages.value;
      }

      getAlliances();
    });
};

/* Dialog */
const showDialog = ref(false);
const dialogData = ref({ name: "", description: "", folio: "" });
</script>
