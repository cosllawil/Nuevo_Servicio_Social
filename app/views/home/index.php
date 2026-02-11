<?php
$user = $user ?? [];
$kpis = $kpis ?? [];
$chart = $chart ?? ['labels' => [], 'data' => []];
$topServicios = $topServicios ?? [];
$recentCasos = $recentCasos ?? [];
$pendientes = $pendientes ?? [];

$needsEmail = (bool)($needsEmail ?? false);
$correoActual = (string)($correoActual ?? '');

$mesActual = (string)($mesActual ?? '');
$fullName  = (string)($fullName ?? '');
if ($fullName === '') $fullName = (string)($user['usr_Login'] ?? '');

$uLabels = $uLabels ?? [];
$uValues = $uValues ?? [];
$fichasPorUsuarioMesShort = $fichasPorUsuarioMesShort ?? [];

function fmtFecha($v): string
{
  if ($v instanceof DateTime) return $v->format('d/m/Y');
  if ($v instanceof DateTimeInterface) return $v->format('d/m/Y');
  return $v ? date('d/m/Y', strtotime((string)$v)) : '';
}
?>
<section class="dash-wrap">
  <div class="container">
    <div class="dash-hero mb-3">
      <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:12px;">
        <div>
          <h4 class="dash-title">Hola, <?= h($fullName) ?> 👋</h4>
          <p class="dash-sub">Aquí tienes un resumen actualizado al día de hoy sobre la Ficha Socioeconómica</p>
        </div>
        <div class="text-right">
          <div style="font-size:12px;color:#6b7b8b;">Rol</div>
          <div style="font-weight:800;"><?= h((string)($user['usr_Rol'] ?? 'Usuario')) ?></div>
        </div>
      </div>
    </div>

    <!-- KPIs -->
    <div class="row">
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="card card-soft kpi">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div class="kpi-label">Casos del mes</div>
              <div class="kpi-value"><?= (int)($kpis['casos_mes'] ?? 0) ?></div>
            </div>
            <div class="kpi-ic"><i class="fas fa-folder-open"></i></div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="card card-soft kpi">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div class="kpi-label">Seguimientos del mes</div>
              <div class="kpi-value"><?= (int)($kpis['seguimientos_mes'] ?? 0) ?></div>
            </div>
            <div class="kpi-ic"><i class="fas fa-notes-medical"></i></div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="card card-soft kpi">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div class="kpi-label">Fichas socioeconómicas</div>
              <div class="kpi-value"><?= (int)($kpis['fichas_mes'] ?? 0) ?></div>
            </div>
            <div class="kpi-ic"><i class="far fa-address-card"></i></div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="card card-soft kpi">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div class="kpi-label">Altas del mes</div>
              <div class="kpi-value"><?= (int)($kpis['altas_mes'] ?? 0) ?></div>
            </div>
            <div class="kpi-ic"><i class="fas fa-check-circle"></i></div>
          </div>
        </div>
      </div>
    </div>

    <!-- ROW PRINCIPAL -->
    <div class="row">
      <!-- IZQUIERDA -->
      <div class="col-lg-8 mb-3">

        <!-- Gráfico principal -->
        <div class="card card-soft mb-3">
          <div class="dash-card-head">
            <div>
              <h5 class="dash-card-title">Casos registrados por mes</h5>
              <div class="dash-card-sub">Últimos 12 meses</div>
            </div>
          </div>
          <div class="dash-card-body">
            <div class="canvas-wrap">
              <canvas id="chartCasos"></canvas>
            </div>
          </div>
        </div>

        <!-- Fichas por usuario (gráfico) -->
        <div class="card card-soft">
          <div class="dash-card-head">
            <div>
              <h5 class="dash-card-title"><i class="fas fa-chart-bar"></i> Fichas por usuario</h5>
              <div class="dash-card-sub">Mes actual: <?= h($mesActual) ?></div>
            </div>
          </div>
          <div class="dash-card-body">
            <?php if (empty($uLabels)): ?>
              <div class="text-muted" style="font-size:13px;">No hay fichas registradas este mes.</div>
            <?php else: ?>
              <div style="height:220px;">
                <canvas id="chartFichasUsuariosMes"></canvas>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>

      <!-- DERECHA -->
      <div class="col-lg-4 mb-3">
        <div class="card card-soft mb-3">
          <div class="dash-card-head">
            <div>
              <h5 class="dash-card-title"><i class="fas fa-briefcase-medical"></i> Top servicios</h5>
              <div class="dash-card-sub">Los más frecuentes</div>
            </div>
          </div>
          <div class="dash-card-body mini-list">
            <?php if (!$topServicios) : ?>
              <div class="text-muted" style="font-size:13px;">Sin datos para mostrar.</div>
            <?php else : ?>
              <?php foreach ($topServicios as $r) : ?>
                <div class="item">
                  <div style="min-width:0;">
                    <div style="font-size:12px;font-weight:600; color:#243447; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;" class="dash-card-title">
                      <?= h((string)($r['servicio'] ?? '')) ?>
                    </div>
                  </div>
                  <span class="dash-card-title fw-bold text-end"><?= (int)($r['total'] ?? 0) ?></span>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!--  TABLA (Nombre + Apellido Paterno) -->
        <div class="card card-soft mb-3">
          <div class="dash-card-head">
            <div style="min-width:0;">
              <h5 class="dash-card-title"><i class="fas fa-chart-area"></i> Fichas digitadas</h5>
              <div class="dash-card-sub">Fichas digitadas por usuario</div>
            </div>
          </div>

          <div class="dash-card-body">
            <?php if (empty($fichasPorUsuarioMesShort)): ?>
              <div class="text-muted">No hay fichas registradas este mes.</div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table align-middle mb-2">
                  <thead>
                    <tr>
                      <th class="dash-card-title">Usuario</th>
                      <th class="text-end dash-card-title">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($fichasPorUsuarioMesShort as $r): ?>
                      <tr>
                        <td class="dash-card-title" style="font-size:12px;font-weight:600; color:#243447; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;"><?= h((string)($r['usuario_short'] ?? $r['usuario'] ?? $r['Usuario'] ?? '')) ?></td>
                        <td class="dash-card-title fw-bold text-end">&nbsp;&nbsp;&nbsp;<?= (int)($r['total'] ?? $r['Total'] ?? 0) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <div class="text-muted" style="font-size:13px;">mes correspondiente <strong><?= h($mesActual) ?></strong></div>
            <?php endif; ?>
          </div>
        </div>

        <div class="card card-soft">
          <div class="dash-card-head">
            <div>
              <h5 class="dash-card-title">Pendientes sin alta</h5>
              <div class="dash-card-sub">Últimos registros</div>
            </div>
          </div>
          <div class="dash-card-body mini-list">
            <?php if (!$pendientes) : ?>
              <div class="text-muted" style="font-size:13px;">No hay casos pendientes.</div>
            <?php else : ?>
              <?php foreach ($pendientes as $p) : ?>
                <div class="item">
                  <div style="min-width:0;">
                    <div style="font-size:12px;font-weight:600; color:#243447;">
                      <?= h((string)($p['Nro_Correlativo_Caso'] ?? '')) ?>
                    </div>
                    <div style="font-size:12px;color:#6b7b8b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;">
                      <?= h((string)($p['Datos_Paciente_Caso'] ?? '')) ?> • <?= h((string)($p['Servicio_Caso'] ?? '')) ?>
                    </div>
                  </div>
                  <span class="badge badge-warning" style="border-radius:10px;">Pendiente</span>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>

    <!-- ÚLTIMOS CASOS -->
    <div class="row">
      <div class="col-lg-12 mb-3">
        <div class="card card-soft h-100">
          <div class="dash-card-head">
            <div>
              <h5 class="dash-card-title">Últimos casos ingresados</h5>
              <div class="dash-card-sub">Vista rápida de actividad reciente</div>
            </div>
          </div>
          <div class="dash-card-body">
            <div class="table-responsive">
              <table class="table table-hover tbl-soft mb-0">
                <thead>
                  <tr style="background: linear-gradient(90deg,
                     #06141f 0%,
                     #0d2b3d 40%,
                     #124c6a 70%,
                     #0b2536 100%);">
                    <th style="color:#ffffff;">N° Caso</th>
                    <th style="color:#ffffff;">Paciente</th>
                    <th style="width:190px;color:#ffffff;">Servicio</th>
                    <th style="width:140px;color:#ffffff;">Ingreso</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!$recentCasos) : ?>
                    <tr>
                      <td colspan="4" class="text-muted">Sin registros para mostrar.</td>
                    </tr>
                  <?php else : ?>
                    <?php foreach ($recentCasos as $c) : ?>
                      <tr>
                        <td class="dash-card-title" style="font-size:12px;font-weight:600; color:#243447; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;"><?= h((string)($c['Nro_Correlativo_Caso'] ?? '')) ?></td>
                        <td class="dash-card-title" style="font-size:12px;font-weight:600; color:#243447; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;"><?= h((string)($c['Datos_Paciente_Caso'] ?? '')) ?></td>
                        <td class="dash-card-title" style="font-size:12px;font-weight:600; color:#243447; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;"><?= h((string)($c['Servicio_Caso'] ?? '')) ?></td>
                        <td class="dash-card-title" style="font-size:12px;font-weight:600; color:#243447; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;"><?= h(fmtFecha($c['Fecha_Ingreso_Caso'] ?? '')) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php
$nom = trim((string)($user['Nombre'] ?? ''));
$ap1 = trim((string)($user['Apellido_Paterno'] ?? ''));
$ap2 = trim((string)($user['Apellido_Materno'] ?? ''));
$nombreCompleto = trim($nom . ' ' . $ap1 . ' ' . $ap2);
if ($nombreCompleto === '') $nombreCompleto = (string)($user['usr_Login'] ?? '');
?>

<?php if ($needsEmail): ?>

  <!-- Modal: Solicitar correo al usuario logeado -->
  <div class="modal fade hlc-mail-modal" id="modalCorreo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:520px;">
      <div class="modal-content">
        <div class="hlc-mail-head">
          <div class="d-flex align-items-start justify-content-between" style="gap:12px;">
            <div>
              <div style="font-size:18px;font-weight:900;margin-top:8px;line-height:1.2;">
                <i class="fas fa-exclamation-triangle"></i> Datos obligatorios
              </div>
              <div style="font-size:12px;opacity:.92;">
                Para continuar, registra tu correo electrónico.
              </div>
            </div>
            <button type="button" class="close text-white" style="opacity:.95;" aria-label="Close" disabled title="Debe registrar su correo">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        </div>

        <div class="modal-body" style="padding:16px;">
          <div class="hlc-mail-card">
            <div class="d-flex" style="gap:12px;">
              <div class="hlc-mail-ic"><i class="fas fa-user"></i></div>
              <div style="min-width:0;">
                <div style="color:#000000;" style="font-size:12px;color:#000000;;font-weight:600;">Usuario</div>
                <div style="font-size:14px;font-weight:900;color:#0b2536;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  <?= h($nombreCompleto) ?>
                </div>
              </div>
            </div>

            <div class="mt-3">
              <label for="correoInput" style="font-size:13px;color:000000;font-weight:600;">Correo electrónico</label>
              <input type="email" class="form-control form-control-sm" id="correoInput" placeholder="usuario@dominio.com" value="<?= h($correoActual) ?>"
                autocomplete="email" onkeyup="mayus(this);">
              <div class="text-muted" style="font-size:12px;margin-top:8px;">
                <i class="fas fa-info-circle"></i> Se usará para recuperación de cuenta y notificaciones.
              </div>
            </div>

            <div class="mt-3 d-flex align-items-center justify-content-end" style="gap:10px;">
              <button type="button" class="btn btn-ms btn-primary2 btn-save-mail" style="padding:8px 15px;border-radius:4px;" id="btnGuardarCorreo">
                <i class="fas fa-save"></i> Guardar
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php endif; ?>