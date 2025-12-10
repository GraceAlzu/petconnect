<?php
// Configuración para PHPMailer (recomendado)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarCorreoRecuperacion($destinatario, $nombre, $token) {
    $mail = new PHPMailer(true);
    
    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Cambia según tu proveedor
        $mail->SMTPAuth = true;
        $mail->Username = 'tuemail@gmail.com';
        $mail->Password = 'tucontraseña';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Destinatarios
        $mail->setFrom('no-reply@tudominio.com', 'Sistema de Recuperación');
        $mail->addAddress($destinatario, $nombre);
        
        // Contenido
        $mail->isHTML(true);
        $mail->Subject = 'Recuperación de Contraseña';
        
        $enlace = "https://tudominio.com/restablecer_password.php?token=$token";
        $mail->Body = "
            <h2>Recuperación de Contraseña</h2>
            <p>Hola $nombre,</p>
            <p>Has solicitado recuperar tu contraseña. Haz clic en el siguiente enlace para restablecerla:</p>
            <p><a href='$enlace'>Restablecer Contraseña</a></p>
            <p>Este enlace expirará en 1 hora.</p>
            <p>Si no solicitaste este cambio, ignora este mensaje.</p>
        ";
        
        $mail->AltBody = "Para restablecer tu contraseña, visita: $enlace";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Error al enviar correo: {$mail->ErrorInfo}");
        return false;
    }
}
?>