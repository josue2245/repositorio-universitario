<?php
class controladorPerfil {
    private $modelo;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/modelo/modeloPerfil.php";
        $this->modelo = new modeloPerfil();
        
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        // Verificar si el usuario está logueado
        if (!isset($_SESSION['usuario'])) {
            header("Location: ../vista/login.php");
            exit();
        }

        // Obtener los datos del usuario
        $datosUsuario = $this->modelo->obtenerDatosUsuario();
        
        if (!$datosUsuario) {
            // Error al obtener datos, redirigir al login
            header("Location: ../vista/login.php");
            exit();
        }

        // Cargar la vista con los datos
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/vista/MiPerfil.php";
    }

    public function actualizarPerfil() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_perfil'])) {
            $nombre = trim($_POST['txt_nombre']);
            $correo = trim($_POST['txt_correo']);

            // Validaciones básicas
            if (empty($nombre) || empty($correo)) {
                $mensaje = "error_campos_vacios";
            } else if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $mensaje = "error_correo_invalido";
            } else {
                $resultado = $this->modelo->actualizarPerfil($nombre, $correo);
                
                if ($resultado) {
                    $mensaje = "perfil_actualizado";
                } else {
                    $mensaje = "error_actualizacion";
                }
            }

            // Redirigir con mensaje
            header("Location: ../vista/MiPerfil.php?msg=" . $mensaje);
            exit();
        }
    }
}

// Instanciar controlador
$controlador = new controladorPerfil();

// Verificar si es una actualización o solo mostrar perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controlador->actualizarPerfil();
} else {
    $controlador->index();
}
?>