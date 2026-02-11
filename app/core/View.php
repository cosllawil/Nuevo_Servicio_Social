<?php

declare(strict_types=1);

/**
 * =========================================================
 * View
 * =========================================================
 * Clase encargada del renderizado de vistas.
 *
 * Proporciona:
 * - render(): Render completo con layout (header + vista + footer)
 * - partial(): Render parcial (solo la vista, sin layout)
 *
 * Convenciones:
 * - Las vistas viven en: APP_PATH . '/views/'
 * - La extensión asumida es: .php
 * - Layouts en: APP_PATH . '/views/layouts/header.php' y footer.php
 */
class View
{
    /**
     * Renderiza una vista completa con layout:
     * - Valida existencia del archivo de vista
     * - Inyecta variables (extract)
     * - Incluye header, vista y footer
     *
     * @param string $view Ruta de la vista (ej: 'home/index', 'auth/login')
     * @param array  $data Variables disponibles dentro de la vista
     */
    public static function render(string $view, array $data = []): void
    {
        // Construye la ruta física de la vista
        $file = APP_PATH . '/views/' . trim($view, '/') . '.php';

        // Si no existe, responde 500 y corta
        if (!is_file($file)) {
            http_response_code(500);
            echo 'Vista no existe: ' . htmlspecialchars($view);
            return;
        }

        // Convierte claves del array en variables para la vista
        extract($data);

        // =========================================================
        // Layout (header + contenido + footer)
        // =========================================================
        // - Por defecto: si la vista pertenece a auth/* usa header_logout/footer_logout
        // - Caso contrario: usa header/footer (layout para páginas logueadas)
        // - Puedes forzar: $data['_layout'] = 'auth' | 'app'

        $forcedLayout = $data['_layout'] ?? null;
        $isAuthView   = (strpos(trim($view, '/'), 'auth/') === 0);
        $layout       = $forcedLayout ?: ($isAuthView ? 'auth' : 'app');

        if ($layout === 'auth') {
            require APP_PATH . '/views/layouts/header_logout.php';
            require $file;
            require APP_PATH . '/views/layouts/footer_logout.php';
            return;
        }

        require APP_PATH . '/views/layouts/header.php';
        require $file;
        require APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Renderiza una vista parcial:
     * - Valida existencia del archivo de vista
     * - Inyecta variables (extract)
     * - Incluye solo el archivo de la vista (sin header/footer)
     *
     * @param string $view Ruta de la vista (ej: 'auth/login')
     * @param array  $data Variables disponibles dentro de la vista
     */
    public static function partial(string $view, array $data = []): void
    {
        // Construye la ruta física de la vista
        $file = APP_PATH . '/views/' . trim($view, '/') . '.php';

        // Si no existe, responde 500 y corta
        if (!is_file($file)) {
            http_response_code(500);
            echo 'Vista no existe: ' . htmlspecialchars($view);
            return;
        }

        // Convierte claves del array en variables para la vista
        extract($data);

        // Solo la vista (sin layouts)
        require $file;
    }
}
