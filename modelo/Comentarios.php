<?php
class Comentarios {
    private $conexion;
    
    public function __construct() {
        require_once __DIR__ . '/../config/connect_db.php';
        $this->conexion = Conectar::conexion();
    }
    
    public function obtener($id_tesis) {
        $query = "SELECT c.*, u.nombre 
                  FROM comentarios_tesis c 
                  LEFT JOIN usuario u ON c.id_usuario = u.id_usuario 
                  WHERE c.id_tesis = ? 
                  ORDER BY c.fecha DESC";
        
        $stmt = $this->conexion->prepare($query);
        $stmt->bind_param("i", $id_tesis);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $comentarios = [];
        while ($row = $result->fetch_assoc()) {
            $comentarios[] = $row;
        }
        
        return $comentarios;
    }
    
    public function agregar($id_tesis, $id_usuario, $comentario) {
        $query = "INSERT INTO comentarios_tesis (id_tesis, id_usuario, comentario, fecha) VALUES (?, ?, ?, NOW())";
        $stmt = $this->conexion->prepare($query);
        $stmt->bind_param("iis", $id_tesis, $id_usuario, $comentario);
        return $stmt->execute();
    }
    
    public function esFavorito($id_tesis, $id_usuario) {
        $query = "SELECT COUNT(*) as count FROM favoritos_usuario WHERE id_tesis = ? AND id_usuario = ?";
        $stmt = $this->conexion->prepare($query);
        $stmt->bind_param("ii", $id_tesis, $id_usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }
    
    public function toggleFavorito($id_tesis, $id_usuario) {
        if ($this->esFavorito($id_tesis, $id_usuario)) {
            // Eliminar favorito
            $query = "DELETE FROM favoritos_usuario WHERE id_tesis = ? AND id_usuario = ?";
            $stmt = $this->conexion->prepare($query);
            $stmt->bind_param("ii", $id_tesis, $id_usuario);
            $resultado = $stmt->execute();
            return $resultado ? 'eliminado' : 'error';
        } else {
            // Agregar favorito
            $query = "INSERT INTO favoritos_usuario (id_tesis, id_usuario, fecha) VALUES (?, ?, NOW())";
            $stmt = $this->conexion->prepare($query);
            $stmt->bind_param("ii", $id_tesis, $id_usuario);
            $resultado = $stmt->execute();
            return $resultado ? 'agregado' : 'error';
        }
    }
}
?>