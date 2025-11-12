<?php
// Script de prueba SMTP. No subir a producción.
require_once __DIR__ . '/../config/mail.php';

// Cargar Composer autoload
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
  die("Falta vendor/autoload.php. Ejecuta 'composer install'.\n");
}
require_once $autoload;

use PHPMailer\PHPMailer\PHPMailer;

$to = isset($_GET['to']) ? $_GET['to'] : (isset($argv[1]) ? $argv[1] : null);
if (!$to) {
  die("Uso: php scripts/smtp_test.php destinatario@correo.com\nO via navegador: /repositorio/scripts/smtp_test.php?to=destinatario@correo.com\n");
}

$mail = new PHPMailer(true);
try {
  $mail->isSMTP();
  $mail->Host = SMTP_HOST;
  $mail->SMTPAuth = true;
  $mail->Username = SMTP_USER;
  $mail->Password = SMTP_PASS;
  $mail->SMTPSecure = SMTP_SECURE;
  $mail->Port = SMTP_PORT;

  $mail->CharSet = 'UTF-8';
  $fromEmail = MAIL_FROM_EMAIL ?: SMTP_USER;
  $mail->setFrom($fromEmail, MAIL_FROM_NAME);
  $mail->addAddress($to);
  $mail->isHTML(true);
  $mail->Subject = 'Prueba SMTP Repositorio';
  $mail->Body = '<p>Este es un correo de prueba SMTP desde el Repositorio de Tesis.</p>';
  $mail->AltBody = 'Correo de prueba SMTP';

  if ($mail->send()) {
    echo "Enviado OK a $to\n";
  } else {
    echo "Falló el envío\n";
  }
} catch (Throwable $e) {
  echo 'Error: ' . $e->getMessage() . "\n";
}
