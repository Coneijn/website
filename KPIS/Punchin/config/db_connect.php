<?php

// Configuración de la conexión a la base de datos
$db_host = "localhost";
$db_user = "alexisa4_root";
$db_pass = 'O3$in@+wWUq3';
$db_name = "alexisa4_clocker";

// Crear la conexión usando MySQLi
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Verificar la conexión
if (!$conn) {
    // Si la conexión falla, se detiene la ejecución y se muestra un error.
    // En un entorno de producción, es mejor registrar este error en un archivo
    // en lugar de mostrarlo directamente al usuario.
    die("Error de conexión: " . mysqli_connect_error());
}

// Establecer el conjunto de caracteres a UTF-8 para soportar tildes y caracteres especiales
mysqli_set_charset($conn, "utf8mb4");

?>
