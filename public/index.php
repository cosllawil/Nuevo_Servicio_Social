<?php

declare(strict_types=1);

/**
 * =========================================================
 * FRONT CONTROLLER (public/index.php o equivalente)
 * =========================================================
 * Punto de entrada principal del sistema:
 * - Carga configuración global (config.php)
 * - Instancia el Router
 * - Registra rutas GET/POST hacia controladores
 * - Ejecuta el dispatch() para resolver la petición actual
 */

require_once dirname(__DIR__) . '/app/config/config.php';

/*=====================
RUTAS DE LOS ARCHIVOS 
=====================*/
/**
 * Inicializa el router para mapear rutas a acciones:
 * Formato de acción: "Controller@method"
 */
$router = new Router();

/**
 * =========================================================
 * RUTAS DE AUTENTICACIÓN / BOOT / LOGIN
 * =========================================================
 */

// Pantalla inicial / boot
$router->get('/', 'AuthController@boot');

// Vista de login (GET) y procesamiento de login (POST)
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');

// Fragmento parcial del login (para cargas dinámicas)
$router->get('/login-fragment', 'AuthController@loginFragment');

// Fragmento parcial de recuperación (para cargas dinámicas)
$router->get('/recupera-fragment', 'AuthController@recuperaFragment');

/**
 * =========================================================
 * RUTAS PROTEGIDAS / HOME
 * =========================================================
 */

// Home principal (requiere sesión en HomeController@index)
$router->get('/home', 'HomeController@index');

// Reportes FESE
$router->get('/ReporteFese', 'ReporteFeseController@index');

// Reportes / indicadores
$router->get('/ReportePendientessinalta', 'ReportesController@reportePendientesSinAlta');
$router->get('/ReportesFichasdigitadas', 'ReportesController@fichasDigitadas');
$router->get('/ReportesCasosregistrados', 'ReportesController@casosRegistrados');
$router->get('/ReportesSeguimientos', 'ReportesController@seguimientos');

// Listados
$router->get('/Pendientessinalta', 'ReportesController@pendientesSinAlta');

// Usuarios
$router->get('/ListarUsuarios', 'UsuariosController@listar');
$router->get('/perfil', 'UsuariosController@perfil');

// Correlativos
$router->get('/CorrelativoDeFese', 'CorrelativosController@fese');
$router->get('/CorrelativoDeCaso', 'CorrelativosController@caso');

// Ficha Socioeconómica
$router->get('/FichaSocieconomica', 'FichaSocieconomicaController@index');
$router->get('/ModificarFichaSocieconomica', 'FichaSocieconomicaController@modificar');

// Dashboard / Usuario
$router->get('/RegistrarUsuariodashboard', 'DashboardController@registrarUsuario');
$router->get('/CambiarClavedashboard', 'DashboardController@cambiarClave');

/**
 * =========================================================
 * RUTAS DE CIERRE DE SESIÓN
 * =========================================================
 */

// Logout: destruye sesión y redirige
$router->get('/logout', 'AuthController@logout');

/**
 * =========================================================
 * RUTAS AJAX / VALIDACIÓN
 * =========================================================
 */

// Validación por AJAX (devuelve 200/400 en texto plano)
$router->post('/auth/validar', 'AuthController@validar');

// Guardar correo del usuario (modal en home)
$router->post('/home/guardar-correo', 'HomeController@guardarCorreo');

/**
 * =========================================================
 * RUTAS RECUPERACIÓN DE CONTRASEÑA
 * =========================================================
 */

// Solicita recuperación (envía correo con token)
$router->post('/auth/recuperar', 'AuthController@recuperar');

// Formulario de reset (recibe token por GET)
$router->get('/auth/reset', 'AuthController@resetForm');

// Guardar nueva clave (valida token y actualiza)
$router->post('/auth/reset', 'AuthController@resetGuardar');

/**
 * =========================================================
 * DESPACHO FINAL
 * =========================================================
 * Resuelve la ruta actual y ejecuta el Controller@method correspondiente.
 */
$router->dispatch();