<?php
$target_dir = "uploads/";

// Crear el directorio si no existe
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

header('Content-Type: application/json');

// Arrays para guardar los resultados
$success_files = [];
$error_messages = [];

// Validar que se hayan subido archivos
if (isset($_FILES["fileToUpload"]) && !empty($_FILES["fileToUpload"]["name"][0])) {
    
    // Contar el total de archivos
    $total_files = count($_FILES["fileToUpload"]["name"]);

    // Iterar sobre cada archivo subido
    for ($i = 0; $i < $total_files; $i++) {
        
        // Obtener la información del archivo actual
        $file_name = basename($_FILES["fileToUpload"]["name"][$i]);
        $tmp_name = $_FILES["fileToUpload"]["tmp_name"][$i];
        $file_size = $_FILES["fileToUpload"]["size"][$i];
        $file_error = $_FILES["fileToUpload"]["error"][$i];
        
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Continuar al siguiente archivo si hubo un error de subida
        if ($file_error !== UPLOAD_ERR_OK) {
            $error_messages[] = "Error al subir '$file_name' (Código: $file_error).";
            continue;
        }

        // 1. Validar si es una imagen real
        $check = getimagesize($tmp_name);
        if ($check === false) {
            $error_messages[] = "'$file_name' no es una imagen válida.";
            continue;
        }

        // 2. Validar tipos de archivo permitidos
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed_types)) {
            $error_messages[] = "'$file_name': solo se permiten JPG, JPEG, PNG y GIF.";
            continue;
        }

        // 3. Validar tamaño del archivo (ej. 5MB máximo)
        if ($file_size > 5000000) {
            $error_messages[] = "'$file_name' es demasiado grande (máx 5MB).";
            continue;
        }

        // 4. Mover el archivo al directorio de destino
        if (move_uploaded_file($tmp_name, $target_file)) {
            $success_files[] = $file_name;
        } else {
            $error_messages[] = "Hubo un error al mover '$file_name'.";
        }
    }

    // Preparar la respuesta JSON
    $response = [
        'status' => (empty($error_messages)) ? 'success' : 'partial',
        'success_count' => count($success_files),
        'error_count' => count($error_messages),
        'success_files' => $success_files, // Opcional
        'error_messages' => $error_messages
    ];

} else {
    // No se seleccionó ningún archivo
    $response = [
        'status' => 'error',
        'message' => 'No se seleccionó ningún archivo.'
    ];
}

// Devolver la respuesta final
echo json_encode($response);
?>