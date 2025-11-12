<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$usuario = $_SESSION['usuario'] ?? null;
$detalle = null;
if (!isset($tesis)) {
    try {
        require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesisLista.php';
        $mdl = new ModeloTesisLista();
        // Si se solicita un id, obtenemos el detalle
        if (!empty($_GET['id'])) {
            $detalle = $mdl->obtenerTesisPorId((int)$_GET['id']);
            if (!$detalle) {
                $errorCargaTesis = 'Tesis no encontrada';
                $tesis = [];
            } else {
                // Mostramos directamente la vista detalle
                $tesis = null; // indicar que no renderizar listado
            }
        } else {
            $q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
            if ($q !== '') {
                $tesis = $mdl->buscarTesisAprobadas($q);
            } else {
                $tesis = $mdl->obtenerTesisAprobadas();
            }
        }
        unset($mdl);
    } catch (Throwable $e) {
        $tesis = [];
        $errorCargaTesis = $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Tesis - Repositorio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/encabezado.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/solicitudes.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/verTesis.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/comentarios_premium.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/verTesis_comentarios.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include __DIR__ . '/encabezado.php'; ?>
    
    <div class="admin-main-wrapper">
        <div class="admin-container">
            <!-- Título Principal - Formato Solicitudes -->
            <h2 class="solicitudes-title">
                <i class="fas fa-graduation-cap"></i> Repositorio de Tesis
            </h2>
            
            <header class="text-center mb-5">
                <p class="page-subtitle">Explora los proyectos de investigación aprobados de la institución.</p>
            <form id="form-buscar" class="row g-2 justify-content-center mt-3" method="get" action="/repositorio/vista/verTesis.php" autocomplete="off">
                <div class="col-12 col-md-8 col-lg-7">
                    <div class="input-group input-group-lg live-search-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input id="input-buscar" type="text" class="form-control" name="q" placeholder="Buscar por título, autor, categoría, palabras clave..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" />
                        <button class="btn btn-primary d-none d-md-inline" type="submit">Buscar</button>
                    </div>
                </div>
            </form>
            <?php if (!empty($_GET['q'])): ?>
                <div class="mt-2 text-muted">Resultados para: <strong><?= htmlspecialchars($_GET['q']) ?></strong></div>
            <?php endif; ?>
        </header>

        <?php if (!empty($_GET['id']) && is_array($detalle) && !empty($detalle)): ?>
            <div class="detalle-header mb-3 detalle-header-custom">
                <h1 class="titulo-tesis-principal">
                    <?= htmlspecialchars($detalle['titulo'] ?? 'Título No Disponible') ?>
                </h1>
                <div class="detalle-badges">
                    <span class="badge bg-primary"><?= htmlspecialchars($detalle['nombre_categoria'] ?? 'General') ?></span>
                    <span class="badge bg-secondary"><?= htmlspecialchars($detalle['rol_autor'] ?? '') ?></span>
                </div>
            </div>

            <div class="row gy-3">
                <div class="col-12 col-md-4 order-md-1">
                    <aside>
                        <div class="card p-0 mb-3 card-preview">
                            <div class="card-header-preview">
                                <h5>
                                    <i class="bi bi-eye"></i>Vista Previa
                                </h5>
                            </div>
                            <div class="card-body-preview">
                                <?php if (!empty($detalle['ruta_archivo_pdf'] ?? null)): ?>
                                    <div class="pdf-embed pdf-embed-custom">
                                        <embed src="/repositorio/vista/servir_pdf.php?id=<?= (int)($detalle['id_tesis'] ?? 0) ?>" type="application/pdf" width="100%" height="100%" />
                                    </div>
                                <?php elseif (!empty($detalle['imagenes'] ?? null)): ?>
                                    <?php foreach ($detalle['imagenes'] as $img): ?>
                                        <img src="<?= htmlspecialchars($img) ?>" alt="preview" class="img-fluid mb-3 preview-img">
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-muted p-4 text-center no-preview">
                                        <i class="bi bi-file-pdf"></i>
                                        <p class="mt-3 mb-0">No hay vista previa disponible</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card p-3 mt-3 metadatos-card">
                                <h6 class="mb-2">
                                    <i class="fas fa-info-circle me-1"></i>Metadatos técnicos
                                </h6>
                                <ul class="mb-0">
                                    <li><strong>Páginas:</strong> <?= htmlspecialchars($detalle['paginas_totales'] ?? 'N/A') ?></li>
                                    <li><strong>Tamaño:</strong> <?php
                                        $size = $detalle['tamano_archivo'] ?? null;
                                        if ($size === null || $size === '') echo 'N/A'; else echo number_format(((float)$size) / (1024*1024), 2) . ' MB';
                                    ?></li>
                                </ul>
                            </div>
                        </div>
                    </aside>
                </div>

                <div class="col-12 col-md-8 order-md-2">
                    <div class="card p-0 mb-3 card-detalles">
                        <div class="card-header-detalles">
                            <h5>
                                <i class="fas fa-info-circle me-2"></i>Detalles de la Tesis
                            </h5>
                        </div>
                        <div class="card-body-detalles">
                            <section class="mb-4 section-detalles">
                                <h6 class="mb-3">
                                    <i class="fas fa-file-alt me-1"></i>Resumen
                                </h6>
                                <p><?= nl2br(htmlspecialchars($detalle['resumen'] ?? 'No disponible')) ?></p>
                            </section>
                            <section class="mb-4 section-detalles">
                                <h6 class="mb-3">
                                    <i class="fas fa-list me-1"></i>Información adicional
                                </h6>
                                <div class="info-adicional">
                                    <p><strong>Autor:</strong> <?= htmlspecialchars($detalle['nombre_autor'] ?? 'Anónimo') ?></p>
                                    <p><strong>Asesor interno:</strong> <?= htmlspecialchars($detalle['asesor_interno'] ?? 'No especificado') ?></p>
                                    <p><strong>Asesor externo:</strong> <?= htmlspecialchars($detalle['asesor_externo'] ?? 'No especificado') ?></p>
                                    <p><strong>Palabras clave:</strong> <?= htmlspecialchars($detalle['palabras_clave'] ?? 'N/A') ?></p>
                                    
                                    <p><strong>Fecha de publicación:</strong> <?= htmlspecialchars((($detalle['fecha_publicacion'] ?? null) && $detalle['fecha_publicacion'] !== '0000-00-00') ? $detalle['fecha_publicacion'] : 'N/A') ?></p>
                                    
                                    <p><strong>Categoría:</strong> <?= htmlspecialchars($detalle['nombre_categoria'] ?? 'N/A') ?></p>
                                    <p><strong>Tesis subida por:</strong> <?= htmlspecialchars($detalle['nombre_usuario'] ?? ($detalle['id_usuario_sube'] ?? 'N/A')) ?></p>
                                    <p><strong>Fecha de subida:</strong> <?= htmlspecialchars($detalle['fecha_subida'] ?? 'N/A') ?></p>
                                </div>
                            </section>
                            <div class="d-flex flex-wrap gap-3 justify-content-center">
                                <a href="/repositorio/uploads/tesis/<?= rawurlencode($detalle['ruta_archivo_pdf'] ?? '') ?>" class="btn btn-lg btn-primary px-4 py-2 shadow-sm btn-custom" download>
                                    <i class="bi bi-download me-2"></i> Descargar PDF
                                </a>
                                <?php if ($usuario): ?>
                                    <button type="button" class="btn btn-lg btn-outline-danger px-4 py-2 shadow-sm btn-custom" id="btn-favorito" data-tesis-id="<?= (int)($detalle['id_tesis'] ?? 0) ?>">
                                        <i class="fas fa-heart me-2" id="icon-favorito"></i> <span id="text-favorito">Agregar a Favoritos</span>
                                    </button>
                                <?php endif; ?>
                                <a href="/repositorio/vista/verTesis.php" class="btn btn-lg btn-outline-secondary px-4 py-2 shadow-sm btn-custom">
                                    <i class="fas fa-arrow-left me-2"></i> Volver al listado
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- SISTEMA DE COMENTARIOS ULTRA SIMPLE -->
                    <?php if (isset($_SESSION['usuario'])): ?>
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5><i class="fas fa-comments me-2"></i>Comentarios</h5>
                        </div>
                        <div class="card-body">
                            <!-- Formulario -->
                            <form id="form-comentario" class="mb-4">
                                <textarea id="comentario-texto" class="form-control mb-2" placeholder="Escribe tu comentario..." required></textarea>
                                <button type="submit" class="btn btn-primary">Publicar</button>
                            </form>
                            
                            <!-- Lista de comentarios -->
                            <div id="comentarios-lista">
                                <div class="text-muted">Cargando comentarios...</div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif (empty($tesis)): ?>
            <div class="alert alert-info text-center">
                <?php if (!empty($_GET['q'])): ?>
                    No se encontraron tesis para "<?= htmlspecialchars($_GET['q']) ?>".
                <?php else: ?>
                    Aún no hay tesis disponibles en el repositorio.
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div id="resultado-lista" class="row g-4">
                <?php foreach ($tesis as $t): ?>
                    <?php
                        // Preparar previews por imágenes si existen
                        $previewImgs = [];
                        // Usar ?? '' para evitar el Warning si $t['ruta_archivo_pdf'] es null
                        $base = pathinfo($t['ruta_archivo_pdf'] ?? '', PATHINFO_FILENAME);
                        if ($base) {
                            $imgDir = rtrim($_SERVER['DOCUMENT_ROOT'], "\\/") . '/repositorio/uploads/imagenes_tesis';
                            if (is_dir($imgDir)) {
                                $files = glob($imgDir . '/pdf_page_' . $base . '_*');
                                if ($files) {
                                    natcasesort($files);
                                    $files = array_slice(array_values($files), 0, 3); // primeras 3 páginas
                                    foreach ($files as $f) {
                                        $previewImgs[] = '/repositorio/uploads/imagenes_tesis/' . basename($f);
                                    }
                                }
                            }
                        }
                    ?>
                    <div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch resultado-item">
                        <article class="tesis-card">
                            <div class="card-content">
                                <header class="card-header">
                                    <span class="tesis-categoria"><?= htmlspecialchars($t['nombre_categoria'] ?? 'General') ?></span>
                                    <h2 class="tesis-titulo mt-2"><?= htmlspecialchars($t['titulo'] ?? 'Sin Título') ?></h2>
                                </header>
                                
                                <div class="preview-box">
                                    <?php if (!empty($previewImgs)): ?>
                                        <div class="preview-images">
                                            <?php foreach ($previewImgs as $pi): ?>
                                                <img src="<?= htmlspecialchars($pi) ?>" alt="Previsualización PDF" loading="lazy">
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="preview-embed">
                                            <embed src="/repositorio/vista/servir_pdf.php?id=<?= (int)($t['id_tesis'] ?? 0) ?>#page=1&zoom=page-width&toolbar=0" type="application/pdf" width="100%" height="100%">
                                            <div class="preview-gradient"></div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <p class="tesis-resumen">
                                    <?= htmlspecialchars(mb_substr($t['resumen'] ?? '', 0, 80)) ?>...
                                </p>
                                <footer class="card-footer mt-auto">
                                    <div class="tesis-meta">
                                        <span><i class="bi bi-person-fill"></i> <?= htmlspecialchars($t['nombre_autor'] ?? 'Anónimo') ?></span>
                                        <span><i class="bi bi-calendar-fill"></i> 
                                            <?php 
                                            // LÍNEA CORREGIDA (anterior línea 402)
                                            if (!empty($t['fecha_publicacion'] ?? null) && $t['fecha_publicacion'] !== '0000-00-00') {
                                                $dt = date_create($t['fecha_publicacion']);
                                                echo htmlspecialchars($dt ? date_format($dt, 'Y') : 'N/A');
                                            } else { echo 'N/A'; }
                                            ?>
                                        </span>
                                    </div>
                                    <div class="tesis-acciones">
                                        <a href="/repositorio/vista/verTesis.php?id=<?= (int)($t['id_tesis'] ?? 0) ?>" class="btn-action btn-details" title="Ver Detalles">
                                            <i class="bi bi-eye-fill"></i> Ver más
                                        </a>
                                    </div>
                                </footer>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        </div> <!-- Fin admin-container -->
    </div> <!-- Fin admin-main-wrapper -->

    <?php include __DIR__ . '/pie.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Variables globales mejoradas
    let tesisId = <?= (int)($detalle['id_tesis'] ?? 0) ?>;
    let usuarioLogueado = <?= isset($_SESSION['usuario']) ? 'true' : 'false' ?>;
    let nombreUsuario = '<?= addslashes($_SESSION['nombre'] ?? $_SESSION['usuario'] ?? '') ?>';

    console.log('Iniciando sistema de comentarios y favoritos');
    console.log('Tesis ID:', tesisId);
    console.log('Usuario logueado:', usuarioLogueado);
    console.log('Nombre usuario:', nombreUsuario);

    // Función mejorada para cargar comentarios
    function cargarComentarios() {
        if (!usuarioLogueado || tesisId <= 0) {
            console.log('No se pueden cargar comentarios: usuario no logueado o ID inválido');
            return;
        }
        
        const container = document.getElementById('comentarios-lista');
        if (!container) {
            console.error('Contenedor de comentarios no encontrado');
            return;
        }

        // Mostrar loading
        container.innerHTML = `
            <div class="loading-comentarios">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Cargando comentarios...</span>
                </div>
                <p class="mt-2 text-muted">Cargando comentarios...</p>
            </div>
        `;
        
        fetch(`/repositorio/controlador/api.php?accion=obtener&id_tesis=${tesisId}`)
            .then(response => {
                console.log('Respuesta recibida:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Datos de comentarios:', data);
                if (data.success) {
                    mostrarComentarios(data.comentarios);
                } else {
                    throw new Error(data.error || 'Error desconocido al cargar comentarios');
                }
            })
            .catch(error => {
                console.error('Error al cargar comentarios:', error);
                container.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Error al cargar los comentarios: ${error.message}
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="cargarComentarios()">
                            <i class="fas fa-redo me-1"></i>Reintentar
                        </button>
                    </div>
                `;
            });
    }

    // Función mejorada para mostrar comentarios
    function mostrarComentarios(comentarios) {
        const container = document.getElementById('comentarios-lista');
        
        if (!comentarios || comentarios.length === 0) {
            container.innerHTML = `
                <div class="sin-comentarios">
                    <div class="empty-state">
                        <i class="fas fa-comment-slash"></i>
                        <h6>No hay comentarios aún</h6>
                        <p>Sé el primero en comentar esta tesis y compartir tu opinión académica</p>
                    </div>
                </div>
            `;
            return;
        }

        let html = '<div class="comentarios-container">';
        comentarios.forEach((comentario, index) => {
            try {
                const fecha = new Date(comentario.fecha_comentario);
                const fechaFormateada = fecha.toLocaleDateString('es-ES', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });

                const fechaRelativa = getRelativeTime(fecha);
                const nombreComentario = comentario.nombre_usuario || 'Usuario Anónimo';
                const iniciales = nombreComentario.split(' ')
                    .map(n => n.charAt(0))
                    .join('')
                    .toUpperCase()
                    .substr(0, 2);

                const esPropio = usuarioLogueado && nombreComentario === nombreUsuario;
                const avatarColor = getAvatarColor(nombreComentario);

                html += `
                    <div class="comentario-item ${index === 0 ? 'comentario-nuevo' : ''}" 
                         data-comentario-id="${comentario.id_comentario}"
                         style="--index: ${index}">
                        <div class="comentario-card">
                            <div class="comentario-header">
                                <div class="comentario-autor">
                                    <div class="usuario-avatar" style="background: ${avatarColor}">
                                        ${iniciales}
                                    </div>
                                    <div class="usuario-info">
                                        <div class="usuario-nombre">${nombreComentario}</div>
                                        <div class="comentario-meta">
                                            <span class="comentario-fecha" title="${fechaFormateada}">
                                                <i class="fas fa-clock"></i>${fechaRelativa}
                                            </span>
                                            ${esPropio ? '<span class="badge-autor">Mi comentario</span>' : ''}
                                        </div>
                                    </div>
                                </div>
                                ${esPropio ? `
                                    <div class="comentario-acciones">
                                        <button type="button" class="btn-eliminar-comentario" 
                                                onclick="eliminarComentario(${comentario.id_comentario})" 
                                                title="Eliminar mi comentario">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                ` : ''}
                            </div>
                            <div class="comentario-contenido">
                                <p class="comentario-texto">${formatearTextoComentario(comentario.comentario)}</p>
                            </div>
                            <div class="comentario-footer">
                                <div class="comentario-interacciones">
                                    <button type="button" class="btn-like" onclick="likeComentario(${comentario.id_comentario})">
                                        <i class="far fa-thumbs-up"></i>
                                        <span>Me gusta</span>
                                    </button>
                                    <button type="button" class="btn-reply" onclick="responderComentario(${comentario.id_comentario})">
                                        <i class="fas fa-reply"></i>
                                        <span>Responder</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } catch (error) {
                console.error('Error al procesar comentario:', error, comentario);
            }
        });
        html += '</div>';

        container.innerHTML = html;
        
        // Animar la entrada de comentarios nuevos
        setTimeout(() => {
            const comentariosNuevos = container.querySelectorAll('.comentario-nuevo');
            comentariosNuevos.forEach(el => {
                el.classList.add('comentario-visible');
                el.classList.remove('comentario-nuevo');
            });
        }, 100);
    }

    // Función para obtener tiempo relativo
    function getRelativeTime(fecha) {
        const ahora = new Date();
        const diff = ahora - fecha;
        const segundos = Math.floor(diff / 1000);
        const minutos = Math.floor(segundos / 60);
        const horas = Math.floor(minutos / 60);
        const dias = Math.floor(horas / 24);
        
        if (segundos < 60) return 'Hace un momento';
        if (minutos < 60) return `Hace ${minutos} min`;
        if (horas < 24) return `Hace ${horas}h`;
        if (dias < 7) return `Hace ${dias} días`;
        return fecha.toLocaleDateString('es-ES');
    }

    // Función para generar color de avatar
    function getAvatarColor(nombre) {
        const colores = [
            '#3498db', '#e74c3c', '#2ecc71', '#f39c12', 
            '#9b59b6', '#1abc9c', '#34495e', '#e67e22',
            '#95a5a6', '#16a085', '#27ae60', '#2980b9'
        ];
        let hash = 0;
        for (let i = 0; i < nombre.length; i++) {
            hash = nombre.charCodeAt(i) + ((hash << 5) - hash);
        }
        return colores[Math.abs(hash) % colores.length];
    }

    // Función para formatear texto del comentario
    function formatearTextoComentario(texto) {
        // Escapar HTML y preservar saltos de línea
        return texto
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\n/g, '<br>');
    }

    // Funciones placeholder para interacciones futuras
    function likeComentario(comentarioId) {
        console.log('Like comentario:', comentarioId);
        // TODO: Implementar funcionalidad de like
    }

    function responderComentario(comentarioId) {
        console.log('Responder comentario:', comentarioId);
        // TODO: Implementar funcionalidad de respuesta
    }

    // Función mejorada para agregar comentario
    function agregarComentario(event) {
        event.preventDefault();
        
        const comentarioTexto = document.getElementById('comentario-texto');
        const btnSubmit = event.target.querySelector('button[type="submit"]');
        
        if (!comentarioTexto || !btnSubmit) {
            console.error('Elementos del formulario no encontrados');
            return;
        }

        const texto = comentarioTexto.value.trim();
        
        if (!texto) {
            mostrarAlerta('Por favor, escribe un comentario antes de enviarlo', 'warning');
            comentarioTexto.focus();
            return;
        }

        if (texto.length > 500) {
            mostrarAlerta('El comentario no puede exceder los 500 caracteres', 'danger');
            comentarioTexto.focus();
            return;
        }

        // Deshabilitar botón mientras se envía
        const btnTextOriginal = btnSubmit.innerHTML;
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enviando...';

        const formData = new FormData();
        formData.append('action', 'agregar_comentario');
        formData.append('tesis_id', tesisId);
        formData.append('comentario', texto);

        fetch('/repositorio/controlador/api_comentarios_favoritos.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                comentarioTexto.value = '';
                mostrarAlerta('Comentario agregado exitosamente', 'success');
                cargarComentarios(); // Recargar comentarios
            } else {
                throw new Error(data.error || 'Error desconocido al agregar comentario');
            }
        })
        .catch(error => {
            console.error('Error al agregar comentario:', error);
            mostrarAlerta('Error al agregar el comentario: ' + error.message, 'danger');
        })
        .finally(() => {
            // Restaurar botón
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = btnTextOriginal;
        });
    }

    // Función mejorada para eliminar comentario
    function eliminarComentario(comentarioId) {
        if (!comentarioId || comentarioId <= 0) {
            console.error('ID de comentario inválido');
            return;
        }

        if (!confirm('¿Estás seguro de que quieres eliminar este comentario? Esta acción no se puede deshacer.')) {
            return;
        }

        const formData = new FormData();
        formData.append('action', 'eliminar_comentario');
        formData.append('comentario_id', comentarioId);

        fetch('/repositorio/controlador/api_comentarios_favoritos.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                mostrarAlerta('Comentario eliminado exitosamente', 'success');
                cargarComentarios(); // Recargar comentarios
            } else {
                throw new Error(data.error || 'Error desconocido al eliminar comentario');
            }
        })
        .catch(error => {
            console.error('Error al eliminar comentario:', error);
            mostrarAlerta('Error al eliminar el comentario: ' + error.message, 'danger');
        });
    }

    // Función mejorada para manejar favoritos
    function toggleFavorito() {
        const btnFavorito = document.getElementById('btn-favorito');
        const iconFavorito = document.getElementById('icon-favorito');
        const textFavorito = document.getElementById('text-favorito');

        if (!btnFavorito || !iconFavorito || !textFavorito) {
            console.error('Elementos del botón de favorito no encontrados');
            return;
        }

        // Deshabilitar botón mientras se procesa
        const btnTextOriginal = textFavorito.textContent;
        btnFavorito.disabled = true;
        textFavorito.textContent = 'Procesando...';

        const formData = new FormData();
        formData.append('action', 'toggle_favorito');
        formData.append('tesis_id', tesisId);

        fetch('/repositorio/controlador/api_comentarios_favoritos.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                actualizarEstadoFavorito(data.is_favorite);
                mostrarAlerta(data.message, 'success');
            } else {
                throw new Error(data.error || 'Error desconocido al procesar favorito');
            }
        })
        .catch(error => {
            console.error('Error al procesar favorito:', error);
            mostrarAlerta('Error al procesar favorito: ' + error.message, 'danger');
            textFavorito.textContent = btnTextOriginal;
        })
        .finally(() => {
            btnFavorito.disabled = false;
        });
    }

    // Función para actualizar estado visual del favorito
    function actualizarEstadoFavorito(esFavorito) {
        const btnFavorito = document.getElementById('btn-favorito');
        const iconFavorito = document.getElementById('icon-favorito');
        const textFavorito = document.getElementById('text-favorito');

        if (esFavorito) {
            btnFavorito.classList.remove('btn-outline-danger');
            btnFavorito.classList.add('btn-danger');
            iconFavorito.className = 'fas fa-heart';
            textFavorito.textContent = 'Es tu favorito';
        } else {
            btnFavorito.classList.remove('btn-danger');
            btnFavorito.classList.add('btn-outline-danger');
            iconFavorito.className = 'far fa-heart';
            textFavorito.textContent = 'Marcar como favorito';
        }
    }

    // Función mejorada para mostrar alertas
    function mostrarAlerta(mensaje, tipo = 'info') {
        // Eliminar alertas existentes
        const alertasExistentes = document.querySelectorAll('.alert-floating');
        alertasExistentes.forEach(alerta => alerta.remove());

        // Crear nueva alerta
        const alerta = document.createElement('div');
        alerta.className = `alert alert-${tipo} alert-floating`;
        alerta.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            transform: translateX(120%);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            backdrop-filter: blur(10px);
        `;

        const iconos = {
            'success': 'fas fa-check-circle',
            'danger': 'fas fa-exclamation-triangle',
            'warning': 'fas fa-exclamation-circle',
            'info': 'fas fa-info-circle'
        };

        alerta.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="${iconos[tipo] || iconos.info} me-2"></i>
                <span class="flex-grow-1">${mensaje}</span>
                <button type="button" class="btn-close btn-close-white ms-2" 
                        onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        document.body.appendChild(alerta);

        // Animar entrada
        setTimeout(() => {
            alerta.style.transform = 'translateX(0)';
        }, 100);

        // Auto-ocultar después de 5 segundos
        setTimeout(() => {
            if (alerta.parentElement) {
                alerta.style.transform = 'translateX(120%)';
                setTimeout(() => alerta.remove(), 400);
            }
        }, 5000);
    }

    // Función para animar elementos al entrar en vista
    function animarElementosEnVista() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('comentario-visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '50px'
        });

        document.querySelectorAll('.comentario-item').forEach(el => {
            observer.observe(el);
        });
    }

    // Función para destacar comentario recién agregado
    function destacarComentarioNuevo() {
        const comentarioNuevo = document.querySelector('.comentario-nuevo');
        if (comentarioNuevo) {
            comentarioNuevo.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
            
            setTimeout(() => {
                comentarioNuevo.classList.add('comentario-destacado');
                setTimeout(() => {
                    comentarioNuevo.classList.remove('comentario-destacado');
                }, 3000);
            }, 500);
        }
    }

    // Inicialización al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM cargado, inicializando sistema de comentarios');
        
        // Cargar comentarios si el usuario está logueado
        if (usuarioLogueado && tesisId > 0) {
            cargarComentarios();
            cargarEstadoFavorito();
        }

        // Configurar auto-resize del textarea
        const textarea = document.getElementById('comentario-texto');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });
        }

        // Animaciones iniciales
        setTimeout(animarElementosEnVista, 500);
    });
            btnFavorito.classList.add('btn-favorito-activo');
            btnFavorito.classList.remove('btn-outline-danger');
            iconFavorito.className = 'fas fa-heart me-2';
            textFavorito.textContent = 'En Favoritos';
        } else {
            btnFavorito.classList.remove('btn-favorito-activo');
            btnFavorito.classList.add('btn-outline-danger');
            iconFavorito.className = 'far fa-heart me-2';
            textFavorito.textContent = 'Agregar a Favoritos';
        }
    }

    // Función para verificar estado inicial del favorito
    function verificarFavorito() {
        if (!usuarioLogueado || tesisId <= 0) return;

        fetch(`/repositorio/controlador/api_comentarios_favoritos.php?action=verificar_favorito&tesis_id=${tesisId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    actualizarEstadoFavorito(data.is_favorite);
                }
            })
            .catch(error => {
                console.error('Error al verificar favorito:', error);
            });
    }

    // Función para mostrar alertas
    function mostrarAlerta(mensaje, tipo = 'info') {
        const alertContainer = document.querySelector('.comentario-form');
        if (!alertContainer) return;

        // Remover alertas anteriores
        const alertasAnteriores = alertContainer.querySelectorAll('.alert');
        alertasAnteriores.forEach(alerta => alerta.remove());

        const alert = document.createElement('div');
        alert.className = `alert alert-${tipo} alert-dismissible fade show`;
        alert.innerHTML = `
            <i class="fas fa-${tipo === 'success' ? 'check-circle' : tipo === 'danger' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        alertContainer.insertBefore(alert, alertContainer.firstChild);
        
        // Auto-remove alert after 5 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }

    // Inicialización mejorada
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM cargado, inicializando funcionalidades...');

        if (usuarioLogueado && tesisId > 0) {
            // Configurar eventos
            const formComentario = document.getElementById('form-comentario');
            if (formComentario) {
                formComentario.addEventListener('submit', agregarComentario);
                console.log('Formulario de comentarios configurado');
            }

            const btnFavorito = document.getElementById('btn-favorito');
            if (btnFavorito) {
                btnFavorito.addEventListener('click', toggleFavorito);
                console.log('Botón de favorito configurado');
            }

            // Cargar datos iniciales
            console.log('Cargando datos iniciales...');
            cargarComentarios();
            verificarFavorito();
        } else {
            console.log('Usuario no logueado o ID de tesis inválido, funcionalidades deshabilitadas');
        }
    });
    </script>
</body>

<script>
// COMENTARIOS ULTRA SIMPLE
const tesisId = <?= (int)($detalle['id_tesis'] ?? 0) ?>;

// Cargar comentarios al inicio
if (tesisId > 0) {
    cargarComentarios();
    cargarFavorito();
}

// Formulario de comentario
document.getElementById('form-comentario')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const textarea = document.getElementById('comentario-texto');
    const comentario = textarea.value.trim();
    
    if (!comentario) return;
    
    const formData = new FormData();
    formData.append('accion', 'agregar');
    formData.append('id_tesis', tesisId);
    formData.append('comentario', comentario);
    
    fetch('/repositorio/controlador/api.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            textarea.value = '';
            cargarComentarios();
            alert('Comentario agregado');
        } else {
            alert('Error: ' + data.error);
        }
    });
});

// Cargar comentarios
function cargarComentarios() {
    fetch(`/repositorio/controlador/api.php?accion=obtener&id_tesis=${tesisId}`)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                mostrarComentarios(data.comentarios);
            }
        });
}

// Mostrar comentarios
function mostrarComentarios(comentarios) {
    const container = document.getElementById('comentarios-lista');
    if (!comentarios.length) {
        container.innerHTML = '<div class="text-muted">No hay comentarios</div>';
        return;
    }
    
    let html = '';
    comentarios.forEach(c => {
        html += `
            <div class="border-bottom pb-2 mb-2">
                <strong>${c.nombre || 'Usuario'}</strong>
                <small class="text-muted d-block">${new Date(c.fecha).toLocaleDateString()}</small>
                <p class="mb-0">${c.comentario}</p>
            </div>
        `;
    });
    container.innerHTML = html;
}

// Favorito
document.getElementById('btn-favorito')?.addEventListener('click', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('accion', 'favorito_toggle');
    formData.append('id_tesis', tesisId);
    
    fetch('/repositorio/controlador/api.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            cargarFavorito();
            alert(data.resultado === 'agregado' ? 'Agregado a favoritos' : 'Eliminado de favoritos');
        }
    });
});

// Cargar estado favorito
function cargarFavorito() {
    fetch(`/repositorio/controlador/api.php?accion=favorito_check&id_tesis=${tesisId}`)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const btn = document.getElementById('btn-favorito');
                const text = document.getElementById('text-favorito');
                if (btn && text) {
                    if (data.es_favorito) {
                        btn.className = 'btn btn-lg btn-danger px-4 py-2 shadow-sm btn-custom';
                        text.textContent = 'Quitar de Favoritos';
                    } else {
                        btn.className = 'btn btn-lg btn-outline-danger px-4 py-2 shadow-sm btn-custom';
                        text.textContent = 'Agregar a Favoritos';
                    }
                }
            }
        });
}
</script>

</body>
</html>