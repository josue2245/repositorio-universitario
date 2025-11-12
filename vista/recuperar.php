<?php
// Vista: Recuperar cuenta (paso 1: buscar correo)
if (!isset($error)) $error = '';
if (!isset($exito)) $exito = '';
// Fallback CSRF si se accede directo a la vista sin pasar por el controlador
if (!isset($csrfToken)) {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  if (empty($_SESSION['csrf_recover_search'])) {
    $_SESSION['csrf_recover_search'] = bin2hex(random_bytes(32));
  }
  $csrfToken = $_SESSION['csrf_recover_search'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar cuenta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/repositorio/estilos/recuperar.css" rel="stylesheet">
</head>
<body class="recovery-body">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card recovery-card shadow-sm">
          <div class="card-body p-4">
            <h2 class="h4 mb-3">Encuentra tu cuenta</h2>
            <p class="text-muted">Ingresa tu correo electrónico para buscar tu cuenta.</p>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger" role="alert" aria-live="polite"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if (!empty($exito)): ?>
              <div class="alert alert-success" role="alert" aria-live="polite"><?php echo htmlspecialchars($exito); ?></div>
            <?php endif; ?>

            <form method="post" action="/repositorio/controlador/controladorRecuperar.php" class="mt-3">
              <input type="hidden" name="csrf" value="<?php echo isset($csrfToken) ? htmlspecialchars($csrfToken) : '';?>">
              <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Correo electrónico" required autofocus>
              </div>
              <div class="d-flex gap-2 justify-content-end">
                <a href="/repositorio/vista/login.php" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Buscar</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
