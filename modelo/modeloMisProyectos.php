<?php
class ModeloMisProyectos {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/connect_db.php';
        $this->db = Conectar::conexion();
        if (!$this->db) throw new Exception('No DB');
    }

    /**
     * Obtiene todas las tesis subidas por un usuario con datos relacionados.
     * @param int $idUsuario
     * @return array
     */
    public function obtenerTesisPorUsuario(int $idUsuario): array {
    $sql = "SELECT t.id_tesis, t.titulo, t.resumen, t.ruta_archivo_pdf, t.fecha_subida, t.fecha_publicacion,
               t.id_estado, t.comentario_rechazo, COALESCE(est.descripcion, 'N/D') AS estado_nombre, '' AS clase_css,
                       t.id_categoria, COALESCE(c.nombre, '') AS nombre_categoria,
                       m.paginas_totales, m.tamano_archivo, t.id_autor
                FROM tesis t
                LEFT JOIN estado_tesis est ON t.id_estado = est.id_estado
                LEFT JOIN categorias c ON t.id_categoria = c.id_categoria
                LEFT JOIN metadatos_tesis m ON t.id_tesis = m.id_tesis
                WHERE t.id_usuario_sube = ?
                ORDER BY t.fecha_subida DESC";

        $stmt = $this->db->prepare($sql);
        if ($stmt === false) throw new Exception('Prepare failed (obtenerTesisPorUsuario): ' . $this->db->error);
        $stmt->bind_param('i', $idUsuario);
        if (!$stmt->execute()) throw new Exception('Execute failed (obtenerTesisPorUsuario): ' . $stmt->error);
        $res = $stmt->get_result();
        $data = [];
        while ($row = $res->fetch_assoc()) {
            // Normalizar algunos campos para la vista
            $row['tamano_display'] = isset($row['tamano_archivo']) && is_numeric($row['tamano_archivo']) ? round($row['tamano_archivo']/1024/1024,2).' MB' : 'N/A';
            $row['paginas_totales'] = $row['paginas_totales'] ?? 'N/A';
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }

    /**
     * Obtiene estadísticas por estado para las tesis de un usuario.
     * Devuelve un array con 'total' y 'by_estado' => [id_estado => ['nombre'=>..., 'count'=>..., 'clase_css'=>...]]
     * @param int $idUsuario
     * @return array
     */
    public function obtenerEstadisticasUsuario(int $idUsuario): array {
        // Intentamos agrupar por los estados declarados en la tabla estado_tesis
    $sql = "SELECT est.id_estado, COALESCE(est.descripcion,'N/D') AS nombre, '' AS clase_css, COUNT(t.id_tesis) AS cnt
                FROM estado_tesis est
                LEFT JOIN tesis t ON t.id_estado = est.id_estado AND t.id_usuario_sube = ?
                GROUP BY est.id_estado, est.descripcion
                ORDER BY est.id_estado";

        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            // Si la tabla estado_tesis no existe o la consulta falla, usamos un fallback
            return $this->fallbackEstadisticas($idUsuario);
        }
        $stmt->bind_param('i', $idUsuario);
        if (!$stmt->execute()) throw new Exception('Execute failed (obtenerEstadisticasUsuario): ' . $stmt->error);
        $res = $stmt->get_result();
        $byEstado = [];
        $total = 0;
        while ($r = $res->fetch_assoc()) {
            $id = (int)$r['id_estado'];
            $cnt = (int)$r['cnt'];
            $total += $cnt;
            $byEstado[$id] = ['nombre' => $r['nombre'], 'count' => $cnt, 'clase_css' => $r['clase_css']];
        }
        $stmt->close();
        return ['total' => $total, 'by_estado' => $byEstado];
    }

    /**
     * Fallback si la tabla estado_tesis no existe o la consulta falla.
     */
    private function fallbackEstadisticas(int $idUsuario): array {
        $sql = "SELECT id_estado, COUNT(*) AS cnt FROM tesis WHERE id_usuario_sube = ? GROUP BY id_estado";
        $stmt = $this->db->prepare($sql);
        if ($stmt === false) return ['total' => 0, 'by_estado' => []];
        $stmt->bind_param('i', $idUsuario);
        if (!$stmt->execute()) return ['total' => 0, 'by_estado' => []];
        $res = $stmt->get_result();
        $byEstado = [];
        $total = 0;
        while ($r = $res->fetch_assoc()) {
            $id = (int)$r['id_estado'];
            $cnt = (int)$r['cnt'];
            $byEstado[$id] = ['nombre' => 'Estado ' . $id, 'count' => $cnt, 'clase_css' => 'bg-secondary'];
            $total += $cnt;
        }
        $stmt->close();
        return ['total' => $total, 'by_estado' => $byEstado];
    }
}

?>
