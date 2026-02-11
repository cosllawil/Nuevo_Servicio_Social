<?php

declare(strict_types=1);

/**
 * =========================================================
 * Router
 * =========================================================
 * Router simple para mapear rutas HTTP (GET/POST) a acciones
 * con el formato: "Controller@metodo".
 *
 * Funcionalidades:
 * - Registrar rutas GET y POST
 * - Normalizar paths para evitar inconsistencias (/login vs login vs /login/)
 * - Resolver la ruta actual en base a REQUEST_URI
 * - Remover prefijos BASE_URL o PUBLIC_URL si están presentes
 * - Ejecutar el controlador y método correspondiente
 * - Responder 404 si la ruta no existe
 * - Responder 500 si falta el controlador o el método
 */
class Router
{
  /**
   * Almacén de rutas:
   * - $routes['GET']['/ruta']  = 'Controlador@metodo'
   * - $routes['POST']['/ruta'] = 'Controlador@metodo'
   */
  private array $routes = [
    'GET'  => [],
    'POST' => []
  ];

  /**
   * Registra una ruta GET.
   *
   * @param string $path   Ruta (ej: '/', '/login', 'login')
   * @param string $action Acción 'Controller@method'
   */
  public function get(string $path, string $action): void
  {
    $this->routes['GET'][$this->normalize($path)] = $action;
  }

  /**
   * Registra una ruta POST.
   *
   * @param string $path   Ruta (ej: '/login')
   * @param string $action Acción 'Controller@method'
   */
  public function post(string $path, string $action): void
  {
    $this->routes['POST'][$this->normalize($path)] = $action;
  }

  /**
   * Normaliza una ruta para que quede consistente:
   * - Trim de espacios
   * - '' o '/' => '/'
   * - Asegura que empiece con '/'
   * - Elimina '/' final excepto si es '/'
   *
   * @param string $path
   * @return string
   */
  private function normalize(string $path): string
  {
    $path = trim($path);
    if ($path === '' || $path === '/') {
      return '/';
    }
    if ($path[0] !== '/') {
      $path = '/' . $path;
    }
    return rtrim($path, '/');
  }

  /**
   * Despacha la petición actual:
   * - Obtiene METHOD y REQUEST_URI
   * - Limpia prefijos PUBLIC_URL o BASE_URL del URI
   * - Busca acción en el mapa de rutas
   * - Valida controlador y método
   * - Ejecuta el método del controlador
   */
  public function dispatch(): void
  {
    // Método HTTP actual
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // Path del URI actual (sin querystring)
    $uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    // Prefijos configurados
    $pub  = defined('PUBLIC_URL') ? rtrim((string)PUBLIC_URL, '/') : '';
    $base = defined('BASE_URL') ? rtrim((string)BASE_URL, '/') : '';

    /**
     * Remueve el prefijo de PUBLIC_URL si coincide con el inicio del URI.
     * Si no coincide, intenta con BASE_URL.
     * Esto permite que el router funcione aunque el proyecto esté en subcarpeta.
     */
    if ($pub !== '' && strpos($uri, $pub) === 0) {
      $uri = substr($uri, strlen($pub));
      if ($uri === '' || $uri === false) $uri = '/';
    } elseif ($base !== '' && strpos($uri, $base) === 0) {
      $uri = substr($uri, strlen($base));
      if ($uri === '' || $uri === false) $uri = '/';
    }

    // Normaliza el path final
    $path = $this->normalize($uri);

    // Busca la acción registrada según método y path
    $action = $this->routes[$method][$path] ?? null;

    // Si no hay acción, 404
    if (!$action) {
      http_response_code(404);
      echo '404 - Ruta no encontrada: ' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
      return;
    }

    // Se espera formato "Controller@method"
    [$controller, $methodName] = explode('@', $action, 2);

    // Valida existencia del controlador
    if (!class_exists($controller)) {
      http_response_code(500);
      echo 'Controller no encontrado: ' . htmlspecialchars($controller, ENT_QUOTES, 'UTF-8');
      return;
    }

    // Instancia el controlador
    $instance = new $controller();

    // Valida existencia del método
    if (!method_exists($instance, $methodName)) {
      http_response_code(500);
      echo 'Método no encontrado: ' . htmlspecialchars($methodName, ENT_QUOTES, 'UTF-8');
      return;
    }

    // Ejecuta el método del controlador
    $instance->{$methodName}();
  }
}
