<?php
class controladorMenu{
    public function index(){
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/connect_db.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/BD.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/modelo/modeloMenu.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/vista/menu.php";
    }
}
?>