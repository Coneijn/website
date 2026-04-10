<?php
session_start();

// Definimos las 30 preguntas basadas en el repositorio
$preguntas = [
    "¿Qué framework principal y enrutador (router) utiliza este proyecto para el frontend según la estructura de carpetas?",
    "¿Qué ORM (Object-Relational Mapping) se está utilizando para definir la base de datos y hacer consultas?",
    "Menciona al menos tres tipos de paneles de control (dashboards) orientados a diferentes roles de usuario que existen en la estructura de rutas (app/).",
    "¿En qué archivo se define la estructura y los esquemas de las tablas de la base de datos principal?",
    "¿Qué servicio o infraestructura en la nube sugiere el uso de lib/s3-actions.ts para el almacenamiento de archivos?",
    "¿Dónde se almacenan y gestionan los archivos de migración que actualizan la base de datos a lo largo del tiempo?",
    "¿Qué archivo se encarga de definir la configuración de ESLint para mantener los estándares de código en el proyecto?",
    "¿Para qué crees que sirve el directorio app/blog/ en la aplicación y qué indica sobre las capacidades de la plataforma?",
    "¿Qué biblioteca de CSS o motor de estilos parece estar utilizando el proyecto al tener un archivo postcss.config.mjs y globals.css?",
    "Menciona el directorio donde se ubican la mayoría de los componentes reutilizables de la interfaz de usuario.",
    "¿Cómo maneja la aplicación las rutas dinámicas para visualizar los detalles de una propiedad o un artículo del blog (qué sintaxis de carpeta se usa)?",
    "Explica el propósito probable del componente app/components/LanguageSwitch.tsx en la interfaz.",
    "Según los nombres de las carpetas y archivos como app/map/MapClient.tsx y app/map/MapSplitView.tsx, ¿qué funcionalidad principal de búsqueda ofrece la plataforma?",
    "¿Qué indican las funciones ubicadas en app/actions/ sobre cómo interactúa el cliente con el servidor en Next.js?",
    "¿Qué función parece cumplir la ruta dinámica app/access/[token]/page.tsx y app/welcome/[token]/page.tsx en el flujo de los usuarios?",
    "Al revisar app/api/webhoooks/crm-account-creation/route.ts, ¿qué patrón de integración se está utilizando para comunicarse con plataformas externas?",
    "¿Qué tipo de funcionalidad financiera expone la plataforma a los usuarios a través del componente MortgageCalculator.tsx?",
    "Según los archivos en prisma/migrations/, ¿cómo se evidencia que se ha implementado la funcionalidad de seguimiento de precios?",
    "¿Cuál es la diferencia entre el renderizado de StaticPropertyMap.tsx y MapClient.tsx dentro de los componentes del proyecto?",
    "¿Qué propósito tiene el archivo prisma/seed.ts en el ciclo de vida del desarrollo del proyecto?",
    "Analizando el archivo lib/ghl-actions.ts y los webhooks asociados, ¿con qué CRM externo está fuertemente acoplada esta plataforma?",
    "¿Cómo interactúan los archivos auth.ts y auth.config.ts para gestionar la sesión del usuario y proteger las rutas privadas como los dashboards?",
    "Explica el flujo lógico que probablemente ocurre en lib/otp.ts. ¿Para qué procesos críticos se utiliza la generación de contraseñas de un solo uso en esta aplicación?",
    "En relación con el componente app/components/ui/image-upload.tsx y lib/s3-actions.ts, ¿cómo debería manejarse la seguridad para evitar subidas de archivos maliciosos al bucket de AWS S3?",
    "Al observar migraciones como add_onboarding_agents_and_lockbox, ¿cómo crees que el modelo de datos relaciona físicamente a los agentes con el acceso seguro a las propiedades?",
    "¿Qué función de trazabilidad y seguridad cumple el directorio app/admin/audit-logs/ dentro de la arquitectura de administración?",
    "Al revisar proxy.ts, ¿por qué un proyecto de Next.js moderno necesitaría un proxy inverso personalizado a nivel de código y qué problemas de CORS o enrutamiento podría estar resolviendo?",
    "Si estuvieras realizando una auditoría de rendimiento en app/inventory/inventory-client.tsx, ¿cómo afecta el patrón 'use client' a la carga útil de JavaScript enviada al navegador frente a los componentes de servidor?",
    "Detalla cómo el sistema gestiona la concurrencia o los permisos cuando un administrador intenta importar contratos mediante app/actions/import-contract.ts o app/admin/import-contract/page.tsx.",
    "Basándote en el historial de migraciones, ¿cómo está diseñada la máquina de estados de una propiedad desde su borrador hasta su publicación final en el ecosistema de la base de datos?"
];

// Iniciamos la variable de sesión para llevar el conteo si no existe
if (!isset($_SESSION['indice_pregunta'])) {
    $_SESSION['indice_pregunta'] = 0;
}

$indice_actual = $_SESSION['indice_pregunta'];

// Si se recibe una petición POST y viene una respuesta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['respuesta'])) {
    $respuesta = trim($_POST['respuesta']);
    
    // Solo guardamos si no está vacía
    if ($respuesta !== '') {
        $pregunta_actual = $preguntas[$indice_actual];
        
        // Abrimos el archivo CSV en modo "append" (añadir al final)
        $archivo_csv = fopen('respuestas.csv', 'a');
        
        // Escribimos la pregunta y su respuesta
        fputcsv($archivo_csv, [$pregunta_actual, $respuesta]);
        fclose($archivo_csv);
        
        // Pasamos a la siguiente pregunta
        $_SESSION['indice_pregunta']++;
        
        // Recargamos la página por método GET para evitar reenvío de formulario (Post/Redirect/Get)
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Comprobamos si el usuario ya contestó todo
$examen_terminado = $indice_actual >= count($preguntas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen Técnico</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f4f9; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .contenedor { 
            background: white; 
            padding: 40px; 
            border-radius: 8px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 600px; 
            text-align: center; 
        }
        .pregunta { 
            font-size: 1.2rem; 
            color: #333; 
            margin-bottom: 25px; 
        }
        input[type="text"] { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 20px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            font-size: 1rem; 
            box-sizing: border-box; 
        }
        button { 
            padding: 12px 25px; 
            background-color: #007bff; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            font-size: 1rem; 
            cursor: pointer; 
            transition: background-color 0.3s;
        }
        button:disabled { 
            background-color: #cccccc; 
            cursor: not-allowed; 
        }
        button:not(:disabled):hover {
            background-color: #0056b3;
        }
        .mensaje-final {
            color: #28a745;
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="contenedor">
        <?php if ($examen_terminado): ?>
            <p class="mensaje-final">¡Has terminado el examen!</p>
            <p>Tus respuestas han sido guardadas con éxito.</p>
            <?php session_destroy(); // Reinicia la sesión para la próxima vez ?>
        <?php else: ?>
            <form method="POST" action="">
                <div class="pregunta">
                    <?php echo htmlspecialchars($preguntas[$indice_actual]); ?>
                </div>
                
                <input type="text" name="respuesta" id="input-respuesta" autocomplete="off" placeholder="Escribe tu respuesta aquí...">
                
                <button type="submit" id="btn-siguiente" disabled>Siguiente</button>
            </form>

            <script>
                const inputRespuesta = document.getElementById('input-respuesta');
                const btnSiguiente = document.getElementById('btn-siguiente');

                // Escucha cada vez que el usuario teclea algo
                inputRespuesta.addEventListener('input', function() {
                    // Si el valor (quitando espacios al inicio y final) no está vacío, habilitamos
                    if (this.value.trim() !== '') {
                        btnSiguiente.disabled = false;
                    } else {
                        btnSiguiente.disabled = true;
                    }
                });
                
                // Hace focus automático en el input al cargar la página
                window.onload = () => inputRespuesta.focus();
            </script>
        <?php endif; ?>
    </div>

</body>
</html>