<?php
// Conectar a la base de datos
$dsn = 'mysql:host=localhost;dbname=alexisce_sumando'; // Cambia el nombre de tu base de datos
$usuario = 'alexisce_alexis'; // Cambia el usuario de la base de datos si es necesario
$contraseña = 'S?7R&Ux{FP;6'; // Cambia la contraseña si es necesario

try {
    $pdo = new PDO($dsn, $usuario, $contraseña);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consultar los 5 primeros del leaderboard, ordenando por la longitud de la columna 'resultados'
    $stmt = $pdo->query("SELECT id, LENGTH(resultados) AS puntaje FROM registros ORDER BY puntaje DESC LIMIT 5");

    // Obtener todos los resultados en un array asociativo
    $leaderboard = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Devolver los datos como JSON
    echo json_encode([
        'success' => true,
        'leaderboard' => $leaderboard
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error en la base de datos: ' . $e->getMessage()
    ]);
}
?>
