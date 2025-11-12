<?php
class modeloPerfil {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/connect_db.php";
        $this->db = Conectar::conexion();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function obtenerDatosUsuario() {
        if (!isset($_SESSION['id_usuario'])) {
            return false;
        }
        $id_usuario = $_SESSION['id_usuario'];

        $sql = "SELECT u.id_usuario, u.nombre, u.correo, r.rol as nombre_rol 
                FROM usuario u 
                INNER JOIN rol r ON u.id_rol = r.id_rol 
                WHERE u.id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return false;
    }

    public function actualizarPerfil($nombre, $correo) {
        if (!isset($_SESSION['id_usuario'])) {
            return "Error: No hay sesión activa";
        }
        $id_usuario = $_SESSION['id_usuario'];

        if (empty(trim($nombre)) || empty(trim($correo))) {
            return "Error: Datos vacíos";
        }

        $sql = "UPDATE usuario SET nombre = ?, correo = ? WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return "Error: No se pudo preparar la consulta - " . $this->db->error;
        }

        $stmt->bind_param("ssi", $nombre, $correo, $id_usuario);
        $resultado = $stmt->execute();

        if (!$resultado) {
            $error = $stmt->error;
            $stmt->close();
            return "Error: No se pudo ejecutar - " . $error;
        }

        $stmt->close();

        // Refrescar la sesión con los nuevos datos
        $_SESSION['usuario'] = $correo;
        $_SESSION['nombre'] = $nombre;

        return "Éxito: Actualización completada";
    }

    public function cambiarContrasena($contrasenaActual, $contrasenaNueva) {
        if (!isset($_SESSION['id_usuario'])) {
            return false;
        }
        $id_usuario = $_SESSION['id_usuario'];

        $sql = "SELECT contrasena FROM usuario WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();

            if (!password_verify($contrasenaActual, $row['contrasena'])) {
                return "contrasena_incorrecta";
            }

            $nuevaContrasenaHash = password_hash($contrasenaNueva, PASSWORD_DEFAULT);
            $sqlUpdate = "UPDATE usuario SET contrasena = ? WHERE id_usuario = ?";
            $stmtUpdate = $this->db->prepare($sqlUpdate);

            if (!$stmtUpdate) return false;

            $stmtUpdate->bind_param("si", $nuevaContrasenaHash, $id_usuario);
            $resultadoUpdate = $stmtUpdate->execute();
            $stmtUpdate->close();

            return $resultadoUpdate;
        }
        return false;
    }
}
?>
