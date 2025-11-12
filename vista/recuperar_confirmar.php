<?php
// Vista de confirmación (paso 2): similar a tu imagen. Variables: $usuario (array: id_usuario, nombre, correo), $error, $exito.
$correo = $usuario['correo'] ?? '';
$nombre = $usuario['nombre'] ?? 'Usuario';

// Enmascara el correo mostrando solo el final de la parte local (p.ej. brayanalexander756@gmail.com => ******nder756@gmail.com)
function maskEmail($email) {
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return $email;
  [$local, $domain] = explode('@', $email, 2);
  $len = strlen($local);
  $visible = ($len <= 7) ? $local : substr($local, -7);
  return '******' . $visible . '@' . $domain; // prefijo con asteriscos
}
$correoMasc = maskEmail($correo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restablece tu contraseña</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/repositorio/estilos/recuperar.css" rel="stylesheet">
  <style>
    /* Complementos mínimos si hiciera falta */
  </style>
</head>
<body class="recovery-body">
  <div class="container py-4 pt-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-7">
        <div class="card recovery-card shadow-sm mt-3">
          <div class="card-body p-3">
            <h2 class="h4 mb-0">Restablece tu contraseña</h2>
            <hr class="my-2">
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger" role="alert" aria-live="polite"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if (!empty($exito)): ?>
              <div class="alert alert-success" role="alert" aria-live="polite"><?php echo htmlspecialchars($exito); ?></div>
            <?php endif; ?>

            <form method="post" action="/repositorio/controlador/controladorRecuperar.php?action=confirm" class="mt-1">
              <input type="hidden" name="email" value="<?php echo htmlspecialchars($correo); ?>">
              <input type="hidden" name="csrf" value="<?php echo isset($csrfToken) ? htmlspecialchars($csrfToken) : '';?>">

              <!-- Pregunta a ancho completo, antes del grid -->
              <p class="mb-4">¿Cómo quieres que te enviemos el enlace para restablecer la contraseña?</p>

              <div class="row gx-5 gy-3 align-items-start">
                <div class="col-12 col-md-7 mt-2 mt-md-0">
                  <!-- ...existing code... -->
                  <div class="form-check mt-1 mb-2">
                    <input class="form-check-input" type="radio" name="opcion" id="optEnviar" value="enviar" checked>
                    <label class="form-check-label" for="optEnviar">
                      Enviar código por correo<br>
                      <span class="text-muted small"><?php echo htmlspecialchars($correoMasc); ?></span>
                    </label>
                  </div>

                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="opcion" id="optLogin" value="login">
                    <label class="form-check-label" for="optLogin">
                      Ingresar contraseña para iniciar sesión
                    </label>
                  </div>
                </div>

                <div class="col-12 col-md-5 ps-md-5">
                  <!-- Avatar centrado; nombre/subtítulo centrados bajo la burbuja -->
                  <div class="d-flex flex-column align-items-center gap-2 mt-1">
                    <div class="avatar" aria-hidden="true"><?php echo strtoupper(substr($nombre,0,1)); ?></div>
                    <div class="text-center">
                      <div class="fw-semibold"><?php echo htmlspecialchars($nombre); ?></div>
                      <div class="text-muted small">Usuario del repositorio</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="border-top mt-3 pt-3 d-flex justify-content-between align-items-center">
                <a href="/repositorio/vista/recuperar.php" class="link-secondary">¿Ya no tienes acceso?</a>
                <div class="d-flex gap-2">
                  <a href="/repositorio/vista/recuperar.php" class="btn btn-outline-secondary">¿No eres tú?</a>
                  <button type="submit" class="btn btn-primary">Continuar</button>
                </div>
              </div>
            </form>

            <?php /* Aviso movido fuera del card */ ?>
          </div>
        </div>
      </div>
    </div>
    <p class="text-white small text-center mt-3">Puedes ver esta información porque estás usando un equipo donde iniciaste sesión previamente.</p>
  </div>
</body>
</html>
