<?php
// chatbot_api.php - Versión corregida y simplificada
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Verificar que es una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Método no permitido. Use POST.',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

// Obtener el cuerpo de la solicitud
$input = file_get_contents('php://input');

// Verificar que hay datos
if (empty($input)) {
    echo json_encode([
        'success' => false,
        'error' => 'No se recibieron datos',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

// Decodificar JSON
$data = json_decode($input, true);

// Verificar que se recibió un mensaje
if (!isset($data['message']) || empty(trim($data['message']))) {
    echo json_encode([
        'success' => false,
        'error' => 'Mensaje vacío o no válido',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

$message = trim($data['message']);
$messageLower = strtolower($message);

// Sistema de respuestas inteligentes
function getResponse($message) {
    $messageLower = strtolower($message);
    
    // ===== SALUDOS =====
    if (strpos($messageLower, 'hola') !== false || 
        strpos($messageLower, 'buenas') !== false ||
        strpos($messageLower, 'hi') !== false ||
        strpos($messageLower, 'hello') !== false) {
        
        return "¡Hola! 👋 Soy **Peti**, tu asistente de PetConnect. 

🐾 **¿En qué puedo ayudarte hoy?**

Puedo informarte sobre:
• 🐶 **Adopción de mascotas** - Proceso seguro y responsable
• 🛍️ **Marketplace** - Más de 15,000 productos
• 📝 **Registro** - Gratuito y fácil
• 🏢 **Fundaciones** - Información para organizaciones
• 💰 **Costos** - Transparencia total

¡Hazme una pregunta específica! 😊";
    }
    
    // ===== ADOPCIÓN =====
    if (strpos($messageLower, 'adopt') !== false || 
        strpos($messageLower, 'mascota') !== false ||
        strpos($messageLower, 'perro') !== false ||
        strpos($messageLower, 'gato') !== false ||
        strpos($messageLower, 'animal') !== false) {
        
        return "🐕 **ADOPCIÓN EN PETCONNECT**

**📋 Proceso paso a paso:**
1️⃣ **Registro gratuito** en la plataforma
2️⃣ **Explora** mascotas disponibles con fotos
3️⃣ **Solicitud** de adopción online
4️⃣ **Entrevista** virtual o presencial
5️⃣ **Conocimiento** de la mascota
6️⃣ **Firma** de contrato responsable
7️⃣ **Seguimiento** durante 3 meses

**✅ Requisitos principales:**
• Mayor de 21 años
• Compromiso de cuidado responsable
• Espacio adecuado y seguro
• Recursos para atención veterinaria

**🎁 Beneficios incluidos:**
• Vacunas y desparasitación
• Esterilización/castración
• Microchip identificador
• Certificado de adopción
• Seguimiento post-adopción

¡Hemos ayudado a más de **2,500 mascotas** a encontrar hogar! ❤️";
    }
    
    // ===== MARKETPLACE =====
    if (strpos($messageLower, 'product') !== false ||
        strpos($messageLower, 'compra') !== false ||
        strpos($messageLower, 'marketplace') !== false ||
        strpos($messageLower, 'tienda') !== false ||
        strpos($messageLower, 'comprar') !== false) {
        
        return "🛍️ **MARKETPLACE PETCONNECT**

**🏷️ Categorías disponibles:**
• 🍖 **Alimentos** - Premium y especializados
• 🧸 **Juguetes** - Interactivos y educativos
• 🛏️ **Camas y casas** - Confort para tu mascota
• 🦴 **Accesorios** - Correas, collares, arneses
• 💊 **Salud** - Medicamentos y suplementos
• 🧴 **Higiene** - Shampoo, cepillos, cortaúñas

**🚚 Política de envíos:**
📦 **ENVÍO GRATIS** - En compras sobre $50,000 CLP
🚚 **Envío estándar** - $3,990 - $7,990 CLP (3-5 días)
⚡ **Envío express** - $9,990 - $14,990 CLP (24-48 horas)

**💳 Métodos de pago:**
• Tarjetas de crédito/débito
• Transferencia bancaria
• Mercado Pago
• Webpay (próximamente)

**✅ Garantías:**
• Productos 100% originales
• Calidad verificada
• Devoluciones en 30 días
• Soporte post-venta";
    }
    
    // ===== REGISTRO =====
    if (strpos($messageLower, 'registr') !== false ||
        strpos($messageLower, 'cuenta') !== false ||
        strpos($messageLower, 'crear cuenta') !== false ||
        strpos($messageLower, 'mi cuenta') !== false) {
        
        return "📝 **REGISTRO EN PETCONNECT**

**¡ES 100% GRATIS!** ✅

**👥 Tipos de cuenta:**
• 👨‍👩‍👧‍👦 **ADOPTANTE** - Para personas/familias
• 🏢 **FUNDACIÓN** - Para organizaciones de rescate

**📋 Datos necesarios (adoptante):**
1. Nombre completo
2. Correo electrónico
3. Teléfono de contacto
4. Dirección completa
5. Documento de identificación

**🏢 Para fundaciones (adicional):**
• Registro legal de la organización
• Comprobante de domicilio
• Referencias
• Datos del representante legal

**⏱️ Proceso:**
1. Haz clic en 'Registrarse'
2. Selecciona tu tipo de cuenta
3. Completa el formulario (10 minutos)
4. Verifica tu email
5. ¡Listo! Accede a todas las funciones

🔒 **Tus datos están protegidos con encriptación SSL.**";
    }
    
    // ===== COSTOS =====
    if (strpos($messageLower, 'costo') !== false ||
        strpos($messageLower, 'precio') !== false ||
        strpos($messageLower, 'gratis') !== false ||
        strpos($messageLower, 'cuánto cuesta') !== false ||
        strpos($messageLower, 'valor') !== false) {
        
        return "💰 **COSTOS Y PRECIOS**

**📝 REGISTRO:** COMPLETAMENTE GRATIS ✅

**🐶 ADOPCIÓN:**
• **Proceso de adopción:** GRATIS
• **Colaboración simbólica** (algunas fundaciones): $10,000 - $50,000 CLP
• **Esta colaboración incluye:** Vacunas, desparasitación, esterilización y chip

**🛒 MARKETPLACE:**
• **Envío GRATIS:** En compras sobre $50,000 CLP
• **Envío estándar:** $3,990 - $7,990 CLP
• **Envío express:** $9,990 - $14,990 CLP

**🎫 Descuentos especiales:**
• **Usuarios registrados:** 5% permanente
• **Adoptantes:** 10% en primera compra
• **Fundaciones:** 15% en productos veterinarios

💡 **Todos los precios incluyen IVA y no hay costos ocultos.**";
    }
    
    // ===== FUNDACIONES =====
    if (strpos($messageLower, 'fundación') !== false ||
        strpos($messageLower, 'fundacion') !== false ||
        strpos($messageLower, 'rescate') !== false ||
        strpos($messageLower, 'rescatista') !== false) {
        
        return "🏢 **PARA FUNDACIONES**

Colaboramos con **más de 120 fundaciones aliadas** en todo Chile.

**🤝 Beneficios exclusivos:**
✅ **Plataforma gratuita** para mostrar tus mascotas
✅ **Sistema de gestión** de adopciones
✅ **Seguimiento post-adopción**
✅ **Comunidad de apoyo** entre fundaciones
✅ **Recursos educativos** y capacitaciones
✅ **Descuentos** en productos veterinarios

**📋 Requisitos para unirse:**
1. Registro legal vigente
2. Comprobante de domicilio
3. Referencias de veterinarios
4. Datos del representante legal
5. Políticas de adopción claras

**📞 Contacto para fundaciones:**
✉️ fundaciones@petconnect.org
📱 +56 9 1234 5678 (extensión 2)

¡Juntos podemos salvar más vidas! 🐾❤️";
    }
    
    // ===== CONTACTO =====
    if (strpos($messageLower, 'contacto') !== false ||
        strpos($messageLower, 'teléfono') !== false ||
        strpos($messageLower, 'telefono') !== false ||
        strpos($messageLower, 'email') !== false ||
        strpos($messageLower, 'correo') !== false ||
        strpos($messageLower, 'dirección') !== false ||
        strpos($messageLower, 'direccion') !== false) {
        
        return "📞 **CONTACTO PETCONNECT**

**👨‍💼 Soporte al cliente:**
📧 **Email:** soporte@petconnect.org
📱 **Teléfono:** +56 9 1234 5678
💬 **WhatsApp:** +56 9 8765 4321
🕒 **Horario:** Lunes a Viernes 9:00 - 18:00 | Sábados 10:00 - 14:00

**📍 Ubicaciones:**
• **Oficina Central:** Av. Principal 1234, Santiago, Chile
• **Centro de Adopciones:** Calle Secundaria 567, Providencia, Chile

**🌐 Redes sociales:**
📘 **Facebook:** facebook.com/petconnect
📸 **Instagram:** @petconnect_cl
🐦 **Twitter/X:** @petconnect_cl
🎵 **TikTok:** @petconnect_chile

**📧 Canales especializados:**
• **Fundaciones:** fundaciones@petconnect.org
• **Alianzas:** alianzas@petconnect.org
• **Prensa:** prensa@petconnect.org

¡Estamos aquí para ayudarte! 😊";
    }
    
    // ===== ESTADÍSTICAS =====
    if (strpos($messageLower, 'estadística') !== false ||
        strpos($messageLower, 'número') !== false ||
        strpos($messageLower, 'numero') !== false ||
        strpos($messageLower, 'cuántos') !== false ||
        strpos($messageLower, 'cuantos') !== false ||
        strpos($messageLower, 'datos') !== false) {
        
        return "📊 **ESTADÍSTICAS PETCONNECT**

**🏆 Nuestros logros:**
• 🐕 **2,500+** mascotas adoptadas exitosamente
• 🤝 **120+** fundaciones aliadas
• 🛍️ **15,000+** productos en marketplace
• ✅ **98%** tasa de adopciones exitosas
• 👥 **10,000+** usuarios registrados
• ⭐ **4.9/5** calificación de nuestros usuarios

**🎯 Impacto social:**
• ❤️ Reducción del 40% en el abandono animal en zonas donde operamos
• 🏡 100% de las mascotas adoptadas tienen seguimiento post-adopción
• 📚 Más de 500 artículos educativos en nuestro blog
• 🎓 50+ talleres realizados sobre tenencia responsable

**🚀 Crecimiento:**
• 📈 200% crecimiento en el último año
• 🌎 Presencia en 15 regiones de Chile
• 🤝 30+ alianzas estratégicas
• 💼 50+ empleos generados

¡Cada número representa una vida mejorada! 🌟";
    }
    
    // ===== SOBRE PETCONNECT =====
    if (strpos($messageLower, 'petconnect') !== false ||
        strpos($messageLower, 'quienes son') !== false ||
        strpos($messageLower, 'qué es') !== false ||
        strpos($messageLower, 'que es') !== false ||
        strpos($messageLower, 'sobre') !== false) {
        
        return "🏢 **SOBRE PETCONNECT**

**🌟 Nuestra misión:**
Conectar mascotas con familias amorosas y facilitar el acceso a productos de calidad para el cuidado animal, promoviendo la tenencia responsable.

**❤️ Nuestros valores:**
• **Compasión** por los animales
• **Transparencia** en todos los procesos
• **Seguridad** para usuarios y mascotas
• **Innovación** en soluciones tecnológicas
• **Impacto social** positivo

**🚀 Nuestra historia:**
Fundada en 2020, PetConnect nació de la necesidad de crear una plataforma integral para la adopción responsable. Hoy somos la comunidad de mascotas más grande de Chile.

**🌍 Nuestro impacto:**
• Más de 2,500 vidas cambiadas
• Red de 120+ fundaciones aliadas
• Marketplace con 15,000+ productos
• Comunidad activa de amantes de animales

**📍 Visión 2025:**
Convertirnos en la plataforma líder de América Latina para el bienestar animal, expandiendo nuestros servicios a 5 países más.

¡Somos más que una plataforma, somos una comunidad! 🐾";
    }
    
    // ===== CUIDADOS =====
    if (strpos($messageLower, 'cuidado') !== false ||
        strpos($messageLower, 'salud') !== false ||
        strpos($messageLower, 'veterinario') !== false ||
        strpos($messageLower, 'alimento') !== false ||
        strpos($messageLower, 'vacuna') !== false) {
        
        return "🏥 **CUIDADO DE MASCOTAS**

**💉 Salud básica:**
• **Visitas veterinarias:** Al menos 1 vez al año
• **Vacunación:** Mantener al día según edad y especie
• **Desparasitación:** Cada 3-6 meses
• **Control dental:** Limpieza regular

**🍖 Alimentación:**
• **Horarios fijos:** 2-3 veces al día para perros adultos
• **Agua fresca:** Siempre disponible
• **Alimento adecuado:** Según edad, tamaño y necesidades
• **Evitar:** Chocolate, uvas, cebolla, alimentos con hueso

**🐕 Ejercicio y estimulación:**
• **Paseos diarios:** 30-60 minutos para perros
• **Juguetes interactivos:** Para evitar aburrimiento
• **Espacio adecuado:** Según tamaño de la mascota
• **Entrenamiento positivo:** Refuerzo de buenos comportamientos

**🧼 Cuidados específicos:**
• **Baño:** Cada 3-4 semanas o según necesidad
• **Cepillado:** Diario para razas de pelo largo
• **Corte de uñas:** Cada 2-4 semanas
• **Limpieza de oídos:** Semanalmente

**🚨 Señales de alerta:**
• Cambios en apetito o sed
• Letargo o apatía prolongada
• Vómitos o diarrea persistentes
• Cambios de comportamiento abruptos

💡 **Consejo:** Cada mascota es única. Consulta siempre con un veterinario profesional.";
    }
    
    // ===== PREGUNTAS FRECUENTES =====
    if (strpos($messageLower, 'puedo adoptar si vivo en departamento') !== false) {
        return "🏢 **¿Puedo adoptar si vivo en departamento?**

✅ **Sí, puedes adoptar viviendo en departamento,** siempre que:
• Garantices paseos diarios (mínimo 3 veces al día para perros)
• Tengas espacio adecuado para el tamaño de la mascota
• Cuentes con áreas verdes cercanas para ejercicio
• Consideres razas pequeñas o medianas para espacios reducidos
• Asegures que la mascota tenga suficiente estimulación mental

🐱 **Para gatos:** Los departamentos son excelentes hogares, solo asegúrate de:
• Tener ventanas con protección (mallas de seguridad)
• Proveer rascadores y áreas elevadas
• Mantener la arena sanitaria siempre limpia";
    }
    
    if (strpos($messageLower, 'qué pasa si la adopción no funciona') !== false ||
        strpos($messageLower, 'devolución') !== false) {
        return "🔄 **¿Qué pasa si la adopción no funciona?**

**🔙 Política de retorno:**
Todas las fundaciones aliadas tienen políticas claras de retorno. Si por cualquier razón la adopción no funciona:

1. **Contacta inmediatamente** a la fundación
2. **La mascota regresa** a la fundación original
3. **No hay penalizaciones** - Entendemos que cada caso es único
4. **Se busca un nuevo hogar** adecuado para la mascota

**💡 Período de adaptación:**
• Generalmente **15 días** de adaptación mutua
• **Soporte durante el proceso** de nuestro equipo
• **Asesoría gratuita** para resolver problemas comunes

**🎯 Nuestro compromiso:** El bienestar de la mascota es lo primero.";
    }
    
    // ===== RESPUESTA POR DEFECTO =====
    return "🤔 **No estoy seguro de entender tu pregunta...**

**📋 Temas sobre los que puedo ayudarte:**

🐶 **Adopción de mascotas**
• Proceso de adopción paso a paso
• Requisitos para adoptar
• Beneficios de adoptar
• Preguntas frecuentes sobre adopción

🛍️ **Marketplace de productos**
• Categorías de productos disponibles
• Políticas de envío y devolución
• Métodos de pago aceptados
• Costos y descuentos

📝 **Registro en la plataforma**
• Tipos de cuenta disponibles
• Datos requeridos para cada tipo
• Proceso de registro
• Beneficios de registrarse

💰 **Costos y precios**
• Costos de adopción
• Precios en marketplace
• Política de envíos
• Descuentos disponibles

🏢 **Fundaciones y rescatistas**
• Cómo registrar una fundación
• Beneficios para fundaciones
• Requisitos para participar
• Programa de apoyo

📞 **Contacto y soporte**
• Información de contacto
• Horarios de atención
• Ubicaciones físicas
• Redes sociales

**💡 ¿Puedes reformular tu pregunta o elegir uno de estos temas?** 😊

O si prefieres contacto directo:
• 📞 Llámanos al +56 9 1234 5678
• ✉️ Escríbenos a soporte@petconnect.org
• 📍 Visítanos en Av. Principal 1234, Santiago";
}

// Procesar y generar respuesta
try {
    $response = getResponse($message);
    
    // Devolver respuesta exitosa
    echo json_encode([
        'success' => true,
        'response' => $response,
        'timestamp' => date('Y-m-d H:i:s'),
        'message_received' => $message,
        'server_time' => date('H:i:s')
    ]);
    
} catch (Exception $e) {
    // Manejar errores
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error interno del servidor: ' . $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}
?>