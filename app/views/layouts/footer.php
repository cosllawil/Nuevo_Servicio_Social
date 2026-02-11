<?php if (!empty($user)) : ?>
  <footer class="footer-ultra">
    <div class="footer-wrap">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 mb-5">
            <h5 class="footer-title">Bienvenidos</h5>
            <p class="footer-text">
              Centro hospitalario público de Segundo Nivel II-2 que ofrece servicios especializados en salud,
              administrado por el Gobierno Regional ubicado en el centro poblado ancashino de La Caleta,
              distrito de Chimbote, provincia del Santa.
            </p>

            <div class="socials">
              <a class="social-btn" target="_blank" href="https://www.facebook.com/HospitalLaCaletaoficial" aria-label="Facebook">
                <i class="fab fa-facebook-f"></i>
              </a>
              <a class="social-btn" href="javascript:void(0)" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
              </a>
              <a class="social-btn" href="javascript:void(0)" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-4 mb-5">
            <h5 class="footer-title">Enlaces de Interés</h5>

            <div class="row">
              <div class="col-6">
                <ul class="footer-links">
                  <li><a target="_blank" href="https://www.gob.pe/minsa/"><i class="far fa-arrow-alt-circle-right"></i> Minsa</a></li>
                  <li><a target="_blank" href="https://www.gob.pe/susaludf"><i class="far fa-arrow-alt-circle-right"></i> Susalud</a></li>
                  <li><a target="_blank" href="https://opm-digemid.minsa.gob.pe/#/consulta-producto"><i class="far fa-arrow-alt-circle-right"></i> Digemid</a></li>
                  <li><a target="_blank" href="https://www.gob.pe/servir"><i class="far fa-arrow-alt-circle-right"></i> Servir</a></li>
                </ul>
              </div>

              <div class="col-6">
                <ul class="footer-links">
                  <li><a target="_blank" href="https://www.gob.pe/"><i class="far fa-arrow-alt-circle-right"></i> Portal del Estado</a></li>
                  <li><a target="_blank" href="https://www.gob.pe/sis"><i class="far fa-arrow-alt-circle-right"></i> SIS</a></li>
                  <li><a target="_blank" href="https://apps.contraloria.gob.pe/wcm/control_interno/index.html"><i class="far fa-arrow-alt-circle-right"></i> Control Interno</a></li>
                  <li><a target="_blank" href="https://www.gob.pe/osce"><i class="far fa-arrow-alt-circle-right"></i> Contrataciones</a></li>
                </ul>
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-5">
            <h5 class="footer-title">Ubicación</h5>

            <div class="contact-item">
              <i class="fas fa-map-marker-alt"></i>
              <div>
                <p class="label">Dirección</p>
                <p class="value">Av. Malecon Grau s/n – Urb. La Caleta</p>
              </div>
            </div>

            <div class="contact-item">
              <i class="fas fa-phone-alt"></i>
              <div>
                <p class="label">Teléfono</p>
                <p class="value">(043) 327589</p>
              </div>
            </div>

            <div class="contact-item">
              <i class="fas fa-globe"></i>
              <div>
                <p class="label">Web</p>
                <p class="value">www.hcaleta.gob.pe</p>
              </div>
            </div>
          </div>

        </div>

        <div class="footer-divider"></div>
      </div>

      <div class="copyrights">
        <div class="container">
          <p>
            Copyright © <script>
              document.write(new Date().getFullYear());
            </script>
            Reservados todos los derechos | Unidad de Estadística e Informática
          </p>
        </div>
      </div>

    </div>
  </footer>
<?php endif; ?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Bootstrap Bundle (incluye Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- JS propio -->
<script src="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/js/boot.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  window.HLC_CHARTS = {
    casos: {
      labels: <?= json_encode(array_values($chart['labels'] ?? []), JSON_UNESCAPED_UNICODE) ?>,
      data: <?= json_encode(array_values($chart['data'] ?? []), JSON_UNESCAPED_UNICODE) ?>
    },
    fichasMes: {
      labels: <?= json_encode(array_values($uLabels ?? []), JSON_UNESCAPED_UNICODE) ?>,
      data: <?= json_encode(array_values($uValues ?? []), JSON_UNESCAPED_UNICODE) ?>
    }
  };
</script>

<!-- PARA LLAMAR AL MODAL DEL CORREO -->
<script>
  window.__baseUrl = "<?= rtrim(BASE_URL, '/') ?>";
  window.__needsEmail = <?= !empty($needsEmail) ? 'true' : 'false' ?>;
</script>

</body>

</html>