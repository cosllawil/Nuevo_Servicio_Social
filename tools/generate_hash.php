<?php

declare(strict_types=1);

/**
 * =========================================================
 * SCRIPT CLI - GENERAR HASH DE CONTRASEÑA
 * =========================================================
 * Uso desde consola:
 *
 *   php tools/generate_hash.php "TuClaveSuperSegura"
 *
 * Función:
 * - Recibe la contraseña como argumento (argv[1])
 * - Genera un hash usando password_hash()
 * - Muestra el hash por pantalla
 */

// Obtiene el argumento pasado por línea de comandos
$pass = $argv[1] ?? '';

// Si no se pasó contraseña, muestra mensaje de uso y termina
if ($pass === '') {
  fwrite(STDERR, "Uso: php tools/generate_hash.php \"TuClaveSuperSegura\"\n");
  exit(1);
}

// Genera el hash usando el algoritmo por defecto (PASSWORD_DEFAULT)
// y lo imprime en consola
echo password_hash($pass, PASSWORD_DEFAULT) . PHP_EOL;
