<?php
class PasswordReset {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/connect_db.php";
        $this->db = Conectar::conexion();
        if (!$this->db) { throw new \RuntimeException('No se pudo conectar a la base de datos. Verifica que MySQL esté iniciado y la configuración DB_HOST/DB_USER/DB_PASS/DB_NAME sea correcta.'); }
        if ($this->db && method_exists($this->db, 'set_charset')) {
            @$this->db->set_charset('utf8mb4');
        }
    }

    private function reconnect(): void {
        if ($this->db) { @mysqli_close($this->db); }
        require_once $_SERVER['DOCUMENT_ROOT'] . "/repositorio/config/connect_db.php";
        $this->db = Conectar::conexion();
        if ($this->db && method_exists($this->db, 'set_charset')) {
            @$this->db->set_charset('utf8mb4');
        }
    }

    private function ensureConnection(): void {
        if (!$this->db) { $this->reconnect(); return; }
        try { if (!$this->db->ping()) { $this->reconnect(); } } catch (\Throwable $e) { $this->reconnect(); }
    }

    private function cleanup(): void {
        $this->ensureConnection();
        $retDays = (int)(getenv('RESET_RETENTION_DAYS') ?: 7); // conservar usados N días (por auditoría)
        // Eliminar expirados
        @$this->db->query("DELETE FROM password_resets WHERE expires_at < NOW()");
        // Eliminar usados más antiguos que retDays
        @$this->db->query("DELETE FROM password_resets WHERE used_at IS NOT NULL AND used_at < DATE_SUB(NOW(), INTERVAL {$retDays} DAY)");
    }

    public function findUserByEmail(string $email) {
        $this->ensureConnection();
        $sql = "SELECT id_usuario, nombre, correo FROM usuario WHERE correo = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc() ?: null;
    }

    public function createResetToken(int $userId, string $email, int $ttlMinutes = 60) {
        $this->ensureConnection();
        // Limpieza previa
        $this->cleanup();
        $tokenRaw = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $tokenRaw);
        $expiresAt = date('Y-m-d H:i:s', time() + ($ttlMinutes * 60));

        $sql = "INSERT INTO password_resets (user_id, email, token_hash, expires_at, created_at, ip, user_agent) VALUES (?,?,?,?,NOW(),?,?)";
        $ip = substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

        $retry = 0;
        do {
            try {
                $stmt = $this->db->prepare($sql);
                $stmt->bind_param('isssss', $userId, $email, $tokenHash, $expiresAt, $ip, $ua);
                $stmt->execute();
                $id = $stmt->insert_id;
                return [$id, $tokenRaw];
            } catch (\mysqli_sql_exception $e) {
                $msg = strtolower($e->getMessage());
                $code = (int)$e->getCode();
                if ($retry < 1 && ($code === 2006 || strpos($msg, 'server has gone away') !== false)) {
                    $retry++;
                    $this->reconnect();
                    continue; // reintentar
                }
                throw $e;
            } catch (\Throwable $e) {
                if ($retry < 1) { $retry++; $this->reconnect(); continue; }
                throw $e;
            }
        } while ($retry <= 1);
    }

    public function getByTokenRaw(string $tokenRaw) {
        $this->ensureConnection();
        $tokenHash = hash('sha256', $tokenRaw);
        $sql = "SELECT * FROM password_resets WHERE token_hash = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $tokenHash);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc() ?: null;
    }

    public function markUsed(int $id) {
        $this->ensureConnection();
        $sql = "UPDATE password_resets SET used_at = NOW() WHERE id = ? AND used_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function updatePassword(int $userId, string $newPassword) {
        $this->ensureConnection();
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE usuario SET contrasena = ? WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('si', $hash, $userId);
        return $stmt->execute();
    }
}
