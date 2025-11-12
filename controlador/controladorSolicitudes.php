<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/config/connect_db.php';
$db = Conectar::conexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /repositorio/vista/solicitudes.php');
    exit;
}

$action = $_POST['action'] ?? '';
$id = isset($_POST['id_tesis']) ? (int)$_POST['id_tesis'] : 0;

try {
    if ($id > 0) {
        // Verificar permisos: sólo administradores (id_rol == 1) pueden cambiar estados
        $currentRole = $_SESSION['id_rol'] ?? null;
        if ($currentRole !== 1 && $currentRole !== '1') {
            throw new Exception('No tiene permisos para realizar esta acción.');
        }

        // Acciones predefinidas
        if ($action === 'to_revision') {
            $newState = 4; // En Revisión
            $msg = 'Tesis enviada a revisión.';
        } elseif ($action === 'approve') {
            $newState = 1; // Aprobada
            $msg = 'Tesis aprobada.';
        } elseif ($action === 'reject') {
            // Rechazar tesis - ahora requiere comentario
            $comentario = isset($_POST['comentario_rechazo']) ? trim($_POST['comentario_rechazo']) : '';
            
            if (empty($comentario) || strlen($comentario) < 10) {
                throw new Exception('Debe proporcionar un motivo válido para el rechazo (mínimo 10 caracteres).');
            }
            
            $newState = 3; // Rechazada
            $msg = 'Tesis rechazada correctamente.';
            
            // Actualizar estado y comentario
            $stmt = $db->prepare('UPDATE tesis SET id_estado = ?, comentario_rechazo = ? WHERE id_tesis = ?');
            if ($stmt === false) throw new Exception('Prepare failed: '.$db->error);
            $stmt->bind_param('isi', $newState, $comentario, $id);
            if (!$stmt->execute()) throw new Exception('Execute failed: '.$stmt->error);
            $stmt->close();
            $_SESSION['flash'] = $msg;
            
            // Ya no ejecutamos la actualización en el bloque if ($newState !== null)
            $newState = null;
        } elseif ($action === 'set_state') {
            // acción genérica: recibir target_state y validarlo
            $target = isset($_POST['target_state']) ? (int)$_POST['target_state'] : 0;
            if ($target <= 0) throw new Exception('Estado objetivo inválido');

            // validar que el estado exista en la tabla estado_tesis (fallback: permitir los estados clásicos)
            $stmtCheck = $db->prepare('SELECT COUNT(*) as cnt FROM estado_tesis WHERE id_estado = ?');
            if ($stmtCheck) {
                $stmtCheck->bind_param('i', $target);
                $stmtCheck->execute();
                $res = $stmtCheck->get_result();
                $row = $res ? $res->fetch_assoc() : null;
                $stmtCheck->close();
                if (!$row || (int)$row['cnt'] === 0) {
                    throw new Exception('El estado objetivo no está definido en la base de datos');
                }
            } else {
                // Si la tabla no existe o la consulta falló, permitir targets 1..4
                if (!in_array($target, [1,2,3,4], true)) throw new Exception('El estado objetivo no está permitido (fallback)');
            }

            $newState = $target;
            $msg = 'Estado de tesis actualizado.';
        } else {
            $newState = null;
        }

        if ($newState !== null) {
            $stmt = $db->prepare('UPDATE tesis SET id_estado = ? WHERE id_tesis = ?');
            if ($stmt === false) throw new Exception('Prepare failed: '.$db->error);
            $stmt->bind_param('ii', $newState, $id);
            if (!$stmt->execute()) throw new Exception('Execute failed: '.$stmt->error);
            $stmt->close();
            $_SESSION['flash'] = $msg;
        }
    }
} catch (Throwable $e) {
    $_SESSION['flash_error'] = 'Error: '.$e->getMessage();
}

header('Location: /repositorio/vista/solicitudes.php');
exit;
?>
