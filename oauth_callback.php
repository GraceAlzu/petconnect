<?php
// oauth_callback.php
session_start();
require_once 'db_config.php';

// Verificar si hay error
if (isset($_GET['error'])) {
    $error = $_GET['error_description'] ?? $_GET['error'];
    header('Location: login.php?error=' . urlencode($error));
    exit;
}

// Si estamos aquí es porque Google redirigió de vuelta
// Los tokens están en el fragmento de URL (#access_token=...)
// Pero PHP no puede leerlos directamente

echo '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesando autenticación - PetConnect</title>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <style>
        body {
            font-family: Poppins, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #ff98ee 0%, #8B5CF6 50%, #10B981 100%);
            margin: 0;
        }
        .loader {
            border: 5px solid #f3f4f6;
            border-top: 5px solid #3B82F6;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .message {
            text-align: center;
            color: white;
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div>
        <div class="loader"></div>
        <div class="message">Procesando autenticación con Google...</div>
    </div>

    <script>
        // Inicializar Supabase
        const supabase = window.supabase.createClient(
            "https://nzivxplcmbswmdcvtxha.supabase.co",
            "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o"
        );

        async function processOAuthCallback() {
            try {
                console.log("Procesando callback de OAuth...");
                
                // Obtener la sesión de Supabase (esto extrae los tokens del hash de la URL)
                const { data, error } = await supabase.auth.getSession();
                
                if (error) {
                    console.error("Error obteniendo sesión:", error);
                    window.location.href = "login.php?error=" + encodeURIComponent(error.message);
                    return;
                }

                if (data.session) {
                    console.log("✅ Sesión obtenida:", data.session.user.email);
                    
                    // Extraer datos importantes
                    const accessToken = data.session.access_token;
                    const userId = data.session.user.id;
                    const userEmail = data.session.user.email;
                    const userName = data.session.user.user_metadata?.full_name || userEmail;
                    
                    // Enviar al backend para crear sesión PHP
                    const response = await fetch("procesar_login_google.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            access_token: accessToken,
                            user_id: userId,
                            email: userEmail,
                            name: userName
                        })
                    });

                    const result = await response.json();
                    
                    if (result.success) {
                        console.log("✅ Redirigiendo a:", result.redirect);
                        window.location.href = result.redirect;
                    } else {
                        console.error("Error del backend:", result.error);
                        window.location.href = "login.php?error=" + encodeURIComponent(result.error || "Error en autenticación");
                    }
                } else {
                    console.error("No se pudo obtener sesión");
                    window.location.href = "login.php?error=No se pudo obtener sesión de Google";
                }
            } catch (error) {
                console.error("Error en procesamiento:", error);
                window.location.href = "login.php?error=" + encodeURIComponent(error.message);
            }
        }

        // Ejecutar cuando se cargue la página
        document.addEventListener("DOMContentLoaded", processOAuthCallback);
    </script>
</body>
</html>';
?>