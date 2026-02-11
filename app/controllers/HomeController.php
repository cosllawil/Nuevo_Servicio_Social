<?php

declare(strict_types=1);

/**
 * =========================================================
 * HomeController
 * =========================================================
 * Controlador del módulo Home:
 * - Verifica que el usuario esté autenticado
 * - Si no hay sesión, redirige a la ruta base
 * - Si existe sesión, renderiza la vista home/index
 */
class HomeController extends Controller
{
  /**
   * Método principal del Home:
   * - Protege el acceso validando $_SESSION['auth']
   * - Envía los datos del usuario autenticado a la vista
   */
  public function index(): void
  {
    // Validación de sesión activa
    if (empty($_SESSION['auth'])) {
      $this->redirect('');
    }

    $conn = Database::connect();

    // =====================================================
    // Verificar correo del usuario logeado (modal obligatorio)
    // =====================================================
    $uid = (int)($_SESSION['auth']['Id'] ?? 0);
    $correoSession = (string)($_SESSION['auth']['Correo'] ?? '');

    $correoDb = '';
    if ($uid > 0) {
      $stmtMail = sqlsrv_prepare(
        $conn,
        "SELECT TOP 1 ISNULL(LTRIM(RTRIM(Correo)), '') AS Correo FROM dbo.Usuario WHERE Id = ?",
        [$uid]
      );
      if ($stmtMail && sqlsrv_execute($stmtMail)) {
        $rowMail = sqlsrv_fetch_array($stmtMail, SQLSRV_FETCH_ASSOC);
        $correoDb = (string)($rowMail['Correo'] ?? '');
      }
    }

    // Preferir valor real de BD; si falla, usar el de sesión
    $correoActual = trim($correoDb !== '' ? $correoDb : $correoSession);
    $needsEmail = ($correoActual === '');

    // =====================================================
    // Helpers SQLSRV (sin modelos, directo desde controller)
    // =====================================================
    $fetchScalar = function (string $sql, array $params = []) use ($conn) {
      $stmt = sqlsrv_prepare($conn, $sql, $params);
      if (!$stmt) return 0;
      if (!sqlsrv_execute($stmt)) return 0;
      $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
      return $row ? ($row[0] ?? 0) : 0;
    };

    $fetchAll = function (string $sql, array $params = []) use ($conn): array {
      $stmt = sqlsrv_prepare($conn, $sql, $params);
      if (!$stmt) return [];
      if (!sqlsrv_execute($stmt)) return [];
      $rows = [];
      while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $rows[] = $r;
      }
      return $rows;
    };

    // =====================================================
    // Rangos de fecha (mes actual)
    // =====================================================
    $monthStart = (new DateTime('first day of this month 00:00:00'))->format('Y-m-d');
    $nextMonth  = (new DateTime('first day of next month 00:00:00'))->format('Y-m-d');


    // =====================================================
    // Filtros (Fichas por usuario: mes/año seleccionable)
    // =====================================================
    $selMonth = (int)($_GET['m'] ?? (int)date('n'));
    $selYear  = (int)($_GET['y'] ?? (int)date('Y'));
    if ($selMonth < 1 || $selMonth > 12) $selMonth = (int)date('n');
    if ($selYear < 2000 || $selYear > 2100) $selYear = (int)date('Y');

    $fStartDt = DateTime::createFromFormat('Y-n-j H:i:s', $selYear . '-' . $selMonth . '-1 00:00:00') ?: new DateTime('first day of this month 00:00:00');
    $fEndDt   = (clone $fStartDt)->modify('+1 month');

    $fMonthStart = $fStartDt->format('Y-m-d');
    $fNextMonth  = $fEndDt->format('Y-m-d');

    // Mes anterior (para comparación)
    $pStartDt = (clone $fStartDt)->modify('-1 month');
    $pEndDt   = (clone $fStartDt);

    $pMonthStart = $pStartDt->format('Y-m-d');
    $pNextMonth  = $pEndDt->format('Y-m-d');


    // =====================================================
    // KPIs (Mes actual)
    // =====================================================
    $kpiCasosMes = (int)$fetchScalar(
      "SELECT COUNT(1) FROM dbo.Caso_Social WHERE Fecha_Ingreso_Caso >= ? AND Fecha_Ingreso_Caso < ?",
      [$monthStart, $nextMonth]
    );

    $kpiSeguimientosMes = (int)$fetchScalar(
      "SELECT COUNT(1) FROM dbo.Seguimiento_Social WHERE Fecha_Registro >= ? AND Fecha_Registro < ?",
      [$monthStart, $nextMonth]
    );

    $kpiFichasMes = (int)$fetchScalar(
      "SELECT COUNT(1) FROM dbo.Ficha_Evaluacion_Socioeconomica WHERE Fecha_Registro >= ? AND Fecha_Registro < ?",
      [$monthStart, $nextMonth]
    );

    // Altas del mes (asume Fecha_Alta es date; si aún es varchar, cámbiala a date)
    $kpiAltasMes = (int)$fetchScalar(
      "SELECT COUNT(1) FROM dbo.Caso_Social WHERE Fecha_Alta IS NOT NULL AND Fecha_Alta >= ? AND Fecha_Alta < ?",
      [$monthStart, $nextMonth]
    );

    // =====================================================
    // Serie Casos por mes (últimos 12 meses)
    // =====================================================
    $seriesStart = (new DateTime('first day of this month 00:00:00'))
      ->modify('-11 months')
      ->format('Y-m-d');

    $rawSeries = $fetchAll(
      "SELECT CONVERT(char(7), Fecha_Ingreso_Caso, 120) AS mes, COUNT(1) AS total
       FROM dbo.Caso_Social
       WHERE Fecha_Ingreso_Caso >= ?
       GROUP BY CONVERT(char(7), Fecha_Ingreso_Caso, 120)
       ORDER BY mes",
      [$seriesStart]
    );

    $map = [];
    foreach ($rawSeries as $r) {
      $m = (string)($r['mes'] ?? '');
      $map[$m] = (int)($r['total'] ?? 0);
    }

    $labels = [];
    $data   = [];
    $cursor = new DateTime('first day of this month 00:00:00');
    $cursor->modify('-11 months');
    for ($i = 0; $i < 12; $i++) {
      $key = $cursor->format('Y-m');
      $labels[] = $key;
      $data[]   = (int)($map[$key] ?? 0);
      $cursor->modify('+1 month');
    }

    // =====================================================
    // Top 5 Servicios
    // =====================================================
    $topServicios = $fetchAll(
      "SELECT TOP 5 ISNULL(NULLIF(LTRIM(RTRIM(Servicio_Caso)), ''), 'Sin servicio') AS servicio,
              COUNT(1) AS total
       FROM dbo.Caso_Social
       GROUP BY ISNULL(NULLIF(LTRIM(RTRIM(Servicio_Caso)), ''), 'Sin servicio')
       ORDER BY total DESC"
    );

    // =====================================================
    // Últimos casos + pendientes
    // =====================================================
    $recentCasos = $fetchAll(
      "SELECT TOP 8
          Id,
          Nro_Correlativo_Caso,
          Datos_Paciente_Caso,
          Servicio_Caso,
          Fecha_Ingreso_Caso
       FROM dbo.Caso_Social
       ORDER BY Fecha_Ingreso_Caso DESC, Id DESC"
    );

    $pendientes = $fetchAll(
      "SELECT TOP 6
          Id,
          Nro_Correlativo_Caso,
          Datos_Paciente_Caso,
          Servicio_Caso,
          Fecha_Ingreso_Caso
       FROM dbo.Caso_Social
       WHERE Fecha_Alta IS NULL
       ORDER BY Fecha_Ingreso_Caso DESC, Id DESC"
    );

    

    // =====================================================
    // Fichas digitadas por usuario (Mes seleccionado)
    // - Mes/año por GET: ?m=2&y=2026
    // - Comparación vs mes anterior
    // =====================================================
    $fichasTotalMesSel = (int)$fetchScalar(
      "SELECT COUNT(1) FROM dbo.Ficha_Evaluacion_Socioeconomica WHERE Fecha_Registro >= ? AND Fecha_Registro < ?",
      [$fMonthStart, $fNextMonth]
    );

    $fichasTotalMesPrev = (int)$fetchScalar(
      "SELECT COUNT(1) FROM dbo.Ficha_Evaluacion_Socioeconomica WHERE Fecha_Registro >= ? AND Fecha_Registro < ?",
      [$pMonthStart, $pNextMonth]
    );

    $fichasPorUsuarioMes = $fetchAll(
      "SELECT TOP 50
          ISNULL(NULLIF(LTRIM(RTRIM(Usuario)), ''), 'SIN USUARIO') AS usuario,
          COUNT(1) AS total
       FROM dbo.Ficha_Evaluacion_Socioeconomica
       WHERE Fecha_Registro >= ? AND Fecha_Registro < ?
       GROUP BY ISNULL(NULLIF(LTRIM(RTRIM(Usuario)), ''), 'SIN USUARIO')
       ORDER BY total DESC",
      [$fMonthStart, $fNextMonth]
    );

    $topUsuario = '';
    $topUsuarioTotal = 0;
    if ($fichasPorUsuarioMes) {
      $topUsuario = (string)($fichasPorUsuarioMes[0]['usuario'] ?? '');
      $topUsuarioTotal = (int)($fichasPorUsuarioMes[0]['total'] ?? 0);
    }

    $fichasVarPct = 0;
    if ($fichasTotalMesPrev > 0) {
      $fichasVarPct = (int)round((($fichasTotalMesSel - $fichasTotalMesPrev) / $fichasTotalMesPrev) * 100);
    } else {
      $fichasVarPct = $fichasTotalMesSel > 0 ? 100 : 0;
    }



// =====================================================
// Variables de presentación (MVC: la vista solo imprime)
// =====================================================
$meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$mesActual = $meses[(int)date('n') - 1] . ' ' . date('Y');

$nombre = trim((string)($_SESSION['auth']['Nombre'] ?? ''));
$apPat  = trim((string)($_SESSION['auth']['Apellido_Paterno'] ?? ''));
$fullName = trim($nombre . ' ' . $apPat);
if ($fullName === '') $fullName = (string)($_SESSION['auth']['usr_Login'] ?? '');

$nombreApellidoPaterno = function(string $raw): string {
  $raw = trim(preg_replace('/\s+/', ' ', $raw));
  if ($raw === '') return 'SIN USUARIO';
  $parts = explode(' ', $raw);
  if (count($parts) >= 3) return $parts[0] . ' ' . $parts[count($parts) - 2];
  if (count($parts) === 2) return $parts[0] . ' ' . $parts[1];
  return $parts[0];
};

$uLabels = [];
$uValues = [];
$fichasPorUsuarioMesShort = [];
if ($fichasPorUsuarioMes) {
  foreach ($fichasPorUsuarioMes as $r) {
    $rawU = (string)($r['usuario'] ?? $r['Usuario'] ?? '');
    $shortU = $nombreApellidoPaterno($rawU);
    $totalU = (int)($r['total'] ?? $r['Total'] ?? 0);
    $uLabels[] = $shortU;
    $uValues[] = $totalU;
    $fichasPorUsuarioMesShort[] = [
      'usuario' => $rawU,
      'usuario_short' => $shortU,
      'total' => $totalU,
    ];
  }
}
// Carga la vista principal del home con datos del usuario
    $this->view('home/index', [
      'user' => $_SESSION['auth'],
      'needsEmail' => $needsEmail,
      'correoActual' => $correoActual,
      'kpis' => [
        'casos_mes' => $kpiCasosMes,
        'seguimientos_mes' => $kpiSeguimientosMes,
        'fichas_mes' => $kpiFichasMes,
        'altas_mes' => $kpiAltasMes,
      ],
      'chart' => [
        'labels' => $labels,
        'data' => $data,
      ],
      'topServicios' => $topServicios,
      'recentCasos' => $recentCasos,
      'pendientes' => $pendientes,
      'fichasPorUsuarioMes' => $fichasPorUsuarioMes,
      'fichasMesSelTotal' => $fichasTotalMesSel,
      'fichasMesPrevTotal' => $fichasTotalMesPrev,
      'fichasVarPct' => $fichasVarPct,
      'fichasSelMonth' => $selMonth,
      'fichasSelYear' => $selYear,
      'topUsuario' => $topUsuario,
      'topUsuarioTotal' => $topUsuarioTotal,
      'mesActual' => $mesActual,
      'fullName' => $fullName,
      'uLabels' => $uLabels,
      'uValues' => $uValues,
      'fichasPorUsuarioMesShort' => $fichasPorUsuarioMesShort,

    ]);
  }

  /**
   * AJAX: Guarda el correo del usuario logeado.
   * - POST: Correo
   * - Actualiza dbo.Usuario.Correo
   * - Refresca $_SESSION['auth']['Correo']
   */
  public function guardarCorreo(): void
  {
    if (empty($_SESSION['auth'])) {
      http_response_code(401);
      header('Content-Type: application/json; charset=utf-8');
      echo json_encode(['ok' => false, 'msg' => 'No autenticado']);
      return;
    }

    $correo = trim((string)($_POST['Correo'] ?? ''));
    if ($correo === '') {
      http_response_code(400);
      header('Content-Type: application/json; charset=utf-8');
      echo json_encode(['ok' => false, 'msg' => 'Correo vacío']);
      return;
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
      http_response_code(400);
      header('Content-Type: application/json; charset=utf-8');
      echo json_encode(['ok' => false, 'msg' => 'Correo inválido']);
      return;
    }

    $uid = (int)($_SESSION['auth']['Id'] ?? 0);
    if ($uid <= 0) {
      http_response_code(400);
      header('Content-Type: application/json; charset=utf-8');
      echo json_encode(['ok' => false, 'msg' => 'Usuario inválido']);
      return;
    }

    $conn = Database::connect();
    $stmt = sqlsrv_prepare(
      $conn,
      "UPDATE dbo.Usuario SET Correo = ? WHERE Id = ?",
      [$correo, $uid]
    );

    if (!$stmt || !sqlsrv_execute($stmt)) {
      http_response_code(500);
      header('Content-Type: application/json; charset=utf-8');
      echo json_encode(['ok' => false, 'msg' => 'No se pudo guardar']);
      return;
    }

    // Refresca sesión para que no vuelva a aparecer el modal
    $_SESSION['auth']['Correo'] = $correo;

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true]);
  }
}
