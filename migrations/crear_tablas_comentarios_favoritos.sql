-- Crear tabla para comentarios de tesis
CREATE TABLE IF NOT EXISTS comentarios_tesis (
    id_comentario INT AUTO_INCREMENT PRIMARY KEY,
    id_tesis INT NOT NULL,
    id_usuario INT NOT NULL,
    comentario TEXT NOT NULL,
    fecha_comentario DATETIME NOT NULL,
    FOREIGN KEY (id_tesis) REFERENCES tesis(id_tesis) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE,
    INDEX idx_tesis_comentarios (id_tesis),
    INDEX idx_usuario_comentarios (id_usuario),
    INDEX idx_fecha_comentarios (fecha_comentario)
);

-- Crear tabla para favoritos de usuarios
CREATE TABLE IF NOT EXISTS favoritos_usuario (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_tesis INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha_agregado DATETIME NOT NULL,
    FOREIGN KEY (id_tesis) REFERENCES tesis(id_tesis) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE,
    UNIQUE KEY unique_favorito (id_tesis, id_usuario),
    INDEX idx_usuario_favoritos (id_usuario),
    INDEX idx_fecha_favoritos (fecha_agregado)
);

-- Crear vista para estadísticas de tesis
CREATE OR REPLACE VIEW vista_estadisticas_tesis AS
SELECT 
    t.id_tesis,
    t.titulo,
    COUNT(DISTINCT c.id_comentario) as total_comentarios,
    COUNT(DISTINCT f.id_favorito) as total_favoritos
FROM tesis t
LEFT JOIN comentarios_tesis c ON t.id_tesis = c.id_tesis
LEFT JOIN favoritos_usuario f ON t.id_tesis = f.id_tesis
WHERE t.id_estado = 1
GROUP BY t.id_tesis, t.titulo;