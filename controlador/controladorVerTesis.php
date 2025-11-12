<?php
class ControladorVerTesis {
    private $modelo;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/modelo/modeloTesisLista.php';
        $this->modelo = new ModeloTesisLista();
    }

    public function index() {
        $tesis = $this->modelo->obtenerTesisAprobadas();
        require $_SERVER['DOCUMENT_ROOT'].'/repositorio/vista/verTesis.php';
    }
}

$ctrl = new ControladorVerTesis();
$ctrl->index();
?>