<?php

declare(strict_types=1);

/**
 * =========================================================
 * FichaSocieconomicaController
 * =========================================================
 * Páginas de Ficha Socioeconómica:
 * - /FichaSocieconomica
 * - /ModificarFichaSocieconomica
 * Requiere sesión.
 */
class FichaSocieconomicaController extends Controller
{
  public function index(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }

    $this->view('ficha/FichaSocieconomica', [
      'user' => $_SESSION['auth'],
    ]);
  }

  public function modificar(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }

    $this->view('ficha/ModificarFichaSocieconomica', [
      'user' => $_SESSION['auth'],
    ]);
  }
}
