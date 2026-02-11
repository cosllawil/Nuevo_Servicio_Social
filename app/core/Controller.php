<?php

declare(strict_types=1);

/**
 * =========================================================
 * Controller (Clase Base)
 * =========================================================
 * Clase base para todos los controladores del sistema.
 * Proporciona métodos comunes:
 * - Renderizar vistas
 * - Redireccionar a rutas internas
 */
class Controller
{
    /**
     * Renderiza una vista del sistema.
     *
     * @param string $view  Ruta de la vista (ej: 'home/index')
     * @param array  $data  Datos que se enviarán a la vista
     *
     * Internamente delega la responsabilidad a View::render().
     */
    protected function view(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    /**
     * Redirecciona a una ruta interna del proyecto.
     *
     * @param string $path Ruta relativa (ej: 'login', 'home', etc.)
     *
     * - Construye la URL usando BASE_URL
     * - Evita doble slash con rtrim/ltrim
     * - Envía cabecera Location
     * - Finaliza ejecución con exit
     */
    protected function redirect(string $path): void
    {
        $url = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
        header('Location: ' . $url);
        exit;
    }
}
