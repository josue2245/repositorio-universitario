<?php
class modeloregistrar {
    private $db;

    public function __construct(){
        $this->db = Conectar::conexion();  
    }   

    public function insertar($Nombre, $email, $pass, $passHashPre = null){
        if ($passHashPre !== null) {
            $passHash = $passHashPre;
        } else {
            // Encriptar contraseña (mejor seguridad)
            $passHash = password_hash($pass, PASSWORD_DEFAULT);
        }

        // Usar consulta preparada para evitar problemas con caracteres especiales
        $consulta = "INSERT INTO usuario (nombre, correo, contrasena, id_rol, fecha_registro) 
                     VALUES (?, ?, ?, 3, NOW())";
        
        $stmt = $this->db->prepare($consulta);
        if ($stmt === false) {
            return false;
        }
        
        $stmt->bind_param("sss", $Nombre, $email, $passHash);
        $resultado = $stmt->execute();
        $stmt->close();
        
        if ($resultado) {
            // Mostrar ventana emergente de éxito
            $this->mostrarMensajeExito();
            return true;
        } else {
            return false;
        }
    }

    private function mostrarMensajeExito() {
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registro Exitoso</title>
            <style>
                /* Estilo para el fondo borroso */
                .overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    backdrop-filter: blur(5px);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 1000;
                }

                .mensaje-exito {
                    padding: 40px;
                    border: 2px solid #4CAF50;
                    background-color: #dff0d8;
                    color: #3c763d;
                    font-size: 22px;
                    text-align: center;
                    border-radius: 15px;
                    font-family: Arial, sans-serif;
                    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
                    max-width: 90%;
                    position: relative;
                }

                .mensaje-exito h1 {
                    margin: 0;
                    font-size: 28px;
                }

                .cerrar {
                    position: absolute;
                    top: 10px;
                    right: 10px;
                    background: #ffffff;
                    color: #4CAF50;
                    border: none;
                    border-radius: 50%;
                    width: 30px;
                    height: 30px;
                    cursor: pointer;
                    font-size: 18px;
                    font-weight: bold;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
            </style>
        </head>
        <body>
            <div class="overlay">
                <div class="mensaje-exito">
                    <button class="cerrar" onclick="redirigir()">X</button>
                    <h1>USUARIO REGISTRADO EXITOSAMENTE</h1>
                    <p>¡Tu cuenta ha sido creada correctamente!</p>
                    <button onclick="redirigir()" style="margin-top: 20px; padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">Ir a Login</button>
                </div>
            </div>

            <script>
                function redirigir() {
                    window.location.href = "../vista/login.php";
                }
                
                // Auto-redirigir después de 3 segundos
                setTimeout(function() {
                    redirigir();
                }, 3000);
            </script>
        </body>
        </html>';
        exit(); // Importante para que no continúe ejecutando código
    }
}
?>
