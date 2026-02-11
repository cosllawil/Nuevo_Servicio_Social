<?php

declare(strict_types=1);

/**
 * =========================================================
 * Database
 * =========================================================
 * Clase encargada de manejar la conexión a la base de datos
 * SQL Server usando la extensión sqlsrv.
 *
 * - Implementa una conexión estática (singleton simple).
 * - Lee las credenciales desde variables de entorno ($_ENV).
 * - Lanza excepción si la conexión falla.
 */
class Database
{
  /**
   * Conexión estática reutilizable.
   * Se almacena una sola instancia durante el ciclo de ejecución.
   */
  private static $conn = null;

  /**
   * Establece y retorna la conexión a la base de datos.
   *
   * @return resource Conexión SQLSRV activa
   * @throws Exception Si ocurre un error al conectar
   */
  public static function connect()
  {
    // Si ya existe conexión activa, la reutiliza
    if (self::$conn) return self::$conn;

    // Obtiene el servidor desde .env o usa valor por defecto
    $serverName = (string)($_ENV['DB_HOST'] ?? 'localhost\SQLEXPRESS01');

    // Normaliza posibles dobles barras invertidas en .env
    $serverName = str_replace('\\\\', '\\', $serverName);

    /**
     * Configuración de conexión:
     * - Database: nombre de base de datos
     * - UID: usuario
     * - PWD: contraseña
     * - Encrypt: habilita cifrado (1 = sí)
     * - TrustServerCertificate: confía en el certificado
     * - CharacterSet: UTF-8
     * - LoginTimeout: tiempo máximo de conexión
     */
    $connectionInfo = [
      "Database" => (string)($_ENV['DB_NAME'] ?? 'BD_SERVICIO_SOCIAL'),
      "UID" => (string)($_ENV['DB_USER'] ?? 'sa'),
      "PWD" => (string)($_ENV['DB_PASS'] ?? ''),
      "Encrypt" => (int)($_ENV['DB_ENCRYPT'] ?? 1),
      "TrustServerCertificate" => (int)($_ENV['DB_TRUST_CERT'] ?? 1),
      "CharacterSet" => "UTF-8",
      "LoginTimeout" => (int)($_ENV['DB_LOGIN_TIMEOUT'] ?? 5),
    ];

    // Intenta conectar a SQL Server
    $conn = sqlsrv_connect($serverName, $connectionInfo);

    // Si falla la conexión, obtiene el mensaje y lanza excepción
    if (!$conn) {
      $errs = sqlsrv_errors();
      $msg = $errs ? ($errs[0]['message'] ?? 'Error SQLSRV') : 'Error SQLSRV';
      throw new Exception($msg);
    }

    // Guarda la conexión para reutilizarla
    self::$conn = $conn;

    return self::$conn;
  }
}
