<?php
class controladorLogin{
    public function index(){
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/connect_db.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/BD.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/modelo/modeloLogin.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/vista/login.php";
    }
}
?>