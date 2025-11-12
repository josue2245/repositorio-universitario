<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario sea administrador
if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 1) {
    header("Location: /repositorio/vista/login.php");
    exit;
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/modelo/modeloConfiguracionPie.php';

$modelo = new ModeloConfiguracionPie();
$mensaje = '';
$tipo_mensaje = '';

try {
    // Crear tabla si no existe
    $modelo->crearTabla();

    // Procesar formulario si se envía
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_pie'])) {
        $datos = [
            'titulo_institucional' => trim($_POST['titulo_institucional'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'email_soporte' => trim($_POST['email_soporte'] ?? ''),
            'horario_soporte' => trim($_POST['horario_soporte'] ?? ''),
            'facebook_url' => trim($_POST['facebook_url'] ?? ''),
            'twitter_url' => trim($_POST['twitter_url'] ?? ''),
            'instagram_url' => trim($_POST['instagram_url'] ?? ''),
            'linkedin_url' => trim($_POST['linkedin_url'] ?? ''),
            'mostrar_redes' => isset($_POST['mostrar_redes']) ? 1 : 0,
            'mostrar_soporte' => isset($_POST['mostrar_soporte']) ? 1 : 0,
            'texto_copyright' => trim($_POST['texto_copyright'] ?? ''),
            'version_sistema' => trim($_POST['version_sistema'] ?? '')
        ];

        if ($modelo->actualizarConfiguracion($datos)) {
            $mensaje = 'Configuración del pie de página actualizada exitosamente.';
            $tipo_mensaje = 'success';
        } else {
            $mensaje = 'Error al actualizar la configuración.';
            $tipo_mensaje = 'danger';
        }
    }

    // Obtener configuración actual
    $configuracion = $modelo->obtenerConfiguracion();

} catch (Exception $e) {
    $mensaje = 'Error: ' . $e->getMessage();
    $tipo_mensaje = 'danger';
    $configuracion = [];
}

// Incluir la vista
include $_SERVER['DOCUMENT_ROOT'] . '/repositorio/vista/EditarPie.php';
?>