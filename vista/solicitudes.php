<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/modelo/modeloTesisLista.php';
$mdl = new ModeloTesisLista();
// Obtener lista de estados desde la BD (o fallback si la tabla no existe)
$estados = $mdl->obtenerEstados();
// Para simplificar la UI, construiremos un array asociativo: id_estado => lista de tesis
$tesisPorEstado = [];
foreach ($estados as $estado) {
    $tesisPorEstado[$estado['id_estado']] = $mdl->obtenerTesisPorEstado((int)$estado['id_estado']);
}
unset($mdl);

// Incluir el encabezado
include __DIR__ . '/encabezado.php';
?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../estilos/encabezado.css">
    <link rel="stylesheet" href="../estilos/solicitudes.css">
    <link rel="stylesheet" href="../estilos/pie.css">

    <div class="admin-main-wrapper">
        <div class="admin-container">
            <!-- Título Principal - Formato Gestionar Tesis -->
            <h2 class="solicitudes-title">
                <i class="fas fa-clipboard-list me-2"></i> Gestión de Solicitudes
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
            <?php endif; ?>            <!-- Pestañas de Navegación -->
            <nav class="admin-nav-tabs nav nav-tabs" id="adminTabs">
                <?php
                // Generar las pestañas desde la lista de estados
                $first = true;
                foreach ($estados as $estado):
                    $tabId = 'estado_' . (int)$estado['id_estado'];
                    $badgeClass = $estado['clase_css'] ?: 'bg-secondary';
                ?>
                <a class="nav-link<?= $first ? ' active' : '' ?>" href="#<?= $tabId ?>" data-bs-toggle="tab">
                    <?= htmlspecialchars($estado['nombre']) ?> <span class="badge <?= htmlspecialchars($badgeClass) ?>"><?= count($tesisPorEstado[$estado['id_estado']] ?? []) ?></span>
                </a>
                <?php $first = false; endforeach; ?>
            </nav>

            <!-- Contenido de las Pestañas -->
            <div class="tab-content" id="adminTabsContent">
                <?php
                $first = true;
                foreach ($estados as $estado):
                    $tabId = 'estado_' . (int)$estado['id_estado'];
                    $tesisList = $tesisPorEstado[$estado['id_estado']] ?? [];
                ?>
                <div class="tab-pane fade<?= $first ? ' show active' : '' ?>" id="<?= $tabId ?>">
                    <!-- Barra de búsqueda -->
                    <div class="toolbar">
                        <input type="search" class="form-control admin-search-input" placeholder="Buscar por título o autor...">
                    </div>
                    
                    <?php if (empty($tesisList)): ?>
                        <!-- Mensaje cuando no hay solicitudes -->
                        <div class="no-solicitudes">
                            <i class="fas fa-inbox"></i>
                            <p>No hay solicitudes en esta categoría</p>
                        </div>
                    <?php else: ?>
                        <!-- Tabla de solicitudes -->
                        <table class="solicitudes-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Autor</th>
                                    <th>Fecha</th>
                                    <th style="text-align: center;">Estado</th>
                                    <th style="text-align: center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                        <?php foreach ($tesisList as $solicitud): ?>
                                <tr>
                                    <td data-label="ID">#<?= (int)$solicitud['id_tesis'] ?></td>
                                    <td data-label="Título" class="titulo-cell"><?= htmlspecialchars($solicitud['titulo']) ?></td>
                                    <td data-label="Autor" class="autor-cell">
                                        <i class="fas fa-user"></i>
                                        <?= htmlspecialchars($solicitud['nombre_usuario'] ?? 'N/A') ?>
                                    </td>
                                    <td data-label="Fecha" class="fecha-cell">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?= htmlspecialchars($solicitud['fecha_subida'] ?? 'N/A') ?>
                                    </td>
                                    <td data-label="Estado" class="estado-cell">
                                        <span class="status-badge <?= htmlspecialchars($estado['clase_css'] ?: 'bg-secondary') ?>">
                                            <?= htmlspecialchars($estado['nombre']) ?>
                                        </span>
                                    </td>
                                    <td data-label="Acciones" class="acciones-cell">
                                        <div class="btn-group">
                                    <?php $isAdmin = (isset($_SESSION['id_rol']) && ($_SESSION['id_rol'] === 1 || $_SESSION['id_rol'] === '1')); ?>
                                    <?php if ($isAdmin): ?>
                                        <?php if ((int)$estado['id_estado'] === 4): ?>
                                            <!-- Para 'En Revisión' solo mostramos el botón de revisar -->
                                            <a href="/repositorio/vista/revision.php?id=<?= (int)$solicitud['id_tesis'] ?>" class="btn btn-info">
                                                <i class="fas fa-eye"></i> Revisar
                                            </a>
                                        <?php else: ?>
                                            <?php if ((int)$estado['id_estado'] === 2): // si está pendiente mostramos acciones comunes ?>
                                                <form method="post" action="/repositorio/controlador/controladorSolicitudes.php" style="flex: 1;">
                                                    <input type="hidden" name="id_tesis" value="<?= (int)$solicitud['id_tesis'] ?>">
                                                    <input type="hidden" name="action" value="to_revision">
                                                    <button type="submit" class="btn btn-info" style="width: 100%;">
                                                        <i class="fas fa-search"></i> Revisar
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if ((int)$estado['id_estado'] !== 1): ?>
                                                <form method="post" action="/repositorio/controlador/controladorSolicitudes.php" style="flex: 1;">
                                                    <input type="hidden" name="id_tesis" value="<?= (int)$solicitud['id_tesis'] ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn btn-success" style="width: 100%;">
                                                        <i class="fas fa-check"></i> Aprobar
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if ((int)$estado['id_estado'] !== 3): ?>
                                                <button type="button" class="btn btn-danger" style="flex: 1; width: 100%;" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalRechazo"
                                                        data-id-tesis="<?= (int)$solicitud['id_tesis'] ?>"
                                                        data-titulo-tesis="<?= htmlspecialchars($solicitud['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                    <i class="fas fa-times"></i> Rechazar
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <a href="/repositorio/vista/verTesis.php?id=<?= (int)$solicitud['id_tesis'] ?>" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> <span>Ver</span>
                                    </a>
                                        </div>
                                    </td>
                                </tr>
                        <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <?php $first = false; endforeach; ?>
                </div>
        </div>
    </div>

    <!-- Modal para Rechazar con Comentario -->
    <div class="modal fade" id="modalRechazo" tabindex="-1" aria-labelledby="modalRechazoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: rgba(26, 26, 26, 0.95); border: 1px solid rgba(0, 137, 123, 0.3); border-radius: 12px;">
                <div class="modal-header" style="border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                    <h5 class="modal-title" id="modalRechazoLabel" style="color: #fff; font-weight: 700;">
                        <i class="fas fa-exclamation-triangle" style="color: #ff5252;"></i> Rechazar Tesis
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="/repositorio/controlador/controladorSolicitudes.php" id="formRechazo">
                    <div class="modal-body" style="color: rgba(255, 255, 255, 0.9);">
                        <input type="hidden" name="id_tesis" id="rechazar_id_tesis">
                        <input type="hidden" name="action" value="reject">
                        
                        <div class="mb-3">
                            <p class="mb-3"><strong>Tesis:</strong> <span id="rechazar_titulo_tesis" style="color: #00bcd4;"></span></p>
                            <p class="text-warning" style="font-size: 0.9rem;">
                                <i class="fas fa-info-circle"></i> Esta acción cambiará el estado a <strong>Rechazada</strong>.
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <label for="comentario_rechazo" class="form-label" style="font-weight: 600; color: #fff;">
                                Motivo del Rechazo <span style="color: #ff5252;">*</span>
                            </label>
                            <textarea 
                                class="form-control" 
                                id="comentario_rechazo" 
                                name="comentario_rechazo" 
                                rows="4" 
                                required
                                placeholder="Explique por qué se rechaza esta tesis. El autor recibirá este comentario."
                                style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(0, 137, 123, 0.3); color: #fff; border-radius: 8px;"
                            ></textarea>
                            <div class="form-text" style="color: rgba(255, 255, 255, 0.6);">
                                Mínimo 10 caracteres. Sea claro y específico.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 6px; padding: 8px 16px;">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-danger" style="border-radius: 6px; padding: 8px 16px; font-weight: 600;">
                            <i class="fas fa-ban"></i> Confirmar Rechazo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script para pasar datos al modal de rechazo
        document.addEventListener('DOMContentLoaded', function() {
            const modalRechazo = document.getElementById('modalRechazo');
            
            modalRechazo.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const idTesis = button.getAttribute('data-id-tesis');
                const tituloTesis = button.getAttribute('data-titulo-tesis');
                
                document.getElementById('rechazar_id_tesis').value = idTesis;
                document.getElementById('rechazar_titulo_tesis').textContent = tituloTesis;
                document.getElementById('comentario_rechazo').value = '';
            });
            
            // Validación de longitud mínima
            document.getElementById('formRechazo').addEventListener('submit', function(e) {
                const comentario = document.getElementById('comentario_rechazo').value.trim();
                if (comentario.length < 10) {
                    e.preventDefault();
                    alert('El comentario debe tener al menos 10 caracteres.');
                    return false;
                }
            });
        });
    </script>
<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>