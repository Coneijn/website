<?php
header("Access-Control-Allow-Origin: https://alexiscerda.com.mx");
header("Content-Type: application/json");

$token = 'pit-706e3c02-9a17-45e7-b4d0-f56879163544';
$locationId = 'U88m4XAUqCshA1loLwuB';

// Recibir datos del frontend
$data = json_decode(file_get_contents('php://input'), true);

// Preparar datos para LeadConnector
$postData = http_build_query([
    'email' => $data['email'],
    'firstName' => $data['firstName'],
    'lastName' => $data['lastName'],
    'phone' => $data['phone'],
    'locationId' => $locationId
]);

// Configurar la solicitud a LeadConnector
$options = [
    'http' => [
        'header' => "Authorization: Bearer $token\r\n" .
                    "Version: 2021-07-28\r\n" .
                    "Content-type: application/x-www-form-urlencoded\r\n",
        'method' => 'POST',
        'content' => $postData
    ]
];

$context = stream_context_create($options);
$result = file_get_contents('https://services.leadconnectorhq.com/contacts', false, $context);

if ($result === FALSE) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al conectar con LeadConnector']);
} else {
    echo $result;
}
?>