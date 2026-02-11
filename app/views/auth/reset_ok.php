<!doctype html>
<html lang="es">

<head>
    <!-- =====================================================
         META CONFIGURACIÓN
         ===================================================== -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Título del sistema -->
    <title>HOSPITAL LA CALETA | SERVICIO SOCIAL </title>

    <!-- Bootstrap 4.6 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Font Awesome 4.7 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Favicon dinámico -->
    <link rel="icon" type="image/png" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/favicon/favico.png">

    <!-- Script propio (boot) -->
    <script src="<?= rtrim(PUBLIC_URL, '/') ?>/assets/js/boot.js"></script>
</head>

<body class="bg-light" id="page-reset-ok">

    <!-- =====================================================
         CONTENEDOR PRINCIPAL (RESET OK)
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
                                 MENSAJE DE ÉXITO
                                 =============================== -->
                            <div class="p-0">

                                <!-- Título -->
                                <h4 class="font-size-18 mt-2 text-center" style="color:#000000;">
                                    <i class="fa fa-check"></i> Contraseña actualizada
                                </h4>

                                <!-- Subtítulo -->
                                <p class="text-center mb-4" style="color:#000000;">
                                    Redirigiendo al sistema...
                                </p>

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

</body>

</html>