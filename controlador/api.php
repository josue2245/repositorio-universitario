<?php
// API ULTRA SIMPLE
session_start();
header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

require_once __DIR__ . '/../modelo/Comentarios.php';
$modelo = new Comentarios();
$id_usuario = $_SESSION['id_usuario'];

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {
    case 'obtener':
        $id_tesis = (int)($_GET['id_tesis'] ?? 0);
        $comentarios = $modelo->obtener($id_tesis);
        echo json_encode(['success' => true, 'comentarios' => $comentarios]);
        break;
        
    case 'agregar':
        $id_tesis = (int)($_POST['id_tesis'] ?? 0);
        $comentario = $_POST['comentario'] ?? '';
        if ($modelo->agregar($id_tesis, $id_usuario, $comentario)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Error al agregar']);
        }
        break;
        
    case 'favorito_check':
        $id_tesis = (int)($_GET['id_tesis'] ?? 0);
        $es_favorito = $modelo->esFavorito($id_tesis, $id_usuario);
        echo json_encode(['success' => true, 'es_favorito' => $es_favorito]);
        break;
        
    case 'favorito_toggle':
        $id_tesis = (int)($_POST['id_tesis'] ?? 0);
        $resultado = $modelo->toggleFavorito($id_tesis, $id_usuario);
        echo json_encode(['success' => true, 'resultado' => $resultado]);
        break;
        
    default:
        echo json_encode(['error' => 'Acción no válida']);
}
?>