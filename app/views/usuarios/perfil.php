<?php
$user = $user ?? [];

$nom = trim((string)($user['Nombre'] ?? ''));
$ap1 = trim((string)($user['Apellido_Paterno'] ?? ''));
$ap2 = trim((string)($user['Apellido_Materno'] ?? ''));
$nombreCompleto = trim($nom . ' ' . $ap1 . ' ' . $ap2);
if ($nombreCompleto === '') $nombreCompleto = (string)($user['usr_Login'] ?? '');
?>

<section class="dash-wrap">
  <div class="container">
    <div class="dash-hero mb-3">
      <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:12px;">
        <div>
          <h4 class="dash-title"><i class="fas fa-user"></i> Mi Perfil</h4>
          <p class="dash-sub">Información de tu cuenta</p>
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
          <h5 class="dash-card-title">Datos del usuario</h5>
          <div class="dash-card-title dash-card-sub">Vista rápida</div>
        </div>
      </div>
      <div class="dash-card-body">
        <div class="row" style="row-gap:12px;">
          <div class="col-md-6">
            <div class="text-muted dash-card-title" style="font-size:12px;">Nombre</div>
            <div style="font-weight:800;"><?= h($nombreCompleto) ?></div>
          </div>
          <div class="col-md-3">
            <div class="text-muted dash-card-title" style="font-size:12px;">Usuario</div>
            <div style="font-weight:800;"><?= h((string)($user['usr_Login'] ?? '')) ?></div>
          </div>
          <div class="col-md-3">
            <div class="text-muted dash-card-title" style="font-size:12px;">Rol</div>
            <div style="font-weight:800;"><?= h((string)($user['usr_Rol'] ?? 'Usuario')) ?></div>
          </div>
          <div class="col-md-6">
            <div class="text-muted dash-card-title" style="font-size:12px;">Correo</div>
            <div style="font-weight:800;"><?= h((string)($user['Correo'] ?? '')) ?></div>
          </div>
           <div class="col-md-6">
            <div><button type="button" class="btn btn-ms btn-primary2 dash-card-title" 
              style="padding:8px 15px;border-radius:4px;">
                <i class="fa fa-unlock-alt"></i> Cambiar Contraseña
              </button>
          </div> 

        </div>
      </div>
    </div>
  </div>
</section>
