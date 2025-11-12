<?php

    require_once $_SERVER ['DOCUMENT_ROOT']."/repositorio/controlador/controladorinicio.php";
    $inicial = new controladorinicio();
    $inicial -> index();

?>