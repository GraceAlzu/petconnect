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
    <title>Mi Perfil - PetConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #8B5CF6;
            --secondary: #10B981;
            --accent: #F59E0B;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .main-container {
            height: calc(100vh - 80px);
            overflow-y: auto;
            padding: 20px;
        }
        
        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .pet-card {
            transition: all 0.3s ease;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.5);
            height: 100%;
        }
        
        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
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
            max-height: 90vh;
            overflow-y: auto;
        }
        
        @keyframes modalSlideIn {
            from { opacity: 0; transform: translateY(-30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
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
        
        .pet-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }
        
        .pet-tab {
            padding: 10px 20px;
            background: #f3f4f6;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #6b7280;
        }
        
        .pet-tab:hover {
            background: #e5e7eb;
        }
        
        .pet-tab.active {
            background: linear-gradient(135deg, var(--primary), #6D28D9);
            color: white;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }
        
        .pet-action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .pet-action-btn {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .pet-action-btn.calendar {
            background-color: #f0f9ff;
            color: #0ea5e9;
            border: 1px solid #bae6fd;
        }
        
        .pet-action-btn.calendar:hover {
            background-color: #e0f2fe;
        }
        
        .pet-action-btn.medical {
            background-color: #fef2f2;
            color: #ef4444;
            border: 1px solid #fecaca;
        }
        
        .pet-action-btn.medical:hover {
            background-color: #fee2e2;
        }
        
        /* Estilos para el historial médico */
        .event-card {
            border-left: 4px solid;
            margin-bottom: 15px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .event-vacuna { border-left-color: #10b981; }
        .event-desparasitacion { border-left-color: #f59e0b; }
        .event-consulta { border-left-color: #3b82f6; }
        .event-cirugia { border-left-color: #ef4444; }
        .event-medicamento { border-left-color: #8b5cf6; }
        .event-recordatorio { border-left-color: #6b7280; }
        
        .event-type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .vacuna-badge { background-color: #d1fae5; color: #065f46; }
        .desparasitacion-badge { background-color: #fef3c7; color: #92400e; }
        .consulta-badge { background-color: #dbeafe; color: #1e40af; }
        .cirugia-badge { background-color: #fee2e2; color: #991b1b; }
        .medicamento-badge { background-color: #f3e8ff; color: #5b21b6; }
        .recordatorio-badge { background-color: #f3f4f6; color: #374151; }
        
        .event-date {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .event-description {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .event-notes {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .empty-history {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af;
        }
        
        .empty-history i {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
        }
    </style>
</head>

<body class="min-h-screen overflow-hidden">

<!-- Notificación -->
<div id="notification" class="notification">
    <span id="notificationText"></span>
</div>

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

        <!-- NAV DESKTOP -->
        <nav class="hidden md:flex gap-10 items-center absolute left-1/2 transform -translate-x-1/2">
          
            <a href="dashboard.php#mascotas" class="nav-link text-white/90 hover:text-white transition font-medium">Adoptar</a>
            <a href="marketplace.php" class="nav-link text-white/90 hover:text-white transition font-medium">Marketplace</a>

        </nav>

        <!-- MENÚ DERECHA -->
        <div class="hidden md:flex items-center gap-4">
            <a href="mensajes.php" class="relative flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 text-white shadow-sm border border-white/30 transition-all">
                <i class="fas fa-comments"></i> Mis Mensajes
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

    <!-- MENU MOBILE -->
    <nav id="mobileMenu" class="md:hidden hidden flex flex-col bg-white/10 backdrop-blur-xl border-t border-white/20 py-4 px-6 space-y-4 animate-slide-down">
        <a href="dashboard.php" class="text-white font-medium">Inicio</a>
        <a href="dashboard.php#mascotas" class="text-white font-medium">Adoptar</a>
        <a href="marketplace.php" class="text-white font-medium">Marketplace</a>
        <a href="mensajes.php" class="text-white font-medium">Mis Mensajes</a>
        <a href="perfil.php" class="text-white font-medium">Perfil</a>
        <button id="logoutBtnMobile" class="text-red-300 font-medium text-left">Cerrar sesión</button>
    </nav>
</header>

<!-- CONTENIDO PRINCIPAL -->
<div class="main-container">
    <div class="max-w-7xl mx-auto">
        <!-- ENCABEZADO -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent mb-2">
                Mi Perfil
            </h1>
            <p class="text-gray-600 max-w-xl mx-auto">
                Gestiona tu información personal y las mascotas a tu cuidado
            </p>
        </div>

        <!-- TABS PRINCIPALES -->
        <div class="flex gap-3 mb-8 justify-center">
            <button class="pet-tab active" onclick="showTab('perfil')">
                <i class="fas fa-user mr-2"></i>
                Información Personal
            </button>
            <button class="pet-tab" onclick="showTab('mascotas')">
                <i class="fas fa-paw mr-2"></i>
                Mis Mascotas
                <span id="mascotasCount" class="ml-2 bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">
                    0
                </span>
            </button>
        </div>

        <!-- CONTENIDO DE TABS -->
        <div id="tab-perfil" class="tab-content">
            <div class="profile-card p-8">
                <div class="flex flex-col md:flex-row gap-8">
                    <!-- FOTO DE PERFIL -->
                    <div class="md:w-1/3 text-center">
                        <div class="relative inline-block">
                            <img id="profileImage" src="" alt="Foto de perfil" 
                                class="w-32 h-32 rounded-full object-cover mx-auto border-4 border-white shadow-lg">
                            <button onclick="document.getElementById('inputFotoPerfil').click()"
                                class="absolute bottom-2 right-2 bg-purple-600 text-white p-2 rounded-full shadow-lg hover:bg-purple-700">
                                <i class="fas fa-camera"></i>
                            </button>
                            <input type="file" id="inputFotoPerfil" accept="image/*" class="hidden">
                        </div>
                        <h2 id="profileName" class="text-2xl font-bold text-gray-800 mt-4">Cargando...</h2>
                        <p id="profileEmail" class="text-gray-600">Cargando...</p>
                    </div>

                    <!-- INFORMACIÓN PERSONAL -->
                    <div class="md:w-2/3">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Información Personal</h3>
                        <form id="profileForm" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                                    <input type="text" id="inputNombre" name="nombre" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Apellido</label>
                                    <input type="text" id="inputApellido" name="apellido" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" id="inputEmail" name="email" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                                    <input type="tel" id="inputTelefono" name="telefono" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Nacimiento</label>
                                    <input type="date" id="inputFechaNacimiento" name="fecha_nacimiento" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                                <input type="text" id="inputDireccion" name="direccion" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>

                            <div class="pt-4">
                                <button type="submit" class="btn-primary px-6 py-3">
                                    <i class="fas fa-save mr-2"></i> Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB MASCOTAS -->
        <div id="tab-mascotas" class="tab-content hidden">
            <!-- BOTÓN AGREGAR MASCOTA -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Mis Mascotas</h2>
                <button onclick="openAddPetModal()" class="btn-primary px-6 py-3">
                    <i class="fas fa-plus mr-2"></i> Agregar Mascota
                </button>
            </div>

            <!-- LISTA DE MASCOTAS -->
            <div id="listaMascotas" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Las mascotas se cargarán aquí -->
            </div>

            <!-- ESTADO VACÍO -->
            <div id="emptyMascotas" class="text-center py-12 hidden">
                <div class="max-w-md mx-auto">
                    <i class="fas fa-paw text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aún no tienes mascotas registradas</h3>
                    <p class="text-gray-500 mb-6">Registra a tu primera mascota para comenzar a gestionar su historial médico y carnet.</p>
                    <button onclick="openAddPetModal()" class="btn-primary px-6 py-3">
                        <i class="fas fa-plus mr-2"></i> Registrar Primera Mascota
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL AGREGAR/EDITAR MASCOTA -->
<div id="modalMascota" class="modal">
    <div class="modal-content">
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 p-6 text-white flex justify-between items-center">
            <h2 id="modalMascotaTitulo" class="text-xl font-bold">Agregar Nueva Mascota</h2>
            <button class="close-modal text-white text-2xl hover:text-gray-200">&times;</button>
        </div>
        <div class="p-6">
            <form id="formMascota" class="space-y-4">
                <input type="hidden" id="mascotaId" name="id">
                
                <!-- FOTO -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto de la Mascota</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center cursor-pointer hover:border-purple-500 transition-colors" 
                         onclick="document.getElementById('mascotaFoto').click()">
                        <input type="file" id="mascotaFoto" accept="image/*" class="hidden" onchange="previewPetPhoto(event)">
                        <div id="photoPreviewContainer" class="hidden">
                            <img id="photoPreview" class="w-32 h-32 rounded-lg object-cover mx-auto mb-2">
                            <p class="text-sm text-gray-600">Haz clic para cambiar la foto</p>
                        </div>
                        <div id="photoUploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600">Sube una foto de tu mascota</p>
                            <p class="text-sm text-gray-500 mt-1">PNG, JPG hasta 5MB</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre *</label>
                        <input type="text" name="nombre" class="w-full p-3 border border-gray-300 rounded-lg" required placeholder="Ej: Max, Luna, etc.">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Especie *</label>
                        <select name="especie" class="w-full p-3 border border-gray-300 rounded-lg" required>
                            <option value="">Seleccionar especie</option>
                            <option value="perro">Perro</option>
                            <option value="gato">Gato</option>
                            <option value="ave">Ave</option>
                            <option value="roedor">Roedor</option>
                            <option value="reptil">Reptil</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Raza</label>
                        <input type="text" name="raza" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Ej: Labrador, Siames, etc.">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" class="w-full p-3 border border-gray-300 rounded-lg">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sexo</label>
                        <select name="sexo" class="w-full p-3 border border-gray-300 rounded-lg">
                            <option value="">Seleccionar sexo</option>
                            <option value="macho">Macho</option>
                            <option value="hembra">Hembra</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                        <input type="text" name="color" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Ej: Negro y blanco, Dorado, etc.">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Peso (kg)</label>
                        <input type="number" step="0.1" name="peso" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Ej: 5.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Esterilizado</label>
                        <select name="esterilizado" class="w-full p-3 border border-gray-300 rounded-lg">
                            <option value="">Seleccionar</option>
                            <option value="si">Sí</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Microchip</label>
                        <input type="text" name="microchip" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Número de microchip">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Color Representativo</label>
                        <input type="text" name="color_representativo" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Color principal">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notas adicionales</label>
                    <textarea name="notas" rows="3" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Información adicional sobre tu mascota..."></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1 py-3">
                        <i class="fas fa-save mr-2"></i> Guardar Mascota
                    </button>
                    <button type="button" onclick="closePetModal()" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL CALENDARIO DE MASCOTA -->
<div id="modalCalendario" class="modal">
    <div class="modal-content" style="max-width: 900px;">
        <div class="bg-gradient-to-r from-green-600 to-blue-600 p-6 text-white flex justify-between items-center">
            <h2 id="modalCalendarioTitulo" class="text-xl font-bold">Calendario de <span id="petNameCalendar"></span></h2>
            <button class="close-modal text-white text-2xl hover:text-gray-200">&times;</button>
        </div>
        <div class="p-6">
            <div id="calendarContainer">
                <div id="calendar"></div>
            </div>
            
            <div class="mt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Agregar Evento Médico</h3>
                <form id="formEvento" class="space-y-4">
                    <input type="hidden" id="eventoMascotaId" name="mascota_id">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Evento *</label>
                            <select name="tipo" class="w-full p-3 border border-gray-300 rounded-lg" required>
                                <option value="">Seleccionar tipo</option>
                                <option value="vacuna">Vacuna</option>
                                <option value="desparasitacion">Desparasitación</option>
                                <option value="consulta">Consulta Veterinaria</option>
                                <option value="cirugia">Cirugía</option>
                                <option value="medicamento">Medicamento</option>
                                <option value="recordatorio">Recordatorio</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha *</label>
                            <input type="date" name="fecha" class="w-full p-3 border border-gray-300 rounded-lg" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Descripción *</label>
                        <textarea name="descripcion" rows="3" class="w-full p-3 border border-gray-300 rounded-lg" required></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notas adicionales</label>
                        <textarea name="notas" rows="2" class="w-full p-3 border border-gray-300 rounded-lg"></textarea>
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary px-6 py-3">
                            <i class="fas fa-calendar-plus mr-2"></i> Agregar Evento
                        </button>
                        <button type="button" onclick="closeCalendarModal()" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL HISTORIAL MÉDICO -->
<div id="modalHistorial" class="modal">
    <div class="modal-content" style="max-width: 1000px; max-height: 90vh;">
        <div class="bg-gradient-to-r from-red-600 to-orange-600 p-6 text-white flex justify-between items-center">
            <h2 id="modalHistorialTitulo" class="text-xl font-bold">Historial Médico de <span id="petNameHistorial"></span></h2>
            <button class="close-modal text-white text-2xl hover:text-gray-200">&times;</button>
        </div>
        <div class="p-6 overflow-y-auto" style="max-height: calc(90vh - 120px);" id="historialContent">
            <!-- Contenido del historial médico se cargará aquí -->
        </div>
    </div>
</div>

<script>
// ==================== CONFIGURACIÓN ====================
const SUPABASE_URL = "https://nzivxplcmbswmdcvtxha.supabase.co";
const SUPABASE_ANON_KEY = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o";
const supabaseClient = supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
const usuarioId = "<?= $usuarioId ?>";

// Variables globales
let usuarioData = null;
let mascotasData = [];
let currentFotoFile = null;
let calendar = null;
let currentMascotaId = null;

// ==================== FUNCIONES PRINCIPALES ====================

async function loadUser() {
    try {
        const { data, error } = await supabaseClient
            .from('usuarios')
            .select('*')
            .eq('id', usuarioId)
            .single();

        if (error) throw error;
        usuarioData = data;
        displayUserData(data);
    } catch (error) {
        console.error('Error cargando usuario:', error);
        showNotification('Error al cargar los datos del usuario', 'error');
    }
}

function displayUserData(usuario) {
    const profileImage = document.getElementById('profileImage');
    
    if (usuario.avatar_url && usuario.avatar_url.trim() !== "") {
        profileImage.src = usuario.avatar_url;
    } else {
        profileImage.src = "https://images.unsplash.com/photo-1633332755192-727a05c4013d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80";
    }
    
    document.getElementById('profileName').textContent = 
        `${usuario.nombre || ''} ${usuario.apellido || ''}`.trim() || 'Usuario';
    document.getElementById('profileEmail').textContent = usuario.email || 'No especificado';
    
    document.getElementById('inputNombre').value = usuario.nombre || '';
    document.getElementById('inputApellido').value = usuario.apellido || '';
    document.getElementById('inputEmail').value = usuario.email || '';
    document.getElementById('inputTelefono').value = usuario.telefono || '';
    document.getElementById('inputFechaNacimiento').value = usuario.fecha_nacimiento || '';
    document.getElementById('inputDireccion').value = usuario.direccion || '';
}

async function updateUser(data) {
    try {
        const { error } = await supabaseClient
            .from('usuarios')
            .update(data)
            .eq('id', usuarioId);

        if (error) throw error;
        showNotification('Perfil actualizado correctamente', 'success');
        loadUser();
    } catch (error) {
        showNotification('Error al actualizar el perfil', 'error');
    }
}

// ==================== FUNCIONES DE MASCOTAS ====================

async function loadPets() {
    try {
        const { data, error } = await supabaseClient
            .from('mascotas_personales')
            .select('*')
            .eq('usuario_id', usuarioId)
            .order('created_at', { ascending: false });

        if (error) {
            console.error('Error cargando mascotas:', error);
            throw error;
        }
        
        mascotasData = data || [];
        console.log('Mascotas cargadas:', mascotasData);
        displayPets(mascotasData);
        updatePetCounter();
    } catch (error) {
        console.error('Error cargando mascotas:', error);
        showNotification('Error al cargar las mascotas', 'error');
    }
}

function displayPets(pets) {
    const container = document.getElementById('listaMascotas');
    const emptyState = document.getElementById('emptyMascotas');
    
    if (pets.length === 0) {
        container.innerHTML = '';
        emptyState.classList.remove('hidden');
        return;
    }
    
    emptyState.classList.add('hidden');
    
    container.innerHTML = pets.map(pet => `
        <div class="pet-card bg-white">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <img src="${pet.foto_url || getDefaultPetImage(pet.especie)}" 
                             alt="${pet.nombre}" 
                             class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md">
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">${pet.nombre || 'Sin nombre'}</h3>
                            <p class="text-gray-600 text-sm">${pet.especie ? pet.especie.charAt(0).toUpperCase() + pet.especie.slice(1) : ''} 
                            ${pet.raza ? `• ${pet.raza}` : ''}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="editPet('${pet.id}')" class="p-2 text-gray-400 hover:text-purple-600">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deletePet('${pet.id}')" class="p-2 text-gray-400 hover:text-red-600">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <div class="space-y-3 mb-4">
                    ${pet.fecha_nacimiento ? `
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-birthday-cake text-purple-500"></i>
                        <span>${calculateAge(pet.fecha_nacimiento)}</span>
                    </div>
                    ` : ''}
                    
                    ${pet.sexo ? `
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas ${pet.sexo === 'macho' ? 'fa-mars text-blue-500' : 'fa-venus text-pink-500'}"></i>
                        <span>${pet.sexo.charAt(0).toUpperCase() + pet.sexo.slice(1)}</span>
                    </div>
                    ` : ''}
                    
                    ${pet.peso ? `
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-weight text-orange-500"></i>
                        <span>${pet.peso} kg</span>
                    </div>
                    ` : ''}
                    
                    ${pet.esterilizado === 'si' ? `
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <span>Esterilizado</span>
                    </div>
                    ` : ''}
                </div>
                
                <!-- BOTONES DE ACCIÓN -->
                <div class="pet-action-buttons">
                    <button onclick="openCalendar('${pet.id}', '${pet.nombre}')" class="pet-action-btn calendar">
                        <i class="fas fa-calendar-alt"></i>
                        Calendario
                    </button>
                    <button onclick="openMedicalHistory('${pet.id}', '${pet.nombre}')" class="pet-action-btn medical">
                        <i class="fas fa-heartbeat"></i>
                        Historial
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function getDefaultPetImage(species) {
    const images = {
        perro: 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
        gato: 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
        ave: 'https://images.unsplash.com/photo-1555169062-013468b47731?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
        roedor: 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
        reptil: 'https://images.unsplash.com/photo-1530041539828-114de669390e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
        otro: 'https://images.unsplash.com/photo-1453227588063-bb302b62f50b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
    };
    return images[species] || images.otro;
}

function calculateAge(birthDate) {
    if (!birthDate) return 'Edad desconocida';
    const birth = new Date(birthDate);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) age--;
    return `${age} año${age !== 1 ? 's' : ''}`;
}

function updatePetCounter() {
    document.getElementById('mascotasCount').textContent = mascotasData.length;
}

// ==================== FUNCIONES MODALES ====================

function showTab(tabName) {
    document.querySelectorAll('.pet-tab').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
    
    document.querySelector(`.pet-tab[onclick="showTab('${tabName}')"]`).classList.add('active');
    document.getElementById(`tab-${tabName}`).classList.remove('hidden');
}

function openAddPetModal(petId = null) {
    const modal = document.getElementById('modalMascota');
    const title = document.getElementById('modalMascotaTitulo');
    
    if (petId) {
        title.textContent = 'Editar Mascota';
        document.getElementById('mascotaId').value = petId;
        fillPetForm(petId);
    } else {
        title.textContent = 'Agregar Nueva Mascota';
        document.getElementById('formMascota').reset();
        document.getElementById('mascotaId').value = '';
        document.getElementById('photoPreviewContainer').classList.add('hidden');
        document.getElementById('photoUploadPlaceholder').classList.remove('hidden');
        document.getElementById('formMascota').elements['microchip'].value = '';
        document.getElementById('formMascota').elements['color_representativo'].value = '';
    }
    
    modal.style.display = 'block';
}

function closePetModal() {
    document.getElementById('modalMascota').style.display = 'none';
    currentFotoFile = null;
}

function fillPetForm(petId) {
    const pet = mascotasData.find(p => p.id === petId);
    if (!pet) return;
    
    const form = document.getElementById('formMascota');
    
    const fieldMapping = {
        'nombre': 'nombre',
        'especie': 'especie',
        'raza': 'raza',
        'fecha_nacimiento': 'fecha_nacimiento',
        'sexo': 'sexo',
        'color': 'color',
        'peso': 'peso',
        'esterilizado': 'esterilizado',
        'microchip': 'microchip',
        'color_representativo': 'color_representativo',
        'notas': 'notas'
    };
    
    Object.keys(fieldMapping).forEach(formField => {
        const dbField = fieldMapping[formField];
        if (form.elements[formField]) {
            form.elements[formField].value = pet[dbField] || '';
        }
    });
    
    if (pet.foto_url) {
        document.getElementById('photoPreview').src = pet.foto_url;
        document.getElementById('photoPreviewContainer').classList.remove('hidden');
        document.getElementById('photoUploadPlaceholder').classList.add('hidden');
    }
}

async function savePet(formData) {
    try {
        const petId = document.getElementById('mascotaId').value;
        const data = Object.fromEntries(formData.entries());
        
        data.usuario_id = usuarioId;
        
        if (currentFotoFile) {
            const fotoUrl = await uploadPetPhoto(currentFotoFile, petId || 'nueva');
            data.foto_url = fotoUrl;
        }
        
        const petData = {
            usuario_id: data.usuario_id,
            nombre: data.nombre,
            especie: data.especie,
            raza: data.raza,
            fecha_nacimiento: data.fecha_nacimiento || null,
            sexo: data.sexo || null,
            color: data.color || null,
            color_representativo: data.color_representativo || null,
            peso: data.peso ? parseFloat(data.peso) : null,
            esterilizado: data.esterilizado || null,
            microchip: data.microchip || null,
            notas: data.notas || null,
            foto_url: data.foto_url || null,
            updated_at: new Date().toISOString()
        };
        
        console.log('Guardando mascota con datos:', petData);
        
        if (petId) {
            const { error } = await supabaseClient
                .from('mascotas_personales')
                .update(petData)
                .eq('id', petId);

            if (error) {
                console.error('Error actualizando mascota:', error);
                throw error;
            }
            
            showNotification('Mascota actualizada correctamente', 'success');
        } else {
            const { error } = await supabaseClient
                .from('mascotas_personales')
                .insert(petData);

            if (error) {
                console.error('Error creando mascota:', error);
                throw error;
            }
            
            showNotification('Mascota creada correctamente', 'success');
        }
        
        closePetModal();
        await loadPets();
        
    } catch (error) {
        console.error('Error completo al guardar mascota:', error);
        showNotification('Error al guardar la mascota: ' + error.message, 'error');
    }
}

// ==================== FUNCIONES DE HISTORIAL MÉDICO ====================

async function openMedicalHistory(petId, petName) {
    currentMascotaId = petId;
    document.getElementById('petNameHistorial').textContent = petName;
    
    // Cargar el historial médico
    await loadMedicalHistory(petId);
    
    // Mostrar el modal
    document.getElementById('modalHistorial').style.display = 'block';
}

async function loadMedicalHistory(petId) {
    try {
        const historialContent = document.getElementById('historialContent');
        historialContent.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-3xl text-purple-600"></i><p class="mt-4 text-gray-600">Cargando historial médico...</p></div>';
        
        // Obtener los eventos de la mascota
        const { data: eventos, error } = await supabaseClient
            .from('eventos_mascotas')
            .select('*')
            .eq('mascota_id', petId)
            .order('fecha', { ascending: false });
        
        if (error) {
            console.error('Error cargando historial médico:', error);
            historialContent.innerHTML = `
                <div class="empty-history">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Error al cargar el historial</h3>
                    <p class="text-gray-500">${error.message}</p>
                </div>
            `;
            return;
        }
        
        if (!eventos || eventos.length === 0) {
            historialContent.innerHTML = `
                <div class="empty-history">
                    <i class="fas fa-clipboard-list text-gray-300"></i>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">No hay registros médicos</h3>
                    <p class="text-gray-500 mb-4">Aún no hay eventos médicos registrados para esta mascota.</p>
                    <button onclick="openCalendar('${petId}', '${document.getElementById('petNameHistorial').textContent}')" class="btn-primary px-6 py-3">
                        <i class="fas fa-calendar-plus mr-2"></i> Agregar Primer Evento
                    </button>
                </div>
            `;
            return;
        }
        
        // Mostrar el historial
        historialContent.innerHTML = `
            <div class="history-header">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Registros Médicos</h3>
                    <p class="text-gray-600 text-sm">${eventos.length} evento(s) registrado(s)</p>
                </div>
                <button onclick="openCalendar('${petId}', '${document.getElementById('petNameHistorial').textContent}')" 
                        class="btn-primary px-4 py-2 text-sm">
                    <i class="fas fa-plus mr-1"></i> Nuevo Evento
                </button>
            </div>
            <div id="eventosList">
                ${eventos.map(evento => `
                    <div class="event-card event-${evento.tipo}">
                        <div class="event-type-badge ${evento.tipo}-badge">
                            ${getEventTypeName(evento.tipo)}
                        </div>
                        <div class="event-date">
                            <i class="far fa-calendar-alt mr-1"></i>
                            ${formatDate(evento.fecha)}
                        </div>
                        <div class="event-description">
                            ${evento.descripcion}
                        </div>
                        ${evento.notas ? `
                        <div class="event-notes">
                            <strong>Notas:</strong> ${evento.notas}
                        </div>
                        ` : ''}
                    </div>
                `).join('')}
            </div>
        `;
        
    } catch (error) {
        console.error('Error inesperado cargando historial:', error);
        document.getElementById('historialContent').innerHTML = `
            <div class="empty-history">
                <i class="fas fa-exclamation-triangle text-red-500"></i>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Error inesperado</h3>
                <p class="text-gray-500">Hubo un problema al cargar el historial médico.</p>
            </div>
        `;
    }
}

function getEventTypeName(tipo) {
    const tipos = {
        'vacuna': 'Vacuna',
        'desparasitacion': 'Desparasitación',
        'consulta': 'Consulta Veterinaria',
        'cirugia': 'Cirugía',
        'medicamento': 'Medicamento',
        'recordatorio': 'Recordatorio'
    };
    return tipos[tipo] || tipo;
}

function closeHistorialModal() {
    document.getElementById('modalHistorial').style.display = 'none';
}

// ==================== FUNCIONES DE FOTOS ====================

function previewPetPhoto(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('photoPreview');
    const container = document.getElementById('photoPreviewContainer');
    const placeholder = document.getElementById('photoUploadPlaceholder');
    
    if (file) {
        if (!file.type.startsWith('image/')) {
            showNotification('Por favor, selecciona una imagen válida', 'error');
            return;
        }
        
        if (file.size > 5 * 1024 * 1024) {
            showNotification('La imagen debe pesar menos de 5MB', 'error');
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
        currentFotoFile = file;
    }
}

async function uploadPetPhoto(file, petId) {
    try {
        const fileExt = file.name.split('.').pop();
        const fileName = `${petId}_${Date.now()}.${fileExt}`;
        const filePath = `mascotas-personales/${usuarioId}/${fileName}`;
        
        console.log('Subiendo foto:', filePath);
        
        const { data, error } = await supabaseClient.storage
            .from('mascotas-photos')
            .upload(filePath, file);
        
        if (error) {
            console.error('Error subiendo foto:', error);
            throw error;
        }
        
        const { data: urlData } = supabaseClient.storage
            .from('mascotas-photos')
            .getPublicUrl(filePath);
        
        console.log('Foto subida, URL:', urlData.publicUrl);
        return urlData.publicUrl;
    } catch (error) {
        console.error('Error completo subiendo foto:', error);
        throw error;
    }
}

// ==================== FUNCIONES AUXILIARES ====================

async function editPet(petId) {
    openAddPetModal(petId);
}

async function deletePet(petId) {
    if (!confirm('¿Estás seguro de que quieres eliminar esta mascota?')) return;
    
    try {
        const { error } = await supabaseClient
            .from('mascotas_personales')
            .delete()
            .eq('id', petId);
        
        if (error) throw error;
        
        showNotification('Mascota eliminada correctamente', 'success');
        await loadPets();
    } catch (error) {
        console.error('Error eliminando mascota:', error);
        showNotification('Error al eliminar la mascota', 'error');
    }
}

function showNotification(message, type = 'success') {
    const notification = document.getElementById('notification');
    const text = document.getElementById('notificationText');
    
    text.textContent = message;
    notification.className = `notification ${type}`;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 4000);
}

// ==================== FUNCIONES DE CALENDARIO ====================

function openCalendar(petId, petName) {
    currentMascotaId = petId;
    document.getElementById('petNameCalendar').textContent = petName;
    document.getElementById('eventoMascotaId').value = petId;
    
    const modal = document.getElementById('modalCalendario');
    modal.style.display = 'block';
    
    setTimeout(() => {
        initCalendar(petId);
    }, 100);
}

function closeCalendarModal() {
    document.getElementById('modalCalendario').style.display = 'none';
}

function initCalendar(petId) {
    const calendarEl = document.getElementById('calendar');
    
    if (calendar) {
        calendar.destroy();
    }
    
    calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: async function(fetchInfo, successCallback, failureCallback) {
            try {
                const { data, error } = await supabaseClient
                    .from('eventos_mascotas')
                    .select('*')
                    .eq('mascota_id', petId)
                    .gte('fecha', fetchInfo.startStr)
                    .lte('fecha', fetchInfo.endStr);
                
                if (error) throw error;
                
                const events = data.map(event => ({
                    id: event.id,
                    title: `${getEventTypeName(event.tipo)}: ${event.descripcion}`,
                    start: event.fecha,
                    color: getEventColor(event.tipo),
                    extendedProps: {
                        notas: event.notas
                    }
                }));
                
                successCallback(events);
            } catch (error) {
                failureCallback(error);
            }
        },
        eventClick: function(info) {
            alert(`${info.event.title}\n\nNotas: ${info.event.extendedProps.notas || 'No hay notas adicionales'}`);
        },
        dateClick: function(info) {
            document.getElementById('formEvento').elements.fecha.value = info.dateStr;
        }
    });
    
    calendar.render();
}

function getEventColor(eventType) {
    const colors = {
        vacuna: '#10b981',
        desparasitacion: '#f59e0b',
        consulta: '#3b82f6',
        cirugia: '#ef4444',
        medicamento: '#8b5cf6',
        recordatorio: '#6b7280'
    };
    return colors[eventType] || '#6b7280';
}

// ==================== FUNCIONES DE EVENTOS ====================

async function saveEvent(formData) {
    try {
        const data = Object.fromEntries(formData.entries());
        data.fecha = new Date(data.fecha).toISOString();
        
        const { error } = await supabaseClient
            .from('eventos_mascotas')
            .insert(data);
        
        if (error) throw error;
        
        showNotification('Evento guardado correctamente', 'success');
        document.getElementById('formEvento').reset();
        
        if (calendar) {
            calendar.refetchEvents();
        }
    } catch (error) {
        showNotification('Error al guardar el evento', 'error');
    }
}

// Función para formatear fechas
function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// ==================== EVENT LISTENERS ====================

document.addEventListener('DOMContentLoaded', function() {
    loadUser();
    loadPets();
    
    // Formulario de perfil
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        updateUser(data);
    });
    
    // Formulario de mascota
    document.getElementById('formMascota').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        savePet(formData);
    });
    
    // Formulario de eventos
    document.getElementById('formEvento')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        saveEvent(formData);
    });
    
    // Cerrar modales
    document.querySelectorAll('.close-modal').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.modal').style.display = 'none';
        });
    });
    
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });
    
    // Menú de perfil
    const perfilBtn = document.getElementById('perfilBtn');
    const perfilMenu = document.getElementById('perfilMenu');
    
    if (perfilBtn && perfilMenu) {
        perfilBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            perfilMenu.classList.toggle('hidden');
        });
        
        document.addEventListener('click', function() {
            perfilMenu.classList.add('hidden');
        });
    }
    
    // Logout
    document.getElementById('logoutBtn')?.addEventListener('click', () => {
        window.location.href = 'logout.php';
    });
    
    document.getElementById('logoutBtnMobile')?.addEventListener('click', () => {
        window.location.href = 'logout.php';
    });
    
    // Menú móvil
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            mobileMenu.classList.toggle('hidden');
        });
        
        document.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
    }
});
</script>
</body>
</html>