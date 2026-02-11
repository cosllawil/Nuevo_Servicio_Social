<?php

declare(strict_types=1);

/**
 * =========================================================
 * AuthController
 * =========================================================
 * Controlador de autenticación:
 * - Vistas de login (completa y fragmento)
 * - Inicio de sesión por POST (/login)
 * - Validación “rápida” que responde 200/400 en texto plano
 * - Logout
 * - Recuperación de contraseña (token por email)
 * - Formulario de reset y guardado de nueva clave
 */
class AuthController extends Controller
{
    /**
     * Muestra una vista “boot” (pantalla inicial / carga).
     */
    public function boot(): void
    {
        View::render('auth/boot');
    }

    /**
     * Renderiza únicamente el fragmento parcial del login (para AJAX / modal).
     * Lee el flash_error y lo elimina de sesión.
     */
    public function loginFragment(): void
    {
        View::partial('auth/login', [
            'error' => $_SESSION['flash_error'] ?? ''
        ]);
        unset($_SESSION['flash_error']);
    }

    public function recuperaFragment(): void
    {
        View::partial('auth/recupera', [
            'error' => $_SESSION['flash_error'] ?? ''
        ]);
        unset($_SESSION['flash_error']);
    }

    /**
     * Renderiza la vista completa del login.
     * Lee el flash_error y lo elimina de sesión.
     */
    public function showLogin(): void
    {
        View::render('auth/login', [
            'error' => $_SESSION['flash_error'] ?? ''
        ]);
        unset($_SESSION['flash_error']);
    }

    // Ruta /login 
    /**
     * Procesa el login tradicional (POST):
     * - Valida que usuario y clave no estén vacíos
     * - Llama a Usuario::validarCredenciales()
     * - Crea la sesión auth con datos básicos del usuario
     * - Redirecciona a home si todo es OK
     */
    public function login(): void
    {
        $usuario = trim((string)($_POST['usr_Login'] ?? ''));
        $clave   = trim((string)($_POST['usr_Clave'] ?? ''));

        if ($usuario === '' || $clave === '') {
            $_SESSION['flash_error'] = 'Ingrese usuario y contraseña';
            $this->redirect('login');
        }

        $u = Usuario::validarCredenciales($usuario, $clave);
        if (!$u) {
            $_SESSION['flash_error'] = 'Los datos son incorrectos';
            $this->redirect('login');
        }

        $rol = (string)($u['usr_Rol'] ?? 'Usuario');
        if ($rol === '') $rol = 'Usuario';

        $_SESSION['auth'] = [
            'Id' => $u['Id'] ?? null,
            'usr_Login' => $u['usr_Login'] ?? $usuario,
            'usr_Rol' => $rol,
            'Nombre' => $u['Nombre'] ?? '',
            'Apellido_Paterno' => $u['Apellido_Paterno'] ?? '',
            'Apellido_Materno' => $u['Apellido_Materno'] ?? '',
            'Dni' => $u['Dni'] ?? '',
            'Correo' => $u['Correo'] ?? '',
        ];

        $this->redirect('home');
    }

    /**
     * Validación que responde en texto plano:
     * - Devuelve 200 si es correcto
     * - Devuelve 400 si falla cualquier validación
     *
     * Nota: También setea $_SESSION['auth'] si valida OK.
     */
    public function validar(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');

        $usuario = trim((string)($_POST['usr_Login'] ?? ''));
        $clave   = trim((string)($_POST['usr_Clave'] ?? ''));

        if ($usuario === '' || $clave === '') {
            echo 400;
            return;
        }

        try {
            $user = Usuario::findByLogin($usuario);
            if (!$user) {
                echo 400;
                return;
            }

            $hash = (string)($user['usr_Clave'] ?? '');

            // soporta hash o texto plano
            $ok = (strpos($hash, '$2y$') === 0 || strpos($hash, '$argon2') === 0)
                ? password_verify($clave, $hash)
                : ($hash === $clave);

            if (!$ok) {
                echo 400;
                return;
            }

            $_SESSION['auth'] = [
                'Id'        => $user['Id'] ?? null,
                'usr_Login' => $user['usr_Login'] ?? '',
                'usr_Rol'   => $user['usr_Rol'] ?? 'Usuario',
                'Nombre'    => $user['Nombre'] ?? '',
                'Apellido_Paterno' => $user['Apellido_Paterno'] ?? '',
                'Apellido_Materno' => $user['Apellido_Materno'] ?? '',
                'Dni'       => $user['Dni'] ?? '',
                'Correo'    => $user['Correo'] ?? '',
            ];

            echo 200;
        } catch (Throwable $e) {
            // log simple
            @file_put_contents(
                BASE_PATH . '/storage/logs/auth_error.log',
                '[' . date('Y-m-d H:i:s') . '] ' . $e->getMessage() . PHP_EOL,
                FILE_APPEND
            );
            echo 400;
        }
    }

    /**
     * Cierra sesión:
     * - Limpia $_SESSION
     * - Elimina cookie de sesión si aplica
     * - session_destroy()
     * - Redirecciona a la raíz del proyecto
     */
    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        header('Location: ' . rtrim(BASE_URL, '/') . '/');
        exit;
    }


    /**
     * Recuperación de contraseña (por DNI + Correo):
     * - Valida existencia de usuario por Dni y Correo
     * - Crea tabla PasswordResets si no existe
     * - Genera token (64 hex) con expiración 1 hora
     * - Inserta token asociado al usuario
     * - Genera link /auth/reset?token=...
     * - Envía correo usando MailService::sendPasswordReset()
     * - Responde 200 si se envió, 0 si falla
     */
    public function recuperar(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');

        $dni    = trim((string)($_POST['Dni'] ?? ''));
        $correo = trim((string)($_POST['Correo'] ?? ''));

        if ($dni === '' || $correo === '') {
            echo 0;
            return;
        }

        try {
            $conn = Database::connect();

            $sql = "SELECT TOP 1 Id, Nombre, Apellido_Paterno, Apellido_Materno, Correo
                FROM Usuario
                WHERE Dni = ? AND Correo = ?";

            $stmt = sqlsrv_prepare($conn, $sql, [$dni, $correo]);
            if (!$stmt || !sqlsrv_execute($stmt)) {
                echo 0;
                return;
            }

            $u = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            if (!$u) {
                echo 0;
                return;
            }

            // Crear tabla tokens si no existe
            $create = "
        IF OBJECT_ID('dbo.PasswordResets', 'U') IS NULL
        BEGIN
          CREATE TABLE dbo.PasswordResets (
            id INT IDENTITY(1,1) PRIMARY KEY,
            user_id INT NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at DATETIME NOT NULL DEFAULT GETDATE()
          );
          CREATE INDEX IX_PasswordResets_token ON dbo.PasswordResets(token);
        END";
            @sqlsrv_query($conn, $create);

            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600);

            $ins = "INSERT INTO PasswordResets (user_id, token, expires_at) VALUES (?, ?, ?)";
            $stmt2 = sqlsrv_prepare($conn, $ins, [(int)$u['Id'], $token, $expires]);
            if (!$stmt2 || !sqlsrv_execute($stmt2)) {
                echo 0;
                return;
            }

            $appUrl = rtrim((string)($_ENV['APP_URL'] ?? ''), '/');
            if ($appUrl === '') {
                $appUrl = rtrim((string)PUBLIC_URL, '/'); // fallback
            }

            $link = $appUrl . '/auth/reset?token=' . $token;

            $nombre = trim((string)($u['Nombre'] ?? '') . ' ' . (string)($u['Apellido_Paterno'] ?? '') . ' ' . (string)($u['Apellido_Materno'] ?? ''));
            $ok = MailService::sendPasswordReset($correo, $nombre, $link);

            echo $ok ? 200 : 0;
        } catch (Throwable $e) {
            echo 0;
        }
    }

    /**
     * Muestra el formulario para resetear contraseña (vista auth/reset).
     */
    public function resetForm(): void
    {
        $this->view('auth/reset');
    }

    /**
     * Guarda la nueva contraseña desde el formulario de reset:
     * - Valida token y clave
     * - Verifica token vigente en PasswordResets (expires_at > GETDATE())
     * - Hashea la clave (bcrypt) y actualiza Usuario.usr_Clave
     * - Borra el token usado
     * - Muestra vista OK o Error según corresponda
     */
    public function resetGuardar(): void
    {
        $token = trim($_POST['token'] ?? '');
        $clave = trim($_POST['clave'] ?? '');

        if ($token === '' || $clave === '') {
            $this->view('auth/reset_error', ['msg' => 'Token o contraseña inválidos']);
            return;
        }

        try {
            $conn = Database::connect();

            $sql = "SELECT TOP 1 user_id
            FROM PasswordResets
            WHERE token = ? AND expires_at > GETDATE()";

            $stmt = sqlsrv_prepare($conn, $sql, [$token]);
            if (!$stmt || !sqlsrv_execute($stmt)) {
                $this->view('auth/reset_error', ['msg' => 'Token inválido']);
                return;
            }

            $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            if (!$row) {
                $this->view('auth/reset_error', ['msg' => 'Token vencido o inválido']);
                return;
            }

            $hash = password_hash($clave, PASSWORD_BCRYPT);

            $up = "UPDATE Usuario SET usr_Clave = ? WHERE Id = ?";
            $stmt2 = sqlsrv_prepare($conn, $up, [$hash, (int)$row['user_id']]);
            if (!$stmt2 || !sqlsrv_execute($stmt2)) {
                $this->view('auth/reset_error', ['msg' => 'No se pudo actualizar la contraseña']);
                return;
            }

            $del = "DELETE FROM PasswordResets WHERE token = ?";
            $stmt3 = sqlsrv_prepare($conn, $del, [$token]);
            if ($stmt3) sqlsrv_execute($stmt3);

            $this->view('auth/reset_ok');
        } catch (Throwable $e) {
            $this->view('auth/reset_error', ['msg' => $e->getMessage()]);
        }
    }
}
