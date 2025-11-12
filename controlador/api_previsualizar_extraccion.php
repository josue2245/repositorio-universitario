<?php
header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false,'msg'=>'Método no permitido']); exit; }
if (!isset($_SESSION['id_usuario'])) { http_response_code(401); echo json_encode(['ok'=>false,'msg'=>'No autenticado']); exit; }

try {
    require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/servicioExtraccion.php';
    $serv = new ServicioExtraccionTesis();
    if (empty($_FILES['archivo'])) { http_response_code(400); echo json_encode(['ok'=>false,'msg'=>'Archivo faltante']); exit; }
    $resp = $serv->previsualizar($_FILES['archivo']);
    echo json_encode($resp, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'=>false,
        'msg'=>'Error interno',
        'err'=>$e->getMessage(),
        'trace'=>$e->getTraceAsString()
    ]);
}
