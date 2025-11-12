<?php
class ModeloEditarTesis {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/connect_db.php';
        $this->db = Conectar::conexion();
    }

    /** Retorna una tesis por id con joins para mostrar nombres legibles */
    public function obtenerTesisPorId(int $id_tesis) {
        $sql = "SELECT 
                t.id_tesis,
                t.titulo,
                t.resumen,
                t.ruta_archivo_pdf,
                t.fecha_publicacion,
                t.palabras_clave,
                t.id_autor,
                t.id_rol_autor,
                t.id_asesor_interno,
                t.id_asesor_externo,
                t.id_categoria,
                t.id_usuario_sube,
                t.id_estado,
                et.descripcion AS estado_descripcion,
                t.fecha_subida,
                c.nombre AS nombre_categoria,
                a.nombre_completo AS nombre_autor,
                r.rol AS rol_autor,
                ai.nombre_completo AS asesor_interno,
                ae.nombre_completo AS asesor_externo,
                u.nombre AS nombre_usuario
            FROM tesis t
            LEFT JOIN categorias c ON t.id_categoria = c.id_categoria
            LEFT JOIN autores a ON t.id_autor = a.id_autor
            LEFT JOIN roles_autor r ON t.id_rol_autor = r.id_rol_autor
            LEFT JOIN asesores ai ON t.id_asesor_interno = ai.id_asesor
            LEFT JOIN asesores ae ON t.id_asesor_externo = ae.id_asesor
            LEFT JOIN usuario u ON t.id_usuario_sube = u.id_usuario
            LEFT JOIN estado_tesis et ON t.id_estado = et.id_estado
            WHERE t.id_tesis = ? LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id_tesis);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** Buscar o crear autor por nombre (compatibilidad con el flujo de subida) */
    private function findOrCreateAutor(string $nombreCompleto): int {
        $nombre = trim($nombreCompleto);
        if ($nombre === '') return 0;
        $stmt = $this->db->prepare('SELECT id_autor FROM autores WHERE nombre_completo = ? LIMIT 1');
        if ($stmt === false) throw new Exception('Prepare failed (select autores): '.$this->db->error);
        $stmt->bind_param('s', $nombre); $stmt->execute(); $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) { $stmt->close(); return (int)$row['id_autor']; }
        $stmt->close();
        $stmt2 = $this->db->prepare('INSERT INTO autores (nombre_completo) VALUES (?)');
        if ($stmt2 === false) throw new Exception('Prepare failed (insert autores): '.$this->db->error);
        $stmt2->bind_param('s', $nombre); $stmt2->execute();
        $id = $stmt2->insert_id; $stmt2->close();
        return (int)($id ?: 0);
    }

    private function findOrCreateAsesor(string $nombreCompleto): int {
        $nombre = trim($nombreCompleto);
        if ($nombre === '') return 0;
        $stmt = $this->db->prepare('SELECT id_asesor FROM asesores WHERE nombre_completo = ? LIMIT 1');
        if ($stmt === false) throw new Exception('Prepare failed (select asesores): '.$this->db->error);
        $stmt->bind_param('s', $nombre); $stmt->execute(); $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) { $stmt->close(); return (int)$row['id_asesor']; }
        $stmt->close();
        $stmt2 = $this->db->prepare('INSERT INTO asesores (nombre_completo) VALUES (?)');
        if ($stmt2 === false) throw new Exception('Prepare failed (insert asesores): '.$this->db->error);
        $stmt2->bind_param('s', $nombre); $stmt2->execute();
        $id = $stmt2->insert_id; $stmt2->close();
        return (int)($id ?: 0);
    }

    /** Actualiza una tesis. $file es opcional (estructura $_FILES['archivo_tesis']) */
    public function actualizarTesis(int $id_tesis, array $datos, $file = null) {
        // Obtener ruta actual
        $stmt = $this->db->prepare('SELECT ruta_archivo_pdf FROM tesis WHERE id_tesis = ? LIMIT 1');
        $stmt->bind_param('i', $id_tesis); $stmt->execute(); $res = $stmt->get_result();
        $rutaActual = null; if ($row = $res->fetch_assoc()) $rutaActual = $row['ruta_archivo_pdf']; $stmt->close();

        // Normalizar campos
        $titulo = trim((string)($datos['titulo'] ?? ''));
        $resumen = trim((string)($datos['resumen'] ?? ''));
        $fecha_publicacion = trim((string)($datos['fecha_publicacion'] ?? '')) ?: date('Y-m-d');
        $palabras = trim((string)($datos['palabras_clave'] ?? '')) ?: null;
        $categoria = (int)($datos['categoria'] ?? 0);
        $tipo = (int)($datos['tipo'] ?? 0);
        $autorNombre = trim((string)($datos['autor'] ?? ''));
        $asesorIntNombre = trim((string)($datos['asesor_interno'] ?? ''));
        $asesorExtNombre = trim((string)($datos['asesor_externo'] ?? ''));
        $idEstado = isset($datos['id_estado']) ? (int)$datos['id_estado'] : null;

        // Resolver ids de autor/asesores si vienen nombres
        $idAutor = is_numeric($datos['id_autor'] ?? null) ? (int)$datos['id_autor'] : 0;
        if ($idAutor <= 0 && $autorNombre !== '') $idAutor = $this->findOrCreateAutor($autorNombre);
        $idAsesorInt = is_numeric($datos['id_asesor_interno'] ?? null) ? (int)$datos['id_asesor_interno'] : 0;
        if ($idAsesorInt <= 0 && $asesorIntNombre !== '') $idAsesorInt = $this->findOrCreateAsesor($asesorIntNombre);
        $idAsesorExt = is_numeric($datos['id_asesor_externo'] ?? null) ? (int)$datos['id_asesor_externo'] : 0;
        if ($idAsesorExt <= 0 && $asesorExtNombre !== '') $idAsesorExt = $this->findOrCreateAsesor($asesorExtNombre);

        // Si llega archivo, procesarlo
        $rutaNueva = $rutaActual;
        if ($file && !empty($file['tmp_name']) && $file['error'] === UPLOAD_ERR_OK) {
            if (mime_content_type($file['tmp_name']) !== 'application/pdf') {
                return ['ok'=>false,'msg'=>'El archivo debe ser PDF'];
            }
            if ($file['size'] > 50 * 1024 * 1024) return ['ok'=>false,'msg'=>'El archivo excede 50MB'];
            $root = $_SERVER['DOCUMENT_ROOT'] . '/repositorio';
            $dirPdf = $root . '/uploads/tesis';
            if (!is_dir($dirPdf)) @mkdir($dirPdf, 0775, true);
            $nombreBase = 'tesis_' . bin2hex(random_bytes(5));
            $pdfFilename = $nombreBase . '.pdf';
            $destino = $dirPdf . '/' . $pdfFilename;
            if (!@move_uploaded_file($file['tmp_name'], $destino)) {
                return ['ok'=>false,'msg'=>'No se pudo mover el archivo'];
            }
            $rutaNueva = $pdfFilename;
        }

        // Preparar update
        $this->db->begin_transaction();
        try {
            $sql = 'UPDATE tesis SET titulo = ?, resumen = ?, ruta_archivo_pdf = ?, fecha_publicacion = ?, palabras_clave = ?, id_autor = ?, id_rol_autor = ?, id_asesor_interno = ?, id_asesor_externo = ?, id_categoria = ?' . (is_int($idEstado) ? ', id_estado = ?' : '') . ' WHERE id_tesis = ?';
            $stmt = $this->db->prepare($sql);
            if ($stmt === false) throw new Exception('Prepare failed (update tesis): ' . $this->db->error . ' -- SQL: ' . $sql);

            // Bind dinámico según si id_estado llegó
            if (is_int($idEstado)) {
                $stmt->bind_param('sssssiiiiiii', $titulo, $resumen, $rutaNueva, $fecha_publicacion, $palabras, $idAutor, $tipo, $idAsesorInt, $idAsesorExt, $categoria, $idEstado, $id_tesis);
            } else {
                $stmt->bind_param('sssssiiiiii', $titulo, $resumen, $rutaNueva, $fecha_publicacion, $palabras, $idAutor, $tipo, $idAsesorInt, $idAsesorExt, $categoria, $id_tesis);
            }

            if (!$stmt->execute()) throw new Exception('Error update tesis: ' . $stmt->error);
            $stmt->close();

            // Si hubo archivo nuevo, borrar el anterior
            if ($rutaNueva !== $rutaActual && !empty($rutaActual)) {
                $full = $_SERVER['DOCUMENT_ROOT'] . '/repositorio/' . ltrim($rutaActual, '/');
                if (file_exists($full)) @unlink($full);
            }

            $this->db->commit();
            return ['ok'=>true,'msg'=>'Tesis actualizada','id_tesis'=>$id_tesis];
        } catch (Throwable $e) {
            $this->db->rollback();
            return ['ok'=>false,'msg'=>'Error al actualizar: ' . $e->getMessage()];
        }
    }

    // Métodos auxiliares para poblar selects (delegar a ModeloTesis si existe)
    public function obtenerCategorias(): array {
        if (file_exists($_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesis.php')) {
            require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesis.php';
            $m = new ModeloTesis();
            return $m->obtenerCategorias();
        }
        $out = []; $res = $this->db->query('SELECT id_categoria,nombre FROM categorias ORDER BY nombre ASC'); if ($res) while ($r = $res->fetch_assoc()) $out[] = $r; return $out;
    }

    public function obtenerTiposAutor(): array {
        if (file_exists($_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesis.php')) {
            require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesis.php';
            $m = new ModeloTesis();
            return $m->obtenerTiposAutor();
        }
        $out = []; $res = $this->db->query('SELECT id_rol_autor AS id_tipo, rol AS tipo FROM roles_autor ORDER BY id_rol_autor ASC'); if ($res) while ($r = $res->fetch_assoc()) $out[] = $r; return $out;
    }
}
?>
