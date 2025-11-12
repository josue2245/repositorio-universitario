<?php
// ... (código PHP de obtención y procesamiento sin cambios)
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/modelo/modeloUsuarios.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/modelo/modeloRoles.php";
$modeloUsuarios = new modeloUsuarios();
$modeloRoles = new modeloRoles();

// Obtener ID de usuario
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<div class="alert alert-danger m-4">ID de usuario no válido.</div>';
    exit;
}
$id_usuario = intval($_GET['id']);

// Obtener datos del usuario
$usuarios = $modeloUsuarios->obtenerUsuarios(['id_usuario' => $id_usuario]);
$usuario = $usuarios ? $usuarios[0] : null;
if (!$usuario) {
    echo '<div class="alert alert-danger m-4">Usuario no encontrado.</div>';
    exit;
}

// Procesar actualización
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $rol = trim($_POST['rol']);
    $nueva_contrasena = trim($_POST['nueva_contrasena']);
    
    // Validar y actualizar contraseña si se proporciona
    if (!empty($nueva_contrasena)) {
        if (strlen($nueva_contrasena) < 6) {
            $mensaje = '<div class="alert alert-danger">La contraseña debe tener al menos 6 caracteres.</div>';
        } else {
            $resultado = $modeloUsuarios->actualizarUsuario($id_usuario, $nombre, $correo, $rol, null, $nueva_contrasena);
            if ($resultado === true) {
                $mensaje = '<div class="alert alert-success">Usuario actualizado correctamente (incluida la contraseña).</div>';
            } else {
                $mensaje = '<div class="alert alert-danger">Error al actualizar: ' . htmlspecialchars($resultado) . '</div>';
            }
        }
    } else {
        $resultado = $modeloUsuarios->actualizarUsuario($id_usuario, $nombre, $correo, $rol, null, null);
        if ($resultado === true) {
            $mensaje = '<div class="alert alert-success">Usuario actualizado correctamente.</div>';
        } else {
            $mensaje = '<div class="alert alert-danger">Error al actualizar: ' . htmlspecialchars($resultado) . '</div>';
        }
    }
    
    // Refrescar datos
    $usuarios = $modeloUsuarios->obtenerUsuarios(['id_usuario' => $id_usuario]);
    $usuario = $usuarios ? $usuarios[0] : null;
}

include __DIR__ . '/encabezado.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/editarusuario.css">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css">
</head>
<body>
<div class="edit-container">
    <div class="editar-card">
        <h2 class="card-title-icon mb-4 text-center">
            <i class="fas fa-user-edit me-2"></i> Editar Usuario (ID: <?= htmlspecialchars($id_usuario) ?>)
        </h2>
        <?= $mensaje ?>
    
    <form method="post" class="row g-4">
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-user me-2"></i> Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-envelope me-2"></i> Correo</label>
            <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($usuario['correo']) ?>" required>
        </div>
        
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-user-tag me-2"></i> Nivel de acceso</label>
            <select name="rol" class="form-select" required>
                <?php foreach ($modeloRoles->obtenerRoles() as $rolItem): ?>
                    <option value="<?= htmlspecialchars($rolItem['rol']) ?>" <?= $usuario['nombre_rol'] === $rolItem['rol'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($rolItem['rol']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-calendar-alt me-2"></i> Fecha de registro</label>
            <input type="date" name="fecha_registro" class="form-control bg-light" value="<?= htmlspecialchars(substr($usuario['fecha_registro'],0,10)) ?>" disabled readonly>
        </div>
        
        <div class="col-md-12">
            <label class="form-label"><i class="fas fa-key me-2"></i> Nueva Contraseña</label>
            <input type="password" name="nueva_contrasena" class="form-control" minlength="6" placeholder="Dejar vacío para mantener la actual">
            <small class="form-text text-muted"><i class="fas fa-info-circle"></i> Mínimo 6 caracteres.</small>
        </div>
        
        <div class="col-12 text-end d-flex justify-content-end gap-3 pt-3">
            <a href="GestionarUsuarios.php" class="btn btn-secondary-custom"><i class="fas fa-times-circle me-1"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-1"></i> Guardar Cambios</button>
        </div>
    </form>
    </div>
</div>
<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>