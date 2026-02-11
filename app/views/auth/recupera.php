<!-- =========================================================
     FORMULARIO RECUPERAR CONTRASEÑA
     =========================================================
     - Contenedor centrado (Bootstrap)
     - Card con logo institucional
     - Formulario para recuperar contraseña por DNI + Correo
     - Botón enviar solicitud
     - Enlace para volver al login (cargatabla())
========================================================== -->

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
                            <div class="mb-1">
                                <img src="img/logo_caleta_nuevo.png" width="350" alt="logo">
                            </div>
                        </div>

                        <!-- ===============================
                             TÍTULO Y DESCRIPCIÓN
                             =============================== -->
                        <div class="p-0">
                            <h4 class="font-size-18 mt-2 text-center" style="color:#000000;">
                                &iexcl; Recuperar la contrase&ntilde;a !
                            </h4>

                            <p class="text-center mb-4" style="color:#000000;">
                                Su acceso ser&aacute; enviado al correo que se registro.
                            </p>

                            <!-- ===============================
                                 FORMULARIO RECUPERACIÓN
                                 =============================== -->
                            <form class="form-horizontal" autocomplete="on" method="post" name="frmRecupera" id="frmRecupera">

                                <!-- Campo DNI -->
                                <div class="form-group">
                                    <label for="username" style="color:#000000;">
                                        N&deg; Documento :
                                    </label>

                                    <input type="text"
                                        class="form-control focusNext"
                                        id="Dni"
                                        name="Dni"
                                        placeholder="Ingrese N&deg; Documento"
                                        autocomplete="off"
                                        onkeypress="return valideKey(event);"
                                        maxlength="11"
                                        tabindex="1">
                                </div>

                                <!-- Campo Correo -->
                                <div class="form-group">
                                    <label for="userpassword" style="color:#000000;">
                                        Correo electr&oacute;nico :
                                    </label>

                                    <input type="text"
                                        class="form-control focusNext"
                                        id="Correo"
                                        name="Correo"
                                        placeholder="Ingrese Correo electr&oacute;nico"
                                        autocomplete="off"
                                        onkeyup="mayus(this);"
                                        tabindex="2">
                                </div>

                                <!-- Botón Solicitar -->
                                <div class="mt-3">
                                    <button type="submit"
                                        class="btn btn-primary2 btn-block focusNext"
                                        tabindex="3"
                                        id="btn-login"
                                        style="padding:8px 15px;border-radius:4px;">
                                        <i class="fa fa-paper-plane" aria-hidden="true"></i>
                                        SOLICITAR CONTRASE&Ntilde;A
                                    </button>
                                </div>

                                <!-- Espaciador visual -->
                                <div class="espacio"></div>

                                <!-- Enlace volver al login -->
                                <div class="form-group mb-0 row">
                                    <table width="1621" border="0">
                                        <tr>
                                            <td width="60"></td>
                                            <td width="1330">
                                                <a href="javascript:void(0)" onclick="cargatabla(); return false;" style="color:#000000;">
                                                    <i class="fa fa-unlock-alt" aria-hidden="true"></i>
                                                    Iniciar sesi&oacute;n
                                                </a>
                                            </td>
                                            <td width="217"></td>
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