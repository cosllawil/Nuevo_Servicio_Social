<?php

declare(strict_types=1);

/**
 * =========================================================
 * CONFIGURACIÓN BASE DEL PROYECTO
 * =========================================================
 * - Define rutas absolutas del proyecto (BASE_PATH, APP_PATH, PUBLIC_PATH)
 * - Define URLs base para generar enlaces (BASE_URL, PUBLIC_URL)
 */

// Ruta raíz del proyecto (2 niveles arriba del archivo actual)
define('BASE_PATH', dirname(__DIR__, 2));

// Rutas a carpetas principales
define('APP_PATH',  BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');

// URL base del proyecto (ajústala según tu carpeta en el servidor)
define('BASE_URL', '/Nuevo_Servicio_Social');

// URL pública apuntando a /public (evita doble slash con rtrim)
define('PUBLIC_URL', rtrim(BASE_URL, '/') . '/public');


/**
 * =========================================================
 * VISUALIZACIÓN DE ERRORES (DESARROLLO)
 * =========================================================
 * - Muestra errores en pantalla para depurar
 * - En producción normalmente se desactiva
 */
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


/**
 * =========================================================
 * SESIÓN Y BUFFER DE SALIDA
 * =========================================================
 * - Inicia la sesión si aún no está activa
 * - Activa output buffering si no hay uno activo
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (!ob_get_level()) {
  ob_start();
}


/**
 * =========================================================
 * CARGA SIMPLE DE VARIABLES DE ENTORNO (.env)
 * =========================================================
 * - Lee el archivo .env si existe
 * - Ignora líneas vacías y comentarios con #
 * - Guarda pares KEY=VALUE en $_ENV
 */
$envFile = BASE_PATH . '/.env';
if (is_file($envFile)) {
  foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#') continue;
    [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
    $k = trim($k);
    $v = trim($v);
    if ($k !== '') {
      $_ENV[$k] = $v;
    }
  }
}


/**
 * =========================================================
 * HELPER: ESCAPE HTML
 * =========================================================
 * - Protege contra XSS al imprimir contenido en HTML
 * - Convierte cualquier valor a string y aplica htmlspecialchars
 */
function h($s): string
{
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}


/**
 * =========================================================
 * AUTOLOADER (spl_autoload_register)
 * =========================================================
 * - Carga automática de clases sin require manual
 * - Sanitiza el nombre de la clase (solo letras, números y _)
 * - Busca la clase en rutas típicas del proyecto:
 *   /app/core, /app/controllers, /app/models, /app/libraries
 * - Si existe el archivo, lo incluye y termina
 */
spl_autoload_register(function ($class) {
  $class = preg_replace('/[^A-Za-z0-9_]/', '', (string)$class);
  if ($class === '') return;

  $paths = [
    APP_PATH . '/core/' . $class . '.php',
    APP_PATH . '/controllers/' . $class . '.php',
    APP_PATH . '/models/' . $class . '.php',
    APP_PATH . '/libraries/' . $class . '.php',
  ];

  foreach ($paths as $p) {
    if (is_file($p)) {
      require_once $p;
      return;
    }
  }
});
