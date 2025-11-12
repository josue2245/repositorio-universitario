<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/connect_db.php";

class modeloRoles {
    private $db;
    public function __construct() {
        $this->db = Conectar::conexion();
    }
    public function obtenerRoles() {
        $sql = "SELECT id_rol, rol FROM rol ORDER BY id_rol ASC";
        $res = $this->db->query($sql);
        $roles = [];
        while ($row = $res->fetch_assoc()) {
            $roles[] = $row;
        }
        return $roles;
    }
}
?>
