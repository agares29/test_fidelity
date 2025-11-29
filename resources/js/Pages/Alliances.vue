<template>
  <layout>
    <section>
      <div>
        <div class="banner-image">
          <img :src="'/images/banners/banner-alianza.jpg'" alt="Alianzas" />
        </div>
      </div>
    </section>

    <section class="alliances-section container">
      <p class="alliance-description">
        Con las Alianzas Conecta encontrarás múltiples opciones para cada
        <b>momento de tu vida</b>. Podrás: <b>hacer, comprar, ir y saber</b>.
        ¡Descúbrelas y disfruta!
      </p>

      <div class="alliances-row">
        <div v-for="alliance in alliances" :key="alliance.id">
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
                <a @click="markUsage(alliance)" class="alliance-link pointer">
                  OBTENER ALIANZA
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="alliances-results text-center mt-5 mb-5">
        {{ from }} - {{ to }} de {{ total }} Resultados
      </div>

      <div class="catalog-pagination">
        <button
          class="pagination-btn"
          @click="goToPage(1)"
          :disabled="currentPage === 1"
        >
          &laquo;
        </button>
        <button
          class="pagination-btn"
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage === 1"
        >
          &lt;
        </button>
        <span
          v-for="page in totalPages"
          :key="page"
          :class="['pagination-page', { active: page === currentPage }]"
          @click="goToPage(page)"
        >
          {{ page }}
        </span>
        <button
          class="pagination-btn"
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage === totalPages"
        >
          &gt;
        </button>
        <button
          class="pagination-btn"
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
        <h3 class="modal-subtitle">{{ selectedAlliance.name }}</h3>
        <p class="modal-desc">
          {{ selectedAlliance.description }}<br />
          <span v-if="selectedAlliance.folio"
            >utilizando el folio {{ selectedAlliance.folio }}</span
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

const props = defineProps({
  category: String,
  username: String,
  password: String,
});

const alliances = ref([]);

onMounted(async () => {
  pushToDataLayer({
    event: "page_view_custom",
    page_url: route("alliances.index"),
    page_name: "Alliances",
  });

  if (!sessionStorage.getItem("api_token")) await setApiToken();

  getAlliances();
});

const setApiToken = async () => {
  const response = await axios.post(route("api.login"), {
    username: props.username,
    password: props.password,
  });

  sessionStorage.setItem("api_token", response.data.token);
};

const currentPage = ref(1);
const totalPages = ref(0);
const totalAlliances = ref(0);
const perPage = ref(0);
const from = ref(0);
const to = ref(0);
const total = ref(0);

const getAlliances = () => {
  axios
    .get(
      route("api.alliances.index", {
        page: currentPage.value,
        category: props.category,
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
      from.value = response.data.alliances.from;
      to.value = response.data.alliances.to;
      total.value = response.data.alliances.total;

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

      selectedAlliance.value = alliance;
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
const selectedAlliance = ref({ name: "", description: "", folio: "" });
</script>
