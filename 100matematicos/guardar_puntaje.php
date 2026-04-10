<?php
// Habilitar CORS (si es necesario)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Obtener los datos del POST
$data = json_decode(file_get_contents('php://input'), true);

// Validar datos
if (!isset($data['career']) || !isset($data['semester']) || !isset($data['score'])) {
    http_response_code(400);
    die(json_encode(['error' => 'Datos incompletos']));
}

// Sanitizar datos
$career = htmlspecialchars($data['career']);
$semester = intval($data['semester']);
$score = intval($data['score']);
$date = date('Y-m-d H:i:s');

// Crear línea CSV
$csvLine = [$date, $career, $semester, $score];

// Nombre del archivo
$filename = 'puntajes.csv';

// Verificar si el archivo existe para agregar encabezados si es nuevo
$writeHeaders = !file_exists($filename);

// Abrir archivo en modo append
$file = fopen($filename, 'a');

// Escribir encabezados si es necesario
if ($writeHeaders) {
    fputcsv($file, ['Fecha', 'Carrera', 'Semestre', 'Puntaje']);
}

// Escribir datos
fputcsv($file, $csvLine);
fclose($file);

// Respuesta exitosa
http_response_code(200);
echo "Puntaje guardado correctamente. ¡Gracias por jugar!";
?>