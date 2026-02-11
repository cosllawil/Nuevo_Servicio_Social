<?php

declare(strict_types=1);

/**
 * =========================================================
 * ReportesController
 * =========================================================
 * Páginas del módulo de reportes/indicadores.
 * Todas requieren sesión y renderizan vistas con layouts.
 */
class ReportesController extends Controller
{
  private function requireAuth(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }
  }

  public function reportePendientesSinAlta(): void
  {
    $this->requireAuth();
    $this->view('reportes/ReportePendientessinalta', ['user' => $_SESSION['auth']]);
  }

  public function fichasDigitadas(): void
  {
    $this->requireAuth();
    $this->view('reportes/ReportesFichasdigitadas', ['user' => $_SESSION['auth']]);
  }

  public function casosRegistrados(): void
  {
    $this->requireAuth();
    $this->view('reportes/ReportesCasosregistrados', ['user' => $_SESSION['auth']]);
  }

  public function seguimientos(): void
  {
    $this->requireAuth();
    $this->view('reportes/ReportesSeguimientos', ['user' => $_SESSION['auth']]);
  }

  public function pendientesSinAlta(): void
  {
    $this->requireAuth();
    $this->view('reportes/Pendientessinalta', ['user' => $_SESSION['auth']]);
  }
}
