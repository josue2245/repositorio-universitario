<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Repositorio de Tesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../estilos/registrar.css">
    <style>
      /* Mismo estilo de ojito que en MiPerfil */
      .password-field{ position:relative; }
      .password-toggle{ position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; color:#6c757d; transition:color .3s; z-index:10; }
      .password-toggle:hover{ color:#667eea; }
      .password-field .form-control{ padding-right:44px; }
    </style>
</head>
<body>
    <div class="register-card mx-auto">
        <h2 class="text-center mb-3 fw-bold">Registro</h2>

        <!-- Formulario de registro -->
        <form method="post" action="../controlador/controladorregistrar.php" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre Completo</label>
                <input type="text" class="form-control" id="nombre" name="txt_Nombre" required>
                <div class="invalid-feedback">Ingresa tu nombre completo.</div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" id="email" name="txt_email" required autocomplete="email">
                <div class="invalid-feedback">Ingresa un correo válido.</div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <div class="password-field">
                    <input type="password" class="form-control" id="password" name="txt_pass" required minlength="8" autocomplete="new-password">
                    <i class="fas fa-eye password-toggle" id="togglePass" aria-label="Mostrar contraseña" title="Mostrar/Ocultar"></i>
                    <div class="invalid-feedback">La contraseña debe tener al menos 8 caracteres.</div>
                </div>
            </div>
            <div class="mb-4">
                <label for="password2" class="form-label">Confirmar contraseña</label>
                <div class="password-field">
                    <input type="password" class="form-control" id="password2" name="txt_pass_confirm" required minlength="8" autocomplete="new-password">
                    <i class="fas fa-eye password-toggle" id="togglePass2" aria-label="Mostrar contraseña" title="Mostrar/Ocultar"></i>
                    <div class="invalid-feedback" id="passMismatch">Las contraseñas no coinciden.</div>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 mb-2" name="registrar">Registrarse</button>
        </form>

        <!-- Link a login -->
        <div class="text-center mt-3">
            <span class="text-muted">¿Ya tienes cuenta?</span>
            <a href="login.php" class="text-primary fw-semibold">Inicia sesión aquí</a>
        </div>
    </div>

    <script>
    (function(){
        const form = document.querySelector('form.needs-validation');
        const pass1 = document.getElementById('password');
        const pass2 = document.getElementById('password2');
        const mismatchMsg = document.getElementById('passMismatch');
        const toggle1 = document.getElementById('togglePass');
        const toggle2 = document.getElementById('togglePass2');

        function toggleWithIcon(input, icon){
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !show);
            icon.classList.toggle('fa-eye-slash', show);
            icon.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        }
        toggle1.addEventListener('click', () => toggleWithIcon(pass1, toggle1));
        toggle2.addEventListener('click', () => toggleWithIcon(pass2, toggle2));

        function validateMatch(){
            if (pass2.value && pass1.value !== pass2.value) {
                pass2.setCustomValidity('No coincide');
                if (mismatchMsg) mismatchMsg.style.display = 'block';
            } else {
                pass2.setCustomValidity('');
                if (mismatchMsg) mismatchMsg.style.display = '';
            }
        }
        pass1.addEventListener('input', validateMatch);
        pass2.addEventListener('input', validateMatch);

        form.addEventListener('submit', function(e){
            validateMatch();
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    })();
    </script>
</body>
</html>
