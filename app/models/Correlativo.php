<?php

declare(strict_types=1);

class Correlativo
{
    /**
     * Genera/incrementa correlativo anual en una tabla dada (Id, Numero, Anio).
     * - Si existe fila del año actual: incrementa (TOP 1 por Id desc).
     * - Si no existe: inserta Numero=1, Anio=año actual.
     *
     * Retorna: ['anio'=>YYYY, 'numero'=>N, 'codigo'=>'TIPO-YYYY-000N']
     */
    public static function nextInTable(string $table, string $tipo = 'CASO', int $pad = 4): array
    {
        date_default_timezone_set('America/Lima');
        $anio = (int)date('Y');

        $conn = Database::connect();

        // Seguridad: solo tablas esperadas (evita inyección por nombre de tabla)
        $allowed = ['Correlativo', 'Correlativo_Caso'];
        if (!in_array($table, $allowed, true)) {
            throw new Exception('Tabla de correlativo no permitida.');
        }

        // Reintentos por concurrencia
        for ($i = 0; $i < 3; $i++) {
            if (!sqlsrv_begin_transaction($conn)) {
                throw new Exception('No se pudo iniciar transacción: ' . print_r(sqlsrv_errors(), true));
            }

            // 1) Intentar incrementar fila del año actual (TOP 1 por Id DESC)
            $sqlUpdate = "
        ;WITH cte AS (
          SELECT TOP (1) *
          FROM dbo.{$table} WITH (UPDLOCK, HOLDLOCK)
          WHERE Anio = ?
          ORDER BY Id DESC
        )
        UPDATE cte
        SET Numero = Numero + 1
        OUTPUT INSERTED.Numero
      ";

            $stmt = sqlsrv_query($conn, $sqlUpdate, [$anio]);

            if ($stmt === false) {
                sqlsrv_rollback($conn);
                throw new Exception('Error UPDATE correlativo: ' . print_r(sqlsrv_errors(), true));
            }

            $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            sqlsrv_free_stmt($stmt);

            if ($row && isset($row['Numero'])) {
                if (!sqlsrv_commit($conn)) {
                    sqlsrv_rollback($conn);
                    throw new Exception('Error COMMIT correlativo: ' . print_r(sqlsrv_errors(), true));
                }

                $numero = (int)$row['Numero'];

                return [
                    'anio'   => $anio,
                    'numero' => $numero,
                    'codigo' => strtoupper($tipo) . '-' . $anio . '-' . str_pad((string)$numero, $pad, '0', STR_PAD_LEFT),
                ];
            }

            // 2) No existe fila del año -> insertar con 1
            $sqlInsert = "INSERT INTO dbo.{$table} (Numero, Anio) VALUES (?, ?)";
            $ok = sqlsrv_query($conn, $sqlInsert, [1, $anio]);

            if ($ok === false) {
                // otro proceso pudo insertar al mismo tiempo -> reintenta
                sqlsrv_rollback($conn);
                continue;
            }

            if (!sqlsrv_commit($conn)) {
                sqlsrv_rollback($conn);
                throw new Exception('Error COMMIT correlativo (insert): ' . print_r(sqlsrv_errors(), true));
            }

            return [
                'anio'   => $anio,
                'numero' => 1,
                'codigo' => strtoupper($tipo) . '-' . $anio . '-' . str_pad('1', $pad, '0', STR_PAD_LEFT),
            ];
        }

        throw new Exception('No se pudo generar correlativo (reintentos agotados).');
    }

    public static function nextFese(int $pad = 4): array
    {
        return self::nextInTable('Correlativo', 'FSE', $pad);
    }

    public static function nextCaso(int $pad = 4): array
    {
        return self::nextInTable('Correlativo_Caso', 'CASO', $pad);
    }
}
