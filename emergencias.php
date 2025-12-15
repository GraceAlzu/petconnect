<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$usuarioId = $_SESSION['user_id'];

// Configuración de Supabase
$supabase_url = "https://nzivxplcmbswmdcvtxha.supabase.co";
$supabase_key = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o";

// Obtener todas las veterinarias
$veterinarias_24hrs = [];
$veterinarias_por_comuna = [];
$comunas = [];

try {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $supabase_url . "/rest/v1/emergencias_veterinarias?select=*&activo=eq.true&order=comuna.asc,nombre.asc");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "apikey: " . $supabase_key,
        "Authorization: Bearer " . $supabase_key,
        "Content-Type: application/json"
    ]);
    
    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpcode === 200) {
        $data = json_decode($response, true);
        
        // Separar por tipo y comuna
        foreach ($data as $veterinaria) {
            // Veterinarias 24 horas
            if (strpos(strtolower($veterinaria['tipo']), '24hrs') !== false || 
                strpos(strtolower($veterinaria['horario']), '24') !== false ||
                strpos(strtolower($veterinaria['horario']), '24 horas') !== false) {
                $veterinarias_24hrs[] = $veterinaria;
            }
            
            // Agrupar por comuna
            $comuna = $veterinaria['comuna'];
            if (!in_array($comuna, $comunas)) {
                $comunas[] = $comuna;
            }
            
            if (!isset($veterinarias_por_comuna[$comuna])) {
                $veterinarias_por_comuna[$comuna] = [];
            }
            $veterinarias_por_comuna[$comuna][] = $veterinaria;
        }
    }
} catch (Exception $e) {
    error_log("Error al cargar veterinarias: " . $e->getMessage());
}

// Función para obtener la URL del logo
function obtenerLogoUrl($veterinaria) {
    // Si tiene logo_url en la base de datos
    if (!empty($veterinaria['logo_url'])) {
        // Puede ser una URL completa o un nombre de archivo en tu carpeta de logos
        if (filter_var($veterinaria['logo_url'], FILTER_VALIDATE_URL)) {
            return $veterinaria['logo_url'];
        } else {
            // Asume que es un archivo en tu carpeta de logos
            return 'logos_veterinarias/' . $veterinaria['logo_url'];
        }
    }
    
    // Si no tiene logo, usar la inicial
    return null;
}

// Función para obtener color basado en el nombre (para consistencia)
function obtenerColorVeterinaria($nombre) {
    $colores = [
        'bg-gradient-1', 'bg-gradient-2', 'bg-gradient-3', 'bg-gradient-4',
        'bg-gradient-5', 'bg-gradient-6', 'bg-gradient-7', 'bg-gradient-8'
    ];
    
    // Generar índice basado en el nombre para que siempre sea el mismo color
    $hash = crc32($nombre);
    $index = abs($hash) % count($colores);
    
    return $colores[$index];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Emergencias - PetConnect</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
  
  .mr-2 {
    margin-right: 0.5rem;
    margin-left: 20px;
}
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

  /* TARJETAS CIRCULARES */
  .circle-card {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    margin: 0 auto;
  }

  .circle-card:hover {
    transform: scale(1.1) translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
  }

  .circle-logo {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    overflow: hidden;
    background: white;
  }

  .circle-logo-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 10px;
  }

  .circle-initial {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: white;
    margin-bottom: 10px;
  }

  .circle-name {
    font-size: 0.85rem;
    text-align: center;
    font-weight: 600;
    color: #1f2937;
    line-height: 1.2;
    max-width: 100px;
    word-wrap: break-word;
  }

  /* MODAL EN FORMA DE PATITA */
  .paw-modal {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;
    max-width: 500px;
    background: white;
    border-radius: 20px;
    z-index: 1002;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    overflow: hidden;
    display: none;
  }

  .paw-modal.active {
    display: block;
    animation: modalFadeIn 0.3s ease-out;
  }

  .paw-modal::before {
    content: "";
    position: absolute;
    top: -50px;
    right: -50px;
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #8B5CF6, #3B82F6);
    border-radius: 50%;
    z-index: -1;
  }

  .paw-modal::after {
    content: "";
    position: absolute;
    bottom: -60px;
    left: -60px;
    width: 180px;
    height: 180px;

    border-radius: 50%;
    z-index: -1;
  }

  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
    z-index: 1001;
    display: none;
  }

  .modal-overlay.active {
    display: block;
    animation: fadeIn 0.3s ease-out;
  }

  .modal-header {
    background: linear-gradient(135deg, #8B5CF6 0%, #3B82F6 100%);
    padding: 25px;
    color: white;
    position: relative;
    overflow: hidden;
  }

  .modal-header::before {
    content: "🐾";
    position: absolute;
    bottom: -20px;
    right: -20px;
    font-size: 80px;
    opacity: 0.2;
  }

  .modal-content {
    padding: 30px;
    max-height: 60vh;
    overflow-y: auto;
  }

  .modal-info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e5e7eb;
  }

  .modal-info-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
  }

  .modal-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    flex-shrink: 0;
  }

  .modal-icon-location { background: linear-gradient(135deg, #3B82F6, #1D4ED8); color: white; }
  .modal-icon-phone { background: linear-gradient(135deg, #10B981, #059669); color: white; }
  .modal-icon-clock { background: linear-gradient(135deg, #F59E0B, #D97706); color: white; }
  .modal-icon-type { background: linear-gradient(135deg, #8B5CF6, #7C3AED); color: white; }

  .modal-info-text {
    flex: 1;
  }

  .modal-label {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 5px;
  }

  .modal-value {
    font-size: 1rem;
    color: #1f2937;
    font-weight: 600;
  }

  /* ANIMACIONES */
  @keyframes modalFadeIn {
    from {
      opacity: 0;
      transform: translate(-50%, -50%) scale(0.8);
    }
    to {
      opacity: 1;
      transform: translate(-50%, -50%) scale(1);
    }
  }

  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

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
    
    .circle-card {
      width: 100px;
      height: 100px;
    }
    
    .circle-logo, .circle-initial {
      width: 55px;
      height: 55px;
      font-size: 1.5rem;
    }
    
    .circle-name {
      font-size: 0.75rem;
      max-width: 80px;
    }
    
    .paw-modal {
      width: 95%;
      max-height: 80vh;
    }
  }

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
  
  .btn-emergency {
    background: linear-gradient(135deg, #EF4444, #DC2626);
    color: white;
    transition: all 0.3s ease;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
  }
  
  .btn-emergency:hover {
    background: linear-gradient(135deg, #DC2626, #B91C1C);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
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
  
  /* Estilos para emergencias */
  @keyframes gentlePulse {
    0%, 100% { 
      transform: scale(1);
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.2);
    }
    50% { 
      transform: scale(1.02);
      box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
    }
  }
  
  .gentle-pulse {
    animation: gentlePulse 3s ease-in-out infinite;
  }
  
  .badge-24hrs {
    background: linear-gradient(135deg, #EF4444, #DC2626);
    color: white;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
  }
  
  .badge-normal {
    background: linear-gradient(135deg, #3B82F6, #1D4ED8);
    color: white;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
  }
  
  .badge-especializado {
    background: linear-gradient(135deg, #10B981, #059669);
    color: white;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
  }
  
  .badge-cerrado {
    background: linear-gradient(135deg, #6B7280, #4B5563);
    color: white;
    box-shadow: 0 2px 8px rgba(107, 114, 128, 0.3);
  }
  
  .filter-btn {
    transition: all 0.3s ease;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  }
  
  .filter-btn.active {
    background: linear-gradient(135deg, #3B82F6, #1D4ED8);
    color: white;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
  }
  
  .filter-btn:not(.active) {
    background: white;
    color: #4b5563;
    border: 1px solid #e5e7eb;
  }
  
  .filter-btn:not(.active):hover {
    background: #f9fafb;
    border-color: #d1d5db;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }
  
  .comuna-tab {
    transition: all 0.3s ease;
    cursor: pointer;
    border-radius: 10px;
    padding: 10px 16px;
    font-weight: 500;
    white-space: nowrap;
  }
  
  .comuna-tab.active {
    background: linear-gradient(135deg, #3B82F6, #1D4ED8);
    color: white;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
  }
  
  .comuna-tab:not(.active):hover {
    background: #f1f5f9;
    transform: translateY(-1px);
  }
  
  .scroll-container {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
  }
  
  .scroll-container::-webkit-scrollbar {
    height: 6px;
  }
  
  .scroll-container::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
  }
  
  .scroll-container::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
  }
  
  .scroll-container::-webkit-scrollbar-thumb:hover {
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

  /* Colores para tarjetas circulares */
  .bg-gradient-1 { background: linear-gradient(135deg, #8B5CF6, #7C3AED); }
  .bg-gradient-2 { background: linear-gradient(135deg, #3B82F6, #1D4ED8); }
  .bg-gradient-3 { background: linear-gradient(135deg, #10B981, #059669); }
  .bg-gradient-4 { background: linear-gradient(135deg, #F59E0B, #D97706); }
  .bg-gradient-5 { background: linear-gradient(135deg, #EC4899, #DB2777); }
  .bg-gradient-6 { background: linear-gradient(135deg, #6366F1, #4F46E5); }
  .bg-gradient-7 { background: linear-gradient(135deg, #14B8A6, #0D9488); }
  .bg-gradient-8 { background: linear-gradient(135deg, #F97316, #EA580C); }

  /* Modal close button */
  .modal-close {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    z-index: 10;
  }

  .modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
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

  <!-- HEADER IDÉNTICO AL DASHBOARD -->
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
        <a href="dashboard.php#fundacionesCercanas" class="nav-link text-white/90 hover:text-white transition font-medium">Fundaciones</a>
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

  <!-- CONTENIDO PRINCIPAL -->
  <div class="max-w-7xl mx-auto px-4 py-8">

    <!-- CONTADORES RÁPIDOS -->
    <div class="mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="stats-card">
        <div class="text-4xl font-bold bg-gradient-to-r from-red-600 to-orange-500 bg-clip-text text-transparent mb-2">
          <?php echo count($veterinarias_24hrs); ?>
        </div>
        <div class="text-gray-700 font-medium">24 Horas</div>
        <p class="text-sm text-gray-500 mt-1">Atención continua</p>
      </div>
      
      <div class="stats-card">
        <div class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent mb-2">
          <?php echo count($comunas); ?>
        </div>
        <div class="text-gray-700 font-medium">Comunas</div>
        <p class="text-sm text-gray-500 mt-1">Cobertura</p>
      </div>
      
      <div class="stats-card">
        <div class="text-4xl font-bold bg-gradient-to-r from-green-600 to-emerald-500 bg-clip-text text-transparent mb-2">
          <?php echo array_sum(array_map('count', $veterinarias_por_comuna)); ?>
        </div>
        <div class="text-gray-700 font-medium">Veterinarias</div>
        <p class="text-sm text-gray-500 mt-1">Registradas</p>
      </div>
      
      <div class="stats-card">
        <div class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent mb-2">
          <?php echo count(array_filter(array_merge(...array_values($veterinarias_por_comuna)), function($vet) {
            return strpos(strtolower($vet['tipo']), 'especializado') !== false;
          })); ?>
        </div>
        <div class="text-gray-700 font-medium">Especializadas</div>
        <p class="text-sm text-gray-500 mt-1">Clínicas</p>
      </div>
    </div>

    <!-- FILTROS Y BÚSQUEDA -->
    <div class="filter-section mb-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-2">Encuentra Veterinarias</h2>
      <p class="text-gray-600 mb-6">Haz clic en cualquier clínica para ver información detallada</p>
      
      <!-- Barra de búsqueda -->
      <div class="mb-6">
        <div class="relative">
          <input type="text" id="searchInput" placeholder="Buscar veterinaria por nombre, dirección o comuna..." 
                class="w-full p-4 pl-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
          <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
          <button id="clearSearch" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
      
      <!-- Filtros rápidos -->
      <div class="mb-6">
        <div class="flex flex-wrap gap-3">
          <button id="filterAll" class="filter-btn active" data-filter="all">
            <i class="fas fa-list mr-2"></i>Todas
          </button>
          <button id="filter24hrs" class="filter-btn" data-filter="24hrs">
            <i class="fas fa-clock mr-2"></i>24 Horas
          </button>
          <button id="filterSpecialized" class="filter-btn" data-filter="specialized">
            <i class="fas fa-stethoscope mr-2"></i>Especializadas
          </button>
        </div>
      </div>
      
      <!-- Pestañas de comunas -->
      <div>
        <p class="text-sm text-gray-600 mb-3 font-medium">Filtrar por comuna:</p>
        <div class="scroll-container overflow-x-auto pb-3">
          <div class="flex space-x-2 min-w-max">
            <button class="comuna-tab active px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-sm" data-comuna="all">
              <i class="fas fa-globe mr-2"></i>Todas
            </button>
            <?php foreach ($comunas as $index => $comuna): ?>
              <button class="comuna-tab px-4 py-2 bg-white text-gray-700 border border-gray-300 hover:border-gray-400" data-comuna="<?php echo htmlspecialchars($comuna); ?>">
                <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i><?php echo htmlspecialchars($comuna); ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- VETERINARIAS 24 HORAS -->
    <section class="pets-section">
      <div class="max-w-7xl mx-auto px-4">
        <h2 class="section-title">Veterinarias 24 Horas</h2>
        <p class="section-subtitle">Atención continua todos los días de la semana</p>
        
        <?php if (empty($veterinarias_24hrs)): ?>
          <div class="text-center py-12">
            <i class="fas fa-clock text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No hay veterinarias 24 horas registradas</h3>
            <p class="text-gray-600">Estamos actualizando nuestra base de datos.</p>
          </div>
        <?php else: ?>
          <div id="24hrs-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6 mb-8">
            <?php foreach ($veterinarias_24hrs as $index => $vet): 
              $logo_url = obtenerLogoUrl($vet);
              $color_class = obtenerColorVeterinaria($vet['nombre']);
              $inicial = strtoupper(substr(trim($vet['nombre']), 0, 1));
              ?>
              <div class="circle-card-container" data-vet-id="<?php echo $index; ?>" data-vet-type="24hrs">
                <div class="circle-card">
                  <?php if ($logo_url): ?>
                    <div class="circle-logo">
                      <img src="<?php echo htmlspecialchars($logo_url); ?>" 
                           alt="<?php echo htmlspecialchars($vet['nombre']); ?>" 
                           class="circle-logo-img"
                           onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'<?php echo $color_class; ?> w-full h-full rounded-full flex items-center justify-center text-white text-2xl font-bold\'><?php echo $inicial; ?></div>';">
                    </div>
                  <?php else: ?>
                    <div class="circle-initial <?php echo $color_class; ?>">
                      <?php echo $inicial; ?>
                    </div>
                  <?php endif; ?>
                  <div class="circle-name">
                    <?php echo htmlspecialchars($vet['nombre']); ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- TODAS LAS VETERINARIAS -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4">
        <h2 class="section-title">Todas las Veterinarias</h2>
        <p class="section-subtitle">Encuentra la veterinaria más cercana a tu ubicación</p>
        
        <?php if (empty($veterinarias_por_comuna)): ?>
          <div class="text-center py-12">
            <i class="fas fa-map-marker-alt text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No hay veterinarias registradas</h3>
            <p class="text-gray-600">Estamos actualizando nuestra base de datos.</p>
          </div>
        <?php else: ?>
          <div id="comunas-container">
            <?php 
            $vet_index = 0;
            foreach ($veterinarias_por_comuna as $comuna => $vets): 
            ?>
            <div class="comuna-section mb-12" data-comuna="<?php echo htmlspecialchars($comuna); ?>">
              <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>
                <?php echo htmlspecialchars($comuna); ?>
                <span class="ml-3 px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">
                  <?php echo count($vets); ?> veterinarias
                </span>
              </h3>
              
              <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <?php foreach ($vets as $vet): 
                  $logo_url = obtenerLogoUrl($vet);
                  $color_class = obtenerColorVeterinaria($vet['nombre']);
                  $inicial = strtoupper(substr(trim($vet['nombre']), 0, 1));
                  ?>
                  <div class="circle-card-container" data-vet-id="<?php echo $vet_index; ?>" data-vet-type="all">
                    <div class="circle-card">
                      <?php if ($logo_url): ?>
                        <div class="circle-logo">
                          <img src="<?php echo htmlspecialchars($logo_url); ?>" 
                               alt="<?php echo htmlspecialchars($vet['nombre']); ?>" 
                               class="circle-logo-img"
                               onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'<?php echo $color_class; ?> w-full h-full rounded-full flex items-center justify-center text-white text-2xl font-bold\'><?php echo $inicial; ?></div>';">
                        </div>
                      <?php else: ?>
                        <div class="circle-initial <?php echo $color_class; ?>">
                          <?php echo $inicial; ?>
                        </div>
                      <?php endif; ?>
                      <div class="circle-name">
                        <?php echo htmlspecialchars($vet['nombre']); ?>
                      </div>
                    </div>
                  </div>
                  <?php $vet_index++; ?>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- MODAL EN FORMA DE PATITA -->
    <div class="modal-overlay" id="modalOverlay"></div>
    
    <div class="paw-modal" id="pawModal">
      <div class="modal-header">
        <button class="modal-close" id="modalClose">
          <i class="fas fa-times"></i>
        </button>
        <h2 id="modalTitle" class="text-2xl font-bold">Clínica Veterinaria</h2>
        <div class="flex items-center mt-2">
          <span id="modalComuna" class="bg-white/20 px-3 py-1 rounded-full text-sm">Comuna</span>
          <span id="modalBadge" class="ml-3 px-3 py-1 rounded-full text-sm font-semibold">Tipo</span>
        </div>
      </div>
      
      <div class="modal-content">
        <div class="modal-info-item">
          <div class="modal-icon modal-icon-location">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <div class="modal-info-text">
            <div class="modal-label">Dirección</div>
            <div id="modalDireccion" class="modal-value">Cargando...</div>
          </div>
        </div>
        
        <div class="modal-info-item">
          <div class="modal-icon modal-icon-phone">
            <i class="fas fa-phone"></i>
          </div>
          <div class="modal-info-text">
            <div class="modal-label">Teléfono</div>
            <div id="modalTelefono" class="modal-value">Cargando...</div>
          </div>
        </div>
        
        <div class="modal-info-item">
          <div class="modal-icon modal-icon-clock">
            <i class="fas fa-clock"></i>
          </div>
          <div class="modal-info-text">
            <div class="modal-label">Horario</div>
            <div id="modalHorario" class="modal-value">Cargando...</div>
          </div>
        </div>
        
        <div class="modal-info-item">
          <div class="modal-icon modal-icon-type">
            <i class="fas fa-stethoscope"></i>
          </div>
          <div class="modal-info-text">
            <div class="modal-label">Tipo de Clínica</div>
            <div id="modalTipo" class="modal-value">Cargando...</div>
          </div>
        </div>
        
        <div class="mt-8 flex gap-3">
          <button id="modalCallBtn" class="flex-1 btn-emergency py-3 text-center font-semibold rounded-lg">
            <i class="fas fa-phone-alt mr-2"></i>Llamar Ahora
          </button>
          <button id="modalCopyBtn" class="px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition flex items-center justify-center">
            <i class="fas fa-copy"></i>
          </button>
        </div>
      </div>
    </div>

    
  </div>

  <script>
    // Variables globales
    let veterinariasVisibles24hrs = 6;
    let filtroActual = 'all';
    let comunaActual = 'all';
    let terminoBusqueda = '';
    let todasVeterinarias = <?php echo json_encode(array_merge(...array_values($veterinarias_por_comuna))); ?>;
    let veterinarias24hrs = <?php echo json_encode($veterinarias_24hrs); ?>;
    let veterinariaActual = null;

    // Función para mostrar notificaciones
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

    // Función para copiar números
    function copiarNumero(numero) {
      navigator.clipboard.writeText(numero).then(() => {
        showNotification('Número copiado al portapapeles', 'success');
      }).catch(() => {
        showNotification('Error al copiar el número', 'error');
      });
    }

    // Función para subir al inicio
    function scrollToTop() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }

    // Función para abrir el modal con información de la veterinaria
    function abrirModalVeterinaria(vetIndex, tipo) {
      let veterinaria;
      
      if (tipo === '24hrs') {
        veterinaria = veterinarias24hrs[vetIndex];
      } else {
        veterinaria = todasVeterinarias[vetIndex];
      }
      
      veterinariaActual = veterinaria;
      
      // Llenar modal con datos
      document.getElementById('modalTitle').textContent = veterinaria.nombre;
      document.getElementById('modalComuna').textContent = veterinaria.comuna;
      document.getElementById('modalDireccion').textContent = veterinaria.direccion || 'No disponible';
      document.getElementById('modalTelefono').textContent = veterinaria.telefono || 'No disponible';
      document.getElementById('modalHorario').textContent = veterinaria.horario || 'No disponible';
      document.getElementById('modalTipo').textContent = veterinaria.tipo || 'No especificado';
      
      // Configurar badge
      const badge = document.getElementById('modalBadge');
      if (veterinaria.tipo && veterinaria.tipo.toLowerCase().includes('24hrs')) {
        badge.textContent = '24/7';
        badge.className = 'ml-3 px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800';
      } else if (veterinaria.tipo && veterinaria.tipo.toLowerCase().includes('especializado')) {
        badge.textContent = 'Especializado';
        badge.className = 'ml-3 px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800';
      } else {
        badge.textContent = 'Normal';
        badge.className = 'ml-3 px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800';
      }
      
      // Configurar botón de llamada
      const callBtn = document.getElementById('modalCallBtn');
      if (veterinaria.telefono) {
        callBtn.style.display = 'flex';
        callBtn.onclick = function() {
          const telefonoLimpio = veterinaria.telefono.replace(/[^0-9+]/g, '');
          window.location.href = `tel:${telefonoLimpio}`;
        };
      } else {
        callBtn.style.display = 'none';
      }
      
      // Configurar botón de copiar
      const copyBtn = document.getElementById('modalCopyBtn');
      if (veterinaria.telefono) {
        copyBtn.style.display = 'flex';
        copyBtn.onclick = function() {
          copiarNumero(veterinaria.telefono);
        };
      } else {
        copyBtn.style.display = 'none';
      }
      
      // Mostrar modal
      document.getElementById('modalOverlay').classList.add('active');
      document.getElementById('pawModal').classList.add('active');
    }

    // Función para cerrar modal
    function cerrarModal() {
      document.getElementById('modalOverlay').classList.remove('active');
      document.getElementById('pawModal').classList.remove('active');
    }

    // Función para filtrar veterinarias
    function filtrarVeterinarias() {
      const containers = document.querySelectorAll('.circle-card-container');
      let visibleCount = 0;
      
      containers.forEach(container => {
        const comunaSection = container.closest('.comuna-section');
        const comuna = comunaSection ? comunaSection.dataset.comuna : '';
        const tipo = container.dataset.vetType;
        const vetIndex = parseInt(container.dataset.vetId);
        
        let veterinaria;
        if (tipo === '24hrs') {
          veterinaria = veterinarias24hrs[vetIndex];
        } else {
          veterinaria = todasVeterinarias[vetIndex];
        }
        
        let mostrar = true;
        
        // Filtrar por comuna
        if (comunaActual !== 'all' && comuna !== comunaActual) {
          mostrar = false;
        }
        
        // Filtrar por tipo
        if (filtroActual === '24hrs' && tipo !== '24hrs') {
          mostrar = false;
        }
        
        if (filtroActual === 'specialized' && tipo === '24hrs') {
          // Las 24hrs también pueden ser especializadas
          const esEspecializada = veterinaria.tipo && 
            veterinaria.tipo.toLowerCase().includes('especializado');
          if (!esEspecializada) {
            mostrar = false;
          }
        }
        
        // Filtrar por búsqueda
        if (terminoBusqueda) {
          const nombre = veterinaria.nombre.toLowerCase();
          const direccion = veterinaria.direccion ? veterinaria.direccion.toLowerCase() : '';
          const telefono = veterinaria.telefono ? veterinaria.telefono.toLowerCase() : '';
          
          if (!nombre.includes(terminoBusqueda) && 
              !direccion.includes(terminoBusqueda) && 
              !telefono.includes(terminoBusqueda)) {
            mostrar = false;
          }
        }
        
        // Mostrar/ocultar tarjeta
        if (mostrar) {
          container.style.display = 'block';
          visibleCount++;
        } else {
          container.style.display = 'none';
        }
      });
      
      // Mostrar/ocultar secciones de comunas
      document.querySelectorAll('.comuna-section').forEach(section => {
        const containersEnSeccion = section.querySelectorAll('.circle-card-container');
        const containersVisibles = Array.from(containersEnSeccion).filter(container => container.style.display === 'block');
        
        if (containersVisibles.length === 0) {
          section.style.display = 'none';
        } else {
          section.style.display = 'block';
        }
      });
      
      // Mostrar mensaje si no hay resultados
      if (visibleCount === 0) {
        showNotification('No se encontraron veterinarias con los filtros aplicados', 'info');
      }
    }

    // Inicialización cuando se carga la página
    document.addEventListener('DOMContentLoaded', function() {
      console.log('Página de emergencias cargada');
      
      // Configurar menú móvil
      const mobileBtn = document.getElementById("mobileMenuBtn");
      const mobileMenu = document.getElementById("mobileMenu");
      const logoutBtn = document.getElementById("logoutBtn");
      const logoutBtnMobile = document.getElementById("logoutBtnMobile");

      if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener("click", () => {
          mobileMenu.classList.toggle("hidden");
        });
      }

      if (logoutBtn) {
        logoutBtn.addEventListener("click", function() {
          window.location.href = 'logout.php';
        });
      }

      if (logoutBtnMobile) {
        logoutBtnMobile.addEventListener("click", function() {
          window.location.href = 'logout.php';
        });
      }

      // Configurar dropdown del perfil
      const perfilBtn = document.getElementById('perfilBtn');
      const perfilMenu = document.getElementById('perfilMenu');

      if (perfilBtn && perfilMenu) {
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
      }
      
      // Configurar búsqueda
      const searchInput = document.getElementById('searchInput');
      const clearSearchBtn = document.getElementById('clearSearch');
      
      searchInput.addEventListener('input', function(e) {
        terminoBusqueda = e.target.value.toLowerCase().trim();
        
        if (terminoBusqueda) {
          clearSearchBtn.classList.remove('hidden');
        } else {
          clearSearchBtn.classList.add('hidden');
        }
        
        filtrarVeterinarias();
      });
      
      clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        terminoBusqueda = '';
        clearSearchBtn.classList.add('hidden');
        filtrarVeterinarias();
      });
      
      // Configurar filtros rápidos
      document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          // Remover clase active de todos los botones
          document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('active');
          });
          
          // Agregar clase active al botón clickeado
          this.classList.add('active');
          
          filtroActual = this.dataset.filter;
          filtrarVeterinarias();
          
          // Mostrar notificación
          const filtroNombres = {
            'all': 'Todas las veterinarias',
            '24hrs': 'Veterinarias 24 horas',
            'specialized': 'Veterinarias especializadas'
          };
          
          showNotification(`Mostrando: ${filtroNombres[filtroActual]}`, 'info');
        });
      });
      
      // Configurar pestañas de comunas
      document.querySelectorAll('.comuna-tab').forEach(tab => {
        tab.addEventListener('click', function() {
          // Remover clase active de todas las pestañas
          document.querySelectorAll('.comuna-tab').forEach(t => {
            t.classList.remove('active', 'bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white');
            t.classList.add('bg-white', 'text-gray-700', 'border');
          });
          
          // Agregar clase active a la pestaña clickeada
          this.classList.add('active');
          this.classList.remove('bg-white', 'text-gray-700', 'border');
          this.classList.add('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white');
          
          comunaActual = this.dataset.comuna;
          filtrarVeterinarias();
          
          // Desplazar a la sección si es una comuna específica
          if (comunaActual !== 'all') {
            const seccion = document.querySelector(`.comuna-section[data-comuna="${comunaActual}"]`);
            if (seccion) {
              seccion.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
          }
        });
      });
      
      // Configurar clic en tarjetas circulares
      document.querySelectorAll('.circle-card-container').forEach(container => {
        container.addEventListener('click', function() {
          const vetIndex = parseInt(this.dataset.vetId);
          const vetType = this.dataset.vetType;
          abrirModalVeterinaria(vetIndex, vetType);
        });
      });
      
      // Configurar cierre del modal
      document.getElementById('modalClose').addEventListener('click', cerrarModal);
      document.getElementById('modalOverlay').addEventListener('click', cerrarModal);
      
      // Cerrar modal con tecla ESC
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          cerrarModal();
        }
      });
      
      // Configurar cierre del menú móvil al hacer clic en un enlace
      document.querySelectorAll('#mobileMenu a').forEach(link => {
        link.addEventListener('click', () => {
          mobileMenu.classList.add('hidden');
        });
      });
    });
  </script>
</body>
</html>