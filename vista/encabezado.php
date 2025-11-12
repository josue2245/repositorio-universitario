<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['usuario']);
$nombre_usuario = $_SESSION['nombre_usuario'] ?? 'Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repositorio de Tesis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="/repositorio/estilos/encabezado.css?v=<?php echo time(); ?>">
</head>
<body>

<header class="main-header">
    <div class="header-container">
        <a href="/repositorio/vista/menu.php" class="header-logo">
            <i class="fas fa-book-open"></i>
            <span>Repositorio</span>
        </a>

        <nav class="main-nav" id="main-nav">
            <ul>
                <?php
                if ($is_logged_in && isset($_SESSION['opciones']) && !empty($_SESSION['opciones'])) {
                    echo '<li><a href="/repositorio/vista/menu.php"><i class="fas fa-home"></i> Inicio</a></li>';
                    foreach ($_SESSION['opciones'] as $opcion) {
                        // Omitir cualquier opción de menú que haga referencia a 'buscar'
                        if (stripos($opcion['descripcion'], 'buscar') !== false) continue;

                        $icono = 'fa-chevron-right';
                        if (stripos($opcion['descripcion'], 'gestionar') !== false) $icono = 'fa-tasks';
                        if (stripos($opcion['descripcion'], 'subir') !== false) $icono = 'fa-upload';
                        if (stripos($opcion['descripcion'], 'proyectos') !== false) $icono = 'fa-folder-open';
                        if (stripos($opcion['descripcion'], 'usuarios') !== false) $icono = 'fa-users-cog';
                        
                        // Manejo especial para solicitudes con notificaciones
                        if (stripos($opcion['descripcion'], 'solicitudes') !== false) {
                            $icono = 'fa-bell';
                            
                            // Obtener conteo de solicitudes pendientes para administradores
                            $notificaciones = 0;
                            if (isset($_SESSION['id_rol']) && $_SESSION['id_rol'] == 1) { // Solo para administradores
                                try {
                                    require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/modelo/modeloTesisLista.php';
                                    $modeloNotif = new ModeloTesisLista();
                                    $notificaciones = $modeloNotif->obtenerConteoSolicitudesPendientes();
                                } catch (Exception $e) {
                                    $notificaciones = 0;
                                }
                            }
                            
                            $badge = $notificaciones > 0 ? '<span class="notification-badge">' . $notificaciones . '</span>' : '';
                            echo '<li><a href="' . htmlspecialchars($opcion['ruta']) . '"><i class="fas ' . $icono . '"></i> ' . htmlspecialchars($opcion['descripcion']) . $badge . '</a></li>';
                        }
                        // Manejo especial para gestionar tesis con notificaciones
                        elseif (stripos($opcion['descripcion'], 'gestionar') !== false && stripos($opcion['descripcion'], 'tesis') !== false) {
                            $icono = 'fa-tasks';
                            
                            // Obtener conteo de tesis pendientes para administradores
                            $notificaciones = 0;
                            if (isset($_SESSION['id_rol']) && $_SESSION['id_rol'] == 1) { // Solo para administradores
                                try {
                                    require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/modelo/modeloTesisLista.php';
                                    $modeloNotif = new ModeloTesisLista();
                                    $notificaciones = $modeloNotif->obtenerConteoSolicitudesPendientes();
                                } catch (Exception $e) {
                                    $notificaciones = 0;
                                }
                            }
                            
                            $badge = $notificaciones > 0 ? '<span class="notification-badge">' . $notificaciones . '</span>' : '';
                            echo '<li><a href="' . htmlspecialchars($opcion['ruta']) . '"><i class="fas ' . $icono . '"></i> ' . htmlspecialchars($opcion['descripcion']) . $badge . '</a></li>';
                        } else {
                            echo '<li><a href="' . htmlspecialchars($opcion['ruta']) . '"><i class="fas ' . $icono . '"></i> ' . htmlspecialchars($opcion['descripcion']) . '</a></li>';
                        }
                    }
                } else {
                    echo '<li><a href="/repositorio/vista/inicio.php"><i class="fas fa-home"></i> Inicio</a></li>';
                }
                echo '<li><a href="/repositorio/vista/acercade.php"><i class="fas fa-info-circle"></i> Acerca de</a></li>';
                ?>
            </ul>
        </nav>

        <div class="header-actions">
            <?php if ($is_logged_in): ?>
                <div class="user-menu" id="user-menu">
                    <button class="user-menu-toggle">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($nombre_usuario); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <ul class="user-submenu">
                        <li><a href="/repositorio/vista/MiPerfil.php"><i class="fas fa-user-edit"></i> Mi Perfil</a></li>
                        <li><a href="/repositorio/controlador/controladorLogout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="/repositorio/vista/login.php" class="login-button">Iniciar Sesión</a>
            <?php endif; ?>
            <button class="mobile-menu-toggle" id="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userMenu = document.getElementById('user-menu');
    if (userMenu) {
        userMenu.addEventListener('click', function(event) {
            this.classList.toggle('active');
            event.stopPropagation();
        });
    }

    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mainNav = document.getElementById('main-nav');
    if (mobileMenuToggle && mainNav) {
        mobileMenuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('active');
        });
    }

    document.addEventListener('click', function(event) {
        if (userMenu && !userMenu.contains(event.target)) {
            userMenu.classList.remove('active');
        }
    });
});
</script>

