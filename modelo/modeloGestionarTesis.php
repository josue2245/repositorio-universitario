<?php
class modeloGestionarTesis {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/connect_db.php";
        $this->db = Conectar::conexion();
    }

    /**
     * Obtener tesis con filtros similares a modeloUsuarios.
     * $filtro['general'] aplicará LIKE a titulo, palabras_clave, autores y fecha_subida
     */
    public function obtenerTesis($filtro = []) {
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
            WHERE 1=1";

        $params = [];
        $types = '';

        if (!empty($filtro['general'])) {
            $sql .= " AND (t.titulo LIKE ? OR t.palabras_clave LIKE ? OR a.nombre_completo LIKE ? OR DATE(t.fecha_subida) LIKE ? )";
            $like = "%" . $filtro['general'] . "%";
            $params = [$like, $like, $like, $like];
            $types = 'ssss';
        }

        $sql .= " ORDER BY t.id_tesis DESC";
        $stmt = $this->db->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }

    public function eliminarTesis($id_tesis) {
        // obtener ruta para borrar archivo
        $stmt = $this->db->prepare("SELECT ruta_archivo_pdf FROM tesis WHERE id_tesis = ? LIMIT 1");
        $stmt->bind_param('i', $id_tesis);
        $stmt->execute();
        $res = $stmt->get_result();
        $ruta = null;
        if ($row = $res->fetch_assoc()) $ruta = $row['ruta_archivo_pdf'];
        $stmt->close();

        $stmt2 = $this->db->prepare("DELETE FROM tesis WHERE id_tesis = ?");
        $stmt2->bind_param('i', $id_tesis);
        $ok = $stmt2->execute();
        $stmt2->close();

        if ($ok && !empty($ruta)) {
            $full = $_SERVER['DOCUMENT_ROOT'] . '/repositorio/' . ltrim($ruta, '/');
            if (file_exists($full)) @unlink($full);
        }
        return $ok === true ? true : $this->db->error;
    }
}
?>
