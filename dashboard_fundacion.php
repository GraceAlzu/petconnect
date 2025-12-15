<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$usuarioId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Fundación - PetConnect</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --primary: #8B5CF6;
      --secondary: #10B981;
      --accent: #F59E0B;
      --light: #F8FAFC;
      --dark: #1E293B;
    }
    
    body {
      font-family: 'Inter', sans-serif;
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
    
    .btn-secondary {
      background: linear-gradient(135deg, var(--secondary), #059669);
      color: white;
      transition: all 0.3s ease;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    
    .btn-secondary:hover {
      background: linear-gradient(135deg, #059669, #047857);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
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
    
    .tag-adopted {
      background: linear-gradient(135deg, #F59E0B, #D97706);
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
    
    .form-select {
      width: 100%;
      padding: 12px 16px;
      border: 1px solid #D1D5DB;
      border-radius: 10px;
      font-size: 16px;
      transition: all 0.3s ease;
      background-color: white;
    }
    
    .form-select:focus {
      outline: none;
      border-color: #8B5CF6;
      box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }
    
    .action-buttons {
      display: flex;
      gap: 12px;
      margin-top: 16px;
    }
    
    .action-btn {
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    
    .action-btn.edit {
      background-color: #3B82F6;
      color: white;
    }
    
    .action-btn.edit:hover {
      background-color: #2563EB;
    }
    
    .action-btn.delete {
      background-color: #EF4444;
      color: white;
    }
    
    .action-btn.delete:hover {
      background-color: #DC2626;
    }
    
    .action-btn.status {
      background-color: #10B981;
      color: white;
    }
    
    .action-btn.status:hover {
      background-color: #059669;
    }
    
    .action-btn.view {
      background-color: #8B5CF6;
      color: white;
    }
    
    .action-btn.view:hover {
      background-color: #7C3AED;
    }
    
    .status-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-left: 8px;
    }
    
    .status-available {
      background-color: #DCFCE7;
      color: #166534;
    }
    
    .status-adopted {
      background-color: #FEF3C7;
      color: #92400E;
    }
    
    .status-pending {
      background-color: #DBEAFE;
      color: #1E40AF;
    }
    
    @keyframes fade {
      from { opacity: 0; transform: translateY(-5px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade {
      animation: fade 0.25s ease-out;
    }
    
    .image-upload-container {
      border: 2px dashed #D1D5DB;
      border-radius: 12px;
      padding: 40px;
      text-align: center;
      transition: all 0.3s ease;
      cursor: pointer;
    }
    
    .image-upload-container:hover {
      border-color: #8B5CF6;
      background-color: #F8FAFC;
    }
    
    .image-upload-container.dragover {
      border-color: #8B5CF6;
      background-color: #EDE9FE;
    }
    
    .image-preview {
      max-width: 100%;
      max-height: 200px;
      border-radius: 12px;
      margin-top: 16px;
      display: none;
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
<header class="header-gradient shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative">
        <!-- LOGO -->
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-white/30 flex items-center justify-center backdrop-blur-md">
                <img src="logo3.png" alt="Logo" class="w-10 h-10">
            </div>
            <h1 class="text-2xl font-extrabold text-white drop-shadow-sm">PetConnect</h1>
        </div>

        <!-- NAV CENTRADO -->
        <nav class="hidden md:flex gap-10 items-center absolute left-1/2 transform -translate-x-1/2">
            <a href="dashboard_fundacion.php#mascotas" class="nav-link text-white/90 hover:text-white transition font-medium">Adoptar</a>
            <a href="marketplace.php" class="nav-link text-white/90 hover:text-white transition font-medium">Marketplace</a>
         
        </nav>

        <!-- MENÚ DERECHA -->
        <div class="flex items-center gap-4">
            <!-- MIS MENSAJES (Activo) -->
            <a href="mensajes.php" class="relative hidden md:flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 text-white shadow-sm border border-white/30 transition-all">
                <i class="fas fa-comments"></i>
                Mis Mensajes
                <span id="unreadBadge" class="notification-badge hidden">0</span>
            </a>

            <!-- PERFIL DROPDOWN -->
            <div class="relative hidden md:flex">
                <button id="perfilBtn" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white shadow-sm border border-white/20 transition-all">
                    <i class="fas fa-user"></i>
                    Perfil
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div id="perfilMenu" class="absolute right-0 mt-12 w-52 bg-white backdrop-blur-xl border border-white/30 rounded-xl shadow-2xl p-2 hidden animate-fade z-50">
                    <a href="perfil.php" class="w-full text-left px-3 py-2 rounded-lg text-gray-700 hover:bg-purple-50 flex items-center gap-2">
                        <i class="fas fa-user-circle"></i> Ver Perfil
                    </a>
                    <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-lg text-red-500 hover:bg-red-50 flex items-center gap-2 border-t border-gray-100 mt-1 pt-2">
                        <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                    </button>
                </div>
            </div>

            <button class="md:hidden text-white">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>
</header>

  <!-- CONTENIDO -->
  <div class="max-w-7xl mx-auto mt-10 px-4">

    <!-- SALUDO -->
    <div class="welcome-container">
      <h2 id="welcomeTitle" class="text-4xl font-bold text-gray-800 mb-2">
        Hola 👋
      </h2>
      <p class="text-gray-600 text-lg mb-6">Bienvenido a tu panel de fundación en PetConnect. Aquí puedes gestionar las mascotas disponibles para adopción.</p>
      
      <!-- ESTADÍSTICAS DE LA FUNDACIÓN -->
      <div class="mb-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Estadísticas de tu Fundación 🐾</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <div class="stats-card">
            <div class="stats-number" id="statsTotalMascotas">0</div>
            <div class="text-sm text-gray-600">Total Mascotas</div>
          </div>
          <div class="stats-card">
            <div class="stats-number" id="statsDisponibles">0</div>
            <div class="text-sm text-gray-600">Disponibles</div>
          </div>
          <div class="stats-card">
            <div class="stats-number" id="statsAdoptadas">0</div>
            <div class="text-sm text-gray-600">Adoptadas</div>
          </div>
          <div class="stats-card">
            <div class="stats-number" id="statsSolicitudes">0</div>
            <div class="text-sm text-gray-600">Solicitudes</div>
          </div>
        </div>
      </div>

      <!-- ACCIONES RÁPIDAS -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <button onclick="abrirModalNuevaMascota()" class="btn-primary px-6 py-3 rounded-lg font-medium">
          <i class="fas fa-plus mr-2"></i> Agregar Mascota
        </button>

        <a href="#misMascotas" class="quick-action-card">
          <i class="fas fa-paw text-5xl text-green-500 mb-4"></i>
          <h3 class="font-semibold text-lg text-gray-800">Gestionar Mascotas</h3>
          <p class="text-gray-600 text-sm mt-2">Administra las mascotas de tu fundación</p>
          <span id="mascotasCount" class="text-xs text-gray-500 mt-2 block">0 mascotas</span>
        </a>

        <a href="#solicitudes" class="quick-action-card">
          <i class="fas fa-clipboard-list text-5xl text-blue-500 mb-4"></i>
          <h3 class="font-semibold text-lg text-gray-800">Ver Solicitudes</h3>
          <p class="text-gray-600 text-sm mt-2">Revisa las solicitudes de adopción recibidas</p>
          <span id="solicitudesCount" class="text-xs text-gray-500 mt-2 block">0 solicitudes</span>
        </a>
      </div>
    </div>

    <!-- MIS MASCOTAS -->
    <section id="misMascotas" class="mb-16">
      <div class="flex justify-between items-center mb-8">
        <div>
          <h3 class="section-title">Mis Mascotas 🐾</h3>
          <p class="section-subtitle">Gestiona las mascotas disponibles para adopción en tu fundación</p>
        </div>
        <button onclick="abrirModalNuevaMascota()" class="btn-primary px-6 py-3 rounded-lg font-medium">
          <i class="fas fa-plus mr-2"></i> Agregar Mascota
        </button>
      </div>

      <!-- FILTROS -->
      <div class="filter-section">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <!-- Filtro por especie -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Especie</label>
            <select id="filtroEspecie" class="form-select">
              <option value="">Todas las especies</option>
              <option value="perro">Perros</option>
              <option value="gato">Gatos</option>
              <option value="otro">Otros</option>
            </select>
          </div>
          
          <!-- Filtro por estado -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
            <select id="filtroEstado" class="form-select">
              <option value="">Todos los estados</option>
              <option value="disponible">Disponible</option>
              <option value="adoptado">Adoptado</option>
              <option value="pendiente">Pendiente</option>
            </select>
          </div>
          
          <!-- Filtro por tamaño -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tamaño</label>
            <select id="filtroTamaño" class="form-select">
              <option value="">Todos los tamaños</option>
              <option value="pequeño">Pequeño</option>
              <option value="mediano">Mediano</option>
              <option value="grande">Grande</option>
            </select>
          </div>
          
          <!-- Filtro por género -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Género</label>
            <select id="filtroGenero" class="form-select">
              <option value="">Todos los géneros</option>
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

      <!-- CONTENEDOR MASCOTAS -->
      <div id="loaderMascotas" class="text-center py-10">
        <div class="loader mx-auto"></div>
        <p class="mt-4 text-gray-600">Cargando mascotas...</p>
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
          <p class="text-gray-600 mb-6">No hay mascotas que coincidan con los filtros aplicados.</p>
          <button onclick="abrirModalNuevaMascota()" class="btn-primary px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-plus mr-2"></i> Agregar tu primera mascota
          </button>
        </div>
      </div>
    </section>

    <!-- SOLICITUDES DE ADOPCIÓN -->
    <section id="solicitudes" class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4">
        <h2 class="section-title">Solicitudes de Adopción 📋</h2>
        <p class="section-subtitle">Gestiona las solicitudes de adopción para tus mascotas</p>
        
        <div id="loaderSolicitudes" class="text-center py-10">
          <div class="loader mx-auto"></div>
          <p class="mt-4 text-gray-600">Cargando solicitudes...</p>
        </div>
        
        <div id="listaSolicitudes" class="space-y-6 hidden">
          <!-- Solicitudes se cargan dinámicamente -->
        </div>
        
        <div id="noResultsSolicitudes" class="text-center py-10 hidden">
          <div class="max-w-md mx-auto">
            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No hay solicitudes</h3>
            <p class="text-gray-600 mb-6">Aún no has recibido solicitudes de adopción para tus mascotas.</p>
          </div>
        </div>
      </div>
    </section>

  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center">
              <span class="text-white text-lg"><i class="fas fa-paw"></i></span>
            </div>
            <h2 class="text-xl font-bold text-white">PetConnect</h2>
          </div>
          <p class="text-gray-400 mb-4">Conectando mascotas con familias amorosas y facilitando el acceso a productos de calidad.</p>
          <div class="flex gap-4">
            <a href="#" class="text-gray-400 hover:text-white transition-colors">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors">
              <i class="fab fa-twitter"></i>
            </a>
          </div>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4 text-white">Enlaces rápidos</h3>
          <ul class="space-y-2">
            <li><a href="index.html" class="text-gray-400 hover:text-white transition-colors">Inicio</a></li>
            <li><a href="adopta.html" class="text-gray-400 hover:text-white transition-colors">Adoptar</a></li>
            <li><a href="marketplace.html" class="text-gray-400 hover:text-white transition-colors">Marketplace</a></li>
            
          </ul>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4 text-white">Recursos</h3>
          <ul class="space-y-2">
            <li><a href="blog.html" class="text-gray-400 hover:text-white transition-colors">Blog</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Preguntas frecuentes</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Guía de adopción</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Cuidado de mascotas</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4 text-white">Contacto</h3>
          <ul class="space-y-2 text-gray-400">
            <li class="flex items-center">
              <i class="fas fa-map-marker-alt mr-2"></i>
              Calle Ficticia 123, Ciudad
            </li>
            <li class="flex items-center">
              <i class="fas fa-phone mr-2"></i>
              +1 234 567 890
            </li>
            <li class="flex items-center">
              <i class="fas fa-envelope mr-2"></i>
              info@petconnect.org
            </li>
          </ul>
        </div>
      </div>
      
      <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
        <p>© 2023 PetConnect. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <!-- MODAL PARA AGREGAR/EDITAR MASCOTA -->
  <div id="modalMascota" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="modalTitulo" class="text-2xl font-bold text-white">Agregar Nueva Mascota</h2>
        <button class="close-modal" onclick="cerrarModalMascota()">&times;</button>
      </div>
      <div class="modal-body">
        <form id="formMascota" enctype="multipart/form-data">
          <input type="hidden" id="mascotaId" name="mascotaId">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Columna izquierda -->
            <div>
              <div class="form-group">
                <label for="nombre" class="form-label">Nombre de la mascota *</label>
                <input type="text" id="nombre" name="nombre" class="form-input" required>
              </div>
              
              <div class="form-group">
                <label for="especie" class="form-label">Especie *</label>
                <select id="especie" name="especie" class="form-select" required>
                  <option value="">Selecciona una especie</option>
                  <option value="perro">Perro</option>
                  <option value="gato">Gato</option>
                  <option value="otro">Otro</option>
                </select>
              </div>
              
              <div class="form-group">
                <label for="raza" class="form-label">Raza *</label>
                <input type="text" id="raza" name="raza" class="form-input" required>
              </div>
              
              <div class="form-group">
                <label class="form-label">Edad *</label>
                <div class="flex gap-3">
                  <input 
                    type="number" 
                    id="edadValor" 
                    class="form-input w-1/2" 
                    min="0" 
                    placeholder="Ej: 2" 
                    required
                  >
                  <select id="edadUnidad" class="form-select w-1/2">
                    <option value="meses">Meses</option>
                    <option value="años">Años</option>
                  </select>
                </div>
              </div>
              
              <div class="form-group">
                <label for="sexo" class="form-label">Género *</label>
                <select id="sexo" name="sexo" class="form-select" required>
                  <option value="">Selecciona un género</option>
                  <option value="macho">Macho</option>
                  <option value="hembra">Hembra</option>
                </select>
              </div>
            </div>
            
            <!-- Columna derecha -->
            <div>
              <div class="form-group">
                <label for="tamano" class="form-label">Tamaño *</label>
                <select id="tamano" name="tamano" class="form-select" required>
                  <option value="">Selecciona un tamaño</option>
                  <option value="pequeño">Pequeño</option>
                  <option value="mediano">Mediano</option>
                  <option value="grande">Grande</option>
                </select>
              </div>
              
              <div class="form-group">
                <label for="salud" class="form-label">Estado de salud *</label>
                <select id="salud" name="salud" class="form-select" required>
                  <option value="">Selecciona un estado</option>
                  <option value="excelente">Excelente</option>
                  <option value="bueno">Bueno</option>
                  <option value="regular">Regular</option>
                  <option value="necesita_atencion">Necesita atención</option>
                </select>
              </div>
              
              <div class="form-group">
                <label for="estado" class="form-label">Estado de adopción *</label>
                <select id="estado" name="estado" class="form-select" required>
                  <option value="disponible">Disponible</option>
                  <option value="adoptado">Adoptado</option>
                  <option value="pendiente">Pendiente</option>
                </select>
              </div>
              
              <div class="form-group">
                <label class="form-label">Personalidad *</label>
                <div id="personalidadOpciones" class="grid grid-cols-2 gap-2"></div>
              </div>
            </div>
          </div>
          
          <div class="form-group">
            <label for="descripcion" class="form-label">Descripción *</label>
            <textarea id="descripcion" name="descripcion" class="form-input form-textarea" required placeholder="Describe a la mascota, su historia, carácter, etc."></textarea>
          </div>
          
          <div class="form-group">
            <label class="form-label">Requisitos de adopción</label>
            <div id="requisitosOpciones" class="grid grid-cols-2 gap-2"></div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Imagen de la mascota *</label>
            <div id="imageUploadContainer" class="image-upload-container" onclick="document.getElementById('imagen').click()">
              <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
              <p class="text-gray-600">Haz clic para subir una imagen o arrastra y suelta</p>
              <p class="text-sm text-gray-500 mt-1">PNG, JPG, JPEG hasta 5MB</p>
              <input type="file" id="imagen" name="imagen" accept="image/*" class="hidden" onchange="previewImage(event)">
              <img id="imagePreview" class="image-preview">
            </div>
          </div>
          
          <div class="flex justify-end gap-4 mt-8">
            <button type="button" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors" onclick="cerrarModalMascota()">
              Cancelar
            </button>
            <button type="submit" class="btn-primary px-6 py-3 rounded-lg font-medium">
              <span id="submitButtonText">Guardar Mascota</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- MODAL DE CONFIRMACIÓN -->
  <div id="modalConfirmacion" class="modal">
    <div class="modal-content" style="max-width: 500px;">
      <div class="modal-header">
        <h2 id="modalTituloConfirmacion" class="text-2xl font-bold text-white">Confirmar acción</h2>
        <button class="close-modal" onclick="cerrarModalConfirmacion()">&times;</button>
      </div>
      <div class="modal-body">
        <p id="mensajeConfirmacion" class="text-gray-700 mb-6">¿Estás seguro de que deseas realizar esta acción?</p>
        <div class="flex justify-end gap-4">
          <button type="button" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors" onclick="cerrarModalConfirmacion()">
            Cancelar
          </button>
          <button id="confirmarAccion" class="btn-primary px-6 py-3 rounded-lg font-medium">
            Confirmar
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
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
    let allSolicitudes = [];
    let currentPage = 1;
    const itemsPerPage = 8;

    // Variables para datos de la fundación
    let fundacionStats = {
        totalMascotas: 0,
        disponibles: 0,
        adoptadas: 0,
        solicitudes: 0
    };

    // 🔮 OPCIONES PREDEFINIDAS
    const PERSONALIDAD_OPCIONES = [
      "cariñoso",
      "juguetón",
      "tranquilo",
      "activo",
      "sociable",
      "obediente",
      "independiente",
      "protector",
      "amistoso",
      "asustadizo"
    ];

    const REQUISITOS_OPCIONES = [
      "Hogar indoor",
      "Patio amplio",
      "Compromiso de esterilización",
      "Familia tranquila",
      "Familia activa",
      "Sin otras mascotas",
      "Con experiencia en mascotas",
      "Supervisión constante"
    ];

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
        if (!edadMeses || edadMeses === 0) return "Recién nacido";

        if (edadMeses < 12) {
            return `${edadMeses} ${edadMeses === 1 ? "mes" : "meses"}`;
        }

        const años = Math.floor(edadMeses / 12);
        const meses = edadMeses % 12;

        if (meses === 0) {
            return `${años} ${años === 1 ? "año" : "años"}`;
        }

        return `${años} años y ${meses} meses`;
    }

    // 🧩 Generar checkboxes automáticamente
    function generarCheckboxes() {
      console.log('🔧 Generando checkboxes...');
      const personalidadCont = document.getElementById("personalidadOpciones");
      const requisitosCont = document.getElementById("requisitosOpciones");

      if (!personalidadCont || !requisitosCont) {
        console.error('❌ No se encontraron los contenedores de checkboxes');
        return;
      }

      // Limpiar contenedores
      personalidadCont.innerHTML = '';
      requisitosCont.innerHTML = '';

      // Personalidad
      PERSONALIDAD_OPCIONES.forEach(valor => {
        const div = document.createElement("div");
        div.innerHTML = `
          <label class="flex items-center gap-2">
            <input type="checkbox" name="personalidad" value="${valor}" class="form-checkbox rounded text-purple-600 focus:ring-purple-500">
            <span class="text-gray-700">${valor}</span>
          </label>
        `;
        personalidadCont.appendChild(div);
      });

      // Requisitos
      REQUISITOS_OPCIONES.forEach(valor => {
        const div = document.createElement("div");
        div.innerHTML = `
          <label class="flex items-center gap-2">
            <input type="checkbox" name="requisitos" value="${valor}" class="form-checkbox rounded text-purple-600 focus:ring-purple-500">
            <span class="text-gray-700">${valor}</span>
          </label>
        `;
        requisitosCont.appendChild(div);
      });
      
      console.log('✅ Checkboxes generados');
    }

    // Función para ir al inicio de la página
    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    /************************************
     *  FUNCIONES DE MODAL Y FORMULARIOS
     ************************************/
    
    // Abrir modal para nueva mascota
    function abrirModalNuevaMascota() {
        document.getElementById('modalTitulo').textContent = 'Agregar Nueva Mascota';
        document.getElementById('submitButtonText').textContent = 'Guardar Mascota';
        document.getElementById('formMascota').reset();
        document.getElementById('mascotaId').value = '';
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('modalMascota').style.display = 'block';
    }

    // Cerrar modal de mascota
    function cerrarModalMascota() {
        document.getElementById('modalMascota').style.display = 'none';
    }

    // Cerrar modal de confirmación
    function cerrarModalConfirmacion() {
        document.getElementById('modalConfirmacion').style.display = 'none';
    }

    // Preview de imagen
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            
            reader.readAsDataURL(input.files[0]);
        }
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
                    nombre: 'Fundación',
                    email: 'fundacion@example.com'
                };
                document.getElementById("welcomeTitle").textContent = "Hola 👋";
            } else {
                currentUser = data;
                document.getElementById("welcomeTitle").textContent = `Hola ${data.nombre_organizacion || data.nombre} 👋`;
                console.log('✅ Usuario cargado:', data);
            }

            // Cargar mascotas y solicitudes
            await cargarMascotas();
            await cargarSolicitudes();

        } catch (error) {
            console.error("Error inesperado:", error);
            // En caso de error, usar datos básicos
            currentUser = {
                id: "<?php echo $usuarioId; ?>",
                nombre: 'Fundación',
                email: 'fundacion@example.com'
            };
        }
    }

    // Actualizar estadísticas
    function actualizarEstadisticas() {
        fundacionStats.totalMascotas = allMascotas.length;
        fundacionStats.disponibles = allMascotas.filter(m => m.estado === 'disponible').length;
        fundacionStats.adoptadas = allMascotas.filter(m => m.estado === 'adoptado').length;
        fundacionStats.solicitudes = allSolicitudes.length;
        
        document.getElementById('statsTotalMascotas').textContent = fundacionStats.totalMascotas;
        document.getElementById('statsDisponibles').textContent = fundacionStats.disponibles;
        document.getElementById('statsAdoptadas').textContent = fundacionStats.adoptadas;
        document.getElementById('statsSolicitudes').textContent = fundacionStats.solicitudes;
    }

    /************************************
     *  FUNCIONES DE GESTIÓN DE MASCOTAS
     ************************************/
    
    // Cargar mascotas de la fundación desde Supabase
    async function cargarMascotas() {
        try {
            console.log('🔍 Cargando mascotas de la fundación...');
            
            const { data, error } = await supabaseClient
                .from('mascotas')
                .select('*')
                .eq('usuario_id', currentUser.id);

            if (error) {
                console.error('❌ Error de Supabase:', error);
                throw error;
            }

            console.log('✅ Mascotas cargadas:', data);

            if (!data || data.length === 0) {
                document.getElementById('loaderMascotas').classList.add('hidden');
                document.getElementById('noResultsMascotas').classList.remove('hidden');
                document.getElementById('mascotasCount').textContent = '0 mascotas';
                return;
            }

            // Transformar los datos para que coincidan con lo que espera el frontend
            allMascotas = data.map(mascota => ({
                id: mascota.id,
                nombre: mascota.nombre || 'Sin nombre',
                especie: mascota.especie || 'desconocida',
                raza: mascota.raza || 'Mestizo',
                edad_meses: mascota.edad_meses || 0,
                genero: mascota.sexo || 'desconocido',
                tamano: mascota.tamano || 'mediano',
                descripcion: mascota.descripcion || 'Esta mascota está buscando un hogar amoroso.',
                imagen_url: mascota.imagen_url || 'https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                salud: mascota.salud || 'Salud buena',
                estado: mascota.estado || 'disponible',
                personalidad: Array.isArray(mascota.personalidad) ? mascota.personalidad : 
                             (mascota.personalidad ? mascota.personalidad.split(',') : ['cariñoso', 'juguetón']),
                requisitos: Array.isArray(mascota.requisitos) ? mascota.requisitos : 
                           (mascota.requisitos ? mascota.requisitos.split(',') : ['Hogar amoroso'])
            }));

            filteredMascotas = [...allMascotas];
            
            console.log('🔄 Mascotas transformadas:', allMascotas);
            
            mostrarMascotasPagina(1);
            
            // Ocultar loader y mostrar mascotas
            document.getElementById('loaderMascotas').classList.add('hidden');
            document.getElementById('listaMascotas').classList.remove('hidden');
            
            // Actualizar estadísticas
            actualizarEstadisticas();
            
        } catch (error) {
            console.error('❌ Error cargando mascotas:', error);
            showNotification('Error al cargar las mascotas', 'error');
            document.getElementById('loaderMascotas').classList.add('hidden');
            document.getElementById('noResultsMascotas').classList.remove('hidden');
        }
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
            document.getElementById('mascotasCount').textContent = '0 mascotas';
            return;
        }
        
        document.getElementById('noResultsMascotas').classList.add('hidden');
        contenedor.classList.remove('hidden');
        document.getElementById('paginationContainer').classList.remove('hidden');
        document.getElementById('mascotasCount').textContent = `${allMascotas.length} mascotas`;
        
        contenedor.innerHTML = mascotasFiltradas.map(mascota => {
            const edadTexto = getAgeText(mascota.edad_meses);
            const estadoClass = mascota.estado === 'disponible' ? 'status-available' : 
                              mascota.estado === 'adoptado' ? 'status-adopted' : 'status-pending';
            const estadoText = mascota.estado === 'disponible' ? 'Disponible' : 
                             mascota.estado === 'adoptado' ? 'Adoptado' : 'Pendiente';
            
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
                        <span class="status-badge ${estadoClass} absolute top-3 right-3">
                            ${estadoText}
                        </span>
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
                                ${mascota.genero === 'macho' ? '♂ Macho' : '♀ Hembra'} • ${mascota.tamano}
                            </span>
                        </div>
                        <div class="action-buttons">
                            <button class="action-btn view" onclick="verMascota('${mascota.id}')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn edit" onclick="editarMascota('${mascota.id}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn status" onclick="cambiarEstadoMascota('${mascota.id}')">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button class="action-btn delete" onclick="eliminarMascota('${mascota.id}')">
                                <i class="fas fa-trash"></i>
                            </button>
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
        const estado = document.getElementById('filtroEstado').value;
        const tamaño = document.getElementById('filtroTamaño').value;
        const genero = document.getElementById('filtroGenero').value;
        
        filteredMascotas = allMascotas.filter(mascota => {
            if (especie && mascota.especie !== especie) return false;
            if (estado && mascota.estado !== estado) return false;
            if (tamaño && mascota.tamano !== tamaño) return false;
            if (genero && mascota.genero !== genero) return false;
            
            return true;
        });
        
        mostrarMascotasPagina(1);
    }

    /************************************
     *  FUNCIONES DE GESTIÓN DE SOLICITUDES
     ************************************/
    
    // Cargar solicitudes de adopción para las mascotas de la fundación
    async function cargarSolicitudes() {
        try {
            console.log('🔍 Cargando solicitudes de adopción...');
            
            // Primero obtener las mascotas de la fundación
            const { data: mascotasData, error: mascotasError } = await supabaseClient
                .from('mascotas')
                .select('id')
                .eq('usuario_id', currentUser.id);

            if (mascotasError) {
                throw mascotasError;
            }

            if (!mascotasData || mascotasData.length === 0) {
                document.getElementById('loaderSolicitudes').classList.add('hidden');
                document.getElementById('noResultsSolicitudes').classList.remove('hidden');
                document.getElementById('solicitudesCount').textContent = '0 solicitudes';
                return;
            }

            const mascotaIds = mascotasData.map(m => m.id);
            
            // Obtener las solicitudes para estas mascotas
            const { data, error } = await supabaseClient
                .from('solicitudes_adopcion')
                .select(`
                    *,
                    usuarios:usuario_id (
                        nombre,
                        email,
                        telefono
                    ),
                    mascotas:mascota_id (
                        nombre,
                        especie
                    )
                `)
                .in('mascota_id', mascotaIds)
                .order('fecha_solicitud', { ascending: false });

            if (error) {
                throw error;
            }

            console.log('✅ Solicitudes cargadas:', data);

            allSolicitudes = data || [];
            
            if (allSolicitudes.length === 0) {
                document.getElementById('loaderSolicitudes').classList.add('hidden');
                document.getElementById('noResultsSolicitudes').classList.remove('hidden');
                document.getElementById('solicitudesCount').textContent = '0 solicitudes';
                return;
            }

            mostrarSolicitudes();
            
            // Ocultar loader y mostrar solicitudes
            document.getElementById('loaderSolicitudes').classList.add('hidden');
            document.getElementById('listaSolicitudes').classList.remove('hidden');
            document.getElementById('solicitudesCount').textContent = `${allSolicitudes.length} solicitudes`;
            
        } catch (error) {
            console.error('❌ Error cargando solicitudes:', error);
            showNotification('Error al cargar las solicitudes', 'error');
            document.getElementById('loaderSolicitudes').classList.add('hidden');
            document.getElementById('noResultsSolicitudes').classList.remove('hidden');
        }
    }

    // Mostrar solicitudes en la interfaz
    function mostrarSolicitudes() {
        const contenedor = document.getElementById('listaSolicitudes');
        
        contenedor.innerHTML = allSolicitudes.map(solicitud => {
            const fecha = new Date(solicitud.fecha_solicitud).toLocaleDateString('es-ES');
            const estadoClass = solicitud.estado === 'pendiente' ? 'status-pending' : 
                              solicitud.estado === 'aprobado' ? 'status-available' : 'status-adopted';
            const estadoText = solicitud.estado === 'pendiente' ? 'Pendiente' : 
                             solicitud.estado === 'aprobado' ? 'Aprobado' : 'Rechazado';
            
            return `
                <div class="card">
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Solicitud para ${solicitud.mascotas.nombre}</h3>
                                <p class="text-sm text-gray-600">${solicitud.usuarios.nombre} • ${fecha}</p>
                            </div>
                            <span class="status-badge ${estadoClass}">
                                ${estadoText}
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-sm text-gray-600"><strong>Email:</strong> ${solicitud.usuarios.email}</p>
                                <p class="text-sm text-gray-600"><strong>Teléfono:</strong> ${solicitud.usuarios.telefono || 'No proporcionado'}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600"><strong>Tipo de vivienda:</strong> ${solicitud.tipo_vivienda || 'No especificado'}</p>
                                <p class="text-sm text-gray-600"><strong>Experiencia con mascotas:</strong> ${solicitud.experiencia_mascotas || 'No especificado'}</p>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-600"><strong>Mensaje:</strong></p>
                            <p class="text-sm text-gray-700 mt-1">${solicitud.mensaje || 'No se proporcionó mensaje adicional'}</p>
                        </div>
                        
                        <div class="action-buttons">
                            <button class="action-btn status" onclick="cambiarEstadoSolicitud('${solicitud.id}', 'aprobado')">
                                <i class="fas fa-check"></i> Aprobar
                            </button>
                            <button class="action-btn delete" onclick="cambiarEstadoSolicitud('${solicitud.id}', 'rechazado')">
                                <i class="fas fa-times"></i> Rechazar
                            </button>
                            <button class="action-btn edit" onclick="contactarSolicitante('${solicitud.usuarios.email}', '${solicitud.usuarios.telefono}')">
                                <i class="fas fa-envelope"></i> Contactar
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    /************************************
     *  FUNCIONES CRUD PARA MASCOTAS
     ************************************/

    // Ver mascota (detalle)
    async function verMascota(id) {
        try {
            console.log(`👁️ Ver mascota: ${id}`);
            
            // Buscar la mascota
            const mascota = allMascotas.find(m => m.id === id);
            if (!mascota) {
                showNotification('Mascota no encontrada', 'error');
                return;
            }
            
            // Mostrar modal con información detallada
            mostrarDetalleMascota(mascota);
            
        } catch (error) {
            console.error('❌ Error en verMascota:', error);
            showNotification('Error al ver la mascota', 'error');
        }
    }

    // Mostrar detalle de mascota en modal
    function mostrarDetalleMascota(mascota) {
        const edadTexto = getAgeText(mascota.edad_meses);
        
        // Crear modal de detalle
        const modalHTML = `
            <div class="modal" id="modalDetalleMascota">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="text-2xl font-bold text-white">Detalle de ${mascota.nombre}</h2>
                        <button class="close-modal" onclick="document.getElementById('modalDetalleMascota').style.display='none'">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="pet-details-grid">
                            <div>
                                <img src="${mascota.imagen_url}" alt="${mascota.nombre}" class="pet-image-large"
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
                                    <span class="info-value">${capitalizeFirst(mascota.tamano)}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Estado de salud:</span>
                                    <span class="info-value">${capitalizeFirst(mascota.salud)}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Estado de adopción:</span>
                                    <span class="info-value">
                                        ${mascota.estado === 'disponible' ? 'Disponible' : 
                                          mascota.estado === 'adoptado' ? 'Adoptado' : 'Pendiente'}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Descripción</h4>
                            <p class="text-gray-700">${mascota.descripcion}</p>
                        </div>
                        
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Personalidad</h4>
                            <div class="flex flex-wrap gap-2">
                                ${Array.isArray(mascota.personalidad) ? 
                                  mascota.personalidad.map(trait => 
                                    `<span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'}">${trait}</span>`
                                  ).join('') : 
                                  '<span class="text-gray-600">No especificada</span>'}
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Requisitos de adopción</h4>
                            <div class="flex flex-wrap gap-2">
                                ${Array.isArray(mascota.requisitos) ? 
                                  mascota.requisitos.map(req => 
                                    `<span class="tag tag-other">${req}</span>`
                                  ).join('') : 
                                  '<span class="text-gray-600">No especificados</span>'}
                            </div>
                        </div>
                        
                        <div class="flex justify-end gap-4">
                            <button class="btn-primary px-6 py-3 rounded-lg font-medium" onclick="editarMascota('${mascota.id}'); document.getElementById('modalDetalleMascota').style.display='none'">
                                <i class="fas fa-edit mr-2"></i> Editar
                            </button>
                            <button class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors" 
                                    onclick="document.getElementById('modalDetalleMascota').style.display='none'">
                                Cerrar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Agregar modal al DOM si no existe
        let modal = document.getElementById('modalDetalleMascota');
        if (!modal) {
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            modal = document.getElementById('modalDetalleMascota');
        } else {
            modal.outerHTML = modalHTML;
            modal = document.getElementById('modalDetalleMascota');
        }
        
        // Mostrar modal
        modal.style.display = 'block';
    }

    // Editar mascota
    async function editarMascota(id) {
        const mascota = allMascotas.find(m => m.id === id);
        if (!mascota) {
            showNotification('No se encontró la mascota', 'error');
            return;
        }
        
        // Convertir edad a valor + unidad
        if (mascota.edad_meses < 12) {
            document.getElementById("edadValor").value = mascota.edad_meses;
            document.getElementById("edadUnidad").value = "meses";
        } else {
            document.getElementById("edadValor").value = Math.floor(mascota.edad_meses / 12);
            document.getElementById("edadUnidad").value = "años";
        }
        
        document.getElementById('modalTitulo').textContent = 'Editar Mascota';
        document.getElementById('submitButtonText').textContent = 'Actualizar Mascota';
        document.getElementById('mascotaId').value = mascota.id;
        document.getElementById('nombre').value = mascota.nombre;
        document.getElementById('especie').value = mascota.especie;
        document.getElementById('raza').value = mascota.raza;
        document.getElementById('sexo').value = mascota.genero;
        document.getElementById('tamano').value = mascota.tamano;
        document.getElementById('salud').value = mascota.salud;
        document.getElementById('estado').value = mascota.estado;
        document.getElementById('descripcion').value = mascota.descripcion;
        
        // Seleccionar personalidad al editar
        if (Array.isArray(mascota.personalidad)) {
            document.querySelectorAll("input[name='personalidad']").forEach(chk => {
                chk.checked = mascota.personalidad.includes(chk.value);
            });
        }

        // Seleccionar requisitos al editar
        if (Array.isArray(mascota.requisitos)) {
            document.querySelectorAll("input[name='requisitos']").forEach(chk => {
                chk.checked = mascota.requisitos.includes(chk.value);
            });
        }
        
        // Mostrar preview de imagen actual
        const preview = document.getElementById('imagePreview');
        if (mascota.imagen_url) {
            preview.src = mascota.imagen_url;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
        
        document.getElementById('modalMascota').style.display = 'block';
    }

    // Cambiar estado de mascota
    async function cambiarEstadoMascota(id) {
        const mascota = allMascotas.find(m => m.id === id);
        if (!mascota) {
            showNotification('No se encontró la mascota', 'error');
            return;
        }
        
        const nuevosEstados = {
            'disponible': 'adoptado',
            'adoptado': 'pendiente',
            'pendiente': 'disponible'
        };
        
        const nuevoEstado = nuevosEstados[mascota.estado] || 'disponible';
        
        try {
            const { error } = await supabaseClient
                .from('mascotas')
                .update({ estado: nuevoEstado })
                .eq('id', id);
                
            if (error) throw error;
            
            showNotification(`Estado de ${mascota.nombre} cambiado a ${nuevoEstado}`, 'success');
            
            // Recargar las mascotas
            await cargarMascotas();
            
        } catch (error) {
            console.error('Error cambiando estado:', error);
            showNotification('Error al cambiar el estado', 'error');
        }
    }

    // Eliminar mascota
    async function eliminarMascota(id) {
        const mascota = allMascotas.find(m => m.id === id);
        if (!mascota) {
            showNotification('No se encontró la mascota', 'error');
            return;
        }
        
        // Mostrar modal de confirmación
        document.getElementById('modalTituloConfirmacion').textContent = 'Eliminar Mascota';
        document.getElementById('mensajeConfirmacion').textContent = `¿Estás seguro de que deseas eliminar a ${mascota.nombre}? Esta acción no se puede deshacer.`;
        
        document.getElementById('confirmarAccion').onclick = async function() {
            try {
                const { error } = await supabaseClient
                    .from('mascotas')
                    .delete()
                    .eq('id', id);
                    
                if (error) throw error;
                
                showNotification(`${mascota.nombre} eliminado correctamente`, 'success');
                cerrarModalConfirmacion();
                
                // Recargar las mascotas
                await cargarMascotas();
                
            } catch (error) {
                console.error('Error eliminando mascota:', error);
                showNotification('Error al eliminar la mascota', 'error');
            }
        };
        
        document.getElementById('modalConfirmacion').style.display = 'block';
    }

    // Cambiar estado de solicitud
    async function cambiarEstadoSolicitud(id, nuevoEstado) {
        try {
            const { error } = await supabaseClient
                .from('solicitudes_adopcion')
                .update({ estado: nuevoEstado })
                .eq('id', id);
                
            if (error) throw error;
            
            showNotification(`Solicitud ${nuevoEstado === 'aprobado' ? 'aprobada' : 'rechazada'}`, 'success');
            
            // Recargar las solicitudes
            await cargarSolicitudes();
            actualizarEstadisticas();
            
        } catch (error) {
            console.error('Error cambiando estado de solicitud:', error);
            showNotification('Error al cambiar el estado de la solicitud', 'error');
        }
    }

    // Contactar solicitante
    function contactarSolicitante(email, telefono) {
        let mensaje = `Puedes contactar al solicitante por:\n\nEmail: ${email}`;
        if (telefono) {
            mensaje += `\nTeléfono: ${telefono}`;
        }
        
        alert(mensaje);
    }

    /************************************
     *  FORMULARIO DE MASCOTA
     ************************************/

    // Función para manejar el envío del formulario de mascota
    async function handleSubmitMascota(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const mascotaId = formData.get('mascotaId');
        const imagenFile = document.getElementById('imagen').files[0];

        // Si es nueva mascota → imagen obligatoria
        if (!mascotaId && (!imagenFile || imagenFile.size === 0)) {
            showNotification('Debes subir una imagen de la mascota', 'error');
            return;
        }

        try {
            let imagen_url = "";

            // Si subieron nueva imagen → subirla
            if (imagenFile && imagenFile.size > 0) {
                const fileExt = imagenFile.name.split('.').pop();
                const fileName = `${crypto.randomUUID()}.${fileExt}`;
                const filePath = `mascotas/${fileName}`;

                const { error: uploadError } = await supabaseClient
                    .storage
                    .from('mascotas')
                    .upload(filePath, imagenFile);

                if (uploadError) throw uploadError;

                const { data: urlData } = supabaseClient
                    .storage
                    .from('mascotas')
                    .getPublicUrl(filePath);

                imagen_url = urlData.publicUrl;
            }
            
            const edadValor = parseInt(document.getElementById("edadValor").value);
            const edadUnidad = document.getElementById("edadUnidad").value;

            // Conversión automática a meses
            let edad_meses = edadUnidad === "años"
                ? edadValor * 12
                : edadValor;

            // Obtener checkboxes seleccionados
            const personalidadSeleccionada = Array.from(
                document.querySelectorAll('input[name="personalidad"]:checked')
            ).map(cb => cb.value);

            const requisitosSeleccionados = Array.from(
                document.querySelectorAll('input[name="requisitos"]:checked')
            ).map(cb => cb.value);

            // Construcción de datos
            const mascotaData = {
                nombre: document.getElementById('nombre').value,
                especie: document.getElementById('especie').value,
                raza: document.getElementById('raza').value,
                edad_meses: edad_meses,
                sexo: document.getElementById('sexo').value,
                tamano: document.getElementById('tamano').value,
                salud: document.getElementById('salud').value,
                estado: document.getElementById('estado').value,
                descripcion: document.getElementById('descripcion').value,
                personalidad: personalidadSeleccionada,
                requisitos: requisitosSeleccionados,
                usuario_id: currentUser.id
            };

            // Si es edición y NO subieron imagen → mantener la existente
            if (!imagen_url && mascotaId) {
                const mascotaOriginal = allMascotas.find(m => m.id === mascotaId);
                mascotaData.imagen_url = mascotaOriginal?.imagen_url || null;
            }

            // Si subieron imagen → asignarla
            if (imagen_url) {
                mascotaData.imagen_url = imagen_url;
            }

            let result;

            // INSERT o UPDATE según corresponda
            if (mascotaId) {
                const { data, error } = await supabaseClient
                    .from('mascotas')
                    .update(mascotaData)
                    .eq('id', mascotaId)
                    .select();

                if (error) throw error;
                result = data;
            } else {
                const { data, error } = await supabaseClient
                    .from('mascotas')
                    .insert([mascotaData])
                    .select();

                if (error) throw error;
                result = data;
            }

            showNotification(`Mascota ${mascotaId ? 'actualizada' : 'guardada'} correctamente`, 'success');
            cerrarModalMascota();

            await cargarMascotas();

        } catch (error) {
            console.error('🔥 SUPABASE ERROR:', error);
            showNotification('Error al guardar la mascota', 'error');
        }
    }

    /************************************
     *  INICIALIZACIÓN Y EVENT LISTENERS
     ************************************/
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ DOM completamente cargado');
        
        // Generar checkboxes primero
        generarCheckboxes();
        
        // Cargar usuario y datos
        cargarUsuario();
        
        // Configurar eventos de filtros
        const aplicarFiltrosBtn = document.getElementById('aplicarFiltros');
        const limpiarFiltrosBtn = document.getElementById('limpiarFiltros');
        
        if (aplicarFiltrosBtn) {
            aplicarFiltrosBtn.addEventListener('click', filtrarMascotas);
        }
        
        if (limpiarFiltrosBtn) {
            limpiarFiltrosBtn.addEventListener('click', () => {
                document.getElementById('filtroEspecie').value = '';
                document.getElementById('filtroEstado').value = '';
                document.getElementById('filtroTamaño').value = '';
                document.getElementById('filtroGenero').value = '';
                filteredMascotas = [...allMascotas];
                mostrarMascotasPagina(1);
            });
        }
        
        // Configurar paginación
        const prevPageBtn = document.getElementById('prevPage');
        const nextPageBtn = document.getElementById('nextPage');
        
        if (prevPageBtn) {
            prevPageBtn.addEventListener('click', () => {
                if (currentPage > 1) mostrarMascotasPagina(currentPage - 1);
            });
        }
        
        if (nextPageBtn) {
            nextPageBtn.addEventListener('click', () => {
                const totalPages = Math.ceil(filteredMascotas.length / itemsPerPage);
                if (currentPage < totalPages) mostrarMascotasPagina(currentPage + 1);
            });
        }
        
        // Configurar drag and drop para imagen
        const uploadContainer = document.getElementById('imageUploadContainer');
        const fileInput = document.getElementById('imagen');
        
        if (uploadContainer && fileInput) {
            uploadContainer.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadContainer.classList.add('dragover');
            });
            
            uploadContainer.addEventListener('dragleave', () => {
                uploadContainer.classList.remove('dragover');
            });
            
            uploadContainer.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadContainer.classList.remove('dragover');
                
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    previewImage({ target: fileInput });
                }
            });
        }
        
        // Configurar formulario de mascota
        const formMascota = document.getElementById('formMascota');
        if (formMascota) {
            formMascota.addEventListener('submit', handleSubmitMascota);
        }
        
        // Configurar dropdown del perfil
        const perfilBtn = document.getElementById('perfilBtn');
        const perfilMenu = document.getElementById('perfilMenu');

        if (perfilBtn && perfilMenu) {
            // Abrir/cerrar menú
            perfilBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                perfilMenu.classList.toggle('hidden');
            });

            // Cerrar menú al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!perfilBtn.contains(e.target) && !perfilMenu.contains(e.target)) {
                    perfilMenu.classList.add('hidden');
                }
            });

            // Prevenir que el menú se cierre al hacer clic dentro de él
            perfilMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
        
        // Configurar logout
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => {
                window.location.href = "logout.php";
            });
        }
        
        // Configurar botón flotante
        const floatingAction = document.querySelector('.floating-action');
        if (floatingAction) {
            floatingAction.addEventListener('click', scrollToTop);
        }
    });
    
    // Verificar que la función esté definida
console.log('¿iniciarSolicitudAdopcion definida?', typeof iniciarSolicitudAdopcion);

  </script>

</body>
</html>