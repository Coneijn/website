<?php
// --- 1. CONFIGURACIÓN ---
// Permite que el juego (desde otro dominio) se comunique con este script
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Datos de conexión a tu base de datos MySQL
$db_host = "localhost";
$db_user = "alexisa4_root";
$db_pass = 'O3$in@+wWUq3';
$db_name = "alexisa4_academia";


// --- 2. RECIBIR DATOS ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Método no permitido."]);
    exit(); // Salir
}
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['player_name']) || !isset($data['level_index'])) {
    http_response_code(400);
    echo json_encode(["message" => "Datos incompletos."]);
    exit(); // Salir
}

// --- 3. LÓGICA DE BASE DE DATOS ---
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Error de conexión a la base de datos."]);
    exit(); // Salir
}

try {
    // ---- JUGADOR ----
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

    // ---- SESIÓN ----
    $session_id = $data['session_id'] ?? null;
    if (empty($session_id)) {
        $stmt = $conn->prepare("INSERT INTO GameSessions (player_id) VALUES (?)");
        $stmt->bind_param("i", $player_id);
        $stmt->execute();
        $session_id = $conn->insert_id;
    }

    // ---- INTENTO ----
    $stmt = $conn->prepare("INSERT INTO LevelAttempts (session_id, level_index, attempt_number, status, fail_reason, time_seconds, fuel_spent) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "iiisssd",
        $session_id,
        $data['level_index'],
        $data['attempt_number'],
        $data['status'],
        $data['fail_reason'],
        $data['time_seconds'],
        $data['fuel_spent']
    );
    $stmt->execute();

    // --- 4. RESPUESTA ---
    http_response_code(201);
    echo json_encode(["message" => "Telemetría registrada.", "session_id" => $session_id]);
    exit(); // --- LÍNEA AÑADIDA ---

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error al registrar la telemetría: " . $e->getMessage()]);
    exit(); // --- LÍNEA AÑADIDA ---
}

$conn->close();

// Asegúrate de que no haya NADA después de esta línea, ni siquiera un espacio o salto de línea.
?>