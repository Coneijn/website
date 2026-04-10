<?php
// Conexi¨®n a la base de datos

$servername = "localhost";
$user = "alexisce_alexis";
$password = "S?7R&Ux{FP;6";
$dbname = "alexisce_sumando";

$host = 'localhost';  // Cambia estos valores seg¨²n tu configuraci¨®n

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexi¨®n a la base de datos: ' . $e->getMessage()
    ]);
    exit();
}

// Verifica si los datos 'outcome' y 'id' fueron enviados
if (isset($_POST['outcome']) && isset($_POST['id'])) {
    $resultado = $_POST['outcome'];
    $id = $_POST['id'];

    // Consulta para actualizar el resultado en la tabla 'registros'
    $sql = "UPDATE registros SET resultados = :resultado, timestamp2 = NOW() WHERE id = :id";
;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':resultado', $resultado, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Resultado actualizado exitosamente'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar el resultado'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error en la consulta: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No se recibieron los datos necesarios ("outcome" o "id")'
    ]);
}
?>
