<?php
session_start();

// Guardar algún mensaje si se desea mostrar en inicio (opcional)
// $_SESSION['flash_message'] = 'Has cerrado sesión correctamente.'; // requeriría sesión activa, así que se omite tras destroy

// Limpiar sesión de manera segura
$_SESSION = [];
if (ini_get("session.use_cookies")) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

// Redirigir a la página pública de inicio en lugar de login
header("Location: /repositorio/vista/inicio.php?logout=1");
exit;
?>
