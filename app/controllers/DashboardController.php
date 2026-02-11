<?php

declare(strict_types=1);

/**
 * =========================================================
 * DashboardController
 * =========================================================
 * Páginas del dashboard:
 * - /RegistrarUsuariodashboard
 * - /CambiarClavedashboard
 * Requiere sesión.
 */
class DashboardController extends Controller
{
  public function registrarUsuario(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }

    $this->view('dashboard/RegistrarUsuariodashboard', [
      'user' => $_SESSION['auth'],
    ]);
  }

  public function cambiarClave(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }

    $this->view('dashboard/CambiarClavedashboard', [
      'user' => $_SESSION['auth'],
    ]);
  }
}
