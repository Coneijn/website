<?php
// Inicializar la variable de mensaje
$message = '';

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y limpiar los datos del formulario
    $nombre = trim(htmlspecialchars($_POST['nombre']));
    $email = trim(htmlspecialchars($_POST['email']));
    $comentario = trim(htmlspecialchars($_POST['comentario']));

    // Validar que los campos requeridos no estén vacíos
    if (!empty($nombre) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $csvFile = 'firmas.csv';
        
        // Abrir el archivo en modo de apendizaje (crea el archivo si no existe)
        $fileHandle = fopen($csvFile, 'a');

        // Si el archivo está vacío, escribir la cabecera
        if (filesize($csvFile) == 0) {
            fputcsv($fileHandle, ['Nombre Completo', 'Correo Electrónico', 'Comentario', 'Fecha y Hora']);
        }

        // Preparar la línea de datos para guardar
        $data = [
            $nombre,
            $email,
            $comentario,
            date('Y-m-d H:i:s') // Añadir fecha y hora de la firma
        ];

        // Escribir los datos en el archivo CSV
        fputcsv($fileHandle, $data);

        // Cerrar el archivo
        fclose($fileHandle);

        // Mensaje de éxito
        $message = '<div class="bg-green-500/20 border border-green-700 text-green-300 px-4 py-3 rounded-lg mb-6" role="alert">¡Gracias por firmar! Tu apoyo ha sido registrado correctamente.</div>';

    } else {
        // Mensaje de error si faltan datos
        $message = '<div class="bg-red-500/20 border border-red-700 text-red-300 px-4 py-3 rounded-lg mb-6" role="alert">Error: Por favor, asegúrate de que los campos de Nombre y Correo Electrónico sean válidos.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Propuesta de Ley: Evidencia Videográfica Obligatoria - Defensa Ciudadana Morelia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-900 text-white antialiased">

    <!-- Header -->
    <header class="bg-gray-900/80 backdrop-blur-sm sticky top-0 z-50 border-b border-gray-800">
        <div class="container mx-auto px-4">
            <nav class="flex items-center justify-between h-20">
                <a href="index.html" class="flex items-center space-x-2">
                    <svg class="h-8 w-8 text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265-4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.036.243c-2.132 0-4.14-.352-6.032-.975m-6.032-.975c-2.132 0-4.14.352-6.032.975a5.988 5.988 0 01-2.036-.243c-.483-.174-.711-.703-.589-1.202L5.25 4.97m6.75 0l-2.62 10.726m0 0l-2.62-10.726" />
                    </svg>
                    <span class="text-xl font-bold">Defensa Ciudadana</span>
                </a>
                <a href="https://chat.whatsapp.com/I4wZgalULdoJ5MWrdmXUPP" class="bg-cyan-500 hover:bg-cyan-600 text-gray-900 font-bold py-2 px-6 rounded-lg transition-colors">
                    Únete
                </a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <main>
        <section id="inicio" class="container mx-auto px-4 py-20 md:py-32 text-center">
            <h1 class="text-4xl md:text-6xl font-black tracking-tight leading-tight">#LeyCámarasYa</h1>
            <h2 class="mt-4 text-2xl md:text-3xl font-bold text-cyan-400">Por un sistema de justicia donde la evidencia hable, no los informes.</h2>
            <p class="mt-8 text-lg text-gray-300 max-w-3xl mx-auto">Proponemos una reforma simple y poderosa: que la presentación de los videos de las cámaras corporales sea <b>obligatoria</b> en cada audiencia del Juzgado Cívico. Se acabó la impunidad basada en informes falsos. Es hora de que la verdad sea la única prueba.</p>
            <a href="#firma" class="mt-10 bg-white hover:bg-gray-200 text-gray-900 font-bold py-3 px-8 rounded-lg text-lg transition-transform transform hover:scale-105 inline-block">Firma la Petición</a>
        </section>

        <!-- El Problema -->
        <section id="problema" class="bg-gray-800/50 py-20">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl md:text-4xl font-black">El Problema: Un Sistema Basado en Papel</h2>
                <p class="mt-4 text-lg text-gray-400 max-w-3xl mx-auto">Hoy en día, la "verdad" en un Juzgado Cívico se decide con base en el Informe Policial Homologado. Este sistema crea un ciclo de impunidad:</p>
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gray-800 p-8 rounded-xl border border-gray-700">
                        <h3 class="text-xl font-bold text-cyan-400">Informes a Modo</h3>
                        <p class="mt-2 text-gray-400">Los oficiales pueden redactar informes que justifiquen sus acciones, omitiendo abusos y exagerando las reacciones de los ciudadanos.</p>
                    </div>
                    <div class="bg-gray-800 p-8 rounded-xl border border-gray-700">
                        <h3 class="text-xl font-bold text-cyan-400">Inversión de la Culpa</h3>
                        <p class="mt-2 text-gray-400">Las víctimas de abuso de autoridad son frecuentemente acusadas de "alterar el orden" o "faltas a la autoridad" para invalidar su testimonio.</p>
                    </div>
                    <div class="bg-gray-800 p-8 rounded-xl border border-gray-700">
                        <h3 class="text-xl font-bold text-cyan-400">Evidencia Ignorada</h3>
                        <p class="mt-2 text-gray-400">Las cámaras corporales, compradas con dinero público, no se utilizan como prueba principal, convirtiéndose en un gasto inútil y no en una herramienta de transparencia.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nueva Sección: Lo que la Ley Ya Dice -->
        <section id="ley_actual" class="py-20">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl md:text-4xl font-black text-center">Lo que la Ley Ya Dice (y lo que le Falta)</h2>
                <p class="mt-4 text-lg text-gray-400 max-w-3xl mx-auto text-center">Nuestra propuesta no es un cambio radical, sino una evolución lógica del reglamento actual para cerrar un vacío legal que permite la impunidad.</p>
                <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <div class="bg-green-900/20 border border-green-800 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-green-300">Lo que el Reglamento SÍ Permite:</h3>
                        <p class="mt-4 text-lg text-gray-300">El reglamento actual ya reconoce la validez de las pruebas tecnológicas. El <b>Artículo 24</b> establece que "obren pruebas obtenidas por la Policía con equipos y sistemas tecnológicos, las mismas se apreciarán y valorarán". Además, el <b>Artículo 58</b> admite explícitamente las "videograbaciones" como pruebas.</p>
                        <p class="mt-4 font-bold text-green-400">Esto significa que la ley ya abrió la puerta, pero no obliga a nadie a cruzarla.</p>
                    </div>
                    <div class="bg-red-900/20 border border-red-800 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-red-300">El Vacío Legal (Lo que le Falta):</h3>
                        <p class="mt-4 text-lg text-gray-300">
                           1. <b>No hay Obligatoriedad:</b> El reglamento permite usar videos, pero no <b>obliga</b> a la policía a presentarlos. Queda a su discreción, permitiéndoles ocultar la evidencia que no les favorece.
                           <br><br>
                           2. <b>No hay Consecuencia:</b> No existe ninguna sanción o consecuencia jurídica si la autoridad decide no presentar un video que claramente documentó los hechos.
                        </p>
                        <p class="mt-4 font-bold text-red-400">Este es el vacío que permite que un informe falso pese más que la verdad grabada.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- La Solución -->
        <section id="solucion" class="bg-gray-800/50 py-20">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl md:text-4xl font-black text-center">La Solución: #LeyCámarasYa</h2>
                <p class="mt-4 text-lg text-gray-400 max-w-3xl mx-auto text-center">Proponemos cerrar este vacío legal con una adición al <b>Reglamento de Orden y Justicia Cívica</b>, fundamentada en los artículos 24, 25, 41 y 58.</p>
                <div class="mt-12 max-w-4xl mx-auto space-y-8">
                    <div class="bg-gray-800 border border-gray-700 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-white">Propuesta de Adición: Artículo 24 Bis</h3>
                        <p class="mt-4 text-lg text-gray-300">"<b>Artículo 24 Bis.- De la Prueba Videográfica Obligatoria.</b> En todos los procedimientos derivados de una detención donde el agente aprehensor cuente con equipo de grabación audiovisual, como cámaras corporales o de patrulla, la autoridad tendrá la <b>obligación</b> de presentar dicha grabación como prueba prioritaria ante el Juez Cívico."</p>
                        <p class="mt-4 text-sm text-gray-500">Fundamento: Esta adición refuerza el principio de valoración de pruebas tecnológicas ya establecido en el segundo párrafo del <b>Artículo 24</b>.</p>
                    </div>
                    <div class="bg-gray-800 border border-gray-700 rounded-xl p-8">
                        <h3 class="text-2xl font-bold text-white">Propuesta de Adición: Párrafo al Artículo 41</h3>
                        <p class="mt-4 text-lg text-gray-300">"Al final del Artículo 41, se adiciona un párrafo que dirá: Para dar cumplimiento al artículo 24 Bis, el Juez deberá requerir de oficio al presentador la evidencia videográfica. La no presentación injustificada de dicha evidencia, o la presentación de material alterado, creará una <b>presunción legal en favor de la versión de los hechos del probable infractor</b>, sin perjuicio de las responsabilidades administrativas a que haya lugar."</p>
                        <p class="mt-4 text-sm text-gray-500">Fundamento: Esta adición dota de una consecuencia jurídica clara a la omisión, fortaleciendo la admisión y desahogo de pruebas que mandatan las fracciones IV y V del <b>Artículo 41</b> y el <b>Artículo 58</b>.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Casos de Apoyo -->
        <section id="casos" class="py-20">
            <div class="container mx-auto px-4">
                 <h2 class="text-3xl md:text-4xl font-black text-center">Voces de Apoyo</h2>
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gray-800 p-8 rounded-xl">
                        <p class="text-gray-300 italic">"Me acusaron de alterar el orden solo por cruzar la calle. Con un video, todo se habría aclarado en segundos."</p>
                        <p class="mt-4 font-bold text-white">- Miguel R.</p>
                    </div>
                    <div class="bg-gray-800 p-8 rounded-xl">
                        <p class="text-gray-300 italic">"Como víctima de acoso, la policía me persiguió en lugar de protegerme. Una ley como esta le daría seguridad a las víctimas de que la verdad no será manipulada."</p>
                        <p class="mt-4 font-bold text-white">- Edith G.</p>
                    </div>
                    <div class="bg-gray-800 p-8 rounded-xl">
                        <p class="text-gray-300 italic">"El informe policial de mi detención era una ficción. Me acusaron de agresión cuando yo fui el agredido. La #LeyCámarasYa es la única forma de detener estas mentiras."</p>
                        <p class="mt-4 font-bold text-white">- Alexis V.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Firma la Petición -->
        <section id="firma" class="py-20">
            <div class="container mx-auto px-4 max-w-3xl text-center">
                 <h2 class="text-3xl md:text-4xl font-black">Firma y Exige el Cambio</h2>
                 <p class="mt-4 text-lg text-gray-300">Tu firma se sumará a una petición formal que será entregada al Cabildo de Morelia y a los diputados locales en el Congreso de Michoacán. Juntos, podemos hacer que esta ley sea una realidad.</p>
                
                 <?php if (!empty($message)) { echo $message; } ?>

                <form class="mt-12 text-left" method="POST" action="propuesta_ley.php">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre Completo</label>
                            <input type="text" id="nombre" name="nombre" class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm py-2 px-3 text-white focus:outline-none focus:ring-cyan-500 focus:border-cyan-500" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300">Correo Electrónico</label>
                            <input type="email" id="email" name="email" class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm py-2 px-3 text-white focus:outline-none focus:ring-cyan-500 focus:border-cyan-500" required>
                        </div>
                    </div>
                    <div class="mt-6">
                         <label for="comentario" class="block text-sm font-medium text-gray-300">¿Por qué apoyas esta ley? (Opcional)</label>
                         <textarea id="comentario" name="comentario" rows="4" class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm py-2 px-3 text-white focus:outline-none focus:ring-cyan-500 focus:border-cyan-500"></textarea>
                    </div>
                    <div class="mt-6 text-center">
                         <button type="submit" class="w-full md:w-auto bg-cyan-500 hover:bg-cyan-600 text-gray-900 font-bold py-3 px-12 rounded-lg text-lg transition-colors">Firmar Petición</button>
                    </div>
                </form>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="container mx-auto px-4 mt-20 py-10 border-t border-gray-800 text-center text-gray-500">
        <p>&copy; 2025 Defensa Ciudadana Morelia. #LeyCámarasYa</p>
    </footer>

</body>
</html>

