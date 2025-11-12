<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: /repositorio/vista/login.php");
    exit;
}

// Fallback para cargar datos si no vienen del controlador
if (empty($categorias) || empty($tipos)) {
    try {
        require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesis.php';
        $modelo_fallback = new ModeloTesis();
        if (empty($categorias)) $categorias = $modelo_fallback->obtenerCategorias();
        if (empty($tipos)) $tipos = $modelo_fallback->obtenerTiposAutor();
    } catch (Throwable $e) {
        $categorias = $categorias ?? [];
        $tipos = $tipos ?? [];
    }
}

include __DIR__ . '/encabezado.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Tesis - Repositorio Académico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/solicitudes.css">
    <link rel="stylesheet" href="/repositorio/estilos/subirtesis.css">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css">
</head>
<body>
    <div class="main-content">
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'subido' && isset($_GET['id'])): ?>
            <div class="alert alert-success" style="margin:10px;">La tesis se ha subido satisfactoriamente. ID: <?= htmlspecialchars((int)$_GET['id']) ?></div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'error'): ?>
            <div class="alert alert-danger" style="margin:10px;">Error al subir: <?= htmlspecialchars($_GET['details'] ?? 'Error desconocido') ?></div>
        <?php endif; ?>
        
        <!-- Título Principal - Formato Solicitudes -->
        <div class="admin-main-wrapper">
            <div class="admin-container">
                <h2 class="solicitudes-title">
                    <i class="fas fa-cloud-upload-alt"></i> Subir Nueva Tesis
                </h2>

        <div class="unified-container">
            <form id="formSubirTesis" action="/repositorio/controlador/controladorSubirTesis.php" method="post" enctype="multipart/form-data">
                <div class="card-footer">
                    <div class="progress-container">
                        <span id="progressText">0%</span>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width:0%; transition:width 600ms ease;"></div>
                        </div>
                    </div>
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary-custom">
                            <span id="btnIcon" class="fas fa-eye"></span> <span id="btnText">Previsualizar</span>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="form-column">
                        <h3 class="column-title"><i class="fas fa-edit"></i> Información del Documento</h3>
                        
                        <div class="form-group">
                            <label class="form-label required">Archivo de la Tesis</label>
                            <div class="file-drop-zone" id="dropZone" role="button">
                                <div id="dropContent">
                                    <i class="fas fa-file-pdf upload-icon"></i>
                                    <p>Arrastra un PDF o <strong>haz clic</strong></p>
                                    <small class="text-muted">Máximo: 50MB</small>
                                </div>
                                <div id="pdfPreview" style="display:none; margin-top:10px;"></div>
                                <input type="file" id="archivo_tesis" name="archivo_tesis" accept="application/pdf" required style="display:none;">
                                <div class="file-info" id="fileInfo" style="margin-top:10px; text-align:center;">
                                    <span id="fileIcon" style="display:none;"><i class="fas fa-file-pdf fa-lg text-danger"></i></span>
                                    <strong id="fileName" style="display:inline-block; margin-left:5px;">Ningún archivo seleccionado</strong>
                                    <small id="fileSize" style="display:block;"></small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="titulo" class="form-label required">Título</label>
                            <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Título completo de la tesis" required disabled value="">
                        </div>
                        
                        <div class="form-group">
                            <label for="autor" class="form-label required">Autor(es)</label>
                            <input type="text" id="autor" name="autor" class="form-control" placeholder="Nombres de los autores, separados por comas" required disabled value="">
                        </div>
                        
                        <div class="form-group-grid">
                            <div class="form-group">
                                <label for="asesor_interno" class="form-label">Asesor Interno</label>
                                <input type="text" id="asesor_interno" name="asesor_interno" class="form-control" placeholder="Nombre del asesor interno" disabled value="">
                            </div>
                            <div class="form-group">
                                <label for="asesor_externo" class="form-label">Asesor Externo</label>
                                <input type="text" id="asesor_externo" name="asesor_externo" class="form-control" placeholder="Nombre del asesor externo" disabled value="">
                            </div>
                        </div>
                        
                        <div class="form-group-grid">
                             <div class="form-group">
                                <label for="fecha_tesis" class="form-label required">Fecha de la Tesis</label>
                                <input type="date" id="fecha_tesis" name="fecha_tesis" class="form-control" value="" required disabled>
                            </div>
                            <div class="form-group">
                                <label for="fecha_subida" class="form-label">Fecha de Subida</label>
                                <input type="date" id="fecha_subida" name="fecha_subida" class="form-control" value="" disabled>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="resumen" class="form-label required">Resumen</label>
                            <textarea id="resumen" name="resumen" rows="4" class="form-control" placeholder="Escribe el resumen o abstract de la tesis..." required disabled></textarea>
                        </div>

                        <div class="form-group-grid">
                            <div class="form-group">
                                <label class="form-label required">Categoría Académica</label>
                                <select id="categoria" name="categoria" class="form-select" required disabled>
                                    <option value="">Selecciona...</option>
                                    <?php if (!empty($categorias) && is_array($categorias)): foreach ($categorias as $c): ?>
                                        <option value="<?= (int)$c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Tipo de Autor</label>
                                <select id="tipo" name="tipo" class="form-select" required disabled>
                                    <option value="">Selecciona...</option>
                                    <?php if (!empty($tipos) && is_array($tipos)): foreach ($tipos as $t): ?>
                                        <option value="<?= (int)$t['id_tipo'] ?>"><?= htmlspecialchars($t['tipo']) ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="palabras_clave" class="form-label">Palabras Clave (Opcional)</label>
                            <textarea id="palabras_clave" name="palabras_clave" rows="2" class="form-control" placeholder="Ej: inteligencia artificial, redes neuronales..." disabled></textarea>
                            <div class="form-help"><i class="fas fa-lightbulb"></i> La IA también sugerirá palabras clave.</div>
                        </div>
                    </div>

                    <div class="preview-column">
                        <h3 class="column-title"><i class="fas fa-robot"></i> Previsualización de IA</h3>
                        <div class="preview-content">
                            <div id="extractedData">
                                <div id="indicacionesPrevia">
                                    <div class="alert alert-info" style="margin-bottom:10px; text-align:center;">
                                        <div style="font-size:3em; margin-bottom:10px;">
                                            <i class="fas fa-robot fa-bounce" style="color:#007bff;"></i>
                                        </div>
                                        <div style="font-size:1.2em; font-weight:600; margin-bottom:10px;">¿Cómo subir tu archivo correctamente?</div>
                                        <div style="display:flex; flex-direction:column; align-items:center; gap:10px;">
                                            <div style="display:flex; align-items:center; gap:10px;">
                                                <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                                <span>Selecciona tu archivo PDF <span style="font-size:0.9em; color:#888;">(máx. 50MB)</span></span>
                                            </div>
                                            <div style="display:flex; align-items:center; gap:10px;">
                                                <i class="fas fa-eye fa-2x text-primary"></i>
                                                <span>Haz clic en <b>Previsualizar</b> para que <i class='fas fa-robot'></i> extraiga los datos automáticamente</span>
                                            </div>
                                            <div style="display:flex; align-items:center; gap:10px;">
                                                <i class="fas fa-pencil-alt fa-2x text-success"></i>
                                                <span>Edita los campos si es necesario</span>
                                            </div>
                                            <div style="display:flex; align-items:center; gap:10px;">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-info"></i>
                                                <span>Haz clic en <b>Guardar y Subir</b> para completar el proceso</span>
                                            </div>
                                        </div>
                                        <!-- Sección 'Fases del proceso' eliminada por solicitud del usuario -->
                                    </div>
                                </div>
                            </div>
                            <div id="resultadoExtraccion" style="display:none;">
                                </div>
                        </div>
                    </div>
                </div>

                    
            </form>
            </div> <!-- Fin admin-container -->
        </div> <!-- Fin admin-main-wrapper -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Estados: 1=previsualizar, 2=editar, 3=guardar
        let btnEstado = 1;
        const btnGuardar = document.querySelector('button[type="submit"]');
        const btnIcon = document.getElementById('btnIcon');
        const btnText = document.getElementById('btnText');
    const progressFill = document.querySelector('.progress-fill') || null;
    const progressText = document.getElementById('progressText') || null;

        // Cambia el color y aplica animación si está en progreso
        function setProgress(percent, text) {
            if (!progressFill) return;
            // Ajustar ancho
            progressFill.style.width = percent + '%';
            // Asignar color según rango en la barra
            progressFill.classList.remove('progress-warning','progress-success','progress-danger','progress-anim');
            if (percent >= 85) {
                progressFill.classList.add('progress-success');
            } else if (percent >= 50) {
                progressFill.classList.add('progress-warning');
            } else {
                progressFill.classList.add('progress-danger');
            }
            // Animación tipo "subiendo" cuando está entre 1 y 99
            if (percent > 0 && percent < 100) {
                progressFill.classList.add('progress-anim');
            } else {
                progressFill.classList.remove('progress-anim');
            }
            // Actualizar clases del texto para glow/colores
            if (progressText) {
                progressText.classList.remove('progress-text-danger','progress-text-warning','progress-text-success');
                if (percent >= 85) progressText.classList.add('progress-text-success');
                else if (percent >= 50) progressText.classList.add('progress-text-warning');
                else progressText.classList.add('progress-text-danger');
            }
            // Texto
            if (progressText) {
                progressText.textContent = text !== undefined ? text : percent + '%';
            }
        }
        // Campos autocompletados
        const camposAuto = [
            document.getElementById('titulo'),
            document.getElementById('autor'),
            document.getElementById('asesor_interno'),
            document.getElementById('asesor_externo'),
            document.getElementById('fecha_tesis'),
            document.getElementById('resumen'),
            document.getElementById('categoria'),
            document.getElementById('tipo'),
            document.getElementById('palabras_clave')
        ];
        const campoFechaSubida = document.getElementById('fecha_subida');
        // Seleccionar una opción en un <select> por su value (preferido) o por su texto visible.
        function selectByValueOrText(selectElem, val) {
            if (!selectElem) return;
            const s = String(val).trim();
            if (s === '') return;
            // Intentar por value exacto
            for (let i = 0; i < selectElem.options.length; i++) {
                if (selectElem.options[i].value === s) { selectElem.selectedIndex = i; return; }
            }
            // Si no coincide por value, intentar por texto (case-insensitive, partial match)
            const sLower = s.toLowerCase();
            for (let i = 0; i < selectElem.options.length; i++) {
                const txt = (selectElem.options[i].text || '').toLowerCase();
                if (txt === sLower || txt.indexOf(sLower) !== -1) { selectElem.selectedIndex = i; return; }
            }
        }
        function bloquearCamposAuto(bloquear) {
            camposAuto.forEach(c => {
                if (!c) return;
                if (bloquear) {
                    c.disabled = true;
                } else {
                    c.disabled = false;
                    if (c.tagName !== 'SELECT') c.readOnly = false;
                }
            });
        }
        function bloquearFechaSubida(bloquear) {
            if (campoFechaSubida) {
                campoFechaSubida.disabled = bloquear;
                if (!bloquear) {
                    campoFechaSubida.readOnly = false;
                    // Si está vacío, poner la fecha actual
                    if (!campoFechaSubida.value) {
                        const hoy = new Date();
                        const yyyy = hoy.getFullYear();
                        const mm = String(hoy.getMonth() + 1).padStart(2, '0');
                        const dd = String(hoy.getDate()).padStart(2, '0');
                        campoFechaSubida.value = `${yyyy}-${mm}-${dd}`;
                    }
                }
            }
        }
        bloquearCamposAuto(true);
        bloquearFechaSubida(true);

        btnGuardar.addEventListener('click', function(e) {
            if (btnEstado === 1) { // Previsualizar
                e.preventDefault();
                // Llenar fecha de subida con la fecha actual si está vacía
                if (campoFechaSubida && !campoFechaSubida.value) {
                    const hoy = new Date();
                    const yyyy = hoy.getFullYear();
                    const mm = String(hoy.getMonth() + 1).padStart(2, '0');
                    const dd = String(hoy.getDate()).padStart(2, '0');
                    campoFechaSubida.value = `${yyyy}-${mm}-${dd}`;
                }
                // Simular click en previsualizar (extraer IA)
                if (typeof mostrarInfoArchivo === 'function') mostrarInfoArchivo();
                // Actualizar barra: inicio de extracción (previsualizar)
                setProgress(40, 'Previsualizar (40%)');
                if (!inputFile.files || inputFile.files.length === 0) {
                    extractedData.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Debes seleccionar un archivo PDF.</div>';
                    setProgress(0, '0%');
                    return;
                }
                // Ocultar resultado anterior
                resultadoExtraccion.style.display = 'none';
                resultadoExtraccion.innerHTML = '';
                                // Ocultar indicaciones y mostrar robot animado y mensaje de extracción
                                const indicaciones = document.getElementById('indicacionesPrevia');
                                if (indicaciones) indicaciones.style.display = 'none';
                                                extractedData.innerHTML = `
                                                    <style>
                                                    @keyframes hammer {
                                                        0% { transform: rotate(-30deg) translateY(0); }
                                                        30% { transform: rotate(-10deg) translateY(-8px); }
                                                        60% { transform: rotate(-30deg) translateY(0); }
                                                        100% { transform: rotate(-30deg) translateY(0); }
                                                    }
                                                    .robot-extract {
                                                        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;
                                                    }
                                                    .robot-extract-icons {
                                                        display: flex; align-items: flex-end; gap: 18px; margin-top: 12px;
                                                    }
                                                    .robot-body { font-size: 3.5em; color: #007bff; }
                                                    .robot-file { font-size: 3.2em; color: #b80000; position: relative; }
                                                    /* Se removió la animación del martillo; se usará un GIF debajo del texto */
                                                    </style>
                                                    <div class="alert alert-info robot-extract">
                                                        <div style="font-size:1.1em; font-weight:500;">La IA está extrayendo los datos de tu archivo...</div>
                                                        <div style="font-size:0.98em; color:#555;">Por favor espera unos segundos mientras el robot analiza y autocompleta tu PDF.</div>
                                                                            <div class="robot-extract-icons" style="display:flex; flex-direction:column; align-items:center; gap:12px; margin-top:12px;">
                                                                                <div style="font-size:2.8em; color:#007bff;"><i class="fas fa-robot"></i></div>
                                                                                <div style="font-size:2.4em; color:#b80000;"><i class="fas fa-file-pdf"></i></div>
                                                                            </div>
                                                    </div>
                                                    <!-- GIF fuera del alert, más grande -->
                                                    <div style="text-align:center; margin-top:10px;">
                                                        <img src="../img/robot_chamba.gif" alt="Robot trabajando" style="max-width:640px; max-height:480px; width:100%; height:auto; display:inline-block; object-fit:contain;" />
                                                    </div>
                                                `;
                // Preparar datos
                const formData = new FormData(form);
                if (formData.has('archivo_tesis')) {
                    formData.append('archivo', formData.get('archivo_tesis'));
                }
                // indicar progreso durante la llamada
                setProgress(60, 'Analizando (60%)');
                fetch('/repositorio/controlador/api_previsualizar_extraccion.php', {
                    method: 'POST',
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    if (data.ok) {
                        // Llenar campos del formulario automáticamente
                        if (data.titulo) document.getElementById('titulo').value = data.titulo;
                        if (data.autores) document.getElementById('autor').value = Array.isArray(data.autores) ? data.autores.join(', ') : data.autores;
                        if (data.resumen) document.getElementById('resumen').value = data.resumen;
                        if (data.palabras_clave) document.getElementById('palabras_clave').value = Array.isArray(data.palabras_clave) ? data.palabras_clave.join(', ') : data.palabras_clave;
                        if (data.asesor_interno && document.getElementById('asesor_interno')) document.getElementById('asesor_interno').value = data.asesor_interno;
                        if (data.asesor_externo && document.getElementById('asesor_externo')) document.getElementById('asesor_externo').value = data.asesor_externo;
                        if (data.fecha_tesis && document.getElementById('fecha_tesis')) document.getElementById('fecha_tesis').value = data.fecha_tesis;
                        if (data.fecha_subida && document.getElementById('fecha_subida')) document.getElementById('fecha_subida').value = data.fecha_subida;
                        // Nota: no asignamos categoría/tipo desde la API aquí; el usuario debe elegir manualmente en modo Editar.
                        // Mostrar datos extraídos también en la previsualización
                        let html = '<div class="alert alert-success"><i class="fas fa-robot"></i> Extracción completada por IA y campos autollenados</div>';
                        html += '<ul class="list-group mb-2">';
                        html += `<li class='list-group-item'><strong>Título:</strong> ${data.titulo || '-'} </li>`;
                        html += `<li class='list-group-item'><strong>Autor(es):</strong> ${(Array.isArray(data.autores) ? data.autores.join(', ') : (data.autores || '-'))} </li>`;
                        html += `<li class='list-group-item'><strong>Resumen:</strong> ${data.resumen || '-'} </li>`;
                        html += `<li class='list-group-item'><strong>Palabras clave:</strong> ${(Array.isArray(data.palabras_clave) ? data.palabras_clave.join(', ') : (data.palabras_clave || '-'))} </li>`;
                        html += `<li class='list-group-item'><strong>Páginas:</strong> ${data.paginas || '-'} </li>`;
                        html += `<li class='list-group-item'><strong>Software PDF:</strong> ${data.software || '-'} </li>`;
                        html += `<li class='list-group-item'><strong>Fecha creación PDF:</strong> ${data.creation_date || '-'} </li>`;
                        html += '</ul>';
                        if (data.heuristicas) {
                            html += '<div class="alert alert-warning"><i class="fas fa-lightbulb"></i> Se usaron heurísticas para completar algunos campos.</div>';
                        }
                        resultadoExtraccion.innerHTML = html;
                        resultadoExtraccion.style.display = 'block';
                        extractedData.innerHTML = '';
                        // Cambiar a estado 2 (Editar)
                        btnEstado = 2;
                        btnIcon.className = 'fas fa-edit';
                        btnText.textContent = 'Editar';
                        // actualizar progreso a extracción completada
                        setProgress(70, 'Extracción completada (70%)');
                        bloquearCamposAuto(true);
                        bloquearFechaSubida(true);
                    } else {
                        let extra = '';
                        if (data.err) extra += `<br><b>Detalle:</b> <code>${data.err}</code>`;
                        if (data.trace) extra += `<br><details><summary>Ver traza</summary><pre style='font-size:11px'>${data.trace}</pre></details>`;
                        extractedData.innerHTML = `<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> ${data.msg || 'Error en la extracción.'}${extra}</div>`;
                        setProgress(0, 'Error');
                    }
                })
                .catch(err => {
                    extractedData.innerHTML = `<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> Error de conexión con la API.</div>`;
                    setProgress(0, 'Error');
                });
            } else if (btnEstado === 2) { // Editar
                e.preventDefault();
                bloquearCamposAuto(false);
                bloquearFechaSubida(true);
                btnEstado = 3;
                btnIcon.className = 'fas fa-save';
                btnText.textContent = 'Guardar';
                // progreso al entrar en modo Guardar (editar -> listo para guardar)
                setProgress(85, 'Editar (85%)');
            } else if (btnEstado === 3) {
                // Guardar: permitir submit normal
                bloquearCamposAuto(false);
                bloquearFechaSubida(true);
                // indicar guardado completo/100% antes del envío
                setProgress(100, 'Guardando (100%)');
            }
        });
        const form = document.getElementById('formSubirTesis');
        const btnPrev = document.getElementById('btnPrevisualizar');
        const resultadoExtraccion = document.getElementById('resultadoExtraccion');
        const extractedData = document.getElementById('extractedData');
        const dropZone = document.getElementById('dropZone');
        const inputFile = document.getElementById('archivo_tesis');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');

        // Mejorar experiencia de selección de archivo
        if (dropZone && inputFile && fileName && fileSize) {
            dropZone.addEventListener('click', function(e) {
                if (e.target !== inputFile) inputFile.click();
            });
            dropZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropZone.classList.add('dragover');
            });
            dropZone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                dropZone.classList.remove('dragover');
            });
            dropZone.addEventListener('drop', function(e) {
                e.preventDefault();
                dropZone.classList.remove('dragover');
                if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                    inputFile.files = e.dataTransfer.files;
                    mostrarInfoArchivo();
                }
            });
            inputFile.addEventListener('change', mostrarInfoArchivo);
            function mostrarInfoArchivo() {
                const pdfPreview = document.getElementById('pdfPreview');
                const dropContent = document.getElementById('dropContent');
                if (inputFile.files && inputFile.files.length > 0) {
                    fileName.textContent = inputFile.files[0].name;
                    fileName.style.color = '#b80000';
                    fileName.style.fontWeight = 'bold';
                    fileSize.textContent = (inputFile.files[0].size/1024/1024).toFixed(2) + ' MB';
                    document.getElementById('fileIcon').style.display = 'inline-block';
                    // Previsualización PDF dentro del área
                    const file = inputFile.files[0];
                    if (file.type === 'application/pdf') {
                        const url = URL.createObjectURL(file);
                        pdfPreview.innerHTML = `<embed src="${url}#toolbar=0&navpanes=0&scrollbar=1" type="application/pdf" width="100%" height="350px" style="border:1px solid #ccc; border-radius:6px;" />`;
                        pdfPreview.style.display = 'block';
                        if (dropContent) dropContent.style.display = 'none';
                        // Indicar progreso al seleccionar archivo
                        if (typeof setProgress === 'function') setProgress(10, 'Archivo seleccionado (10%)');
                    } else {
                        pdfPreview.innerHTML = '';
                        pdfPreview.style.display = 'none';
                        if (dropContent) dropContent.style.display = 'block';
                    }
                } else {
                    fileName.textContent = 'Ningún archivo seleccionado';
                    fileName.style.color = '#888';
                    fileName.style.fontWeight = 'normal';
                    fileSize.textContent = '';
                    document.getElementById('fileIcon').style.display = 'none';
                    pdfPreview.innerHTML = '';
                    pdfPreview.style.display = 'none';
                    if (dropContent) dropContent.style.display = 'block';
                }
            }
            // Mostrar info si ya hay archivo seleccionado al cargar
            mostrarInfoArchivo();
        }

        // Previsualizar sin recargar ni interferir con el input file
        btnPrev.addEventListener('click', function(e) {
            e.preventDefault(); // Evita cualquier submit accidental
            // Mostrar siempre el nombre del archivo seleccionado
            if (typeof mostrarInfoArchivo === 'function') mostrarInfoArchivo();
            // Validar que haya archivo seleccionado
            if (!inputFile.files || inputFile.files.length === 0) {
                extractedData.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Debes seleccionar un archivo PDF.</div>';
                return;
            }
            // Ocultar resultado anterior
            resultadoExtraccion.style.display = 'none';
            resultadoExtraccion.innerHTML = '';
            // Mostrar cargando
            extractedData.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Procesando archivo y extrayendo metadatos...</div>';
            // actualizar progreso
            setProgress(30, 'Procesando...');
            // Preparar datos
            const formData = new FormData(form);
            // Cambiar nombre del archivo para la API
            if (formData.has('archivo_tesis')) {
                formData.append('archivo', formData.get('archivo_tesis'));
            }
            // indicar progreso durante la llamada
            setProgress(45, 'Analizando...');
            // Llamar a la API
            fetch('/repositorio/controlador/api_previsualizar_extraccion.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.ok) {
                    // Llenar todos los campos posibles del formulario automáticamente
                    if (data.titulo) document.getElementById('titulo').value = data.titulo;
                    if (data.autores) document.getElementById('autor').value = Array.isArray(data.autores) ? data.autores.join(', ') : data.autores;
                    if (data.resumen) document.getElementById('resumen').value = data.resumen;
                    if (data.palabras_clave) document.getElementById('palabras_clave').value = Array.isArray(data.palabras_clave) ? data.palabras_clave.join(', ') : data.palabras_clave;
                    if (data.asesor_interno && document.getElementById('asesor_interno')) document.getElementById('asesor_interno').value = data.asesor_interno;
                    if (data.asesor_externo && document.getElementById('asesor_externo')) document.getElementById('asesor_externo').value = data.asesor_externo;
                    if (data.fecha_tesis && document.getElementById('fecha_tesis')) document.getElementById('fecha_tesis').value = data.fecha_tesis;
                    if (data.fecha_subida && document.getElementById('fecha_subida')) document.getElementById('fecha_subida').value = data.fecha_subida;
                    // Nota: no asignamos categoría/tipo desde la API aquí; el usuario debe elegir manualmente en modo Editar.
                    // Mostrar datos extraídos también en la previsualización
                    let html = '<div class="alert alert-success"><i class="fas fa-robot"></i> Extracción completada por IA y campos autollenados</div>';
                    html += '<ul class="list-group mb-2">';
                    html += `<li class='list-group-item'><strong>Título:</strong> ${data.titulo || '-'} </li>`;
                    html += `<li class='list-group-item'><strong>Autor(es):</strong> ${(Array.isArray(data.autores) ? data.autores.join(', ') : (data.autores || '-'))} </li>`;
                    html += `<li class='list-group-item'><strong>Resumen:</strong> ${data.resumen || '-'} </li>`;
                    html += `<li class='list-group-item'><strong>Palabras clave:</strong> ${(Array.isArray(data.palabras_clave) ? data.palabras_clave.join(', ') : (data.palabras_clave || '-'))} </li>`;
                    html += `<li class='list-group-item'><strong>Páginas:</strong> ${data.paginas || '-'} </li>`;
                    html += `<li class='list-group-item'><strong>Software PDF:</strong> ${data.software || '-'} </li>`;
                    html += `<li class='list-group-item'><strong>Fecha creación PDF:</strong> ${data.creation_date || '-'} </li>`;
                    html += '</ul>';
                    if (data.heuristicas) {
                        html += '<div class="alert alert-warning"><i class="fas fa-lightbulb"></i> Se usaron heurísticas para completar algunos campos.</div>';
                    }
                    resultadoExtraccion.innerHTML = html;
                    resultadoExtraccion.style.display = 'block';
                    extractedData.innerHTML = '';
                    setProgress(60, 'Extracción completada (60%)');
                } else {
                    let extra = '';
                    if (data.err) extra += `<br><b>Detalle:</b> <code>${data.err}</code>`;
                    if (data.trace) extra += `<br><details><summary>Ver traza</summary><pre style='font-size:11px'>${data.trace}</pre></details>`;
                    extractedData.innerHTML = `<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> ${data.msg || 'Error en la extracción.'}${extra}</div>`;
                    setProgress(0, 'Error');
                }
            })
            .catch(err => {
                extractedData.innerHTML = `<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> Error de conexión con la API.</div>`;
                setProgress(0, 'Error');
            });
        });
    });
    </script>
<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>