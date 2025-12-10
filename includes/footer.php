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

  <!-- MODAL DE DETALLES DE MASCOTA -->
  <div id="modalMascota" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="modalTitulo" class="text-2xl font-bold text-gray-800">Detalles de la Mascota</h2>
        <button class="close-modal">&times;</button>
      </div>
      <div class="modal-body">
        <div id="modalContenido">
          <!-- Contenido se llena dinámicamente con JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <script>
    // Datos de ejemplo para mascotas
    const mascotas = <?php 
      include 'data/mascotas.php';
      echo json_encode($mascotas);
    ?>;

    // Datos de ejemplo para productos
    const productos = <?php 
      include 'data/productos.php';
      echo json_encode($productos);
    ?>;

    // Estado global para evitar múltiples llamadas
    let isLoading = false;

    // Función para mostrar mascotas en la interfaz
    function mostrarMascotas(mascotas) {
      const contenedor = document.getElementById('listaMascotas');
      
      if (mascotas.length === 0) {
        document.getElementById('noResultsMascotas').classList.remove('hidden');
        contenedor.classList.add('hidden');
        return;
      }
      
      document.getElementById('noResultsMascotas').classList.add('hidden');
      contenedor.classList.remove('hidden');
      
      contenedor.innerHTML = mascotas.map(mascota => `
        <div class="card bg-white">
          <div class="relative overflow-hidden">
            <img src="${mascota.imagen_url}" 
                 alt="${mascota.nombre}" 
                 class="pet-image w-full">
            <span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'} absolute top-3 left-3">
              ${mascota.especie}
            </span>
          </div>
          <div class="p-5">
            <h3 class="text-xl font-bold text-gray-800 mb-2">${mascota.nombre}</h3>
            <div class="flex justify-between text-sm text-gray-600 mb-3">
              <span>${mascota.raza || 'Sin raza específica'}</span>
              <span>${mascota.edad || 'Edad no especificada'}</span>
            </div>
            <p class="text-sm text-gray-600 mb-4 line-clamp-2">${mascota.descripcion || 'Sin descripción disponible.'}</p>
            <div class="flex justify-between items-center">
              <span class="text-sm font-semibold ${mascota.genero === 'macho' ? 'text-blue-600' : 'text-pink-600'}">
                ${mascota.genero === 'macho' ? '♂' : '♀'} ${mascota.genero || ''}
              </span>
              <button class="btn-primary px-4 py-2 rounded-lg text-sm font-medium" onclick="verMascota(${mascota.id})">
                Conocer más
              </button>
            </div>
            <div class="mt-3 text-xs text-gray-500">
              <i class="fas fa-home mr-1"></i> ${mascota.fundacion}
            </div>
          </div>
        </div>
      `).join('');
    }

    // Función para mostrar productos en la interfaz
    function mostrarProductos(productos) {
      const contenedor = document.getElementById('listaProductos');
      
      if (productos.length === 0) {
        document.getElementById('noResultsProductos').classList.remove('hidden');
        contenedor.classList.add('hidden');
        return;
      }
      
      document.getElementById('noResultsProductos').classList.add('hidden');
      contenedor.classList.remove('hidden');
      
      contenedor.innerHTML = productos.map(producto => `
        <div class="card bg-white">
          <div class="relative overflow-hidden">
            <img src="${producto.imagen_url}" 
                 alt="${producto.nombre}" 
                 class="product-image w-full">
            <span class="marketplace-badge">Marketplace</span>
          </div>
          <div class="p-5">
            <h3 class="text-xl font-bold text-gray-800 mb-2">${producto.nombre}</h3>
            <p class="text-sm text-gray-600 mb-4 line-clamp-2">${producto.descripcion || 'Sin descripción disponible.'}</p>
            <div class="flex justify-between items-center">
              <span class="text-lg font-bold text-indigo-600">${producto.precio}</span>
              <button class="btn-accent px-4 py-2 rounded-lg text-sm font-medium">
                Comprar
              </button>
            </div>
            <div class="mt-3 text-xs text-gray-500">
              <i class="fas fa-store mr-1"></i> ${producto.vendedor}
            </div>
          </div>
        </div>
      `).join('');
    }

    // Función para filtrar mascotas por especie
    function filtrarMascotas(especie) {
      if (isLoading) return;
      
      isLoading = true;
      
      // Actualizar botones activos
      document.querySelectorAll('#adopta .filter-btn').forEach(btn => {
        btn.classList.remove('active');
      });
      event.target.classList.add('active');
      
      // Simular un pequeño retraso para una mejor experiencia de usuario
      setTimeout(() => {
        if (especie === '') {
          mostrarMascotas(mascotas);
        } else {
          const mascotasFiltradas = mascotas.filter(mascota => 
            mascota.especie === especie
          );
          mostrarMascotas(mascotasFiltradas);
        }
        
        isLoading = false;
      }, 300);
    }

    // Función para filtrar productos por categoría
    function filtrarProductos(categoria) {
      if (isLoading) return;
      
      isLoading = true;
      
      // Actualizar botones activos
      document.querySelectorAll('#marketplace .filter-btn').forEach(btn => {
        btn.classList.remove('active');
      });
      event.target.classList.add('active');
      
      // Simular un pequeño retraso para una mejor experiencia de usuario
      setTimeout(() => {
        if (categoria === '') {
          mostrarProductos(productos);
        } else {
          const productosFiltrados = productos.filter(producto => 
            producto.categoria === categoria
          );
          mostrarProductos(productosFiltrados);
        }
        
        isLoading = false;
      }, 300);
    }

    // Función para mostrar detalles de una mascota
    function verMascota(id) {
      const mascota = mascotas.find(m => m.id === id);
      if (!mascota) {
        console.error('Mascota no encontrada');
        return;
      }
      
      // Actualizar título del modal
      document.getElementById('modalTitulo').textContent = `Adoptar a ${mascota.nombre}`;
      
      // Construir contenido del modal
      const modalContenido = document.getElementById('modalContenido');
      modalContenido.innerHTML = `
        <div class="pet-details-grid">
          <div>
            <img src="${mascota.imagen_url}" alt="${mascota.nombre}" class="pet-image-large">
          </div>
          <div class="pet-info">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Información de ${mascota.nombre}</h3>
            
            <div class="info-item">
              <span class="info-label">Especie:</span>
              <span class="info-value">${mascota.especie}</span>
            </div>
            
            <div class="info-item">
              <span class="info-label">Raza:</span>
              <span class="info-value">${mascota.raza}</span>
            </div>
            
            <div class="info-item">
              <span class="info-label">Edad:</span>
              <span class="info-value">${mascota.edad}</span>
            </div>
            
            <div class="info-item">
              <span class="info-label">Género:</span>
              <span class="info-value">${mascota.genero}</span>
            </div>
            
            <div class="info-item">
              <span class="info-label">Tamaño:</span>
              <span class="info-value">${mascota.tamaño}</span>
            </div>
            
            <div class="info-item">
              <span class="info-label">Fundación:</span>
              <span class="info-value">${mascota.fundacion}</span>
            </div>
            
            <div class="info-item">
              <span class="info-label">Estado de salud:</span>
              <span class="info-value">${mascota.salud}</span>
            </div>
          </div>
        </div>
        
        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Descripción</h4>
          <p class="text-gray-600">${mascota.descripcion}</p>
        </div>
        
        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Personalidad</h4>
          <div class="flex flex-wrap gap-2">
            ${mascota.personalidad.map(tag => `<span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'}">${tag}</span>`).join('')}
          </div>
        </div>
        
        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Requisitos de adopción</h4>
          <ul class="list-disc list-inside text-gray-600">
            ${mascota.requisitos.map(req => `<li>${req}</li>`).join('')}
          </ul>
        </div>
        
        <div class="adoption-steps">
          <h4 class="text-lg font-semibold text-gray-800 mb-4">Proceso de adopción</h4>
          
          <div class="step">
            <div class="step-number">1</div>
            <div class="step-content">
              <p class="font-medium text-gray-800">Regístrate o inicia sesión</p>
              <p class="text-sm text-gray-600">Crea una cuenta en PetConnect o accede a tu cuenta existente</p>
            </div>
          </div>
          
          <div class="step">
            <div class="step-number">2</div>
            <div class="step-content">
              <p class="font-medium text-gray-800">Completa el formulario</p>
              <p class="text-sm text-gray-600">Proporciona información sobre tu hogar y experiencia con mascotas</p>
            </div>
          </div>
          
          <div class="step">
            <div class="step-number">3</div>
            <div class="step-content">
              <p class="font-medium text-gray-800">Entrevista con la fundación</p>
              <p class="text-sm text-gray-600">La fundación se pondrá en contacto para una entrevista telefónica o presencial</p>
            </div>
          </div>
          
          <div class="step">
            <div class="step-number">4</div>
            <div class="step-content">
              <p class="font-medium text-gray-800">Lleva a casa a tu nuevo compañero</p>
              <p class="text-sm text-gray-600">Firma el contrato de adopción y lleva a tu nuevo compañero a casa</p>
            </div>
          </div>
        </div>
        
        <div class="mt-8 text-center bg-indigo-50 p-6 rounded-lg">
          <h4 class="text-xl font-semibold text-gray-800 mb-3">¿Te gustaría adoptar a ${mascota.nombre}?</h4>
          <p class="text-gray-600 mb-6">Regístrate o inicia sesión para comenzar el proceso de adopción</p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="register.php" class="btn-primary px-6 py-3 rounded-lg font-medium">Crear cuenta</a>
            <a href="login.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">Iniciar sesión</a>
          </div>
          <p class="text-sm text-gray-500 mt-4">Es rápido, fácil y completamente gratuito</p>
        </div>
      `;
      
      // Mostrar el modal
      document.getElementById('modalMascota').style.display = 'block';
    }

    // Función para cerrar el modal
    function cerrarModal() {
      document.getElementById('modalMascota').style.display = 'none';
    }

    // Inicializar la página
    document.addEventListener('DOMContentLoaded', () => {
      // Simular carga de datos
      setTimeout(() => {
        document.getElementById('loaderMascotas').classList.add('hidden');
        mostrarMascotas(mascotas);
      }, 800);
      
      // Simular carga de productos
      setTimeout(() => {
        document.getElementById('loaderProductos').classList.add('hidden');
        mostrarProductos(productos);
      }, 1200);
      
      // Configurar cierre del modal
      document.querySelector('.close-modal').addEventListener('click', cerrarModal);
      
      // Cerrar modal al hacer clic fuera de él
      window.addEventListener('click', (e) => {
        if (e.target === document.getElementById('modalMascota')) {
          cerrarModal();
        }
      });

      // Configurar eventos de filtrado con delegación
      document.getElementById('adopta').addEventListener('click', (e) => {
        if (e.target.classList.contains('filter-btn')) {
          const especie = e.target.getAttribute('data-filter');
          filtrarMascotas(especie);
        }
      });

      document.getElementById('marketplace').addEventListener('click', (e) => {
        if (e.target.classList.contains('filter-btn')) {
          const categoria = e.target.getAttribute('data-filter');
          filtrarProductos(categoria);
        }
      });
    });
  </script>
  
</body>
</html>