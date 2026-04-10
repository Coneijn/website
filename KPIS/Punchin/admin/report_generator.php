<?php
session_start();
include '../config/db_connect.php'; // Ajusta la ruta si es necesario

// Proteger el script: solo para administradores logueados
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403); // Forbidden
    die("Acceso denegado.");
}

// Verificar que se recibieron las fechas del formulario
if (isset($_POST['start_date']) && isset($_POST['end_date'])) {
    
    $startDate = $_POST['start_date'] . ' 00:00:00';
    $endDate = $_POST['end_date'] . ' 23:59:59';
    
    // Preparar el nombre del archivo
    $filename = "reporte_asistencia_" . date('Y-m-d') . ".csv";
    
    // Configurar cabeceras HTTP para forzar la descarga del archivo
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    // Abrir el puntero de salida de PHP para escribir el CSV
    $output = fopen('php://output', 'w');
    
    // Escribir la fila de encabezados del CSV
    fputcsv($output, ['ID de Log', 'Nombre de Empleado', 'Email', 'Accion', 'Fecha y Hora']);
    
    // Consulta SQL para obtener los registros en el rango de fechas
    // Usamos una consulta preparada para seguridad (prevenir inyección SQL)
    $query = "SELECT tl.id, u.name, u.email, tl.action, tl.log_time 
              FROM time_logs tl
              JOIN users u ON tl.user_id = u.id
              WHERE tl.log_time BETWEEN ? AND ?
              ORDER BY tl.log_time DESC";
              
    $stmt = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $startDate, $endDate);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        // Escribir cada fila de resultados en el archivo CSV
        while ($row = mysqli_fetch_assoc($result)) {
            fputcsv($output, $row);
        }
        
        mysqli_stmt_close($stmt);
    }
    
    fclose($output);
    mysqli_close($conn);
    exit();
    
} else {
    // Si no se enviaron las fechas, redirigir o mostrar error
    header('Location: dashboard.php?error=NoDatesProvided');
    exit();
}
?>
