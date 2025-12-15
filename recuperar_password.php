<?php
session_start();
require_once 'config/database.php'; // Conexión a la base de datos

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Buscar usuario en la base de datos
        $stmt = $pdo->prepare("SELECT id, nombre FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            // Generar token único
            $token = bin2hex(random_bytes(50));
            $expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Guardar token en la base de datos
            $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expiracion) VALUES (?, ?, ?)");
            $stmt->execute([$email, $token, $expiracion]);
            
            // Enviar correo electrónico
            $asunto = "Recuperación de Contraseña";
            $enlace = "http://tudominio.com/restablecer_password.php?token=$token";
            $mensaje_correo = "
                Hola {$usuario['nombre']},
                
                Has solicitado recuperar tu contraseña. Para restablecerla, haz clic en el siguiente enlace:
                
                $enlace
                
                Este enlace expirará en 1 hora.
                
                Si no solicitaste este cambio, ignora este mensaje.
            ";
            
            // Configurar headers para el correo
            $headers = "From: no-reply@tudominio.com\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
            
            if (mail($email, $asunto, $mensaje_correo, $headers)) {
                $mensaje = "Se ha enviado un enlace de recuperación a tu correo electrónico.";
                $_SESSION['mensaje'] = $mensaje;
                header('Location: login.php');
                exit();
            } else {
                $error = "Error al enviar el correo. Inténtalo de nuevo.";
            }
        } else {
            $error = "No existe una cuenta asociada a este correo electrónico.";
        }
    } else {
        $error = "Por favor, introduce un correo electrónico válido.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 50px;
        }
        .card {
            max-width: 400px;
            margin: 0 auto;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <h4>Recuperar Contraseña</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($mensaje): ?>
                    <div class="alert alert-success"><?php echo $mensaje; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="form-text">Introduce el email asociado a tu cuenta.</div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Enviar Enlace de Recuperación</button>
                        <a href="login.php" class="btn btn-secondary">Volver al Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>