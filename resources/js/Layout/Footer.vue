<template>
  <footer>
    <div class="footer-main">
      <div class="footer-left">
        <div class="footer-info">
          <div class="footer-info-block">Fidelity 2025</div>
          <span class="footer-info-sep">|</span>
          <div class="footer-info-block">Conecta</div>
          <span class="footer-info-sep">|</span>
          <div class="footer-info-block">Todos los derechos reservados</div>
        </div>

        <div class="footer-links">
          <div class="footer-link-block">
            <a href="#">Preguntas Frecuentes</a>
          </div>
          <span class="footer-link-sep">|</span>
          <div class="footer-link-block">
            <a href="#">Términos y Condiciones</a>
          </div>
          <span class="footer-link-sep">|</span>
          <div class="footer-link-block">
            <a href="#">Política de privacidad de datos</a>
          </div>
          <span class="footer-link-sep">|</span>
          <div class="footer-link-block">
            <a href="#">Política de Cookies</a>
          </div>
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
