<?php
// Iniciar sesión si no está iniciada
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Procesar actualización del perfil si se envió el formulario
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/modelo/modeloPerfil.php";
    $modeloPerfil = new modeloPerfil();
    
    if (isset($_POST['actualizar_perfil'])) {
        $nombre = trim($_POST['txt_nombre']);
        $correo = trim($_POST['txt_correo']);

        // Validaciones básicas
        if (empty($nombre) || empty($correo)) {
            $mensaje = "error_campos_vacios";
        } else if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $mensaje = "error_correo_invalido";
        } else {
            $resultado = $modeloPerfil->actualizarPerfil($nombre, $correo);
            
            if (strpos($resultado, "Éxito:") === 0) {
                $mensaje = "perfil_actualizado";
                // Recargar los datos del usuario después de la actualización
                $datosUsuario = $modeloPerfil->obtenerDatosUsuario();
            } else {
                $mensaje = "error_actualizacion";
            }
        }
    } else if (isset($_POST['cambiar_contrasena'])) {
        $contrasenaActual = $_POST['contrasena_actual'];
        $contrasenaNueva = $_POST['contrasena_nueva'];
        $confirmarContrasena = $_POST['confirmar_contrasena'];

        // Validaciones para cambio de contraseña
        if (empty($contrasenaActual) || empty($contrasenaNueva) || empty($confirmarContrasena)) {
            $mensaje = "error_campos_vacios_pass";
        } else if ($contrasenaNueva !== $confirmarContrasena) {
            $mensaje = "error_contrasenas_no_coinciden";
        } else if (strlen($contrasenaNueva) < 6) {
            $mensaje = "error_contrasena_corta";
        } else {
            $resultado = $modeloPerfil->cambiarContrasena($contrasenaActual, $contrasenaNueva);
            
            if ($resultado === "contrasena_incorrecta") {
                $mensaje = "error_contrasena_actual";
            } else if ($resultado === true) {
                $mensaje = "contrasena_cambiada";
            } else {
                $mensaje = "error_cambio_contrasena";
            }
        }
    }
}

// Si se llama directamente a la vista o no se han cargado los datos, obtener los datos del usuario
if (!isset($datosUsuario) || !$datosUsuario) {
    if (!isset($modeloPerfil)) {
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/modelo/modeloPerfil.php";
        $modeloPerfil = new modeloPerfil();
    }
    $datosUsuario = $modeloPerfil->obtenerDatosUsuario();
    
    if (!$datosUsuario) {
        header("Location: login.php");
        exit();
    }
}

// Incluir el encabezado
include __DIR__ . '/encabezado.php';
?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/encabezado.css?v=<?php echo time(); ?>">
    <link href="/repositorio/estilos/miperfil.css" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css?v=<?php echo time(); ?>">
</head>

<body>
    <div class="container profile-container">
        <div class="profile-card">
            <!-- Header del perfil -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h2 class="mb-0 fw-bold text-primary">Mi Perfil</h2>
                <p class="text-muted mb-0">Gestiona tu información personal</p>
            </div>

            <!-- Mensajes de estado -->
            <?php if (!empty($mensaje)): ?>
                <?php if ($mensaje == 'perfil_actualizado'): ?>
                    <div class="alert alert-success">¡Perfil actualizado correctamente!</div>
                <?php elseif ($mensaje == 'contrasena_cambiada'): ?>
                    <div class="alert alert-success">¡Contraseña cambiada exitosamente!</div>
                <?php elseif ($mensaje == 'error_campos_vacios' || $mensaje == 'error_campos_vacios_pass'): ?>
                    <div class="alert alert-warning">Por favor, completa todos los campos.</div>
                <?php elseif ($mensaje == 'error_correo_invalido'): ?>
                    <div class="alert alert-warning">El formato del correo electrónico no es válido.</div>
                <?php elseif ($mensaje == 'error_contrasenas_no_coinciden'): ?>
                    <div class="alert alert-warning">Las contraseñas nuevas no coinciden.</div>
                <?php elseif ($mensaje == 'error_contrasena_corta'): ?>
                    <div class="alert alert-warning">La contraseña debe tener al menos 6 caracteres.</div>
                <?php elseif ($mensaje == 'error_contrasena_actual'): ?>
                    <div class="alert alert-danger">La contraseña actual es incorrecta.</div>
                <?php elseif ($mensaje == 'error_actualizacion' || $mensaje == 'error_cambio_contrasena'): ?>
                    <div class="alert alert-danger">Error al actualizar. Inténtalo de nuevo.</div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Información actual del usuario -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="info-item">
                        <h6 class="text-muted mb-1"><i class="fas fa-user me-2"></i>Usuario</h6>
                        <strong><?php echo htmlspecialchars($datosUsuario['nombre']); ?></strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <h6 class="text-muted mb-1">
                            <i class="fas fa-shield-alt me-2 
                               <?php 
                                $rol = strtolower($datosUsuario['nombre_rol']);
                                if (strpos($rol, 'estudiante') !== false) {
                                    echo 'rol-estudiante';
                                } elseif (strpos($rol, 'profesor') !== false) {
                                    echo 'rol-profesor';
                                } elseif (strpos($rol, 'administrador') !== false || strpos($rol, 'admin') !== false) {
                                    echo 'rol-administrador';
                                } else {
                                    echo 'text-primary';
                                }
                               ?>"></i>Nivel de acceso
                        </h6>
                        <strong><?php echo htmlspecialchars($datosUsuario['nombre_rol']); ?></strong>
                    </div>
                </div>
            </div>

            <!-- Formulario -->
            <div class="tab-buttons">
                <button type="button" class="tab-button active" onclick="showTab('info-tab')">Información Personal</button>
                <button type="button" class="tab-button" onclick="showTab('password-tab')">Cambiar Contraseña</button>
            </div>

            <div id="info-tab" class="tab-content active">
                <form method="POST" action="MiPerfil.php">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nombre Completo</label>
                            <input type="text" class="form-control" name="txt_nombre"
                                   value="<?php echo htmlspecialchars($datosUsuario['nombre']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Correo Electrónico</label>
                            <input type="email" class="form-control" name="txt_correo"
                                   value="<?php echo htmlspecialchars($datosUsuario['correo']); ?>" required>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" name="actualizar_perfil" class="btn btn-update">Actualizar Información</button>
                    </div>
                </form>
            </div>

            <div id="password-tab" class="tab-content">
                <form method="POST" action="MiPerfil.php" onsubmit="return confirmarCambioContrasena()">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label>Contraseña Actual</label>
                            <div class="password-field">
                                <input type="password" class="form-control" id="contrasena_actual" name="contrasena_actual" required>
                                <i class="fas fa-eye password-toggle" onclick="togglePassword('contrasena_actual')"></i>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Nueva Contraseña</label>
                            <div class="password-field">
                                <input type="password" class="form-control" id="contrasena_nueva" name="contrasena_nueva" minlength="6" required>
                                <i class="fas fa-eye password-toggle" onclick="togglePassword('contrasena_nueva')"></i>
                            </div>
                            <small class="text-muted">Mínimo 6 caracteres</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Confirmar Nueva Contraseña</label>
                            <div class="password-field">
                                <input type="password" class="form-control" id="confirmar_contrasena" name="confirmar_contrasena" minlength="6" required>
                                <i class="fas fa-eye password-toggle" onclick="togglePassword('confirmar_contrasena')"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" name="cambiar_contrasena" class="btn btn-update">Cambiar Contraseña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación para cambiar contraseña -->
    <div id="confirmPasswordModal" class="confirm-modal">
        <div class="confirm-content">
            <h5 class="mb-3">
                <i class="fas fa-shield-alt text-danger me-2"></i>
                Confirmar Cambio de Contraseña
            </h5>
            <p>¿Estás seguro de que deseas cambiar tu contraseña? Esta acción no se puede deshacer.</p>
            <div class="mt-3">
                <button type="button" class="btn btn-secondary me-2" onclick="cancelarConfirmacionPassword()">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmarCambioPassword()">
                    <i class="fas fa-check me-1"></i>Cambiar Contraseña
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentForm = null;

        // Función para mostrar/ocultar contraseñas
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Confirmación para cambiar contraseña
        function confirmarCambioContrasena() {
            // Verificar que las contraseñas coincidan
            const nueva = document.getElementById('contrasena_nueva').value;
            const confirmar = document.getElementById('confirmar_contrasena').value;
            
            if (nueva !== confirmar) {
                alert('Las contraseñas no coinciden. Por favor verifica e intenta de nuevo.');
                return false;
            }
            
            currentForm = event.target;
            document.getElementById('confirmPasswordModal').style.display = 'block';
            return false;
        }

        // Cancelar confirmación de contraseña
        function cancelarConfirmacionPassword() {
            document.getElementById('confirmPasswordModal').style.display = 'none';
            currentForm = null;
        }

        // Confirmar cambio de contraseña
        function confirmarCambioPassword() {
            if (currentForm) {
                currentForm.submit();
            }
        }

        // Función para cambiar entre pestañas
        function showTab(tabId) {
            // Ocultar todas las pestañas
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Desactivar todos los botones
            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Mostrar pestaña seleccionada
            document.getElementById(tabId).classList.add('active');
            
            // Activar botón correspondiente
            event.target.classList.add('active');
        }

        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            const modal = document.getElementById('confirmPasswordModal');
            if (event.target === modal) {
                cancelarConfirmacionPassword();
            }
        }
    </script>

<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>
