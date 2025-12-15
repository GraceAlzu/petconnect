<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrarse - PetConnect</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  
  <script>
  const supabase = window.supabase.createClient(
    "https://nzivxplcmbswmdcvtxha.supabase.co",
    "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o"
  );
</script>
  
  <!-- Mapbox CSS -->
  <link href='https://api.mapbox.com/mapbox-gl-js/v2.9.2/mapbox-gl.css' rel='stylesheet' />
  <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.css" type="text/css">
  
  <style>
    :root {
      --primary: #3B82F6;
      --secondary: #10B981;
      --accent: #8B5CF6;
      --light: #F8FAFC;
      --dark: #1E293B;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      color: #334155;
      background-color: #ffffff;
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, #ff98ee 0%, #8B5CF6 50%, #10B981 100%);
    }
    
    .section-title {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 50%;
      height: 4px;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      border-radius: 2px;
    }
    
    .card {
      transition: all 0.3s ease;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      border: 1px solid #E2E8F0;
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .btn-primary {
      background: var(--primary);
      color: white;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background: #2563EB;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    }
    
    .btn-secondary {
      background: var(--secondary);
      color: white;
      transition: all 0.3s ease;
    }
    
    .btn-secondary:hover {
      background: #059669;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
    }
    
    .btn-accent {
      background: var(--accent);
      color: white;
      transition: all 0.3s ease;
    }
    
    .btn-accent:hover {
      background: #7C3AED;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);
    }
    
    .nav-link {
      position: relative;
      transition: color 0.3s ease;
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary);
      transition: width 0.3s ease;
    }
    
    .nav-link:hover::after {
      width: 100%;
    }
    
    .feature-icon {
      width: 70px;
      height: 70px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }
    
    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .error-message {
      display: none;
      margin-top: 1rem;
      padding: 0.75rem;
      background-color: #FEF2F2;
      border: 1px solid #FECACA;
      border-radius: 8px;
      color: #DC2626;
      font-size: 0.875rem;
    }
    
    .success-message {
      display: none;
      margin-top: 1rem;
      padding: 0.75rem;
      background-color: #F0FDF4;
      border: 1px solid #BBF7D0;
      border-radius: 8px;
      color: #16A34A;
      font-size: 0.875rem;
    }
    
    .user-type-option {
      border: 2px solid #E5E7EB;
      border-radius: 8px;
      padding: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-align: center;
    }
    
    .user-type-option:hover {
      border-color: #3B82F6;
      background-color: #F8FAFC;
    }
    
    .user-type-option.selected {
      border-color: #3B82F6;
      background-color: #EFF6FF;
    }
    
    .user-type-icon {
      width: 50px;
      height: 50px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 12px auto;
    }
    
    .loading-spinner {
      border: 2px solid #f3f4f6;
      border-top: 2px solid #3B82F6;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    .hidden {
      display: none;
    }
    
    /* SOLUCIÓN: Estilos corregidos para Mapbox Geocoder */
    .mapboxgl-ctrl-geocoder {
      width: 100%;
      max-width: 100%;
      border-radius: 8px;
      border: 1px solid #D1D5DB;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
      font-size: 14px;
    }
    
    /* Ajuste clave: Aumentar el padding izquierdo para que el texto no se tape con la lupa */
    .mapboxgl-ctrl-geocoder--input {
      height: 40px;
      padding: 0 12px 0 40px !important; /* Padding izquierdo aumentado */
      font-size: 14px;
      border-radius: 8px;
    }
    
    /* Ajustar posición de la lupa para que quede bien con el nuevo padding */
    .mapboxgl-ctrl-geocoder--icon-search {
      top: 13px;
      left: 12px;
      width: 18px;
      height: 18px;
    }
    
    .mapboxgl-ctrl-geocoder--button {
      background: transparent;
      right: 8px;
      top: 13px;
    }
    
    .geocoder-loading .mapboxgl-ctrl-geocoder--icon-loading {
      display: block;
    }
    

    /* Ajustes para los resultados del geocoder */
    .suggestions-wrapper {
      border-radius: 0 0 8px 8px;
      overflow: hidden;
    }
    
    /* Confirmación visual de comuna seleccionada */
    .comuna-confirmation {
      display: flex;
      align-items: center;
      margin-top: 6px;
      padding: 6px 10px;
      background-color: #f0fdf4;
      border: 1px solid #bbf7d0;
      border-radius: 6px;
      color: #16a34a;
      font-size: 12px;
    }
    
    
    #mapaFundaciones {
    position: relative;
    z-index: 0; /* NO tapar el título */
}

.mapboxgl-canvas {
    border-radius: 16px !important; /* Opcional, para verse más bonito */
}

  </style>
</head>

<body class="min-h-screen">

  <!-- HEADER -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center">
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
          <a href="login.php" class="px-4 py-2 text-gray-700 font-medium hover:text-indigo-600 transition-colors">Iniciar sesión</a>
          <a href="register.php" class="btn-primary px-4 py-2 rounded-lg font-medium">Registrarse</a>
        </div>
        <button class="md:hidden text-gray-700">
          <i class="fas fa-bars text-xl"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- REGISTER SECTION -->
  <section class="py-8 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
      <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md overflow-hidden card">
        <div class="p-8">
          <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Crear Cuenta</h2>
            <p class="text-gray-600 mt-2">Únete a la comunidad de PetConnect</p>
          </div>


          <form id="registerForm" class="space-y-6">
            <!-- Información Personal -->
            <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-2">Información Personal</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                  <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="Tu nombre">
                </div>
                
                <div>
                  <label for="apellido" class="block text-sm font-medium text-gray-700 mb-2">Apellido</label>
                  <input 
                    type="text" 
                    id="apellido" 
                    name="apellido" 
                    required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="Tu apellido">
                </div>
              </div>
            </div>

            <!-- Información de Contacto -->
            <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-2">Información de Contacto</h3>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Correo Electrónico</label>
                  <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="tu@email.com">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label for="telefono" class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                    <input 
                      type="tel" 
                      id="telefono" 
                      name="telefono" 
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                      placeholder="+56 9 1234 5678">
                  </div>
                  
                  <div>
                    <label for="comuna" class="block text-sm font-medium text-gray-700 mb-2">Comuna</label>
                    <div>
  <div id="geocoder" class="geocoder"></div>
</div>
                    <input type="hidden" id="comuna" name="comuna" required>
                    <input type="hidden" id="region" name="region">
                    <!-- SOLUCIÓN: Removemos el campo direccion_completa que no existe en la tabla -->
                    <p class="text-xs text-gray-500 mt-1">Escribe el nombre de tu comuna y selecciona una opción</p>
                    <div id="comunaConfirmation" class="comuna-confirmation hidden">
                      <i class="fas fa-check-circle mr-2"></i>
                      <span id="comunaText"></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tipo de Usuario -->
            <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-2">Tipo de Cuenta</h3>
              <p class="text-sm text-gray-600 mb-4">Selecciona el tipo de cuenta que mejor se adapte a tus necesidades</p>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="user-type-option" 
                     onclick="selectUserType('adoptante')">
                  <div class="user-type-icon bg-indigo-100 text-indigo-600">
                    <i class="fas fa-user text-xl"></i>
                  </div>
                  <h4 class="font-semibold text-gray-800">Particular</h4>
                  <p class="text-sm text-gray-600 mt-1">Puedo adoptar mascotas, publicar mascotas en adopción y vender productos</p>
                </div>
                
                <div class="user-type-option" 
                     onclick="selectUserType('fundacion')">
                  <div class="user-type-icon bg-green-100 text-green-600">
                    <i class="fas fa-heart text-xl"></i>
                  </div>
                  <h4 class="font-semibold text-gray-800">Fundación</h4>
                  <p class="text-sm text-gray-600 mt-1">Represento una organización de rescate animal</p>
                </div>
              </div>
              
              <input type="hidden" id="tipoUsuario" name="tipoUsuario" required>
            </div>

            <!-- Información Adicional para Fundaciones -->
            <div id="infoAdicional" class="hidden">
              <h3 class="text-lg font-semibold text-gray-800 mb-4">Información de la Fundación</h3>
              <div id="contenidoInfoAdicional">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de la Organización</label>
                    <input id="nombreOrganizacion" name="nombreOrganizacion" type="text" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                           placeholder="Nombre de tu fundación">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Organización</label>
                    <select id="tipoOrganizacion" name="tipoOrganizacion" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                      <option value="">Selecciona un tipo</option>
                      <option value="fundacion">Fundación</option>
                      <option value="refugio">Refugio</option>
                      <option value="rescate">Grupo de Rescate</option>
                      <option value="protectora">Protectora</option>
                      <option value="otro">Otro</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- Contraseña -->
            <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-4">Seguridad</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
                  <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="Tu contraseña">
                </div>
                
                <div>
                  <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">Confirmar Contraseña</label>
                  <input 
                    type="password" 
                    id="confirmPassword" 
                    name="confirmPassword" 
                    required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="Confirma tu contraseña">
                </div>
              </div>
              <p class="text-xs text-gray-500 mt-2">La contraseña debe tener al menos 6 caracteres</p>
            </div>

            <!-- Términos y Condiciones -->
            <div class="flex items-start">
              <input type="checkbox" id="terminos" name="terminos" required class="mt-1 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
              <label for="terminos" class="ml-2 text-sm text-gray-600">
                Acepto los <a href="#" class="text-indigo-600 hover:text-indigo-500">Términos de Servicio</a> y la <a href="#" class="text-indigo-600 hover:text-indigo-500">Política de Privacidad</a> de PetConnect
              </label>
            </div>

            <button type="submit" class="btn-primary w-full py-3 rounded-lg font-medium flex items-center justify-center">
              <span id="submitText">Crear Cuenta</span>
              <div id="loadingSpinner" class="loading-spinner ml-2" style="display: none;"></div>
            </button>

            <div class="text-center">
              <p class="text-gray-600">¿Ya tienes una cuenta? 
                <a href="login.php" class="text-indigo-600 font-medium hover:text-indigo-500">Inicia sesión aquí</a>
              </p>
            </div>
            
            <!-- Mensaje de error -->
          <div id="errorMessage" class="error-message">
            <div class="flex items-center">
              <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
              <span id="errorText" class="text-red-700 text-sm"></span>
            </div>
          </div>

          <!-- Mensaje de éxito -->
          <div id="successMessage" class="success-message">
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-500 mr-2"></i>
              <span id="successText" class="text-green-700 text-sm"></span>
            </div>
          </div>
          
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-2 section-title mx-auto">Beneficios de registrarse</h2>
      <p class="text-gray-600 text-center mb-12 max-w-2xl mx-auto">Descubre todo lo que puedes hacer con una cuenta en PetConnect</p>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Beneficios para Particulares -->
        <div class="bg-indigo-50 rounded-xl p-6">
          <div class="text-center mb-6">
            <div class="feature-icon bg-indigo-100 text-indigo-600 mx-auto">
              <i class="fas fa-user text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Para Particulares</h3>
          </div>
          <ul class="space-y-3 text-gray-600">
            <li class="flex items-start">
              <i class="fas fa-paw text-indigo-500 mt-1 mr-3"></i>
              <span>Adopta mascotas y dales un hogar amoroso</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-share-alt text-indigo-500 mt-1 mr-3"></i>
              <span>Publica mascotas en adopción si necesitas encontrarles un nuevo hogar</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-store text-indigo-500 mt-1 mr-3"></i>
              <span>Vende productos para mascotas en el marketplace</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-heart text-indigo-500 mt-1 mr-3"></i>
              <span>Guarda tus mascotas favoritas</span>
            </li>
          </ul>
        </div>

        <!-- Beneficios para Fundaciones -->
        <div class="bg-green-50 rounded-xl p-6">
          <div class="text-center mb-6">
            <div class="feature-icon bg-green-100 text-green-600 mx-auto">
              <i class="fas fa-hands-helping text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Para Fundaciones</h3>
          </div>
          <ul class="space-y-3 text-gray-600">
            <li class="flex items-start">
              <i class="fas fa-dog text-green-500 mt-1 mr-3"></i>
              <span>Publica mascotas para adopción</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-users text-green-500 mt-1 mr-3"></i>
              <span>Gestiona solicitudes de adopción</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-chart-line text-green-500 mt-1 mr-3"></i>
              <span>Controla el estado de tus mascotas</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-hand-holding-heart text-green-500 mt-1 mr-3"></i>
              <span>Conecta con adoptantes responsables</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- STATS SECTION -->
  <section class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        <div>
          <div class="stat-number">2,500+</div>
          <p class="text-gray-600">Mascotas adoptadas</p>
        </div>
        <div>
          <div class="stat-number">120+</div>
          <p class="text-gray-600">Fundaciones aliadas</p>
        </div>
        <div>
          <div class="stat-number">15,000+</div>
          <p class="text-gray-600">Productos en marketplace</p>
        </div>
        <div>
          <div class="stat-number">98%</div>
          <p class="text-gray-600">Tasa de adopciones exitosas</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-gray-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center">
              <span class="text-white text-lg">
        <img src="logo3.png"class="w-15 h-15"></span>
            </div>
            <h2 class="text-xl font-bold">PetConnect</h2>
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
          <h3 class="font-semibold text-lg mb-4">Enlaces rápidos</h3>
          <ul class="space-y-2">
            <li><a href="index.php" class="text-gray-400 hover:text-white transition-colors">Inicio</a></li>
            <li><a href="adoptar.php" class="text-gray-400 hover:text-white transition-colors">Adoptar</a></li>
            <li><a href="index.php#marketplace" class="text-gray-400 hover:text-white transition-colors">Marketplace</a></li>
            <li><a href="index.php#fundaciones" class="text-gray-400 hover:text-white transition-colors">Fundaciones</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4">Recursos</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Blog</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Preguntas frecuentes</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Guía de adopción</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Cuidado de mascotas</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4">Contacto</h3>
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
        <p>© <?php echo date('Y'); ?> PetConnect. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

    <!-- Mapbox JS -->
  <script src='https://api.mapbox.com/mapbox-gl-js/v2.9.2/mapbox-gl.js'></script>
  <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.min.js"></script>

  <script>
// Configuración de Mapbox
mapboxgl.accessToken = 'pk.eyJ1IjoiYWdzY2FyIiwiYSI6ImNtaWdrNXhzZTA3dHIzZnEyajZpcDk5c2oifQ.Aa3TfuVdhUk0O8XByoKoXg';

// Inicializar el geocoder de Mapbox
const geocoder = new MapboxGeocoder({
  accessToken: mapboxgl.accessToken,
  types: 'place,locality,neighborhood',
  countries: 'cl',
  language: 'es',
  placeholder: 'Busca tu comuna...',
  marker: false,
  bbox: [-75.644, -55.925, -66.959, -17.498],
});

// Agregar el geocoder al DOM
document.getElementById('geocoder').appendChild(geocoder.onAdd());

// Manejar los resultados del geocoder
geocoder.on('result', (e) => {
  const result = e.result;
  console.log('Resultado del geocoder:', result);
  
  let comuna = '';
  let region = '';
  
  if (result.context) {
    const locality = result.context.find(item => 
      item.id.startsWith('locality') || 
      item.id.startsWith('place') ||
      item.id.startsWith('neighborhood')
    );
    
    const regionObj = result.context.find(item => 
      item.id.startsWith('region')
    );
    
    if (locality) {
      comuna = locality.text;
    } else {
      comuna = result.text;
    }
    
    if (regionObj) {
      region = regionObj.text;
    }
  } else {
    comuna = result.text;
  }
  
  document.getElementById('comuna').value = comuna;
  document.getElementById('region').value = region;
  
  const comunaConfirmation = document.getElementById('comunaConfirmation');
  const comunaText = document.getElementById('comunaText');
  
  comunaText.textContent = `Comuna seleccionada: ${comuna}`;
  comunaConfirmation.classList.remove('hidden');
});

geocoder.on('clear', () => {
  document.getElementById('comunaConfirmation').classList.add('hidden');
});

geocoder.on('error', (e) => {
  console.error('Error del geocoder:', e);
});

// Función para seleccionar tipo de usuario
function selectUserType(tipo) {
  document.querySelectorAll('.user-type-option').forEach(option => {
    option.classList.remove('selected');
  });
  
  event.currentTarget.classList.add('selected');
  document.getElementById('tipoUsuario').value = tipo;
  
  const infoAdicional = document.getElementById('infoAdicional');
  if (tipo === 'fundacion') {
    infoAdicional.classList.remove('hidden');
    document.getElementById('nombreOrganizacion').required = true;
    document.getElementById('tipoOrganizacion').required = true;
  } else {
    infoAdicional.classList.add('hidden');
    document.getElementById('nombreOrganizacion').required = false;
    document.getElementById('tipoOrganizacion').required = false;
  }
}

// Manejar el envío del formulario
document.getElementById("registerForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  // Mostrar loading
  const submitBtn = document.querySelector('button[type="submit"]');
  const submitText = document.getElementById('submitText');
  const loadingSpinner = document.getElementById('loadingSpinner');
  
  submitText.textContent = 'Creando cuenta...';
  loadingSpinner.style.display = 'block';
  submitBtn.disabled = true;

  // Obtener valores del formulario
  const nombre = document.getElementById("nombre").value.trim();
  const apellido = document.getElementById("apellido").value.trim();
  const email = document.getElementById("email").value.trim();
  const telefono = document.getElementById("telefono").value.trim();
  const comuna = document.getElementById("comuna").value;
  const region = document.getElementById("region").value;
  const tipoUsuario = document.getElementById("tipoUsuario").value;
  const password = document.getElementById("password").value;
  const confirmPassword = document.getElementById("confirmPassword").value;
  const terminos = document.getElementById("terminos").checked;

  // Campos específicos para fundaciones
  const nombreOrganizacion = document.getElementById("nombreOrganizacion")?.value.trim() || '';
  const tipoOrganizacion = document.getElementById("tipoOrganizacion")?.value || '';

  // Elementos de mensajes
  const errorBox = document.getElementById("errorMessage");
  const errorText = document.getElementById("errorText");
  const successBox = document.getElementById("successMessage");
  const successText = document.getElementById("successText");
  
  // Ocultar mensajes anteriores
  errorBox.style.display = "none";
  successBox.style.display = "none";

  // Validaciones
  if (!nombre || !apellido || !email || !comuna || !tipoUsuario || !password || !confirmPassword) {
    showError("Por favor, completa todos los campos obligatorios.");
    resetSubmitButton();
    return;
  }

  if (!terminos) {
    showError("Debes aceptar los términos y condiciones.");
    resetSubmitButton();
    return;
  }

  if (password !== confirmPassword) {
    showError("Las contraseñas no coinciden.");
    resetSubmitButton();
    return;
  }

  if (password.length < 6) {
    showError("La contraseña debe tener al menos 6 caracteres.");
    resetSubmitButton();
    return;
  }

  if (tipoUsuario === 'fundacion' && (!nombreOrganizacion || !tipoOrganizacion)) {
    showError("Por favor, completa la información de la fundación.");
    resetSubmitButton();
    return;
  }

  try {
    // Preparar datos para enviar a PHP
    const userData = {
      email: email,
      nombre: nombre,
      apellido: apellido,
      telefono: telefono || null,
      comuna: comuna,
      region: region || null,
      tipo_usuario: tipoUsuario,
      password: password,
      confirmPassword: confirmPassword,
      terminos: terminos
    };

    // Agregar campos específicos para fundaciones
    if (tipoUsuario === 'fundacion') {
      userData.nombre_organizacion = nombreOrganizacion;
      userData.tipo_organizacion = tipoOrganizacion;
    }

    console.log('Enviando datos a PHP:', userData);

    // ⭐ REGISTRO DIRECTO EN SUPABASE AUTH
const { data, error } = await supabase.auth.signUp({
  email: email,
  password: password,
  options: {
    data: {
      nombre: nombre,
      apellido: apellido,
      telefono: telefono || null,
      comuna: comuna || null,
      region: region || null,
      tipo_usuario: tipoUsuario,
      nombre_organizacion: nombreOrganizacion || null,
      tipo_organizacion: tipoOrganizacion || null,
    }
  }
});

console.log("RESPUESTA AUTH:", data, error);

if (error) {
  throw new Error(error.message);
}
// ⭐ INSERTAR DATOS EN LA TABLA "usuarios"
const insertUser = await supabase
  .from("usuarios")
  .insert({
    id: data.user.id,
    email: email,
    nombre: nombre,
    apellido: apellido,
    telefono: telefono || null,
    comuna: comuna || null,
    region: region || null,
    tipo_usuario: tipoUsuario,
    nombre_organizacion: nombreOrganizacion || null,
    tipo_organizacion: tipoOrganizacion || null
  })
  .select()
  .single();

if (insertUser.error) {
  console.error("❌ Error insertando usuario:", insertUser.error);
  throw new Error("Error al guardar datos del usuario en la tabla principal.");
}

console.log("🔥 Usuario guardado en tabla 'usuarios':", insertUser.data);


  // ⭐ Si llegamos aquí → Supabase YA creó el usuario en auth.users
console.log("Usuario creado en SUPABASE AUTH con éxito.");

// Mostrar mensaje de éxito
successText.textContent = "¡Cuenta creada exitosamente!";
successBox.style.display = "block";

// Limpiar formulario
document.getElementById("registerForm").reset();

// Resetear selección visual
document.querySelectorAll('.user-type-option').forEach(option => {
  option.classList.remove('selected');
});
document.getElementById('infoAdicional').classList.add('hidden');
document.getElementById('comunaConfirmation').classList.add('hidden');

// Redirigir después de 3 segundos
setTimeout(() => {
  window.location.href = "login.php";
}, 3000);

  } catch (error) {
    console.error("Error en registro:", error);
    showError(error.message);
  } finally {
    resetSubmitButton();
  }
});

// Función para mostrar errores
function showError(message) {
  const errorBox = document.getElementById("errorMessage");
  const errorText = document.getElementById("errorText");
  errorText.textContent = message;
  errorBox.style.display = "block";
}

// Función para resetear el botón de envío
function resetSubmitButton() {
  const submitText = document.getElementById('submitText');
  const loadingSpinner = document.getElementById('loadingSpinner');
  const submitBtn = document.querySelector('button[type="submit"]');
  
  submitText.textContent = 'Crear Cuenta';
  loadingSpinner.style.display = 'none';
  submitBtn.disabled = false;
}

// Validación en tiempo real de contraseñas
document.getElementById("confirmPassword").addEventListener("input", function() {
  const password = document.getElementById("password").value;
  const confirmPassword = this.value;
  
  if (confirmPassword && password !== confirmPassword) {
    showError("Las contraseñas no coinciden.");
  } else if (confirmPassword && password === confirmPassword) {
    document.getElementById("errorMessage").style.display = "none";
  }
});
</script>


</body>
</html>