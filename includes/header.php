<?php
if (!isset($_SESSION)) {
    session_start();
}

// DEFINIR RUTA DE INICIO SEGÚN TIPO DE USUARIO
$ruta_inicio = "dashboard.php"; // por defecto adoptante

if (!empty($_SESSION['user_type']) && $_SESSION['user_type'] === "fundacion") {
    $ruta_inicio = "dashboard_fundacion.php";
}
?>

<style>

.header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

@keyframes fade {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade {
  animation: fade .2s ease-out;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-slide-down {
    animation: slideDown 0.25s ease-out;
}

</style>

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

            <!-- 🔥 LINK DINÁMICO SEGÚN ROL -->
            <a href="<?php echo $ruta_inicio; ?>" 
               class="nav-link text-white/90 hover:text-white transition font-medium">
               Inicio
            </a>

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

    <!-- MENU MOBILE -->
    <nav id="mobileMenu" class="md:hidden hidden flex flex-col bg-white/10 backdrop-blur-xl border-t border-white/20 py-4 px-6 space-y-4 animate-slide-down">

        <!-- 🔥 LINK DINÁMICO MOBILE -->
        <a href="<?php echo $ruta_inicio; ?>" class="text-white font-medium">Inicio</a>

        <a href="dashboard.php#mascotas" class="text-white font-medium">Adoptar</a>
        <a href="marketplace.php" class="text-white font-medium">Marketplace</a>
        <a href="dashboard.php#fundacionesCercanas" class="text-white font-medium">Fundaciones</a>
        <a href="mensajes.php" class="text-white font-medium">Mis Mensajes</a>
        <a href="perfil.php" class="text-white font-medium">Perfil</a>
        <button id="logoutBtnMobile" class="text-red-300 font-medium text-left">Cerrar sesión</button>
    </nav>
</header>

<script>

// Abrir/cerrar menú mobile
const mobileBtn = document.getElementById("mobileMenuBtn");
const mobileMenu = document.getElementById("mobileMenu");

mobileBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
});

</script>
