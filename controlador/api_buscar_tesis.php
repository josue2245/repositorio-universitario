<?php
// API de búsqueda en vivo de tesis aprobadas
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesisLista.php';
    $mdl = new ModeloTesisLista();

    $q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20; // límite por defecto para vivo
    if ($limit <= 0) $limit = 20;

    if ($q === '') {
        echo json_encode([ 'ok' => true, 'items' => [] ]);
        exit;
    }

    $items = $mdl->buscarTesisAprobadas($q, $limit);

    // Reducir payload y sanear campos principales
    $resp = array_map(function($t) {
        // Preparar previews por imágenes si existen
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
        
        return [
            'id' => (int)$t['id_tesis'],
            'titulo' => (string)$t['titulo'],
            'resumen' => (string)($t['resumen'] ?? ''),
            'categoria' => (string)($t['nombre_categoria'] ?? 'General'),
            'autor' => (string)($t['nombre_autor'] ?? 'Anónimo'),
            'fecha' => (string)($t['fecha_publicacion'] ?? ''),
            'preview_images' => $previewImgs
        ];
    }, $items);

    echo json_encode([ 'ok' => true, 'items' => $resp ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([ 'ok' => false, 'error' => $e->getMessage() ]);
}
