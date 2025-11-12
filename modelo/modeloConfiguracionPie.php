<?php
class ModeloConfiguracionPie {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/connect_db.php';
        $this->db = Conectar::conexion();
        if (!$this->db) throw new Exception('Error de conexión a la base de datos');
    }

    /**
     * Obtiene la configuración actual del pie de página
     * @return array
     */
    public function obtenerConfiguracion(): array {
        $sql = "SELECT * FROM configuracion_pie WHERE id = 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) throw new Exception('Error en la preparación de consulta: ' . $this->db->error);
        
        if (!$stmt->execute()) throw new Exception('Error al ejecutar consulta: ' . $stmt->error);
        
        $result = $stmt->get_result();
        $config = $result->fetch_assoc();
        $stmt->close();

        // Si no existe configuración, crear una por defecto
        if (!$config) {
            $this->crearConfiguracionPorDefecto();
            return $this->obtenerConfiguracion();
        }

        return $config;
    }

    /**
     * Actualiza la configuración del pie de página
     * @param array $datos
     * @return bool
     */
    public function actualizarConfiguracion(array $datos): bool {
        $sql = "UPDATE configuracion_pie SET 
                titulo_institucional = ?, 
                descripcion = ?, 
                direccion = ?, 
                telefono = ?, 
                email_soporte = ?, 
                horario_soporte = ?, 
                facebook_url = ?, 
                twitter_url = ?, 
                instagram_url = ?, 
                linkedin_url = ?, 
                mostrar_redes = ?, 
                mostrar_soporte = ?, 
                texto_copyright = ?, 
                version_sistema = ?, 
                fecha_actualizacion = NOW() 
                WHERE id = 1";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) throw new Exception('Error en la preparación de consulta: ' . $this->db->error);

        $stmt->bind_param('ssssssssssiiss',
            $datos['titulo_institucional'],
            $datos['descripcion'],
            $datos['direccion'],
            $datos['telefono'],
            $datos['email_soporte'],
            $datos['horario_soporte'],
            $datos['facebook_url'],
            $datos['twitter_url'],
            $datos['instagram_url'],
            $datos['linkedin_url'],
            $datos['mostrar_redes'],
            $datos['mostrar_soporte'],
            $datos['texto_copyright'],
            $datos['version_sistema']
        );

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    /**
     * Crea la configuración por defecto
     * @return void
     */
    private function crearConfiguracionPorDefecto(): void {
        $sql = "INSERT INTO configuracion_pie (
                    id, titulo_institucional, descripcion, direccion, telefono, 
                    email_soporte, horario_soporte, facebook_url, twitter_url, 
                    instagram_url, linkedin_url, mostrar_redes, mostrar_soporte, 
                    texto_copyright, version_sistema, fecha_creacion, fecha_actualizacion
                ) VALUES (
                    1, 'Repositorio Institucional', 
                    'Plataforma dedicada a la gestión, preservación y difusión de tesis universitarias. Facilitamos el acceso abierto al conocimiento académico, impulsando la investigación y la transparencia.',
                    'Sede Central: [Dirección / Campus Principal]',
                    '+7971406077',
                    'soporte@repositorio.edu',
                    'Lunes a Viernes, 8:00 - 17:00',
                    '#', '#', '#', '#',
                    1, 1,
                    'Repositorio Institucional de Tesis. Todos los derechos reservados.',
                    'V1.5.0 - Institutional Repositorium',
                    NOW(), NOW()
                )";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) throw new Exception('Error al crear configuración por defecto: ' . $this->db->error);
        
        if (!$stmt->execute()) throw new Exception('Error al insertar configuración por defecto: ' . $stmt->error);
        $stmt->close();
    }

    /**
     * Crear la tabla de configuración si no existe
     * @return void
     */
    public function crearTabla(): void {
        $sql = "CREATE TABLE IF NOT EXISTS configuracion_pie (
            id INT PRIMARY KEY,
            titulo_institucional VARCHAR(255) NOT NULL,
            descripcion TEXT,
            direccion VARCHAR(255),
            telefono VARCHAR(50),
            email_soporte VARCHAR(100),
            horario_soporte VARCHAR(100),
            facebook_url VARCHAR(255),
            twitter_url VARCHAR(255),
            instagram_url VARCHAR(255),
            linkedin_url VARCHAR(255),
            mostrar_redes BOOLEAN DEFAULT 1,
            mostrar_soporte BOOLEAN DEFAULT 1,
            texto_copyright VARCHAR(255),
            version_sistema VARCHAR(50),
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";

        if (!$this->db->query($sql)) {
            throw new Exception('Error al crear tabla configuracion_pie: ' . $this->db->error);
        }
    }
}
?>