<?php
// Este script obtiene todos los usuarios de la base de datos para la lista desplegable.
include '../config/db_connect.php';
header('Content-Type: application/json');

$users = [];
// Seleccionamos solo los datos necesarios: id y nombre
$result = mysqli_query($conn, "SELECT id, name FROM users ORDER BY name ASC");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}

mysqli_close($conn);
// Devolvemos la lista de usuarios en formato JSON
echo json_encode($users);
?>
