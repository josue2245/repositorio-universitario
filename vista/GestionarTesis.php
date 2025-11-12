<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/modelo/modeloGestionarTesis.php";
$modelo = new modeloGestionarTesis();

// Eliminar tesis si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_tesis'])) {
    $idEliminar = intval($_POST['eliminar_tesis']);
    $modelo->eliminarTesis($idEliminar);
    // Redirigir para evitar reenvío
    header('Location: GestionarTesis.php');
    exit;
}

// Procesar filtro de búsqueda unificado
$filtro = [];
$busqueda = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['busqueda'])) {
    $busqueda = trim($_GET['busqueda']);
    $filtro['general'] = $busqueda;
}
$tesis = $modelo->obtenerTesis($filtro);

include __DIR__ . '/encabezado.php';

// Función para obtener la clase de color del badge (repetida aquí para asegurar el funcionamiento)
function get_status_badge_class($id_estado) {
    switch ((int)$id_estado) {
        case 1: return 'bg-success text-white'; // Aprobada
        case 2: return 'bg-warning text-dark';  // Pendiente
        case 3: return 'bg-danger text-white';  // Rechazada
        case 4: return 'bg-primary text-white'; // En Revisión
        default: return 'bg-secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Tesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/solicitudes.css">
    <link rel="stylesheet" href="/repositorio/estilos/gestionar_tesis.css">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css">
</head>
<body>
    <div class="admin-main-wrapper">
        <div class="admin-container">
            <!-- Título Principal - Formato Solicitudes -->
            <h2 class="solicitudes-title">
                <i class="fas fa-graduation-cap"></i> Gestión de Tesis
            </h2>

            <div class="tesis-container">
                <div class="tesis-card">

        <form class="row g-3 mb-5 justify-content-center" method="get">
            <div class="col-md-8">
                <input type="text" class="form-control" name="busqueda" placeholder="Buscar por título, autor, palabras clave..." value="<?= htmlspecialchars($busqueda) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-center">
                <button type="submit" class="btn btn-buscar w-100"><i class="fas fa-search me-1"></i>Buscar</button>
            </div>
        </form>

        <div class="tesis-list-container">
            
            <div class="tesis-list-header">
                <div class="col-item-id">ID</div>
                <div class="col-item-title">Título</div>
                <div class="col-item-author">Autor</div>
                <div class="col-item-summary">Resumen/Palabras Clave</div>
                <div class="col-item-date">Fecha</div>
                <div class="col-item-status">Estado</div>
                <div class="col-item-actions">Acciones</div>
            </div>

            <?php if (empty($tesis)): ?>
                <div class="tesis-list-item text-center text-muted" style="border-radius: 0 0 10px 10px;">
                    No se encontraron tesis que coincidan con la búsqueda.
                </div>
            <?php else: ?>
                <?php foreach ($tesis as $t): ?>
                <div class="tesis-list-item">
                    
                    <div class="col-item-id">
                        <?= htmlspecialchars($t['id_tesis']) ?>
                    </div>
                    
                    <div class="col-item-title">
                        <span class="d-block fw-bold"><?= htmlspecialchars($t['titulo']) ?></span>
                        <small class="text-secondary"><i class="fas fa-tag"></i> <?= htmlspecialchars($t['nombre_categoria'] ?? '—') ?></small>
                    </div>

                    <div class="col-item-author">
                        <span class="d-block"><i class="fas fa-user-graduate"></i> <?= htmlspecialchars($t['nombre_autor'] ?? '—') ?></span>
                        <small class="text-muted"><i class="fas fa-chalkboard-user"></i> Int: <?= htmlspecialchars($t['asesor_interno'] ?? '—') ?></small>
                    </div>

                    <div class="col-item-summary">
                        <p class="mb-1 text-truncate" style="max-height: 2.8em; line-height: 1.4em;">
                            <?= htmlspecialchars(substr($t['resumen'] ?? 'Sin resumen.', 0, 80)) ?><?= (strlen($t['resumen'] ?? '') > 80) ? '...' : '' ?>
                        </p>
                        <small class="d-block text-muted fst-italic">Claves: <?= htmlspecialchars($t['palabras_clave'] ?? '—') ?></small>
                    </div>

                    <div class="col-item-date">
                        <small class="d-block"><i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($t['fecha_publicacion'] ?? '—') ?></small>
                        <small class="d-block text-muted mt-1"><i class="fas fa-upload"></i> <?= htmlspecialchars(substr($t['fecha_subida'] ?? '', 0, 10)) ?></small>
                    </div>

                    <div class="col-item-status">
                        <span class="badge <?= get_status_badge_class($t['id_estado'] ?? 0) ?> fw-normal">
                            <?= htmlspecialchars($t['estado_descripcion'] ?? '—') ?>
                        </span>
                    </div>

                    <div class="col-item-actions">
                        <a href="/repositorio/controlador/controladorEditarTesis.php?id=<?= urlencode($t['id_tesis']) ?>" class="btn-action-list btn-warning" title="Editar Tesis">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn-action-list btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar" data-id="<?= htmlspecialchars($t['id_tesis']) ?>" title="Eliminar Tesis">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        </div>
</div>

<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEliminarLabel">Confirmar eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Seguro que deseas eliminar esta tesis? Esta acción es irreversible.
            </div>
            <div class="modal-footer">
                <form method="post" id="formEliminarTesis">
                    <input type="hidden" name="eliminar_tesis" id="inputEliminarTesis">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
                </div>
            </div>
        </div> <!-- Fin admin-container -->
    </div> <!-- Fin admin-main-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Pasar el id al modal al hacer click en eliminar
var modalEliminar = document.getElementById('modalEliminar');
if (modalEliminar) {
    modalEliminar.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        document.getElementById('inputEliminarTesis').value = id;
    });
}
</script>
<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>