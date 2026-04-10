<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// (Incluye aquí tus variables de conexión a la BD)
$db_host = "localhost";
$db_user = "alexisa4_root";
$db_pass = 'O3$in@+wWUq3';
$db_name = "alexisa4_academia";

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['player_name']) || !isset($data['education_level']) || !isset($data['physics_interest'])) {
    http_response_code(400); exit();
}

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) { http_response_code(500); exit(); }

try {
    // Busca al jugador
    $player_name = $data['player_name'];
    $stmt = $conn->prepare("SELECT player_id FROM Players WHERE player_name = ?");
    $stmt->bind_param("s", $player_name);
    $stmt->execute();
    $player_id = $stmt->get_result()->fetch_assoc()['player_id'];

    if ($player_id) {
        // Inserta o actualiza el perfil del jugador
        $stmt = $conn->prepare("INSERT INTO PlayerProfiles (player_id, education_level, physics_interest) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE education_level=VALUES(education_level), physics_interest=VALUES(physics_interest)");
        $stmt->bind_param(
            "isi",
            $player_id,
            $data['education_level'],
            $data['physics_interest']
        );
        $stmt->execute();
    }
    
    http_response_code(201);
    echo json_encode(["message" => "Encuesta guardada."]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error: " . $e->getMessage()]);
}
$conn->close();
?>