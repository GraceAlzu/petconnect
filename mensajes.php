<?php
// Configuración de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'db_config.php';

$usuarioId = $_SESSION['user_id'] ?? null;
$tipo_usuario = "adoptante";

// Usar la función supabaseRequest para obtener datos
try {
    if ($usuarioId) {
        $result = supabaseRequest('GET', 'usuarios', null, '?id=eq.' . $usuarioId . '&select=tipo_usuario');
        
        if ($result['code'] === 200 && !empty($result['data'])) {
            $tipo_usuario = $result['data'][0]['tipo_usuario'] ?? "adoptante";
        }
    }
} catch (Exception $e) {
    // Si hay error, mantener valor por defecto
    error_log("Error obteniendo tipo de usuario: " . $e->getMessage());
}

$DASHBOARD = ($tipo_usuario === "fundacion")
    ? "dashboard_fundacion.php"
    : "dashboard.php";

// CLAVE ÚNICA - Usar solo esta
$supabase_key_js = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o';
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Mensajes - PetConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
 
    <style>
        :root {
            --primary: #8B5CF6;
            --secondary: #10B981;
            --accent: #F59E0B;
            --light: #F8FAFC;
            --dark: #1E293B;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #f0fdfa 100%);
            min-height: 100vh;
        }
        
        .header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            backdrop-filter: blur(10px);
        }
        
        /* Tarjetas de chat mejoradas */
        .chat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            background-clip: padding-box;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .chat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #8B5CF6, #10B981);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .chat-card:hover::before {
            transform: scaleX(1);
        }
        
        .chat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
            border-color: rgba(139, 92, 246, 0.1);
        }
        
        .chat-card.unread {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(139, 92, 246, 0.05));
            border-color: rgba(139, 92, 246, 0.2);
        }
        
        .chat-card.active {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(16, 185, 129, 0.05));
            border-color: var(--primary);
        }
        
        /* Indicador de no leído */
        .unread-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #EF4444, #F97316);
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        /* Badges de estado */
        .status-badge {
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            backdrop-filter: blur(10px);
        }
        
        .status-pending {
            background: linear-gradient(135deg, rgba(250, 204, 21, 0.15), rgba(250, 204, 21, 0.1));
            color: #92400E;
            border: 1px solid rgba(250, 204, 21, 0.3);
        }
        
        .status-approved {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.1));
            color: #065F46;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .status-rejected {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
            color: #991B1B;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        /* Tabs mejorados */
        .pretty-tab {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 24px;
            font-weight: 600;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1.5px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .pretty-tab.active {
            background: linear-gradient(135deg, #8B5CF6, #6D28D9);
            color: white;
            box-shadow: 0 8px 24px rgba(139, 92, 246, 0.25);
            transform: translateY(-1px);
        }
        
        .pretty-tab .tab-icon {
            font-size: 18px;
            transition: transform 0.3s ease;
        }
        
        .pretty-tab:hover .tab-icon {
            transform: scale(1.1);
        }
        
        .count-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 3px 10px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 700;
            min-width: 24px;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        
        .pretty-tab:not(.active) .count-badge {
            background: linear-gradient(135deg, #8B5CF6, #10B981);
            color: white;
        }
        
        /* ESTADÍSTICAS COMPACTAS - REVISADO */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .stats-item {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 92, 246, 0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }
        
        .stats-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-color: rgba(139, 92, 246, 0.2);
        }
        
        .stats-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #8B5CF6, #10B981);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stats-item:hover::before {
            opacity: 1;
        }
        
        .stats-number {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 6px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }
        
        .stats-label {
            font-size: 0.85rem;
            color: #6b7280;
            font-weight: 500;
        }
        
        /* Botones */
        .btn-primary {
            background: linear-gradient(135deg, #8B5CF6, #6D28D9);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.25);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1.5px solid rgba(139, 92, 246, 0.2);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
        }
        
        .btn-secondary:hover {
            background: rgba(139, 92, 246, 0.1);
            transform: translateY(-1px);
        }
        
        /* Modal mejorado */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
        
        /* Estados vacíos */
        .empty-state {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            border: 2px dashed rgba(139, 92, 246, 0.3);
            transition: all 0.3s ease;
        }
        
        .empty-state:hover {
            border-color: rgba(139, 92, 246, 0.5);
            transform: translateY(-3px);
        }
        
        .empty-state i {
            font-size: 48px;
            background: linear-gradient(135deg, #8B5CF6, #10B981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
        }
        
        /* Nav link */
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
            font-weight: 500;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        /* Animaciones */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        .slide-in-right {
            animation: slideInRight 0.3s ease-out;
        }
        
        @keyframes slideInRight {
            from { 
                opacity: 0; 
                transform: translateX(20px); 
            }
            to { 
                opacity: 1; 
                transform: translateX(0); 
            }
        }
        
        /* Scrollbar personalizado */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #8B5CF6, #10B981);
            border-radius: 8px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #7C3AED, #0D9488);
        }
        
        /* Skeleton loading */
        .skeleton {
            background: linear-gradient(90deg, 
                rgba(0, 0, 0, 0.06) 25%, 
                rgba(0, 0, 0, 0.15) 50%, 
                rgba(0, 0, 0, 0.06) 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 6px;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Chat preview */
        .message-preview {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
            font-size: 0.9rem;
        }
        
        /* Time badge */
        .time-badge {
            background: rgba(139, 92, 246, 0.1);
            color: var(--primary);
            padding: 3px 10px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }
        
        /* Text area mejorado */
        .textarea-fancy {
            background: rgba(255, 255, 255, 0.9);
            border: 1.5px solid rgba(139, 92, 246, 0.1);
            border-radius: 12px;
            padding: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            transition: all 0.3s ease;
            resize: vertical;
        }
        
        .textarea-fancy:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }
        
        /* Select mejorado */
        .select-fancy {
            background: rgba(255, 255, 255, 0.9);
            border: 1.5px solid rgba(139, 92, 246, 0.1);
            border-radius: 12px;
            padding: 10px 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            transition: all 0.3s ease;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%238B5CF6'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 14px;
        }
        
        .select-fancy:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }
        
        /* Responsive para estadísticas */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            
            .stats-item {
                padding: 16px 12px;
            }
            
            .stats-number {
                font-size: 1.8rem;
            }
            
            .stats-label {
                font-size: 0.8rem;
            }
            
            .pretty-tab {
                padding: 12px 20px;
                font-size: 0.9rem;
            }
            
            .chat-card {
                padding: 16px;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Modal para motivo completo */
        .motivo-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }
        
        .motivo-content {
            background: white;
            border-radius: 20px;
            max-width: 600px;
            width: 100%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
    </style>
</head>

<body class="min-h-screen">

<!-- HEADER ORIGINAL (TAMAÑO COMPLETO) -->
<header class="header-gradient shadow-lg sticky top-0 z-50 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative">

      <!-- LOGO -->
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-white/30 flex items-center justify-center backdrop-blur-md">
          <img src="logo3.png" alt="Logo" class="w-10 h-10">
        </div>
        <h1 class="text-2xl font-extrabold text-white drop-shadow-sm">PetConnect</h1>
      </div>

      <!-- NAV DESKTOP (centrada) -->
      <nav class="hidden md:flex gap-10 items-center absolute left-1/2 transform -translate-x-1/2">
        <a href="dashboard.php" class="nav-link text-white/90 hover:text-white transition font-medium">Inicio</a>
        <a href="dashboard.php#mascotas" class="nav-link text-white/90 hover:text-white transition font-medium">Adoptar</a>
        <a href="marketplace.php" class="nav-link text-white/90 hover:text-white transition font-medium">Marketplace</a>

      </nav>

      <!-- MENÚ DERECHA (desktop) -->
      <div class="hidden md:flex items-center gap-4">
        <a href="mensajes.php" class="relative flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 text-white shadow-sm border border-white/30 transition-all">
          <i class="fas fa-comments"></i> Mis Mensajes
          <span id="unreadBadge" class="notification-badge hidden">0</span>
        </a>

        <!-- PERFIL -->
        <div class="relative">
          <button id="perfilBtn" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white shadow-sm border border-white/20 transition-all">
            <i class="fas fa-user"></i> Perfil
            <i class="fas fa-chevron-down text-xs"></i>
          </button>

          <div id="perfilMenu" class="absolute right-0 mt-12 w-52 bg-white rounded-xl shadow-2xl p-2 hidden animate-fade z-50">
            <a href="perfil.php" class="px-3 py-2 rounded-lg text-gray-700 hover:bg-purple-50 flex items-center gap-2">
              <i class="fas fa-user-circle"></i> Ver Perfil
            </a>
            <button id="logoutBtn" class="px-3 py-2 rounded-lg text-red-500 hover:bg-red-50 flex items-center gap-2 border-t border-gray-100 mt-1 pt-2">
              <i class="fas fa-sign-out-alt"></i> Cerrar sesión
            </button>
          </div>
        </div>
      </div>

      <!-- BOTÓN MENU MOBILE -->
      <button id="mobileMenuBtn" class="md:hidden text-white">
        <i class="fas fa-bars text-2xl"></i>
      </button>
    </div>

    <!-- MENU MOBILE DESPLEGABLE -->
    <nav id="mobileMenu" class="md:hidden hidden flex flex-col bg-white/10 backdrop-blur-xl border-t border-white/20 py-4 px-6 space-y-4 animate-slide-down">
      <a href="dashboard.php" class="text-white font-medium">Inicio</a>
      <a href="dashboard.php#mascotas" class="text-white font-medium">Adoptar</a>
      <a href="marketplace.php" class="text-white font-medium">Marketplace</a>
  
      <a href="mensajes.php" class="text-white font-medium">Mis Mensajes</a>
      <a href="perfil.php" class="text-white font-medium">Perfil</a>
      <button id="logoutBtnMobile" class="text-red-300 font-medium text-left">Cerrar sesión</button>
    </nav>
  </header>

<!-- CONTENEDOR PRINCIPAL COMPACTO -->
<div class="max-w-6xl mx-auto mt-8 px-4 pb-16">
    <!-- ENCABEZADO COMPACTO -->
    <div class="text-center mb-8 fade-in">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent mb-3">
            Mis Conversaciones
        </h1>
        <p class="text-gray-600 max-w-2xl mx-auto text-sm leading-relaxed">
            Gestiona todas tus conversaciones y solicitudes de adopción
        </p>
    </div>

    <!-- ESTADÍSTICAS COMPACTAS EN LÍNEA -->
    <div class="stats-grid mb-6">
        <div class="stats-item">
            <div class="stats-number" id="totalMensajes">0</div>
            <div class="stats-label">Total de mensajes</div>
        </div>
        <div class="stats-item">
            <div class="stats-number" id="conversacionesActivas">0</div>
            <div class="stats-label">Conversaciones activas</div>
        </div>
        <div class="stats-item">
            <div class="stats-number" id="sinLeer">0</div>
            <div class="stats-label">Mensajes sin leer</div>
        </div>
        <div class="stats-item">
            <div class="stats-number" id="solicitudesPendientes">0</div>
            <div class="stats-label">Solicitudes pendientes</div>
        </div>
    </div>

    <!-- TABS COMPACTOS -->
    <div class="flex gap-3 mb-6 justify-center">
        <button class="pretty-tab active" data-tab="solicitudes">
            <i class="fas fa-file-alt tab-icon"></i>
            <span>Solicitudes</span>
            <span class="count-badge" id="countSolicitudes">0</span>
        </button>

        <button class="pretty-tab" data-tab="adopciones">
            <i class="fas fa-paw tab-icon"></i>
            <span>Adopciones</span>
            <span class="count-badge" id="countAdopciones">0</span>
        </button>
    </div>

    <!-- CONTENIDO DE TABS -->
    <div class="fade-in">
        <!-- SOLICITUDES -->
        <div id="tab-solicitudes" class="tab-section">
            <div id="solicitudesLoading" class="space-y-3">
                <!-- Skeleton loaders -->
                <div class="chat-card">
                    <div class="flex gap-4">
                        <div class="w-14 h-14 rounded-xl skeleton"></div>
                        <div class="flex-1 space-y-2">
                            <div class="h-5 skeleton w-1/3"></div>
                            <div class="h-3 skeleton w-2/3"></div>
                            <div class="h-3 skeleton w-1/2"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid gap-4" id="listaSolicitudes" style="display: none;">
                <!-- Solicitudes cargadas dinámicamente -->
            </div>
        </div>

        <!-- ADOPCIONES -->
        <div id="tab-adopciones" class="tab-section hidden">
            <div id="adopcionesLoading" class="space-y-3">
                <!-- Skeleton loaders -->
                <div class="chat-card">
                    <div class="flex gap-4">
                        <div class="w-14 h-14 rounded-xl skeleton"></div>
                        <div class="flex-1 space-y-2">
                            <div class="h-5 skeleton w-1/3"></div>
                            <div class="h-3 skeleton w-2/3"></div>
                            <div class="h-3 skeleton w-1/2"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid gap-4" id="listaAdopciones" style="display: none;">
                <!-- Conversaciones de adopción cargadas dinámicamente -->
            </div>
        </div>
    </div>

    <!-- ESTADOS VACÍOS COMPACTOS -->
    <div id="emptyStateSolicitudes" class="empty-state hidden mt-6">
        <i class="fas fa-file-alt"></i>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No hay solicitudes pendientes</h3>
        <p class="text-gray-600 mb-6 max-w-md mx-auto text-sm">
            Cuando los usuarios envíen solicitudes de adopción para tus mascotas, aparecerán aquí para que puedas responderlas.
        </p>
        <a href="dashboard_fundacion.php" class="btn-primary">
            <i class="fas fa-home"></i>
            Volver al Dashboard
        </a>
    </div>

    <div id="emptyStateAdopciones" class="empty-state hidden mt-6">
        <i class="fas fa-comments"></i>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Aún no tienes conversaciones</h3>
        <p class="text-gray-600 mb-6 max-w-md mx-auto text-sm">
            Cuando te contactes con fundaciones sobre adopciones o respondan a tus solicitudes, tus conversaciones aparecerán aquí.
        </p>
        <a href="dashboard_fundacion.php#mascotas" class="btn-primary">
            <i class="fas fa-paw"></i>
            Explorar mascotas
        </a>
    </div>
</div>

<!-- MODAL PARA RESPONDER SOLICITUD -->
<div id="responderModal" class="modal-overlay hidden">
    <div class="modal-content">
        <div class="p-6">
            <!-- Encabezado -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Responder Solicitud</h3>
                    <p class="text-gray-600 mt-1 text-sm">Responde al solicitante y actualiza el estado</p>
                </div>
                <button onclick="cerrarModal()" class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-lg text-gray-500"></i>
                </button>
            </div>
            
            <!-- Contenido dinámico -->
            <div id="modalContent"></div>
            
            <!-- Botones -->
            <div class="flex gap-3 pt-6 border-t border-gray-100">
                <button onclick="cerrarModal()" class="btn-secondary flex-1">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
                <button onclick="enviarRespuesta()" class="btn-primary flex-1">
                    <i class="fas fa-paper-plane"></i>
                    Enviar Respuesta
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PARA CHAT -->
<div id="chatModal" class="modal-overlay hidden">
    <div class="modal-content" style="max-width: 700px;">
        <div class="p-0 h-[500px] flex flex-col">
            <!-- Encabezado del chat -->
            <div class="p-5 border-b border-gray-100">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <img id="chatAvatar" src="" alt="" class="w-10 h-10 rounded-xl object-cover shadow-md">
                            <div id="chatOnlineStatus" class="w-2 h-2 rounded-full bg-green-500 border-2 border-white absolute bottom-0 right-0"></div>
                        </div>
                        <div>
                            <h3 id="chatTitle" class="font-bold text-gray-800"></h3>
                            <p id="chatSubtitle" class="text-xs text-gray-600"></p>
                        </div>
                    </div>
                    <button onclick="cerrarChatModal()" class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
                        <i class="fas fa-times text-lg text-gray-500"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mensajes -->
            <div id="chatMessagesContainer" class="flex-1 overflow-y-auto p-4 space-y-3">
                <div class="text-center py-6">
                    <div class="loader mx-auto mb-3"></div>
                    <p class="text-gray-600 text-sm">Cargando mensajes...</p>
                </div>
            </div>
            
            <!-- Input de mensaje -->
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                <form id="chatForm" onsubmit="enviarMensajeChat(event)" class="flex gap-2">
                    <input type="text" 
                           id="chatInput" 
                           placeholder="Escribe tu mensaje..." 
                           class="flex-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm"
                           autocomplete="off">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Enviar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PARA MOTIVO COMPLETO -->
<div id="motivoModal" class="motivo-modal hidden">
    <div class="motivo-content">
        <div class="p-6">
            <!-- Encabezado -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Motivo de la solicitud</h3>
                    <p class="text-gray-600 mt-1 text-sm">Texto completo enviado por el solicitante</p>
                </div>
                <button onclick="cerrarMotivoModal()" class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-lg text-gray-500"></i>
                </button>
            </div>
            
            <!-- Contenido del motivo -->
            <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                <p id="motivoCompletoTexto" class="text-gray-800 whitespace-pre-wrap leading-relaxed"></p>
            </div>
            
            <!-- Fecha -->
            <div class="mt-4 text-right">
                <p class="text-sm text-gray-500" id="motivoFecha"></p>
            </div>
            
            <!-- Botón cerrar -->
            <div class="flex gap-3 pt-6 border-t border-gray-100">
                <button onclick="cerrarMotivoModal()" class="btn-primary flex-1">
                    <i class="fas fa-check"></i>
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const mobileBtn = document.getElementById("mobileMenuBtn");
const mobileMenu = document.getElementById("mobileMenu");

mobileBtn.addEventListener("click", () => {
    if (mobileMenu.classList.contains("hidden")) {
        // Mostrar menú
        mobileMenu.classList.remove("hidden");
        mobileMenu.classList.remove("animate-slide-down");
        void mobileMenu.offsetWidth;
        mobileMenu.classList.add("animate-slide-down");
    } else {
        // Ocultar menú
        mobileMenu.classList.add("hidden");
    }
});

/****************************************
 * CONFIGURACIÓN
 ****************************************/
const SUPABASE_URL = "https://nzivxplcmbswmdcvtxha.supabase.co";
const SUPABASE_ANON_KEY = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o";
const supabaseClient = supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
const usuarioId = "<?= $usuarioId ?>";

// Variables globales
let mensajesAdopciones = [];
let solicitudesPendientes = [];
let conversacionActual = null;
let chatSubscription = null;

/****************************************
 * FUNCIONES PARA VER MOTIVO COMPLETO
 ****************************************/
function verMotivoCompleto(solicitudId, motivo) {
    // Encontrar la solicitud completa para obtener la fecha
    const solicitud = solicitudesPendientes.find(s => s.id === solicitudId);
    
    // Establecer el texto del motivo
    document.getElementById('motivoCompletoTexto').textContent = motivo || 'No especificado';
    
    // Establecer la fecha si está disponible
    const fechaElemento = document.getElementById('motivoFecha');
    if (solicitud && solicitud.fecha_solicitud) {
        const fecha = new Date(solicitud.fecha_solicitud);
        fechaElemento.textContent = `Solicitado el: ${fecha.toLocaleDateString('es-CL', { 
            day: '2-digit', 
            month: '2-digit', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        })}`;
    } else {
        fechaElemento.textContent = 'Fecha no disponible';
    }
    
    // Mostrar el modal
    document.getElementById('motivoModal').classList.remove('hidden');
}

function cerrarMotivoModal() {
    document.getElementById('motivoModal').classList.add('hidden');
}

/****************************************
 * FUNCIONES DE CHATS - MEJORADA
 ****************************************/
async function obtenerOCrearChat(user1, user2, mascotaId) {
    try {
        console.log('🔍 Buscando o creando chat entre:', user1, 'y', user2, 'para mascota:', mascotaId);
        
        // PRIMERO: Buscar si ya existe un chat para esta mascota entre estos usuarios
        const { data: existingChats, error: searchError } = await supabaseClient
            .from("chats")
            .select("*")
            .or(`and(user1.eq.${user1},user2.eq.${user2},adoption_id.eq.${mascotaId}),and(user1.eq.${user2},user2.eq.${user1},adoption_id.eq.${mascotaId})`)
            .limit(1);

        if (searchError) {
            console.error('❌ Error buscando chat:', searchError);
            return null;
        }

        if (existingChats && existingChats.length > 0) {
            console.log('✅ Chat existente encontrado:', existingChats[0]);
            return existingChats[0].id;
        }

        // SEGUNDO: Si no existe, crear nuevo chat
        console.log('➕ Creando nuevo chat...');
        const { data: nuevoChat, error: insertError } = await supabaseClient
            .from("chats")
            .insert({
                user1: user1,
                user2: user2,
                adoption_id: mascotaId,
                created_at: new Date().toISOString()
            })
            .select()
            .single();

        if (insertError) {
            console.error("❌ Error creando chat:", insertError);
            return null;
        }

        console.log('✅ Chat creado exitosamente:', nuevoChat);
        return nuevoChat.id;

    } catch (e) {
        console.error("❌ Error en obtenerOCrearChat:", e);
        return null;
    }
}

/****************************************
 * CARGAR TODOS LOS MENSAJES
 ****************************************/
async function cargarMensajes() {
    try {
        console.log('🔄 Cargando mensajes para usuario:', usuarioId);

        // Obtener información del usuario
        const { data: usuarioData } = await supabaseClient
            .from('usuarios')
            .select('tipo_usuario, nombre, nombre_organizacion')
            .eq('id', usuarioId)
            .single();

        const esFundacion = usuarioData?.tipo_usuario === 'fundacion';

        // Cargar solicitudes si es fundación
        if (esFundacion) {
            await cargarSolicitudes();
        }

        // Cargar conversaciones de adopción
        await cargarConversacionesAdopcion();

        actualizarContadores();
        actualizarEstadisticas();

    } catch (error) {
        console.error("Error inesperado en cargarMensajes:", error);
    }
}

/****************************************
 * CARGAR SOLICITUDES (PARA FUNDACIONES) - MEJORADA
 ****************************************/
async function cargarSolicitudes() {
    // 1. Cargar mascotas publicadas por la fundación
    const { data: mascotasFundacion, error: mascotasError } = await supabaseClient
        .from("mascotas")
        .select("id, nombre, especie, imagen_url, raza")
        .eq("usuario_id", usuarioId);

    if (mascotasError) {
        console.error("❌ Error cargando mascotas:", mascotasError);
        return;
    }

    if (!mascotasFundacion || mascotasFundacion.length === 0) {
        console.warn("⚠️ No tienes mascotas registradas.");
        solicitudesPendientes = [];
        actualizarListaSolicitudes();
        return;
    }

    const mascotaIds = mascotasFundacion.map(m => m.id);

    // 2. Cargar solicitudes asociadas a esas mascotas
    const { data: solicitudes, error } = await supabaseClient
        .from('solicitudes_adopcion')
        .select(`
            *,
            solicitante:usuario_id (
                id,
                nombre,
                apellido,
                telefono,
                comuna,
                email
            ),
            mascota:mascota_id (
                id,
                nombre,
                especie,
                imagen_url,
                raza
            )
        `)
        .in('mascota_id', mascotaIds)
        .order('creado_en', { ascending: false });

    if (error) {
        console.error("❌ Error obteniendo solicitudes:", error);
        return;
    }

    // 3. Enriquecer solicitudes
    solicitudesPendientes = (solicitudes || []).map(s => ({
        ...s,
        fecha_solicitud: s.creado_en,
        solicitante_id: s.usuario_id // Asegurar que tenemos este campo
    }));

    console.log("✅ Solicitudes procesadas:", solicitudesPendientes);

    actualizarListaSolicitudes();
}

/****************************************
 * CARGAR CONVERSACIONES DE ADOPCIÓN - CORREGIDO
 ****************************************/
async function cargarConversacionesAdopcion() {
    try {
        // 1. Primero obtener todos los chats donde el usuario está involucrado
        const { data: chats, error: chatsError } = await supabaseClient
            .from('chats')
            .select('*')
            .or(`user1.eq.${usuarioId},user2.eq.${usuarioId}`);

        if (chatsError) {
            console.error('❌ Error obteniendo chats:', chatsError);
            return;
        }

        if (!chats || chats.length === 0) {
            mensajesAdopciones = [];
            actualizarListaAdopciones();
            return;
        }

        // 2. Para cada chat, obtener información completa
        const conversacionesEnriquecidas = [];

        for (const chat of chats) {
            // Determinar quién es el otro usuario
            const otroUsuarioId = chat.user1 === usuarioId ? chat.user2 : chat.user1;
            
            // Obtener información del otro usuario
            const { data: otroUsuarioData } = await supabaseClient
                .from('usuarios')
                .select('nombre, nombre_organizacion')
                .eq('id', otroUsuarioId)
                .single();

            // Obtener información de la mascota
            const { data: mascotaData } = await supabaseClient
                .from('mascotas')
                .select('nombre, imagen_url, especie')
                .eq('id', chat.adoption_id)
                .single();

            // Obtener los mensajes de ESTE chat específico
            const { data: mensajesChat } = await supabaseClient
                .from('mensajes')
                .select('*')
                .eq('chat_id', chat.id)
                .order('creado_en', { ascending: false });

            if (mensajesChat && mensajesChat.length > 0) {
                const ultimoMensaje = mensajesChat[0];
                
                conversacionesEnriquecidas.push({
                    id: chat.id,
                    chat_id: chat.id,
                    mascota_id: chat.adoption_id,
                    otro_usuario_id: otroUsuarioId,
                    mascota: mascotaData || { nombre: 'Mascota no disponible' },
                    otro_usuario: otroUsuarioData || { nombre: 'Usuario' },
                    ultimo_mensaje: ultimoMensaje.contenido,
                    ultima_fecha: ultimoMensaje.creado_en,
                    leido: ultimoMensaje.destinatario_id === usuarioId ? !ultimoMensaje.leido : true,
                    mensajes: mensajesChat,
                    unread_count: mensajesChat.filter(m => 
                        m.destinatario_id === usuarioId && !m.leido
                    ).length
                });
            }
        }

        // Ordenar por fecha del último mensaje
        mensajesAdopciones = conversacionesEnriquecidas.sort((a, b) => 
            new Date(b.ultima_fecha) - new Date(a.ultima_fecha)
        );

        actualizarListaAdopciones();

    } catch (error) {
        console.error('❌ Error cargando conversaciones de adopción:', error);
        mensajesAdopciones = [];
        actualizarListaAdopciones();
    }
}

/****************************************
 * ACTUALIZAR LISTA DE SOLICITUDES - MODIFICADO PARA MOSTRAR MOTIVO CLICKEABLE
 ****************************************/
function actualizarListaSolicitudes() {
    const listaSolicitudes = document.getElementById("listaSolicitudes");
    const loadingSolicitudes = document.getElementById("solicitudesLoading");
    const emptyState = document.getElementById("emptyStateSolicitudes");

    loadingSolicitudes.style.display = 'none';
    listaSolicitudes.style.display = 'grid';

    if (!solicitudesPendientes || solicitudesPendientes.length === 0) {
        listaSolicitudes.innerHTML = '';
        emptyState.classList.remove('hidden');
        return;
    }

    emptyState.classList.add('hidden');
    
    listaSolicitudes.innerHTML = solicitudesPendientes.map(solicitud => {
        const tiempo = formatearTiempo(solicitud.fecha_solicitud || solicitud.creado_en);
        const status = solicitud.estado || 'pendiente';
        let statusClass = '';
        
        switch(status) {
            case 'pendiente':
                statusClass = 'status-pending';
                break;
            case 'aprobada':
                statusClass = 'status-approved';
                break;
            case 'rechazada':
                statusClass = 'status-rejected';
                break;
            default:
                statusClass = 'status-pending';
        }
        
        // Escapar el mensaje para que no rompa el HTML
        const mensajeSeguro = solicitud.mensaje ? 
            solicitud.mensaje.replace(/'/g, "\\'").replace(/"/g, '&quot;').replace(/\n/g, ' ') : 
            'No especificado';
        
        // Mostrar solo 100 caracteres y hacerlo clickeable
        const mensajePreview = solicitud.mensaje ? 
            (solicitud.mensaje.length > 100 ? solicitud.mensaje.substring(0, 100) + '...' : solicitud.mensaje) : 
            'No especificado';
        
        return `
            <div class="chat-card slide-in-right" onclick="mostrarModalResponder('${solicitud.id}')">
                <div class="flex gap-5 items-start">
                    <!-- Imagen de la mascota -->
                    <div class="relative flex-shrink-0">
                        <img src="${solicitud.mascota?.imagen_url || 'https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'}"
                             class="w-20 h-20 rounded-2xl object-cover shadow-lg"
                             onerror="this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'">
                        <div class="absolute -top-2 -right-2">
                            <span class="${statusClass} status-badge">
                                <i class="fas ${status === 'pendiente' ? 'fa-clock' : status === 'aprobada' ? 'fa-check-circle' : 'fa-times-circle'}"></i>
                                ${status.charAt(0).toUpperCase() + status.slice(1)}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Información -->
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-gray-800 text-xl mb-1">
                                    ${solicitud.mascota?.nombre || "Mascota sin nombre"}
                                </h4>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-user mr-1"></i>
                                    ${solicitud.solicitante?.nombre || 'N/A'} ${solicitud.solicitante?.apellido || ''}
                                </p>
                            </div>
                            <span class="time-badge">${tiempo}</span>
                        </div>
                        
                        <!-- Detalles -->
                        <div class="mb-4">
                            <p class="text-gray-700 mb-2 leading-relaxed">
                                <strong class="text-gray-800">Motivo:</strong> 
                                <span class="cursor-pointer text-blue-600 hover:text-blue-800 hover:underline" 
                                      onclick="event.stopPropagation(); verMotivoCompleto('${solicitud.id}', '${mensajeSeguro}')">
                                    ${mensajePreview}
                                </span>
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium border border-blue-100">
                                    <i class="fas fa-home mr-1"></i>
                                    ${solicitud.solicitante?.comuna || 'Sin ubicación'}
                                </span>
                                <span class="px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium border border-green-100">
                                    <i class="fas fa-phone mr-1"></i>
                                    ${solicitud.solicitante?.telefono || 'Sin teléfono'}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Botones de acción -->
                        <div class="flex gap-3">
                            <button onclick="event.stopPropagation(); mostrarModalResponder('${solicitud.id}')" 
                                    class="btn-primary">
                                <i class="fas fa-reply mr-2"></i>
                                ${status === 'pendiente' ? 'Responder' : 'Ver respuesta'}
                            </button>
                            <button onclick="event.stopPropagation(); verDetallesSolicitud('${solicitud.id}')" 
                                    class="btn-secondary">
                                <i class="fas fa-eye mr-2"></i>
                                Detalles
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join("");
}

/****************************************
 * ACTUALIZAR LISTA DE ADOPCIONES
 ****************************************/
function actualizarListaAdopciones() {
    const listaAdop = document.getElementById("listaAdopciones");
    const loadingAdop = document.getElementById("adopcionesLoading");
    const emptyStateAdop = document.getElementById("emptyStateAdopciones");

    loadingAdop.style.display = 'none';
    listaAdop.style.display = 'grid';

    if (!mensajesAdopciones || mensajesAdopciones.length === 0) {
        listaAdop.innerHTML = '';
        emptyStateAdop.classList.remove('hidden');
        return;
    }

    emptyStateAdop.classList.add('hidden');
    
    listaAdop.innerHTML = mensajesAdopciones.map(conversacion => {
        const tiempo = formatearTiempo(conversacion.ultima_fecha);
        const unread = conversacion.unread_count > 0;
        
        const nombreOtroUsuario = conversacion.otro_usuario?.nombre_organizacion || 
                                 conversacion.otro_usuario?.nombre || 
                                 'Usuario';
        
        return `
            <div class="chat-card ${unread ? 'unread' : ''} slide-in-right" 
                 onclick="abrirChatAdopcion('${conversacion.chat_id}')">
                <div class="flex gap-5 items-start">
                    <!-- Imagen de la mascota -->
                    <div class="relative flex-shrink-0">
                        <img src="${conversacion.mascota?.imagen_url || 'https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'}"
                             class="w-20 h-20 rounded-2xl object-cover shadow-lg"
                             onerror="this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'">
                        ${unread ? `<div class="absolute -top-2 -right-2 flex items-center justify-center w-6 h-6 bg-red-500 text-white text-xs font-bold rounded-full">${conversacion.unread_count}</div>` : ''}
                    </div>
                    
                    <!-- Información -->
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-gray-800 text-xl mb-1">
                                    ${conversacion.mascota?.nombre || "Mascota sin nombre"}
                                </h4>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-user mr-1"></i>
                                    ${nombreOtroUsuario}
                                </p>
                            </div>
                            <span class="time-badge">${tiempo}</span>
                        </div>
                        
                        <!-- Último mensaje -->
                        <div class="mb-3">
                            <p class="text-gray-700 message-preview ${unread ? 'font-semibold text-purple-700' : ''}">
                                ${conversacion.ultimo_mensaje}
                            </p>
                        </div>
                        
                        <!-- Indicadores -->
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">
                                <i class="fas fa-paw mr-1"></i>
                                ${conversacion.mascota?.especie || 'Mascota'}
                            </span>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-500">
                                    ${conversacion.mensajes.length} mensaje${conversacion.mensajes.length !== 1 ? 's' : ''}
                                </span>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join("");
}

/****************************************
 * MODAL PARA RESPONDER SOLICITUDES - CORREGIDO
 ****************************************/
let solicitudActual = null;

async function mostrarModalResponder(solicitudId) {
    const solicitud = solicitudesPendientes.find(s => s.id === solicitudId);
    if (!solicitud) return;
    
    solicitudActual = solicitud;
    
    console.log('📋 Solicitud seleccionada:', solicitud);
    console.log('   - ID:', solicitud.id);
    console.log('   - Usuario ID (solicitante):', solicitud.usuario_id);
    console.log('   - Mascota ID:', solicitud.mascota_id);
    console.log('   - Estado:', solicitud.estado);
    
    const modalContent = document.getElementById('modalContent');
    
    // Obtener historial de mensajes si existe
    let historialMensajes = [];
    try {
        const { data: mensajes } = await supabaseClient
            .from('mensajes')
            .select('*')
            .eq('chat_id', solicitud.chat_id)
            .order('creado_en', { ascending: true });

        historialMensajes = mensajes || [];
    } catch (error) {
        console.warn('Error obteniendo historial de mensajes:', error);
    }
    
    modalContent.innerHTML = `
        <div class="space-y-6">
            <!-- Información de la mascota -->
            <div class="bg-gradient-to-r from-purple-50 to-blue-50 p-5 rounded-2xl border border-purple-100">
                <h4 class="font-semibold text-gray-800 mb-3">Solicitud de adopción para:</h4>
                <div class="flex items-center gap-4">
                    <img src="${solicitud.mascota?.imagen_url || 'https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80'}"
                         class="w-16 h-16 rounded-xl object-cover shadow-md">
                    <div>
                        <p class="font-bold text-lg text-gray-800">${solicitud.mascota?.nombre || "Mascota sin nombre"}</p>
                        <p class="text-sm text-gray-600">${solicitud.mascota?.raza || ''} • ${solicitud.mascota?.especie || ''}</p>
                        <p class="text-sm text-gray-600">Solicitante: ${solicitud.solicitante?.nombre || ''} ${solicitud.solicitante?.apellido || ''}</p>
                    </div>
                </div>
            </div>
            
            <!-- Historial de mensajes si existe -->
            ${historialMensajes.length > 0 ? `
                <div>
                    <h4 class="font-semibold text-gray-800 mb-3">Historial de conversación:</h4>
                    <div class="space-y-3 max-h-60 overflow-y-auto pr-2">
                        ${historialMensajes.map(mensaje => `
                            <div class="${mensaje.remitente_id === usuarioId ? 'bg-blue-50' : 'bg-gray-50'} p-3 rounded-xl">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm font-medium ${mensaje.remitente_id === usuarioId ? 'text-blue-700' : 'text-gray-700'}">
                                        ${mensaje.remitente_id === usuarioId ? 'Tú' : solicitud.solicitante?.nombre || 'Solicitante'}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        ${new Date(mensaje.creado_en).toLocaleString('es-CL', { 
                                            hour: '2-digit', 
                                            minute: '2-digit',
                                            day: '2-digit',
                                            month: '2-digit'
                                        })}
                                    </span>
                                </div>
                                <p class="text-gray-700">${mensaje.contenido}</p>
                            </div>
                        `).join('')}
                    </div>
                </div>
            ` : ''}
            
            <!-- Formulario de respuesta -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tu respuesta:</label>
                <textarea id="respuestaTexto" 
                          rows="4" 
                          class="textarea-fancy w-full"
                          placeholder="Escribe tu respuesta aquí..."></textarea>
            </div>
            
            <!-- Estado -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado de la solicitud:</label>
                <select id="estadoSolicitud" class="select-fancy w-full">
                    <option value="pendiente" ${solicitud.estado === 'pendiente' ? 'selected' : ''}>Pendiente</option>
                    <option value="aprobada" ${solicitud.estado === 'aprobada' ? 'selected' : ''}>Aprobar</option>
                    <option value="rechazada" ${solicitud.estado === 'rechazada' ? 'selected' : ''}>Rechazar</option>
                </select>
            </div>
        </div>
    `;
    
    document.getElementById('responderModal').classList.remove('hidden');
}

function cerrarModal() {
    document.getElementById('responderModal').classList.add('hidden');
    solicitudActual = null;
}

/****************************************
 * ENVIAR RESPUESTA - CORREGIDO
 ****************************************/
async function enviarRespuesta() {
    if (!solicitudActual) return;
    
    const respuesta = document.getElementById('respuestaTexto').value.trim();
    const estado = document.getElementById('estadoSolicitud').value;
    
    if (!respuesta) {
        showNotification('Por favor, escribe una respuesta.', 'error');
        return;
    }
    
    try {
        console.log('📤 Enviando respuesta...');
        console.log('   Remitente (fundación):', usuarioId);
        console.log('   Destinatario (solicitante):', solicitudActual.usuario_id);
        console.log('   Mascota ID:', solicitudActual.mascota_id);
        
        // 1️⃣ OBTENER O CREAR CHAT
        const chatId = await obtenerOCrearChat(
            usuarioId,                     // Fundación (tú)
            solicitudActual.usuario_id,    // Usuario que solicitó
            solicitudActual.mascota_id     // Mascota en cuestión
        );
        
        if (!chatId) {
            showNotification('Error al crear la conversación.', 'error');
            return;
        }
        
        console.log('✅ Chat ID obtenido:', chatId);
        
        // 2️⃣ GUARDAR EL MENSAJE EN LA TABLA 'mensajes' con el chat_id correcto
        const { error: messageError } = await supabaseClient
            .from('mensajes')
            .insert({
                remitente_id: usuarioId,
                destinatario_id: solicitudActual.usuario_id,
                contenido: respuesta,
                tipo_conversacion: 'adopcion',
                referencia_id: solicitudActual.mascota_id,
                chat_id: chatId, // IMPORTANTE: Incluir el chat_id
                leido: false,
                creado_en: new Date().toISOString()
            });
        
        if (messageError) {
            console.error('❌ Error insertando mensaje:', messageError);
            throw messageError;
        }
        
        console.log('✅ Mensaje enviado exitosamente');
        
        // 3️⃣ ACTUALIZAR ESTADO DE LA SOLICITUD
        const { error: updateError } = await supabaseClient
            .from('solicitudes_adopcion')
            .update({ 
                estado: estado,
                chat_id: chatId,
                actualizado_en: new Date().toISOString()
            })
            .eq('id', solicitudActual.id);
        
        if (updateError) {
            console.error('❌ Error actualizando solicitud:', updateError);
            throw updateError;
        }
        
        console.log('✅ Estado de solicitud actualizado a:', estado);
        
        showNotification('Respuesta enviada exitosamente', 'success');
        cerrarModal();
        
        // 4️⃣ RECARGAR LOS DATOS
        await cargarMensajes();
        
    } catch (error) {
        console.error('❌ Error completo en enviarRespuesta:', error);
        showNotification('Error al enviar la respuesta: ' + error.message, 'error');
    }
}

/****************************************
 * CHAT EN TIEMPO REAL - CORREGIDO
 ****************************************/
async function abrirChatAdopcion(chatId) {
    const conversacion = mensajesAdopciones.find(c => c.chat_id === chatId);
    if (!conversacion) return;
    
    conversacionActual = conversacion;
    
    // Configurar la interfaz del chat
    document.getElementById('chatAvatar').src = conversacion.mascota?.imagen_url || 
        'https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80';
    document.getElementById('chatTitle').textContent = conversacion.mascota?.nombre || "Mascota sin nombre";
    document.getElementById('chatSubtitle').textContent = `Conversación con ${conversacion.otro_usuario?.nombre_organizacion || conversacion.otro_usuario?.nombre || 'Usuario'}`;
    
    // Mostrar modal
    document.getElementById('chatModal').classList.remove('hidden');
    
    // Cargar mensajes iniciales de ESTE chat específico
    await cargarMensajesChat();
    
    // Marcar mensajes como leídos
    await marcarMensajesComoLeidos();
    
    // Suscribirse a nuevos mensajes para ESTE chat específico
    suscribirseAMensajes();
    
    // Enfocar en el input
    setTimeout(() => {
        document.getElementById('chatInput').focus();
    }, 100);
}

async function cargarMensajesChat() {
    const container = document.getElementById("chatMessagesContainer");

    try {
        if (!conversacionActual?.chat_id) {
            container.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    No se puede cargar el chat.
                </div>`;
            return;
        }

        // Cargar SOLO los mensajes de ESTE chat específico
        const { data: mensajes, error } = await supabaseClient
            .from("mensajes")
            .select("*")
            .eq("chat_id", conversacionActual.chat_id)
            .order("creado_en", { ascending: true });

        if (error) {
            console.error("❌ Error cargando mensajes:", error);
            container.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    Error al cargar los mensajes.
                </div>`;
            return;
        }

        container.innerHTML = "";

        if (!mensajes || mensajes.length === 0) {
            container.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    No hay mensajes todavía. ¡Envía el primero!
                </div>`;
            return;
        }

        mensajes.forEach((mensaje) => {
            const esMio = mensaje.remitente_id === usuarioId;
            const hora = new Date(mensaje.creado_en)
                .toLocaleTimeString("es-CL", { hour: "2-digit", minute: "2-digit" });

            container.innerHTML += `
                <div class="flex ${esMio ? "justify-end" : "justify-start"} mb-3">
                    <div class="max-w-[70%] p-4 rounded-2xl shadow ${
                        esMio
                            ? "bg-gradient-to-r from-purple-600 to-blue-600 text-white"
                            : "bg-gray-100 text-gray-800"
                    }">
                        <p>${mensaje.contenido}</p>
                        <div class="text-right text-xs opacity-70 mt-1">${hora}</div>
                    </div>
                </div>
            `;
        });

        container.scrollTop = container.scrollHeight;
        
    } catch (error) {
        console.error('Error cargando mensajes del chat:', error);
        container.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-exclamation-triangle text-4xl text-red-300 mb-3"></i>
                <p class="text-gray-600">Error al cargar los mensajes</p>
                <button onclick="cargarMensajesChat()" class="btn-secondary mt-3">
                    <i class="fas fa-redo"></i>
                    Reintentar
                </button>
            </div>
        `;
    }
}

async function marcarMensajesComoLeidos() {
    if (!conversacionActual?.chat_id) return;
    
    try {
        // Marcar SOLO los mensajes de ESTE chat como leídos
        await supabaseClient
            .from('mensajes')
            .update({ leido: true })
            .eq('chat_id', conversacionActual.chat_id)
            .eq('destinatario_id', usuarioId)
            .eq('leido', false);
            
        // Actualizar contadores
        actualizarContadores();
        
        // Recargar la conversación para actualizar el estado
        await cargarConversacionesAdopcion();
        
    } catch (error) {
        console.error('Error marcando mensajes como leídos:', error);
    }
}

function suscribirseAMensajes() {
    if (chatSubscription) {
        supabaseClient.removeChannel(chatSubscription);
    }
    
    if (!conversacionActual?.chat_id) return;
    
    // Suscribirse SOLO a los mensajes de ESTE chat específico
    chatSubscription = supabaseClient
        .channel('chat-updates')
        .on(
            'postgres_changes',
            {
                event: 'INSERT',
                schema: 'public',
                table: 'mensajes',
                filter: `chat_id=eq.${conversacionActual.chat_id}`
            },
            async (payload) => {
                const mensaje = payload.new;
                
                // Solo agregar si es para este chat
                if (mensaje.chat_id === conversacionActual.chat_id) {
                    await cargarMensajesChat();
                    
                    // Marcar como leído si soy el destinatario
                    if (mensaje.destinatario_id === usuarioId) {
                        await supabaseClient
                            .from('mensajes')
                            .update({ leido: true })
                            .eq('id', mensaje.id);
                    }
                    
                    // Actualizar contadores
                    actualizarContadores();
                    
                    // Recargar la lista de conversaciones
                    await cargarConversacionesAdopcion();
                }
            }
        )
        .subscribe();
}

/****************************************
 * ENVIAR MENSAJE EN CHAT - CORREGIDO
 ****************************************/
async function enviarMensajeChat(event) {
    event.preventDefault();
    
    if (!conversacionActual?.chat_id) return;
    
    const input = document.getElementById('chatInput');
    const mensaje = input.value.trim();
    
    if (!mensaje) return;
    
    try {
        console.log('📤 Enviando mensaje en chat...');
        
        // Insertar mensaje con el chat_id específico
        const { error } = await supabaseClient
            .from('mensajes')
            .insert({
                chat_id: conversacionActual.chat_id,
                remitente_id: usuarioId,
                destinatario_id: conversacionActual.otro_usuario_id,
                contenido: mensaje,
                tipo_conversacion: 'adopcion',
                referencia_id: conversacionActual.mascota_id,
                leido: false,
                creado_en: new Date().toISOString()
            });
        
        if (error) throw error;
        
        console.log('✅ Mensaje enviado exitosamente');
        
        // Limpiar input
        input.value = '';
        
        // Recargar mensajes
        await cargarMensajesChat();
        
        // Actualizar contadores y conversaciones
        await cargarConversacionesAdopcion();
        actualizarContadores();
        
        showNotification('Mensaje enviado', 'success');
        
    } catch (error) {
        console.error('Error enviando mensaje:', error);
        showNotification('Error al enviar el mensaje: ' + error.message, 'error');
    }
}

function cerrarChatModal() {
    document.getElementById('chatModal').classList.add('hidden');
    
    if (chatSubscription) {
        supabaseClient.removeChannel(chatSubscription);
        chatSubscription = null;
    }
    
    conversacionActual = null;
}

/****************************************
 * FUNCIONES AUXILIARES
 ****************************************/
function actualizarContadores() {
    // Contadores de pestañas
    document.getElementById('countSolicitudes').textContent = solicitudesPendientes.length;
    document.getElementById('countAdopciones').textContent = mensajesAdopciones.length;
}

function actualizarEstadisticas() {
    const totalMensajes = mensajesAdopciones.reduce((total, conv) => total + (conv.mensajes?.length || 0), 0);
    const conversacionesActivas = mensajesAdopciones.length;
    const sinLeer = mensajesAdopciones.reduce((total, conv) => total + (conv.unread_count || 0), 0);
    const solicitudesPend = solicitudesPendientes.filter(s => s.estado === 'pendiente').length;
    
    document.getElementById('totalMensajes').textContent = totalMensajes;
    document.getElementById('conversacionesActivas').textContent = conversacionesActivas;
    document.getElementById('sinLeer').textContent = sinLeer;
    document.getElementById('solicitudesPendientes').textContent = solicitudesPend;
    
    // Badge de notificaciones
    const unreadBadge = document.getElementById('unreadBadge');
    if (sinLeer > 0) {
        unreadBadge.textContent = sinLeer > 99 ? '99+' : sinLeer;
        unreadBadge.classList.remove('hidden');
    } else {
        unreadBadge.classList.add('hidden');
    }
}

function formatearTiempo(fechaString) {
    const fecha = new Date(fechaString);
    const ahora = new Date();
    const diffMs = ahora - fecha;
    const diffMinutos = Math.floor(diffMs / (1000 * 60));
    const diffHoras = Math.floor(diffMs / (1000 * 60 * 60));
    const diffDias = Math.floor(diffMs / (1000 * 60 * 60 * 24));
    
    if (diffMinutos < 1) return 'Ahora';
    if (diffMinutos < 60) return `${diffMinutos}m`;
    if (diffHoras < 24) return `${diffHoras}h`;
    if (diffDias === 1) return 'Ayer';
    if (diffDias < 7) return `${diffDias}d`;
    
    return fecha.toLocaleDateString('es-CL');
}

function verDetallesSolicitud(solicitudId) {
    const solicitud = solicitudesPendientes.find(s => s.id === solicitudId);
    if (!solicitud) return;
    
    const detalles = `
Detalles de la solicitud:
────────────────────────
🐾 Mascota: ${solicitud.mascota?.nombre || "N/A"}
👤 Solicitante: ${solicitud.solicitante?.nombre || "N/A"} ${solicitud.solicitante?.apellido || ""}
📧 Email: ${solicitud.solicitante?.email || "N/A"}
📱 Teléfono: ${solicitud.solicitante?.telefono || "N/A"}
📍 Comuna: ${solicitud.solicitante?.comuna || "N/A"}
📝 Mensaje: ${solicitud.mensaje || "No especificado"}
📅 Fecha: ${new Date(solicitud.fecha_solicitud).toLocaleDateString('es-CL', { 
    day: '2-digit', 
    month: '2-digit', 
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
})}
🏷️ Estado: ${solicitud.estado}
    `;
    
    alert(detalles);
}

function showNotification(message, type = 'info') {
    // Crear notificación
    const notification = document.createElement('div');
    notification.className = `fixed top-24 right-6 z-50 px-6 py-4 rounded-2xl shadow-2xl backdrop-blur-sm transform transition-all duration-300 translate-x-full`;
    
    if (type === 'success') {
        notification.style.background = 'linear-gradient(135deg, rgba(34, 197, 94, 0.9), rgba(21, 128, 61, 0.9))';
        notification.style.color = 'white';
        notification.innerHTML = `
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-medium">${message}</span>
            </div>
        `;
    } else if (type === 'error') {
        notification.style.background = 'linear-gradient(135deg, rgba(239, 68, 68, 0.9), rgba(185, 28, 28, 0.9))';
        notification.style.color = 'white';
        notification.innerHTML = `
            <div class="flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-xl"></i>
                <span class="font-medium">${message}</span>
            </div>
        `;
    } else {
        notification.style.background = 'linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(29, 78, 216, 0.9))';
        notification.style.color = 'white';
        notification.innerHTML = `
            <div class="flex items-center gap-3">
                <i class="fas fa-info-circle text-xl"></i>
                <span class="font-medium">${message}</span>
            </div>
        `;
    }
    
    document.body.appendChild(notification);
    
    // Animar entrada
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 10);
    
    // Remover después de 3 segundos
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

/****************************************
 * MANEJO DE TABS Y EVENTOS
 ****************************************/
document.querySelectorAll('.pretty-tab').forEach(btn => {
    btn.addEventListener('click', function () {
        // Quitar activo de todos
        document.querySelectorAll('.pretty-tab').forEach(t => t.classList.remove('active'));

        // Ocultar secciones
        document.querySelectorAll('.tab-section').forEach(s => s.classList.add('hidden'));

        // Ocultar todos los empty states
        document.querySelectorAll('.empty-state').forEach(state => state.classList.add('hidden'));

        // Activar tab clickeado
        this.classList.add('active');
        const tabId = this.getAttribute('data-tab');
        document.getElementById(`tab-${tabId}`).classList.remove('hidden');
        
        // Mostrar el empty state correspondiente si es necesario
        if (tabId === 'solicitudes' && solicitudesPendientes.length === 0) {
            document.getElementById('emptyStateSolicitudes').classList.remove('hidden');
        } else if (tabId === 'adopciones' && mensajesAdopciones.length === 0) {
            document.getElementById('emptyStateAdopciones').classList.remove('hidden');
        }
    });
});

document.getElementById("perfilBtn")?.addEventListener("click", (e) => {
    e.stopPropagation();
    const menu = document.getElementById("perfilMenu");
    menu.classList.toggle("hidden");
});

document.addEventListener("click", () => {
    const menu = document.getElementById("perfilMenu");
    if (menu) menu.classList.add("hidden");
});

document.getElementById("logoutBtn")?.addEventListener("click", () => {
    window.location.href = "logout.php";
});

// Cerrar modales con Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        if (!document.getElementById('responderModal').classList.contains('hidden')) {
            cerrarModal();
        }
        if (!document.getElementById('chatModal').classList.contains('hidden')) {
            cerrarChatModal();
        }
        if (!document.getElementById('motivoModal').classList.contains('hidden')) {
            cerrarMotivoModal();
        }
    }
});

/****************************************
 * INICIALIZACIÓN
 ****************************************/
document.addEventListener("DOMContentLoaded", async () => {
    await cargarMensajes();
    
    // Recargar cada 30 segundos
    setInterval(async () => {
        await cargarMensajes();
    }, 30000);
});

// Manejar clics fuera de modales
document.addEventListener('click', (e) => {
    const responderModal = document.getElementById('responderModal');
    const chatModal = document.getElementById('chatModal');
    const motivoModal = document.getElementById('motivoModal');
    
    if (!responderModal.classList.contains('hidden') && 
        e.target === responderModal) {
        cerrarModal();
    }
    
    if (!chatModal.classList.contains('hidden') && 
        e.target === chatModal) {
        cerrarChatModal();
    }
    
    if (!motivoModal.classList.contains('hidden') && 
        e.target === motivoModal) {
        cerrarMotivoModal();
    }
});
</script>

</body>
</html>