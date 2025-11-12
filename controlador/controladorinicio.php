<?php
class controladorinicio {
    public function index(){
        // Definir constante de acceso
        define('INDEX_ACCESS', true);
        
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/connect_db.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/BD.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/modelo/modeloTesisLista.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/vista/inicio.php";
    }
}
?>