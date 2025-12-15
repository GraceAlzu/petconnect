<?php
session_start();
require_once 'config/database.php';

$mensaje = '';
$error = '';
$token_valido = false;

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Verificar token y expiración
    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND expiracion > NOW()");
    $stmt->execute([$token]);
    $reset_request = $stmt->fetch();
    
    if ($reset_request) {
        $token_valido = true;
        $email = $reset_request['email'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            if ($password === $confirm_password) {
                if (strlen($password) >= 8) {
                    // Hash de la nueva contraseña
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Actualizar contraseña en usuarios
                    $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE email = ?");
                    $stmt->execute([$password_hash, $email]);
                    
                    // Eliminar token usado
                    $stmt = $pdo->prepare("DELETE FROM password_resets WHERE token = ?");
                    $stmt->execute([$token]);
                    
                    $_SESSION['mensaje'] = "Contraseña actualizada correctamente. Ya puedes iniciar sesión.";
                    header('Location: login.php');
                    exit();
                } else {
                    $error = "La contraseña debe tener al menos 8 caracteres.";
                }
            } else {
                $error = "Las contraseñas no coinciden.";
            }
        }
    } else {
        $error = "El enlace de recuperación es inválido o ha expirado.";
    }
} else {
    $error = "Token no proporcionado.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Restablecer Contraseña</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error && !$token_valido): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                            <a href="recuperar_password.php" class="btn btn-primary">Solicitar nuevo enlace</a>
                        <?php elseif ($token_valido): ?>
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="password" name="password" required minlength="8">
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                                <button type="submit" class="btn btn-success">Actualizar Contraseña</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>