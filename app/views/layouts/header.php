<!DOCTYPE html>
<html lang="es">

<head>
  <!-- =====================================================
         META / SEO BÁSICO
         ===================================================== -->
  <meta charset="utf-8">
  <meta http-equiv="Content-Language" content="es-ES">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Metadatos informativos -->
  <meta name="title" content="Hospital la Caleta">
  <meta name="description" content="Hospital la Caleta - Chimbote">
  <meta name="keywords" content="Hospital la Caleta,Chimbote,Santa,Ancash">
  <meta name="robots" content="all,follow">

  <!-- Título del sistema -->
  <title>HOSPITAL LA CALETA | SERVICIO SOCIAL </title>

  <!-- =====================================================
         FUENTES (Google Fonts)
         ===================================================== -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:700,800&display=swap">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400&display=swap">

  <!-- =====================================================
         FAVICON / ICONOS
         ===================================================== -->
  <link rel="icon" type="image/png" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/favicon/favico.png">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">

  <!-- =====================================================
         CSS FRAMEWORK (Bootstrap)
         ===================================================== -->
  <!-- Bootstrap (usa SOLO UNO) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- =====================================================
         CSS PROPIO / DEL SISTEMA
         ===================================================== -->
  <!-- CSS propio -->
  <link rel="stylesheet" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/css/boot.css">
  <link rel="stylesheet" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/css/bubbler.css">

  <!-- =====================================================
       TUS HOJAS DE ESTILO PARA EL HOME/INICIO Y DEMAS ARCHIVOS
       - custome.css: estilos personalizados del sistema
       - styles.red.css: variante/tema de estilos
       ===================================================== -->
  <link rel="stylesheet" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/css/custome.css">
  <link rel="stylesheet" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/css/styles.red.css">

</head>

<body class="bg-white">

  <?php
  //  Control de menú por rol (sin cambiar el diseño)
  // Admin: ve todo. Usuario: NO ve "Usuarios" ni "Mantenimiento".
  $rolHeader = strtolower(trim((string)($user['usr_Rol'] ?? '')));
  $isAdmin   = in_array($rolHeader, ['administrador', 'admin'], true);
  ?>


  <!-- =========================================================
     LOADER (Pantalla / fondo de carga)
     =========================================================
     - Contenedor principal con fondo (overlay)
     - Se muestra mientras carga contenido o se procesa algo
     - Se puede ocultar dinámicamente con JS
-->
  <div class="loader_bg" id="loaderBg">

    <!-- 
         Animación del loader
         (normalmente estilizado con CSS: spinner, círculo, etc.)
    -->
    <div class="loader"></div>

  </div>

  <?php if (!empty($user)) : ?>
    <header class="header">

      <!-- =====================================================
         NAVBAR SUPERIOR (LOGO + INFO CONTACTO / HORARIO)
         ===================================================== -->
      <nav class="navbar navbar-expand-lg navbar-light py-0 border-bottom border-gray bg-white">
        <div class="container d-flex align-items-center justify-content-beween">
          <!-- Logo institucional -->
          <a class="navbar-brand" href="javascript:void(0)">
            <img src="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/img/logo_caleta_nuevo.png" alt="" width="320">
          </a>

          <!-- ====== BOTÓN DRAWER PRO (SOLO MÓVIL) ====== -->
          <button class="btn-hamburger-pro d-lg-none" type="button" id="btnDrawer" aria-label="Abrir menú">
            <span class="bars" aria-hidden="true"><span></span><span></span><span></span></span>
          </button>

          <!-- Bloque de info (solo desktop) -->
          <ul class="list-inline mb-0 d-none d-lg-block">
            <!-- Correo -->
            <li class="list-inline-item mr-3">
              <div class="d-flex">
                <i class="fa fa-envelope fa-2x" style="color:#00B0FF;"></i>
                <div class="ml-2">
                  <h6 class="text-uppercase mb-0 text-small" style="text-align:left;font-weight:bold;color:#000000">
                    CORREO ELECTRÓNICO
                  </h6>
                  <p class="text-small"><strong>informatica@hcaleta.gob.pe</strong></p>
                </div>
              </div>
            </li>

            <!-- Horario -->
            <li class="list-inline-item">
              <div class="d-flex">
                <i class="fas fa-clock fa-2x" style="color:#00B0FF;"></i>
                <div class="ml-2">
                  <h6 class="text-uppercase mb-0 text-small" style="text-align:left;font-weight:bold;color:#000000">
                    Horario de Atención
                  </h6>
                  <p class="text-small">
                    <strong>Lunes - Viernes: 08:00AM - 15:30PM | </strong>
                    <span style="color:#f20000;"><b><strong>Sab - Dom No hay atención</strong></b></span>
                  </p>
                </div>
              </div>
            </li>
          </ul>

        </div>
      </nav>

      <!-- =====================================================
          NAVBAR INSTITUCIONAL 
         ===================================================== -->
      <nav class="navbar navbar-dark navbar-institucional">
      </nav>

      <!-- =====================================================
         NAVBAR MENÚ PRINCIPAL (DESKTOP NORMAL)
         - En móvil no se muestra (porque usamos drawer)
         ===================================================== -->
      <nav class="navbar navbar-expand-lg navbar-light py-0 shadow-sm bg-white navbar-principal">
        <div class="container">

          <div class="collapse navbar-collapse py-3 py-lg-0" id="navbarSupportedContent">

            <!-- MENÚ IZQUIERDO -->
            <ul class="navbar-nav mr-auto">

              <!-- Inicio -->
              <li class="nav-item">
                <a class="nav-link pl-lg-0" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/home">
                  <i class="fas fa-home"></i> Inicio
                </a>
              </li>

              <!-- Dropdown: Reportes -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="javascript:void(0)" role="button" data-toggle="dropdown"
                  style="font-size:13px;" aria-haspopup="true" aria-expanded="false">
                  <i class="fas fa-bar-chart"></i> Reportes
                </a>
                <div class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdown">
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/ReporteFese">
                    <i class="fas fa-line-chart"></i><span> Reportes Fese </span>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportePendientessinalta">
                    <i class="fas fa-line-chart"></i><span> Reportes Pendientes</span>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportesFichasdigitadas">
                    <i class="fas fa-line-chart"></i><span> Reportes Fichas digitadas</span>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportesCasosregistrados">
                    <i class="fas fa-line-chart"></i><span> Reportes Casos registrados</span>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportesSeguimientos">
                    <i class="fas fa-line-chart"></i><span> Reportes Seguimientos</span>
                  </a>
                </div>
              </li>

              <!-- Dropdown: Registros De Fichas -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown2" href="javascript:void(0)" role="button" data-toggle="dropdown"
                  style="font-size:13px;" aria-haspopup="true" aria-expanded="false">
                  <i class="far fa-address-card"></i> Registros
                </a>
                <div class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdown2">
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/FichaSocieconomica">
                    <i class="fas fa-pencil-square-o"></i><span> Registros De Fese</span>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/ModificarFichaSocieconomica">
                    <i class="fas fa-edit"></i><span> Modificar Registros De Fese</span>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/Pendientessinalta">
                    <i class="fas fa-edit"></i><span> Pendientes sin alta</span>
                  </a>
                </div>
              </li>

              <?php if ($isAdmin): ?>
                <!-- Dropdown: Registros De Usurios -->
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" id="navbarDropdown2" href="javascript:void(0)" role="button" data-toggle="dropdown"
                    style="font-size:13px;" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-user"></i> Usuarios
                  </a>
                  <div class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdown2">
                    <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/RegistrarUsuariodashboard">
                      <i class="fas fa-pencil-square-o"></i><span> Registrar Usuario</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/CambiarClavedashboard">
                      <i class="fa fa-unlock-alt"></i><span> Cambiar Contraseña</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" style="font-size:13px;" href="<?= h(rtrim(BASE_URL, '/')) ?>/ListarUsuarios">
                      <i class="far fa-address-card"></i><span> Listar Usuarios</span>
                    </a>
                  </div>
                </li>

                <!-- Dropdown: Mantenimiento -->
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" id="navbarDropdown2" href="javascript:void(0)" role="button" data-toggle="dropdown"
                    style="font-size:13px;" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-refresh"></i> Mantenimiento
                  </a>
                  <div class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdown2">
                    <a class="dropdown-item" style="font-size:13px;" href="CorrelativoDeFese">
                      <i class="far fa-check-circle"></i><span> N° Correlativo De Fese</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" style="font-size:13px;" href="CorrelativoDeCaso">
                      <i class="far fa-check-circle"></i><span> N° Correlativo De Caso</span>
                    </a>
                  </div>
                </li>
              <?php endif; ?>

              <!-- Cerrar sesión -->
              <li class="nav-item">
                <a class="nav-link p2-lg-0 nav-link border-left px-2 d-inline-block"
                  style="font-size:13px;"
                  href="javascript:void(0)"
                  data-logout-url="<?= h(rtrim(BASE_URL, '/')) ?>/logout"
                  onclick="JSalert(event, this)">
                  <i class="fa fa-power-off"></i> Cerrar Sesión
                </a>
              </li>

              <!-- Bienvenido (A) -->
              <li class="nav-item">
                <a class="nav-link p2-lg-0 nav-link border-left px-2 d-inline-block open-modal" style="font-size:13px;" href="perfil">
                  <i class="fa fa-user" aria-hidden="true"></i> BIENVENIDO (A) : <strong>
                    <?= h(($user['Nombre'] ?? '') . ' ' . ($user['Apellido_Paterno'] ?? '')) ?>
                  </strong>
                </a>
              </li>

            </ul>

            <!-- BLOQUE (LOGO) DERECHO -->

          </div>
        </div>
      </nav>

      <!-- =====================================================
          LÍNEA INSTITUCIONAL PRO
  ===================================================== -->
      <section class="hero"></section>

    </header>

    <!-- ========================= DRAWER (SOLO MÓVIL) ========================= -->
    <div class="drawer-overlay" id="drawerOverlay"></div>

    <aside class="drawer" id="drawerMenu" aria-hidden="true">
      <div class="drawer__head">
        <div class="drawer__brand">
          <img src="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/favicon/favico.png" alt="HLC">
          <div style="min-width:0;">
            <p class="t1">Hospital La Caleta</p>
            <p class="t2">Servicio Social</p>
          </div>
        </div>

        <button class="drawer__close" type="button" id="btnDrawerClose" aria-label="Cerrar menú">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="drawer__body">

        <div class="drawer__profile">

          <div class="drawer__avatar">
            <span>
              <?= h(mb_substr(($user['Nombre'] ?? 'U'), 0, 1) . mb_substr(($user['Apellido_Paterno'] ?? 'S'), 0, 1)) ?>
            </span>
          </div>

          <div class="drawer__profile-main">
            <p class="drawer__name" style="padding-left:10px;">
              <?= h(($user['Nombre'] ?? '') . ' ' . ($user['Apellido_Paterno'] ?? '')) ?>
            </p>

            <div class="drawer__meta">
              <span class="drawer__badge">
                <i class="fas fa-shield-check"></i>
                ROL DE <?= h($user['usr_Rol'] ?? 'Usuario') ?>
              </span>
            </div>
          </div>

        </div>

        <div class="drawer__nav">

          <a class="drawer__item" href="<?= h(rtrim(BASE_URL, '/')) ?>/home">
            <i class="fas fa-home"></i> Inicio
          </a>

          <div class="drawer__item drawer__toggle" data-toggle="drawer-sub">
            <i class="fas fa-bar-chart"></i> Reportes
            <i class="fas fa-chevron-down chev"></i>
          </div>
          <div class="drawer__submenu">
            <a href="<?= h(rtrim(BASE_URL, '/')) ?>/ReporteFese"><i class="fas fa-line-chart"></i> Reportes de Fese</a>
            <a href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportePendientessinalta"><i class="fas fa-clipboard-list"></i> Reporte Pendientes sin Alta</a>
            <a href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportesFichasdigitadas"><i class="fas fa-chart-bar"></i> Reportes Fichas Digitadas</a>
            <a href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportesCasosregistrados"><i class="fas fa-folder-open"></i> Reportes Casos Registrados</a>
            <a href="<?= h(rtrim(BASE_URL, '/')) ?>/ReportesSeguimientos"><i class="fas fa-notes-medical"></i> Reportes Seguimientos</a>
          </div>

          <div class="drawer__item drawer__toggle" data-toggle="drawer-sub">
            <i class="far fa-address-card"></i> Registros
            <i class="fas fa-chevron-down chev"></i>
          </div>
          <div class="drawer__submenu">
            <a href="<?= h(rtrim(BASE_URL, '/')) ?>/FichaSocieconomica"><i class="fas fa-pencil-square-o"></i> Registros De Fese</a>
            <a href="<?= h(rtrim(BASE_URL, '/')) ?>/ModificarFichaSocieconomica"><i class="fas fa-search"></i> Buscar Fese</a>
          </div>

          <?php if ($isAdmin): ?>
            <div class="drawer__item drawer__toggle" data-toggle="drawer-sub">
              <i class="fas fa-users"></i> Usuarios
              <i class="fas fa-chevron-down chev"></i>
            </div>
            <div class="drawer__submenu">
              <a href="<?= h(rtrim(BASE_URL, '/')) ?>/ListarUsuarios"><i class="fas fa-users"></i> Listar Usuarios</a>
              <a href="<?= h(rtrim(BASE_URL, '/')) ?>/RegistrarUsuariodashboard"><i class="fas fa-pencil-square-o"></i> Registrar Usuario</a>
              <a href="<?= h(rtrim(BASE_URL, '/')) ?>/CambiarClavedashboard"><i class="fa fa-unlock-alt"></i> Cambiar Contraseña</a>
            </div>

            <div class="drawer__item drawer__toggle" data-toggle="drawer-sub">
              <i class="fa fa-refresh"></i> Mantenimiento
              <i class="fas fa-chevron-down chev"></i>
            </div>
            <div class="drawer__submenu">
              <a href="<?= h(rtrim(BASE_URL, '/')) ?>/Pendientessinalta"><i class="fas fa-exclamation-triangle"></i> Pendientes sin Alta</a>
              <a href="<?= h(rtrim(BASE_URL, '/')) ?>/CorrelativoDeFese"><i class="fas fa-hashtag"></i> Correlativo de FESE</a>
              <a href="<?= h(rtrim(BASE_URL, '/')) ?>/CorrelativoDeCaso"><i class="fas fa-hashtag"></i> Correlativo de Caso</a>
            </div>
          <?php endif; ?>
          <a class="drawer__item" href="<?= h(rtrim(BASE_URL, '/')) ?>/perfil">
            <i class="fa fa-user"></i> Mi Perfil
          </a>
          <a class="drawer__item" href="javascript:void(0)"
            data-logout-url="<?= h(rtrim(BASE_URL, '/')) ?>/logout"
            onclick="JSalert(event, this)">
            <i class="fa fa-power-off"></i> Cerrar Sesión
          </a>

        </div>
      </div>
    </aside>

    <!-- =====================================================
       CONTENIDO (DEMO / PLACEHOLDER)
       ===================================================== -->
  <?php endif; ?>