<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// (Incluye aquí tus variables de conexión a la BD)
// --- 1. CONFIGURACIÓN ---
$db_host = "localhost";
$db_user = "alexisa4_root";
$db_pass = 'O3$in@+wWUq3';
$db_name = "alexisa4_academia";


$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['player_name']) || !isset($data['answers'])) {
    http_response_code(400); exit();
}

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) { http_response_code(500); exit(); }

try {
    // Busca o crea al jugador (esta lógica la puedes reutilizar)
    $player_name = $data['player_name'];
    $stmt = $conn->prepare("SELECT player_id FROM Players WHERE player_name = ?");
    $stmt->bind_param("s", $player_name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $player_id = $result->fetch_assoc()['player_id'];
    } else {
        $stmt = $conn->prepare("INSERT INTO Players (player_name) VALUES (?)");
        $stmt->bind_param("s", $player_name);
        $stmt->execute();
        $player_id = $conn->insert_id;
    }

    // Inserta cada respuesta
    $stmt = $conn->prepare("INSERT INTO ExamAnswers (player_id, question_index, selected_answer_index, is_correct) VALUES (?, ?, ?, ?)");
    foreach ($data['answers'] as $answer) {
        $stmt->bind_param(
            "iiii",
            $player_id,
            $answer['question_index'],
            $answer['selected_answer_index'],
            $answer['is_correct']
        );
        $stmt->execute();
    }
    
    http_response_code(201);
    echo json_encode(["message" => "Respuestas del examen guardadas."]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error: " . $e->getMessage()]);
}
$conn->close();
?>