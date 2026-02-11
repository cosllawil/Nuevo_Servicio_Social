<!doctype html>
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
         FAVICON / ICONOS / ALERTAS
         ===================================================== -->
    <link rel="icon" type="image/png" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/favicon/favico.png">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

    <!-- =====================================================
         CONTENEDOR PRINCIPAL (RESET FORM)
         ===================================================== -->
    <div class="account-pages mt-5 pt-5">
        <div class="container">
            <div class="row justify-content-center">

                <!-- Columna centrada -->
                <div class="col-md-8 col-lg-6 col-xl-5">

                    <!-- Card principal -->
                    <div class="card card-login">
                        <div class="card-body">

                            <!-- ===============================
                                 LOGO INSTITUCIONAL
                                 =============================== -->
                            <div class="text-center mt-4">
                                <div class="mb-0">
                                    <img src="/Nuevo_Servicio_Social/public/assets/img/logo_caleta_nuevo.png"
                                        width="350"
                                        alt="logo">
                                </div>
                            </div>

                            <!-- ===============================
                                 FORMULARIO NUEVA CONTRASEÑA
                                 =============================== -->
                            <div class="p-0">

                                <h4 class="font-size-18 mt-2 text-center" style="color:#000000;">
                                    Crear nueva contraseña
                                </h4>

                                <p class="text-center mb-4" style="color:#000000;">
                                    Genere su nueva contraseña.
                                </p>

                                <!-- Form: envía a /auth/reset (POST) -->
                                <form method="post" action="<?= h(rtrim(PUBLIC_URL, '/')) ?>/auth/reset">

                                    <!-- Token (viene por GET) -->
                                    <input type="hidden" name="token" value="<?= h($_GET['token'] ?? '') ?>">

                                    <!-- Campo nueva clave -->
                                    <div class="form-group">
                                        <label for="userpassword" style="color:#000000;">Nueva contraseña :</label>

                                        <input type="password"
                                            class="form-control focusNext"
                                            id="clave"
                                            name="clave"
                                            placeholder="Ingrese Nueva Contrase&ntilde;a"
                                            autocomplete="new-password"
                                            onKeyPress="return valideKey(event);">
                                    </div>

                                    <!-- Botón Guardar -->
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary2 btn-block focusNext"
                                            tabindex="3" id="btn-login" style="padding:8px 15px;border-radius:4px;">
                                            <i class="fa fa-unlock-alt" aria-hidden="true"></i> GUARDAR
                                        </button>
                                    </div>

                                    <!-- Separador visual (según CSS .espacio) -->
                                    <div class="espacio"></div>

                                    <!-- Bloque vacío / estructura usada en el diseño -->
                                    <div class="form-group mb-0 row">
                                        <table width="1621" border="0">
                                            <tr>
                                                <td width="60"></td>
                                                <td width="1330">
                                                </td>
                                                <td width="217">
                                                </td>
                                            </tr>
                                        </table>
                                        <div class="col-12 mt-2"></div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- ===============================
                         FOOTER
                         =============================== -->
                    <div class="mt-3 text-center">
                        <div>
                            <p style="color:#000000;">
                                Copyright &copy; <?php echo date('Y'); ?>
                                | Unidad de Estad&iacute;stica e Inform&aacute;tica
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</body>

</html>