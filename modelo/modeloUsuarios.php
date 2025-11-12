<?php
class modeloUsuarios {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/connect_db.php";
        $this->db = Conectar::conexion();
    }

    // Obtener todos los usuarios con su rol
    public function obtenerUsuarios($filtro = []) {
        $sql = "SELECT u.id_usuario, u.nombre, u.correo, r.rol as nombre_rol, u.fecha_registro FROM usuario u INNER JOIN rol r ON u.id_rol = r.id_rol WHERE 1=1";
        $params = [];
        $types = '';

        // Filtro general: busca en todos los campos
        if (!empty($filtro['general'])) {
            $sql .= " AND (u.nombre LIKE ? OR u.correo LIKE ? OR r.rol LIKE ? OR DATE(u.fecha_registro) LIKE ?)";

            $like = "%" . $filtro['general'] . "%";
            $params = [$like, $like, $like, $like];
            $types = 'ssss';
        } else {
            // Filtros individuales (por compatibilidad)
            if (!empty($filtro['nombre'])) {
                $sql .= " AND u.nombre LIKE ?";
                $params[] = "%" . $filtro['nombre'] . "%";
                $types .= 's';
            }
            if (!empty($filtro['correo'])) {
                $sql .= " AND u.correo LIKE ?";
                $params[] = "%" . $filtro['correo'] . "%";
                $types .= 's';
            }
            if (!empty($filtro['rol'])) {
                $sql .= " AND r.rol LIKE ?";
                $params[] = "%" . $filtro['rol'] . "%";
                $types .= 's';
            }
            if (!empty($filtro['fecha'])) {
                $sql .= " AND DATE(u.fecha_registro) LIKE ?";
                $params[] = "%" . $filtro['fecha'] . "%";
                $types .= 's';
            }
        }

        $sql .= " ORDER BY u.id_usuario DESC";
        $stmt = $this->db->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuarios = [];
        while ($row = $resultado->fetch_assoc()) {
            $usuarios[] = $row;
        }
        return $usuarios;
    }

    public function actualizarUsuario($id_usuario, $nombre, $correo, $rol, $fecha_registro = null, $nueva_contrasena = null) {
        // Obtener id_rol a partir del nombre del rol
        $stmtRol = $this->db->prepare("SELECT id_rol FROM rol WHERE rol = ? LIMIT 1");
        $stmtRol->bind_param("s", $rol);
        $stmtRol->execute();
        $resRol = $stmtRol->get_result();
        if ($resRol->num_rows === 0) return "Rol no válido";
        $id_rol = $resRol->fetch_assoc()['id_rol'];
        $stmtRol->close();

        if ($nueva_contrasena && strlen($nueva_contrasena) >= 6) {
            $hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
            $sql = "UPDATE usuario SET nombre=?, correo=?, id_rol=?, contrasena=? WHERE id_usuario=?";
            $stmt = $this->db->prepare($sql);
            if (!$stmt) return $this->db->error;
            $stmt->bind_param("ssisi", $nombre, $correo, $id_rol, $hash, $id_usuario);
        } else {
            $sql = "UPDATE usuario SET nombre=?, correo=?, id_rol=? WHERE id_usuario=?";
            $stmt = $this->db->prepare($sql);
            if (!$stmt) return $this->db->error;
            $stmt->bind_param("ssii", $nombre, $correo, $id_rol, $id_usuario);
        }
        $ok = $stmt->execute();
        $stmt->close();
        return $ok === true ? true : $this->db->error;
    }

    public function eliminarUsuario($id_usuario) {
        $stmt = $this->db->prepare("DELETE FROM usuario WHERE id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok === true ? true : $this->db->error;
    }
}
?>
