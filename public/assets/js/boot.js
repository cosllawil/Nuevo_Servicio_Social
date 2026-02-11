// ========================
// CARGA LOGIN FORMULARIO
// ========================
/*
  - Al iniciar el documento (jQuery ready), define funciones globales:
    * cargatabla(): carga el formulario de login dentro de #resultado usando .load()
    * recupera(): carga la vista de recuperación dentro de #resultado usando .load()
  - Ejecuta cargatabla() al inicio
  - Oculta el loader (#loaderBg) después de 1200ms
*/
$(function () {
    window.cargatabla = function () {
        $("#resultado").load("login-fragment", function (resp, status, xhr) {
            if (status === "error") {
                console.log("No se pudo cargar login-fragment", xhr.status, xhr.statusText);
            }
        });
    };

    window.recupera = function () {
        $("#resultado").load("recupera-fragment");
    };

    cargatabla();

    setTimeout(function () {
        $("#loaderBg").fadeOut();
    }, 1200);
});

// ========================
// BLOQUEAR BOTÓN ATRÁS
// ========================
/*
  - history.forward() intenta “empujar” el historial hacia adelante
  - Se usa como intento básico de bloquear el botón atrás
*/
(function () {
    // Evita volver a una página cacheada con el botón atrás
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            window.location.reload();
        }
    });
})();

// ========================
// BLOQUEAR CLICK DERECHO
// ========================
/*
  - Deshabilita el menú contextual del navegador (click derecho)
*/
document.oncontextmenu = function () {
    return false;
};

// ========================
// SOLO NÚMEROS EN INPUTS
// ========================
/*
  - Permite únicamente:
    * Backspace (8)
    * Dígitos 0-9 (48-57)
  - Se usa con onKeyPress="return valideKey(event);"
*/
function valideKey(evt) {
    var code = (evt.which) ? evt.which : evt.keyCode;
    return (code == 8 || (code >= 48 && code <= 57));
}

// ========================
// NAVEGAR CON ENTER (FIX)
// ========================
/*
  - Si se presiona Enter:
    * Verifica que el elemento tenga la clase "focusNext"
    * Busca el siguiente elemento por tabindex+1
    * Enfoca el siguiente y previene el submit por Enter
*/
document.addEventListener("keypress", function (evt) {
    if (evt.key !== "Enter") return;

    let element = evt.target;
    if (!element.classList.contains("focusNext")) return;

    let tabIndex = element.tabIndex + 1;
    var next = document.querySelector('[tabindex="' + tabIndex + '"]');
    if (next) {
        next.focus();
        evt.preventDefault();
    }
});

// ========================
// FORZAR MAYÚSCULAS
// ========================
/*
  - Convierte el valor del input a mayúsculas
  - Se invoca típicamente en eventos onkeyup/onchange: mayus(this)
*/
function mayus(e) {
    e.value = e.value.toUpperCase();
}

// ========================
// VALIDACION DE USUARIOS (PRO)
// ========================
$(document).ready(function () {

    // Toast reutilizable
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // Delegado: funciona aunque el form se cargue con .load()
    $(document).on("submit", "#frmLogin", function (e) {
        e.preventDefault();

        const usr = (document.frmLogin.usr_Login.value || "").trim();
        const cla = (document.frmLogin.usr_Clave.value || "").trim();

        if (usr === "") {
            Toast.fire({
                icon: 'error',
                html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Ingrese usuario</span>'
            });
            document.frmLogin.usr_Login.focus();
            return false;
        }

        if (cla === "") {
            Toast.fire({
                icon: 'error',
                html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Ingrese Contrase&ntilde;a</span>'
            });
            document.frmLogin.usr_Clave.focus();
            return false;
        }

        $.ajax({
            url: 'auth/validar',
            type: 'POST',
            cache: false,
            contentType: false,
            processData: false,
            data: new FormData(this),

            beforeSend: function () {
                // Modal de validación SIN timer (se cierra cuando llega response)
                Swal.fire({
                    title: "Validando...",
                    html: "Espere un momento por favor",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },

            success: function (response) {
                response = $.trim(response);

                if (response == "200") {
                    // Cambiamos de "loading" a éxito y redirigimos
                    Swal.fire({
                        icon: "success",
                        title: "¡Bienvenido!",
                        html: "Ingresando al sistema...",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        timer: 1200,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.replace("home");
                    });

                } else if (response == "400") {
                    Swal.close();
                    Toast.fire({
                        icon: 'error',
                        html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Los datos son incorrectos</span>'
                    });

                } else {
                    // Cualquier otra respuesta inesperada
                    Swal.close();
                    Toast.fire({
                        icon: 'error',
                        html: '<span style="color:#000000;">Ocurrió un error inesperado.<br>Intente nuevamente</span>'
                    });
                    // opcional para debug:
                    // console.log("Respuesta:", response);
                }
            },

            error: function () {
                Swal.close();
                Toast.fire({
                    icon: 'error',
                    html: '<span style="color:#000000;">Sin conexión o error del servidor.<br>Intente nuevamente</span>'
                });
            }
        });

    });

});


// ===============================
// RECUPERAR CONTRASEÑA POR CORREO
// ================================
/*
  - Delegación de submit para #frmRecupera (form cargado dinámicamente)
  - Valida:
    * DNI vacío
    * Correo vacío
    * Formato básico de correo (contiene @ y .)
  - Pide confirmación con Swal (question)
  - Si confirma:
    * Envía AJAX a 'auth/recuperar' con FormData
    * Muestra alerta de “procesando”
    * Si data != 0: mensaje success y resetea form
    * Si data == 0: toast error “datos incorrectos”
*/
$(document).off("submit", "#frmRecupera").on("submit", "#frmRecupera", function (e) {
    e.preventDefault();

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    const dni = (document.frmRecupera.Dni.value || "").trim();
    const correo = (document.frmRecupera.Correo.value || "").trim();

    if (dni === "") {
        Toast.fire({
            icon: 'error',
            html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Ingrese N&deg; de Documento</span>'
        });
        document.frmRecupera.Dni.focus();
        return false;
    }

    if (correo === "") {
        Toast.fire({
            icon: 'error',
            html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Ingrese Correo electr&oacute;nico</span>'
        });
        document.frmRecupera.Correo.focus();
        return false;
    }

    // Validación básica de email
    if (correo.indexOf('@') === -1 || correo.indexOf('.') === -1) {
        Toast.fire({
            icon: 'error',
            html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Ingrese Correo electr&oacute;nico v&aacute;lido</span>'
        });
        document.frmRecupera.Correo.focus();
        return false;
    }

    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Se enviará un enlace de recuperación al correo proporcionado.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: "<span class='fa fa-check'></span> Enviar",
        cancelButtonText: "<span class='fa fa-times'></span> Cancelar",
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then((result) => {
        if (!result.isConfirmed) return;

        let prog = 0;
        let progTimer;

        $.ajax({
            url: 'auth/recuperar',
            type: 'POST',
            cache: false,
            contentType: false,
            processData: false,
            data: new FormData(document.getElementById('frmRecupera')),

            beforeSend: function () {
                Swal.fire({
                    title: "Enviando solicitud...",
                    html: `
            <div style="text-align:left;color:#000;">
              <div style="font-weight:600;margin-bottom:6px;">Procesando, espere por favor...</div>
              <div style="height:10px;background:#eee;border-radius:999px;overflow:hidden;">
                <div id="swProg" style="height:10px;width:0%;background:#3085d6;"></div>
              </div>
              <div style="margin-top:8px;font-size:12px;">
                Avance: <b id="swPct">0%</b>
              </div>
            </div>
          `,
                    showConfirmButton: false,
                    showCancelButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        // animación fake de progreso (porque ajax no da progreso real)
                        prog = 0;
                        const bar = document.getElementById('swProg');
                        const pct = document.getElementById('swPct');

                        progTimer = setInterval(() => {
                            prog = Math.min(prog + Math.random() * 12, 92); // sube hasta 92%
                            if (bar) bar.style.width = prog.toFixed(0) + "%";
                            if (pct) pct.textContent = prog.toFixed(0) + "%";
                        }, 180);
                    },
                    willClose: () => {
                        if (progTimer) clearInterval(progTimer);
                    }
                });
            },

            success: function (data) {
                data = $.trim(data);

                // completar progreso
                const bar = document.getElementById('swProg');
                const pct = document.getElementById('swPct');
                if (bar) bar.style.width = "100%";
                if (pct) pct.textContent = "100%";

                setTimeout(() => {
                    Swal.close();

                    if (data != "0") {
                        Swal.fire({
                            title: "¡Listo!",
                            html: "<div style='text-align: justify;'>Se acaba de enviar al correo brindado un enlace para restablecer la <b>CONTRASE&Ntilde;A</b>.</div>",
                            icon: "success",
                            confirmButtonColor: "#3085d6",
                            confirmButtonText: "<span class='fa fa-check'></span> Aceptar",
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        });

                        $("#frmRecupera")[0].reset();

                    } else {
                        Toast.fire({
                            icon: 'error',
                            html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Los datos son incorrectos</span>'
                        });
                    }
                }, 250);
            },

            error: function () {
                Swal.close();
                Toast.fire({
                    icon: 'error',
                    html: '<span style="color:#000000;">Error de red o servidor.<br>Intente nuevamente</span>'
                });
            }
        });
    });
});


// ==========================================================
// REDIRECCIONA CUANDO SE ACTUALIZE LA CONTRASEÑA reset_ok.php
// ==========================================================
document.addEventListener("DOMContentLoaded", function () {

    if (document.body && document.body.id === "page-reset-ok") {
        let timerInterval;
        Swal.fire({
            icon: 'success',
            title: '¡Contraseña actualizada!',
            html: `
        <div style="font-size:14px;">
          Tu contraseña fue actualizada correctamente.<br>
          Serás redirigido en <b>3</b> segundos...
        </div>
      `,
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
                const b = Swal.getHtmlContainer().querySelector("b");

                timerInterval = setInterval(() => {
                    const timeLeft = Swal.getTimerLeft();
                    if (b && timeLeft) {
                        b.textContent = Math.ceil(timeLeft / 1000);
                    }
                }, 100);
            },
            willClose: () => {
                clearInterval(timerInterval);
            }
        }).then(() => {
            redirigir();
        });

        // Fallback por seguridad
        setTimeout(redirigir, 3200);

        function redirigir() {
            document.body.style.opacity = "0";
            document.body.style.transition = "opacity .4s ease";
            setTimeout(() => {
                window.location.href = "/Nuevo_Servicio_Social/";
            }, 400);
        }

    }

});


// ==============================================
// VALIDA CAMPO DE LA NUEVA CONTRASEÑA RESET.PHP
// ==============================================
/*
  - En cualquier página con un <form>:
    * Intercepta submit
    * Verifica que el input [name="clave"] no esté vacío
    * Si está vacío, previene y muestra Toast de advertencia
*/
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector('form');
    if (!form) return;
    form.addEventListener("submit", function (e) {
        const claveInput = form.querySelector('[name="clave"]');
        const clave = (claveInput ? claveInput.value : "").trim();

        if (clave === "") {
            e.preventDefault();
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            Toast.fire({
                icon: 'error',
                html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Ingrese la contrase&ntilde;a</span>'
            });

            if (claveInput) claveInput.focus();
            return false;
        }

    });

});

// ==============================================
//JS DRAWER (MÓVIL) - SOLO AGREGA FUNCIONALIDAD
// ==============================================
(function () {
    const btnOpen = document.getElementById('btnDrawer');
    const btnClose = document.getElementById('btnDrawerClose');
    const overlay = document.getElementById('drawerOverlay');
    const drawer = document.getElementById('drawerMenu');

    function openDrawer() {
        document.body.classList.add('drawer-open');
        if (drawer) drawer.setAttribute('aria-hidden', 'false');
    }

    function closeDrawer() {
        document.body.classList.remove('drawer-open');
        if (drawer) drawer.setAttribute('aria-hidden', 'true');
    }

    if (btnOpen) btnOpen.addEventListener('click', openDrawer);
    if (btnClose) btnClose.addEventListener('click', closeDrawer);
    if (overlay) overlay.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDrawer();
    });

    //  Toggle submenu: abre/cierra y evita acciones raras
    const toggles = document.querySelectorAll('.drawer__toggle[data-toggle="drawer-sub"]');

    toggles.forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            // el submenu es el siguiente hermano
            const submenu = el.nextElementSibling;
            if (!submenu || !submenu.classList.contains('drawer__submenu')) return;

            //  Cerrar otros submenus (modo pro)
            toggles.forEach(function (t) {
                if (t !== el) t.classList.remove('is-open');
            });

            // Toggle actual
            el.classList.toggle('is-open');
        });
    });

    //  Cerrar drawer solo cuando el link navega de verdad
    document.querySelectorAll('#drawerMenu a').forEach(function (a) {
        a.addEventListener('click', function (e) {
            const href = (a.getAttribute('href') || '').trim();

            // Si es placeholder, NO cerrar ni navegar
            if (href === '' || href === '#' || href.toLowerCase() === 'javascript:void(0)') {
                e.preventDefault();
                return;
            }

            closeDrawer();
        });
    });
})();

// ==============================================
// CERRAR SESIÓN
// ==============================================
function JSalert(e, el) {
    if (e) e.preventDefault();
    const url = el.getAttribute('data-logout-url');
    Swal.fire({
        title: "¿Desea salir del sistema?",
        text: "¿Estás seguro de proceder?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "<span class='fa fa-sign-out'></span> Sí, salir",
        cancelButtonText: "<span class='fa fa-close'></span> Cancelar",
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        closeOnClickOutside: false,
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then((r) => {
        if (!r.isConfirmed) return;
        Swal.fire({
            title: "Cerrando sesión...",
            html: "Saliendo en <b></b> segundos",
            timer: 1200,
            timerProgressBar: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
                const b = Swal.getHtmlContainer().querySelector("b");
                const t = Swal.getTimerLeft;
                const it = setInterval(() => {
                    if (!b) return clearInterval(it);
                    b.textContent = Math.ceil((t() || 0) / 1000);
                }, 100);
            }
        }).then(() => {
            window.location.href = url;
        });
    });
}


// ==============================================
// CIERRE AUTOMATICO DEL SISTEMA POR INACTIVIDAD
// ==============================================
(function () {
    // 15 minutos
    const IDLE_LIMIT_MS = 15 * 60 * 1000;
    // aviso 2 minutos antes
    const WARN_BEFORE_MS = 2 * 60 * 1000;
    const logoutUrlEl = document.querySelector('[data-logout-url]');
    const LOGOUT_URL = logoutUrlEl ? logoutUrlEl.getAttribute('data-logout-url') : null;
    if (!LOGOUT_URL) return;
    let lastActivity = Date.now();
    let warned = false;
    let tick;
    function resetActivity() {
        lastActivity = Date.now();
        warned = false;
    }
    function startWatch() {
        if (tick) clearInterval(tick);
        tick = setInterval(() => {
            const idle = Date.now() - lastActivity;
            const remaining = IDLE_LIMIT_MS - idle;
            if (remaining <= 0) {
                clearInterval(tick);
                window.location.href = LOGOUT_URL;
                return;
            }
            if (!warned && remaining <= WARN_BEFORE_MS) {
                warned = true;
                Swal.fire({
                    title: "Sesión por inactividad",
                    html: `Tu sesión se cerrará en <b>${Math.ceil(remaining / 1000)}</b> segundos.<br>¿Deseas mantenerte conectado?`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "<span class='fa fa-check'></span> Seguir conectado",
                    cancelButtonText: "<span class='fa fa-close'></span> Cerrar sesión",
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    closeOnClickOutside: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    timer: remaining,
                    timerProgressBar: true,
                    didOpen: () => Swal.showLoading()
                }).then((r) => {
                    if (r.isConfirmed) resetActivity();
                    else window.location.href = LOGOUT_URL;
                });
            }
        }, 1000);
    }
    // Actividad del usuario
    ["mousemove", "mousedown", "keydown", "touchstart", "scroll"].forEach(evt =>
        window.addEventListener(evt, resetActivity, { passive: true })
    );
    // Si cambias de pestaña y vuelves, cuenta como actividad
    document.addEventListener("visibilitychange", () => {
        if (!document.hidden) resetActivity();
    });
    startWatch();
})();


// ==============================================
// CHAT JS PARA LOS GRAFICOS
// ==============================================
(function () {
    function readyToDraw() {
        return (
            typeof Chart !== "undefined" &&
            window.HLC_CHARTS &&
            document.getElementById("chartCasos") &&
            document.getElementById("chartFichasUsuariosMes")
        );
    }

    function init() {
        console.log("Charts init...", {
            Chart: typeof Chart !== "undefined",
            data: !!window.HLC_CHARTS,
            c1: !!document.getElementById("chartCasos"),
            c2: !!document.getElementById("chartFichasUsuariosMes"),
        });

        const cfg = window.HLC_CHARTS || {};

        // ====== LINE: Casos ======
        const el1 = document.getElementById("chartCasos");
        if (el1 && cfg.casos) {
            const labels = cfg.casos.labels || [];
            const data = cfg.casos.data || [];

            const ctx = el1.getContext("2d");
            const gradient = ctx.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, "rgba(0, 176, 255, 0.35)");
            gradient.addColorStop(1, "rgba(0, 176, 255, 0.02)");

            new Chart(ctx, {
                type: "line",
                data: {
                    labels,
                    datasets: [{
                        label: "Casos",
                        data,
                        fill: true,
                        backgroundColor: gradient,
                        borderColor: "#00B0FF",
                        borderWidth: 3,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: "rgba(0,0,0,.06)" } }
                    }
                }
            });
        }

        // ====== BAR: Fichas ======
        const el2 = document.getElementById("chartFichasUsuariosMes");
        if (el2 && cfg.fichasMes) {
            const labels = cfg.fichasMes.labels || [];
            const data = cfg.fichasMes.data || [];
            if (!labels.length) return;

            new Chart(el2, {
                type: "bar",
                data: {
                    labels,
                    datasets: [{
                        label: "Fichas",
                        data,
                        borderWidth: 0,
                        borderRadius: 8,
                        backgroundColor: "rgba(0, 176, 255, 0.55)",
                        hoverBackgroundColor: "rgba(0, 176, 255, 0.75)"
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 900, easing: "easeOutQuart" },
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: (ctx) => ` ${ctx.parsed.y} fichas` } }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: "rgba(0,0,0,.06)" } }
                    }
                }
            });
        }
    }

    // Reintentos hasta 3s por si Chart o data llegan tarde
    let tries = 0;
    const timer = setInterval(() => {
        tries++;
        if (readyToDraw()) {
            clearInterval(timer);
            init();
        }
        if (tries >= 30) {
            clearInterval(timer);
            console.warn("Charts: no se pudo inicializar (Chart/data/canvas faltan).");
        }
    }, 100);
})();

// ==============================================
// PARA LLAMAR AL MODAL CORREO
// ==============================================
window.addEventListener('load', function () {
    try {
        const needs = !!window.__needsEmail;
        if (!needs) return;
        if (!document.getElementById('modalCorreo')) return;

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        // Modal obligatorio (no cerrar con click afuera/ESC)
        $('#modalCorreo').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });

        const $btn = $('#btnGuardarCorreo');
        const $inp = $('#correoInput');

        function setSaving(isSaving) {
            $btn.prop('disabled', !!isSaving);
            $inp.prop('disabled', !!isSaving);
        }

        $btn.on('click', function () {
            const correo = String($inp.val() || '').trim();
            if (correo === '') {
                Toast.fire({
                    icon: 'error',
                    html: '<span style="color:#000000;">Mensaje De Advertencia !<br>Ingrese su correo</span>'
                });
                $inp.trigger('focus');
                return;
            }

            setSaving(true);

            Swal.fire({
                title: 'Guardando... ',
                html: 'Espere un momento por favor',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: (window.__baseUrl || '') + '/home/guardar-correo',
                type: 'POST',
                dataType: 'json',
                data: {
                    Correo: correo
                },
                success: function (resp) {
                    Swal.close();
                    if (resp && resp.ok) {
                        Toast.fire({
                            icon: 'success',
                            html: '<span style="color:#000000;">Correo guardado correctamente</span>'
                        });
                        $('#modalCorreo').modal('hide');
                        // Refresca para que el header/rol se mantenga y no se muestre nuevamente
                        setTimeout(() => window.location.reload(), 350);
                        return;
                    }
                    Toast.fire({
                        icon: 'error',
                        html: '<span style="color:#000000;">No se pudo guardar</span>'
                    });
                },
                error: function (xhr) {
                    Swal.close();
                    let msg = 'No se pudo guardar';
                    try {
                        const j = JSON.parse(xhr.responseText || '{}');
                        if (j && j.msg) msg = j.msg;
                    } catch (e) { }
                    Toast.fire({
                        icon: 'error',
                        html: '<span style="color:#000000;">' + msg + '</span>'
                    });
                },
                complete: function () {
                    setSaving(false);
                }
            });
        });

        // Enter para guardar
        $inp.on('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $btn.trigger('click');
            }
        });

        setTimeout(function () {
            $inp.trigger('focus');
        }, 350);
    } catch (e) {
        // silencio
    }
});