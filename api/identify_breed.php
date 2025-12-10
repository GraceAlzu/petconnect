<?php
// api/identify_breed.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Simulación de API de reconocimiento de raza
// En producción, aquí conectarías con una API real como:
// - Clarifai
// - Google Cloud Vision API
// - Microsoft Azure Computer Vision
// - Imagga

// Lista de razas comunes con probabilidades simuladas
$dog_breeds = [
    ["breed" => "Labrador Retriever", "confidence" => 0.95],
    ["breed" => "Golden Retriever", "confidence" => 0.87],
    ["breed" => "Pastor Alemán", "confidence" => 0.78],
    ["breed" => "Bulldog Francés", "confidence" => 0.65],
    ["breed" => "Beagle", "confidence" => 0.58],
    ["breed" => "Poodle", "confidence" => 0.55],
    ["breed" => "Rottweiler", "confidence" => 0.52],
    ["breed" => "Yorkshire Terrier", "confidence" => 0.49],
    ["breed" => "Boxer", "confidence" => 0.47],
    ["breed" => "Dachshund", "confidence" => 0.45]
];

$cat_breeds = [
    ["breed" => "Gato Siamés", "confidence" => 0.88],
    ["breed" => "Gato Persa", "confidence" => 0.82],
    ["breed" => "Maine Coon", "confidence" => 0.75],
    ["breed" => "Bengalí", "confidence" => 0.68],
    ["breed" => "Gato Común Europeo", "confidence" => 0.45]
];

// Determinar si es perro o gato basado en la imagen (simulado)
// En realidad, aquí analizarías la imagen con IA
$is_dog = rand(0, 1) === 1;

if ($is_dog) {
    $results = $dog_breeds;
} else {
    $results = $cat_breeds;
}

// Mezclar resultados para simular diferentes probabilidades
shuffle($results);

// Ordenar por confianza (descendente)
usort($results, function($a, $b) {
    return $b['confidence'] <=> $a['confidence'];
});

// Limitar a 5 resultados
$results = array_slice($results, 0, 5);

// Convertir confianza a porcentaje
foreach ($results as &$result) {
    $result['confidence'] = round($result['confidence'] * 100);
}

// Retornar respuesta
echo json_encode([
    'success' => true,
    'results' => $results,
    'message' => 'Identificación completada',
    'timestamp' => date('Y-m-d H:i:s')
]);
?>