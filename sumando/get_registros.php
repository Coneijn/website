<?php
// archivo: get_registros.php

// Conexión a la base de datos (cambia los valores según tu configuración)
$conexion = new mysqli("localhost", "alexisce_alexis", "S?7R&Ux{FP;6", "alexisce_sumando");

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Consulta para obtener los registros
$sql = "SELECT Id, timestamp, edad, timestamp2, resultados FROM registros";
$resultado = $conexion->query($sql);

$registros = array();

if ($resultado->num_rows > 0) {
    // Procesar cada fila
    while ($fila = $resultado->fetch_assoc()) {
        $registros[] = $fila;
    }
}
echo json_encode($registros);

$conexion->close();
?>