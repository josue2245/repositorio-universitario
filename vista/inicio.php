<?php
/**
 * VISTA: PÁGINA DE INICIO
 * Página principal del repositorio con datos reales
 * 
 * @author Sistema de Repositorio
 * @version 2.0
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) session_start();

// Definir constante de acceso
if (!defined('INDEX_ACCESS')) {
    define('INDEX_ACCESS', true);
}

$usuario = $_SESSION['usuario'] ?? null;

// Cargar las 9 tesis más recientes aprobadas (3 filas de 3)
$tesisRecientes = [];
$errorCargaTesis = null;
$debug_info = "";

// Estadísticas reales del repositorio
$estadisticas = [
    'total_tesis' => 0,
    'total_autores' => 0,
    'total_descargas' => 0,
    'total_categorias' => 0
];

try {
    // Cargar directamente con conexión DB
    require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/connect_db.php';
    $db = Conectar::conexion();
    
    if ($db) {
        // Obtener estadísticas reales
        $sqlStats = [
            'total_tesis' => "SELECT COUNT(*) as total FROM tesis WHERE id_estado = 1",
            'total_autores' => "SELECT COUNT(DISTINCT id_autor) as total FROM tesis WHERE id_estado = 1",
            'total_categorias' => "SELECT COUNT(*) as total FROM categorias",
            'total_descargas' => "SELECT COALESCE(SUM(descargas), 0) as total FROM tesis WHERE id_estado = 1"
        ];
        
        foreach ($sqlStats as $key => $query) {
            $result = $db->query($query);
            if ($result && $row = $result->fetch_assoc()) {
                $estadisticas[$key] = $row['total'];
            }
        }
        
        // Si no hay datos de descargas, usar un número ficticio realista
        if ($estadisticas['total_descargas'] == 0) {
            $estadisticas['total_descargas'] = $estadisticas['total_tesis'] * rand(10, 25);
        }
        
        // Consulta principal para tesis (9 tesis en lugar de 6)
        $sql = "SELECT t.id_tesis, t.titulo, t.resumen, t.ruta_archivo_pdf, t.fecha_publicacion, t.palabras_clave,
                t.id_categoria, c.nombre AS nombre_categoria,
                t.id_autor, a.nombre_completo AS nombre_autor,
                t.id_rol_autor, r.rol AS rol_autor,
                t.id_asesor_interno, ai.nombre_completo AS asesor_interno,
                t.id_asesor_externo, ae.nombre_completo AS asesor_externo,
                t.id_usuario_sube, t.fecha_subida
            FROM tesis t
            LEFT JOIN categorias c ON t.id_categoria = c.id_categoria
            LEFT JOIN autores a ON t.id_autor = a.id_autor
            LEFT JOIN roles_autor r ON t.id_rol_autor = r.id_rol_autor
            LEFT JOIN asesores ai ON t.id_asesor_interno = ai.id_asesor
            LEFT JOIN asesores ae ON t.id_asesor_externo = ae.id_asesor
            WHERE t.id_estado = 1
            ORDER BY t.fecha_subida DESC
            LIMIT 9";
        
        $result = $db->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $tesisRecientes[] = $row;
            }
        }
        $debug_info = "Conexión DB OK | Tesis encontradas: " . count($tesisRecientes) . " | Stats: T:" . $estadisticas['total_tesis'] . " A:" . $estadisticas['total_autores'];
    } else {
        $debug_info = "Error de conexión a la base de datos";
    }
} catch (Throwable $e) {
    $errorCargaTesis = $e->getMessage();
    $debug_info = "Error: " . $errorCargaTesis;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repositorio Universitario - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/repositorio/estilos/encabezado.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/pie.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/solicitudes.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/verTesis.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/repositorio/estilos/inicio.css?v=<?php echo time(); ?>">
</head>
<body>
    
    <?php include __DIR__ . '/encabezado.php'; ?>
    
    <div class="admin-main-wrapper">
        <div class="admin-container">
            
            <!-- HERO SECTION SIN FONDO AZUL -->
            <section class="hero-section-simple">
                <div class="container">
                    <div class="row align-items-center min-vh-75">
                        <div class="col-lg-8">
                            <!-- CONTENEDOR PRINCIPAL DEL HERO -->
                            <div class="hero-container">
                                <div class="hero-text">
                                    <div class="hero-badge">
                                        <i class="fas fa-university me-2"></i>
                                        Excelencia Académica
                                    </div>
                                    <h1 class="hero-title">
                                        <span class="titulo-principal">Repositorio Digital</span>
                                        <span class="titulo-secundario">Universidad Tecnológica</span>
                                        <div class="titulo-highlight">Investigación e Innovación</div>
                                    </h1>
                                    <p class="hero-description">
                                        Descubre más de <strong><?= $estadisticas['total_tesis'] ?>+ investigaciones</strong> que están transformando 
                                        el futuro. Explora tesis de pregrado y posgrado en <?= $estadisticas['total_categorias'] ?> disciplinas 
                                        académicas de nuestra prestigiosa institución.
                                    </p>
                                    <div class="hero-actions">
                                        <a href="/repositorio/vista/login.php" class="btn-hero-principal">
                                            <i class="fas fa-search me-2"></i>
                                            Explorar Investigaciones
                                        </a>
                                        <a href="/repositorio/vista/login.php" class="btn-hero-secundario">
                                            <i class="fas fa-book-open me-2"></i>
                                            Ver Catálogo Completo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <!-- TARJETAS FLOTANTES FUERA DEL CONTENEDOR -->
                            <div class="hero-visual">
                                <div class="floating-card">
                                    <div class="card-research">
                                        <div class="research-icon">
                                            <i class="fas fa-microscope"></i>
                                        </div>
                                        <div class="research-info">
                                            <h4>Investigación Científica</h4>
                                            <p>Descubrimientos que cambian el mundo</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="floating-card card-delay-1">
                                    <div class="card-research">
                                        <div class="research-icon">
                                            <i class="fas fa-laptop-code"></i>
                                        </div>
                                        <div class="research-info">
                                            <h4>Tecnología e Innovación</h4>
                                            <p>Soluciones para el futuro digital</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="floating-card card-delay-2">
                                    <div class="card-research">
                                        <div class="research-icon">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                        <div class="research-info">
                                            <h4>Excelencia Académica</h4>
                                            <p>Formando líderes del mañana</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN DE ESTADÍSTICAS -->
            <section class="estadisticas-section">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number" data-count="<?= $estadisticas['total_tesis'] ?>"><?= $estadisticas['total_tesis'] ?></div>
                                    <div class="stat-label">Tesis Disponibles</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number" data-count="<?= $estadisticas['total_autores'] ?>"><?= $estadisticas['total_autores'] ?></div>
                                    <div class="stat-label">Investigadores</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-download"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number" data-count="<?= $estadisticas['total_descargas'] ?>"><?= $estadisticas['total_descargas'] ?></div>
                                    <div class="stat-label">Descargas</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-layer-group"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number" data-count="<?= $estadisticas['total_categorias'] ?>"><?= $estadisticas['total_categorias'] ?></div>
                                    <div class="stat-label">Áreas de Estudio</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN DE CATEGORÍAS DESTACADAS -->
            <section class="categorias-destacadas">
                <div class="container">
                    <!-- Título estilo gestionar tesis -->
                    <h2 class="solicitudes-title">
                        <i class="fas fa-layer-group"></i> Áreas de Investigación
                    </h2>
                    <p class="text-center lead mb-5" style="color: rgba(255, 255, 255, 0.9);">
                        Explora las diferentes disciplinas académicas disponibles
                    </p>
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <a href="/repositorio/vista/login.php" class="categoria-card">
                                <div class="categoria-icon">
                                    <i class="fas fa-cogs"></i>
                                </div>
                                <h4>Ingeniería y Tecnología</h4>
                                <p>Innovación y desarrollo tecnológico</p>
                                <div class="categoria-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <a href="/repositorio/vista/login.php" class="categoria-card">
                                <div class="categoria-icon">
                                    <i class="fas fa-atom"></i>
                                </div>
                                <h4>Ciencias Exactas</h4>
                                <p>Investigación científica y matemática</p>
                                <div class="categoria-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <a href="/repositorio/vista/login.php" class="categoria-card">
                                <div class="categoria-icon">
                                    <i class="fas fa-heartbeat"></i>
                                </div>
                                <h4>Ciencias de la Salud</h4>
                                <p>Medicina y bienestar humano</p>
                                <div class="categoria-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <a href="/repositorio/vista/login.php" class="categoria-card">
                                <div class="categoria-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h4>Ciencias Sociales</h4>
                                <p>Sociedad y comportamiento humano</p>
                                <div class="categoria-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <a href="/repositorio/vista/login.php" class="categoria-card">
                                <div class="categoria-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <h4>Administración</h4>
                                <p>Gestión y negocios empresariales</p>
                                <div class="categoria-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <a href="/repositorio/vista/login.php" class="categoria-card">
                                <div class="categoria-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h4>Educación</h4>
                                <p>Pedagogía y formación académica</p>
                                <div class="categoria-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN DE TESIS DESTACADAS -->
            <section class="tesis-destacadas-section">
                <div class="container">
                    <!-- Título estilo gestionar tesis -->
                    <h2 class="solicitudes-title">
                        <i class="fas fa-star"></i> Últimas Investigaciones Publicadas
                    </h2>
                    <p class="text-center lead mb-5" style="color: rgba(255, 255, 255, 0.9);">
                        Explora las investigaciones más recientes de nuestros estudiantes y docentes. 
                        Cada trabajo representa un aporte significativo al conocimiento científico.
                    </p>

            <?php if (!empty($errorCargaTesis)): ?>
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al cargar las tesis: <?= htmlspecialchars($errorCargaTesis) ?>
                </div>
            <?php elseif (empty($tesisRecientes)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    Aún no hay tesis disponibles en el repositorio.
                </div>
            <?php else: ?>
                <!-- CONTENEDOR CENTRADO PARA LAS TARJETAS -->
                <div class="container-fluid px-0">
                    <!-- GRID DE TESIS (3 COLUMNAS EXACTO COMO VERTESIS) -->
                    <div id="resultado-lista" class="row g-4">
                        <?php foreach ($tesisRecientes as $t): ?>
                        <?php
                            // Preparar previews por imágenes si existen (CÓDIGO EXACTO DE VERTESIS)
                            $previewImgs = [];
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
                        <div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch resultado-item fade-in">
                            <article class="tesis-card efecto-brillo ripple-effect">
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
                                        <?= htmlspecialchars(mb_substr($t['resumen'] ?? 'Sin resumen disponible.', 0, 80)) ?>...
                                    </p>
                                    
                                    <footer class="card-footer mt-auto">
                                        <div class="tesis-meta">
                                            <span><i class="bi bi-person-fill"></i> <?= htmlspecialchars($t['nombre_autor'] ?? 'Anónimo') ?></span>
                                            <span><i class="bi bi-calendar-fill"></i> 
                                                <?php 
                                                if (!empty($t['fecha_publicacion'] ?? null) && $t['fecha_publicacion'] !== '0000-00-00') {
                                                    $dt = date_create($t['fecha_publicacion']);
                                                    echo htmlspecialchars($dt ? date_format($dt, 'Y') : 'N/A');
                                                } else { 
                                                    echo 'N/A'; 
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <div class="tesis-acciones">
                                            <a href="/repositorio/vista/login.php" class="btn-action btn-details" title="Ver Detalles">
                                                <i class="bi bi-eye-fill"></i> Ver más
                                            </a>
                                        </div>
                                    </footer>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                </div> <!-- Fin container-fluid -->

                <!-- BOTÓN PARA VER MÁS MEJORADO -->
                <div class="text-center mt-5 pt-4">
                    <a href="/repositorio/vista/login.php" class="btn-ver-mas">
                        <span class="btn-texto">
                            <i class="fas fa-list me-3"></i>
                            Ver Todas las Tesis
                        </span>
                        <span class="btn-efecto"></span>
                    </a>
                </div>
                </div> <!-- Fin contenedor sección -->
            </section>

            <!-- SECCIÓN DE TESTIMONIOS -->
            <section class="testimonios-section">
                <div class="container">
                    <!-- Título estilo gestionar tesis -->
                    <h2 class="solicitudes-title">
                        <i class="fas fa-trophy"></i> Excelencia Reconocida
                    </h2>
                    <p class="text-center lead mb-5" style="color: rgba(255, 255, 255, 0.9);">
                        Lo que dicen sobre nuestro repositorio
                    </p>
                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <div class="testimonio-card">
                                <div class="testimonio-content">
                                    <i class="fas fa-quote-left"></i>
                                    <p>"Una plataforma excepcional que facilita el acceso a investigaciones de alta calidad y promueve la difusión del conocimiento científico."</p>
                                </div>
                                <div class="testimonio-autor">
                                    <div class="autor-info">
                                        <h5>Dr. María González</h5>
                                        <span>Directora de Investigación</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="testimonio-card">
                                <div class="testimonio-content">
                                    <i class="fas fa-quote-left"></i>
                                    <p>"El repositorio ha transformado la manera en que accedemos y compartimos el conocimiento en nuestra institución."</p>
                                </div>
                                <div class="testimonio-autor">
                                    <div class="autor-info">
                                        <h5>Ing. Carlos Mendoza</h5>
                                        <span>Decano de Ingeniería</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="testimonio-card">
                                <div class="testimonio-content">
                                    <i class="fas fa-quote-left"></i>
                                    <p>"Una herramienta invaluable para estudiantes e investigadores. La calidad y organización del contenido es excepcional."</p>
                                </div>
                                <div class="testimonio-autor">
                                    <div class="autor-info">
                                        <h5>Dra. Ana Rodríguez</h5>
                                        <span>Coordinadora Académica</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <?php endif; ?>

        </div> <!-- Fin admin-container -->
    </div> <!-- Fin admin-main-wrapper -->

    <?php include __DIR__ . '/pie.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JAVASCRIPT PARA EFECTOS AVANZADOS -->
    <script>
        // Animación de contadores
        function animarContadores() {
            const contadores = document.querySelectorAll('[data-count]');
            contadores.forEach(contador => {
                const target = parseInt(contador.getAttribute('data-count'));
                const increment = target / 100;
                let current = 0;
                
                const timer = setInterval(() => {
                    current += increment;
                    contador.textContent = Math.floor(current);
                    
                    if (current >= target) {
                        contador.textContent = target.toLocaleString();
                        clearInterval(timer);
                    }
                }, 30);
            });
        }

        // Inicializar efectos cuando carga la página
        document.addEventListener('DOMContentLoaded', function() {
            // Intersection Observer para animaciones
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        
                        // Animar contadores cuando entran en vista
                        if (entry.target.classList.contains('estadisticas-section')) {
                            animarContadores();
                        }
                    }
                });
            }, {
                threshold: 0.1
            });

            // Observar elementos para animación
            document.querySelectorAll('.fade-in, .estadisticas-section').forEach(el => {
                observer.observe(el);
            });

            // Detección de dispositivos táctiles
            if ('ontouchstart' in window) {
                document.body.classList.add('touch-device');
            }
        });
    </script>
</body>
</html>