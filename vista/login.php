<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repositorio de Tesis - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos para el ojito -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="/repositorio/estilos/login.css">
</head>
<body>
  <div class="text-center mb-4 header-login">
    <h2 class="card-title-icon mb-4 text-center">
      <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
    </h2>
    <p class="text-muted">Consulta, descarga y gestiona tesis académicas.</p>
  </div>
  <div class="form-card">

    <div id="error-correo"></div>

    <form method="post">
      <div class="form-group mb-3">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="txt_correo" class="form-control" placeholder="Ingrese su correo electrónico" required value="<?php echo isset($_GET['correo']) ? htmlspecialchars($_GET['correo']) : ''; ?>">
      </div>

      <div class="form-group mt-2 mb-3">
        <label for="pass">Contraseña</label>
        <div class="password-field">
          <input type="password" id="pass" name="txt_pass" class="form-control" placeholder="Ingrese su contraseña" required>
          <button type="button" class="password-toggle" id="togglePassBtn" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar/Ocultar contraseña">
            <i id="togglePassIcon" class="fa-regular fa-eye"></i>
            <span class="visualmente-oculto visually-hidden">Mostrar/Ocultar contraseña</span>
          </button>
        </div>
        <div class="mt-1 text-end">
          <a href="/repositorio/vista/recuperar.php" class="small link-secondary" aria-label="Recuperar contraseña">¿Olvidaste tu contraseña?</a>
        </div>
      </div>

      <button type="submit" name="btn_aceptar" class="btn btn-primary w-100">Iniciar Sesión</button>

      <div class="extra-options mt-3 text-center">
        ¿No tienes una cuenta? <a href="/repositorio/vista/registrar.php">Regístrate</a>
      </div>
    </form>
  </div>

  <?php
    if (isset($_POST["btn_aceptar"])) {
        require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/modelo/modeloLogin.php";
        $validacion = new modeloLogin();
        $validacion->validar_usuario();
    }
  ?>

  <script>
    (function(){
      const pass = document.getElementById('pass');
      const btn = document.getElementById('togglePassBtn');
      const icon = document.getElementById('togglePassIcon');
      if(btn && pass){
        btn.addEventListener('click', ()=>{
          const show = pass.type === 'password';
          pass.type = show ? 'text' : 'password';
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
    })();
  </script>
</body>
</html>
