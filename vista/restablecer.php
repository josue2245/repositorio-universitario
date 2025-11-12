<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/modelo/PasswordReset.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/mail.php";
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$svc = new PasswordReset();
$error = '';
$exito = '';
$token = $_GET['token'] ?? '';
$valid = null;

function set_csrf_once($key){
  $t = bin2hex(random_bytes(32));
  $_SESSION[$key] = $t;
  return $t;
}
function check_csrf_once($key,$posted){
  $ok = isset($_SESSION[$key]) && is_string($posted) && hash_equals($_SESSION[$key], (string)$posted);
  unset($_SESSION[$key]);
  return $ok;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $csrf  = $_POST['csrf'] ?? '';
    if (!check_csrf_once('csrf_reset_form', $csrf)) {
        $error = 'Sesión inválida. Inténtalo de nuevo.';
    } else {
        $pass1 = $_POST['password'] ?? '';
        $pass2 = $_POST['password_confirm'] ?? '';

        if (!$token) {
            $error = 'Token inválido.';
        } elseif ($pass1 !== $pass2) {
            $error = 'Las contraseñas no coinciden.';
        } elseif (strlen($pass1) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } else {
            $row = $svc->getByTokenRaw($token);
            if (!$row) {
                $error = 'Enlace inválido.';
            } elseif (!empty($row['used_at'])) {
                $error = 'Este enlace ya fue usado.';
            } elseif (strtotime($row['expires_at']) < time()) {
                $error = 'El enlace ha expirado.';
            } else {
                if ($svc->updatePassword((int)$row['user_id'], $pass1)) {
                    $svc->markUsed((int)$row['id']);
                    $exito = 'Tu contraseña ha sido actualizada. Ahora puedes iniciar sesión.';
                } else {
                    $error = 'No se pudo actualizar la contraseña.';
                }
            }
        }
    }
} else {
    if ($token) {
        $row = $svc->getByTokenRaw($token);
        if (!$row) {
            $error = 'Enlace inválido.';
        } elseif (!empty($row['used_at'])) {
            $error = 'Este enlace ya fue usado.';
        } elseif (strtotime($row['expires_at']) < time()) {
            $error = 'El enlace ha expirado.';
        } else {
            $valid = $row; // válido
        }
    } else {
        $error = 'Falta el token.';
    }
}
$csrfToken = set_csrf_once('csrf_reset_form');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restablecer contraseña</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/repositorio/estilos/recuperar.css" rel="stylesheet">
  <!-- Iconos para el ojito (mismo diseño que login) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="recovery-body">
  <div class="container py-5 pt-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card recovery-card shadow-sm mt-2">
          <div class="card-body p-4">
            <h2 class="h4 mb-3">Restablece tu contraseña</h2>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger" role="alert" aria-live="polite"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if (!empty($exito)): ?>
              <div class="alert alert-success" role="alert" aria-live="polite"><?php echo htmlspecialchars($exito); ?>
                <div class="mt-2"><a class="btn btn-primary btn-sm" href="/repositorio/vista/login.php">Ir a iniciar sesión</a></div>
              </div>
            <?php endif; ?>

            <?php if ($valid && empty($exito)): ?>
            <form method="post" class="mt-3">
              <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
              <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrfToken); ?>">
              <div class="mb-3 password-field">
                <label class="form-label">Nueva contraseña</label>
                <div class="password-input">
                  <input type="password" class="form-control" id="pass1" name="password" required>
                  <button type="button" class="password-toggle" id="togglePass1Btn" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar/Ocultar contraseña">
                    <i id="togglePass1Icon" class="fa-regular fa-eye"></i>
                    <span class="visually-hidden">Mostrar/Ocultar contraseña</span>
                  </button>
                </div>
              </div>
              <div class="mb-3 password-field">
                <label class="form-label">Confirmar contraseña</label>
                <div class="password-input">
                  <input type="password" class="form-control" id="pass2" name="password_confirm" required>
                  <button type="button" class="password-toggle" id="togglePass2Btn" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar/Ocultar contraseña">
                    <i id="togglePass2Icon" class="fa-regular fa-eye"></i>
                    <span class="visually-hidden">Mostrar/Ocultar contraseña</span>
                  </button>
                </div>
              </div>
              <div class="d-flex gap-2 justify-content-end">
                <a href="/repositorio/vista/login.php" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
              </div>
            </form>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    (function(){
      function setupToggle(inputId, btnId, iconId){
        const input = document.getElementById(inputId);
        const btn = document.getElementById(btnId);
        const icon = document.getElementById(iconId);
        if(!input || !btn) return;
        btn.addEventListener('click', ()=>{
          const show = input.type === 'password';
          input.type = show ? 'text' : 'password';
          btn.setAttribute('aria-pressed', show ? 'true' : 'false');
          btn.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
          btn.title = show ? 'Ocultar contraseña' : 'Mostrar contraseña';
          if(icon){
            icon.classList.toggle('fa-eye', !show);
            icon.classList.toggle('fa-eye-slash', show);
            icon.classList.remove('fa-regular','fa-solid');
            icon.classList.add('fa-solid');
          }
        });
      }
      setupToggle('pass1','togglePass1Btn','togglePass1Icon');
      setupToggle('pass2','togglePass2Btn','togglePass2Icon');
    })();
  </script>
</body>
</html>
