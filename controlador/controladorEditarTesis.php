<?php
/** Controlador para editar tesis */
class ControladorEditarTesis {
    private $modelo;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloEditarTesis.php';
        $this->modelo = new ModeloEditarTesis();
    }

    public function index() {
        // id por GET
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header('Location: ../vista/GestionarTesis.php'); exit;
        }
        // Verificar permisos: solo administradores (id_rol == 1)
        $currentRole = $_SESSION['id_rol'] ?? null;
        if ($currentRole !== 1 && $currentRole !== '1') {
            header('Location: ../vista/GestionarTesis.php?msg=no_permisos'); exit;
        }
        $tesis = $this->modelo->obtenerTesisPorId($id);
        if (!$tesis) {
            header('Location: ../vista/GestionarTesis.php?msg=no_encontrada'); exit;
        }
        // Cargar selects
        $categorias = $this->modelo->obtenerCategorias();
        $tipos = $this->modelo->obtenerTiposAutor();
        require $_SERVER['DOCUMENT_ROOT'].'/repositorio/vista/EditarTesis.php';
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../vista/GestionarTesis.php'); exit; }
        if (!isset($_SESSION['id_usuario'])) { header('Location: ../vista/login.php'); exit; }
        // Verificar permisos: solo administradores
        $currentRole = $_SESSION['id_rol'] ?? null;
        if ($currentRole !== 1 && $currentRole !== '1') {
            header('Location: ../vista/GestionarTesis.php?msg=no_permisos'); exit;
        }
        $id = isset($_POST['id_tesis']) ? (int)$_POST['id_tesis'] : 0;
        if ($id <= 0) { header('Location: ../vista/GestionarTesis.php?msg=id_invalido'); exit; }

        $datos = [];
        $datos['titulo'] = trim($_POST['titulo'] ?? '');
        $datos['resumen'] = trim($_POST['resumen'] ?? '');
        $datos['fecha_publicacion'] = trim($_POST['fecha_publicacion'] ?? '');
        $datos['palabras_clave'] = trim($_POST['palabras_clave'] ?? '');
        $datos['categoria'] = (int)($_POST['categoria'] ?? 0);
        $datos['tipo'] = (int)($_POST['tipo'] ?? 0);
        $datos['autor'] = trim($_POST['autor'] ?? '');
        $datos['asesor_interno'] = trim($_POST['asesor_interno'] ?? '');
        $datos['asesor_externo'] = trim($_POST['asesor_externo'] ?? '');
        $datos['id_estado'] = isset($_POST['id_estado']) ? (int)$_POST['id_estado'] : null;

        $file = $_FILES['archivo_tesis'] ?? null;
        $resultado = $this->modelo->actualizarTesis($id, $datos, $file);
        if ($resultado['ok']) {
            header('Location: ../vista/GestionarTesis.php?msg=actualizado&id='.$id);
            exit;
        }
        header('Location: ../controlador/controladorEditarTesis.php?id='.$id.'&msg=error&details='.urlencode($resultado['msg']));
        exit;
    }
}

$ctrl = new ControladorEditarTesis();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ctrl->actualizar();
} else {
    $ctrl->index();
}
