<?php
// servir_pdf.php dentro de la carpeta 'vista' para servir PDFs por id_tesis
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/connect_db.php';
$db = Conectar::conexion();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo 'ID inválido';
    exit;
}

$stmt = $db->prepare('SELECT ruta_archivo_pdf FROM tesis WHERE id_tesis = ? LIMIT 1');
if ($stmt === false) {
    http_response_code(500);
    echo 'Error interno';
    exit;
}
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$row || empty($row['ruta_archivo_pdf'])) {
    if (isset($_SESSION['id_rol']) && ($_SESSION['id_rol'] === 1 || $_SESSION['id_rol'] === '1')) {
        http_response_code(404);
        echo "Archivo no encontrado (BD): ruta guardada: '" . htmlspecialchars($row['ruta_archivo_pdf'] ?? '') . "'";
        exit;
    }
    http_response_code(404);
    echo 'Archivo no encontrado';
    exit;
}

$ruta = $row['ruta_archivo_pdf'];
$docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], "\\/");

// Normalizar candidates
if (strpos($ruta, $docRoot) === 0) {
    $filePath = $ruta;
} elseif (strpos($ruta, '/') === 0) {
    $filePath = $docRoot . $ruta;
} else {
    $filePath = $docRoot . '/repositorio/' . ltrim($ruta, '/');
}

$realFile = realpath($filePath);
// Si realpath falla, intentar buscar en ubicaciones comunes (fallback)
if ($realFile === false) {
    $candidates = [];
    $baseName = basename($ruta);
    // posibles carpetas donde suelen guardarse los PDFs
    $candidates[] = $docRoot . '/repositorio/uploads/tesis/' . $baseName;
    $candidates[] = $docRoot . '/repositorio/uploads/' . $baseName;
    $candidates[] = $docRoot . '/uploads/tesis/' . $baseName;
    $candidates[] = $docRoot . '/uploads/' . $baseName;
    $candidates[] = $docRoot . '/repositorio/' . $baseName;
    $found = false;
    foreach ($candidates as $cand) {
        $rp = realpath($cand);
        if ($rp !== false && is_file($rp) && is_readable($rp)) {
            $realFile = $rp;
            $found = true;
            break;
        }
    }
    if (!$found) {
        if (isset($_SESSION['id_rol']) && ($_SESSION['id_rol'] === 1 || $_SESSION['id_rol'] === '1')) {
            http_response_code(404);
            echo "realpath() falló. filePath calculado: '" . htmlspecialchars($filePath) . "'";
            echo "\nIntentados:\n" . implode("\n", array_map('htmlspecialchars', $candidates));
            exit;
        }
        http_response_code(404);
        echo 'Archivo no encontrado';
        exit;
    }
}

// Normalizar a slashes para una verificación simple y compatible con Windows
$norm = str_replace('\\', '/', $realFile);
$norm = strtolower($norm);

// Aceptar si la ruta contiene '/uploads/tesis' (dentro de repo o fuera)
if (stripos($norm, '/uploads/tesis') === false) {
    if (isset($_SESSION['id_rol']) && ($_SESSION['id_rol'] === 1 || $_SESSION['id_rol'] === '1')) {
        http_response_code(403);
        echo "Acceso denegado por ubicación. realpath: '" . htmlspecialchars($realFile) . "' normalized: '" . htmlspecialchars($norm) . "'";
        exit;
    }
    http_response_code(403);
    echo 'Acceso denegado';
    exit;
}

if (!is_file($realFile) || !is_readable($realFile)) {
    if (isset($_SESSION['id_rol']) && ($_SESSION['id_rol'] === 1 || $_SESSION['id_rol'] === '1')) {
        http_response_code(404);
        echo "Archivo no encontrado o no legible. realpath: '" . htmlspecialchars($realFile) . "' exists: " . (is_file($realFile) ? 'sí' : 'no') . ", readable: " . (is_readable($realFile) ? 'sí' : 'no');
        exit;
    }
    http_response_code(404);
    echo 'Archivo no encontrado';
    exit;
}

// Enviar headers y el PDF
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($realFile) . '"');
header('Content-Length: ' . filesize($realFile));
header('Cache-Control: public, max-age=86400');
readfile($realFile);
exit;
