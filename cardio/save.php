<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = 'progreso.csv';
    $is_new = !file_exists($file);
    $handle = fopen($file, 'a');

    if ($is_new) {
        fputcsv($handle, ['Fecha', 'Hora', 'Tipo', 'Peso_Actual', 'Duracion_Seg', 'Kcal', 'Reps_Fuerza', 'Carga_kg', 'Descripcion_Comida']);
    }

    $tipo = $_POST['tipo']; 
    $data = [
        date('Y-m-d'),
        date('H:i:s'),
        $tipo,
        $_POST['weight'] ?? 0,
        $_POST['seconds'] ?? 0,
        $_POST['kcal'] ?? 0,
        $_POST['reps'] ?? 0,
        $_POST['carga'] ?? 0,
        $_POST['comida'] ?? '' // Nuevo campo de texto
    ];

    fputcsv($handle, $data);
    fclose($handle);
    echo "Registro exitoso: $tipo";
}
?>