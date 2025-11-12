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
    <title>Repositorio Institucional de Tesis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="/repositorio/estilos/encabezado_inicio.css?v=<?php echo time(); ?>">
</head>
<body>

<header class="header-inicio">
    <!-- Fondo animado -->
    <div class="header-background">
        <div class="bg-pattern"></div>
        <div class="bg-overlay"></div>
        <div class="floating-elements">
            <div class="float-item" style="--delay: 0s; --x: 10%; --y: 20%;"><i class="fas fa-graduation-cap"></i></div>
            <div class="float-item" style="--delay: 2s; --x: 85%; --y: 15%;"><i class="fas fa-book"></i></div>
            <div class="float-item" style="--delay: 4s; --x: 15%; --y: 70%;"><i class="fas fa-microscope"></i></div>
            <div class="float-item" style="--delay: 6s; --x: 80%; --y: 75%;"><i class="fas fa-atom"></i></div>
            <div class="float-item" style="--delay: 8s; --x: 50%; --y: 85%;"><i class="fas fa-flask"></i></div>
        </div>
    </div>

    <!-- Contenido del header -->
    <div class="header-content">
        <div class="container">
            <!-- Navegación superior -->
            <nav class="top-nav">
                <div class="nav-brand">
                    <div class="brand-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <div class="brand-text">
                        <h1>Repositorio Institucional</h1>
                        <span>Centro de Conocimiento Académico</span>
                    </div>
                </div>

                <div class="nav-actions">
                    <?php if ($is_logged_in): ?>
                        <div class="user-info">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="user-details">
                                <span class="welcome">Bienvenido</span>
                                <span class="username"><?php echo htmlspecialchars($nombre_usuario); ?></span>
                            </div>
                            <div class="user-menu">
                                <a href="/repositorio/vista/menu.php" class="btn-dashboard">
                                    <i class="fas fa-tachometer-alt"></i>
                                    Dashboard
                                </a>
                                <a href="/repositorio/controlador/controladorLogout.php" class="btn-logout">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Salir
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="/repositorio/vista/login.php" class="btn-auth btn-login">
                                <i class="fas fa-sign-in-alt"></i>
                                Iniciar Sesión
                            </a>
                            <a href="/repositorio/vista/registrar.php" class="btn-auth btn-register">
                                <i class="fas fa-user-plus"></i>
                                Registrarse
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </nav>

            <!-- Hero Section del Header -->
            <div class="header-hero">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-star"></i>
                        <span>Plataforma de Investigación Académica</span>
                    </div>
                    
                    <h2 class="hero-title">
                        Descubre el 
                        <span class="highlight-text">Conocimiento</span>
                        <br>que Transforma el 
                        <span class="highlight-gradient">Futuro</span>
                    </h2>
                    
                    <p class="hero-description">
                        Explora miles de trabajos de investigación, tesis de grado y postgrado que representan el conocimiento científico y académico de nuestra institución. Un espacio donde la ciencia, la innovación y el saber convergen.
                    </p>

                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number" data-target="1250">0</div>
                            <div class="stat-label">Investigaciones</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <div class="stat-number" data-target="450">0</div>
                            <div class="stat-label">Investigadores</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <div class="stat-number" data-target="25">0</div>
                            <div class="stat-label">Áreas del Conocimiento</div>
                        </div>
                    </div>

                    <div class="hero-actions">
                        <a href="#explorar" class="btn-hero-primary">
                            <span>Explorar Investigaciones</span>
                            <i class="fas fa-arrow-down"></i>
                        </a>
                        <a href="#categorias" class="btn-hero-secondary">
                            <i class="fas fa-layer-group"></i>
                            <span>Ver Categorías</span>
                        </a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="visual-container">
                        <div class="knowledge-orb">
                            <div class="orb-core">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div class="orb-ring ring-1"></div>
                            <div class="orb-ring ring-2"></div>
                            <div class="orb-ring ring-3"></div>
                        </div>
                        
                        <div class="floating-cards">
                            <div class="mini-card card-1">
                                <i class="fas fa-dna"></i>
                                <span>Biotecnología</span>
                            </div>
                            <div class="mini-card card-2">
                                <i class="fas fa-robot"></i>
                                <span>IA & Robótica</span>
                            </div>
                            <div class="mini-card card-3">
                                <i class="fas fa-leaf"></i>
                                <span>Sostenibilidad</span>
                            </div>
                            <div class="mini-card card-4">
                                <i class="fas fa-brain"></i>
                                <span>Neurociencias</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Indicador de scroll -->
            <div class="scroll-indicator">
                <div class="scroll-arrow">
                    <i class="fas fa-chevron-down"></i>
                </div>
                <span>Explorar Contenido</span>
            </div>
        </div>
    </div>
</header>

<!-- Script para animaciones del contador -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animación de contadores
    const counters = document.querySelectorAll('.stat-number');
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        const increment = target / 100;
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            counter.textContent = Math.floor(current);
            
            if (current >= target) {
                counter.textContent = target;
                clearInterval(timer);
            }
        }, 20);
    };
    
    // Iniciar animación cuando el elemento sea visible
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                counters.forEach(counter => animateCounter(counter));
                observer.disconnect();
            }
        });
    });
    
    if (counters.length > 0) {
        observer.observe(counters[0].parentElement);
    }
    
    // Smooth scroll para los enlaces del hero
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>