<!-----------------------------------
FORMULARIO DE LOGUEO
------------------------------------->
<!--
  Estructura general:
  - Contenedor centrado (Bootstrap)
  - Card con logo + título + formulario
  - Formulario con:
    * Usuario (text) con filtro de caracteres
    * Contraseña (password) con validación de solo números (valideKey)
    * Botón submit
    * Link para recuperar contraseña (recupera())
  - Footer con copyright
-->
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
                                <img src="/Nuevo_Servicio_Social/public/assets/img/logo_caleta_nuevo.png" width="350" alt="logo">
                            </div>
                        </div>

                        <!-- ===============================
                             CUERPO (TÍTULO + FORM)
                             =============================== -->
                        <div class="p-0">

                            <!-- Título y subtítulo -->
                            <h4 class="font-size-18 mt-2 text-center" style="color:#000000;">&iexcl; Bienvenido al Sistema !</h4>
                            <p class="text-center mb-4" style="color:#000000;">Inicie sesi&oacute;n para continuar.</p>

                            <!-- ===============================
                                 FORM LOGIN
                                 =============================== -->
                            <form class="form-horizontal" autocomplete="off" method="post" name="frmLogin" id="frmLogin">

                                <!-- Campo Usuario -->
                                <div class="form-group">
                                    <label for="username" style="color:#000000;">Usuario :</label>
                                    <input type="text"
                                        class="form-control focusNext"
                                        id="usr_Login"
                                        name="usr_Login"
                                        placeholder="Ingrese Usuario"
                                        autocomplete="off"
                                        autofocus
                                        oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g,'')"
                                        tabindex="1">
                                </div>

                                <!-- Campo Contraseña -->
                                <div class="form-group">
                                    <label for="userpassword" style="color:#000000;">Contrase&ntilde;a :</label>
                                    <input type="password"
                                        class="form-control focusNext"
                                        id="usr_Clave"
                                        name="usr_Clave"
                                        placeholder="Ingrese Contrase&ntilde;a"
                                        autocomplete="new-password"
                                        tabindex="2"
                                        onKeyPress="return valideKey(event);">
                                </div>

                                <!-- Botón Iniciar sesión -->
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary2 btn-block focusNext"
                                        tabindex="3" id="btn-login" style="padding:8px 15px;border-radius:4px;">
                                        <i class="fa fa-unlock-alt" aria-hidden="true"></i> INICIAR SESIÓN
                                    </button>
                                </div>

                                <!-- Separación (reemplaza <br>) -->
                                <div class="espacio"></div>

                                <!-- Link recuperar contraseña -->
                                <div class="form-group mb-0 row">
                                    <table width="1621" border="0">
                                        <tr>
                                            <td width="60"></td>
                                            <td width="1330">
                                                <a href="javascript:void(0)" onclick="recupera(); return false;" style="color:#000000;">
                                                    <i class="fa fa-lock" aria-hidden="true"></i> &iquest;Olvidaste tu contrase&ntilde;a?
                                                </a>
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
                        <p style="color:#000000;">Copyright &copy; <?php echo date('Y'); ?> | Unidad de Estad&iacute;stica e Inform&aacute;tica</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>