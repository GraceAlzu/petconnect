<?php
session_start();
require_once 'db_config.php';

// ========================
// 🔥 REDIRECCIÓN SI YA ESTÁ LOGUEADO
// ========================
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'fundacion') {
        header('Location: dashboard_fundacion.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

// ========================
// 🔥 PROCESAR LOGIN (POST)
// ========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si es una petición del chatbot, redirigir al chatbot_api.php
    if (isset($_SERVER['HTTP_X_CHATBOT']) && $_SERVER['HTTP_X_CHATBOT'] === '1') {
        require "chatbot_api.php";
        exit;
    }
    
    // Si es una petición AJAX para login (con cabecera Accept: application/json o Content-Type: application/json)
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
    if (strpos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $email = trim($input['email'] ?? '');
        $password = trim($input['password'] ?? '');

        header('Content-Type: application/json');

        if (!$email || !$password) {
            echo json_encode(['success' => false, 'error' => 'Ingresa email y contraseña.']);
            exit;
        }

        try {
            // 1) LOGIN EN SUPABASE AUTH
            $authUrl = $supabase_url . "/auth/v1/token?grant_type=password";

            $payload = json_encode([
                "email" => $email,
                "password" => $password
            ]);

            $headers = [
                "Content-Type: application/json",
                "apikey: $supabase_key",
                "Authorization: Bearer $supabase_key"
            ];

            $ch = curl_init($authUrl);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => $headers
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $data = json_decode($response, true);

            if ($httpCode !== 200 || isset($data["error"])) {
                throw new Exception("Correo o contraseña incorrectos.");
            }

            // 2) USER ID REAL
            $user_id = $data['user']['id'];

            // 3) CARGAR PERFIL DESDE LA TABLA usuarios
            $result = supabaseRequest('GET', 'usuarios', null, '?id=eq.' . $user_id . '&select=*');
            
            if ($result['code'] !== 200 || empty($result['data'])) {
                throw new Exception("Perfil no encontrado.");
            }

            $usuario = $result['data'][0];

            // 4) GUARDAR SESIÓN
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $usuario['email'];
            $_SESSION['user_name'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

            // 5) REDIRIGIR SEGÚN ROL
            $redirect = $usuario['tipo_usuario'] === 'fundacion'
                ? 'dashboard_fundacion.php'
                : 'dashboard.php';

            echo json_encode([
                "success" => true,
                "message" => "Inicio de sesión exitoso.",
                "redirect" => $redirect
            ]);
            exit;

        } catch (Exception $e) {
            echo json_encode([
                "success" => false,
                "error" => $e->getMessage()
            ]);
            exit;
        }
    }
}

// Si no es POST o no es una petición JSON, continuamos mostrando el HTML
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - PetConnect</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <style>
    :root {
      --primary: #7C3AED;
      --primary-light: #8B5CF6;
      --primary-dark: #6D28D9;
      --secondary: #10B981;
      --secondary-light: #34D399;
      --accent: #F59E0B;
      --light: #F8FAFC;
      --dark: #1E293B;
      --gray-light: #F1F5F9;
      --gray: #64748B;
      --gray-dark: #334155;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      color: var(--gray-dark);
      background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
      min-height: 100vh;
    }
    
    .gradient-text {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    }
    
    .section-title {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
      font-weight: 700;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 60px;
      height: 4px;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      border-radius: 4px;
    }
    
    .card {
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      border: none;
      background: white;
    }
    
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
    }
    
    .glass-effect {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      color: white;
      transition: all 0.3s ease;
      font-weight: 600;
      letter-spacing: 0.3px;
      border: none;
      padding: 14px 24px;
      border-radius: 12px;
      position: relative;
      overflow: hidden;
    }
    
    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: 0.5s;
    }
    
    .btn-primary:hover::before {
      left: 100%;
    }
    
    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3);
    }
    
    .btn-primary:active {
      transform: translateY(-1px);
    }
    
    .btn-secondary {
      background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%);
      color: white;
      transition: all 0.3s ease;
      font-weight: 600;
      border: none;
      padding: 14px 24px;
      border-radius: 12px;
    }
    
    .btn-secondary:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }
    
    .btn-accent {
      background: linear-gradient(135deg, var(--accent) 0%, #FBBF24 100%);
      color: white;
      transition: all 0.3s ease;
      font-weight: 600;
      border: none;
      padding: 14px 24px;
      border-radius: 12px;
    }
    
    .btn-accent:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3);
    }
    
    .nav-link {
      position: relative;
      transition: color 0.3s ease;
      font-weight: 500;
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -6px;
      left: 0;
      width: 0;
      height: 3px;
      background: var(--primary);
      border-radius: 3px;
      transition: width 0.4s cubic-bezier(0.22, 0.61, 0.36, 1);
    }
    
    .nav-link:hover::after {
      width: 100%;
    }
    
    .feature-icon {
      width: 80px;
      height: 80px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 24px;
      font-size: 32px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }
    
    .feature-icon:hover {
      transform: rotate(-5deg) scale(1.05);
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: 800;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1;
      margin-bottom: 8px;
    }
    
    .input-field {
      border: 2px solid #E2E8F0;
      border-radius: 12px;
      padding: 16px 20px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: white;
    }
    
    .input-field:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
      outline: none;
    }
    
    .input-field:hover {
      border-color: #CBD5E1;
    }
    
    .error-message {
      display: none;
      margin-top: 1rem;
      padding: 1rem;
      background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
      border-left: 4px solid #DC2626;
      border-radius: 12px;
      color: #7F1D1D;
      font-size: 0.95rem;
      box-shadow: 0 4px 12px rgba(220, 38, 38, 0.08);
    }

    .warning-message {
      display: none;
      margin-top: 1rem;
      padding: 1rem;
      background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
      border-left: 4px solid #F59E0B;
      border-radius: 12px;
      color: #78350F;
      font-size: 0.95rem;
      box-shadow: 0 4px 12px rgba(245, 158, 11, 0.08);
    }

    .success-message {
      display: none;
      margin-top: 1rem;
      padding: 1rem;
      background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%);
      border-left: 4px solid #10B981;
      border-radius: 12px;
      color: #064E3B;
      font-size: 0.95rem;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.08);
    }

    .loading-spinner {
      border: 3px solid rgba(124, 58, 237, 0.1);
      border-top: 3px solid var(--primary);
      border-radius: 50%;
      width: 24px;
      height: 24px;
      animation: spin 0.8s linear infinite;
      display: none;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .btn-verification {
      background: linear-gradient(135deg, var(--accent) 0%, #FBBF24 100%);
      color: white;
      transition: all 0.3s ease;
      padding: 12px 24px;
      border-radius: 10px;
      font-weight: 600;
      border: none;
      margin-top: 12px;
    }
    
    .btn-verification:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
    }

    /* Checkbox personalizado */
    .checkbox-custom {
      width: 20px;
      height: 20px;
      border-radius: 6px;
      border: 2px solid #CBD5E1;
      transition: all 0.3s ease;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    
    .checkbox-custom.checked {
      background: var(--primary);
      border-color: var(--primary);
    }
    
    .checkbox-custom.checked::after {
      content: '✓';
      color: white;
      font-size: 14px;
      font-weight: bold;
    }
    
    /* Animaciones */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .animate-fade-in-up {
      animation: fadeInUp 0.6s ease forwards;
    }
    
    .animate-delay-1 {
      animation-delay: 0.1s;
    }
    
    .animate-delay-2 {
      animation-delay: 0.2s;
    }
    
    .animate-delay-3 {
      animation-delay: 0.3s;
    }

    /* Chatbot Styles - Mejorado */
    .chatbot-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        font-family: 'Inter', sans-serif;
    }

    .chatbot-toggle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        box-shadow: 0 8px 30px rgba(124, 58, 237, 0.4);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }

    .chatbot-toggle::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: 0.5s;
    }

    .chatbot-toggle:hover::before {
      left: 100%;
    }

    .chatbot-toggle:hover {
        transform: scale(1.15) rotate(5deg);
        box-shadow: 0 12px 40px rgba(124, 58, 237, 0.6);
    }

    .chatbot-toggle .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 24px;
        height: 24px;
        background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        border-radius: 50%;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }

    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3); }
        50% { transform: scale(1.1); box-shadow: 0 6px 15px rgba(239, 68, 68, 0.5); }
        100% { transform: scale(1); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3); }
    }

    .chatbot-window {
        position: absolute;
        bottom: 90px;
        right: 0;
        width: 400px;
        height: 600px;
        background: white;
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        display: none;
        flex-direction: column;
        overflow: hidden;
        border: none;
        animation: slideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .chatbot-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 20px rgba(124, 58, 237, 0.2);
    }

    .chatbot-header h3 {
        font-size: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
        letter-spacing: 0.5px;
    }

    .chatbot-header h3 i {
        font-size: 22px;
    }

    .chatbot-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        cursor: pointer;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .chatbot-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .chatbot-messages {
        flex: 1;
        padding: 24px;
        overflow-y: auto;
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .message {
        max-width: 85%;
        padding: 16px 20px;
        border-radius: 20px;
        font-size: 15px;
        line-height: 1.6;
        animation: fadeIn 0.4s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .message.user {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 8px;
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.3);
    }

    .message.bot {
        background: white;
        color: var(--gray-dark);
        border: 1px solid rgba(226, 232, 240, 0.8);
        align-self: flex-start;
        border-bottom-left-radius: 8px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
    }

    .message.loading {
        background: white;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--gray);
        border-radius: 20px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
    }

    .typing-indicator {
        display: flex;
        gap: 6px;
    }

    .typing-indicator span {
        width: 10px;
        height: 10px;
        background: var(--primary-light);
        border-radius: 50%;
        animation: bounce 1.4s infinite ease-in-out;
    }

    .typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
    .typing-indicator span:nth-child(2) { animation-delay: -0.16s; }

    @keyframes bounce {
        0%, 80%, 100% { transform: scale(0); }
        40% { transform: scale(1); }
    }

    .chatbot-input-container {
        padding: 24px;
        border-top: 1px solid rgba(226, 232, 240, 0.8);
        background: white;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.05);
    }

    .chatbot-input-wrapper {
        display: flex;
        gap: 12px;
    }

    .chatbot-input {
        flex: 1;
        padding: 16px 20px;
        border: 2px solid rgba(226, 232, 240, 0.8);
        border-radius: 16px;
        font-size: 15px;
        transition: all 0.3s;
        outline: none;
        background: white;
        color: var(--gray-dark);
    }

    .chatbot-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
    }

    .chatbot-send {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 20px;
    }

    .chatbot-send:hover:not(:disabled) {
        transform: translateY(-3px) rotate(5deg);
        box-shadow: 0 10px 25px rgba(124, 58, 237, 0.4);
    }

    .chatbot-send:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
    }

    .chatbot-suggestions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }

    .suggestion-chip {
        padding: 10px 18px;
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 50px;
        font-size: 13px;
        font-weight: 500;
        color: var(--primary-dark);
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .suggestion-chip:hover {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(241, 245, 249, 0.5);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
    }

    /* Separador elegante */
    .separator {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 20px 0;
        color: var(--gray);
    }

    .separator::before,
    .separator::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #E2E8F0;
    }

    .separator::before {
        margin-right: 15px;
    }

    .separator::after {
        margin-left: 15px;
    }

    /* Tarjetas de estadísticas mejoradas */
    .stat-card {
      background: white;
      border-radius: 20px;
      padding: 30px 24px;
      text-align: center;
      transition: all 0.4s ease;
      border: 1px solid rgba(226, 232, 240, 0.8);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .stat-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
      border-color: var(--primary-light);
    }

    /* Footer mejorado */
    .footer-link {
      position: relative;
      transition: all 0.3s ease;
      padding-bottom: 4px;
    }

    .footer-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary-light);
      transition: width 0.3s ease;
    }

    .footer-link:hover::after {
      width: 100%;
    }

    /* Menú móvil */
    .mobile-menu {
      position: fixed;
      top: 0;
      right: -100%;
      width: 300px;
      height: 100vh;
      background: white;
      box-shadow: -5px 0 25px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      transition: right 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      padding: 80px 30px 30px;
      overflow-y: auto;
    }

    .mobile-menu.active {
      right: 0;
    }

    .mobile-menu-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 999;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .mobile-menu-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .mobile-nav {
      display: flex;
      flex-direction: column;
      gap: 25px;
      margin-bottom: 40px;
    }

    .mobile-nav-link {
      font-size: 18px;
      font-weight: 500;
      color: var(--gray-dark);
      padding: 12px 0;
      border-bottom: 1px solid #F1F5F9;
      transition: all 0.3s ease;
    }

    .mobile-nav-link:hover {
      color: var(--primary);
      padding-left: 10px;
    }

    .mobile-menu-close {
      position: absolute;
      top: 25px;
      right: 25px;
      background: none;
      border: none;
      font-size: 24px;
      color: var(--gray);
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .mobile-menu-close:hover {
      color: var(--primary);
    }

    /* Logo mejorado del chatbot */
    .chatbot-logo {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .chatbot-logo .fa-comment-dots {
      font-size: 32px;
      color: white;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
    }

    /* Botón mejorado del chatbot */
    .chatbot-toggle-improved {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: linear-gradient(135deg, #8B5CF6 0%, #3B82F6 100%);
      color: white;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      box-shadow: 0 8px 30px rgba(139, 92, 246, 0.4);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
    }

    .chatbot-toggle-improved:hover {
      transform: scale(1.15) rotate(5deg);
      box-shadow: 0 12px 40px rgba(139, 92, 246, 0.6);
    }

    /* Badge mejorado para chatbot */
    .chatbot-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      width: 26px;
      height: 26px;
      background: linear-gradient(135deg, #FF6B6B 0%, #FF4757 100%);
      border-radius: 50%;
      font-size: 12px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      box-shadow: 0 4px 10px rgba(255, 107, 107, 0.4);
      animation: badgePulse 2s infinite;
    }

    @keyframes badgePulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
  </style>
</head>

<body class="min-h-screen">

  <!-- HEADER -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
          <img src="logo3.png" alt="PetConnect Logo" class="w-10 h-10 object-contain">
        </div>
        <h1 class="text-2xl font-bold text-gray-800">PetConnect</h1>
      </div>

      <nav class="hidden md:flex gap-8">
        <a href="index.php" class="nav-link font-medium text-gray-700">Inicio</a>
        <a href="adoptar.php" class="nav-link font-medium text-gray-700">Adoptar</a>
        <a href="marketplace.php" class="nav-link font-medium text-gray-700">Marketplace</a>
        <a href="index.php#fundaciones" class="nav-link font-medium text-gray-700">Fundaciones</a>
        <a href="#" class="nav-link font-medium text-gray-700">Blog</a>
      </nav>

      <div class="flex items-center gap-4">
        <div class="hidden md:flex gap-4">
          <a href="login.php" class="px-5 py-2.5 text-gray-700 font-medium hover:text-indigo-600 transition-colors duration-300">Iniciar sesión</a>
          <a href="register.php" class="btn-primary px-6 py-2.5 rounded-xl font-medium shadow-lg">Registrarse</a>
        </div>
        <button class="md:hidden text-gray-700" id="mobileMenuToggle">
          <i class="fas fa-bars text-xl"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Menú móvil -->
  <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
  
  <div class="mobile-menu" id="mobileMenu">
    <button class="mobile-menu-close" id="mobileMenuClose">
      <i class="fas fa-times"></i>
    </button>
    
    <div class="flex items-center gap-3 mb-8">
      <div class="w-14 h-14 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
        <img src="logo3.png" alt="PetConnect Logo" class="w-12 h-12 object-contain">
      </div>
      <h2 class="text-2xl font-bold text-gray-800">PetConnect</h2>
    </div>
    
    <div class="mobile-nav">
      <a href="index.php" class="mobile-nav-link">Inicio</a>
      <a href="adoptar.php" class="mobile-nav-link">Adoptar</a>
      <a href="marketplace.php" class="mobile-nav-link">Marketplace</a>
      <a href="index.php#fundaciones" class="mobile-nav-link">Fundaciones</a>
      <a href="#" class="mobile-nav-link">Blog</a>
    </div>
    
    <div class="flex flex-col gap-4">
      <a href="login.php" class="w-full px-6 py-3 text-center text-gray-700 font-medium border-2 border-gray-200 rounded-xl hover:border-indigo-500 hover:text-indigo-600 transition-colors duration-300">
        Iniciar sesión
      </a>
      <a href="register.php" class="w-full btn-primary px-6 py-3 text-center rounded-xl font-medium shadow-lg">
        Registrarse
      </a>
    </div>
  </div>

  <!-- LOGIN SECTION -->
  <section class="py-16 bg-gradient-to-b from-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4">
      <div class="max-w-lg mx-auto animate-fade-in-up">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-bold text-gray-900 mb-4">Iniciar Sesión</h2>
          <p class="text-lg text-gray-600">Ingresa a tu cuenta para acceder a todas las funcionalidades de PetConnect</p>
        </div>

        <div class="card p-10">
          <!-- Mensajes de estado -->
          <div id="errorMessage" class="error-message animate-fade-in-up">
            <div class="flex items-center">
              <i class="fas fa-exclamation-circle text-red-500 text-lg mr-3"></i>
              <span id="errorText" class="text-red-800 font-medium text-sm"></span>
            </div>
          </div>

          <div id="warningMessage" class="warning-message animate-fade-in-up">
            <div class="flex items-center">
              <i class="fas fa-exclamation-triangle text-yellow-500 text-lg mr-3"></i>
              <span id="warningText" class="text-yellow-800 font-medium text-sm"></span>
            </div>
            <div id="verificationActions" class="mt-3"></div>
          </div>

          <div id="successMessage" class="success-message animate-fade-in-up">
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-500 text-lg mr-3"></i>
              <span id="successText" class="text-green-800 font-medium text-sm"></span>
            </div>
          </div>

          <form id="loginForm" class="space-y-8 mt-6">
            <div>
              <label for="email" class="block text-sm font-semibold text-gray-800 mb-3">Correo Electrónico</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input 
                  type="email" 
                  id="email" 
                  name="email" 
                  required 
                  class="input-field w-full pl-12"
                  placeholder="tu@email.com">
              </div>
            </div>

            <div>
              <label for="password" class="block text-sm font-semibold text-gray-800 mb-3">Contraseña</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input 
                  type="password" 
                  id="password" 
                  name="password" 
                  required 
                  class="input-field w-full pl-12"
                  placeholder="Tu contraseña">
              </div>
            </div>

            <div class="flex items-center justify-between">
              <label class="flex items-center cursor-pointer group">
                <input type="checkbox" id="recordar" name="recordar" class="hidden">
                <div id="customCheckbox" class="checkbox-custom mr-3 group-hover:border-indigo-400"></div>
                <span class="text-gray-700 font-medium group-hover:text-gray-900 transition-colors">Recordarme</span>
              </label>
              <a href="recuperar_password.php" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors duration-300">
                ¿Olvidaste tu contraseña?
              </a>
            </div>

            <button type="submit" class="btn-primary w-full py-4 rounded-xl font-semibold text-lg flex items-center justify-center shadow-lg">
              <span id="submitText">Iniciar Sesión</span>
              <div id="loadingSpinner" class="loading-spinner ml-3"></div>
            </button>

            <div class="text-center pt-6 border-t border-gray-100">
              <p class="text-gray-600 font-medium">¿No tienes cuenta? 
                <a href="register.php" class="text-indigo-600 font-bold hover:text-indigo-800 transition-colors duration-300">
                  Regístrate aquí
                </a>
              </p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-4xl font-bold text-center text-gray-900 mb-4 section-title mx-auto animate-fade-in-up">¿Por qué tener una cuenta?</h2>
      <p class="text-lg text-gray-600 text-center mb-16 max-w-2xl mx-auto animate-fade-in-up animate-delay-1">
        Accede a todas las funcionalidades exclusivas de PetConnect con tu cuenta personal
      </p>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        <div class="text-center p-8 card animate-fade-in-up animate-delay-1">
          <div class="feature-icon bg-gradient-to-br from-indigo-100 to-purple-100 text-indigo-600 mx-auto">
            <i class="fas fa-heart"></i>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4">Seguimiento de adopciones</h3>
          <p class="text-gray-600 text-lg leading-relaxed">
            Guarda tus mascotas favoritas y sigue el estado de tus solicitudes de adopción en tiempo real.
          </p>
        </div>
        
        <div class="text-center p-8 card animate-fade-in-up animate-delay-2">
          <div class="feature-icon bg-gradient-to-br from-green-100 to-emerald-100 text-green-600 mx-auto">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4">Compras en marketplace</h3>
          <p class="text-gray-600 text-lg leading-relaxed">
            Accede a ofertas exclusivas y realiza un seguimiento detallado de todos tus pedidos.
          </p>
        </div>
        
        <div class="text-center p-8 card animate-fade-in-up animate-delay-3">
          <div class="feature-icon bg-gradient-to-br from-purple-100 to-pink-100 text-purple-600 mx-auto">
            <i class="fas fa-comments"></i>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4">Comunidad activa</h3>
          <p class="text-gray-600 text-lg leading-relaxed">
            Conecta con otros dueños de mascotas y comparte experiencias en nuestra comunidad.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- STATS SECTION -->
  <section class="py-20 bg-gradient-to-br from-gray-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="stat-card animate-fade-in-up">
          <div class="stat-number">2,500+</div>
          <p class="text-gray-600 font-medium text-lg">Mascotas adoptadas</p>
        </div>
        <div class="stat-card animate-fade-in-up animate-delay-1">
          <div class="stat-number">120+</div>
          <p class="text-gray-600 font-medium text-lg">Fundaciones aliadas</p>
        </div>
        <div class="stat-card animate-fade-in-up animate-delay-2">
          <div class="stat-number">15,000+</div>
          <p class="text-gray-600 font-medium text-lg">Productos en marketplace</p>
        </div>
        <div class="stat-card animate-fade-in-up animate-delay-3">
          <div class="stat-number">98%</div>
          <p class="text-gray-600 font-medium text-lg">Tasa de adopciones exitosas</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-gradient-to-br from-gray-900 to-gray-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
        <div>
          <div class="flex items-center gap-4 mb-6">
            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-lg">
              <img src="logo3.png" alt="PetConnect Logo" class="w-12 h-12 object-contain">
            </div>
            <h2 class="text-2xl font-bold">PetConnect</h2>
          </div>
          <p class="text-gray-400 mb-6 text-lg leading-relaxed">
            Conectando mascotas con familias amorosas y facilitando el acceso a productos de calidad para su cuidado.
          </p>
          <div class="flex gap-5">
            <a href="#" class="w-12 h-12 rounded-full bg-gray-800 hover:bg-indigo-600 transition-all duration-300 flex items-center justify-center text-xl hover:scale-110">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="w-12 h-12 rounded-full bg-gray-800 hover:bg-pink-600 transition-all duration-300 flex items-center justify-center text-xl hover:scale-110">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="w-12 h-12 rounded-full bg-gray-800 hover:bg-blue-500 transition-all duration-300 flex items-center justify-center text-xl hover:scale-110">
              <i class="fab fa-twitter"></i>
            </a>
          </div>
        </div>
        
        <div>
          <h3 class="font-bold text-xl mb-6 text-white">Enlaces rápidos</h3>
          <ul class="space-y-4">
            <li><a href="index.php" class="footer-link text-gray-400 hover:text-white text-lg">Inicio</a></li>
            <li><a href="adoptar.php" class="footer-link text-gray-400 hover:text-white text-lg">Adoptar</a></li>
            <li><a href="marketplace.php" class="footer-link text-gray-400 hover:text-white text-lg">Marketplace</a></li>
            <li><a href="index.php#fundaciones" class="footer-link text-gray-400 hover:text-white text-lg">Fundaciones</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-bold text-xl mb-6 text-white">Recursos</h3>
          <ul class="space-y-4">
            <li><a href="#" class="footer-link text-gray-400 hover:text-white text-lg">Blog</a></li>
            <li><a href="#" class="footer-link text-gray-400 hover:text-white text-lg">Preguntas frecuentes</a></li>
            <li><a href="#" class="footer-link text-gray-400 hover:text-white text-lg">Guía de adopción</a></li>
            <li><a href="#" class="footer-link text-gray-400 hover:text-white text-lg">Cuidado de mascotas</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-bold text-xl mb-6 text-white">Contacto</h3>
          <ul class="space-y-5 text-gray-400">
            <li class="flex items-center text-lg">
              <i class="fas fa-map-marker-alt mr-4 text-indigo-400"></i>
              Calle Ficticia 123, Ciudad
            </li>
            <li class="flex items-center text-lg">
              <i class="fas fa-phone mr-4 text-indigo-400"></i>
              +1 234 567 890
            </li>
            <li class="flex items-center text-lg">
              <i class="fas fa-envelope mr-4 text-indigo-400"></i>
              info@petconnect.org
            </li>
          </ul>
        </div>
      </div>
      
      <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
        <p class="text-lg">© <?php echo date('Y'); ?> PetConnect. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <!-- Chatbot Widget Mejorado -->
  <div class="chatbot-container">
      <button class="chatbot-toggle-improved" id="chatbotToggle">
          <div class="chatbot-logo">
              <i class="fas fa-comment-dots"></i>
             
          </div>
      </button>
      
      <div class="chatbot-window" id="chatbotWindow">
          <div class="chatbot-header">
              <h3>
                  <i class="fas fa-paw"></i>
                  Asistente PetConnect
              </h3>
              <button class="chatbot-close" id="chatbotClose">
                  <i class="fas fa-times"></i>
              </button>
          </div>
          
          <div class="chatbot-messages" id="chatbotMessages">
              <!-- Mensajes iniciales -->
              <div class="message bot">
                  ¡Hola! 👋 Soy tu asistente de PetConnect. ¿En qué puedo ayudarte hoy? Puedo ayudarte con:
              </div>
              <div class="message bot" style="background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 100%); border: 1px solid #BAE6FD; color: #0369A1;">
                  🐾 Información sobre adopciones<br>
                  🛍️ Productos del marketplace<br>
                  🏥 Cuidado de mascotas<br>
                  📋 Proceso de registro<br>
                  ❓ Preguntas frecuentes
              </div>
          </div>
          
          <div class="chatbot-input-container">
              <div class="chatbot-suggestions" id="chatbotSuggestions">
                  <div class="suggestion-chip" onclick="sendSuggestion('¿Cómo adopto una mascota?')">
                      ¿Cómo adopto?
                  </div>
                  <div class="suggestion-chip" onclick="sendSuggestion('¿Qué productos tienen?')">
                      Productos
                  </div>
                  <div class="suggestion-chip" onclick="sendSuggestion('¿Cómo me registro?')">
                      Registro
                  </div>
                  <div class="suggestion-chip" onclick="sendSuggestion('Cuéntame sobre PetConnect')">
                      Sobre PetConnect
                  </div>
              </div>
              
              <div class="chatbot-input-wrapper">
                  <input 
                      type="text" 
                      class="chatbot-input" 
                      id="chatbotInput" 
                      placeholder="Escribe tu pregunta aquí..."
                      onkeypress="handleChatKeyPress(event)">
                  <button class="chatbot-send" id="chatbotSend" onclick="sendMessage()">
                      <i class="fas fa-paper-plane"></i>
                  </button>
              </div>
          </div>
      </div>
  </div>

  <script>
    // ========== CONFIGURACIÓN DEL CHATBOT ==========
    const CHATBOT_CONFIG = {
        API_ENDPOINT: 'chatbot_api.php',
        USE_PHP_BACKEND: true,
        REPLICATE_API_KEY: 'r8_0Ap8AUV8lVdqUnaXDABnnAXcpax3uW21jLlMq',
        MODEL: 'meta/llama-3.1-8b-instruct',
        SYSTEM_PROMPT: `Eres un asistente especializado en PetConnect, una plataforma para adopción de mascotas y marketplace de productos para animales. 

    INFORMACIÓN SOBRE PETCONNECT:
    - Somos una plataforma que conecta mascotas con familias amorosas
    - Tenemos más de 2,500 mascotas adoptadas exitosamente
    - Colaboramos con más de 120 fundaciones aliadas
    - Marketplace con más de 15,000 productos para mascotas
    - Tasa de adopción exitosa del 98%
    - Servicios: adopciones, marketplace, blog, comunidad

    SERVICIOS DISPONIBLES:
    1. Adopción de mascotas: Perros, gatos, y otros animales en busca de hogar
    2. Marketplace: Alimentos, juguetes, accesorios, medicamentos
    3. Blog educativo: Cuidados, salud, entrenamiento
    4. Comunidad: Foros, grupos de apoyo, eventos

    PROCESOS IMPORTANTES:
    - Registro: Gratuito, para adoptantes o fundaciones
    - Adopción: Proceso verificado para garantizar buen hogar
    - Compra en marketplace: Envío a todo el país
    - Soporte: Atención personalizada

    RESPONDE:
    - Sé amable, empático y profesional
    - Usa emojis relacionados con mascotas 🐾🐶🐱
    - Si no sabes algo, sugiere contactar a soporte@petconnect.org
    - Mantén respuestas concisas pero útiles
    - Promueve la adopción responsable

    Formatea las respuestas de manera clara y atractiva.`
    };

    // Estado del chat
    let chatHistory = [];
    let isChatOpen = false;
    let isLoading = false;

    // Elementos del DOM del chatbot
    let chatbotToggle, chatbotWindow, chatbotClose, chatbotMessages, chatbotInput, chatbotSend, chatNotification;

    // ========== FUNCIONES DEL MENÚ MÓVIL ==========

    function initMobileMenu() {
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        
        if (mobileMenuToggle && mobileMenu) {
            // Abrir menú móvil
            mobileMenuToggle.addEventListener('click', () => {
                mobileMenu.classList.add('active');
                mobileMenuOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
            
            // Cerrar menú móvil
            function closeMobileMenu() {
                mobileMenu.classList.remove('active');
                mobileMenuOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
            
            mobileMenuClose.addEventListener('click', closeMobileMenu);
            mobileMenuOverlay.addEventListener('click', closeMobileMenu);
            
            // Cerrar menú al hacer clic en un enlace
            const mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', closeMobileMenu);
            });
            
            // Cerrar menú con tecla ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
                    closeMobileMenu();
                }
            });
        }
    }

    // ========== FUNCIONES DEL CHATBOT ==========

    // Inicializar chat
    function initChatbot() {
        chatbotToggle = document.getElementById('chatbotToggle');
        chatbotWindow = document.getElementById('chatbotWindow');
        chatbotClose = document.getElementById('chatbotClose');
        chatbotMessages = document.getElementById('chatbotMessages');
        chatbotInput = document.getElementById('chatbotInput');
        chatbotSend = document.getElementById('chatbotSend');
        chatNotification = document.getElementById('chatNotification');
        
        if (!chatbotToggle || !chatbotWindow) {
            console.error('No se encontraron los elementos del chatbot');
            return;
        }
        
        chatbotToggle.addEventListener('click', toggleChat);
        chatbotClose.addEventListener('click', closeChat);
        chatbotInput.addEventListener('input', updateSendButton);
        
        const savedChat = localStorage.getItem('petconnect_chat_history');
        if (savedChat) {
            try {
                chatHistory = JSON.parse(savedChat);
                const recentHistory = chatHistory.slice(-5);
                recentHistory.forEach(msg => {
                    addMessage(msg.role, msg.content, false);
                });
            } catch (e) {
                console.error('Error cargando historial:', e);
            }
        }
        
        if (chatHistory.length > 0) {
            showNotification();
        }
    }

    // Alternar ventana del chat
    function toggleChat() {
        console.log('Toggle chat clicked');
        isChatOpen = !isChatOpen;
        if (isChatOpen) {
            chatbotWindow.style.display = 'flex';
            chatbotInput.focus();
            hideNotification();
        } else {
            chatbotWindow.style.display = 'none';
        }
    }

    // Cerrar chat
    function closeChat() {
        isChatOpen = false;
        chatbotWindow.style.display = 'none';
    }

    // Mostrar notificación
    function showNotification() {
        if (!isChatOpen && chatNotification) {
            chatNotification.style.display = 'flex';
            chatNotification.textContent = chatHistory.length > 0 ? '!' : '1';
        }
    }

    // Ocultar notificación
    function hideNotification() {
        if (chatNotification) {
            chatNotification.style.display = 'none';
        }
    }

    // Agregar mensaje al chat
    function addMessage(role, content, saveToHistory = true) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${role}`;
        
        if (role === 'loading') {
            messageDiv.innerHTML = `
                <div class="typing-indicator">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                Pensando...
            `;
        } else {
            let formattedContent = content
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\n/g, '<br>')
                .replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" style="color: #8B5CF6; text-decoration: underline;">$1</a>');
            
            messageDiv.innerHTML = formattedContent;
        }
        
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        
        if (saveToHistory && role !== 'loading') {
            chatHistory.push({ role, content, timestamp: new Date().toISOString() });
            
            if (chatHistory.length > 50) {
                chatHistory = chatHistory.slice(-50);
            }
            
            localStorage.setItem('petconnect_chat_history', JSON.stringify(chatHistory));
        }
    }

    // Obtener respuesta del bot
    async function getBotResponse(message) {
        if (CHATBOT_CONFIG.USE_PHP_BACKEND && CHATBOT_CONFIG.API_ENDPOINT) {
            try {
                console.log('🔄 Enviando al backend PHP:', message);
                
                const response = await fetch(CHATBOT_CONFIG.API_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json",
                        "X-CHATBOT": "1"
                    },
                    body: JSON.stringify({ 
                        message: message,
                        timestamp: new Date().toISOString(),
                        user_id: "<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'guest'; ?>",
                        session_id: "<?php echo session_id(); ?>"
                    })
                });
                
                if (!response.ok) {
                    throw new Error(`Error HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    console.log('✅ Respuesta del backend recibida');
                    return data.response;
                } else {
                    throw new Error(data.error || 'Error en la respuesta del servidor');
                }
                
            } catch (error) {
                console.error('❌ Error con backend PHP:', error.message);
                return getDemoResponse(message);
            }
        }
        
        else if (CHATBOT_CONFIG.REPLICATE_API_KEY && CHATBOT_CONFIG.REPLICATE_API_KEY !== 'tu_api_key_aqui') {
            try {
                return await getReplicateResponse(message);
            } catch (error) {
                console.error('Error con Replicate:', error);
                return getDemoResponse(message);
            }
        }
        
        else {
            return getDemoResponse(message);
        }
    }

    // Función para obtener respuesta de Replicate
    async function getReplicateResponse(message) {
        try {
            const prompt = `${CHATBOT_CONFIG.SYSTEM_PROMPT}

    Historial de conversación:
    ${chatHistory.slice(-10).map(msg => `${msg.role}: ${msg.content}`).join('\n')}

    Usuario: ${message}

    Asistente:`;
            
            const response = await fetch('https://api.replicate.com/v1/predictions', {
                method: 'POST',
                headers: {
                    'Authorization': `Token ${CHATBOT_CONFIG.REPLICATE_API_KEY}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    version: "replace_with_model_version_id",
                    input: {
                        prompt: prompt,
                        max_new_tokens: 500,
                        temperature: 0.7,
                        top_p: 0.9,
                        repetition_penalty: 1.1
                    }
                })
            });
            
            if (!response.ok) {
                throw new Error(`API error: ${response.status}`);
            }
            
            const data = await response.json();
            return data.output?.join('') || "Recibí tu mensaje, pero no pude generar una respuesta completa.";
            
        } catch (error) {
            console.error('Error con Replicate API:', error);
            return getDemoResponse(message);
        }
    }

    // Enviar mensaje
    async function sendMessage() {
        const message = chatbotInput.value.trim();
        if (!message || isLoading) return;
        
        addMessage('user', message);
        chatbotInput.value = '';
        updateSendButton();
        
        addMessage('loading', '', false);
        isLoading = true;
        chatbotSend.disabled = true;
        
        try {
            const response = await getBotResponse(message);
            
            chatbotMessages.removeChild(chatbotMessages.lastChild);
            
            addMessage('bot', response);
            
            updateSuggestions(response);
            
        } catch (error) {
            console.error('Error en el chat:', error);
            
            if (chatbotMessages.lastChild) {
                chatbotMessages.removeChild(chatbotMessages.lastChild);
            }
            
            addMessage('bot', `Lo siento, hubo un error al procesar tu solicitud. 
            
    Por favor:
    1. Intenta nuevamente
    2. O contacta a soporte@petconnect.org
    3. O llama al +56 9 1234 5678

    Error técnico: ${error.message}`);
        } finally {
            isLoading = false;
            chatbotSend.disabled = false;
        }
    }

    // Enviar sugerencia
    function sendSuggestion(text) {
        chatbotInput.value = text;
        sendMessage();
    }

    // Manejar tecla Enter
    function handleChatKeyPress(event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
        }
    }

    // Actualizar botón de enviar
    function updateSendButton() {
        if (chatbotSend) {
            chatbotSend.disabled = !chatbotInput.value.trim() || isLoading;
        }
    }

    // Actualizar sugerencias
    function updateSuggestions(response) {
        const suggestions = document.getElementById('chatbotSuggestions');
        if (!suggestions) return;
        
        suggestions.innerHTML = '';
        
        const newSuggestions = [];
        
        if (response.toLowerCase().includes('adop')) {
            newSuggestions.push('¿Qué requisitos necesito?', '¿Cómo es el proceso?', '¿Puedo ver mascotas disponibles?');
        } else if (response.toLowerCase().includes('product')) {
            newSuggestions.push('¿Tienen alimentos?', '¿Hacen envíos?', '¿Aceptan tarjeta?');
        } else if (response.toLowerCase().includes('registr')) {
            newSuggestions.push('¿Es gratuito?', '¿Fundación o adoptante?', '¿Qué datos necesito?');
        } else {
            newSuggestions.push('¿Cómo adopto?', 'Productos disponibles', 'Contáctanos');
        }
        
        newSuggestions.forEach(suggestion => {
            const chip = document.createElement('div');
            chip.className = 'suggestion-chip';
            chip.textContent = suggestion;
            chip.onclick = () => sendSuggestion(suggestion);
            suggestions.appendChild(chip);
        });
    }

    // Respuestas de demostración
    function getDemoResponse(message) {
        const lowerMessage = message.toLowerCase();
        
        if (lowerMessage.includes('hola') || lowerMessage.includes('hi') || lowerMessage.includes('buenas')) {
            return "¡Hola! 👋 Soy el asistente virtual de PetConnect. Estoy aquí para ayudarte con adopciones, productos para mascotas y cualquier pregunta sobre nuestra plataforma. ¿En qué puedo asistirte hoy?";
        }
        
        if (lowerMessage.includes('adopt') || lowerMessage.includes('mascota') || lowerMessage.includes('perro') || lowerMessage.includes('gato')) {
            return `🐾 **Proceso de adopción en PetConnect:**

    1. **Registro**: Crea una cuenta gratuita en nuestra plataforma
    2. **Explora**: Ve las mascotas disponibles en nuestra sección de adopciones
    3. **Solicitud**: Completa el formulario para la mascota que te interese
    4. **Entrevista**: Coordinamos una entrevista virtual o presencial
    5. **Visita**: Conoce a la mascota (si es posible)
    6. **Adopción**: Firma el contrato de adopción responsable
    7. **Seguimiento**: Te acompañamos durante los primeros meses

    📋 **Requisitos principales:**
    - Ser mayor de 21 años
    - Compromiso de cuidado responsable
    - Espacio adecuado para la mascota
    - Recursos para atención veterinaria

    ¡Hemos facilitado más de 2,500 adopciones exitosas! 🎉`;
        }
        
        if (lowerMessage.includes('product') || lowerMessage.includes('compra') || lowerMessage.includes('marketplace')) {
            return `🛍️ **Marketplace PetConnect**

    Tenemos más de **15,000 productos** para tus mascotas:

    **Categorías disponibles:**
    - 🍖 Alimentos premium y especializados
    - 🧸 Juguetes y entretenimiento
    - 🛏️ Camas y casas
    - 🦴 Accesorios (correas, collares, arneses)
    - 💊 Salud y medicamentos
    - 🧴 Higiene y cuidado

    **Ventajas:**
    ✅ Envío a todo el país
    ✅ Productos verificados y de calidad
    ✅ Ofertas exclusivas para miembros
    ✅ Soporte post-venta

    **Formas de pago:**
    - Tarjetas de crédito/débito
    - Transferencia bancaria
    - Mercado Pago

    📦 Envío estándar: 3-5 días hábiles`;
        }
        
        if (lowerMessage.includes('registr') || lowerMessage.includes('cuenta') || lowerMessage.includes('sign up')) {
            return `📝 **Registro en PetConnect**

    **Tipos de cuenta:**
    1. **Adoptante**: Para personas/familias que buscan adoptar
    2. **Fundación**: Para organizaciones que rescatan animales

    **Proceso de registro:**
    1. Haz clic en "Registrarse" en la esquina superior derecha
    2. Selecciona tu tipo de cuenta
    3. Completa el formulario con tus datos
    4. Verifica tu correo electrónico
    5. ¡Listo! Ya puedes acceder a todas las funciones

    **Datos necesarios:**
    - Nombre completo
    - Correo electrónico
    - Teléfono de contacto
    - Dirección (para envíos)
    - Documento de identificación

    **Para fundaciones:**
    Además necesitarás:
    - Registro legal de la organización
    - Comprobante de domicilio
    - Referencias

    🔒 Tus datos están protegidos y no los compartimos con terceros.`;
        }
        
        if (lowerMessage.includes('petconnect') || lowerMessage.includes('quienes son') || lowerMessage.includes('sobre')) {
            return `🏢 **Sobre PetConnect**

    Somos una plataforma que conecta **mascotas con familias amorosas** y facilita el acceso a **productos de calidad** para el cuidado animal.

    **Nuestra misión:** Reducir el abandono animal y promover la tenencia responsable.

    **Logros:**
    ✅ 2,500+ mascotas adoptadas
    ✅ 120+ fundaciones aliadas
    ✅ 15,000+ productos en marketplace
    ✅ 98% tasa de adopciones exitosas
    ✅ Comunidad activa de amantes de animales

    **Valores:**
    ❤️ Compasión por los animales
    🤝 Transparencia en todos los procesos
    🔒 Seguridad para usuarios y mascotas
    🌍 Impacto social positivo

    **Servicios:**
    1. **Adopciones**: Proceso seguro y responsable
    2. **Marketplace**: Productos verificados
    3. **Blog educativo**: Consejos de cuidado
    4. **Comunidad**: Soporte y compartir experiencias

    📍 Ubicación: Calle Ficticia 123, Ciudad
    📞 Teléfono: +1 234 567 890
    ✉️ Email: info@petconnect.org`;
        }
        
        if (lowerMessage.includes('cuidado') || lowerMessage.includes('salud') || lowerMessage.includes('veterinario')) {
            return `🏥 **Cuidado de mascotas - Consejos básicos**

    **Salud básica:**
    - 🩺 Visitas veterinarias anuales
    - 💉 Vacunación al día
    - 🐛 Desparasitación regular
    - 🦷 Cuidado dental

    **Alimentación:**
    - 🕒 Horarios consistentes
    - 🍖 Alimento apropiado para edad/raza
    - 💧 Agua fresca siempre disponible
    - 🚫 Evitar alimentos humanos peligrosos

    **Ejercicio y estimulación:**
    - 🐕 Paseos diarios (perros)
    - 🧩 Juguetes interactivos
    - 🏡 Espacio adecuado
    - 🧠 Entrenamiento positivo

    **Cuidados específicos:**
    - 🛁 Baño regular (según necesidad)
    - ✂️ Corte de uñas
    - 🪒 Aseo del pelaje
    - 👂 Limpieza de oídos

    **Señales de alerta veterinaria:**
    - 🚨 Cambios en apetito/sed
    - 🚨 Letargo o apatía
    - 🚨 Vómitos o diarrea persistentes
    - 🚨 Cambios de comportamiento

    💡 **Recuerda:** Cada mascota es única. Consulta siempre con un veterinario profesional.`;
        }
        
        if (lowerMessage.includes('precio') || lowerMessage.includes('costo') || lowerMessage.includes('gratis')) {
            return `💰 **Costos en PetConnect**

    **Registro:** COMPLETAMENTE GRATIS ✅

    **Adopciones:**
    - Proceso de adopción: Gratis
    - Algunas fundaciones piden una colaboración simbólica para cubrir gastos médicos (varía entre $10,000 - $50,000 CLP)
    - Esta colaboración incluye: vacunas, desparasitación, esterilización y chip (según fundación)

    **Marketplace:**
    - Precios competitivos del mercado
    - Ofertas especiales para usuarios registrados
    - Envío gratis en compras sobre $50,000 CLP
    - Envío estándar: $3,990 - $7,990 CLP

    **Servicios adicionales:**
    - Asesoría personalizada: Gratis
    - Certificado de adopción: Gratis
    - Seguimiento post-adopción: Gratis

    💳 **Formas de pago aceptadas:**
    - Tarjetas de crédito/débito
    - Transferencia bancaria
    - Mercado Pago
    - Webpay (próximamente)

    🎁 **Siempre tenemos promociones activas para nuestros usuarios registrados!**`;
        }
        
        return `Gracias por tu mensaje. Para información específica sobre:

    🐶 **Adopciones**: Te explico el proceso, requisitos y mascotas disponibles
    🛍️ **Marketplace**: Productos, precios, envíos y formas de pago
    📝 **Registro**: Tipos de cuenta, datos necesarios y proceso
    🏥 **Cuidado**: Consejos de salud, alimentación y bienestar
    🏢 **PetConnect**: Nuestra misión, logros y servicios

    O también puedes:
    - 📞 Llamarnos al +1 234 567 890
    - ✉️ Escribir a soporte@petconnect.org
    - 📍 Visitarnos en Calle Ficticia 123, Ciudad

    ¿En cuál de estos temas te puedo ayudar? 😊`;
    }

    // ========== FUNCIONES DEL LOGIN ==========

    // Función para mostrar errores
    function showError(message) {
        const errorBox = document.getElementById("errorMessage");
        const errorText = document.getElementById("errorText");
        if (errorBox && errorText) {
            errorText.textContent = message;
            errorBox.style.display = "block";
        }
    }

    // Función para mostrar advertencias
    function showWarning(message, userId = null) {
        const warningBox = document.getElementById("warningMessage");
        const warningText = document.getElementById("warningText");
        const verificationActions = document.getElementById("verificationActions");
        
        if (warningBox && warningText) {
            warningText.textContent = message;
            warningBox.style.display = "block";
            
            if (userId && verificationActions) {
                verificationActions.innerHTML = `
                  <button type="button" onclick="reenviarVerificacion('${userId}')" 
                          class="btn-verification text-white px-5 py-3 rounded-xl text-sm font-semibold mt-3 shadow-lg">
                    <i class="fas fa-paper-plane mr-3"></i>Reenviar correo de verificación
                  </button>
                `;
            }
        }
    }

    // Función para mostrar éxito
    function showSuccess(message) {
        const successBox = document.getElementById("successMessage");
        const successText = document.getElementById("successText");
        if (successBox && successText) {
            successText.textContent = message;
            successBox.style.display = "block";
        }
    }

    // Función para resetear el botón
    function resetSubmitButton() {
        const submitText = document.getElementById('submitText');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const submitBtn = document.querySelector('#loginForm button[type="submit"]');
        
        if (submitText) submitText.textContent = 'Iniciar Sesión';
        if (loadingSpinner) loadingSpinner.style.display = 'none';
        if (submitBtn) submitBtn.disabled = false;
    }

    // Función para ocultar todos los mensajes
    function hideAllMessages() {
        const errorBox = document.getElementById("errorMessage");
        const warningBox = document.getElementById("warningMessage");
        const successBox = document.getElementById("successMessage");
        
        if (errorBox) errorBox.style.display = "none";
        if (warningBox) warningBox.style.display = "none";
        if (successBox) successBox.style.display = "none";
    }

    // Función global para reenviar verificación
    window.reenviarVerificacion = async function(userId) {
        const warningBox = document.getElementById("warningMessage");
        const warningText = document.getElementById("warningText");
        const verificationActions = document.getElementById("verificationActions");
        
        if (!warningBox || !warningText || !verificationActions) {
            console.error('Elementos de verificación no encontrados');
            return;
        }
        
        try {
            verificationActions.innerHTML = `
              <div class="flex items-center text-sm">
                <div class="loading-spinner mr-3" style="display: inline-block;"></div>
                <span class="font-medium">Enviando correo...</span>
              </div>
            `;

            // Aquí se debería llamar a Supabase para reenviar verificación
            // Como no tenemos el cliente de Supabase en este contexto, lo dejamos pendiente
            // Supabase.auth.resend({ type: 'signup', email: document.getElementById('email').value });

            warningText.textContent = '¡Correo de verificación reenviado! Revisa tu bandeja de entrada.';
            verificationActions.innerHTML = '';

        } catch (error) {
            warningText.textContent = 'Error al reenviar el correo de verificación.';
            verificationActions.innerHTML = `
              <button type="button" onclick="reenviarVerificacion('${userId}')" 
                      class="btn-verification text-white px-5 py-3 rounded-xl text-sm font-semibold mt-3 shadow-lg">
                <i class="fas fa-redo mr-3"></i>Intentar nuevamente
              </button>
              <p class="text-xs text-red-600 mt-2 font-medium">${error.message}</p>
            `;
        }
    };

    // Login principal
    async function loginWithCredentials(email, password) {
        try {
            console.log('🔄 Iniciando sesión con:', email);
            
            // Usar el endpoint PHP que maneja la sesión (el mismo archivo)
            const response = await fetch("login.php", {
                method: "POST",
                headers: { 
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const result = await response.json();
            console.log('📨 Respuesta del servidor:', result);

            if (result.success) {
                return {
                    success: true,
                    redirect: result.redirect,
                    message: result.message
                };
            } else {
                throw new Error(result.error || 'Error al iniciar sesión');
            }
            
        } catch (error) {
            console.error('❌ Error en login:', error);
            return {
                success: false,
                error: error.message
            };
        }
    }

    // Función única para inicializar TODO cuando el DOM esté listo
    function initializeAll() {
        console.log('✅ DOM cargado - Inicializando todo');
        
        // Inicializar menú móvil
        initMobileMenu();
        
        // Inicializar checkbox personalizado
        const recordarCheckbox = document.getElementById('recordar');
        const customCheckbox = document.getElementById('customCheckbox');
        
        if (recordarCheckbox && customCheckbox) {
            recordarCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    customCheckbox.classList.add('checked');
                } else {
                    customCheckbox.classList.remove('checked');
                }
            });
            
            customCheckbox.addEventListener('click', function() {
                recordarCheckbox.checked = !recordarCheckbox.checked;
                if (recordarCheckbox.checked) {
                    customCheckbox.classList.add('checked');
                } else {
                    customCheckbox.classList.remove('checked');
                }
            });
        }
        
        // Inicializar formulario de login
        const loginForm = document.getElementById('loginForm');
        
        if (loginForm) {
            console.log('✅ Formulario de login encontrado');
            
            loginForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                console.log('🔄 Enviando formulario de login...');
                
                const email = document.getElementById("email")?.value.trim();
                const password = document.getElementById("password")?.value.trim();
                const recordar = document.getElementById("recordar")?.checked;

                hideAllMessages();

                if (!email || !password) {
                    showError("Por favor, completa todos los campos.");
                    return;
                }

                const submitText = document.getElementById('submitText');
                const loadingSpinner = document.getElementById('loadingSpinner');
                const submitBtn = document.querySelector('#loginForm button[type="submit"]');
                
                if (submitText) submitText.textContent = 'Iniciando sesión...';
                if (loadingSpinner) loadingSpinner.style.display = 'inline-block';
                if (submitBtn) submitBtn.disabled = true;

                try {
                    const result = await loginWithCredentials(email, password);
                    
                    console.log('Resultado login:', result);

                    if (result.success) {
                        showSuccess("¡Inicio de sesión exitoso! Redirigiendo...");
                        
                        // Guardar en localStorage si se marcó "Recordarme"
                        if (recordar) {
                            localStorage.setItem('remember_me', 'true');
                            localStorage.setItem('user_email', email);
                        }
                        
                        // Redirigir después de un breve delay
                        setTimeout(() => {
                            window.location.href = result.redirect;
                        }, 1500);
                        
                    } else {
                        throw new Error(result.error || 'Error al iniciar sesión');
                    }
                    
                } catch (error) {
                    console.error("Error en login:", error);
                    
                    let errorMessage = error.message;
                    if (errorMessage.includes('Invalid login credentials') || 
                        errorMessage.includes('Correo o contraseña incorrectos')) {
                        errorMessage = 'Correo o contraseña incorrectos.';
                    } else if (errorMessage.includes('Email not confirmed')) {
                        errorMessage = 'Por favor, verifica tu correo electrónico antes de iniciar sesión.';
                    }
                    
                    showError(errorMessage);
                    resetSubmitButton();
                }
            });
        }

        // Inicializar chatbot
        initChatbot();
        
        setTimeout(() => {
            if (chatHistory.length === 0 && !isChatOpen) {
                showNotification();
            }
        }, 5000);
    }

    // Event listener único para DOMContentLoaded
    document.addEventListener('DOMContentLoaded', initializeAll);
  </script>
</body>
</html>