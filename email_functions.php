<?php
// email_functions.php
function sendVerificationEmail($data) {
    $to = $data['to'];
    $subject = $data['subject'];
    $nombre = $data['nombre'];
    $verificationLink = $data['verification_link'];

    // Plantilla de correo mejorada
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Verifica tu cuenta - PetConnect</title>
    </head>
    <body style='margin: 0; padding: 0; font-family: Arial, sans-serif;'>
        <table align='center' border='0' cellpadding='0' cellspacing='0' width='600' style='border-collapse: collapse;'>
            <tr>
                <td align='center' bgcolor='#3B82F6' style='padding: 40px 0 30px 0;'>
                    <h1 style='color: white; margin: 0;'>PetConnect</h1>
                </td>
            </tr>
            <tr>
                <td bgcolor='#ffffff' style='padding: 40px 30px 40px 30px;'>
                    <h2 style='color: #333333;'>¡Hola $nombre!</h2>
                    <p style='color: #666666;'>Gracias por registrarte en PetConnect. Para activar tu cuenta, por favor verifica tu email haciendo clic en el siguiente enlace:</p>
                    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
                        <tr>
                            <td align='center'>
                                <a href='$verificationLink' style='background-color: #3B82F6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;'>Verificar mi cuenta</a>
                            </td>
                        </tr>
                    </table>
                    <p style='color: #666666;'>O copia y pega este enlace en tu navegador:</p>
                    <p style='color: #666666;'><a href='$verificationLink'>$verificationLink</a></p>
                    <p style='color: #666666;'><strong>Este enlace expirará en 24 horas.</strong></p>
                    <br>
                    <p style='color: #666666;'>Saludos,<br>El equipo de PetConnect</p>
                </td>
            </tr>
            <tr>
                <td bgcolor='#f8fafc' style='padding: 30px 30px 30px 30px;'>
                    <p style='color: #999999; font-size: 12px; text-align: center;'>
                        Si no te registraste en PetConnect, por favor ignora este correo.
                    </p>
                </td>
            </tr>
        </table>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: PetConnect <no-reply@petconnect.com>" . "\r\n";
    $headers .= "Reply-To: no-reply@petconnect.com" . "\r\n";

    // Intentar enviar el correo
    $mailSent = mail($to, $subject, $message, $headers);

    // Log para debugging (revisa los logs de error de tu servidor)
    error_log("Intento de envío de correo a: $to - Éxito: " . ($mailSent ? 'Sí' : 'No'));

    return $mailSent;
}
?>