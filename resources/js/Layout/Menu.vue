<template>
  <nav class="main-menu">
    <ul class="menu-list">
      <li><a href="#" class="menu-link active">Inicio</a></li>
      <li>
        <a :href="route('rewards-catalog.index')" class="menu-link"
          >Catálogo de premios</a
        >
      </li>
      <li>
        <a :href="route('alliances.index')" class="menu-link">Alianzas</a>
      </li>
    </ul>
  </nav>
</template>

<style scoped>
.main-menu {
  width: 100%;
  background: #fff;
  border-bottom: 3px solid #e5005a;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 60px;
}

.menu-list {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 60px;
  list-style: none;
  margin: 0;
  padding: 0;
  width: 100%;
}

.menu-link {
  color: #e5005a;
  text-decoration: none;
  font-size: 1.1rem;
  font-weight: 500;
  padding: 10px 0;
  transition: color 0.2s;
  position: relative;
}

.menu-link.active,
.menu-link:hover {
  color: #e5005a;
  font-weight: 700;
}

.menu-link.active::after,
.menu-link:hover::after {
  content: "";
  display: block;
  margin: 0 auto;
  width: 60%;
  height: 2px;
  background: #e5005a;
  border-radius: 2px;
  margin-top: 4px;
}

@media (max-width: 700px) {
  .menu-list {
    gap: 25px;
    font-size: 1rem;
  }
  .main-menu {
    min-height: 48px;
  }
}

@media (max-width: 500px) {
  .menu-list {
    flex-direction: column;
    gap: 10px;
    align-items: flex-start;
    padding-left: 20px;
  }
  .main-menu {
    justify-content: flex-start;
    min-height: 40px;
  }
}
</style>

