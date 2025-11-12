<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Sólo administradores pueden revisar
if (!isset($_SESSION['id_rol']) || !in_array($_SESSION['id_rol'], [1, '1'], true)) {
    $_SESSION['flash_error'] = 'No tiene permisos para acceder a la revisión.';
    header('Location: /repositorio/vista/solicitudes.php');
    exit;
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/modelo/modeloTesisLista.php';
$mdl = new ModeloTesisLista();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['flash_error'] = 'ID de tesis inválido.';
    header('Location: /repositorio/vista/solicitudes.php');
    exit;
}

$detalle = $mdl->obtenerTesisPorId($id);
unset($mdl);
if (!$detalle) {
    $_SESSION['flash_error'] = 'Tesis no encontrada.';
    header('Location: /repositorio/vista/solicitudes.php');
    exit;
}
// Preparar rutas y metadatos para la vista
$rutaPdf = $detalle['ruta_archivo_pdf'] ?? '';
// Construir URL pública al PDF de forma robusta
if ($rutaPdf) {
    if (preg_match('~^(https?://|/)~i', $rutaPdf)) {
        $pdfUrl = $rutaPdf;
    } else {
        $pdfUrl = '/repositorio/' . ltrim($rutaPdf, '/');
    }
} else {
    // Fallback: intentar usar una ruta en uploads por si la ruta guardada está vacía
    $pdfUrl = '/repositorio/uploads/tesis/' . (basename($rutaPdf) ?: '');
}

$tamanoBytes = $detalle['tamano_archivo'] ?? null;
$tamanoDisplay = $tamanoBytes ? round(((float)$tamanoBytes) / 1024 / 1024, 2) . ' MB' : 'N/A';
$fechaPublicacion = $detalle['fecha_publicacion'] ?? 'N/A';
$uploader = $detalle['nombre_usuario'] ?? 'N/A';
$fechaSubida = $detalle['fecha_subida'] ?? 'N/A';

include __DIR__ . '/encabezado.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Revisión de Tesis - <?= htmlspecialchars($detalle['titulo']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/repositorio/estilos/revision.css">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css">
</head>
<body>
<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-search"></i> Revisión de Tesis</h1>
        <p>Revisa los datos extraídos y el documento antes de aprobar o rechazar.</p>
    </div>

    <div class="unified-container">
        <div>
            <div class="card-body">
                <div class="form-column">
                    <h3 class="column-title"><i class="fas fa-info-circle"></i> Información de la tesis</h3>

                    <div class="form-group">
                        <label class="form-label">Título</label>
                        <div class="form-control" style="background:#f5f7fa;"><?= htmlspecialchars($detalle['titulo']) ?></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Resumen</label>
                        <div class="form-control" style="min-height:120px; white-space:pre-wrap;"><?= htmlspecialchars($detalle['resumen'] ?? '') ?></div>
                    </div>

                    <div class="form-group-grid">
                        <div class="form-group">
                            <label class="form-label">Autor</label>
                            <div class="form-control"><?= htmlspecialchars($detalle['nombre_autor'] ?? 'N/A') ?></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Rol de autor</label>
                            <div class="form-control"><?= htmlspecialchars($detalle['rol_autor'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="form-group-grid">
                        <div class="form-group">
                            <label class="form-label">Asesor Interno</label>
                            <div class="form-control"><?= htmlspecialchars($detalle['asesor_interno'] ?? 'N/A') ?></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Asesor Externo</label>
                            <div class="form-control"><?= htmlspecialchars($detalle['asesor_externo'] ?? 'N/A') ?></div>
                        </div>
                    </div>

                    <div class="form-group-grid">
                        <div class="form-group">
                            <label class="form-label">Categoría</label>
                            <div class="form-control"><?= htmlspecialchars($detalle['nombre_categoria'] ?? 'N/A') ?></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Palabras clave</label>
                            <div class="form-control"><?= htmlspecialchars($detalle['palabras_clave'] ?? '') ?></div>
                        </div>
                    </div>

                </div><!-- .form-column -->

                <div class="preview-column">
                    <h3 class="column-title"><i class="fas fa-file-pdf"></i> Documento</h3>
                    <div class="preview-content">
                        <!-- Servir el PDF a través del endpoint para garantizar accesibilidad -->
                        <iframe class="pdf-preview" src="/repositorio/vista/servir_pdf.php?id=<?= (int)$detalle['id_tesis'] ?>" frameborder="0"></iframe>

                        <div class="pdf-metadata">
                            <h5 style="margin-top:0;">Metadatos</h5>
                            <ul style="margin-bottom:0;">
                                <li>Páginas: <?= htmlspecialchars($detalle['paginas_totales'] ?? 'N/A') ?></li>
                                <li>Tamaño: <?= htmlspecialchars($tamanoDisplay) ?></li>
                                <li>Fecha de publicación: <?= htmlspecialchars($fechaPublicacion) ?></li>
                                <li>Subido por: <?= htmlspecialchars($uploader) ?></li>
                                <li>Fecha de subida: <?= htmlspecialchars($fechaSubida) ?></li>
                            </ul>
                        </div>
                    </div>
                </div><!-- .preview-column -->
            </div><!-- .card-body -->

            <div class="card-footer">
                <div class="action-buttons">
                    <!-- Botones que abren el modal de confirmación -->
                    <button type="button" class="btn btn-primary-custom" id="btnOpenApprove"><i class="fas fa-check-circle"></i> Aprobar</button>
                    <button type="button" class="btn btn-secondary-custom" id="btnOpenReject"><i class="fas fa-times-circle"></i> Rechazar</button>

                    <!-- Formularios ocultos que realizarán los POST reales al confirmar en el modal -->
                    <form id="formApprove" method="post" action="/repositorio/controlador/controladorSolicitudes.php" style="display:none;">
                        <input type="hidden" name="id_tesis" value="<?= (int)$detalle['id_tesis'] ?>">
                        <input type="hidden" name="action" value="approve">
                    </form>

                    <form id="formReject" method="post" action="/repositorio/controlador/controladorSolicitudes.php" style="display:none;">
                        <input type="hidden" name="id_tesis" value="<?= (int)$detalle['id_tesis'] ?>">
                        <input type="hidden" name="action" value="reject">
                    </form>
                </div>
            </div>

            <!-- Modal de confirmación único reutilizable -->
            <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmActionModalLabel">Confirmar acción</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body" id="confirmActionBody">
                            <!-- Mensaje dinámico -->
                            ¿Está seguro que desea realizar esta acción?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" id="confirmActionBtn">Sí, confirmar</button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </div><!-- .unified-container -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function(){
        var confirmModalEl = document.getElementById('confirmActionModal');
        if (!confirmModalEl) return;
        var confirmModal = new bootstrap.Modal(confirmModalEl);
        var currentTargetFormId = null;

        document.getElementById('btnOpenApprove').addEventListener('click', function(e){
            currentTargetFormId = 'formApprove';
            document.getElementById('confirmActionModalLabel').textContent = 'Confirmar aprobación';
            document.getElementById('confirmActionBody').textContent = '¿Confirma que desea aprobar esta tesis? Esta acción cambiará el estado a Aprobada.';
            confirmModal.show();
        });

        document.getElementById('btnOpenReject').addEventListener('click', function(e){
            currentTargetFormId = 'formReject';
            document.getElementById('confirmActionModalLabel').textContent = 'Confirmar rechazo';
            document.getElementById('confirmActionBody').textContent = '¿Confirma que desea rechazar esta tesis? Esta acción cambiará el estado a Rechazada.';
            confirmModal.show();
        });

        document.getElementById('confirmActionBtn').addEventListener('click', function(e){
            if (!currentTargetFormId) {
                confirmModal.hide();
                return;
            }
            var f = document.getElementById(currentTargetFormId);
            if (f) {
                f.submit();
            } else {
                confirmModal.hide();
            }
        });
    })();
</script>
<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>
