<?php

declare(strict_types=1);

/**
 * =========================================================
 * ReporteFeseController
 * =========================================================
 * Página de reportes FESE.
 * - Requiere sesión (misma protección que Home)
 * - Renderiza vista reportes/ReporteFese usando layouts (header/footer)
 */
class ReporteFeseController extends Controller
{
  public function index(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }

    $this->view('reportes/ReporteFese', [
      'user' => $_SESSION['auth'],
    ]);
  }
}
