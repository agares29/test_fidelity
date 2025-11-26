<template>
  <footer>
    <div class="footer-main">
      <div class="footer-left">
        <div class="footer-info">
          Fidelity 2025
          <span>|</span> Conecta <span>|</span> Todos los derechos reservados
        </div>

        <div class="footer-links">
          <a href="#">Preguntas Frecuentes</a>
          <span>|</span>
          <a href="#">Términos y Condiciones</a>
          <span>|</span>
          <a href="#">Política de privacidad de datos</a>
          <span>|</span>
          <a href="#">Política de Cookies</a>
        </div>
      </div>

      <div class="footer-right">
        <div class="footer-social-title">Síguenos en:</div>
        <div class="footer-social-icons">
          <a href="#">
            <img :src="'/images/footer/facebook 1.png'" alt="Facebook" />
          </a>
          <a href="#">
            <img :src="'/images/footer/linkedin.png'" alt="LinkedIn" />
          </a>
          <a href="#">
            <img :src="'/images/footer/youtube.png'" alt="YouTube" />
          </a>
        </div>
      </div>

      <div class="help-container">
        <img
          :src="'/images/footer/btn-ayuda.png'"
          alt="¿Necesitas ayuda?"
          class="help-image"
        />
      </div>
    </div>
  </footer>
</template>
