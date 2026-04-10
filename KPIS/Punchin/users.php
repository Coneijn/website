<?php
// --- Script temporal para añadir usuarios ---
// ADVERTENCIA: Eliminar este archivo después de usarlo.

include 'config/db_connect.php';

echo "<h1>Añadiendo usuarios al sistema...</h1>";

// Lista de usuarios a añadir
$users_to_add = [
    ['name' => 'Kenny', 'email' => 'kennyelitevirtualassistants@gmail.com']
];

// Contraseña dummy (el sistema no la usará, pero el campo en la BD no puede ser nulo)
$dummy_password = "password123";
$hashed_password = password_hash($dummy_password, PASSWORD_DEFAULT);
$role = 'employee';

// Prepara la sentencia de inserción
$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");

$count = 0;
foreach ($users_to_add as $user) {
    // Vincula los parámetros
    mysqli_stmt_bind_param($stmt, "ssss", $user['name'], $user['email'], $hashed_password, $role);
    
    // Ejecuta y cuenta
    if (mysqli_stmt_execute($stmt)) {
        echo "Usuario añadido: " . htmlspecialchars($user['name']) . "<br>";
        $count++;
    } else {
        // Ignora errores de email duplicado para poder correr el script varias veces sin problemas
        if (mysqli_errno($conn) !== 1062) {
             echo "<strong>Error añadiendo a " . htmlspecialchars($user['name']) . ": " . mysqli_error($conn) . "</strong><br>";
        } else {
             echo "Usuario ya existente: " . htmlspecialchars($user['name']) . "<br>";
        }
    }
}

echo "<h3>Proceso completado.</h3>";
echo "<p><strong>" . $count . " nuevos usuarios</strong> han sido añadidos a la base de datos.</p>";
echo "<a href='index.php'>Volver a la aplicación</a>";

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
