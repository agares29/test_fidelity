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

<style scoped>
.alliance-card-flip {
  perspective: 1000px;
  min-height: 320px;
  margin-bottom: 2rem;
}

.alliance-card-inner {
  position: relative;
  width: 100%;
  height: 100%;
  min-height: 320px;
  transition: transform 0.6s cubic-bezier(0.4, 2, 0.3, 1);
  transform-style: preserve-3d;
}

.alliance-card-flip:hover .alliance-card-inner {
  transform: rotateY(180deg);
}

.alliance-card-front,
.alliance-card-back {
  position: absolute;
  width: 100%;
  height: 100%;
  backface-visibility: hidden;
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.09);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 1.5rem 1rem;
}

.alliance-card-front {
  z-index: 2;
}

.alliance-card-back {
  transform: rotateY(180deg);
  z-index: 1;
  text-align: center;
}

.alliance-img {
  width: 100%;
  max-width: 220px;
  border-radius: 8px;
  object-fit: cover;
}

.alliance-title {
  font-size: 1.2rem;
  color: #e5005a;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.alliance-desc {
  color: #222;
  font-size: 1rem;
  margin-bottom: 0.5rem;
}

.alliance-link {
  color: #e5005a;
  font-weight: bold;
  text-decoration: none;
  margin-top: 0.5rem;
  display: inline-block;
  transition: color 0.2s;
}

.alliance-link:hover {
  color: #b80045;
}

@media (max-width: 900px) {
  .alliance-card-flip,
  .alliance-card-inner {
    min-height: 260px;
  }
}

@media (max-width: 600px) {
  .alliance-card-flip,
  .alliance-card-inner {
    min-height: 180px;
  }
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

.modal-dialog {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
  padding: 2.5rem 2rem 2rem 2rem;
  max-width: 420px;
  width: 90%;
  text-align: center;
  position: relative;
}

.modal-title {
  color: #e5005a;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 0.7rem;
}

.modal-subtitle {
  color: #222;
  font-size: 1.3rem;
  font-weight: 600;
  margin-bottom: 1rem;
}

.modal-desc {
  color: #222;
  font-size: 1rem;
  margin-bottom: 1.5rem;
}

.modal-desc span {
  display: block;
  margin-top: 0.5rem;
  color: #222;
  font-weight: 500;
}

.modal-btn {
  background: #e5005a;
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 0.7rem 2.2rem;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: opacity 0.2s;
}

.modal-btn:hover {
  opacity: 0.85;
}

@media (max-width: 600px) {
  .modal-dialog {
    padding: 1.5rem 0.7rem 1rem 0.7rem;
    font-size: 0.95rem;
  }
  .modal-title {
    font-size: 1.3rem;
  }
  .modal-subtitle {
    font-size: 1.1rem;
  }
}
</style>
