<?php
header('Content-Type: text/html; charset=utf-8');

session_start();
require_once "db_config.php";

// Verificar login
if (!isset($_SESSION["user_id"])) {
    die("Usuario no autenticado.");
}

$usuario_id = $_SESSION["user_id"];

// =========================
// 1. DATOS DEL PAGO
// =========================
$payment_id = $_GET["payment_id"] ?? null;
$status = $_GET["status"] ?? null;

if (!$payment_id || $status !== "approved") {
    die("Pago no válido o no aprobado.");
}

// =========================
// CONFIG SUPABASE
// =========================
$supabase_url = "https://nzivxplcmbswmdcvtxha.supabase.co/rest/v1/";
$supabase_key = $supabase_key;

// =========================
// FUNCIONES SUPABASE (cURL)
// =========================

// GET
function supabase_get($endpoint, $headers) {
    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    $data = json_decode($response, true);
    curl_close($ch);

    return $data;
}

// POST
function supabase_post($endpoint, $headers, $data) {
    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    return [
        "status" => $httpCode,
        "response" => json_decode($response, true),
        "raw" => $response
    ];
}

// DELETE
function supabase_delete($endpoint, $headers) {
    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    curl_exec($ch);
    curl_close($ch);
}

// Headers REST
$headers = [
    "apikey: $supabase_key",
    "Authorization: Bearer $supabase_key",
    "Content-Type: application/json",
    "Prefer: return=representation"
];

// =========================
// 2. OBTENER CARRITO
// =========================
$carrito = supabase_get(
    $supabase_url . "carrito?usuario_id=eq.$usuario_id&select=*",
    $headers
);

if (!$carrito || count($carrito) === 0) {
    die("Carrito vacío o no encontrado.");
}

// =========================
// 3. CALCULAR TOTAL + ITEMS
// =========================
$total = 0;
$vendedor_id = null;
$items_para_detalle = [];

foreach ($carrito as $item) {
    $producto = supabase_get(
        $supabase_url . "productos?id=eq." . $item["producto_id"] . "&select=id,nombre,usuario_id,precio",
        $headers
    );

    if (!$producto) continue;

    $p = $producto[0];

    $subtotal = intval($item["cantidad"]) * floatval($p["precio"]);
    $total += $subtotal;

    $vendedor_id = $p["usuario_id"];

    $items_para_detalle[] = [
        "producto_id" => $p["id"],
        "nombre" => $p["nombre"],
        "precio" => $p["precio"],
        "cantidad" => $item["cantidad"],
        "subtotal" => $subtotal
    ];
}

$comision = round($total * 0.12, 2);

// =========================
// 4. CREAR ORDEN
// =========================

$ordenData = [
    "usuario_id" => $usuario_id,
    "vendedor_id" => $vendedor_id,
    "total" => $total,
    "comision" => $comision,
    "estado" => "pagado",
    "payment_id" => $payment_id,
    "creado_en" => date("Y-m-d H:i:s")
];

$orden_result = supabase_post(
    $supabase_url . "ordenes",
    $headers,
    $ordenData
);

// debug si falla
if ($orden_result["status"] !== 201) {
    echo "<h2>ERROR al crear orden</h2>";
    echo "<pre>";
    print_r($orden_result);
    echo "</pre>";
    die();
}

$orden_id = $orden_result["response"][0]["id"];

// =========================
// 5. GUARDAR ORDEN DETALLE
// =========================

foreach ($items_para_detalle as $item) {
    $item["orden_id"] = $orden_id;
    supabase_post($supabase_url . "ordenes_detalle", $headers, $item);
}

// =========================
// 6. LIMPIAR CARRITO
// =========================
supabase_delete(
    $supabase_url . "carrito?usuario_id=eq.$usuario_id",
    $headers
);

// =========================
// 7. OBTENER DATOS USUARIO
// =========================
$usuario_info = supabase_get(
    $supabase_url . "usuarios?id=eq.$usuario_id&select=nombre,apellido,email",
    $headers
);

$u = $usuario_info[0] ?? ["nombre" => "Usuario", "apellido" => "", "email" => ""];

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pago Exitoso - PetConnect</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50">

<div class="max-w-xl mx-auto mt-20 bg-white p-10 rounded-3xl shadow-xl">

    <div class="text-center">
        <i class="fas fa-check-circle text-green-600 text-7xl"></i>
        <h1 class="text-4xl font-bold text-green-700 mt-4">¡Pago exitoso!</h1>
        <p class="text-gray-600 mt-2">Tu orden ha sido creada correctamente.</p>
    </div>

    <div class="mt-8 bg-green-100 p-5 rounded-xl shadow">
        <p><b>Orden Nº:</b> <?= $orden_id ?></p>
        <p><b>ID Pago:</b> <?= $payment_id ?></p>
        <p><b>Total:</b> $<?= number_format($total, 0, ",", ".") ?></p>
        <p><b>Comisión:</b> $<?= number_format($comision, 0, ",", ".") ?></p>
    </div>

    <h3 class="mt-6 mb-2 text-xl font-bold">Productos:</h3>
    <?php foreach ($items_para_detalle as $item): ?>
        <div class="p-3 bg-gray-100 rounded-lg flex justify-between mb-2">
            <span><?= $item["nombre"] ?> (x<?= $item["cantidad"] ?>)</span>
            <span>$<?= number_format($item["subtotal"], 0, ",", ".") ?></span>
        </div>
    <?php endforeach; ?>

    <a href="marketplace.php" class="block mt-6 bg-green-600 text-white text-center py-3 rounded-xl">
        Volver al Marketplace
    </a>

    <a href="generar_pdf.php?orden_id=<?= $orden_id ?>" 
       class="block mt-3 bg-purple-600 text-white text-center py-3 rounded-xl">
        Descargar comprobante PDF
    </a>

</div>

</body>
</html>
