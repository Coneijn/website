<?php
// Configurar los detalles de la conexión a la base de datos

$servername = "localhost";
$username = "alexisce_alexis";
$password = "S?7R&Ux{FP;6";
$dbname = "alexisce_sumando";

// Crear conexión a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error en la conexión a la base de datos']));
}

// Verificar que se haya enviado la edad por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['age'])) {
    $age = intval($_POST['age']);

    // Preparar y ejecutar la consulta SQL para insertar la edad
    $stmt = $conn->prepare("INSERT INTO registros (edad,resultados) VALUES (?,'')");
    $stmt->bind_param("i", $age);

    if ($stmt->execute()) {
        // Obtener el id insertado
        $id = $stmt->insert_id;

        // Responder con éxito y enviar el id de vuelta al frontend
        echo json_encode(['success' => true, 'id' => $id]);
    } else {
        // En caso de error en la inserción
        echo json_encode(['success' => false, 'message' => 'Error al insertar la edad']);
    }

    // Cerrar la consulta
    $stmt->close();
} else {
    // Si no se envió la edad
    echo json_encode(['success' => false, 'message' => 'Edad no enviada correctamente']);
}

// Cerrar la conexión
$conn->close();
?>
