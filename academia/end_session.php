<?php
// Permite las peticiones
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

// No se devuelve contenido
http_response_code(204); // No Content

// --- 1. CONFIGURACIÓN ---
$db_host = "localhost";
$db_user = "alexisa4_root";
$db_pass = 'O3$in@+wWUq3';
$db_name = "alexisa4_academia";

// --- 2. RECIBIR Y ACTUALIZAR ---
// sendBeacon envía los datos como POST, no como JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['session_id'])) {
    
    $session_id = $_POST['session_id'];
    
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if (!$conn->connect_error) {
        // Preparamos la consulta para actualizar la hora de finalización
        $stmt = $conn->prepare("UPDATE GameSessions SET session_end_time = CURRENT_TIMESTAMP WHERE session_id = ?");
        $stmt->bind_param("i", $session_id); // 'i' porque session_id es un entero
        $stmt->execute();
        $conn->close();
    }
}
?>