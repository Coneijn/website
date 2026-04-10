<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de Imágenes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Galería de Imágenes</h1>
        <a href="index.html" class="nav-link">Subir otra imagen</a>
        
        <hr>

        <div class="gallery-container">
            <?php
            $image_dir = "uploads/";
            
            // Usar glob() para encontrar todos los archivos de imagen
            // GLOB_BRACE permite buscar múltiples extensiones
            $images = glob($image_dir . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
            
            if (empty($images)) {
                echo "<p>No hay imágenes en la galería.</p>";
            } else {
                foreach ($images as $image) {
                    // Imprimir la etiqueta <img> para cada imagen
                    echo '<div class="gallery-item">';
                    echo '<img src="' . htmlspecialchars($image) . '" alt="Imagen de la galería">';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>

</body>
</html>