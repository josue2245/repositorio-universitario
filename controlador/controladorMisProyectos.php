<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/modelo/modeloMisProyectos.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: /repositorio/vista/login.php');
    exit;
}

$idUsuario = (int)$_SESSION['id_usuario'];
$mdl = new ModeloMisProyectos();

try {
    $misSubidas = $mdl->obtenerTesisPorUsuario($idUsuario);
    $stats = $mdl->obtenerEstadisticasUsuario($idUsuario);
    // Separar publicadas
    $publicadas = array_filter($misSubidas, function($t){ return (int)$t['id_estado'] === 1; });

    $_REQUEST['misSubidas'] = $misSubidas;
    $_REQUEST['publicadas'] = $publicadas;
    $_REQUEST['misStats'] = $stats;
    include __DIR__ . '/../vista/MisProyectos.php';
} catch (Throwable $e) {
    $_SESSION['flash_error'] = 'Error al cargar tus proyectos: ' . $e->getMessage();
    header('Location: /repositorio/vista/solicitudes.php');
    exit;
}

?>
