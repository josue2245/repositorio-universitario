<?php
require_once '../config/connect_db.php';
$db = Conectar::conexion();

echo "=== ESTRUCTURA DE LA TABLA TESIS ===\n\n";
$result = $db->query('DESCRIBE tesis');
if ($result) {
    while($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Null'] . " - " . $row['Default'] . "\n";
    }
}
?>
