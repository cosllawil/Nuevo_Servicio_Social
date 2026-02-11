<?php

declare(strict_types=1);

/**
 * =========================================================
 * Usuario (Modelo)
 * =========================================================
 * Modelo encargado de interactuar con la tabla Usuario.
 *
 * Actualmente implementa:
 * - findByLogin(): búsqueda de usuario por usr_Login
 *
 * Utiliza:
 * - Database::connect() para obtener conexión SQL Server
 * - sqlsrv_prepare / sqlsrv_execute para consultas parametrizadas
 */
class Usuario
{
  /**
   * Busca un usuario por su login (usr_Login).
   *
   * @param string $login Nombre de usuario
   * @return ?array Retorna array asociativo con datos del usuario
   *                o null si no existe o hay error
   */
  public static function findByLogin(string $login): ?array
  {
    // Obtiene conexión activa
    $conn = Database::connect();

    // Consulta parametrizada (evita inyección SQL)
    $sql = "SELECT TOP 1
              Id, usr_Login, usr_Clave,
              Apellido_Paterno, Apellido_Materno, Nombre,
              Dni, Correo, usr_Rol
            FROM Usuario
            WHERE usr_Login = ?";

    // Prepara la consulta
    $stmt = sqlsrv_prepare($conn, $sql, [$login]);
    if (!$stmt) return null;

    // Ejecuta la consulta
    if (!sqlsrv_execute($stmt)) return null;

    // Obtiene el resultado como arreglo asociativo
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    // Retorna el registro si existe, caso contrario null
    return $row ?: null;
  }
}
