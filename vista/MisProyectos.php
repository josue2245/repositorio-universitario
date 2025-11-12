<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Los datos vienen normalmente de controladorMisProyectos.php en $_REQUEST
$misSubidas = $_REQUEST['misSubidas'] ?? [];
$publicadas = $_REQUEST['publicadas'] ?? [];
$misStats = $_REQUEST['misStats'] ?? ['total' => 0, 'by_estado' => []]; 

// Si la vista se abre directamente, hacemos un fallback y cargamos el modelo
if (empty($misSubidas) && empty($publicadas)) {
    if (isset($_SESSION['id_usuario'])) {
        try {
            require_once __DIR__ . '/../modelo/modeloMisProyectos.php';
            $mdl = new ModeloMisProyectos();
            $idUsuario = (int)$_SESSION['id_usuario'];
            $misSubidas = $mdl->obtenerTesisPorUsuario($idUsuario);
            $misStats = $mdl->obtenerEstadisticasUsuario($idUsuario);
            $publicadas = array_filter($misSubidas, function($t){ return (int)$t['id_estado'] === 1; });
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'No se pudieron cargar tus proyectos: ' . $e->getMessage();
        }
    } else {
        $_SESSION['flash_error'] = 'Debes iniciar sesión para ver tus proyectos.';
        header("Location: /repositorio/vista/login.php");
        exit;
    }
}

// Separar tesis por estado para las pestañas
$tesis_publicadas = array_filter($misSubidas, function($t){ return (int)$t['id_estado'] === 1; });
$tesis_en_revision = array_filter($misSubidas, function($t){ return in_array((int)$t['id_estado'], [2, 4]); });
$tesis_rechazadas = array_filter($misSubidas, function($t){ return (int)$t['id_estado'] === 3; });

include __DIR__ . '/encabezado.php';
?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../estilos/encabezado.css">
    <link rel="stylesheet" href="../estilos/solicitudes.css">
    <link rel="stylesheet" href="../estilos/pie.css">

    <div class="admin-main-wrapper">
        <div class="admin-container">
            <!-- Título Principal - Formato Solicitudes -->
            <h2 class="solicitudes-title">
                <i class="fas fa-folder-open"></i> Mis Proyectos
            </h2>

            <!-- Mensajes Flash -->
            <?php if (!empty($_SESSION['flash']) || !empty($_SESSION['flash_error'])): ?>
                <div class="message-container">
                    <?php if (!empty($_SESSION['flash'])): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash']) ?></div>
                        <?php unset($_SESSION['flash']); endif; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
                        <?php unset($_SESSION['flash_error']); endif; ?>
                </div>
            <?php endif; ?>

            <!-- Navegación por Pestañas -->
            <ul class="nav nav-tabs admin-nav-tabs" id="misProyectosTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="publicadas-tab" data-bs-toggle="tab" data-bs-target="#publicadas" type="button" role="tab">
                        <i class="fas fa-check-circle me-2"></i>Publicadas
                        <span class="badge"><?= count($tesis_publicadas) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="revision-tab" data-bs-toggle="tab" data-bs-target="#revision" type="button" role="tab">
                        <i class="fas fa-clock me-2"></i>En Revisión
                        <span class="badge"><?= count($tesis_en_revision) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="rechazadas-tab" data-bs-toggle="tab" data-bs-target="#rechazadas" type="button" role="tab">
                        <i class="fas fa-times-circle me-2"></i>Rechazadas
                        <span class="badge"><?= count($tesis_rechazadas) ?></span>
                    </button>
                </li>
            </ul>

            <!-- Contenido de las Pestañas -->
            <div class="tab-content" id="misProyectosTabContent">
                
                <!-- PUBLICADAS -->
                <div class="tab-pane fade show active" id="publicadas" role="tabpanel">
                    <?php if (empty($tesis_publicadas)): ?>
                        <div class="no-solicitudes">
                            <i class="fas fa-book-open"></i>
                            <p>No tienes tesis publicadas aún.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table solicitudes-table">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-file-alt me-2"></i>Título</th>
                                        <th><i class="fas fa-calendar me-2"></i>Fecha Publicación</th>
                                        <th><i class="fas fa-tag me-2"></i>Categoría</th>
                                        <th><i class="fas fa-cogs me-2"></i>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tesis_publicadas as $t): ?>
                                    <tr>
                                        <td class="titulo-cell"><?= htmlspecialchars($t['titulo']) ?></td>
                                        <td class="fecha-cell">
                                            <i class="fas fa-calendar-check text-success me-2"></i>
                                            <?= htmlspecialchars($t['fecha_publicacion'] ?: $t['fecha_subida']) ?>
                                        </td>
                                        <td class="autor-cell"><?= htmlspecialchars($t['nombre_categoria'] ?: 'Sin categoría') ?></td>
                                        <td class="acciones-cell">
                                            <div class="btn-group">
                                                <a href="/repositorio/vista/verTesis.php?id=<?= (int)$t['id_tesis'] ?>" class="btn btn-primary">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                                <a href="/repositorio/vista/servir_pdf.php?id=<?= (int)$t['id_tesis'] ?>" class="btn btn-success" target="_blank">
                                                    <i class="fas fa-download"></i> Descargar
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- EN REVISIÓN -->
                <div class="tab-pane fade" id="revision" role="tabpanel">
                    <?php if (empty($tesis_en_revision)): ?>
                        <div class="no-solicitudes">
                            <i class="fas fa-clock"></i>
                            <p>No tienes tesis en revisión actualmente.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table solicitudes-table">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-file-alt me-2"></i>Título</th>
                                        <th><i class="fas fa-calendar me-2"></i>Fecha Subida</th>
                                        <th><i class="fas fa-info-circle me-2"></i>Estado</th>
                                        <th><i class="fas fa-cogs me-2"></i>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tesis_en_revision as $t): ?>
                                    <tr>
                                        <td class="titulo-cell"><?= htmlspecialchars($t['titulo']) ?></td>
                                        <td class="fecha-cell">
                                            <i class="fas fa-upload text-primary me-2"></i>
                                            <?= htmlspecialchars($t['fecha_subida']) ?>
                                        </td>
                                        <td class="estado-cell">
                                            <span class="badge bg-warning"><?= htmlspecialchars($t['estado_nombre'] ?: 'En Revisión') ?></span>
                                        </td>
                                        <td class="acciones-cell">
                                            <div class="btn-group">
                                                <a href="/repositorio/vista/verTesis.php?id=<?= (int)$t['id_tesis'] ?>" class="btn btn-primary">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                                <a href="/repositorio/vista/servir_pdf.php?id=<?= (int)$t['id_tesis'] ?>" class="btn btn-info" target="_blank">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- RECHAZADAS -->
                <div class="tab-pane fade" id="rechazadas" role="tabpanel">
                    <?php if (empty($tesis_rechazadas)): ?>
                        <div class="no-solicitudes">
                            <i class="fas fa-times-circle"></i>
                            <p>No tienes tesis rechazadas.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table solicitudes-table">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-file-alt me-2"></i>Título</th>
                                        <th><i class="fas fa-calendar me-2"></i>Fecha Subida</th>
                                        <th><i class="fas fa-exclamation-triangle me-2"></i>Motivo Rechazo</th>
                                        <th><i class="fas fa-cogs me-2"></i>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tesis_rechazadas as $t): ?>
                                    <tr>
                                        <td class="titulo-cell"><?= htmlspecialchars($t['titulo']) ?></td>
                                        <td class="fecha-cell">
                                            <i class="fas fa-upload text-danger me-2"></i>
                                            <?= htmlspecialchars($t['fecha_subida']) ?>
                                        </td>
                                        <td class="autor-cell">
                                            <?php if (!empty($t['comentario_rechazo'])): ?>
                                                <div class="alert alert-danger mb-0 p-2">
                                                    <small><?= nl2br(htmlspecialchars($t['comentario_rechazo'])) ?></small>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">Sin comentarios</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="acciones-cell">
                                            <div class="btn-group">
                                                <a href="/repositorio/vista/verTesis.php?id=<?= (int)$t['id_tesis'] ?>" class="btn btn-primary">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                                <a href="/repositorio/vista/servir_pdf.php?id=<?= (int)$t['id_tesis'] ?>" class="btn btn-danger" target="_blank">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                                        </div>
                    <?php endif; ?>
                </div>

            </div> <!-- Fin tab-content -->
        </div> <!-- Fin admin-container -->
    </div> <!-- Fin admin-main-wrapper -->
    <?php include __DIR__ . '/pie.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Activar pestañas de Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            var tabList = [].slice.call(document.querySelectorAll('#misProyectosTabs button[data-bs-toggle="tab"]'));
            tabList.forEach(function(tabTrigger) {
                var tabInstance = new bootstrap.Tab(tabTrigger);
                
                tabTrigger.addEventListener('click', function(event) {
                    event.preventDefault();
                    tabInstance.show();
                });
            });
        });
    </script>