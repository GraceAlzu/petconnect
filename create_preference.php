<?php
header("Content-Type: application/json");

ini_set('display_errors', 0);
error_reporting(0);

require __DIR__ . '/vendor/autoload.php';

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;

MercadoPagoConfig::setAccessToken("APP_USR-2689442740020059-120417-8d71faa3158cd675c370462d12cdeb80-1124754249");

$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input["items"])) {
    echo json_encode(["error" => "Datos inv¨¢lidos"]);
    exit;
}

$items = [];
foreach ($input["items"] as $i) {
    if (!isset($i["title"], $i["unit_price"], $i["quantity"])) continue;

    $items[] = [
        "title" => $i["title"],
        "unit_price" => floatval($i["unit_price"]),
        "quantity" => intval($i["quantity"])
    ];
}

$payer = [
    "name"      => $input["payer"]["name"] ?? "Cliente",
    "surname"   => $input["payer"]["surname"] ?? "",
    "email"     => $input["payer"]["email"] ?? "cliente@grang.cl",

    "identification" => [
        "type"   => "RUT",
        "number" => $input["payer"]["rut"] ?? "11111111-1"
    ],

    "address" => [
        "street_name"   => $input["payer"]["address"] ?? "Sin direcciÃ³n",
        "street_number" => intval($input["payer"]["number"] ?? 0),
        "zip_code"      => $input["payer"]["zip"] ?? "0000000"
    ],

    "phone" => [
        "area_code" => "56",
        "number"    => $input["payer"]["phone"] ?? "000000000"
    ]
];

$client = new PreferenceClient();

try {
    $preference = $client->create([
        "items" => $items,
        "payer" => $payer,

        "back_urls" => [
            "success" => "https://grang.cl/petconnect/pago_exitoso.php",
            "pending" => "https://grang.cl/petconnect/pago_pendiente.php",
            "failure" => "https://grang.cl/petconnect/pago_fallido.php"
        ],

        "auto_return" => "approved"
    ]);

    echo json_encode([
        "init_point" => $preference->init_point
    ]);

} catch (Exception $e) {
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}
