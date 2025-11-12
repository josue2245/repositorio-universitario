<?php
// ... (código PHP de procesamiento de eliminación y filtro sin cambios)
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/modelo/modeloUsuarios.php";
$modeloUsuarios = new modeloUsuarios();

// Eliminar usuario si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_usuario'])) {
    $idEliminar = intval($_POST['eliminar_usuario']);
    $modeloUsuarios->eliminarUsuario($idEliminar);
    // Redirigir para evitar reenvío
    header('Location: GestionarUsuarios.php');
    exit;
}

// Procesar filtro de búsqueda unificado
$filtro = [];
$busqueda = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['busqueda'])) {
    $busqueda = trim($_GET['busqueda']);
    $filtro['general'] = $busqueda;
}
$usuarios = $modeloUsuarios->obtenerUsuarios($filtro);

// Función para obtener la clase de color del badge (Adaptada para roles)
function get_role_badge_class($nombre_rol) {
    switch (strtolower($nombre_rol)) {
        case 'administrador': return 'bg-primary text-white'; 
        case 'editor': return 'bg-success text-white';
        case 'investigador': return 'bg-warning text-dark'; 
        default: return 'bg-secondary text-white';
    }
}

// Incluir encabezado
include __DIR__ . '/encabezado.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/solicitudes.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/gestionarusuarios.css?v=<?php echo time(); ?>"> 
    <link rel="stylesheet" href="/repositorio/estilos/pie.css">
</head>
<body>
    <div class="admin-main-wrapper">
        <div class="admin-container">
            <!-- Título Principal - Formato Solicitudes -->
            <h2 class="solicitudes-title">
                <i class="fas fa-users-cog"></i> Gestión de Usuarios
            </h2>

            <div class="tesis-container"> 
                <div class="tesis-card">

        <form class="row g-3 mb-5 justify-content-center" method="get">
            <div class="col-md-8 col-lg-7">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-filter"></i></span>
                    <input type="text" class="form-control" name="busqueda" placeholder="Buscar por nombre, correo, o nivel de acceso..." value="<?= htmlspecialchars($busqueda) ?>">
                </div>
            </div>
            <div class="col-md-2 col-lg-3 d-grid">
                <button type="submit" class="btn btn-buscar"><i class="fas fa-search me-1"></i> Buscar</button>
            </div>
        </form>

        <div class="tesis-list-container">
            
            <div class="tesis-list-header">
                <div class="col-user-id">ID</div>
                <div class="col-user-name">Nombre / Correo</div>
                <div class="col-user-role">Nivel de Acceso</div>
                <div class="col-user-reg">Registro</div>
                <div class="col-user-actions">Acciones</div>
            </div>

            <?php if (empty($usuarios)): ?>
                <div class="tesis-list-item text-center text-muted" style="border-radius: 0 0 10px 10px;">
                    No se encontraron usuarios que coincidan con la búsqueda.
                </div>
            <?php else: ?>
                <?php foreach ($usuarios as $usuario): ?>
                <div class="tesis-list-item">
                    
                    <div class="col-user-id">
                        <?= htmlspecialchars($usuario['id_usuario']) ?>
                    </div>
                    
                    <div class="col-user-name">
                        <span class="d-block fw-bold text-truncate" style="max-width: 100%;"><?= htmlspecialchars($usuario['nombre']) ?></span>
                        <small class="text-secondary"><i class="fas fa-envelope"></i> <?= htmlspecialchars($usuario['correo']) ?></small>
                        <small class="d-none d-lg-block text-muted fst-italic password-mask">Contraseña: ********</small>
                    </div>

                    <div class="col-user-role">
                        <span class="badge <?= get_role_badge_class($usuario['nombre_rol']) ?> fw-normal">
                            <?= htmlspecialchars($usuario['nombre_rol']) ?>
                        </span>
                    </div>

                    <div class="col-user-reg">
                        <span class="d-block"><i class="fas fa-calendar-alt"></i> <?= htmlspecialchars(substr($usuario['fecha_registro'], 0, 10)) ?></span>
                    </div>

                    <div class="col-user-actions">
                        <a href="EditarUsuario.php?id=<?= urlencode($usuario['id_usuario']) ?>" class="btn-action-list btn-warning" title="Editar Usuario">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn-action-list btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar" data-id="<?= htmlspecialchars($usuario['id_usuario']) ?>" title="Eliminar Usuario">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-danger">
                <h5 class="modal-title" id="modalEliminarLabel"><i class="fas fa-exclamation-triangle me-2"></i> Confirmar Eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Estás completamente **seguro** que deseas eliminar este usuario de forma permanente?
            </div>
            <div class="modal-footer">
                <form method="post" id="formEliminarUsuario">
                    <input type="hidden" name="eliminar_usuario" id="inputEliminarUsuario">
                    <button type="button" class="btn btn-secondary-modal" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger-modal"><i class="fas fa-trash-alt me-1"></i> Eliminar</button>
                </form>
            </div>
        </div>
    </div>
            </div>
        </div> <!-- Fin admin-container -->
    </div> <!-- Fin admin-main-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Pasar el id del usuario al modal al hacer click en eliminar
var modalEliminar = document.getElementById('modalEliminar');
modalEliminar.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var userId = button.getAttribute('data-id');
    document.getElementById('inputEliminarUsuario').value = userId;
});
</script>

<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>