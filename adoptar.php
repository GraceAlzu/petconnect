<?php include 'includes/header.php'; ?>

<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Adoptar una Mascota</h1>
    
    <!-- Contenido específico para la página de adopción -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Proceso de Adopción</h2>
        <p class="text-gray-600 mb-6">En PetConnect nos preocupamos por el bienestar de nuestras mascotas. Sigue estos pasos para adoptar:</p>
        
        <div class="space-y-4">
          <div class="flex items-start">
            <div class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-4">
              <i class="fas fa-search"></i>
            </div>
            <div>
              <h3 class="font-semibold text-gray-800">1. Encuentra tu compañero</h3>
              <p class="text-gray-600">Explora nuestras mascotas disponibles y encuentra la que mejor se adapte a tu hogar.</p>
            </div>
          </div>
          
          <div class="flex items-start">
            <div class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-4">
              <i class="fas fa-file-alt"></i>
            </div>
            <div>
              <h3 class="font-semibold text-gray-800">2. Completa el formulario</h3>
              <p class="text-gray-600">Llena el formulario de adopción que te enviará la fundacion.</p>
            </div>
          </div>
          
          <div class="flex items-start">
            <div class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-4">
              <i class="fas fa-handshake"></i>
            </div>
            <div>
              <h3 class="font-semibold text-gray-800">3. Entrevista</h3>
              <p class="text-gray-600">La fundación se pondrá en contacto para una entrevista y evaluación.</p>
            </div>
          </div>
          
          <div class="flex items-start">
            <div class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-4">
              <i class="fas fa-home"></i>
            </div>
            <div>
              <h3 class="font-semibold text-gray-800">4. Lleva a casa a tu nuevo amigo</h3>
              <p class="text-gray-600">Firma el contrato de adopción y lleva a tu nueva mascota a su hogar.</p>
            </div>
          </div>
        </div>
      </div>
      
      <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Requisitos para Adoptar</h2>
        <ul class="list-disc list-inside text-gray-600 space-y-2">
          <li>Ser mayor de 21 años</li>
          <li>Contar con un espacio adecuado para la mascota</li>
          <li>Comprometerse con los cuidados veterinarios necesarios</li>
          <li>Firmar el contrato de adopción</li>
          <li>Permitir visitas de seguimiento si son necesarias</li>
          <li>Comprometerse con la esterilización si la mascota no está esterilizada</li>
        </ul>
        
        <div class="mt-8 bg-indigo-50 p-6 rounded-lg">
          <h3 class="text-xl font-semibold text-gray-800 mb-3">¿Listo para adoptar?</h3>
          <p class="text-gray-600 mb-4">Regístrate o inicia sesión para comenzar el proceso de adopción.</p>
          <div class="flex gap-4">
            <a href="register.php" class="btn-primary px-6 py-3 rounded-lg font-medium">Crear cuenta</a>
            <a href="login.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">Iniciar sesión</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>