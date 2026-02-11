<?php
$user = $user ?? [];
?>

<section class="dash-wrap">
  <div class="container">
    <div class="dash-hero mb-3">
      <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:12px;">
        <div>
          <h4 class="dash-title"><i class="fas fa-line-chart"></i> Reporte Pendientes sin Alta</h4>
          <p class="dash-sub">Listado y control de casos pendientes sin fecha de alta</p>
        </div>
        <div class="text-right">
          <a href="<?= h(rtrim(BASE_URL, '/')) ?>/home" class="btn btn-sm btn-outline-primary" style="border-radius:12px;">
            <i class="fas fa-arrow-left"></i> Volver al Inicio
          </a>
        </div>
      </div>
    </div>

    <div class="card card-soft">
      <div class="dash-card-head">
        <div>
          <h5 class="dash-card-title">Próximamente</h5>
          <div class="dash-card-sub">Aquí se mostrará el reporte de pendientes sin alta.</div>
        </div>
      </div>
      <div class="dash-card-body">
        <div class="text-muted" style="font-size:13px;">
          Esta página ya carga con el <strong>header</strong> y <strong>footer</strong> del layout (MVC real).
        </div>
      </div>
    </div>
  </div>
</section>
