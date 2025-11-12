<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/modelo/PasswordReset.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/mail.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ControladorRecuperar {
    private PasswordReset $svc;

    public function __construct() {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $this->svc = new PasswordReset();
    }

    private function sendMail(string $to, string $name, string $link, int $ttlMin): bool {
        try {
            // Autoload Composer
            if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/repositorio/vendor/autoload.php')) {
                require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/vendor/autoload.php';
            }
            if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
                return false;
            }
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = SMTP_SECURE; // 'tls' o 'ssl'
            $mail->Port = SMTP_PORT;

            $mail->CharSet = 'UTF-8';
            $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
            $mail->addAddress($to, $name ?: $to);
            $mail->isHTML(true);
            $mail->Subject = 'Restablece tu contraseña';

            // Incrustar imágenes para el encabezado (logo izq y logo der)
            $logoLeftBlock = '';
            $logoRightBlock = '';
            $leftLogoPath = $_SERVER['DOCUMENT_ROOT'] . '/repositorio/img/correo/demonio.png';
            $rightLogoPath = $_SERVER['DOCUMENT_ROOT'] . '/repositorio/img/correo/demonio3.png';
            if (is_file($leftLogoPath)) {
                $mail->addEmbeddedImage($leftLogoPath, 'logoLeftCID', 'demonio.png');
                // Forzar tamaño consistente para no romper la fila
                $logoLeftBlock = '<img src="cid:logoLeftCID" alt="Repositorio de Tesis" width="40" height="40" style="display:block; width:40px; height:40px;">';
            }
            if (is_file($rightLogoPath)) {
                $mail->addEmbeddedImage($rightLogoPath, 'logoRightCID', 'demonio3.png');
                // Forzar tamaño consistente y evitar que empuje a otra línea
                $logoRightBlock = '<img src="cid:logoRightCID" alt="Logo" width="40" height="40" style="display:block; width:40px; height:40px;">';
            }

            $safeName = htmlspecialchars($name ?: 'usuario');
            $safeLink = htmlspecialchars($link);

            // Encabezado con layout en tres columnas (logo izq | textos centrados | logo der)
            $mail->Body =
              '<div style="font-family:Segoe UI,Arial,sans-serif;background:#f5f7fb;padding:24px;">'
            . '  <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="600" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.08);">'
            . '    <tr>'
            . '      <td style="padding:14px 18px;background:linear-gradient(45deg,#667eea,#764ba2);color:#fff;">'
            . '        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="table-layout:fixed;">'
            . '          <tr style="vertical-align:middle;">'
            . '            <td width="56" valign="middle" style="padding-right:12px;">' . $logoLeftBlock . '</td>'
            . '            <td valign="middle" width="100%" style="text-align:center;color:#fff;">'
            . '              <div style="font-size:18px;font-weight:700;line-height:1;">Repositorio de Tesis</div>'
            . '              <div style="font-size:12px;opacity:.9;margin-top:2px;">Recuperación de contraseña</div>'
            . '            </td>'
            . '            <td width="56" valign="middle" align="right" style="padding-left:12px;">' . $logoRightBlock . '</td>'
            . '          </tr>'
            . '        </table>'
            . '      </td>'
            . '    </tr>'
            . '    <tr>'
            . '      <td style="padding:24px; color:#1f2937;">'
            . '        <p style="margin:0 0 12px 0;">Hola ' . $safeName . ',</p>'
            . '        <p style="margin:0 0 16px 0;">Recibimos una solicitud para restablecer tu contraseña. Haz clic en el botón para continuar.</p>'
            . '        <p style="margin:0 0 16px 0; font-size:13px; color:#6b7280;">Este enlace vence en <strong>' . (int)$ttlMin . ' minutos</strong> por tu seguridad.</p>'
            . '        <p style="margin:20px 0;">'
            . '          <a href="' . $safeLink . '" style="display:inline-block;background:#667eea;color:#fff;text-decoration:none;padding:12px 18px;border-radius:10px;font-weight:600;">Restablecer contraseña</a>'
            . '        </p>'
            . '        <p style="margin:0 0 12px 0; font-size:13px; color:#6b7280;">Si el botón no funciona, copia y pega este enlace en tu navegador:</p>'
            . '        <p style="word-break:break-all;font-size:12px;color:#374151;">' . $safeLink . '</p>'
            . '        <p style="margin:16px 0 0 0; font-size:12px; color:#6b7280;">Si no solicitaste este cambio, puedes ignorar este mensaje.</p>'
            . '      </td>'
            . '    </tr>'
            . '    <tr>'
            . '      <td style="padding:14px 20px; background:#f9fafb; color:#6b7280; font-size:12px;">© ' . date('Y') . ' Repositorio de Tesis</td>'
            . '    </tr>'
            . '  </table>'
            . '</div>';

            $mail->AltBody = "Hola $safeName,\n\nVisita este enlace para restablecer tu contraseña (vence en $ttlMin minutos):\n$link\n\nSi no solicitaste este cambio, ignora este correo.";
            return $mail->send();
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function setCsrf(string $key): string {
        $token = bin2hex(random_bytes(32));
        $_SESSION[$key] = $token;
        return $token;
    }

    private function checkCsrf(string $key, ?string $posted): bool {
        $valid = isset($_SESSION[$key]) && is_string($posted) && hash_equals($_SESSION[$key], $posted);
        unset($_SESSION[$key]); // un solo uso
        return $valid;
    }

    public function mostrarFormulario(string $error = '', string $exito = ''): void {
        $error = $error; $exito = $exito;
        $csrfToken = $this->setCsrf('csrf_recover_search');
        include $_SERVER['DOCUMENT_ROOT'] . "/repositorio/vista/recuperar.php";
    }

    private function mostrarConfirmacion(array $user, string $error = '', string $exito = ''): void {
        $usuario = $user; $error = $error; $exito = $exito;
        $csrfToken = $this->setCsrf('csrf_recover_confirm');
        include $_SERVER['DOCUMENT_ROOT'] . "/repositorio/vista/recuperar_confirmar.php";
    }

    // Paso 1: recibe correo, busca usuario. Si existe, va a confirmación.
    public function procesarSolicitud(): void {
        $csrf = $_POST['csrf'] ?? null;
        if (!$this->checkCsrf('csrf_recover_search', $csrf)) {
            $this->mostrarFormulario('Sesión inválida. Intenta de nuevo.');
            return;
        }
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->mostrarFormulario('Ingresa un correo válido.');
            return;
        }
        $user = $this->svc->findUserByEmail($email);
        if (!$user) {
            $this->mostrarFormulario('No encontramos una cuenta con ese correo.');
            return;
        }
        // Mostrar pantalla tipo "como en la imagen"
        $this->mostrarConfirmacion($user);
    }

    // Paso 2: desde la pantalla de confirmación
    public function procesarConfirmacion(): void {
        $csrf = $_POST['csrf'] ?? null;
        if (!$this->checkCsrf('csrf_recover_confirm', $csrf)) {
            $this->mostrarFormulario('Sesión inválida. Intenta de nuevo.');
            return;
        }
        $opcion = $_POST['opcion'] ?? 'enviar';
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->mostrarFormulario('Solicitud inválida.');
            return;
        }
        $user = $this->svc->findUserByEmail($email);
        if (!$user) {
            $this->mostrarFormulario('La cuenta ya no existe.');
            return;
        }

        if ($opcion === 'login') {
            header('Location: /repositorio/vista/login.php?correo=' . urlencode($email));
            exit;
        }
        // opcion === 'enviar'
        $ttlMin = (int)_env('RESET_TTL_MINUTES', 60);
        try {
            list($id, $tokenRaw) = $this->svc->createResetToken((int)$user['id_usuario'], $user['correo'], $ttlMin);
        } catch (\Throwable $e) {
            $this->mostrarConfirmacion($user, 'No se pudo generar el enlace. Intenta nuevamente en unos segundos.', '');
            return;
        }
        $link = rtrim(APP_URL, '/') . '/repositorio/vista/restablecer.php?token=' . urlencode($tokenRaw);

        $enviado = $this->sendMail($user['correo'], $user['nombre'] ?? '', $link, $ttlMin);

        $mensajeExito = $enviado
            ? 'Te enviamos un enlace de recuperación al correo registrado.'
            : 'No pudimos enviar el correo. Verifica la configuración SMTP.';

        if (MAIL_DEV_MODE) {
            $mensajeExito .= ' (Desarrollo) Enlace: ' . $link;
        }
        $this->mostrarConfirmacion($user, '', $mensajeExito);
    }
}

// Enrutador básico si se llama directamente
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';
$ctrl = new ControladorRecuperar();
if ($method === 'POST') {
    if ($action === 'confirm') {
        $ctrl->procesarConfirmacion();
    } else {
        $ctrl->procesarSolicitud();
    }
} else {
    $ctrl->mostrarFormulario();
}
