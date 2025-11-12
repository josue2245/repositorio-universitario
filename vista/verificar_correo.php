<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verificar correo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="mx-auto" style="max-width:420px;">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h4 class="fw-bold mb-1">Verifica tu correo</h4>
          <p class="text-muted mb-3">Enviamos un código de 6 dígitos a <strong><?php echo $email; ?></strong>. Ingrésalo para continuar.</p>
          <?php if ($msg==='cod_invalido'): ?><div class="alert alert-danger">Código incorrecto. Intenta de nuevo.</div><?php endif; ?>
          <?php if ($msg==='cod_expirado'): ?><div class="alert alert-warning">El código expiró. Regístrate otra vez.</div><?php endif; ?>
          <?php if ($msg==='error_finalizar'): ?><div class="alert alert-danger">No se pudo completar el registro. Intenta nuevamente.</div><?php endif; ?>

          <form method="post" action="../controlador/controladorregistrar.php">
            <div class="mb-3">
              <label class="form-label">Código de verificación</label>
              <input type="text" name="code" class="form-control" minlength="6" maxlength="6" pattern="^[0-9]{6}$" inputmode="numeric" required aria-label="Código de 6 dígitos">
              <input type="hidden" name="email" value="<?php echo $email; ?>">
            </div>
            <button type="submit" name="verificar_codigo" class="btn btn-primary w-100">Verificar y crear cuenta</button>
          </form>
          <div class="text-center mt-3"><a class="small" href="registrar.php">Volver al registro</a></div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
