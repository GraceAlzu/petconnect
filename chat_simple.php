<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$mascotaId = $_GET['mascota'] ?? '';
$tempChatId = $_GET['temp'] ?? '';

$mascota = [];
if ($mascotaId) {
    $stmt = $pdo->prepare("SELECT m.*, u.nombre_organizacion FROM mascotas m 
                          LEFT JOIN usuarios u ON m.usuario_id = u.id 
                          WHERE m.id = ?");
    $stmt->execute([$mascotaId]);
    $mascota = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chat de Adopción</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .mensaje-usuario { background: #8B5CF6; color: white; margin-left: auto; }
        .mensaje-fundacion { background: #f1f5f9; color: #334155; margin-right: auto; }
    </style>
</head>
<body class="bg-gray-100 p-4">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-4">
        <h1 class="text-2xl font-bold mb-4">Chat sobre <?= htmlspecialchars($mascota['nombre'] ?? 'Mascota') ?></h1>
        
        <div class="mb-4 p-3 bg-gray-50 rounded-lg">
            <p><strong>Fundación:</strong> <?= htmlspecialchars($mascota['nombre_organizacion'] ?? 'No especificada') ?></p>
            <p><strong>Para:</strong> <?= htmlspecialchars($mascota['nombre'] ?? 'Mascota') ?> (<?= $mascota['especie'] ?? '' ?>)</p>
        </div>
        
        <div id="chatArea" class="h-64 overflow-y-auto mb-4 p-3 border rounded-lg">
            <!-- Mensajes -->
            <p class="text-gray-500 text-center">Inicia la conversación enviando un mensaje</p>
        </div>
        
        <div class="flex gap-2">
            <input type="text" id="mensajeInput" class="flex-1 border rounded-lg p-2" 
                   placeholder="Escribe tu mensaje..." onkeypress="if(event.key==='Enter') enviarMensaje()">
            <button onclick="enviarMensaje()" class="bg-indigo-600 text-white px-4 rounded-lg">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
        
        <div class="mt-4 text-sm text-gray-500">
            <p>Este es un chat temporal. Para un chat completo, contacta a: 
            <strong><?= htmlspecialchars($mascota['email_contacto'] ?? $mascota['email'] ?? 'contacto@fundacion.org') ?></strong></p>
        </div>
    </div>
    
    <script>
    function enviarMensaje() {
        const input = document.getElementById('mensajeInput');
        const mensaje = input.value.trim();
        if (!mensaje) return;
        
        const chatArea = document.getElementById('chatArea');
        const ahora = new Date().toLocaleTimeString();
        
        chatArea.innerHTML += `
            <div class="mb-2 p-2 rounded-lg mensaje-usuario" style="max-width: 80%;">
                <p>${mensaje}</p>
                <small class="opacity-70">${ahora}</small>
            </div>
        `;
        
        input.value = '';
        chatArea.scrollTop = chatArea.scrollHeight;
        
        setTimeout(() => {
            const respuestas = [
                "Gracias por tu mensaje. Un miembro de la fundación te contactará pronto.",
                "Hemos recibido tu interés en adoptar. ¿Te gustaría coordinar una visita?",
                "Pronto nos pondremos en contacto contigo para continuar el proceso."
            ];
            const respuesta = respuestas[Math.floor(Math.random() * respuestas.length)];
            
            chatArea.innerHTML += `
                <div class="mb-2 p-2 rounded-lg mensaje-fundacion" style="max-width: 80%;">
                    <p>${respuesta}</p>
                    <small class="opacity-70">${new Date().toLocaleTimeString()}</small>
                </div>
            `;
            chatArea.scrollTop = chatArea.scrollHeight;
        }, 2000);
    }
    </script>
</body>
</html>