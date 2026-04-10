<?php
// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nombre del archivo CSV
    $archivo_csv = 'respuestas.csv';
    
    // Verificar si el archivo existe, si no, crear encabezados
    if (!file_exists($archivo_csv)) {
        $encabezados = [
            'Fecha',
            'P1', 'P2', 'P3', 'P4', 'P5', 'P6', 'P7', 'P8', 'P9', 'P10',
            'P11', 'P12', 'P13', 'P14', 'P15', 'P16', 'P17', 'P18', 'P19', 'P20',
            'P21', 'P22', 'P23', 'P24', 'P25', 'P26', 'P27', 'P28', 'P29', 'P30'
        ];
        $file = fopen($archivo_csv, 'w');
        fputcsv($file, $encabezados);
        fclose($file);
    }
    
    // Preparar los datos para guardar
    $fecha_actual = date('Y-m-d H:i:s');
    $respuestas = [$fecha_actual];
    
    for ($i = 1; $i <= 30; $i++) {
        $respuestas[] = isset($_POST['q'.$i]) ? htmlspecialchars($_POST['q'.$i]) : '';
    }
    
    // Guardar en el archivo CSV
    $file = fopen($archivo_csv, 'a');
    fputcsv($file, $respuestas);
    fclose($file);
    
    // Mostrar mensaje de agradecimiento
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Gracias</title>
        <style>
            body { 
                font-family: Arial, sans-serif; 
                text-align: center; 
                padding: 50px; 
                background-color: #f5f5f5;
            }
            .mensaje {
                background: white;
                padding: 30px;
                border-radius: 10px;
                display: inline-block;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .volver {
                margin-top: 20px;
                display: inline-block;
                padding: 10px 20px;
                background: #2196f3;
                color: white;
                text-decoration: none;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <div class="mensaje">
            <h1>¡Gracias por tu participación!</h1>
            <p>Tus respuestas han sido guardadas correctamente.</p>
            <a href="javascript:history.back()" class="volver">Volver</a>
            <a href="progreso.php" class="volver">Ver progreso</a>
            
        </div>
    </body>
    </html>';
    exit;
}

// Si alguien intenta acceder directamente al archivo PHP
header('Location: index.html');
?>