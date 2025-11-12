<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/bd.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/connect_db.php";

class modeloLogin {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function validar_usuario() {
        $correo = $_POST["txt_correo"] ?? '';
        $contrasena = $_POST["txt_pass"] ?? '';

        if (empty($correo) || empty($contrasena)) {
            $this->mostrarError("Por favor completa todos los campos.");
            return;
        }

        // Consulta para obtener el hash de la contraseña y el nombre
        $sql = "SELECT id_usuario, id_rol, contrasena, nombre FROM usuario WHERE correo = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            $this->mostrarError("Error en la consulta.");
            return;
        }
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();

        if ($resultado && password_verify($contrasena, $resultado['contrasena'])) {
            $_SESSION['usuario'] = $correo;
            $_SESSION['id_usuario'] = $resultado['id_usuario'];
            $_SESSION['id_rol'] = $resultado['id_rol'];
            $_SESSION['nombre_usuario'] = $resultado['nombre']; // Guardar el nombre del usuario en la sesión

            // Definir opciones basadas en el rol
            $opciones = [];
            $id_rol = $resultado['id_rol'];
            if ($id_rol == 1) { // Administrador
                $opciones = [
                    ['id_opciones' => 1, 'id_rol' => 1, 'descripcion' => 'Subir Tesis', 'ruta' => '/repositorio/vista/SubirTesis.php'],
                    ['id_opciones' => 3, 'id_rol' => 1, 'descripcion' => 'Gestionar Tesis', 'ruta' => '/repositorio/vista/GestionarTesis.php'],
                    ['id_opciones' => 4, 'id_rol' => 1, 'descripcion' => 'Solicitudes', 'ruta' => '/repositorio/vista/solicitudes.php'],
                    ['id_opciones' => 5, 'id_rol' => 1, 'descripcion' => 'Gestionar Usuarios', 'ruta' => '/repositorio/vista/GestionarUsuarios.php'],
                    ['id_opciones' => 6, 'id_rol' => 1, 'descripcion' => 'Ver Tesis', 'ruta' => '/repositorio/vista/verTesis.php'],
                    ['id_opciones' => 7, 'id_rol' => 1, 'descripcion' => 'Buscar Tesis', 'ruta' => '/repositorio/vista/BuscarTesis.php'],
                ];
            } elseif ($id_rol == 2) { // Profesor
                $opciones = [
                    ['id_opciones' => 1, 'id_rol' => 2, 'descripcion' => 'Subir Tesis', 'ruta' => '/repositorio/vista/SubirTesis.php'],
                    ['id_opciones' => 2, 'id_rol' => 2, 'descripcion' => 'Mis Proyectos', 'ruta' => '/repositorio/vista/MisProyectos.php'],
                    ['id_opciones' => 6, 'id_rol' => 2, 'descripcion' => 'Ver Tesis', 'ruta' => '/repositorio/vista/verTesis.php'],
                    ['id_opciones' => 7, 'id_rol' => 2, 'descripcion' => 'Buscar Tesis', 'ruta' => '/repositorio/vista/BuscarTesis.php'],
                ];
            } elseif ($id_rol == 3) { // Estudiante
                $opciones = [
                    ['id_opciones' => 6, 'id_rol' => 3, 'descripcion' => 'Ver Tesis', 'ruta' => '/repositorio/vista/verTesis.php'],
                    ['id_opciones' => 7, 'id_rol' => 3, 'descripcion' => 'Buscar Tesis', 'ruta' => '/repositorio/vista/BuscarTesis.php'],
                ];
            }

            // Guardar opciones en sesión para usarlas en el menú
            $_SESSION['opciones'] = $opciones;

            // Redireccionar siempre al menú unificado
            header("Location: /repositorio/vista/menu.php");
            exit;
        } else {
            $this->mostrarError("Correo Electrónico o Contraseña Incorrecta");
        }
    }

    private function mostrarError($mensaje) {
        echo "
        <script>
            window.onload = function() {
                const errorDiv = document.getElementById('error-correo');
                if (errorDiv) {
                    errorDiv.textContent = '$mensaje';
                    errorDiv.style.color = 'red';
                    errorDiv.style.fontWeight = 'bold';
                    document.querySelector('[name=\"txt_correo\"]').focus();
                } else {
                    alert('$mensaje');
                }
            }
        </script>";
    }
}
