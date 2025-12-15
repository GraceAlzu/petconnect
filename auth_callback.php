<?php
// auth_callback.php - VERSIÓN SIMPLIFICADA
session_start();

// Verificar si el archivo se está cargando
error_log("auth_callback.php cargado - " . date('Y-m-d H:i:s'));

// Si hay error en la URL
if (isset($_GET['error'])) {
    header('Location: login.php?error=' . urlencode($_GET['error_description'] ?? $_GET['error']));
    exit;
}

// Guardar tokens en sesión si vienen por GET (para debugging)
if (isset($_GET['access_token'])) {
    $_SESSION['debug_access_token'] = substr($_GET['access_token'], 0, 50) . '...';
    $_SESSION['debug_timestamp'] = time();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Redirigiendo - PetConnect</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
        }
        .loader {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <h2>Redirigiendo...</h2>
    <div class="loader"></div>
    <p>Por favor espera mientras procesamos tu autenticación.</p>
    
    <script>
        console.log("auth_callback.php cargado");
        console.log("Hash de URL:", window.location.hash);
        
        // Intentar extraer el token del hash
        function extractTokenFromHash() {
            const hash = window.location.hash.substring(1);
            if (!hash) {
                console.log("No hay hash en la URL");
                return null;
            }
            
            const params = new URLSearchParams(hash);
            const accessToken = params.get('access_token');
            console.log("Token extraído:", accessToken ? accessToken.substring(0, 30) + '...' : 'No encontrado');
            
            return {
                access_token: accessToken,
                expires_at: params.get('expires_at'),
                refresh_token: params.get('refresh_token'),
                token_type: params.get('token_type')
            };
        }
        
        // Función principal
        async function processAuth() {
            try {
                console.log("Iniciando procesamiento de autenticación...");
                
                // Extraer tokens del hash
                const tokens = extractTokenFromHash();
                
                if (!tokens || !tokens.access_token) {
                    console.error("No se encontraron tokens en la URL");
                    window.location.href = "login.php?error=No+se+pudo+obtener+token";
                    return;
                }
                
                console.log("Token obtenido, verificando...");
                
                // Verificar token con Supabase
                const verifyResponse = await fetch("https://nzivxplcmbswmdcvtxha.supabase.co/auth/v1/user", {
                    headers: {
                        "Authorization": `Bearer ${tokens.access_token}`,
                        "apikey": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o"
                    }
                });
                
                if (!verifyResponse.ok) {
                    throw new Error(`Error verificando token: ${verifyResponse.status}`);
                }
                
                const userData = await verifyResponse.json();
                console.log("Usuario verificado:", userData.email);
                
                // Enviar al backend para crear sesión
                const backendResponse = await fetch("procesar_google.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        access_token: tokens.access_token,
                        user_id: userData.id,
                        email: userData.email,
                        name: userData.user_metadata?.full_name || userData.email.split('@')[0]
                    })
                });
                
                const result = await backendResponse.json();
                console.log("Respuesta del backend:", result);
                
                if (result.success) {
                    // Redirigir al dashboard
                    setTimeout(() => {
                        window.location.href = result.redirect || "dashboard.php";
                    }, 1000);
                } else {
                    throw new Error(result.error || "Error del backend");
                }
                
            } catch (error) {
                console.error("Error en autenticación:", error);
                setTimeout(() => {
                    window.location.href = "login.php?error=" + encodeURIComponent(error.message);
                }, 2000);
            }
        }
        
        // Iniciar procesamiento
        document.addEventListener("DOMContentLoaded", processAuth);
        
        // También intentar si el hash cambia
        window.addEventListener("hashchange", processAuth);
    </script>
</body>
</html>