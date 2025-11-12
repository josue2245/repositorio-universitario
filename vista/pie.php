<?php
// pie.php - PIE DE PÁGINA EDITABLE Y MEJORADO
// Cargar configuración dinámica del pie
try {
    require_once __DIR__ . '/../modelo/modeloConfiguracionPie.php';
    $modeloPie = new ModeloConfiguracionPie();
    $modeloPie->crearTabla(); // Asegurar que la tabla existe
    $configPie = $modeloPie->obtenerConfiguracion();
} catch (Exception $e) {
    // Valores por defecto si hay error
    $configPie = [
        'titulo_institucional' => 'Repositorio Institucional',
        'descripcion' => 'Plataforma dedicada a la gestión, preservación y difusión de tesis universitarias.',
        'direccion' => 'Sede Central: [Dirección / Campus Principal]',
        'telefono' => '+7971406077',
        'email_soporte' => 'soporte@repositorio.edu',
        'horario_soporte' => 'Lunes a Viernes, 8:00 - 17:00',
        'facebook_url' => '#',
        'twitter_url' => '#',
        'instagram_url' => '#',
        'linkedin_url' => '#',
        'mostrar_redes' => 1,
        'mostrar_soporte' => 1,
        'texto_copyright' => 'Repositorio Institucional de Tesis. Todos los derechos reservados.',
        'version_sistema' => 'V1.5.0 - Institutional Repositorium'
    ];
}
?>
<footer class="main-footer">
    <div class="footer-container">
        
        <div class="footer-section about">
            <h2>
                <i class="fas fa-book-open"></i> <?= htmlspecialchars($configPie['titulo_institucional']) ?>
            </h2>
            <p>
                <?= htmlspecialchars($configPie['descripcion']) ?>
            </p>
            <address class="contact-info">
                <?php if (!empty($configPie['direccion'])): ?>
                <p>
                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($configPie['direccion']) ?>
                </p>
                <?php endif; ?>
                <?php if (!empty($configPie['telefono'])): ?>
                <p>
                    <i class="fas fa-phone-alt"></i> Teléfono: <?= htmlspecialchars($configPie['telefono']) ?>
                </p>
                <?php endif; ?>
            </address>
        </div>
        
        <div class="footer-section links">
            <h2>Enlaces Rápidos</h2>
            <ul>
                <li><a href="/repositorio/vista/menu.php" title="Ir a la página de inicio"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="/repositorio/vista/BuscarTesis.php" title="Explorar la colección de tesis"><i class="fas fa-search"></i> Buscar Tesis</a></li>
                <li><a href="/repositorio/vista/SubirTesis.php" title="Acceder al formulario de subida"><i class="fas fa-upload"></i> Subir Tesis</a></li>
                <li><a href="/repositorio/vista/GestionarUsuarios.php" title="Acceso de Administrador/Revisor"><i class="fas fa-user-shield"></i> Administración</a></li>
                <li><a href="/repositorio/vista/acercade.php" title="Información sobre la plataforma"><i class="fas fa-info-circle"></i> Acerca de</a></li>
            </ul>
        </div>
        
        <div class="footer-section social">
            <?php if (!empty($configPie['mostrar_redes'])): ?>
            <h2>Síguenos</h2>
            <div class="social-icons">
                <?php if (!empty($configPie['facebook_url']) && $configPie['facebook_url'] !== '#'): ?>
                <a href="<?= htmlspecialchars($configPie['facebook_url']) ?>" target="_blank" aria-label="Síguenos en Facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <?php endif; ?>
                <?php if (!empty($configPie['twitter_url']) && $configPie['twitter_url'] !== '#'): ?>
                <a href="<?= htmlspecialchars($configPie['twitter_url']) ?>" target="_blank" aria-label="Síguenos en Twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
                <?php endif; ?>
                <?php if (!empty($configPie['instagram_url']) && $configPie['instagram_url'] !== '#'): ?>
                <a href="<?= htmlspecialchars($configPie['instagram_url']) ?>" target="_blank" aria-label="Síguenos en Instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
                <?php endif; ?>
                <?php if (!empty($configPie['linkedin_url']) && $configPie['linkedin_url'] !== '#'): ?>
                <a href="<?= htmlspecialchars($configPie['linkedin_url']) ?>" target="_blank" aria-label="Conéctate en LinkedIn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($configPie['mostrar_soporte'])): ?>
            <div class="support-contact">
                <h3>Soporte Técnico</h3>
                <?php if (!empty($configPie['email_soporte'])): ?>
                <p>
                    <i class="fas fa-envelope"></i> Email: <a href="mailto:<?= htmlspecialchars($configPie['email_soporte']) ?>" title="Enviar correo a soporte"><?= htmlspecialchars($configPie['email_soporte']) ?></a>
                </p>
                <?php endif; ?>
                <?php if (!empty($configPie['horario_soporte'])): ?>
                <p>
                    <i class="fas fa-headset"></i> Horario: <?= htmlspecialchars($configPie['horario_soporte']) ?>
                </p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>
            &copy; <?php echo date("Y"); ?> <?= htmlspecialchars($configPie['texto_copyright']) ?>
            <?php if (!empty($configPie['version_sistema'])): ?>
            <span class="version-tag"><?= htmlspecialchars($configPie['version_sistema']) ?></span>
            <?php endif; ?>
            <?php if (isset($_SESSION['id_rol']) && $_SESSION['id_rol'] == 1): ?>
            <a href="/repositorio/vista/EditarPie.php" class="admin-edit-link" title="Configurar pie de página">
                <i class="fas fa-cog"></i> Configurar Pie
            </a>
            <?php endif; ?>
        </p>
    </div>
</footer>