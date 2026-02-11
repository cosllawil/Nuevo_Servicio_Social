<?php

declare(strict_types=1);

/**
 * =========================================================
 * MailService
 * =========================================================
 * Servicio de envío de correos (actualmente usado para:
 * - Recuperación / restablecimiento de contraseña)
 *
 * Funciones principales:
 * - log(): registra eventos y errores en archivo + error_log
 * - loadPHPMailer(): carga manual de PHPMailer desde /app/libraries
 * - sendPasswordReset(): envía correo HTML con link de reseteo
 */
class MailService
{
    /**
     * Log interno del servicio de correo.
     * - Crea /storage/logs si no existe
     * - Escribe en mail_error.log
     * - También envía a error_log del servidor
     */
    private static function log(string $msg): void
    {
        $logDir = BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        $file = $logDir . '/mail_error.log';
        @file_put_contents($file, '[' . date('Y-m-d H:i:s') . '] ' . $msg . PHP_EOL, FILE_APPEND);
        error_log('[MAIL] ' . $msg);
    }

    /**
     * Carga manual de PHPMailer (sin composer).
     * Verifica que existan los archivos requeridos:
     * - PHPMailer.php
     * - SMTP.php
     * - Exception.php
     *
     * Si no existen, registra y lanza RuntimeException.
     */
    private static function loadPHPMailer(): void
    {
        $base = APP_PATH . '/libraries/PHPMailer/PHPMailer';
        $req1 = $base . '/PHPMailer.php';
        $req2 = $base . '/SMTP.php';
        $req3 = $base . '/Exception.php';

        if (!is_file($req1) || !is_file($req2) || !is_file($req3)) {
            self::log('PHPMailer no encontrado en: ' . $base);
            throw new RuntimeException('PHPMailer no encontrado');
        }

        require_once $req1;
        require_once $req2;
        require_once $req3;
    }

    /**
     * Envía correo de recuperación de contraseña.
     *
     * @param string $toEmail Email destino
     * @param string $toName  Nombre destino (para personalización)
     * @param string $link    Enlace de reseteo (token)
     * @return bool true si envía OK, false si falla
     *
     * Requiere en .env:
     * - SMTP_HOST
     * - SMTP_USER
     * - SMTP_PASS
     * - SMTP_PORT (opcional, default 465)
     */
    public static function sendPasswordReset(string $toEmail, string $toName, string $link): bool
    {
        self::log('Inicia sendPasswordReset -> ' . $toEmail);

        // Carga PHPMailer antes de instanciarlo
        self::loadPHPMailer();

        // Variables SMTP desde .env
        $host = (string)($_ENV['SMTP_HOST'] ?? '');
        $user = (string)($_ENV['SMTP_USER'] ?? '');
        $pass = (string)($_ENV['SMTP_PASS'] ?? '');
        $port = (int)($_ENV['SMTP_PORT'] ?? 465);

        // Validación mínima de configuración SMTP
        if ($host === '' || $user === '' || $pass === '') {
            self::log('SMTP incompleto en .env (SMTP_HOST/SMTP_USER/SMTP_PASS)');
            return false;
        }

        // Sanitiza valores que se insertarán en HTML
        $nombreSafe = htmlspecialchars($toName !== '' ? $toName : 'Usuario', ENT_QUOTES, 'UTF-8');
        $linkSafe   = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');

        /**
         * Plantilla HTML del correo (inline styles):
         * - Encabezado con gradiente e ícono
         * - Botón con link al reset
         * - Texto informativo y link alternativo
         * - Footer con año actual
         */
        $html = '
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restablecer contraseña</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:30px 0;">
<tr>
<td align="center">
<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.08);">
<tr>
<td style="background:linear-gradient(90deg,#00B0FF,#0077b6);padding:25px;text-align:center;">
<img src="https://upload.wikimedia.org/wikipedia/commons/8/8a/Hospital_icon.svg" width="70" style="display:block;margin:auto;">
<h2 style="color:#ffffff;margin:10px 0 0 0;font-size:18px;">Hospital La Caleta</h2>
</td>
</tr>
<tr>
<td style="padding:30px 35px;">
<h3 style="margin:0 0 15px 0;color:#222;">Restablecer contraseña</h3>
<p style="font-size:14px;color:#333;">
Hola <strong>' . $nombreSafe . '</strong>,
</p>
<p style="font-size:14px;color:#333;">
Recibimos una solicitud para restablecer tu contraseña. Haz clic en el siguiente botón:
</p>
<div style="text-align:center;margin:30px 0;">
  <a href="' . $linkSafe . '"
     style="
     background:linear-gradient(90deg,#00B0FF,#0077b6);
     color:#ffffff;
     padding:15px 24px;
     text-decoration:none;
     border-radius:10px;
     font-size:15px;
     font-weight:bold;
     display:inline-block;
     box-shadow:0 6px 18px rgba(0,0,0,0.18);
     letter-spacing:0.3px;
     ">
     <img src="https://img.icons8.com/ios-filled/50/ffffff/lock-2.png"
          width="16"
          height="16"
          style="vertical-align:-2px;margin-right:6px;border:0;">
     Restablecer Contraseña
  </a>
</div>
<p style="font-size:13px;color:#666;">
Este enlace es válido por <strong>1 hora</strong>.
Si no solicitaste este cambio, puedes ignorar este mensaje.
</p>
<hr style="border:none;border-top:1px solid #eee;margin:25px 0;">
<p style="font-size:12px;color:#888;">
Si el botón no funciona, copia y pega este enlace en tu navegador:
</p>
<p style="font-size:12px;color:#0077b6;word-break:break-all;">
' . $linkSafe . '
</p>
</td>
</tr>
<tr>
<td style="background:#f8fafc;padding:20px;text-align:center;font-size:12px;color:#777;">
© ' . date('Y') . ' Hospital La Caleta<br>
Unidad de Estadística e Informática
</td>
</tr>
</table>
</td>
</tr>
</table>
</body>
</html>';

        /**
         * Envío SMTP con PHPMailer:
         * - SMTPS (ENCRYPTION_SMTPS)
         * - Puerto por defecto 465
         * - SMTPOptions con verify_peer false (útil en entornos con certificados)
         */
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host       = $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $user;
            $mail->Password   = $pass;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $port;

            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ];

            $mail->setFrom($user, 'Hospital La Caleta');
            $mail->addAddress($toEmail);

            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject = 'Recuperación de contraseña';
            $mail->Body    = $html;

            $mail->send();
            self::log('MAIL OK -> ' . $toEmail);
            return true;
        } catch (Throwable $e) {
            self::log('MAIL ERROR: ' . $e->getMessage());
            return false;
        }
    }
}
