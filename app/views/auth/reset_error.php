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

    <!-- Font Awesome 4.7 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Favicon dinámico -->
    <link rel="icon" type="image/png" href="<?= h(rtrim(PUBLIC_URL, '/')) ?>/assets/favicon/favico.png">
</head>

<body class="bg-light">

    <!-- =====================================================
         CONTENEDOR PRINCIPAL (ERROR RESET / TOKEN)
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
                                 MENSAJE DE ERROR
                                 =============================== -->
                            <div class="p-0">

                                <!-- Mensaje principal -->
                                <h4 class="font-size-18 mt-2 text-center" style="color:#000000;">
                                    <i class="fa fa-close"></i>
                                    <?= h($msg ?? 'Error desconocido') ?>
                                </h4>

                                <!-- Descripción -->
                                <p class="text-center mb-4" style="color:#000000;">
                                    El enlace que estás usando ya no es válido o expiró.
                                </p>

                                <!-- Botón regresar -->
                                <center>
                                    <a href="<?= rtrim(BASE_URL, '/') ?>/"
                                        class="btn btn-primary2 btn-block"
                                        id="btn-login"
                                        style="padding:8px 15px;border-radius:4px;">
                                        <i class="fa fa-arrow-circle-left"></i> Regresar
                                    </a>
                                </center>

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