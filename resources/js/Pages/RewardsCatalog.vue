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
            class="catalog-search"
            placeholder="Buscar premios..."
          />
        </div>
        <div class="col-6 catalog-sort">
          <select>
            <option>Ordenar por</option>
            <option>De menor a mayor costo</option>
            <option>De mayor a menor costo</option>
            <option>De la A a la Z</option>
            <option>De la Z a la A</option>
          </select>
          <button class="catalog-close">✕</button>
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="Cinépolis VIP"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">Cinépolis VIP Entrada</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="Liverpool"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">Liverpool $1000.00 MXN</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="Starbucks"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">Palacio de Hierro $1000.00 MXN</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="Starbucks"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">Starbucks</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
        <!-- Repite más .col-3 para más premios -->
      </div>
      <div class="row">
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="MacStore"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">MacStore</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="Spotify"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">Spotify $3000.00 MXN</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="GAP"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">GAP</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
        <div class="col-3">
          <div class="catalog-item">
            <img
              src="https://picsum.photos/200/300"
              alt="INNOVASPORT"
              class="catalog-img"
            />
            <h2 class="catalog-item-title">INNOVASPORT</h2>
            <div class="catalog-points">500 <span>Puntos</span></div>
            <button class="catalog-btn">Ver más</button>
          </div>
        </div>
      </div>
      <div class="catalog-pagination">
        <button>&lt;&lt;</button>
        <button>&lt;</button>
        <span>1</span>
        <span>2</span>
        <span class="active">3</span>
        <span>4</span>
        <button>&gt;</button>
        <button>&gt;&gt;</button>
      </div>
    </section>
  </layout>
</template>
