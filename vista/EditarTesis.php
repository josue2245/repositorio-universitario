<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['usuario'])) { header('Location: /repositorio/vista/login.php'); exit; }
$usuario = $_SESSION['usuario'];
$opciones = $_SESSION['opciones'] ?? [];
// Fallbacks para selects
if (empty($categorias) || empty($tipos)) {
    try {
        require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesis.php';
        $modelo_fb = new ModeloTesis();
        if (empty($categorias)) $categorias = $modelo_fb->obtenerCategorias();
        if (empty($tipos)) $tipos = $modelo_fb->obtenerTiposAutor();
    } catch (Throwable $e) {
        $categorias = $categorias ?? [];
        $tipos = $tipos ?? [];
    }
}
// Si la vista se abre directamente (por ejemplo al hacer click en "Editar" desde GestionarTesis.php)
if (!isset($tesis)) {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        header('Location: /repositorio/vista/GestionarTesis.php'); exit;
    }
    // Verificar permisos: solo administradores
    $currentRole = $_SESSION['id_rol'] ?? null;
    if ($currentRole !== 1 && $currentRole !== '1') {
        header('Location: /repositorio/vista/GestionarTesis.php?msg=no_permisos'); exit;
    }
    require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloEditarTesis.php';
    $me = new ModeloEditarTesis();
    $tesis = $me->obtenerTesisPorId($id);
    if (!$tesis) { header('Location: /repositorio/vista/GestionarTesis.php?msg=no_encontrada'); exit; }
}

include __DIR__ . '/encabezado.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Editar Tesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/repositorio/estilos/editar_tesis.css">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css">
</head>
<body>
    <div class="main-content">
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'error'): ?>
            <div class="alert alert-danger">Error: <?= htmlspecialchars($_GET['details'] ?? '') ?></div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'actualizado'): ?>
            <div class="alert alert-success">Tesis actualizada correctamente.</div>
        <?php endif; ?>

        <div class="tesis-container">
            <div class="tesis-card">
                <h2><i class="fas fa-edit"></i> Editar Tesis</h2>
            </div>

            <div class="unified-container-edit">
            <form id="formEditarTesis" action="/repositorio/controlador/controladorEditarTesis.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_tesis" value="<?= htmlspecialchars($tesis['id_tesis'] ?? '') ?>">
                <div class="edit-layout">
                    <div class="form-section-edit">
                        <div class="section-header-edit">
                            <i class="fas fa-file-alt"></i>
                            <h3>Información de la Tesis</h3>
                        </div>
                        <div class="form-group-edit">
                            <label class="form-label-edit">
                                <i class="fas fa-file-pdf"></i> Archivo de la Tesis
                            </label>
                            <input type="file" id="archivo_tesis" name="archivo_tesis" accept="application/pdf" class="form-control-edit">
                            <?php if (!empty($tesis['ruta_archivo_pdf'])): ?>
                                <div class="current-file-info">
                                    <i class="fas fa-check-circle"></i> 
                                    <span>Archivo actual: <strong><?= htmlspecialchars($tesis['ruta_archivo_pdf']) ?></strong></span>
                                    <a href="/repositorio/uploads/tesis/<?= urlencode($tesis['ruta_archivo_pdf']) ?>" target="_blank" class="btn-view-file">
                                        <i class="fas fa-external-link-alt"></i> Abrir PDF
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group-edit">
                            <label for="titulo" class="form-label-edit required">
                                <i class="fas fa-heading"></i> Título
                            </label>
                            <input type="text" id="titulo" name="titulo" class="form-control-edit" value="<?= htmlspecialchars($tesis['titulo'] ?? '') ?>" required>
                        </div>

                        <div class="form-group-edit">
                            <label for="autor" class="form-label-edit required">
                                <i class="fas fa-user-graduate"></i> Autor(es)
                            </label>
                            <input type="text" id="autor" name="autor" class="form-control-edit" value="<?= htmlspecialchars($tesis['nombre_autor'] ?? '') ?>" required>
                        </div>

                        <div class="form-grid-edit">
                            <div class="form-group-edit">
                                <label for="asesor_interno" class="form-label-edit">
                                    <i class="fas fa-chalkboard-teacher"></i> Asesor Interno
                                </label>
                                <input type="text" id="asesor_interno" name="asesor_interno" class="form-control-edit" value="<?= htmlspecialchars($tesis['asesor_interno'] ?? '') ?>">
                            </div>
                            <div class="form-group-edit">
                                <label for="asesor_externo" class="form-label-edit">
                                    <i class="fas fa-user-tie"></i> Asesor Externo
                                </label>
                                <input type="text" id="asesor_externo" name="asesor_externo" class="form-control-edit" value="<?= htmlspecialchars($tesis['asesor_externo'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-grid-edit">
                            <div class="form-group-edit">
                                <label for="fecha_publicacion" class="form-label-edit required">
                                    <i class="fas fa-calendar-alt"></i> Fecha de la Tesis
                                </label>
                                <input type="date" id="fecha_publicacion" name="fecha_publicacion" class="form-control-edit" value="<?= htmlspecialchars($tesis['fecha_publicacion'] ?? '') ?>" required>
                            </div>
                            <div class="form-group-edit">
                                <label for="fecha_subida" class="form-label-edit">
                                    <i class="fas fa-upload"></i> Fecha de Subida
                                </label>
                                <input type="date" id="fecha_subida" name="fecha_subida" class="form-control-edit" value="<?= htmlspecialchars(substr($tesis['fecha_subida'] ?? '',0,10)) ?>" disabled>
                            </div>
                        </div>

                        <div class="form-group-edit">
                            <label for="resumen" class="form-label-edit required">
                                <i class="fas fa-align-left"></i> Resumen
                            </label>
                            <textarea id="resumen" name="resumen" rows="4" class="form-control-edit" required><?= htmlspecialchars($tesis['resumen'] ?? '') ?></textarea>
                        </div>

                        <div class="form-grid-edit">
                            <div class="form-group-edit">
                                <label class="form-label-edit required">
                                    <i class="fas fa-folder-open"></i> Categoría Académica
                                </label>
                                <select id="categoria" name="categoria" class="form-control-edit" required>
                                    <option value="">Selecciona...</option>
                                    <?php if (!empty($categorias)): foreach ($categorias as $c): ?>
                                        <option value="<?= (int)$c['id_categoria'] ?>" <?= ((int)($tesis['id_categoria'] ?? 0) === (int)$c['id_categoria']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>
                            <div class="form-group-edit">
                                <label class="form-label-edit required">
                                    <i class="fas fa-user-tag"></i> Tipo de Autor
                                </label>
                                <select id="tipo" name="tipo" class="form-control-edit" required>
                                    <option value="">Selecciona...</option>
                                    <?php if (!empty($tipos)): foreach ($tipos as $t): ?>
                                        <option value="<?= (int)$t['id_tipo'] ?>" <?= ((int)($tesis['id_rol_autor'] ?? 0) === (int)$t['id_tipo']) ? 'selected' : '' ?>><?= htmlspecialchars($t['tipo']) ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group-edit">
                            <label for="palabras_clave" class="form-label-edit">
                                <i class="fas fa-tags"></i> Palabras Clave
                            </label>
                            <textarea id="palabras_clave" name="palabras_clave" rows="2" class="form-control-edit" placeholder="Separadas por comas"><?= htmlspecialchars($tesis['palabras_clave'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group-edit">
                            <label for="id_estado" class="form-label-edit">
                                <i class="fas fa-toggle-on"></i> Estado
                            </label>
                            <select id="id_estado" name="id_estado" class="form-control-edit">
                                <?php
                                // Cargar estados desde BD
                                $estados = [];
                                try {
                                    $db = (function(){ require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/config/connect_db.php'; return Conectar::conexion(); })();
                                    $r = $db->query('SELECT id_estado, descripcion FROM estado_tesis ORDER BY id_estado ASC'); if ($r) while ($rr = $r->fetch_assoc()) $estados[] = $rr;
                                } catch (Throwable $e) {}
                                foreach ($estados as $e): ?>
                                    <option value="<?= (int)$e['id_estado'] ?>" <?= ((int)($tesis['id_estado'] ?? 0) === (int)$e['id_estado']) ? 'selected' : '' ?>><?= htmlspecialchars($e['descripcion']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="preview-section-edit">
                        <div class="section-header-edit">
                            <i class="fas fa-eye"></i>
                            <h3>Vista Previa y Estado</h3>
                        </div>
                        <div class="preview-content-edit">
                            <?php if (!empty($tesis['ruta_archivo_pdf'])): ?>
                                <div class="pdf-preview-box">
                                    <embed src="/repositorio/uploads/tesis/<?= urlencode($tesis['ruta_archivo_pdf']) ?>#toolbar=0&navpanes=0&scrollbar=1" type="application/pdf" width="100%" height="450px" />
                                </div>
                            <?php else: ?>
                                <div class="no-pdf-message">
                                    <i class="fas fa-file-pdf"></i>
                                    <p>No hay PDF asociado</p>
                                </div>
                            <?php endif; ?>
                            <div class="info-cards-edit">
                                <div class="info-card-edit">
                                    <i class="fas fa-hashtag"></i>
                                    <div>
                                        <span class="info-label">ID de Tesis</span>
                                        <span class="info-value"><?= htmlspecialchars($tesis['id_tesis'] ?? '') ?></span>
                                    </div>
                                </div>
                                <div class="info-card-edit">
                                    <i class="fas fa-user"></i>
                                    <div>
                                        <span class="info-label">Subido por</span>
                                        <span class="info-value"><?= htmlspecialchars($tesis['nombre_usuario'] ?? '') ?></span>
                                    </div>
                                </div>
                                <div class="info-card-edit">
                                    <i class="fas fa-info-circle"></i>
                                    <div>
                                        <span class="info-label">Estado actual</span>
                                        <span class="badge-status <?= ($tesis['id_estado']==1? 'status-approved': ($tesis['id_estado']==2?'status-pending':($tesis['id_estado']==3?'status-rejected':'status-review'))) ?>">
                                            <?= htmlspecialchars($tesis['estado_descripcion'] ?? '') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="action-footer-edit">
                    <div class="action-buttons-edit">
                        <a href="GestionarTesis.php" class="btn-cancel-edit">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn-save-edit">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php include __DIR__ . '/pie.php'; ?>
</body>
</html>
