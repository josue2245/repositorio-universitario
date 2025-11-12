<?php

class ModeloTesisLista {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/connect_db.php';
        $this->db = Conectar::conexion();
        if (!$this->db) throw new Exception('No DB');
    }

    /**
     * Retorna todas las tesis aprobadas (id_estado = 1) con datos relacionados.
     * Devuelve un array de filas con: id_tesis, titulo, resumen, ruta_archivo_pdf, fecha_publicacion,
     * palabras_clave, id_categoria, nombre_categoria, id_autor, nombre_autor, id_rol_autor, rol,
     * id_asesor_interno, asesor_interno, id_asesor_externo, asesor_externo, id_usuario_sube
     */
    public function obtenerTesisAprobadas(): array {
        $sql = "SELECT t.id_tesis, t.titulo, t.resumen, t.ruta_archivo_pdf, t.fecha_publicacion, t.palabras_clave,
                t.id_categoria, c.nombre AS nombre_categoria,
                t.id_autor, a.nombre_completo AS nombre_autor,
                t.id_rol_autor, r.rol AS rol_autor,
                t.id_asesor_interno, ai.nombre_completo AS asesor_interno,
                t.id_asesor_externo, ae.nombre_completo AS asesor_externo,
                t.id_usuario_sube
            FROM tesis t
            LEFT JOIN categorias c ON t.id_categoria = c.id_categoria
            LEFT JOIN autores a ON t.id_autor = a.id_autor
            LEFT JOIN roles_autor r ON t.id_rol_autor = r.id_rol_autor
            LEFT JOIN asesores ai ON t.id_asesor_interno = ai.id_asesor
            LEFT JOIN asesores ae ON t.id_asesor_externo = ae.id_asesor
            WHERE t.id_estado = 1
            ORDER BY t.fecha_subida DESC";
        $res = $this->db->query($sql);
        $data = [];
        if ($res) while ($row = $res->fetch_assoc()) $data[] = $row;
        return $data;
    }

    /**
     * Retorna las N tesis aprobadas más recientes.
     * @param int $limit
     * @return array
     */
    public function obtenerTesisAprobadasRecientes(int $limit = 10): array {
        $limit = max(1, min(100, $limit));
        $sql = "SELECT t.id_tesis, t.titulo, t.resumen, t.ruta_archivo_pdf, t.fecha_publicacion, t.palabras_clave,
                t.id_categoria, c.nombre AS nombre_categoria,
                t.id_autor, a.nombre_completo AS nombre_autor,
                t.id_rol_autor, r.rol AS rol_autor,
                t.id_asesor_interno, ai.nombre_completo AS asesor_interno,
                t.id_asesor_externo, ae.nombre_completo AS asesor_externo,
                t.id_usuario_sube, t.fecha_subida
            FROM tesis t
            LEFT JOIN categorias c ON t.id_categoria = c.id_categoria
            LEFT JOIN autores a ON t.id_autor = a.id_autor
            LEFT JOIN roles_autor r ON t.id_rol_autor = r.id_rol_autor
            LEFT JOIN asesores ai ON t.id_asesor_interno = ai.id_asesor
            LEFT JOIN asesores ae ON t.id_asesor_externo = ae.id_asesor
            WHERE t.id_estado = 1
            ORDER BY t.fecha_subida DESC
            LIMIT " . intval($limit);
        $res = $this->db->query($sql);
        $data = [];
        if ($res) while ($row = $res->fetch_assoc()) $data[] = $row;
        return $data;
    }

    /**
     * Busca tesis aprobadas por término en varios campos.
     * Coincide por LIKE en: título, resumen, palabras clave, autor, categoría y asesores.
     * Devuelve mismas columnas que obtenerTesisAprobadas().
     * @param string $q
     * @return array
     */
    public function buscarTesisAprobadas(string $q, int $limit = 0): array {
        $pattern = '%' . $this->db->real_escape_string($q) . '%';
        $sql = "SELECT t.id_tesis, t.titulo, t.resumen, t.ruta_archivo_pdf, t.fecha_publicacion, t.palabras_clave,
                t.id_categoria, c.nombre AS nombre_categoria,
                t.id_autor, a.nombre_completo AS nombre_autor,
                t.id_rol_autor, r.rol AS rol_autor,
                t.id_asesor_interno, ai.nombre_completo AS asesor_interno,
                t.id_asesor_externo, ae.nombre_completo AS asesor_externo,
                t.id_usuario_sube
            FROM tesis t
            LEFT JOIN categorias c ON t.id_categoria = c.id_categoria
            LEFT JOIN autores a ON t.id_autor = a.id_autor
            LEFT JOIN roles_autor r ON t.id_rol_autor = r.id_rol_autor
            LEFT JOIN asesores ai ON t.id_asesor_interno = ai.id_asesor
            LEFT JOIN asesores ae ON t.id_asesor_externo = ae.id_asesor
            WHERE t.id_estado = 1 AND (
                t.titulo LIKE ? OR t.resumen LIKE ? OR t.palabras_clave LIKE ? OR
                a.nombre_completo LIKE ? OR c.nombre LIKE ? OR
                ai.nombre_completo LIKE ? OR ae.nombre_completo LIKE ?
            )
            ORDER BY t.fecha_subida DESC";
        if ($limit > 0) {
            $sql .= " LIMIT " . intval($limit);
        }

        $stmt = $this->db->prepare($sql);
        if ($stmt === false) throw new Exception('Prepare failed (buscar tesis): ' . $this->db->error);
        // 7 parámetros tipo string
        $stmt->bind_param('sssssss', $pattern, $pattern, $pattern, $pattern, $pattern, $pattern, $pattern);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        while ($row = $res->fetch_assoc()) $data[] = $row;
        $stmt->close();
        return $data;
    }

    /**
     * Retorna tesis por id_estado (opcional limit)
     * @param int $estadoId
     * @return array
     */
    public function obtenerTesisPorEstado(int $estadoId): array {
        $sql = "SELECT t.id_tesis, t.titulo, t.ruta_archivo_pdf, t.fecha_subida, t.id_usuario_sube, t.comentario_rechazo, u.nombre AS nombre_usuario
            FROM tesis t
            LEFT JOIN usuario u ON t.id_usuario_sube = u.id_usuario
            WHERE t.id_estado = ?
            ORDER BY t.fecha_subida DESC";
        $stmt = $this->db->prepare($sql);
        if ($stmt === false) throw new Exception('Prepare failed (obtenerPorEstado): '.$this->db->error);
        $stmt->bind_param('i', $estadoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        while ($row = $res->fetch_assoc()) $data[] = $row;
        $stmt->close();
        return $data;
    }

    /**
     * Retorna la información completa de una tesis por id, incluyendo metadatos técnicos y rutas de preview si existen.
     * @param int $id
     * @return array|null
     */
    public function obtenerTesisPorId(int $id): ?array {
        $sql = "SELECT t.id_tesis, t.titulo, t.resumen, t.ruta_archivo_pdf, t.fecha_publicacion, t.palabras_clave,
                t.id_categoria, c.nombre AS nombre_categoria,
                t.id_autor, a.nombre_completo AS nombre_autor,
                t.id_rol_autor, r.rol AS rol_autor,
                t.id_asesor_interno, ai.nombre_completo AS asesor_interno,
                t.id_asesor_externo, ae.nombre_completo AS asesor_externo,
                t.id_usuario_sube, t.fecha_subida,
                u.nombre AS nombre_usuario,
                m.paginas_totales AS paginas_totales, m.tamano_archivo AS tamano_archivo, m.fecha_creacion_pdf AS fecha_creacion_pdf, m.software_creacion AS software_creacion
            FROM tesis t
            LEFT JOIN categorias c ON t.id_categoria = c.id_categoria
            LEFT JOIN autores a ON t.id_autor = a.id_autor
            LEFT JOIN roles_autor r ON t.id_rol_autor = r.id_rol_autor
            LEFT JOIN asesores ai ON t.id_asesor_interno = ai.id_asesor
            LEFT JOIN asesores ae ON t.id_asesor_externo = ae.id_asesor
            LEFT JOIN metadatos_tesis m ON t.id_tesis = m.id_tesis
            LEFT JOIN usuario u ON t.id_usuario_sube = u.id_usuario
            WHERE t.id_tesis = ? LIMIT 1";

        $stmt = $this->db->prepare($sql);
        if ($stmt === false) throw new Exception('Prepare failed (detalle tesis): '.$this->db->error);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        if (!$row) return null;

        // Buscar previews en disco por patrón usando el nombre base del PDF
        $row['imagenes'] = [];
        try {
            $base = pathinfo($row['ruta_archivo_pdf'], PATHINFO_FILENAME);
            $dir = rtrim($_SERVER['DOCUMENT_ROOT'], '\/') . '/repositorio/uploads/imagenes_tesis';
            if (is_dir($dir)) {
                $pattern = $dir . '/pdf_page_' . $base . '_*';
                foreach (glob($pattern) as $f) {
                    if (is_file($f)) $row['imagenes'][] = '/repositorio/uploads/imagenes_tesis/' . basename($f);
                }
            }
        } catch (Throwable $e) {
            // ignorar
        }

        return $row;
    }

    /**
     * Retorna todos los estados definidos en la tabla estado_tesis.
     * Si la tabla no existe o falla la consulta, devuelve un set por defecto
     * con los estados clásicos (1=Aprobada,2=Pendiente,3=Rechazada,4=En Revisión).
     * @return array
     */
    public function obtenerEstados(): array {
        $sql = "SELECT id_estado, nombre, clase_css, COALESCE(orden, id_estado) AS orden FROM estado_tesis ORDER BY orden, id_estado";
        $res = $this->db->query($sql);
        $estados = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                // normalizar keys a nombres esperados
                $estados[] = [
                    'id_estado' => (int)$row['id_estado'],
                    'nombre' => $row['nombre'] ?? ('Estado ' . $row['id_estado']),
                    'clase_css' => $row['clase_css'] ?? '',
                    'orden' => isset($row['orden']) ? (int)$row['orden'] : (int)$row['id_estado']
                ];
            }
            return $estados;
        }

        // Fallback si la tabla no existe o la consulta falló
        return [
            ['id_estado' => 2, 'nombre' => 'Pendiente', 'clase_css' => 'bg-warning', 'orden' => 2],
            ['id_estado' => 4, 'nombre' => 'En Revisión', 'clase_css' => 'bg-info', 'orden' => 4],
            ['id_estado' => 1, 'nombre' => 'Aprobada', 'clase_css' => 'bg-success', 'orden' => 1],
            ['id_estado' => 3, 'nombre' => 'Rechazada', 'clase_css' => 'bg-danger', 'orden' => 3],
        ];
    }

    /**
     * Obtiene el conteo total de solicitudes pendientes (estados 2 y 4)
     * @return int
     */
    public function obtenerConteoSolicitudesPendientes(): int {
        $sql = "SELECT COUNT(*) as total FROM tesis WHERE id_estado IN (2, 4)";
        $res = $this->db->query($sql);
        if ($res && $row = $res->fetch_assoc()) {
            return (int)$row['total'];
        }
        return 0;
    }
}

?>