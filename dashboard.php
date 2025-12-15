<?php
session_start();

if (!empty($_SESSION['user_type']) && $_SESSION['user_type'] === 'fundacion') {
    header("Location: dashboard_fundacion.php");
    exit;
}


$usuarioId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Adoptante - PetConnect</title>
  <!-- Mapbox JS -->
  <script src='https://api.mapbox.com/mapbox-gl-js/v2.9.2/mapbox-gl.js'></script>
  <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.min.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
  /* ESTILOS PARA LAS ESTADÍSTICAS */
  .stats-card {
    background: white;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    border: 1px solid #f1f5f9;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
  }

  .stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  }

  .stats-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--color-start), var(--color-end));
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .stats-card:hover::before {
    opacity: 1;
  }

  /* TARJETAS DE ACCIÓN RÁPIDA */
  .quick-action-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    border: 1px solid #f1f5f9;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: block;
    text-decoration: none;
    overflow: hidden;
    position: relative;
  }

  .quick-action-card:hover {
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
  }

  /* ANIMACIONES */
  @keyframes pulse-glow {
    0%, 100% { box-shadow: 0 0 0 0 rgba(124, 58, 237, 0.4); }
    50% { box-shadow: 0 0 0 10px rgba(124, 58, 237, 0); }
  }

  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
  }

  /* RESPONSIVE */
  @media (max-width: 768px) {
    .stats-card {
      padding: 20px;
    }
    
    .quick-action-card {
      margin-bottom: 16px;
    }
  }

  /* EFECTOS DE GRADIENTE */
  .gradient-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
  .gradient-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
  .gradient-green { background: linear-gradient(135deg, #10b981, #059669); }
  .gradient-orange { background: linear-gradient(135deg, #f59e0b, #d97706); }

  /* COLORES PERSONALIZADOS PARA LAS TARJETAS */
  .stats-card:nth-child(1) { --color-start: #8b5cf6; --color-end: #7c3aed; }
  .stats-card:nth-child(2) { --color-start: #3b82f6; --color-end: #1d4ed8; }
  .stats-card:nth-child(3) { --color-start: #10b981; --color-end: #059669; }
  .stats-card:nth-child(4) { --color-start: #f59e0b; --color-end: #d97706; }
  
  :root {
    --primary: #8B5CF6;
    --secondary: #10B981;
    --accent: #F59E0B;
    --light: #F8FAFC;
    --dark: #1E293B;
  }
  
  body {
    font-family: 'Poppins', sans-serif;
    color: #334155;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
  }
  
  .gradient-bg {
    background: linear-gradient(135deg, #8B5CF6 0%, #3B82F6 50%, #10B981 100%);
  }
  
  .card {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.7);
    background: white;
  }
  
  .card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
  }
  
  .pet-image {
    height: 220px;
    object-fit: cover;
    transition: transform 0.6s ease;
    width: 100%;
  }
  
  .card:hover .pet-image {
    transform: scale(1.08);
  }
  
  .btn-primary {
    background: linear-gradient(135deg, var(--primary), #7C3AED);
    color: white;
    transition: all 0.3s ease;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
  }
  
  .btn-primary:hover {
    background: linear-gradient(135deg, #7C3AED, #6D28D9);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);
  }
  
  .tag {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-right: 8px;
    margin-bottom: 8px;
  }
  
  .tag-dog {
    background: linear-gradient(135deg, #3B82F6, #1D4ED8);
    color: white;
  }
  
  .tag-cat {
    background: linear-gradient(135deg, #8B5CF6, #7C3AED);
    color: white;
  }
  
  .tag-other {
    background: linear-gradient(135deg, #10B981, #059669);
    color: white;
  }
  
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
  
  .loader {
    border: 4px solid rgba(255, 255, 255, 0.3);
    border-top: 4px solid var(--primary);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
    margin: 0 auto;
  }
  
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
  
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(5px);
    z-index: 1000;
    overflow-y: auto;
  }
  
  .modal-content {
    background: white;
    margin: 2% auto;
    border-radius: 24px;
    width: 90%;
    max-width: 800px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    animation: modalSlideIn 0.4s ease-out;
    overflow: hidden;
  }
  
  @keyframes modalSlideIn {
    from { 
      opacity: 0; 
      transform: translateY(-30px) scale(0.95); 
    }
    to { 
      opacity: 1; 
      transform: translateY(0) scale(1); 
    }
  }
  
  .modal-header {
    padding: 24px;
    border-bottom: 1px solid #E2E8F0;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
  }
  
  .modal-body {
    padding: 24px;
  }
  .header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
  .close-modal {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    color: white;
    font-size: 20px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
  }
  
  .close-modal:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
  }
  
  .stats-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    text-align: center;
    transition: transform 0.3s ease;
  }
  
  .stats-card:hover {
    transform: translateY(-5px);
  }
  
  .stats-number {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 8px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  
  .achievement {
    display: flex;
    align-items: center;
    padding: 20px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
    backdrop-filter: blur(20px);
    border-radius: 16px;
    margin-bottom: 16px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: transform 0.3s ease;
  }
  
  .achievement:hover {
    transform: translateX(10px);
  }
  
  .achievement-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    font-size: 1.75rem;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }
  
  .favorite-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: none;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  }
  
  .favorite-btn:hover {
    background: white;
    transform: scale(1.1);
  }
  
  .favorite-btn.active {
    color: #EF4444;
    background: rgba(239, 68, 68, 0.1);
  }
  
  .match-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: linear-gradient(135deg, #10B981, #059669);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
  }
  
  .pagination {
    display: flex;
    justify-content: center;
    margin-top: 40px;
    gap: 8px;
  }
  
  .page-btn {
    padding: 10px 18px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
  }
  
  .page-btn:hover {
    background: rgba(255, 255, 255, 1);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
  }
  
  .page-btn.active {
    background: linear-gradient(135deg, var(--primary), #7C3AED);
    color: white;
    border-color: transparent;
    box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);
  }
  
  .notification {
    position: fixed;
    top: 100px;
    right: 20px;
    padding: 16px 24px;
    border-radius: 16px;
    color: white;
    font-weight: 600;
    z-index: 1001;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    transform: translateX(120%);
    transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
  }
  
  .notification.show {
    transform: translateX(0);
  }
  
  .notification.success {
    background: linear-gradient(135deg, #10B981, #059669);
  }
  
  .notification.error {
    background: linear-gradient(135deg, #EF4444, #DC2626);
  }
  
  .notification.info {
    background: linear-gradient(135deg, #3B82F6, #1D4ED8);
  }
  
  .floating-action {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), #7C3AED);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 10px 30px rgba(139, 92, 246, 0.4);
    cursor: pointer;
    z-index: 100;
    transition: all 0.3s ease;
    border: none;
  }
  
  .floating-action:hover {
    transform: scale(1.1) rotate(90deg);
    box-shadow: 0 15px 40px rgba(139, 92, 246, 0.6);
  }
  
  .section-title {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #1E293B, #475569);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 16px;
  }
  
  .section-subtitle {
    font-size: 1.25rem;
    color: #64748B;
    margin-bottom: 40px;
    max-width: 600px;
  }
  
  .welcome-container {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
    backdrop-filter: blur(20px);
    border-radius: 24px;
    padding: 40px;
    margin-bottom: 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
  }
  
  .quick-action-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    transition: all 0.4s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
  }
  
  .quick-action-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
  }
  
  .filter-section {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.8));
    backdrop-filter: blur(20px);
    border-radius: 24px;
    padding: 32px;
    margin: 40px auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
  }
  
  .pets-section {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 32px 32px 0 0;
    padding: 60px 0;
    margin-top: 40px;
  }
  
  .footer {
    background: linear-gradient(135deg, #1E293B, #0F172A);
    color: white;
    padding: 60px 0 30px;
  }
  
  .header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  }
  
  .hero-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  }
  
  .pet-details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
  }
  
  @media (max-width: 768px) {
    .pet-details-grid {
      grid-template-columns: 1fr;
    }
  }
  
  .pet-image-large {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }
  
  .pet-info {
    padding: 24px;
    background-color: #F8FAFC;
    border-radius: 16px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
  }
  
  .info-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #E2E8F0;
  }
  
  .info-item:last-child {
    border-bottom: none;
  }
  
  .info-label {
    font-weight: 500;
    color: #64748B;
  }
  
  .info-value {
    color: #334155;
    font-weight: 600;
  }
  
  .adoption-steps {
    background: linear-gradient(135deg, #F0F9FF, #E0F2FE);
    border-radius: 16px;
    padding: 24px;
    margin-top: 24px;
    border: 1px solid #BAE6FD;
  }
  
  .step {
    display: flex;
    align-items: flex-start;
    margin-bottom: 20px;
  }
  
  .step-number {
    background: linear-gradient(135deg, #3B82F6, #1D4ED8);
    color: white;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    margin-right: 12px;
    flex-shrink: 0;
    font-weight: 600;
  }
  
  .step-content {
    flex: 1;
  }
  
  .form-group {
    margin-bottom: 20px;
  }
  
  .form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #374151;
  }
  
  .form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #D1D5DB;
    border-radius: 10px;
    font-size: 16px;
    transition: all 0.3s ease;
  }
  
  .form-input:focus {
    outline: none;
    border-color: #8B5CF6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
  }
  
  .form-textarea {
    min-height: 100px;
    resize: vertical;
  }
  
  /* Estilos para el chat */
  .chat-message {
    max-width: 80%;
    padding: 12px 16px;
    border-radius: 18px;
    margin-bottom: 8px;
    position: relative;
    animation: fadeIn 0.3s ease-in;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .chat-message.user {
    background: linear-gradient(135deg, #8B5CF6, #7C3AED);
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 4px;
  }

  .chat-message.fundacion {
    background: #F1F5F9;
    color: #334155;
    margin-right: auto;
    border-bottom-left-radius: 4px;
  }

  .chat-message-time {
    font-size: 0.75rem;
    opacity: 0.7;
    margin-top: 4px;
    text-align: right;
  }

  .chat-message.fundacion .chat-message-time {
    text-align: left;
  }

  .chat-input textarea {
    transition: all 0.3s ease;
  }

  .chat-input textarea:focus {
    border-color: #8B5CF6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
  }

  /* Scroll personalizado para el chat */
  #chatMessages::-webkit-scrollbar {
    width: 6px;
  }

  #chatMessages::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
  }

  #chatMessages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
  }

  #chatMessages::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }

  @keyframes fade {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
  }
  
  .animate-fade {
    animation: fade 0.25s ease-out;
  }
  
  @keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .animate-slide-down {
    animation: slideDown 0.25s ease-out;
  }

  @keyframes fade {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .animate-fade {
    animation: fade .2s ease-out;
  }
.max-w-md {
    margin-top: 200px;
    max-width: 28rem;
}
  </style>
</head>

<body class="min-h-screen">

  <!-- Notificación -->
  <div id="notification" class="notification">
    <span id="notificationText"></span>
  </div>

  <!-- Botón flotante -->
  <button class="floating-action" onclick="scrollToTop()">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- HEADER -->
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
      <a href="dashboard.php#fundacionesCercanas" class="text-white font-medium">Fundaciones</a>
      <a href="mensajes.php" class="text-white font-medium">Mis Mensajes</a>
      <a href="perfil.php" class="text-white font-medium">Perfil</a>
      <button id="logoutBtnMobile" class="text-red-300 font-medium text-left">Cerrar sesión</button>
    </nav>
  </header>

  <!-- CONTENIDO -->
  <div class="max-w-7xl mx-auto mt-10 px-4">

    <!-- SALUDO -->
    <div class="welcome-container">
      <h2 id="welcomeTitle" class="text-4xl font-bold text-gray-800 mb-2">
        Hola 👋
      </h2>
      <p class="text-gray-600 text-lg mb-6">Bienvenido a tu panel de PetConnect. Aquí puedes encontrar mascotas que buscan un hogar lleno de amor.</p>
      
      <!-- IMPACT STATS - DISEÑO MEJORADO -->
      <div class="mb-10">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="text-2xl font-bold text-gray-800">Tu Impacto 🐾</h3>
            <p class="text-gray-600 mt-1">Sigue tu contribución en PetConnect</p>
          </div>
          <div id="openStatsBtn" 
     class="bg-gradient-to-r from-purple-100 to-pink-100 px-4 py-2 rounded-full cursor-pointer hover:scale-105 transition">
    <span class="text-sm font-semibold text-purple-700">📈 Estadísticas</span>
</div>

        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <!-- FAVORITOS -->
          <div class="stats-card group">
            <div class="relative">
              <div class="absolute -top-3 -right-3 w-12 h-12 bg-gradient-to-br from-purple-200 to-purple-300 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                <i class="fas fa-heart text-purple-600"></i>
              </div>
              <div class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent" id="statsFavoritos">0</div>
              <div class="text-gray-700 font-medium mt-2">Favoritos</div>
              <div class="text-xs text-gray-500 mt-1">Mascotas que te gustan</div>
            </div>
            <div class="mt-4 h-1 w-full bg-gray-200 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-purple-500 to-pink-400 w-0 group-hover:w-full transition-all duration-700"></div>
            </div>
          </div>

          <!-- SOLICITUDES -->
          <div class="stats-card group">
            <div class="relative">
              <div class="absolute -top-3 -right-3 w-12 h-12 bg-gradient-to-br from-blue-200 to-cyan-300 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                <i class="fas fa-file-alt text-blue-600"></i>
              </div>
              <div class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent" id="statsSolicitudes">0</div>
              <div class="text-gray-700 font-medium mt-2">Solicitudes</div>
              <div class="text-xs text-gray-500 mt-1">Procesos activos</div>
            </div>
            <div class="mt-4 h-1 w-full bg-gray-200 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-400 w-0 group-hover:w-full transition-all duration-700"></div>
            </div>
          </div>

          <!-- VISITAS -->
          <div class="stats-card group">
            <div class="relative">
              <div class="absolute -top-3 -right-3 w-12 h-12 bg-gradient-to-br from-green-200 to-emerald-300 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                <i class="fas fa-eye text-green-600"></i>
              </div>
              <div class="text-4xl font-bold bg-gradient-to-r from-green-600 to-emerald-500 bg-clip-text text-transparent" id="statsVisitas">0</div>
              <div class="text-gray-700 font-medium mt-2">Visitas</div>
              <div class="text-xs text-gray-500 mt-1">Mascotas visitadas</div>
            </div>
            <div class="mt-4 h-1 w-full bg-gray-200 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-green-500 to-emerald-400 w-0 group-hover:w-full transition-all duration-700"></div>
            </div>
          </div>

          <!-- ADOPCIONES -->
          <div class="stats-card group">
            <div class="relative">
              <div class="absolute -top-3 -right-3 w-12 h-12 bg-gradient-to-br from-orange-200 to-amber-300 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                <i class="fas fa-home text-orange-600"></i>
              </div>
              <div class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-amber-500 bg-clip-text text-transparent" id="statsadopciones">0</div>
              <div class="text-gray-700 font-medium mt-2">Adopciones</div>
              <div class="text-xs text-gray-500 mt-1">Familias completadas</div>
            </div>
            <div class="mt-4 h-1 w-full bg-gray-200 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-orange-500 to-amber-400 w-0 group-hover:w-full transition-all duration-700"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- QUICK ACTIONS - DISEÑO MEJORADO -->
      <div class="mb-10">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="text-2xl font-bold text-gray-800">Acciones Rápidas ⚡</h3>
            <p class="text-gray-600 mt-1">Accede a lo más importante de un vistazo</p>
          </div>
          <div class="bg-gradient-to-r from-indigo-100 to-blue-100 px-4 py-2 rounded-full">
            <span class="text-sm font-semibold text-indigo-700">🚀 Navegación rápida</span>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- EXPLORAR MASCOTAS -->
          <a href="#" id="explorarLink" class="quick-action-card group">
            <div class="relative overflow-hidden rounded-2xl p-6 h-full transition-all duration-500 hover:scale-[1.02]">
              <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-full -translate-y-8 translate-x-8"></div>
              <div class="relative z-10">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-500">
                  <i class="fas fa-paw text-white text-2xl"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-800 mb-3">Explorar Mascotas</h3>
                <p class="text-gray-600 mb-4">Descubre todas las mascotas disponibles para adopción</p>
                <div class="flex items-center text-indigo-600 font-medium mt-auto">
                  <span>Ver mascotas</span>
                  <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform duration-300"></i>
                </div>
              </div>
              <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 to-purple-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            </div>
          </a>

          <!-- MIS FAVORITOS -->
          <a href="#" id="favoritesLink" class="quick-action-card group">
            <div class="relative overflow-hidden rounded-2xl p-6 h-full transition-all duration-500 hover:scale-[1.02]">
              <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-pink-50 to-rose-100 rounded-full -translate-y-8 translate-x-8"></div>
              <div class="relative z-10">
                <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-500">
                  <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-800 mb-3">Mis Favoritos</h3>
                <p class="text-gray-600 mb-4">Revisa las mascotas que has guardado como favoritas</p>
                <div class="flex items-center justify-between mt-auto">
                  <div class="flex items-center text-pink-600 font-medium">
                    <span>Ver favoritos</span>
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform duration-300"></i>
                  </div>
                  <span id="favoritesCount" class="px-3 py-1 bg-gradient-to-r from-pink-100 to-rose-100 text-pink-700 rounded-full text-sm font-semibold">0 mascotas</span>
                </div>
              </div>
              <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-pink-500 to-rose-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            </div>
          </a>

          <!-- MIS SOLICITUDES -->
          <a href="#" id="solicitudesLink" class="quick-action-card group">
            <div class="relative overflow-hidden rounded-2xl p-6 h-full transition-all duration-500 hover:scale-[1.02]">
              <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-green-50 to-emerald-100 rounded-full -translate-y-8 translate-x-8"></div>
              <div class="relative z-10">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-500">
                  <i class="fas fa-clipboard-list text-white text-2xl"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-800 mb-3">Mis Solicitudes</h3>
                <p class="text-gray-600 mb-4">Revisa el estado de tus solicitudes de adopción</p>
                <div class="flex items-center justify-between mt-auto">
                  <div class="flex items-center text-green-600 font-medium">
                    <span>Ver solicitudes</span>
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform duration-300"></i>
                  </div>
                  <span id="requestsCount" class="px-3 py-1 bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 rounded-full text-sm font-semibold">0 solicitudes</span>
                </div>
              </div>
              <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-green-500 to-emerald-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            </div>
          </a>
        </div>
      </div>
      <!-- EMERGENCIAS -->
<a href="emergencias.php" id="emergenciasLink" class="quick-action-card group block cursor-pointer">

  <div class="relative overflow-hidden rounded-2xl p-6 h-full transition-all duration-500 hover:scale-[1.02]">
    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-red-50 to-orange-100 rounded-full -translate-y-8 translate-x-8"></div>
    <div class="relative z-10">
      <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-500">
        <i class="fas fa-ambulance text-white text-2xl"></i>
      </div>
      <h3 class="font-bold text-xl text-gray-800 mb-3">Emergencias 🚨</h3>
      <p class="text-gray-600 mb-4">Acceso rápido a veterinarias 24/7, primeros auxilios y números de emergencia</p>
      <div class="flex items-center text-red-600 font-medium mt-auto">
        <span>Ver emergencias</span>
        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform duration-300"></i>
      </div>
    </div>
    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-red-500 to-orange-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
  </div>
</a>

      <!-- MASCOTAS RECOMENDADAS -->
      <div class="mb-12">
        <h3 class="section-title">Recomendado para ti 🐾</h3>
        <p class="section-subtitle">Mascotas que se adaptan perfectamente a tu perfil</p>
        <div id="recommendedSection" class="grid grid-cols-1 md:grid-cols-3 gap-6"> 
          <!-- Aquí se generan automáticamente -->
        </div>
      </div>

    </div>

    <!-- BÚSQUEDA Y FILTROS -->
    <section class="filter-section">
      <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Encuentra a tu compañero ideal</h2>
        <p class="text-gray-600 mb-8">Filtra por tus preferencias para encontrar la mascota perfecta para ti</p>
        
        <!-- Barra de búsqueda -->
        <div class="mb-6">
          <div class="relative">
            <input type="text" id="searchInput" placeholder="Buscar por nombre, raza, descripción..." 
                   class="w-full p-4 pl-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <!-- Filtro por especie -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Especie</label>
            <select id="filtroEspecie" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
              <option value="">Todas las especies</option>
              <option value="perro">Perros</option>
              <option value="gato">Gatos</option>
              <option value="otro">Otros</option>
            </select>
          </div>
          
          <!-- Filtro por tamaño -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tamaño</label>
            <select id="filtroTamaño" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
              <option value="">Cualquier tamaño</option>
              <option value="pequeño">Pequeño</option>
              <option value="mediano">Mediano</option>
              <option value="grande">Grande</option>
            </select>
          </div>
          
          <!-- Filtro por edad -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Edad</label>
            <select id="filtroEdad" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
              <option value="">Cualquier edad</option>
              <option value="cachorro">Cachorro</option>
              <option value="joven">Joven</option>
              <option value="adulto">Adulto</option>
              <option value="senior">Senior</option>
            </select>
          </div>
          
          <!-- Filtro por género -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Género</label>
            <select id="filtroGenero" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
              <option value="">Cualquier género</option>
              <option value="macho">Macho</option>
              <option value="hembra">Hembra</option>
            </select>
          </div>
        </div>
        
        <div class="flex justify-between items-center mt-6">
          <button id="aplicarFiltros" class="btn-primary px-6 py-3 rounded-lg font-medium">Aplicar filtros</button>
          <button id="limpiarFiltros" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors">Limpiar filtros</button>
        </div>
      </div>
    </section>

    <!-- MASCOTAS DISPONIBLES -->
    <section id="mascotas" class="pets-section">
      <div class="max-w-7xl mx-auto px-4">
        <h2 class="section-title">Mascotas disponibles para adopción</h2>
        <p class="section-subtitle">Conoce a estos increíbles compañeros que buscan un hogar lleno de amor</p>

        <!-- CONTENEDOR MASCOTAS -->
        <div id="loaderMascotas" class="text-center py-10">
          <div class="loader mx-auto"></div>
          <p class="mt-4 text-gray-600">Cargando mascotas disponibles...</p>
        </div>
        
        <div id="listaMascotas" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 hidden">
          <!-- Mascotas se cargan dinámicamente -->
        </div>
        
        <!-- Paginación -->
        <div id="paginationContainer" class="pagination hidden">
          <button id="prevPage" class="page-btn">
            <i class="fas fa-chevron-left"></i>
          </button>
          <div id="pageNumbers" class="flex gap-2">
            <!-- Números de página se generan dinámicamente -->
          </div>
          <button id="nextPage" class="page-btn">
            <i class="fas fa-chevron-right"></i>
          </button>
        </div>
        
        <div id="noResultsMascotas" class="text-center py-10 hidden">
          <div class="max-w-md mx-auto">
            <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No se encontraron mascotas</h3>
            <p class="text-gray-600 mb-6">Intenta ajustar los filtros o contacta a las fundaciones directamente.</p>
            <button id="resetBusqueda" class="btn-primary px-6 py-3 rounded-lg font-medium">Ver todas las mascotas</button>
          </div>
        </div>
      </div>
    </section>

 

    <!-- CÓMO ADOPTAR -->
    <section id="como-adoptar" class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">¿Cómo adoptar en PetConnect?</h2>
        <p class="text-gray-600 text-center mb-12 max-w-2xl mx-auto">Sigue estos simples pasos para darle un hogar a una mascota necesitada</p>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div class="text-center p-6">
            <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-4">
              <span class="text-indigo-600 font-bold text-xl">1</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Encuentra</h3>
            <p class="text-gray-600">Busca entre nuestras mascotas disponibles y encuentra a tu compañero ideal.</p>
          </div>
          
          <div class="text-center p-6">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
              <span class="text-green-600 font-bold text-xl">2</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Solicita</h3>
            <p class="text-gray-600">Completa el formulario de adopción y espera la confirmación de la fundación.</p>
          </div>
          
          <div class="text-center p-6">
            <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-4">
              <span class="text-purple-600 font-bold text-xl">3</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Conoce</h3>
            <p class="text-gray-600">Coordina una visita para conocer a la mascota y asegurarte de que es compatible.</p>
          </div>
          
          <div class="text-center p-6">
            <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center mx-auto mb-4">
              <span class="text-yellow-600 font-bold text-xl">4</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Lleva a casa</h3>
            <p class="text-gray-600">Firma el contrato de adopción y lleva a tu nuevo compañero a casa.</p>
          </div>
        </div>
      </div>
    </section>

    

    <!-- MODAL DE DETALLES DE MASCOTA -->
    <div id="modalMascota" class="modal">
      <div class="modal-content">
        <div class="modal-header">
          <h2 id="modalTitulo" class="text-2xl font-bold text-white">Detalles de la Mascota</h2>
          <button class="close-modal">&times;</button>
        </div>
        <div class="modal-body">
          <div id="modalContenido">
            <!-- Contenido se llena dinámicamente con JavaScript -->
          </div>
        </div>
      </div>
    </div>
    
    <!-- MODAL DE CHAT CON FUNDACIÓN -->
    <div id="modalChat" class="modal">
      <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
          <h2 id="modalTituloChat" class="text-2xl font-bold text-white">Chat con la Fundación</h2>
          <button class="close-modal" onclick="cerrarModalChat()">&times;</button>
        </div>
        <div class="modal-body">
          <div id="chatContainer">
            <!-- Información de la mascota -->
            <div id="chatMascotaInfo" class="mb-6 p-4 bg-gray-50 rounded-lg">
              <div class="flex items-center gap-4">
                <img id="chatMascotaImagen" src="" alt="" class="w-16 h-16 rounded-lg object-cover">
                <div>
                  <h3 id="chatMascotaNombre" class="font-semibold text-gray-800"></h3>
                  <p id="chatMascotaDetalles" class="text-sm text-gray-600"></p>
                  <p id="chatFundacionNombre" class="text-xs text-gray-500 mt-1"></p>
                </div>
              </div>
            </div>

            <!-- Historial de mensajes -->
            <div id="chatMessages" class="h-64 overflow-y-auto mb-4 space-y-4 p-4 bg-gray-50 rounded-lg">
              <!-- Mensajes se cargan aquí dinámicamente -->
            </div>

            <!-- Formulario de mensaje -->
            <div class="chat-input">
              <div class="flex gap-2">
                <textarea 
                  id="chatInput" 
                  placeholder="Escribe tu mensaje aquí..." 
                  class="flex-1 border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 resize-none"
                  rows="3"
                ></textarea>
                <button 
                  id="enviarMensajeBtn" 
                  class="btn-primary self-end px-6 py-3 rounded-lg"
                  onclick="enviarMensaje()"
                >
                  <i class="fas fa-paper-plane"></i>
                </button>
              </div>
              <div class="mt-2 flex gap-2">
                <button 
                  onclick="enviarMensajePredefinido('Hola, estoy interesado en adoptar esta mascota. ¿Podrían darme más información?')"
                  class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full transition-colors"
                >
                  👋 Solicitar información
                </button>
                <button 
                  onclick="enviarMensajePredefinido('Me gustaría coordinar una visita para conocer a la mascota. ¿Qué horarios tienen disponible?')"
                  class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full transition-colors"
                >
                  📅 Coordinar visita
                </button>
                <button 
                  onclick="enviarMensajePredefinido('¿Cuáles son los requisitos y proceso de adopción?')"
                  class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full transition-colors"
                >
                  ❓ Consultar requisitos
                </button>
              </div>
            </div>

            <!-- Información de contacto -->
            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
              <h4 class="font-semibold text-blue-800 mb-2">📞 Información de contacto</h4>
              <div id="contactoFundacion" class="text-sm text-blue-700">
                <!-- Información de contacto se carga aquí -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- MODAL ESTADÍSTICAS -->
<div id="modalStats" class="modal">
  <div class="modal-content max-w-md">
    <div class="modal-header">
      <h2 class="text-2xl font-bold text-white">Tus Estadísticas</h2>
      <button class="close-modal" onclick="cerrarModalStats()">&times;</button>
    </div>

    <div class="modal-body text-center">

      <div class="grid grid-cols-2 gap-4">

        <div class="p-4 rounded-xl bg-purple-100">
          <h3 class="text-3xl font-bold text-purple-700" id="statsModalFavoritos">0</h3>
          <p class="font-medium text-purple-700">Favoritos</p>
        </div>

        <div class="p-4 rounded-xl bg-blue-100">
          <h3 class="text-3xl font-bold text-blue-700" id="statsModalSolicitudes">0</h3>
          <p class="font-medium text-blue-700">Solicitudes</p>
        </div>

        <div class="p-4 rounded-xl bg-green-100">
          <h3 class="text-3xl font-bold text-green-700" id="statsModalVisitas">0</h3>
          <p class="font-medium text-green-700">Visitas</p>
        </div>

        <div class="p-4 rounded-xl bg-orange-100">
          <h3 class="text-3xl font-bold text-orange-700" id="statsModalAdopciones">0</h3>
          <p class="font-medium text-orange-700">Adopciones</p>
        </div>

      </div>

      <p class="mt-6 text-gray-600 text-sm">
        📌 Estas estadísticas se actualizan automáticamente según tu actividad.
      </p>

    </div>
  </div>
</div>


    <script>
    
    // Elimina visitas con más de 24 horas
async function limpiarVisitasAntiguas() {

    const hace24Horas = new Date(Date.now() - 24 * 60 * 60 * 1000).toISOString();

    try {
        const { error } = await supabaseClient
            .from("visitas_mascotas")
            .delete()
            .lt("fecha_visita", hace24Horas)
            .eq("usuario_id", currentUser.id);

        if (error) {
            console.error("Error limpiando visitas antiguas:", error);
        } else {
            console.log("Visitas antiguas eliminadas correctamente");
        }

    } catch (e) {
        console.error(e);
    }
}

    // Obtener visitas realizadas hoy
async function cargarVisitasHoy() {
    if (!currentUser) return;

    // Fecha de hoy en formato YYYY-MM-DD
    const hoy = new Date().toISOString().split("T")[0];

    try {
        const { data, error } = await supabaseClient
            .from('visitas_mascotas')
            .select('mascota_id')
            .eq('usuario_id', currentUser.id)
            .gte('fecha_visita', `${hoy}T00:00:00`)
            .lte('fecha_visita', `${hoy}T23:59:59`);

        if (error) {
            console.error("Error cargando visitas de hoy:", error);
            return;
        }

        userVisitas = data ? data.map(v => v.mascota_id) : [];
        userStats.visitas = userVisitas.length;

        actualizarEstadisticas();

    } catch (error) {
        console.error("Error en cargarVisitasHoy:", error);
    }
}

    
    // Abrir modal de estadísticas
document.addEventListener("DOMContentLoaded", () => {

  const openStatsBtn = document.getElementById("openStatsBtn");
  const modalStats = document.getElementById("modalStats");

  if (openStatsBtn) {
    openStatsBtn.addEventListener("click", () => {

      // Insertar valores reales desde userStats
      document.getElementById("statsModalFavoritos").textContent = userStats.favoritos;
      document.getElementById("statsModalSolicitudes").textContent = userStats.solicitudes;
      document.getElementById("statsModalVisitas").textContent = userStats.visitas;
      document.getElementById("statsModalAdopciones").textContent = userStats.adopciones;

      modalStats.style.display = "block";
    });
  }
});

// Cerrar modal
function cerrarModalStats() {
  document.getElementById("modalStats").style.display = "none";
}

// Cerrar al hacer clic fuera
window.addEventListener("click", (e) => {
  const modalStats = document.getElementById("modalStats");
  if (e.target === modalStats) {
    cerrarModalStats();
  }
});

      /************************************
       *  CONFIGURACIÓN Y VARIABLES GLOBALES
       ************************************/
      const SUPABASE_URL = "https://nzivxplcmbswmdcvtxha.supabase.co";
      const SUPABASE_ANON_KEY = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o";

      const supabaseClient = supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

      // Variables globales
      let currentUser = null;
      let allMascotas = [];
      let filteredMascotas = [];
      let currentPage = 1;
      const itemsPerPage = 8;
      
      // Variables para datos del usuario
      let userFavorites = [];
      let userSolicitudes = [];
      let userVisitas = [];
      let userStats = {
        favoritos: 0,
        solicitudes: 0,
        visitas: 0,
        adopciones: 0
      };

      /************************************
       *  FUNCIONES DE UTILIDAD
       ************************************/
      
      // Mostrar notificación
      function showNotification(message, type = 'info') {
        const notification = document.getElementById('notification');
        const notificationText = document.getElementById('notificationText');
        
        notificationText.textContent = message;
        notification.className = `notification ${type}`;
        notification.classList.add('show');
        
        setTimeout(() => {
          notification.classList.remove('show');
        }, 4000);
      }

      // Función para formatear texto
      function capitalizeFirst(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1);
      }

      // Función para obtener la edad en formato legible
      function getAgeText(edadMeses) {
        if (!edadMeses) return 'Edad no especificada';
        if (edadMeses < 12) {
          return `${edadMeses} ${edadMeses === 1 ? 'mes' : 'meses'}`;
        } else {
          const years = Math.floor(edadMeses / 12);
          const months = edadMeses % 12;
          if (months === 0) {
            return `${years} ${years === 1 ? 'año' : 'años'}`;
          } else {
            return `${years} ${years === 1 ? 'año' : 'años'} y ${months} ${months === 1 ? 'mes' : 'meses'}`;
          }
        }
      }

      // Debounce para búsquedas
      function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
          const later = () => {
            clearTimeout(timeout);
            func(...args);
          };
          clearTimeout(timeout);
          timeout = setTimeout(later, wait);
        };
      }

      // Función para ir al inicio de la página
      function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      /************************************
       *  FUNCIONES DE BASE DE DATOS
       ************************************/
      
      // Cargar favoritos del usuario
      async function cargarFavoritos() {
        if (!currentUser) {
          console.log('No hay usuario para cargar favoritos');
          return;
        }
        
        try {
          console.log('Cargando favoritos para usuario:', currentUser.id);
          
          const { data, error } = await supabaseClient
            .from('favoritos')
            .select('mascota_id')
            .eq('usuario_id', currentUser.id)
            .eq('tipo', 'mascota');

          if (error) {
            console.error('Error cargando favoritos:', error);
            return;
          }

          console.log('Favoritos cargados:', data);
          
          userFavorites = data ? data.map(item => item.mascota_id) : [];
          userStats.favoritos = userFavorites.length;
          
          actualizarEstadisticas();
          actualizarContadores();
          
        } catch (error) {
          console.error('Error cargando favoritos:', error);
        }
      }

      // Guardar favorito
      async function guardarFavorito(mascotaId) {
        if (!currentUser) {
          showNotification('Debes iniciar sesión para guardar favoritos', 'error');
          return false;
        }
        
        try {
          console.log('Guardando favorito:', mascotaId, 'para usuario:', currentUser.id);
          
          const { data, error } = await supabaseClient
            .from('favoritos')
            .insert([
              { 
                usuario_id: currentUser.id, 
                mascota_id: mascotaId,
                tipo: 'mascota',
                creado_en: new Date().toISOString()
              }
            ]);

          if (error) {
            console.error('Error guardando favorito:', error);
            return false;
          }

          console.log('Favorito guardado exitosamente');
          return true;
          
        } catch (error) {
          console.error('Error guardando favorito:', error);
          return false;
        }
      }

      // Eliminar favorito
      async function eliminarFavorito(mascotaId) {
        if (!currentUser) return false;
        
        try {
          console.log('Eliminando favorito:', mascotaId, 'para usuario:', currentUser.id);
          
          const { error } = await supabaseClient
            .from('favoritos')
            .delete()
            .eq('usuario_id', currentUser.id)
            .eq('mascota_id', mascotaId)
            .eq('tipo', 'mascota');

          if (error) {
            console.error('Error eliminando favorito:', error);
            return false;
          }

          console.log('Favorito eliminado exitosamente');
          return true;
          
        } catch (error) {
          console.error('Error eliminando favorito:', error);
          return false;
        }
      }

      // Alternar favorito
      async function toggleFavorite(mascotaId, button) {
        console.log('Toggle favorite llamado para mascota:', mascotaId);
        
        const isFavorite = userFavorites.includes(mascotaId);
        console.log('Es favorito actualmente?', isFavorite);
        
        try {
          if (isFavorite) {
            // Eliminar de favoritos
            const success = await eliminarFavorito(mascotaId);
            if (success) {
              userFavorites = userFavorites.filter(id => id !== mascotaId);
              if (button) button.classList.remove('active');
              showNotification('Mascota eliminada de favoritos', 'info');
              console.log('Favorito eliminado');
            }
          } else {
            // Agregar a favoritos
            const success = await guardarFavorito(mascotaId);
            if (success) {
              userFavorites.push(mascotaId);
              if (button) button.classList.add('active');
              showNotification('Mascota agregada a favoritos', 'success');
              console.log('Favorito agregado');
            }
          }
          
          userStats.favoritos = userFavorites.length;
          actualizarEstadisticas();
          actualizarContadores();
          
          // Actualizar botones en todos los lugares donde aparece esta mascota
          actualizarBotonesFavoritos(mascotaId, !isFavorite);
          
        } catch (error) {
          console.error('Error al actualizar favoritos:', error);
          showNotification('Error al actualizar favoritos', 'error');
        }
      }

      // Actualizar botones de favoritos en toda la página
      function actualizarBotonesFavoritos(mascotaId, isFavorite) {
        // Actualizar en lista principal
        const buttons = document.querySelectorAll(`button[onclick*="${mascotaId}"]`);
        buttons.forEach(button => {
          if (isFavorite) {
            button.classList.add('active');
          } else {
            button.classList.remove('active');
          }
        });
        
        // Actualizar en recomendados
        const recommendedButtons = document.querySelectorAll(`#recommendedSection button[onclick*="${mascotaId}"]`);
        recommendedButtons.forEach(button => {
          if (isFavorite) {
            button.classList.add('active');
          } else {
            button.classList.remove('active');
          }
        });
        
        // Si el modal está abierto, actualizar el botón allí también
        if (document.getElementById('modalMascota').style.display === 'block') {
          const modalButtons = document.querySelectorAll(`#modalContenido button[onclick*="${mascotaId}"]`);
          modalButtons.forEach(button => {
            button.innerHTML = isFavorite ? 
              '<i class="fas fa-heart mr-2"></i> Quitar de favoritos' : 
              '<i class="fas fa-heart mr-2"></i> Agregar a favoritos';
            button.className = `flex-1 py-3 ${isFavorite ? 'bg-pink-600 text-white' : 'bg-pink-100 text-pink-700'} rounded-lg font-medium hover:bg-pink-200 transition-colors`;
          });
        }
      }

      // Cargar solicitudes
      async function cargarSolicitudes() {
        if (!currentUser) return;
        
        try {
          const { data, error } = await supabaseClient
            .from('solicitudes_adopcion')
            .select(`
              id,
              estado,
              mensaje,
              fecha_solicitud,
              mascotas (
                id,
                nombre,
                imagen_url
              )
            `)
            .eq('usuario_id', currentUser.id)
            .order('fecha_solicitud', { ascending: false });

          if (error) {
            console.error('Error cargando solicitudes:', error);
            return;
          }

          userSolicitudes = data || [];
          userStats.solicitudes = userSolicitudes.length;
          actualizarEstadisticas();
          actualizarContadores();
          
          // Actualizar el enlace de solicitudes
          const solicitudesLink = document.getElementById('solicitudesLink');
          if (solicitudesLink) {
            const countElement = document.getElementById('requestsCount');
            if (countElement) {
              countElement.textContent = `${userStats.solicitudes} solicitudes`;
              
              // Hacer que el enlace muestre las solicitudes
              solicitudesLink.href = 'javascript:void(0)';
              solicitudesLink.onclick = function(e) {
                e.preventDefault();
                mostrarMisSolicitudes();
              };
            }
          }
          
        } catch (error) {
          console.error('Error cargando solicitudes:', error);
        }
      }

      // Registrar visita
    async function registrarVisitaMascota(mascotaId) {
  if (!currentUser) return false;

  try {
    const hoy = new Date().toISOString().split("T")[0];

    // ¿Ya se registró hoy esta mascota?
    const { data: existing } = await supabaseClient
      .from("visitas_mascotas")
      .select("id")
      .eq("usuario_id", currentUser.id)
      .eq("mascota_id", mascotaId)
      .gte("fecha_visita", `${hoy}T00:00:00`)
      .lte("fecha_visita", `${hoy}T23:59:59`)
      .maybeSingle();

    if (!existing) {
      // Insertar nueva visita
      const { error } = await supabaseClient
        .from("visitas_mascotas")
        .insert([
          {
            usuario_id: currentUser.id,
            mascota_id: mascotaId,
            fecha_visita: new Date().toISOString()
          }
        ]);

      if (error) {
        console.error("Error insertando visita:", error);
        return false;
      }
    }

    // Actualizar estadísticas en tiempo real
    await cargarVisitasHoy();
    return true;

  } catch (e) {
    console.error("Error registrando visita:", e);
    return false;
  }
}

async function limpiarVisitasAntiguas() {
  if (!currentUser) return;

  // Hace 24 horas exactas
  const hace24h = new Date(Date.now() - 24 * 60 * 60 * 1000).toISOString();

  await supabaseClient
    .from("visitas_mascotas")
    .delete()
    .lt("fecha_visita", hace24h)
    .eq("usuario_id", currentUser.id);
}
async function cargarVisitasHoy() {
  if (!currentUser) return;

  const hoy = new Date().toISOString().split("T")[0];

  const { data, error } = await supabaseClient
    .from("visitas_mascotas")
    .select("mascota_id")
    .eq("usuario_id", currentUser.id)
    .gte("fecha_visita", `${hoy}T00:00:00`)
    .lte("fecha_visita", `${hoy}T23:59:59`);

  if (!error) {
    userVisitas = data.map(v => v.mascota_id);
    userStats.visitas = userVisitas.length;
    actualizarEstadisticas();
  }
}

      /************************************
       *  FUNCIÓN PRINCIPAL DE ADOPCIÓN (CHAT)
       ************************************/
      
      window.iniciarSolicitudAdopcion = async function(mascotaId) {
        console.log('🚀 Iniciando proceso de adopción para mascota:', mascotaId);
        
        if (!currentUser) {
          showNotification('Debes iniciar sesión para solicitar adopción', 'error');
          return;
        }

        // Mostrar modal de formulario de solicitud
        mostrarFormularioSolicitud(mascotaId);
      };

      /************************************
       *  MOSTRAR FORMULARIO DE SOLICITUD
       ************************************/

      function mostrarFormularioSolicitud(mascotaId) {
        const mascota = allMascotas.find(m => m.id === mascotaId);
        if (!mascota) {
          showNotification('Mascota no encontrada', 'error');
          return;
        }

        // Crear modal para formulario de solicitud
        const modalContent = document.getElementById('modalContenido');
        const modalTitulo = document.getElementById('modalTitulo');
        
        modalTitulo.textContent = `Solicitud de Adopción - ${mascota.nombre}`;
        
        modalContent.innerHTML = `
          <div class="mb-6">
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg mb-4">
              <img src="${mascota.imagen_url}" alt="${mascota.nombre}" 
                   class="w-20 h-20 rounded-lg object-cover"
                   onerror="this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
              <div>
                <h3 class="text-lg font-semibold">${mascota.nombre}</h3>
                <p class="text-sm text-gray-600">${mascota.raza} • ${mascota.especie}</p>
                <p class="text-sm text-gray-500">Fundación: ${mascota.fundacion}</p>
              </div>
            </div>
          </div>
          
          <form id="formSolicitudAdopcion">
            <div class="form-group">
              <label class="form-label">Mensaje para la fundación *</label>
              <textarea id="mensajeSolicitud" name="mensaje" class="form-input form-textarea" 
                        placeholder="Cuéntanos por qué quieres adoptar a ${mascota.nombre}, tu experiencia con mascotas, y cualquier información relevante..."
                        required></textarea>
            </div>
            
            <div class="form-group">
              <label class="form-label">Experiencia con mascotas *</label>
              <select id="experienciaMascotas" name="experiencia_mascotas" class="form-input" required>
                <option value="">Selecciona una opción</option>
                <option value="Sin experiencia">Sin experiencia (primera mascota)</option>
                <option value="Poca experiencia">Poca experiencia</option>
                <option value="Experiencia moderada">Experiencia moderada</option>
                <option value="Mucha experiencia">Mucha experiencia</option>
                <option value="Tengo otras mascotas actualmente">Tengo otras mascotas actualmente</option>
              </select>
            </div>
            
            <div class="form-group">
              <label class="form-label">Tipo de vivienda *</label>
              <select id="tipoVivienda" name="tipo_vivienda" class="form-input" required>
                <option value="">Selecciona una opción</option>
                <option value="Casa con patio grande">Casa con patio grande</option>
                <option value="Casa con patio pequeño">Casa con patio pequeño</option>
                <option value="Casa sin patio">Casa sin patio</option>
                <option value="Departamento grande">Departamento grande</option>
                <option value="Departamento pequeño">Departamento pequeño</option>
                <option value="Otro">Otro</option>
              </select>
            </div>
            
            <div class="form-group">
              <label class="form-label">¿Tienes otros animales en casa? *</label>
              <select id="tieneOtrosAnimales" name="tiene_otros_animales" class="form-input" required>
                <option value="">Selecciona una opción</option>
                <option value="true">Sí</option>
                <option value="false">No</option>
              </select>
              <p class="text-xs text-gray-500 mt-1">Si seleccionas "Sí", especifica en el mensaje qué animales tienes</p>
            </div>
            
            <div class="form-group">
              <div class="flex items-center mb-2">
                <input type="checkbox" id="acuerdoEsterilizacion" name="acuerdo_esterilizacion" class="mr-2" required>
                <label class="form-label m-0">¿Está de acuerdo con la esterilización de la mascota? *</label>
              </div>
              <p class="text-sm text-gray-600">La esterilización es un requisito para la adopción en la mayoría de los casos.</p>
            </div>
            
            <div class="form-group">
              <div class="flex items-center mb-2">
                <input type="checkbox" id="acuerdoSeguimiento" name="acuerdo_seguimiento" class="mr-2" required>
                <label class="form-label m-0">¿Está de acuerdo con que la fundación realice un seguimiento? *</label>
              </div>
              <p class="text-sm text-gray-600">La fundación puede contactarte para verificar el bienestar de la mascota.</p>
            </div>
            
            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
              <h4 class="font-semibold text-blue-800 mb-2">📋 Información importante</h4>
              <p class="text-sm text-blue-700">
                Tu solicitud será revisada por la fundación. Ellos se pondrán en contacto contigo 
                a través del chat para coordinar una entrevista y posible visita.
              </p>
            </div>
            
            <div class="mt-8 flex gap-4">
              <button type="button" onclick="cerrarModal()" 
                      class="flex-1 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                Cancelar
              </button>
              <button type="button" onclick="enviarSolicitudAdopcion('${mascotaId}')" 
                      class="flex-1 py-3 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition-colors">
                Enviar Solicitud
              </button>
            </div>
          </form>
        `;
        
        document.getElementById('modalMascota').style.display = 'block';
      }

      /************************************
       *  ENVIAR SOLICITUD DE ADOPCIÓN
       ************************************/

      // ENVIAR SOLICITUD DE ADOPCIÓN (CORREGIDA)
async function enviarSolicitudAdopcion(mascotaId) {
    const mascota = allMascotas.find(m => m.id === mascotaId);
    if (!mascota) {
        showNotification('Mascota no encontrada', 'error');
        return;
    }

    // Validar campos obligatorios
    const mensaje = document.getElementById('mensajeSolicitud').value.trim();
    const experiencia = document.getElementById('experienciaMascotas').value;
    const vivienda = document.getElementById('tipoVivienda').value;
    const tieneOtrosAnimales = document.getElementById('tieneOtrosAnimales').value;
    const acuerdoEsterilizacion = document.getElementById('acuerdoEsterilizacion').checked;
    const acuerdoSeguimiento = document.getElementById('acuerdoSeguimiento').checked;
    
    if (!mensaje || !experiencia || !vivienda || !tieneOtrosAnimales) {
        showNotification('Por favor completa todos los campos obligatorios (*)', 'error');
        return;
    }

    if (!acuerdoEsterilizacion || !acuerdoSeguimiento) {
        showNotification('Debes aceptar los acuerdos de esterilización y seguimiento', 'error');
        return;
    }

    // Mostrar carga
    showNotification('Enviando solicitud de adopción...', 'info');

    try {
        console.log('📝 Creando solicitud de adopción para mascota:', mascotaId);
        console.log('📝 Usuario actual:', currentUser.id);
        console.log('📝 Fundación dueña:', mascota.usuario_id);
        
        // 1. Crear solicitud de adopción en la tabla solicitudes_adopcion
        const solicitudData = {
            usuario_id: currentUser.id,
            mascota_id: mascotaId,
            mensaje: mensaje,
            experiencia_mascotas: experiencia,
            tipo_vivienda: vivienda,
            tiene_otros_animales: tieneOtrosAnimales === 'true',
            acuerdo_esterilizacion: acuerdoEsterilizacion,
            acuerdo_seguimiento: acuerdoSeguimiento,
            estado: 'pendiente',
            fecha_solicitud: new Date().toISOString()
        };

        console.log('📝 Datos de la solicitud:', solicitudData);
        
        const { data: solicitud, error: solicitudError } = await supabaseClient
            .from('solicitudes_adopcion')
            .insert([solicitudData])
            .select()
            .single();

        if (solicitudError) {
            console.error('❌ Error creando solicitud:', solicitudError);
            showNotification(`Error al crear la solicitud: ${solicitudError.message}`, 'error');
            return;
        }

        console.log('✅ Solicitud creada exitosamente:', solicitud);

        // 2. Crear mensaje inicial en la tabla mensajes
        const mensajeContenido = `Nueva solicitud de adopción para ${mascota.nombre}.\n\nMensaje del solicitante: ${mensaje}\n\n📋 Información del solicitante:\n• Experiencia con mascotas: ${experiencia}\n• Tipo de vivienda: ${vivienda}\n• ¿Tiene otros animales?: ${tieneOtrosAnimales === 'true' ? 'Sí' : 'No'}\n• ¿Acuerdo esterilización?: ${acuerdoEsterilizacion ? 'Sí' : 'No'}\n• ¿Acuerdo seguimiento?: ${acuerdoSeguimiento ? 'Sí' : 'No'}`;
        
        console.log('📝 Creando mensaje de chat inicial...');
        
        const { data: mensajeData, error: mensajeError } = await supabaseClient
            .from('mensajes')
            .insert([
                {
                    remitente_id: currentUser.id,
                    destinatario_id: mascota.usuario_id,
                    contenido: mensajeContenido,
                    tipo_conversacion: 'adopcion',
                    referencia_id: mascotaId,
                    leido: false,
                    creado_en: new Date().toISOString()
                }
            ])
            .select()
            .single();

        if (mensajeError) {
            console.error('❌ Error creando mensaje:', mensajeError);
            showNotification('Solicitud creada pero hubo un error con el mensaje inicial', 'warning');
        } else {
            console.log('✅ Mensaje creado exitosamente:', mensajeData);
        }

        // 3. Cerrar modal y mostrar éxito
        cerrarModal();
        showNotification('¡Solicitud enviada exitosamente! La fundación se pondrá en contacto contigo pronto.', 'success');
        
        // 4. Actualizar estadísticas del usuario
        await cargarSolicitudes();
        
        // 5. Esperar un momento y luego redirigir a mensajes
        setTimeout(() => {
            window.location.href = 'mensajes.php';
        }, 2000);

    } catch (error) {
        console.error('❌ Error completo en el proceso de adopción:', error);
        showNotification('Error al enviar la solicitud. Por favor intenta nuevamente.', 'error');
    }
}

      /************************************
       *  MOSTRAR MIS SOLICITUDES
       ************************************/

      function mostrarMisSolicitudes() {
        if (userSolicitudes.length === 0) {
          showNotification('No tienes solicitudes de adopción', 'info');
          return;
        }

        const modalContent = document.getElementById('modalContenido');
        const modalTitulo = document.getElementById('modalTitulo');
        
        modalTitulo.textContent = 'Mis Solicitudes de Adopción';
        
        const solicitudesHTML = userSolicitudes.map(solicitud => {
          const fecha = new Date(solicitud.fecha_solicitud).toLocaleDateString('es-CL');
          let estadoClass = '';
          let estadoIcon = '';
          
          switch(solicitud.estado) {
            case 'pendiente':
              estadoClass = 'bg-yellow-100 text-yellow-800';
              estadoIcon = '⏳';
              break;
            case 'aprobada':
              estadoClass = 'bg-green-100 text-green-800';
              estadoIcon = '✅';
              break;
            case 'rechazada':
              estadoClass = 'bg-red-100 text-red-800';
              estadoIcon = '❌';
              break;
            case 'cancelada':
              estadoClass = 'bg-gray-100 text-gray-800';
              estadoIcon = '❌';
              break;
            default:
              estadoClass = 'bg-gray-100 text-gray-800';
              estadoIcon = '❓';
          }
          
          return `
            <div class="p-4 border border-gray-200 rounded-lg mb-4">
              <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-3">
                  <img src="${solicitud.mascotas?.imagen_url || 'https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80'}"
                       class="w-12 h-12 rounded-lg object-cover"
                       onerror="this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80'">
                  <div>
                    <h4 class="font-semibold">${solicitud.mascotas?.nombre || 'Mascota'}</h4>
                    <p class="text-sm text-gray-600">Solicitado el ${fecha}</p>
                  </div>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-medium ${estadoClass}">
                  ${estadoIcon} ${solicitud.estado.charAt(0).toUpperCase() + solicitud.estado.slice(1)}
                </span>
              </div>
              ${solicitud.mensaje ? `
                <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                  <p class="text-sm text-gray-700 line-clamp-3">${solicitud.mensaje}</p>
                </div>
              ` : ''}
              <p class="text-sm text-gray-600 mt-3">
                ${solicitud.estado === 'pendiente' ? '⏳ En revisión por la fundación' : 
                  solicitud.estado === 'aprobada' ? '✅ ¡Solicitud aprobada! Contacta a la fundación para coordinar' :
                  solicitud.estado === 'rechazada' ? '❌ Solicitud no aprobada por la fundación' :
                  '❌ Solicitud cancelada'}
              </p>
            </div>
          `;
        }).join('');
        
        modalContent.innerHTML = `
          <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Historial de solicitudes</h3>
            ${solicitudesHTML}
          </div>
          
          <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">💡 ¿Qué sigue?</h4>
            <ul class="text-sm text-blue-700 space-y-1">
              <li>• Revisa tus mensajes para ver las respuestas de las fundaciones</li>
              <li>• Las fundaciones suelen responder en 1-3 días hábiles</li>
              <li>• Puedes ver el estado de cada solicitud en esta sección</li>
              <li>• Si una solicitud es aprobada, la fundación se pondrá en contacto contigo</li>
            </ul>
          </div>
          
          <div class="mt-6 text-center">
            <a href="mensajes.php" 
               class="inline-block px-6 py-3 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition-colors">
              <i class="fas fa-comments mr-2"></i> Ir a Mis Mensajes
            </a>
          </div>
        `;
        
        document.getElementById('modalMascota').style.display = 'block';
      }

      /************************************
       *  FUNCIONES DE GESTIÓN DE MASCOTAS
       ************************************/
      
      // Cargar todas las mascotas
      async function cargarMascotas() {
        try {
          console.log('🔍 Cargando mascotas desde Supabase...');
          
          const { data, error } = await supabaseClient
            .from('mascotas')
            .select(`
              *,
              usuarios:usuario_id (
                nombre_organizacion,
                email,
                telefono,
                direccion,
                comuna,
                region
              )
            `)
            .eq('estado', 'disponible');

          if (error) throw error;

          if (!data || data.length === 0) {
            document.getElementById('loaderMascotas').classList.add('hidden');
            document.getElementById('noResultsMascotas').classList.remove('hidden');
            showNotification('No hay mascotas disponibles en este momento', 'info');
            return;
          }

          allMascotas = data.map(mascota => {
            const fundacionInfo = mascota.usuarios || {};
            
            return {
              id: mascota.id,
              nombre: mascota.nombre || 'Sin nombre',
              especie: mascota.especie || 'desconocida',
              raza: mascota.raza || 'Mestizo',
              edad_meses: mascota.edad_meses || 0,
              genero: mascota.sexo || 'desconocido',
              tamaño: mascota.tamaño || 'mediano',
              descripcion: mascota.descripcion || 'Esta mascota está buscando un hogar amoroso.',
              imagen_url: mascota.imagen_url || 'https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
              fundacion: fundacionInfo.nombre_organizacion || 'Fundación de Rescate',
              salud: mascota.salud || 'Salud buena',
              personalidad: Array.isArray(mascota.personalidad) ? mascota.personalidad : ['cariñoso', 'juguetón'],
              requisitos: Array.isArray(mascota.requisitos) ? mascota.requisitos : ['Hogar amoroso'],
              ubicacion: `${fundacionInfo.comuna || ''}, ${fundacionInfo.region || ''}`.trim() || 'Ubicación no especificada',
              usuario_id: mascota.usuario_id
            };
          });

          filteredMascotas = [...allMascotas];
          
          mostrarMascotasPagina(1);
          
          document.getElementById('loaderMascotas').classList.add('hidden');
          document.getElementById('listaMascotas').classList.remove('hidden');
          
          actualizarContadores();
          cargarMascotasRecomendadas();
          
        } catch (error) {
          console.error('❌ Error cargando mascotas:', error);
          showNotification('Error al cargar las mascotas', 'error');
          document.getElementById('loaderMascotas').classList.add('hidden');
          document.getElementById('noResultsMascotas').classList.remove('hidden');
        }
      }

      // Cargar mascotas recomendadas
      function cargarMascotasRecomendadas() {
        if (allMascotas.length === 0) return;
        
        const recomendadas = allMascotas.slice(0, 3);
        const container = document.getElementById('recommendedSection');
        
        container.innerHTML = recomendadas.map(mascota => {
          const edadTexto = getAgeText(mascota.edad_meses);
          const isFavorite = userFavorites.includes(mascota.id);
          
          return `
            <div class="card">
              <div class="relative overflow-hidden">
                <img src="${mascota.imagen_url}" alt="${mascota.nombre}" 
                     class="pet-image"
                     onerror="this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                <span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'} absolute top-3 left-3">
                  ${mascota.especie}
                </span>
                <span class="match-badge">Recomendado</span>
                <button class="favorite-btn ${isFavorite ? 'active' : ''}" 
                        onclick="toggleFavorite('${mascota.id}', this)">
                  <i class="fas fa-heart"></i>
                </button>
              </div>
              <div class="p-5">
                <h3 class="text-xl font-bold text-gray-800 mb-2">${mascota.nombre}</h3>
                <div class="flex justify-between text-sm text-gray-600 mb-3">
                  <span>${mascota.raza}</span>
                  <span>${edadTexto}</span>
                </div>
                <p class="text-sm text-gray-600 mb-4 line-clamp-2">${mascota.descripcion}</p>
                <div class="flex justify-between items-center">
                  <span class="text-sm font-semibold ${mascota.genero === 'macho' ? 'text-blue-600' : 'text-pink-600'}">
                    ${mascota.genero === 'macho' ? '♂ Macho' : '♀ Hembra'} • ${mascota.tamaño}
                  </span>
                  <button class="btn-primary px-4 py-2 rounded-lg text-sm font-medium" onclick="verMascota('${mascota.id}')">
                    Conocer más
                  </button>
                </div>
              </div>
            </div>
          `;
        }).join('');
      }

      // Mostrar mascotas con paginación
      function mostrarMascotasPagina(page) {
        currentPage = page;
        const startIndex = (page - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const mascotasPagina = filteredMascotas.slice(startIndex, endIndex);
        
        mostrarMascotas(mascotasPagina);
        actualizarPaginacion();
      }

      // Mostrar mascotas en la interfaz
      function mostrarMascotas(mascotasFiltradas) {
        const contenedor = document.getElementById('listaMascotas');
        
        if (!mascotasFiltradas || mascotasFiltradas.length === 0) {
          document.getElementById('noResultsMascotas').classList.remove('hidden');
          contenedor.classList.add('hidden');
          document.getElementById('paginationContainer').classList.add('hidden');
          return;
        }
        
        document.getElementById('noResultsMascotas').classList.add('hidden');
        contenedor.classList.remove('hidden');
        document.getElementById('paginationContainer').classList.remove('hidden');
        
        contenedor.innerHTML = mascotasFiltradas.map(mascota => {
          const isFavorite = userFavorites.includes(mascota.id);
          const edadTexto = getAgeText(mascota.edad_meses);
          
          return `
            <div class="card">
              <div class="relative overflow-hidden">
                <img src="${mascota.imagen_url}" 
                     alt="${mascota.nombre}" 
                     class="pet-image"
                     onerror="this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                <span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'} absolute top-3 left-3">
                  ${mascota.especie}
                </span>
                <button class="favorite-btn ${isFavorite ? 'active' : ''}" 
                        onclick="toggleFavorite('${mascota.id}', this)">
                  <i class="fas fa-heart"></i>
                </button>
              </div>
              <div class="p-5">
                <h3 class="text-xl font-bold text-gray-800 mb-2">${mascota.nombre}</h3>
                <div class="flex justify-between text-sm text-gray-600 mb-3">
                  <span>${mascota.raza}</span>
                  <span>${edadTexto}</span>
                </div>
                <p class="text-sm text-gray-600 mb-4 line-clamp-2">${mascota.descripcion}</p>
                <div class="flex justify-between items-center">
                  <span class="text-sm font-semibold ${mascota.genero === 'macho' ? 'text-blue-600' : 'text-pink-600'}">
                    ${mascota.genero === 'macho' ? '♂ Macho' : '♀ Hembra'} • ${mascota.tamaño}
                  </span>
                  <button class="btn-primary px-4 py-2 rounded-lg text-sm font-medium" onclick="verMascota('${mascota.id}')">
                    Conocer más
                  </button>
                </div>
                <div class="mt-3 text-xs text-gray-500">
                  <i class="fas fa-home mr-1"></i> ${mascota.fundacion}
                </div>
              </div>
            </div>
          `;
        }).join('');
      }

      // Actualizar paginación
      function actualizarPaginacion() {
        const totalPages = Math.ceil(filteredMascotas.length / itemsPerPage);
        const pageNumbersContainer = document.getElementById('pageNumbers');
        const prevBtn = document.getElementById('prevPage');
        const nextBtn = document.getElementById('nextPage');
        
        if (!pageNumbersContainer || !prevBtn || !nextBtn) return;
        
        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages;
        
        pageNumbersContainer.innerHTML = '';
        
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, startPage + 4);
        
        if (endPage - startPage < 4) {
          startPage = Math.max(1, endPage - 4);
        }
        
        for (let i = startPage; i <= endPage; i++) {
          const pageBtn = document.createElement('button');
          pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
          pageBtn.textContent = i;
          pageBtn.addEventListener('click', () => mostrarMascotasPagina(i));
          pageNumbersContainer.appendChild(pageBtn);
        }
      }

      // Filtrar mascotas
      function filtrarMascotas() {
        const especie = document.getElementById('filtroEspecie').value;
        const tamaño = document.getElementById('filtroTamaño').value;
        const edad = document.getElementById('filtroEdad').value;
        const genero = document.getElementById('filtroGenero').value;
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        
        filteredMascotas = allMascotas.filter(mascota => {
          if (especie && mascota.especie !== especie) return false;
          if (tamaño && mascota.tamaño !== tamaño) return false;
          if (genero && mascota.genero !== genero) return false;
          
          if (searchTerm) {
            const searchFields = [
              mascota.nombre,
              mascota.raza,
              mascota.descripcion,
              mascota.fundacion
            ].join(' ').toLowerCase();
            
            if (!searchFields.includes(searchTerm)) return false;
          }
          
          if (edad) {
            const edadMeses = mascota.edad_meses;
            if (edad === 'cachorro' && edadMeses >= 12) return false;
            if (edad === 'joven' && (edadMeses < 12 || edadMeses >= 36)) return false;
            if (edad === 'adulto' && (edadMeses < 36 || edadMeses >= 84)) return false;
            if (edad === 'senior' && edadMeses < 84) return false;
          }
          
          return true;
        });
        
        mostrarMascotasPagina(1);
      }

      // Actualizar contadores
      function actualizarContadores() {
        const favoritesCount = document.getElementById('favoritesCount');
        const requestsCount = document.getElementById('requestsCount');
        
        if (favoritesCount) {
          favoritesCount.textContent = `${userFavorites.length} mascotas`;
        }
        if (requestsCount) {
          const solicitudesPendientes = userSolicitudes.filter(s => s.estado === 'pendiente').length;
          requestsCount.textContent = `${userSolicitudes.length} solicitudes (${solicitudesPendientes} pendientes)`;
        }
      }

      // Actualizar estadísticas
      function actualizarEstadisticas() {
        document.getElementById('statsFavoritos').textContent = userStats.favoritos;
        document.getElementById('statsSolicitudes').textContent = userStats.solicitudes;
        document.getElementById('statsVisitas').textContent = userStats.visitas;
        document.getElementById('statsadopciones').textContent = userStats.adopciones;
      }

      /************************************
       *  FUNCIONES DE GESTIÓN DE USUARIO
       ************************************/
      
      // Cargar datos del usuario
      async function cargarUsuario() {
        try {
          // Usar el ID de usuario de la sesión PHP
          const usuarioId = "<?php echo $usuarioId; ?>";
          
          if (!usuarioId) {
            console.error('No hay ID de usuario en la sesión');
            window.location.href = "login.php";
            return;
          }

          console.log('🔄 Cargando usuario con ID:', usuarioId);

          const { data, error } = await supabaseClient
            .from("usuarios")
            .select("*")
            .eq("id", usuarioId)
            .single();

          if (error) {
            console.error("Error cargando usuario:", error);
            // Usar datos básicos del usuario desde la sesión
            currentUser = {
              id: usuarioId,
              nombre: 'Usuario',
              email: 'usuario@example.com'
            };
            document.getElementById("welcomeTitle").textContent = "Hola 👋";
          } else {
            currentUser = data;
            document.getElementById("welcomeTitle").textContent = `Hola ${data.nombre || 'Usuario'} 👋`;
            console.log('✅ Usuario cargado:', data);
          }

          // Cargar datos del usuario
          await cargarFavoritos();
          await cargarSolicitudes();
          await cargarVisitasHoy();


        } catch (error) {
          console.error("Error inesperado:", error);
          // En caso de error, usar datos básicos
          currentUser = {
            id: "<?php echo $usuarioId; ?>",
            nombre: 'Usuario',
            email: 'usuario@example.com'
          };
        }
      }

      /************************************
       *  FUNCIONES DE VISUALIZACIÓN DE MASCOTAS
       ************************************/

      // Ver mascota
      function verMascota(id) {
        const mascota = allMascotas.find(m => m.id === id);
        if (!mascota) {
          showNotification('Mascota no encontrada', 'error');
          return;
        }
        
        registrarVisitaMascota(id);
        mostrarDetallesMascota(mascota);
      }

      // Mostrar detalles de mascota en modal
      function mostrarDetallesMascota(mascota) {
        const edadTexto = getAgeText(mascota.edad_meses);
        const isFavorite = userFavorites.includes(mascota.id);
        
        const modalContenido = document.getElementById('modalContenido');
        const modalTitulo = document.getElementById('modalTitulo');
        
        modalTitulo.textContent = `Conoce a ${mascota.nombre}`;
        
        modalContenido.innerHTML = `
          <div class="pet-details-grid">
            <div>
              <img src="${mascota.imagen_url}" alt="${mascota.nombre}" 
                   class="pet-image-large"
                   onerror="this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
            </div>
            <div class="pet-info">
              <h3 class="text-2xl font-bold text-gray-800 mb-4">${mascota.nombre}</h3>
              
              <div class="info-item">
                <span class="info-label">Especie:</span>
                <span class="info-value">${capitalizeFirst(mascota.especie)}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Raza:</span>
                <span class="info-value">${mascota.raza}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Edad:</span>
                <span class="info-value">${edadTexto}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Género:</span>
                <span class="info-value">${mascota.genero === 'macho' ? '♂ Macho' : '♀ Hembra'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Tamaño:</span>
                <span class="info-value">${capitalizeFirst(mascota.tamaño)}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Fundación:</span>
                <span class="info-value">${mascota.fundacion || 'Fundación de Rescate'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Ubicación:</span>
                <span class="info-value">${mascota.ubicacion || 'Ubicación no especificada'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Estado de salud:</span>
                <span class="info-value">${capitalizeFirst(mascota.salud) || 'Buena'}</span>
              </div>
            </div>
          </div>
          
          <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-2">Descripción</h4>
            <p class="text-gray-600">${mascota.descripcion || 'Esta mascota está buscando un hogar amoroso.'}</p>
          </div>
          
          ${mascota.personalidad && mascota.personalidad.length > 0 ? `
          <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-2">Personalidad</h4>
            <div class="flex flex-wrap gap-2">
              ${Array.isArray(mascota.personalidad) ? mascota.personalidad.map(trait => `
                <span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'}">
                  ${trait}
                </span>
              `).join('') : '<span class="text-gray-600">No especificada</span>'}
            </div>
          </div>
          ` : ''}
          
          ${mascota.requisitos && mascota.requisitos.length > 0 ? `
          <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-2">Requisitos de adopción</h4>
            <div class="flex flex-wrap gap-2">
              ${Array.isArray(mascota.requisitos) ? mascota.requisitos.map(req => `
                <span class="tag tag-other">${req}</span>
              `).join('') : '<span class="text-gray-600">No especificados</span>'}
            </div>
          </div>
          ` : ''}
          
          <div class="adoption-steps">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Proceso de adopción</h4>
            
            <div class="step">
              <div class="step-number">1</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">Expresa tu interés</p>
                <p class="text-sm text-gray-600">Haz clic en "Iniciar Chat de Adopción" para contactar a la fundación</p>
              </div>
            </div>
            
            <div class="step">
              <div class="step-number">2</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">Entrevista con la fundación</p>
                <p class="text-sm text-gray-600">La fundación se pondrá en contacto contigo a través del chat</p>
              </div>
            </div>
            
            <div class="step">
              <div class="step-number">3</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">Conoce a la mascota</p>
                <p class="text-sm text-gray-600">Coordina una visita para conocer a tu posible nuevo compañero</p>
              </div>
            </div>
            
            <div class="step">
              <div class="step-number">4</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">¡Bienvenido a casa!</p>
                <p class="text-sm text-gray-600">Firma el contrato y lleva a tu nuevo amigo a casa</p>
              </div>
            </div>
          </div>
          
          <div class="flex gap-4 mt-8">
            <button class="flex-1 py-3 bg-indigo-100 text-indigo-700 rounded-lg font-medium hover:bg-indigo-200 transition-colors" 
                    onclick="compartirMascota('${mascota.id}')">
              <i class="fas fa-share-alt mr-2"></i> Compartir
            </button>
            <button class="flex-1 py-3 ${isFavorite ? 'bg-pink-600 text-white' : 'bg-pink-100 text-pink-700'} rounded-lg font-medium hover:bg-pink-200 transition-colors" 
                    onclick="toggleFavorite('${mascota.id}', this)">
              <i class="fas fa-heart mr-2"></i> ${isFavorite ? 'Quitar de favoritos' : 'Agregar a favoritos'}
            </button>
          </div>
          
          <div class="mt-8 text-center">
            <button class="btn-primary px-8 py-4 rounded-lg font-medium text-lg" 
                    onclick="iniciarSolicitudAdopcion('${mascota.id}')">
              <i class="fas fa-comments mr-2"></i> Iniciar Chat de Adopción
            </button>
            <p class="text-sm text-gray-600 mt-2">Te contactaremos a través del chat para guiarte en el proceso</p>
          </div>
        `;
        
        document.getElementById('modalMascota').style.display = 'block';
      }


async function obtenerOCrearChat(user1, user2, adoption_id) {

    // 1. Buscar chat existente
    const { data: chatExistente, error: errorBusqueda } = await supabaseClient
        .from("chats")
        .select("*")
        .eq("user1", user1)
        .eq("user2", user2)
        .eq("adoption_id", adoption_id)
        .maybeSingle();

    if (chatExistente) {
        console.log("Chat existente encontrado:", chatExistente);
        return chatExistente.id;
    }

    // Buscar en orden invertido
    const { data: chatExistente2 } = await supabaseClient
        .from("chats")
        .select("*")
        .eq("user1", user2)
        .eq("user2", user1)
        .eq("adoption_id", adoption_id)
        .maybeSingle();

    if (chatExistente2) {
        console.log("Chat existente invertido:", chatExistente2);
        return chatExistente2.id;
    }

    // 2. Crear chat si no existe
    const { data: nuevoChat, error: errorInsert } = await supabaseClient
        .from("chats")
        .insert({
            user1,
            user2,
            adoption_id
        })
        .select()
        .single();

    if (errorInsert) {
        console.error("Error creando chat:", errorInsert);
        return null;
    }

    console.log("Chat creado:", nuevoChat);
    return nuevoChat.id;
}


      // Compartir mascota
      function compartirMascota(mascotaId) {
        const mascota = allMascotas.find(m => m.id === mascotaId);
        if (!mascota) return;
        
        const shareText = `¡Mira a ${mascota.nombre} en PetConnect! Un ${mascota.especie} ${mascota.genero === 'macho' ? '' : 'a'} que busca un hogar amoroso.`;
        const shareUrl = window.location.href;
        
        if (navigator.share) {
          navigator.share({
            title: `Adopta a ${mascota.nombre}`,
            text: shareText,
            url: shareUrl
          });
        } else {
          navigator.clipboard.writeText(`${shareText} ${shareUrl}`).then(() => {
            showNotification('Enlace copiado al portapapeles', 'success');
          });
        }
      }

      // Cerrar modal
      function cerrarModal() {
        document.getElementById('modalMascota').style.display = 'none';
      }

      /************************************
       *  FUNCIONES DE FUNDACIONES
       ************************************/
      
      // Cargar fundaciones cercanas
      function cargarFundacionesCercanas() {
        const fundaciones = [
          {
            id: 1,
            nombre: "Patitas Felices",
            direccion: "Av. Principal 123, Tu Ciudad",
            telefono: "+1 234 567 890",
            email: "info@patitasfelices.org",
            imagen: "https://images.unsplash.com/photo-1559136558-0d1a6d2b8b6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
            distancia: "2.3 km"
          }
        ];
        
        const container = document.getElementById('listaFundaciones');
        if (!container) return;
        
        container.innerHTML = fundaciones.map(fundacion => `
          <div class="card">
            <div class="p-5">
              <div class="flex items-center mb-4">
                <img src="${fundacion.imagen}" alt="${fundacion.nombre}" class="w-16 h-16 rounded-full object-cover mr-4">
                <div>
                  <h3 class="font-semibold text-lg text-gray-800">${fundacion.nombre}</h3>
                  <div class="flex items-center text-gray-600 text-sm">
                    <i class="fas fa-map-marker-alt mr-1"></i>
                    ${fundacion.direccion}
                    <span class="ml-2 bg-gray-100 px-2 py-1 rounded-full text-xs">${fundacion.distancia}</span>
                  </div>
                </div>
              </div>
              <div class="flex justify-between items-center">
                <a href="tel:${fundacion.telefono}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                  <i class="fas fa-phone mr-1"></i> Llamar
                </a>
                <a href="mailto:${fundacion.email}" class="text-gray-600 hover:text-gray-800 text-sm">
                  <i class="fas fa-envelope mr-1"></i> Email
                </a>
                <button class="text-green-600 hover:text-green-800 text-sm">
                  <i class="fas fa-directions mr-1"></i> Cómo llegar
                </button>
              </div>
            </div>
          </div>
        `).join('');
      }

      /************************************
       *  INICIALIZACIÓN
       ************************************/

      document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ DOM completamente cargado - Solo una vez');
        
        // Configurar dropdown del perfil
        const perfilBtn = document.getElementById('perfilBtn');
        const perfilMenu = document.getElementById('perfilMenu');
        const logoutBtn = document.getElementById('logoutBtn');

        if (perfilBtn && perfilMenu) {
          console.log('✅ Elementos del dropdown encontrados');
          
          perfilBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            perfilMenu.classList.toggle('hidden');
          });

          document.addEventListener('click', function(e) {
            if (!perfilBtn.contains(e.target) && !perfilMenu.contains(e.target)) {
              perfilMenu.classList.add('hidden');
            }
          });

          perfilMenu.addEventListener('click', function(e) {
            e.stopPropagation();
          });

          if (logoutBtn) {
            logoutBtn.addEventListener('click', function() {
              window.location.href = 'logout.php';
            });
          }
        }
        
        // Cargar datos
        cargarUsuario();
        cargarMascotas();
        cargarFundacionesCercanas();
        
        // Configurar eventos de filtros
        document.getElementById('aplicarFiltros').addEventListener('click', filtrarMascotas);
        document.getElementById('limpiarFiltros').addEventListener('click', () => {
          document.getElementById('filtroEspecie').value = '';
          document.getElementById('filtroTamaño').value = '';
          document.getElementById('filtroEdad').value = '';
          document.getElementById('filtroGenero').value = '';
          document.getElementById('searchInput').value = '';
          filteredMascotas = [...allMascotas];
          mostrarMascotasPagina(1);
        });
        
        document.getElementById('resetBusqueda').addEventListener('click', () => {
          document.getElementById('filtroEspecie').value = '';
          document.getElementById('filtroTamaño').value = '';
          document.getElementById('filtroEdad').value = '';
          document.getElementById('filtroGenero').value = '';
          document.getElementById('searchInput').value = '';
          filteredMascotas = [...allMascotas];
          mostrarMascotasPagina(1);
        });
        
        // Búsqueda en tiempo real
        document.getElementById('searchInput').addEventListener('input', debounce(filtrarMascotas, 300));
        
        // Configurar paginación
        document.getElementById('prevPage').addEventListener('click', () => {
          if (currentPage > 1) mostrarMascotasPagina(currentPage - 1);
        });
        
        document.getElementById('nextPage').addEventListener('click', () => {
          const totalPages = Math.ceil(filteredMascotas.length / itemsPerPage);
          if (currentPage < totalPages) mostrarMascotasPagina(currentPage + 1);
        });
        
        // Configurar cierre del modal
        const closeModalBtn = document.querySelector('#modalMascota .close-modal');
        if (closeModalBtn) {
          closeModalBtn.addEventListener('click', cerrarModal);
        }
        
        // Cerrar modal al hacer clic fuera
        window.addEventListener('click', (e) => {
          if (e.target === document.getElementById('modalMascota')) {
            cerrarModal();
          }
          if (e.target === document.getElementById('modalChat')) {
            if (typeof cerrarModalChat === 'function') {
              cerrarModalChat();
            }
          }
        });
        
        // Configurar enlaces de navegación
        document.getElementById('explorarLink').addEventListener('click', (e) => {
          e.preventDefault();
          document.getElementById('mascotas').scrollIntoView({ behavior: 'smooth' });
        });
        
        document.getElementById('favoritesLink').addEventListener('click', (e) => {
          e.preventDefault();
          if (userFavorites.length === 0) {
            showNotification('No tienes mascotas en favoritos', 'info');
            return;
          }
          filteredMascotas = allMascotas.filter(m => userFavorites.includes(m.id));
          mostrarMascotasPagina(1);
          document.getElementById('mascotas').scrollIntoView({ behavior: 'smooth' });
        });
        
        document.getElementById('solicitudesLink').addEventListener('click', (e) => {
          e.preventDefault();
          mostrarMisSolicitudes();
        });
        
        // Configurar menú móvil
       const mobileBtn = document.getElementById("mobileMenuBtn");
const mobileMenu = document.getElementById("mobileMenu");

mobileBtn.addEventListener("click", () => {
    if (mobileMenu.classList.contains("hidden")) {
        // Mostrar menú
        mobileMenu.classList.remove("hidden");

        // Reiniciar animación para que SÍ se ejecute
        mobileMenu.classList.remove("animate-slide-down");
        void mobileMenu.offsetWidth; // <- magia: fuerza un reflow
        mobileMenu.classList.add("animate-slide-down");
    } else {
        // Ocultar menú
        mobileMenu.classList.add("hidden");
    }
});


        if (logoutBtnMobile) {
          logoutBtnMobile.addEventListener("click", function() {
            window.location.href = 'logout.php';
          });
        }
      });
      
    </script>

</body>
</html> 