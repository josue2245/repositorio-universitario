-- Agregar campo para comentario de rechazo
-- Fecha: 28 de octubre de 2025
-- Descripción: Permite que el administrador deje un comentario al rechazar una tesis

ALTER TABLE tesis 
ADD COLUMN comentario_rechazo TEXT NULL AFTER id_estado;
