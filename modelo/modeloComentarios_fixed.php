<?php
/**
 * MODELO: Comentarios y Favoritos
 * Maneja las operaciones de comentarios y favoritos de tesis
 * 
 * @author Sistema de Repositorio
 * @version 1.2
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/connect_db.php';

class ModeloComentarios
{
    private $bd;

    public function __construct()
    {
        $this->bd = Conectar::conexion();
        if (!$this->bd) {
            throw new Exception("No se pudo conectar a la base de datos");
        }
    }

    /**
     * Agregar comentario a una tesis
     */
    public function agregarComentario($idTesis, $idUsuario, $comentario)
    {
        try {
            // Validaciones adicionales
            if (empty($comentario) || strlen($comentario) > 500) {
                error_log("Error validación comentario: longitud inválida");
                return false;
            }

            $sql = "INSERT INTO comentarios_tesis (id_tesis, id_usuario, comentario, fecha_comentario) 
                    VALUES (?, ?, ?, NOW())";
            
            $stmt = $this->bd->prepare($sql);
            if (!$stmt) {
                error_log("Error preparando consulta: " . $this->bd->error);
                return false;
            }
            
            $stmt->bind_param('iis', $idTesis, $idUsuario, $comentario);
            $resultado = $stmt->execute();
            
            if ($resultado) {
                $comentarioId = $this->bd->insert_id;
                error_log("Comentario agregado exitosamente con ID: $comentarioId");
                $stmt->close();
                return $comentarioId;
            } else {
                error_log("Error al ejecutar inserción de comentario: " . $stmt->error);
                $stmt->close();
                return false;
            }
        } catch (Exception $e) {
            error_log("Error al agregar comentario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener comentarios de una tesis
     */
    public function obtenerComentariosPorTesis($idTesis)
    {
        try {
            if ($idTesis <= 0) {
                error_log("Error: ID de tesis inválido");
                return [];
            }

            $sql = "SELECT c.*, u.nombre as nombre_usuario, u.correo 
                    FROM comentarios_tesis c 
                    INNER JOIN usuario u ON c.id_usuario = u.id_usuario 
                    WHERE c.id_tesis = ? 
                    ORDER BY c.fecha_comentario DESC";
            
            $stmt = $this->bd->prepare($sql);
            if (!$stmt) {
                error_log("Error preparando consulta: " . $this->bd->error);
                return [];
            }
            
            $stmt->bind_param('i', $idTesis);
            $resultado = $stmt->execute();
            
            if ($resultado) {
                $result = $stmt->get_result();
                $comentarios = [];
                while ($row = $result->fetch_assoc()) {
                    $comentarios[] = $row;
                }
                error_log("Comentarios obtenidos: " . count($comentarios) . " para tesis ID: $idTesis");
                $stmt->close();
                return $comentarios;
            } else {
                error_log("Error al ejecutar consulta de comentarios: " . $stmt->error);
                $stmt->close();
                return [];
            }
        } catch (Exception $e) {
            error_log("Error al obtener comentarios: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Agregar/quitar tesis de favoritos
     */
    public function toggleFavorito($idTesis, $idUsuario)
    {
        try {
            // Verificar si ya está en favoritos
            $sql = "SELECT id_favorito FROM favoritos_usuario WHERE id_tesis = ? AND id_usuario = ?";
            $stmt = $this->bd->prepare($sql);
            if (!$stmt) {
                error_log("Error preparando consulta: " . $this->bd->error);
                return false;
            }
            
            $stmt->bind_param('ii', $idTesis, $idUsuario);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Ya está en favoritos, lo eliminamos
                $stmt->close();
                $sql = "DELETE FROM favoritos_usuario WHERE id_tesis = ? AND id_usuario = ?";
                $stmt = $this->bd->prepare($sql);
                if (!$stmt) {
                    error_log("Error preparando consulta DELETE: " . $this->bd->error);
                    return false;
                }
                $stmt->bind_param('ii', $idTesis, $idUsuario);
                $resultado = $stmt->execute();
                $stmt->close();
                
                return $resultado ? 'removed' : false;
            } else {
                // No está en favoritos, lo agregamos
                $stmt->close();
                $sql = "INSERT INTO favoritos_usuario (id_tesis, id_usuario, fecha_agregado) 
                        VALUES (?, ?, NOW())";
                $stmt = $this->bd->prepare($sql);
                if (!$stmt) {
                    error_log("Error preparando consulta INSERT: " . $this->bd->error);
                    return false;
                }
                $stmt->bind_param('ii', $idTesis, $idUsuario);
                $resultado = $stmt->execute();
                $stmt->close();
                
                return $resultado ? 'added' : false;
            }
        } catch (Exception $e) {
            error_log("Error al manejar favorito: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verificar si una tesis está en favoritos del usuario
     */
    public function esFavorito($idTesis, $idUsuario)
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM favoritos_usuario 
                    WHERE id_tesis = ? AND id_usuario = ?";
            
            $stmt = $this->bd->prepare($sql);
            if (!$stmt) {
                error_log("Error preparando consulta: " . $this->bd->error);
                return false;
            }
            
            $stmt->bind_param('ii', $idTesis, $idUsuario);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            
            return $row['count'] > 0;
        } catch (Exception $e) {
            error_log("Error al verificar favorito: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener favoritos de un usuario
     */
    public function obtenerFavoritosUsuario($idUsuario)
    {
        try {
            $sql = "SELECT t.*, f.fecha_agregado
                    FROM favoritos_usuario f
                    INNER JOIN tesis t ON f.id_tesis = t.id_tesis
                    WHERE f.id_usuario = ?
                    ORDER BY f.fecha_agregado DESC";
            
            $stmt = $this->bd->prepare($sql);
            if (!$stmt) {
                error_log("Error preparando consulta: " . $this->bd->error);
                return [];
            }
            
            $stmt->bind_param('i', $idUsuario);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $favoritos = [];
            while ($row = $result->fetch_assoc()) {
                $favoritos[] = $row;
            }
            $stmt->close();
            
            return $favoritos;
        } catch (Exception $e) {
            error_log("Error al obtener favoritos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Eliminar comentario (solo el autor del comentario puede eliminarlo)
     */
    public function eliminarComentario($idComentario, $idUsuario)
    {
        try {
            $sql = "DELETE FROM comentarios_tesis 
                    WHERE id_comentario = ? AND id_usuario = ?";
            
            $stmt = $this->bd->prepare($sql);
            if (!$stmt) {
                error_log("Error preparando consulta: " . $this->bd->error);
                return false;
            }
            
            $stmt->bind_param('ii', $idComentario, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();
            
            return $resultado;
        } catch (Exception $e) {
            error_log("Error al eliminar comentario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener estadísticas de comentarios y favoritos
     */
    public function obtenerEstadisticas($idTesis)
    {
        try {
            $estadisticas = [
                'total_comentarios' => 0,
                'total_favoritos' => 0
            ];

            // Contar comentarios
            $sql = "SELECT COUNT(*) as total FROM comentarios_tesis WHERE id_tesis = ?";
            $stmt = $this->bd->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('i', $idTesis);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                $estadisticas['total_comentarios'] = $row['total'];
                $stmt->close();
            }

            // Contar favoritos
            $sql = "SELECT COUNT(*) as total FROM favoritos_usuario WHERE id_tesis = ?";
            $stmt = $this->bd->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('i', $idTesis);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                $estadisticas['total_favoritos'] = $row['total'];
                $stmt->close();
            }

            return $estadisticas;
        } catch (Exception $e) {
            error_log("Error al obtener estadísticas: " . $e->getMessage());
            return [
                'total_comentarios' => 0,
                'total_favoritos' => 0
            ];
        }
    }
}
?>