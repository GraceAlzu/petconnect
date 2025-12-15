<?php
header('Content-Type: text/html; charset=utf-8');

session_start();
require_once "db_config.php";

// Asegurar que la key de supabase existe
$supabase_key = $supabase_key ?? "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o";

if (!isset($_SESSION["user_id"])) {
    die("Usuario no autenticado.");
}

$usuario_id = $_SESSION["user_id"];
$orden_id = $_GET["orden_id"] ?? null;

if (!$orden_id) {
    die("Orden no especificada.");
}

// ================================
// CONFIG SUPABASE REST
// ================================
$supabase_url = "https://nzivxplcmbswmdcvtxha.supabase.co/rest/v1/";
$headers = [
    "apikey: $supabase_key",
    "Authorization: Bearer $supabase_key",
    "Content-Type: application/json"
];

// ================================
// FUNCION AUXILIAR
// ================================
function supabase_get($endpoint, $headers) {
    return json_decode(file_get_contents(
        $endpoint,
        false,
        stream_context_create([
            "http" => [
                "method" => "GET",
                "header" => implode("\r\n", $headers)
            ]
        ])
    ), true);
}

// ================================
// OBTENER DATOS DE LA ORDEN
// ================================
$orden = supabase_get(
    $supabase_url . "ordenes?id=eq.$orden_id&select=*",
    $headers
);

if (!$orden || count($orden) === 0) {
    die("Orden no encontrada.");
}

$orden_data = $orden[0];

// Verificar que la orden pertenece al usuario
if ($orden_data["usuario_id"] != $usuario_id) {
    die("No tienes permiso para ver esta orden.");
}

// Obtener usuario y vendedor
$usuario_info = supabase_get(
    $supabase_url . "usuarios?id=eq." . $orden_data["usuario_id"] . "&select=nombre,apellido,email,telefono",
    $headers
);

$vendedor_info = supabase_get(
    $supabase_url . "usuarios?id=eq." . $orden_data["vendedor_id"] . "&select=nombre,apellido,email",
    $headers
);

$usuario = $usuario_info ? $usuario_info[0] : [];
$vendedor = $vendedor_info ? $vendedor_info[0] : [];

// Obtener detalles de la orden
$detalles = supabase_get(
    $supabase_url . "ordenes_detalle?orden_id=eq.$orden_id&select=*",
    $headers
);

// ================================
// GENERAR PDF
// ================================
require_once('tcpdf/tcpdf.php'); // Necesitas descargar TCPDF: https://tcpdf.org/

// Crear nuevo PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Configurar documento
$pdf->SetCreator('PetConnect');
$pdf->SetAuthor('PetConnect');
$pdf->SetTitle('Comprobante de Pago - Orden #' . $orden_id);
$pdf->SetSubject('Comprobante de Pago');

// Eliminar header y footer por defecto
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Agregar página
$pdf->AddPage();

// Logo (puedes reemplazar con tu logo)
$logo = '<div style="text-align: center;">
            <h1 style="color: #4CAF50; font-size: 24px; margin-bottom: 5px;">PetConnect</h1>
            <p style="color: #666; font-size: 12px;">Marketplace de Mascotas</p>
         </div>';
$pdf->writeHTML($logo, true, false, true, false, '');

// Línea separadora
$pdf->Line(10, 40, 200, 40);

// Título del documento
$pdf->SetY(45);
$titulo = '<h2 style="text-align: center; color: #333; font-size: 18px;">COMPROBANTE DE PAGO</h2>';
$pdf->writeHTML($titulo, true, false, true, false, '');

// Información de la orden
$pdf->SetY(60);
$info = '
<table border="0" cellpadding="5">
    <tr>
        <td width="50%">
            <strong>Número de Orden:</strong><br>
            <span style="font-size: 16px;">#' . $orden_id . '</span>
        </td>
        <td width="50%">
            <strong>Fecha:</strong><br>
            ' . date('d/m/Y H:i', strtotime($orden_data["creado_en"])) . '
        </td>
    </tr>
    <tr>
        <td>
            <strong>ID Pago MercadoPago:</strong><br>
            ' . $orden_data["payment_id"] . '
        </td>
        <td>
            <strong>Estado:</strong><br>
            <span style="color: #4CAF50;">' . strtoupper($orden_data["estado"]) . '</span>
        </td>
    </tr>
</table>
';
$pdf->writeHTML($info, true, false, true, false, '');

// Información del cliente y vendedor
$pdf->SetY(90);
$personas = '
<table border="0" cellpadding="5">
    <tr>
        <td width="50%" style="border-right: 1px solid #ddd;">
            <strong>CLIENTE</strong><br><br>
            <strong>Nombre:</strong> ' . ($usuario["nombre"] ?? '') . ' ' . ($usuario["apellido"] ?? '') . '<br>
            <strong>Email:</strong> ' . ($usuario["email"] ?? '') . '<br>
            <strong>Teléfono:</strong> ' . ($usuario["telefono"] ?? 'No especificado') . '
        </td>
        <td width="50%">
            <strong>VENDEDOR</strong><br><br>
            <strong>Nombre:</strong> ' . ($vendedor["nombre"] ?? '') . ' ' . ($vendedor["apellido"] ?? '') . '<br>
            <strong>Email:</strong> ' . ($vendedor["email"] ?? '') . '
        </td>
    </tr>
</table>
';
$pdf->writeHTML($personas, true, false, true, false, '');

// Detalles de productos
$pdf->SetY(130);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'DETALLE DE PRODUCTOS', 0, 1, 'L');

$pdf->SetFont('helvetica', '', 10);
$header = array('Producto', 'Cantidad', 'Precio Unitario', 'Subtotal');

// Crear tabla
$table = '
<table border="1" cellpadding="5" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th width="50%"><strong>Producto</strong></th>
            <th width="15%"><strong>Cantidad</strong></th>
            <th width="20%"><strong>Precio Unitario</strong></th>
            <th width="15%"><strong>Subtotal</strong></th>
        </tr>
    </thead>
    <tbody>
';

foreach($detalles as $item) {
    $table .= '
    <tr>
        <td>' . htmlspecialchars($item["nombre"]) . '</td>
        <td align="center">' . $item["cantidad"] . '</td>
        <td align="right">$' . number_format($item["precio"], 0, ",", ".") . '</td>
        <td align="right">$' . number_format($item["subtotal"], 0, ",", ".") . '</td>
    </tr>
    ';
}

$table .= '
    </tbody>
</table>
';
$pdf->writeHTML($table, true, false, true, false, '');

// Totales
$pdf->SetY($pdf->GetY() + 10);
$totales = '
<table border="0" cellpadding="5" width="100%">
    <tr>
        <td width="75%"></td>
        <td width="25%">
            <table border="0" cellpadding="3" width="100%">
                <tr>
                    <td><strong>Subtotal:</strong></td>
                    <td align="right">$' . number_format($orden_data["total"] - $orden_data["comision"], 0, ",", ".") . '</td>
                </tr>
                <tr>
                    <td><strong>Comisión (12%):</strong></td>
                    <td align="right">$' . number_format($orden_data["comision"], 0, ",", ".") . '</td>
                </tr>
                <tr style="border-top: 1px solid #000;">
                    <td><strong>TOTAL:</strong></td>
                    <td align="right" style="font-size: 14px; font-weight: bold;">$' . number_format($orden_data["total"], 0, ",", ".") . '</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
';
$pdf->writeHTML($totales, true, false, true, false, '');

// Notas
$pdf->SetY($pdf->GetY() + 20);
$notas = '
<p style="text-align: center; font-size: 10px; color: #666;">
    --------------------------------------------------------------------<br>
    <strong>PetConnect Marketplace</strong><br>
    Comprobante generado automáticamente el ' . date('d/m/Y H:i') . '<br>
    Este documento es válido como comprobante de pago.<br>
    Para consultas contactar a: soporte@petconnect.com
</p>
';
$pdf->writeHTML($notas, true, false, true, false, '');

// Generar PDF
$pdf->Output('comprobante_orden_' . $orden_id . '.pdf', 'I');