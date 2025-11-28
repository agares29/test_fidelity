<template>
  <layout>
    <section class="catalog-section container">
      <h1 class="catalog-title">Catálogo de premios</h1>
      <p class="catalog-description">
        Te tenemos nuevas misiones cargadas de puntos. Gana, acumula y cambia
        tus puntos por bonos para pagar tu factura de energía y muchos premios
        más.
      </p>

      <div class="catalog-controls row">
        <div class="col-6">
          <input
            type="text"
            v-model="search"
            class="catalog-search"
            placeholder="Buscar premios..."
          />
        </div>

        <div class="col-6 catalog-sort">
          <select v-model="sortOption">
            <option value="">Ordenar por</option>
            <option value="asc-cost">De menor a mayor costo</option>
            <option value="desc-cost">De mayor a menor costo</option>
            <option value="az">De la A a la Z</option>
            <option value="za">De la Z a la A</option>
          </select>

          <button class="catalog-close">✕</button>
        </div>
      </div>

      <div class="row">
        <div class="col-12" v-if="search">
          Resultados de Búsqueda
          <div>{{ search }}</div>
          <div v-if="paginatedList.length == 0">
            Parece que no hay coincidencias. Intenta con otros filtros o
            palabras
          </div>
        </div>

        <div class="col-3" v-for="item in paginatedList" :key="item.id">
          <div class="catalog-item">
            <img
              :src="item.pathImageAbsolute"
              :alt="item.name"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">{{ item.name }}</h2>
            <div class="catalog-points">
              {{ item.points }} <span>Puntos</span>
            </div>
            <button class="catalog-btn" @click="seeMore(item)">Ver más</button>
          </div>
        </div>
      </div>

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
  </layout>
</template>

<script setup>
import { ref, computed, watch, onMounted } from "vue";
import { pushToDataLayer } from "../utils/dataLayer";

const props = defineProps({
  prizeList: Array,
});

const originalList = ref([]);
const search = ref("");
const sortOption = ref("");
const currentPage = ref(1);
const pageSize = 8;

onMounted(() => {
  pushToDataLayer({
    event: "page_view_custom",
    page_url: route("rewards-catalog.index"),
    page_name: "Rewards",
  });

  originalList.value = [...props.prizeList];
});

const seeMore = (item) => {
  pushToDataLayer({
    event: "cta_click",
    status: "success_redeem",
    price_name: item.name,
  });
};

const sortedList = computed(() => {
  let list = [...originalList.value];
  switch (sortOption.value) {
    case "asc-cost":
      list.sort((a, b) => a.points - b.points);
      break;
    case "desc-cost":
      list.sort((a, b) => b.points - a.points);
      break;
    case "az":
      list.sort((a, b) => a.name.localeCompare(b.name));
      break;
    case "za":
      list.sort((a, b) => b.name.localeCompare(a.name));
      break;
    default:
      break;
  }
  return list;
});

const filteredList = computed(() =>
  sortedList.value.filter((item) =>
    item.name.toLowerCase().includes(search.value.toLowerCase())
  )
);

const totalPages = computed(() =>
  Math.max(1, Math.ceil(filteredList.value.length / pageSize))
);

const paginatedList = computed(() =>
  filteredList.value.slice(
    (currentPage.value - 1) * pageSize,
    currentPage.value * pageSize
  )
);

const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return;
  currentPage.value = page;
};

watch([search, sortOption, totalPages], () => {
  if (currentPage.value > totalPages.value) {
    currentPage.value = totalPages.value;
  }
});
</script>
