<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opinión y Análisis | Alexis Cerda</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0a0a0a;
            color: #a0a0a0;
        }

        .background-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-color: #0a0a0a;
            background-image: radial-gradient(#1a1a1a 1px, transparent 1px);
            background-size: 20px 20px;
            overflow: hidden;
        }

        .circles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .circles li {
            position: absolute;
            display: block;
            list-style: none;
            width: 20px;
            height: 20px;
            background: rgba(59, 130, 246, 0.15);
            animation: animate 25s linear infinite;
            bottom: -150px;
            border-radius: 50%;
        }

        .circles li:nth-child(1) { left: 25%; width: 80px; height: 80px; animation-delay: 0s; }
        .circles li:nth-child(2) { left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 12s; }
        .circles li:nth-child(3) { left: 70%; width: 20px; height: 20px; animation-delay: 4s; }
        .circles li:nth-child(4) { left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s; }
        .circles li:nth-child(5) { left: 65%; width: 20px; height: 20px; animation-delay: 0s; }
        .circles li:nth-child(6) { left: 75%; width: 110px; height: 110px; animation-delay: 3s; }
        .circles li:nth-child(7) { left: 35%; width: 150px; height: 150px; animation-delay: 7s; }
        .circles li:nth-child(8) { left: 50%; width: 25px; height: 25px; animation-delay: 15s; animation-duration: 45s; }
        .circles li:nth-child(9) { left: 20%; width: 15px; height: 15px; animation-delay: 2s; animation-duration: 35s; }
        .circles li:nth-child(10) { left: 85%; width: 150px; height: 150px; animation-delay: 0s; animation-duration: 11s; }

        @keyframes animate {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; }
        }

        .glass-effect {
            background: rgba(17, 24, 39, 0.6);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        a .glass-effect:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .project-link {
            color: #3b82f6;
            font-weight: 500;
            margin-top: auto;
            align-self: flex-start;
        }

    </style>
</head>
<body class="antialiased">
    <div class="background-container">
        <ul class="circles">
            <li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li>
        </ul>
    </div>

    <div class="container mx-auto max-w-5xl p-4 sm:p-6 md:p-12">
        
        <header class="text-center py-16">
            <div class="text-blue-400 mb-4"><i class="fas fa-feather-alt fa-3x"></i></div>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-white">Archivo de Opinión y Análisis</h1>
            <p class="text-lg md:text-xl font-light text-gray-300 max-w-3xl mx-auto mt-4">
                Una colección de artículos, ensayos y documentos de investigación sobre la intersección de la tecnología, la política y la sociedad.
            </p>
        </header>

        <main class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
                // Set the locale to Spanish for date formatting
                setlocale(LC_TIME, 'es_ES.UTF-8', 'Spanish_Spain.1252');

                // Get all .html and .pdf files in the current directory
                $files = glob('*.{html,pdf}', GLOB_BRACE);
                
                // Arrays to hold file information, separated by type
                $html_files = [];
                $pdf_files = [];

                foreach ($files as $file) {
                    // Exclude this index file itself
                    if ($file === basename(__FILE__)) {
                        continue;
                    }

                    $file_path = $file;
                    $file_mod_time = filemtime($file_path);
                    $extension = pathinfo($file, PATHINFO_EXTENSION);
                    
                    // Default title is the filename without extension
                    $title = pathinfo($file, PATHINFO_FILENAME);
                    $title = str_replace(['_', '-'], ' ', $title); // Clean up title
                    $title = ucwords($title); // Capitalize words

                    // Try to get title from HTML files
                    if ($extension === 'html') {
                        $content = file_get_contents($file_path);
                        if (preg_match('/<title>(.*?)<\/title>/i', $content, $matches)) {
                            $title = trim($matches[1]);
                        }
                    }
                    
                    $info = [
                        'path' => $file_path,
                        'title' => $title,
                        'mod_time' => $file_mod_time,
                        'type' => $extension
                    ];

                    // Add to the correct array based on type
                    if ($extension === 'html') {
                        $html_files[] = $info;
                    } elseif ($extension === 'pdf') {
                        $pdf_files[] = $info;
                    }
                }

                // Reusable sorting function (newest first)
                $sort_function = function($a, $b) {
                    return $b['mod_time'] - $a['mod_time'];
                };

                // Sort both arrays independently
                usort($html_files, $sort_function);
                usort($pdf_files, $sort_function);

                // --- SECTION 1: Render HTML Files (Articles) ---
                echo '<div class="col-span-full">'; // Use col-span-full to make the header span all columns
                echo '<h2 class="text-2xl font-bold text-white mb-6 border-b border-gray-700 pb-2">Artículos de Opinión</h2>';
                echo '</div>';
                
                if (empty($html_files)) {
                    echo '<p class="col-span-full text-gray-400">No hay artículos disponibles por el momento.</p>';
                } else {
                    foreach ($html_files as $info) {
                        $date_formatted = strftime('%d de %B de %Y', $info['mod_time']);
                        echo '<a href="' . htmlspecialchars($info['path']) . '" target="_blank" class="block">';
                        echo '    <div class="glass-effect p-6 rounded-lg flex flex-col h-full">';
                        echo '        <div class="text-blue-400 mb-3"><i class="fas fa-file-alt fa-2x"></i></div>';
                        echo '        <h3 class="font-bold text-white mb-2 text-lg flex-grow">' . htmlspecialchars($info['title']) . '</h3>';
                        echo '        <p class="text-xs text-gray-500 mb-4">Última modificación: ' . $date_formatted . '</p>';
                        echo '        <span class="project-link">Leer Artículo &rarr;</span>';
                        echo '    </div>';
                        echo '</a>';
                    }
                }

                // --- SECTION 2: Render PDF Files (Documents) ---
                if (!empty($pdf_files)) {
                    echo '<div class="col-span-full mt-12">'; // Add margin-top for separation
                    echo '  <h2 class="text-2xl font-bold text-white mb-6 border-b border-gray-700 pb-2">Documentos y Ensayos</h2>';
                    echo '</div>';

                    foreach ($pdf_files as $info) {
                        $date_formatted = strftime('%d de %B de %Y', $info['mod_time']);
                        echo '<a href="' . htmlspecialchars($info['path']) . '" target="_blank" class="block">';
                        echo '    <div class="glass-effect p-6 rounded-lg flex flex-col h-full">';
                        echo '        <div class="text-blue-400 mb-3"><i class="fas fa-file-pdf fa-2x"></i></div>';
                        echo '        <h3 class="font-bold text-white mb-2 text-lg flex-grow">' . htmlspecialchars($info['title']) . '</h3>';
                        echo '        <p class="text-xs text-gray-500 mb-4">Última modificación: ' . $date_formatted . '</p>';
                        echo '        <span class="project-link">Leer PDF &rarr;</span>';
                        echo '    </div>';
                        echo '</a>';
                    }
                }
            ?>
        </main>

        <footer class="text-center pt-12 mt-12 border-t border-gray-800">
             <a href="../index.html" class="text-blue-400 hover:underline mb-4 inline-block">
                 &larr; Volver al Portafolio Principal
             </a>
             <p class="text-xs text-gray-600">&copy; <?php echo date("Y"); ?> Alexis Armando Vargas Cerda.</p>
        </footer>
    </div>
</body>
</html>