<?php
// progreso.php - Muestra barra de progreso basada en respuestas recibidas

// Configuración
$archivo_csv = 'respuestas.csv';
$meta = 100; // Número de respuestas que consideramos como 100%

// Función para contar respuestas
function contarRespuestas($archivo) {
    if (!file_exists($archivo)) {
        return 0;
    }
    
    $lineas = file($archivo);
    // Restamos 1 para excluir el encabezado si existe
    return count($lineas) - (strpos($lineas[0], 'Fecha') !== false ? 1 : 0);
}

// Obtener progreso
$respuestas = contarRespuestas($archivo_csv);
$porcentaje = min(round(($respuestas / $meta) * 100), 100); // Máximo 100%
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progreso de Respuestas</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f5f5f5;
            margin: 0;
            flex-direction: column;
        }
        .container {
            width: 80%;
            max-width: 600px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        .progress-container {
            width: 100%;
            background-color: #e0e0e0;
            border-radius: 10px;
            margin: 20px 0;
            overflow: hidden;
        }
        .progress-bar {
            height: 30px;
            background: linear-gradient(90deg, #4CAF50, #8BC34A);
            width: <?php echo $porcentaje; ?>%;
            border-radius: 10px;
            transition: width 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .stats {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }
        .goal-info {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            font-size: 16px;
        }
        .celebrate {
            font-size: 24px;
            margin-top: 20px;
            color: #FF5722;
            font-weight: bold;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Progreso de Respuestas</h1>
        
        <div class="progress-container">
            <div class="progress-bar" id="progressBar">
                <?php echo $porcentaje; ?>%
            </div>
        </div>
        
        <div class="stats">
            <span>Respuestas obtenidas: <?php echo $respuestas; ?></span>
            <span>Meta: <?php echo $meta; ?></span>
        </div>
        
       <div class="goal-info">
    <?php if ($respuestas >= $meta): ?>
        <div class="celebrate">¡Meta alcanzada! 🎉</div>
        <p>Hemos conseguido el número objetivo de respuestas. ¡Gracias a todos por participar!</p>
    <?php else: ?>
        <p>Faltan <?php echo ($meta - $respuestas); ?> respuestas para alcanzar nuestra meta.</p>
        
        <!-- Código QR para compartir -->
        <div class="qr-container" style="margin: 20px 0;">
            <p style="font-size: 14px; color: #555;">Escanea para compartir o da click para volver a la encuesta:</p>
            <a href="encuesta.html">
            <img src="QRw.png" 
                 alt="QR para compartir encuesta"
                 style="border: 1px solid #eee; padding: 5px; background: white;"></a>
        </div>
        
        <p>¡Comparte este cuestionario con más amantes de las matemáticas!</p>
    <?php endif; ?>
</div>
    </div>

    <script>
        // Animación suave de la barra de progreso
        document.addEventListener('DOMContentLoaded', function() {
            const progressBar = document.getElementById('progressBar');
            const targetWidth = progressBar.style.width;
            progressBar.style.width = '0';
            
            setTimeout(() => {
                progressBar.style.width = targetWidth;
            }, 100);
        });
    </script>
</body>
</html>