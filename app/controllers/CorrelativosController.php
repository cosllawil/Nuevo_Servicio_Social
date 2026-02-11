<?php

declare(strict_types=1);

/**
 * =========================================================
 * CorrelativosController
 * =========================================================
 * Páginas de mantenimiento de correlativos.
 *
 * - Al ingresar a cada página, incrementa automáticamente el correlativo del año.
 * - Tablas:
 *   - dbo.Correlativo (FESE)
 *   - dbo.Correlativo_Caso (CASO)
 *   Ambas con campos: Id, Numero, Anio
 */
class CorrelativosController extends Controller
{
  private function requireAuth(): void
  {
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }
  }

  public function fese(): void
  {
    $this->requireAuth();

    $data = ['user' => $_SESSION['auth']];

    try {
      // Incrementa automáticamente al entrar
      $data['correlativo'] = Correlativo::nextFese(4);
    } catch (Exception $e) {
      $data['correlativo_error'] = $e->getMessage();
    }

    $this->view('mantenimiento/CorrelativoDeFese', $data);
  }

  public function caso(): void
  {
    $this->requireAuth();

    $data = ['user' => $_SESSION['auth']];

    try {
      // Incrementa automáticamente al entrar
      $data['correlativo'] = Correlativo::nextCaso(4);
    } catch (Exception $e) {
      $data['correlativo_error'] = $e->getMessage();
    }

    $this->view('mantenimiento/CorrelativoDeCaso', $data);
  }
}
