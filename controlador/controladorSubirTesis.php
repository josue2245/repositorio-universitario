<?php
/** Controlador para la vista SubirTesis (proceso de carga y extracción). */
class ControladorSubirTesis {
    private $modelo;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesis.php';
        $this->modelo = new ModeloTesis();
    }

    public function index() {
        // Cargar selects dinámicos
        $categorias = $this->modelo->obtenerCategorias();
        $tipos = $this->modelo->obtenerTiposAutor();
        // Cargar vista original (modificaremos progresivamente). Usamos variables locales.
        require $_SERVER['DOCUMENT_ROOT'].'/repositorio/vista/SubirTesis.php';
    }

    public function subir() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../vista/SubirTesis.php'); exit; }
        if (!isset($_SESSION['id_usuario'])) { header('Location: ../vista/login.php'); exit; }

    $idUsuario = (int)$_SESSION['id_usuario'];
    // Recolectar campos del formulario
    $datos = [];
    $datos['categoria'] = (int)($_POST['categoria'] ?? 0);
    $datos['tipo'] = (int)($_POST['tipo'] ?? 1);
    $datos['titulo'] = trim((string)($_POST['titulo'] ?? ''));
    $datos['resumen'] = trim((string)($_POST['resumen'] ?? ''));
    $datos['autor'] = trim((string)($_POST['autor'] ?? ''));
    $datos['asesor_interno'] = trim((string)($_POST['asesor_interno'] ?? ''));
    $datos['asesor_externo'] = trim((string)($_POST['asesor_externo'] ?? ''));
    $datos['fecha_publicacion'] = trim((string)($_POST['fecha_tesis'] ?? ''));
    $datos['palabras_clave'] = trim((string)($_POST['palabras_clave'] ?? ''));

    if ($datos['categoria'] <= 0) { $this->redirError('categoria_invalida'); }
    if (empty($_FILES['archivo_tesis'])) { $this->redirError('sin_archivo'); }

    $resultado = $this->modelo->procesarNuevaTesis($_FILES['archivo_tesis'], $idUsuario, $datos);
        if ($resultado['ok']) {
            header('Location: ../vista/SubirTesis.php?msg=subido&id='.$resultado['id_tesis']);
            exit;
        }
        // Enviar el mensaje de error a la vista para mostrarlo
        header('Location: ../vista/SubirTesis.php?msg=error&details='.urlencode($resultado['msg']));
        exit;
    }

    private function redirError(string $code) {
        header('Location: ../vista/SubirTesis.php?msg='.$code);
        exit;
    }
}

// Router simple
$ctrl = new ControladorSubirTesis();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ctrl->subir();
} else {
    $ctrl->index();
}
?>
