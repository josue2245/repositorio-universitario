<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirigir si no hay sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: /repositorio/vista/login.php");
    exit;
}

// Incluir el encabezado
include __DIR__ . '/encabezado.php';

// Preparar variables
$id_rol = $_SESSION['id_rol'] ?? null;
$nombre_usuario = $_SESSION['nombre_usuario'] ?? 'Usuario';

$welcome_title = '';
$welcome_intro = '';
$instructions = [];

// Determinar el rol y cargar datos correspondientes
if ($id_rol == 1) { // Administrador
    $welcome_title = "Panel de Administración";
    $admin_name = htmlspecialchars($nombre_usuario);
    $welcome_intro = "Bienvenido al centro de control del Repositorio Académico. Desde aquí, tienes las herramientas para asegurar la calidad, integridad y buen funcionamiento de la plataforma.";
    $instructions = [
        'title' => 'Tus responsabilidades principales:',
        'points' => [
            "<strong>Gestionar Tesis:</strong> Revisa las propuestas de tesis enviadas por los usuarios. Tu labor es fundamental para verificar que cumplan con los estándares de calidad, aprobar su publicación o solicitar correcciones detalladas.",
            "<strong>Gestionar Usuarios:</strong> Administra el acceso y los permisos de todos los miembros. Puedes activar nuevas cuentas, asignar roles y mantener la base de datos de usuarios actualizada y segura.",
            "<strong>Revisar Solicitudes:</strong> Atiende las peticiones de registro y otras solicitudes administrativas para garantizar una experiencia fluida a todos los integrantes de la comunidad académica.",
            "<strong>Subir Tesis:</strong> Como miembro de la comunidad académica, también puedes contribuir al repositorio subiendo tus propias investigaciones para que sean parte del acervo.",
            "<strong>Explorar el Repositorio:</strong> Navega y supervisa todo el contenido publicado. Utiliza la búsqueda para acceder rápidamente a cualquier trabajo y asegurar la consistencia del catálogo."
        ]
    ];
} elseif ($id_rol == 2) { // Profesor
    $welcome_title = "Bienvenido al Repositorio Académico, " . htmlspecialchars($nombre_usuario);
    $welcome_intro = "Has ingresado a un espacio dedicado al conocimiento y la investigación. Este repositorio es una plataforma para descubrir, compartir y gestionar trabajos académicos. ¡Tu contribución es valiosa!";
    $instructions = [
        'title' => '¿Qué puedes hacer aquí?',
        'points' => [
            "<strong>Subir Tesis:</strong> Comparte tu trabajo de investigación con la comunidad. El proceso te guiará para cargar tu documento y añadir la información necesaria para que sea revisado y, posteriormente, publicado.",
            "<strong>Mis Proyectos:</strong> Realiza un seguimiento detallado del estado de tus envíos. En esta sección podrás ver si tus tesis están en proceso de revisión, si han sido aprobadas o si se requieren modificaciones.",
            "<strong>Explorar el Repositorio:</strong> Navega por la colección completa de trabajos publicados. Utiliza las herramientas de búsqueda y los filtros para encontrar investigaciones relevantes para tus estudios o proyectos.",
            "<strong>Actualizar Mi Perfil:</strong> Mantén tu información personal y académica al día. Un perfil completo asegura que tus contribuciones sean acreditadas correctamente y facilita el contacto dentro de la comunidad."
        ]
    ];
} elseif ($id_rol == 3) { // Estudiante
    $welcome_title = "Bienvenido al Repositorio Académico, " . htmlspecialchars($nombre_usuario);
    $welcome_intro = "Descubre un mundo de conocimiento académico. Este repositorio te ofrece acceso a una amplia colección de tesis y trabajos de investigación para enriquecer tus estudios.";
    $instructions = [
        'title' => 'Explora y aprende:',
        'points' => [
            "<strong>Explorar el Repositorio:</strong> Navega por la colección completa de trabajos publicados. Utiliza las herramientas de búsqueda y los filtros para encontrar investigaciones relevantes para tus estudios o proyectos.",
            "<strong>Ver Tesis:</strong> Accede a tesis detalladas con vistas previas y descargas disponibles. Cada trabajo incluye metadatos completos para una mejor comprensión.",
            "<strong>Mis Favoritos:</strong> Guarda tus tesis favoritas para acceder rápidamente a ellas en el futuro.",
            "<strong>Actualizar Mi Perfil:</strong> Mantén tu información personal al día para una mejor experiencia en la plataforma."
        ]
    ];

    // Obtener tesis recientes para mostrar
    require_once __DIR__ . '/../modelo/modeloTesisLista.php';
    $mdlTesis = new ModeloTesisLista();
    $tesis_recientes = $mdlTesis->obtenerTesisAprobadasRecientes(5); // Últimas 5
} else { // Rol desconocido
    $welcome_title = "Bienvenido al Repositorio Académico, " . htmlspecialchars($nombre_usuario);
    $welcome_intro = "Has ingresado a un espacio dedicado al conocimiento y la investigación.";
    $instructions = [
        'title' => 'Opciones disponibles:',
        'points' => [
            "<strong>Explorar el Repositorio:</strong> Navega por los trabajos publicados.",
            "<strong>Actualizar Mi Perfil:</strong> Mantén tu información al día."
        ]
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - Repositorio Académico</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="/repositorio/estilos/solicitudes.css" rel="stylesheet">
    <link href="/repositorio/estilos/menu.css" rel="stylesheet">
    <link href="/repositorio/estilos/pie.css" rel="stylesheet">
</head>
<body class="layout-root">
    <div class="admin-main-wrapper">
        <div class="admin-container">
            <!-- Título Principal - Formato Solicitudes -->
            <?php if ($id_rol == 1): ?>
                <h2 class="solicitudes-title">
                    <i class="fas fa-tachometer-alt"></i> <?= $welcome_title ?>
                </h2>
                <div class="welcome-subtitle" style="text-align: center; margin-bottom: 2rem; color: #fff; font-size: 1.1rem;">
                    Bienvenido, <?= $admin_name ?>
                </div>
            <?php else: ?>
                <h2 class="solicitudes-title">
                    <i class="fas fa-book-reader"></i> <?= $welcome_title ?>
                </h2>
            <?php endif; ?>
            
            <div class="main-content">
                <div class="welcome-container">
            
            <div class="welcome-header-content">
                
                <div class="welcome-image">
                    <img src="/repositorio/img/12.png" alt="Ilustración del Repositorio Académico" loading="lazy">
                </div>
                
                <p class="welcome-intro"><?= $welcome_intro ?></p>

            </div>

            <hr>
            <h3><?= $instructions['title'] ?></h3>
            <ul class="instructions-list detailed">
                <?php foreach ($instructions['points'] as $instruction): ?>
                    <li><i class="fas fa-check-circle"></i> <div><?= $instruction ?></div></li>
                <?php endforeach; ?>
            </ul>

            <?php if ($id_rol == 3 && !empty($tesis_recientes)): ?>
            <hr>
            <h3><i class="fas fa-clock"></i> Tesis Recientes Disponibles</h3>
            <div class="tesis-preview">
                <?php foreach ($tesis_recientes as $tesis): ?>
                <div class="tesis-item">
                    <h4><a href="/repositorio/vista/verTesis.php?id=<?= $tesis['id_tesis'] ?>"><?= htmlspecialchars($tesis['titulo']) ?></a></h4>
                    <p><strong>Autor:</strong> <?= htmlspecialchars($tesis['autor']) ?></p>
                    <p><strong>Categoría:</strong> <?= htmlspecialchars($tesis['categoria']) ?></p>
                    <p><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($tesis['fecha_subida'])) ?></p>
                    <a href="/repositorio/vista/verTesis.php?id=<?= $tesis['id_tesis'] ?>" class="btn-preview">Ver Detalles</a>
                </div>
                <?php endforeach; ?>
            </div>
            <p style="text-align: center; margin-top: 20px;">
                <a href="/repositorio/vista/verTesis.php" class="btn-primary">Ver Todas las Tesis</a>
            </p>
            <?php endif; ?>
                </div>
            </div>
        </div> <!-- Fin admin-container -->
    </div> <!-- Fin admin-main-wrapper -->
</body>
</html>

<?php
// Incluir el pie de página
include __DIR__ . '/pie.php';
?>