<?php
class controladorRegistrar {
    private $modelo;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/connect_db.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/BD.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/modelo/modeloregistrar.php";
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/config/mail.php";
        $this->modelo = new modeloregistrar();
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    }

    public function index() {
        require_once $_SERVER['DOCUMENT_ROOT']."/repositorio/vista/registrar.php";
    }

    private function setCsrf($key){ $t=bin2hex(random_bytes(32)); $_SESSION[$key]=$t; return $t; }
    private function checkCsrf($key,$v){ $ok=isset($_SESSION[$key]) && is_string($v) && hash_equals($_SESSION[$key],$v); unset($_SESSION[$key]); return $ok; }

    private function db(){ return Conectar::conexion(); }

    private function sendVerificationCode($to,$name,$code,$ttlMin){
        if (file_exists($_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php')) require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php';
        if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) return false;
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try{
            $mail->isSMTP();
            $mail->Host=SMTP_HOST; $mail->SMTPAuth=true; $mail->Username=SMTP_USER; $mail->Password=SMTP_PASS; $mail->SMTPSecure=SMTP_SECURE; $mail->Port=SMTP_PORT;
            $mail->CharSet='UTF-8';
            $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
            $mail->addAddress($to,$name ?: $to);
            $mail->isHTML(true);
            $mail->Subject='Código de verificación';
            $mail->Body = '<div style="font-family:Segoe UI,Arial,sans-serif;background:#f5f7fb;padding:24px;">'
                         .'  <table role="presentation" align="center" width="600" style="max-width:600px;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.08);">'
                         .'    <tr><td style="padding:16px 20px;background:linear-gradient(45deg,#667eea,#764ba2);color:#fff;font-weight:700;">Verifica tu correo</td></tr>'
                         .'    <tr><td style="padding:24px;color:#1f2937;">'
                         .'      <p>Hola '.htmlspecialchars($name ?: 'usuario').',</p>'
                         .'      <p>Tu código de verificación es:</p>'
                         .'      <div style="font-size:28px;font-weight:800;letter-spacing:6px;color:#4f46e5;background:#eef2ff;border-radius:10px;padding:12px 16px;text-align:center;">'.htmlspecialchars($code).'</div>'
                         .'      <p style="margin-top:12px;font-size:12px;color:#6b7280;">Caduca en '.(int)$ttlMin.' minutos.</p>'
                         .'    </td></tr>'
                         .'  </table>'
                         .'</div>';
            $mail->AltBody = 'Código de verificación: '.$code.' (caduca en '.$ttlMin.' minutos)';
            return $mail->send();
        }catch(\Throwable $e){ return false; }
    }

    public function registrarUsuario() {
        if (!isset($_POST['registrar'])) return;
        $nombre = trim($_POST['txt_Nombre'] ?? '');
        $email  = trim($_POST['txt_email'] ?? '');
        $pass   = (string)($_POST['txt_pass'] ?? '');
        $pass2  = (string)($_POST['txt_pass_confirm'] ?? '');

        if ($nombre === '' || $email === '' || $pass === '' || $pass2 === ''){
            header("Location: ../vista/registrar.php?msg=campos_vacios"); exit();
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            header("Location: ../vista/registrar.php?msg=email_invalido"); exit();
        }
        if ($pass !== $pass2){
            header("Location: ../vista/registrar.php?msg=pass_no_coincide"); exit();
        }

        // Generar y guardar código de verificación temporal
        $ttlMin = (int)_env('VERIFY_TTL_MINUTES', 10);
        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $codeHash = hash('sha256', $code);
        $passHash = password_hash($pass, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', time()+$ttlMin*60);
        $ip = substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

        $db = $this->db();
        if (!$db){ header("Location: ../vista/registrar.php?msg=db_down"); exit(); }
        $db->set_charset('utf8mb4');

        // Crear tabla si no existe (seguridad para despliegues)
        @$db->query("CREATE TABLE IF NOT EXISTS email_verifications (id int auto_increment primary key, email varchar(100) not null, nombre varchar(100) not null, pass_hash varchar(255) not null, code_hash char(64) not null, expires_at datetime not null, verified_at datetime default null, created_at datetime not null, ip varchar(45) default null, user_agent varchar(255) default null) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        // Limpia intentos previos del mismo email no verificados
        $stmt = $db->prepare("DELETE FROM email_verifications WHERE email = ? AND verified_at IS NULL");
        $stmt->bind_param('s',$email); $stmt->execute(); $stmt->close();

        $stmt = $db->prepare("INSERT INTO email_verifications (email,nombre,pass_hash,code_hash,expires_at,created_at,ip,user_agent) VALUES (?,?,?,?,?,NOW(),?,?)");
        $stmt->bind_param('sssssss', $email, $nombre, $passHash, $codeHash, $expiresAt, $ip, $ua);
        $ok = $stmt->execute();
        $stmt->close();
        if (!$ok){ header("Location: ../vista/registrar.php?msg=error_registro"); exit(); }

        // Envía el código por correo
        $sent = $this->sendVerificationCode($email, $nombre, $code, $ttlMin);
        if (!$sent){ header("Location: ../vista/registrar.php?msg=smtp_error"); exit(); }

        // Redirige a la pantalla de verificación
        header("Location: ../vista/verificar_correo.php?email=".urlencode($email));
        exit();
    }

    public function verificarCodigo(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        $email = trim($_POST['email'] ?? '');
        $code  = trim($_POST['code'] ?? '');
        if ($email === '' || $code === '') { header("Location: ../vista/registrar.php?msg=datos_invalidos"); exit(); }
        if (!preg_match('/^\d{6}$/', $code)) { header("Location: ../vista/verificar_correo.php?email=".urlencode($email)."&msg=cod_invalido"); exit(); }

        $db = $this->db(); if (!$db){ header("Location: ../vista/registrar.php?msg=db_down"); exit(); }
        $db->set_charset('utf8mb4');

        $codeHash = hash('sha256',$code);
        $stmt = $db->prepare("SELECT * FROM email_verifications WHERE email=? AND code_hash=? AND verified_at IS NULL LIMIT 1");
        $stmt->bind_param('ss',$email,$codeHash);
        $stmt->execute(); $res=$stmt->get_result(); $row=$res->fetch_assoc(); $stmt->close();

        if (!$row){ header("Location: ../vista/verificar_correo.php?email=".urlencode($email)."&msg=cod_invalido"); exit(); }
        if (strtotime($row['expires_at']) < time()){
            header("Location: ../vista/verificar_correo.php?email=".urlencode($email)."&msg=cod_expirado"); exit();
        }

        // Marca verificación y crea el usuario
        $db->begin_transaction();
        try{
            $db->query("UPDATE email_verifications SET verified_at = NOW() WHERE id = ".$row['id']);
            // Inserta usuario real con datos almacenados
            $okIns = $this->modelo->insertar($row['nombre'], $row['email'], null, $row['pass_hash']);
            if (!$okIns) throw new Exception('Insert user failed');
            $db->commit();
        }catch(\Throwable $e){ $db->rollback(); header("Location: ../vista/verificar_correo.php?email=".urlencode($email)."&msg=error_finalizar"); exit(); }

        // Éxito -> login
        header("Location: ../vista/login.php?msg=verificado");
        exit();
    }
}

// Router simple
$controlador = new controladorRegistrar();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verificar_codigo'])) {
        $controlador->verificarCodigo();
    } else {
        $controlador->registrarUsuario();
    }
} else {
    $controlador->index();
}
?>
