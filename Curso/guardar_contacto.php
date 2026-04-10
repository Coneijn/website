<?php
    // --- INICIO DEL CÓDIGO PARA guardar_contacto.php ---

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
        exit;
    }

    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
    $date = date('Y-m-d H:i:s');

    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Por favor, proporciona un nombre y un correo electrónico válidos.']);
        exit;
    }

    $csvFile = 'contactos.csv';
    $fileHeader = ['Fecha', 'Nombre', 'Email', 'Mensaje'];
    $emailExists = false;

    // Verificar si el email ya existe
    if (file_exists($csvFile)) {
        $file = fopen($csvFile, 'r');
        fgetcsv($file); // Omitir encabezado
        while (($row = fgetcsv($file)) !== FALSE) {
            if (isset($row[2]) && $row[2] === $email) {
                $emailExists = true;
                break;
            }
        }
        fclose($file);
    }

    if ($emailExists) {
        echo json_encode(['status' => 'exists', 'message' => '¡Gracias! Ya tenemos tu registro en nuestro sistema. Pronto recibirás instrucciones por correo electrónico.']);
        exit;
    }

    // Crear el archivo y/o el encabezado si no existe
    if (!file_exists($csvFile)) {
        $fileHandle = fopen($csvFile, 'w');
        fputcsv($fileHandle, $fileHeader);
        fclose($fileHandle);
    }

    // Añadir la nueva fila de datos
    try {
        $fileHandle = fopen($csvFile, 'a');
        fputcsv($fileHandle, [$date, $name, $email, $message]);
        fclose($fileHandle);
        echo json_encode(['status' => 'success', 'message' => '¡Gracias! Hemos recibido tus datos. Pronto tendrás noticias nuestras.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Hubo un error al guardar tus datos. Por favor, inténtalo de nuevo.']);
    }

    // --- FIN DEL CÓDIGO ---
?>
