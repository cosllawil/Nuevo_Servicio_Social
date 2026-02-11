<?php

declare(strict_types=1);

/**
 * =========================================================
 * UsuariosController
 * =========================================================
 * Páginas relacionadas a usuarios.
 */
class UsuariosController extends Controller
{
  private function requireAuth(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }
  }

  public function listar(): void
  {
    $this->requireAuth();
    $this->view('usuarios/ListarUsuarios', ['user' => $_SESSION['auth']]);
  }

  public function perfil(): void
  {
    $this->requireAuth();
    $this->view('usuarios/perfil', ['user' => $_SESSION['auth']]);
  }
}
