<?php
// api.php
// Este archivo manejará las solicitudes API para registrar invitados, check-in y autenticación.

session_start(); // Inicia la sesión de PHP al principio de cada script que la use

header('Content-Type: application/json'); // Asegura que la respuesta sea JSON
header('Access-Control-Allow-Origin: *'); // Permite solicitudes desde cualquier origen (AJUSTAR EN PRODUCCIÓN)
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization'); // Añadir Authorization si usas tokens

// Manejar solicitudes OPTIONS para pre-vuelo CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'db_connection.php'; // Incluye el archivo de conexión a la base de datos

// --- INCLUIR LIBRERÍAS DE QR Y PDF ---
// ¡USANDO SOLO PHPQRCODE!
require_once __DIR__ . '/php_libs/phpqrcode/qrlib.php'; // Incluye el archivo principal de phpqrcode

// Incluye el archivo principal de TCPDF
require_once __DIR__ . '/php_libs/tcpdf/tcpdf.php';

// No necesitamos 'use' para phpqrcode, ya que usa funciones estáticas directamente.

$pdo = getDbConnection(); // Obtiene la conexión PDO

$request_method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path_parts = explode('/', trim($path, '/'));

// Encuentra la acción relevante en la URL
$action = end($path_parts);

// --- CONFIGURACIÓN DE ALMACENAMIENTO DE PDF ---
// Directorio donde se guardarán los PDFs. Asegúrate de que este directorio exista y tenga permisos de escritura (0755 o 0777).
define('PDF_UPLOAD_DIR', __DIR__ . '/boletos_pdf/'); // Crea una carpeta 'boletos_pdf' en el mismo directorio que api.php

// Asegúrate de que el directorio de subida exista
if (!is_dir(PDF_UPLOAD_DIR)) {
    mkdir(PDF_UPLOAD_DIR, 0755, true); // Crea el directorio recursivamente con permisos 0755
}

// Directorio temporal para las imágenes QR generadas por phpqrcode
// Asegúrate de que esta carpeta 'cache' exista dentro de php_libs/phpqrcode/
define('QR_TEMP_DIR', __DIR__ . '/php_libs/phpqrcode/cache/');
if (!is_dir(QR_TEMP_DIR)) {
    mkdir(QR_TEMP_DIR, 0755, true); // Asegúrate de que exista y sea escribible
}

// --- Directorio para guardar QRs de depuración (TEMPORAL) ---
define('QR_DEBUG_DIR', __DIR__ . '/qr_debug/'); // Crea esta carpeta en FPGlobal/
if (!is_dir(QR_DEBUG_DIR)) {
    mkdir(QR_DEBUG_DIR, 0755, true); // Asegúrate de que exista y sea escribible
}


// --- TOKEN TEMPORAL PARA LA VISTA DE ADMINISTRADOR (¡ELIMINAR EN PRODUCCIÓN!) ---
define('ADMIN_SECRET_TOKEN', 'a123'); // ¡CAMBIA ESTO POR UN VALOR LARGO Y ALEATORIO!

/**
 * Función para verificar si un usuario está autenticado.
 * @return bool True si el usuario está autenticado, false en caso contrario.
 */
function isAuthenticated() {
    return isset($_SESSION['user_id']);
}

/**
 * Función para generar un folio único.
 * @param PDO $pdo Conexión PDO a la base de datos.
 * @return string Un folio único.
 */
function generateUniqueFolio($pdo) {
    return uniqid('EVT-');
}

switch ($action) {
    case 'login':
        if ($request_method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);

            $username = $data['username'] ?? '';
            $password = $data['password'] ?? '';

            if (empty($username) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Usuario y contraseña son obligatorios.']);
                exit();
            }

            try {
                $stmt = $pdo->prepare("SELECT id, username, password_hash, rol FROM usuarios WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password_hash'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['rol'] = $user['rol'];

                    echo json_encode([
                        'success' => true,
                        'message' => 'Inicio de sesión exitoso.',
                        'user' => ['username' => $user['username'], 'rol' => $user['rol']]
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Usuario o contraseña incorrectos.']);
                }
            } catch (PDOException $e) {
                error_log("Error de login: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Error interno del servidor.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para login.']);
        }
        break;

    case 'logout':
        if ($request_method === 'POST') {
            session_unset();
            session_destroy();
            echo json_encode(['success' => true, 'message' => 'Sesión cerrada exitosamente.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para logout.']);
        }
        break;

    case 'check_auth_status':
        echo json_encode(['success' => true, 'authenticated' => isAuthenticated(), 'user' => $_SESSION['username'] ?? null, 'rol' => $_SESSION['rol'] ?? null]);
        break;

    case 'create_user': // NUEVO ENDPOINT PARA CREAR USUARIOS
        // ¡ADVERTENCIA DE SEGURIDAD! ESTE ENDPOINT ES TEMPORAL Y DEBE SER ELIMINADO
        // O PROTEGIDO CON UN SISTEMA DE AUTENTICACIÓN ROBUSTO EN PRODUCCIÓN.
        // Por ahora, se protege con un token simple en la URL.
        $provided_token = $_GET['token'] ?? '';
        if ($provided_token !== ADMIN_SECRET_TOKEN) {
            http_response_code(403); // Forbidden
            echo json_encode(['success' => false, 'message' => 'Acceso no autorizado para crear usuarios.']);
            exit();
        }

        if ($request_method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);

            $username = $data['username'] ?? '';
            $password = $data['password'] ?? '';
            $rol = $data['rol'] ?? '';

            if (empty($username) || empty($password) || empty($rol)) {
                echo json_encode(['success' => false, 'message' => 'Usuario, contraseña y rol son obligatorios.']);
                exit();
            }

            // Validar rol
            $allowed_roles = ['capturista', 'portero', 'admin'];
            if (!in_array($rol, $allowed_roles)) {
                echo json_encode(['success' => false, 'message' => 'Rol inválido. Roles permitidos: capturista, portero, admin.']);
                exit();
            }

            try {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $pdo->prepare("INSERT INTO usuarios (username, password_hash, rol) VALUES (?, ?, ?)");
                $stmt->execute([$username, $password_hash, $rol]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Usuario creado exitosamente.',
                    'username' => $username,
                    'rol' => $rol
                ]);

            } catch (PDOException $e) {
                if ($e->getCode() == '23000') { // Código de error para entrada duplicada (UNIQUE constraint)
                    echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya existe.']);
                } else {
                    error_log("Error al crear usuario: " . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Error al crear usuario.']);
                }
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para create_user.']);
        }
        break;

    case 'registro_invitado':
        if (!isAuthenticated() || ($_SESSION['rol'] !== 'capturista' && $_SESSION['rol'] !== 'admin')) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
            exit();
        }

        if ($request_method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);

            $nombre_completo = $data['nombre_completo'] ?? '';
            $email = $data['email'] ?? '';

            if (empty($nombre_completo) || empty($email)) {
                echo json_encode(['success' => false, 'message' => 'Nombre completo y correo electrónico son obligatorios.']);
                exit();
            }

            try {
                $folio = generateUniqueFolio($pdo);
                $url_base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . '/FPGlobal';
                $url_qr_personalizada = $url_base . '/invitacion.html?folio=' . $folio;

                // --- GENERACIÓN DEL QR EN EL BACKEND (usando phpqrcode) ---
                $qr_image_temp_path = QR_TEMP_DIR . $folio . '.png'; // Ruta temporal para guardar la imagen QR
                $qr_ecc_level = QR_ECLEVEL_H; // Nivel de corrección de error H (alto)
                $qr_pixel_size = 10; // Tamaño del módulo (pixel size)
                $qr_frame_size = 2; // Margen (frame size)
                $qr_transparent_background = true; // Habilitar fondo transparente

                try {
                    // Genera el QR como PNG en la ruta temporal
                    QRcode::png($url_qr_personalizada, $qr_image_temp_path, $qr_ecc_level, $qr_pixel_size, $qr_frame_size, $qr_transparent_background);
                } catch (Exception $e) {
                    error_log("Error al generar imagen QR con phpqrcode: " . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Error al generar la imagen QR.']);
                    exit();
                }

                // --- Depuración: Guardar una copia del QR en una carpeta pública para verificar ---
                $qr_debug_filename = $folio . '_debug.png';
                $qr_debug_filepath = QR_DEBUG_DIR . $qr_debug_filename;
                $qr_debug_url = $url_base . '/qr_debug/' . $qr_debug_filename; // URL pública para ver el QR de depuración

                // Intentar copiar el archivo QR para depuración.
                // Si falla, loggear pero no detener el proceso principal.
                if (!copy($qr_image_temp_path, $qr_debug_filepath)) {
                    error_log("Advertencia: No se pudo copiar el QR a la carpeta de depuración: " . $qr_debug_filepath);
                }
                // --- Fin Depuración ---

                // Convertir la imagen QR a Data URI para incrustar en el PDF
                $qr_image_data_uri = '';
                if (file_exists($qr_image_temp_path) && filesize($qr_image_temp_path) > 0) {
                    $qr_image_data_uri = 'data:image/png;base64,' . base64_encode(file_get_contents($qr_image_temp_path));
                } else {
                    error_log("Error: El archivo QR temporal está vacío o no existe: " . $qr_image_temp_path);
                    echo json_encode(['success' => false, 'message' => 'Error: El archivo QR temporal no pudo ser leído.']);
                    exit();
                }


                // --- GENERACIÓN DEL PDF EN EL BACKEND (con QR incrustado y estilo) ---
                $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

                // Establecer información del documento
                $pdf->SetCreator(PDF_CREATOR);
                $pdf->SetAuthor('Flipeando Papeles'); // Autor del evento
                $pdf->SetTitle('Boleto: FP Network Global');
                $pdf->SetSubject('Boleto Digital para Cumbre de Wholesaling Inmobiliario y Crecimiento Empresarial');

                // Eliminar encabezado y pie de página por defecto
                $pdf->setPrintHeader(false);
                $pdf->setPrintFooter(false);

                // Establecer márgenes (más pequeños para maximizar el espacio de diseño)
                $pdf->SetMargins(15, 15, 15);
                $pdf->SetAutoPageBreak(TRUE, 15); // Auto salto de página con margen inferior

                // Añadir una página
                $pdf->AddPage();

                // --- Fondo Azul Marino ---
                $pdf->SetFillColor(26, 35, 126); // Azul Marino (RGB de un tono elegante)
                $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F'); // Dibuja un rectángulo lleno

                // --- Contenido del PDF ---
                // Color de texto blanco
                $pdf->SetTextColor(255, 255, 255);

                // Título del Boleto
                $pdf->SetFont('times', 'B', 36); // Fuente Times New Roman, negrita, tamaño grande
                $pdf->Cell(0, 20, '¡Boleto de Acceso!', 0, 1, 'C', 0, '', 0, false, 'T', 'M');

                // Nombre del Evento
                $pdf->SetFont('times', 'I', 18); // Times, itálica, tamaño mediano
                $pdf->Cell(0, 10, 'FP NETWORK GLOBAL', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->SetFont('helvetica', '', 14); // Helvetica, normal
                $pdf->MultiCell(0, 8, 'Cumbre de Wholesaling Inmobiliario y Crecimiento Empresarial', 0, 'C', 0, 1, '', '', true, 0, false, true, 0, 'T', false);
                $pdf->Ln(10); // Salto de línea

                // Detalles del Evento
                $pdf->SetFont('helvetica', '', 14); // Fuente Helvetica, normal
                $pdf->Cell(0, 8, 'Fecha y Hora: Sábado, 23 de Agosto de 2025 · 8:00 AM - 6:00 PM (EDT)', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 8, 'Ubicación: The McKimmon Conference and Training Center at NC State', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 8, '1101 Gorman Street, Raleigh, NC 27606, Estados Unidos', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Ln(15); // Salto de línea

                // Información del Invitado
                $pdf->SetFont('times', 'B', 20); // Times, negrita, tamaño grande
                $pdf->Cell(0, 10, 'Invitado:', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->SetFont('times', '', 18); // Times, normal
                $pdf->Cell(0, 10, htmlspecialchars($nombre_completo), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->SetFont('helvetica', '', 14);
                $pdf->Cell(0, 8, 'Email: ' . htmlspecialchars($email), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 8, 'Folio: ' . htmlspecialchars($folio), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Ln(15); // Salto de línea

                // Añadir el QR al PDF (usando la Data URI generada)
                $qr_size = 60; // Tamaño del QR en mm
                $x_pos = ($pdf->getPageWidth() - $qr_size) / 2;
                $y_pos = $pdf->GetY(); // Posición actual Y

                // Solo intentar incrustar la imagen si la Data URI no está vacía
                if (!empty($qr_image_data_uri)) {
                    try {
                        $pdf->Image($qr_image_data_uri, $x_pos, $y_pos, $qr_size, $qr_size, 'PNG', '', '', false, 300, '', false, false, 0, false, false);
                    } catch (Exception $e) {
                        error_log("Error al incrustar imagen QR en PDF (TCPDF Image): " . $e->getMessage());
                        // Dibuja un placeholder si falla la incrustación
                        $pdf->SetY($y_pos + ($qr_size / 2));
                        $pdf->SetTextColor(255, 0, 0); // Rojo
                        $pdf->Cell(0, 10, 'Error al cargar QR', 0, 1, 'C');
                        $pdf->SetTextColor(255, 255, 255); // Volver al blanco
                        $pdf->SetY($y_pos + $qr_size + 10); // Mover el cursor hacia abajo
                    }
                } else {
                    error_log("Advertencia: Data URI del QR vacía, no se incrustará en el PDF.");
                    $pdf->SetY($y_pos + ($qr_size / 2));
                    $pdf->SetTextColor(255, 0, 0); // Rojo
                    $pdf->Cell(0, 10, 'QR no disponible', 0, 1, 'C');
                    $pdf->SetTextColor(255, 255, 255); // Volver al blanco
                    $pdf->SetY($y_pos + $qr_size + 10); // Mover el cursor hacia abajo
                }


                $pdf->SetY($y_pos + $qr_size + 10); // Mover el cursor hacia abajo después del QR
                $pdf->SetFont('helvetica', '', 12);
                $pdf->SetTextColor(200, 200, 200); // Gris claro para el texto final
                $pdf->Cell(0, 10, 'Presenta este boleto en la entrada del evento.', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 10, 'Este boleto es personal e intransferible.', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Ln(5);
                $pdf->Cell(0, 10, '¡Gracias por unirte a Flipeando Papeles!', 0, 1, 'C', 0, '', 0, false, 'T', 'M');


                // Guardar el PDF en el servidor
                $pdf_filename = $folio . '.pdf';
                $pdf_filepath = PDF_UPLOAD_DIR . $pdf_filename;
                $pdf_public_url = $url_base . '/boletos_pdf/' . $pdf_filename;

                try {
                    $pdf->Output($pdf_filepath, 'F'); // 'F' para guardar en un archivo local
                } catch (Exception $e) {
                    error_log("Error al guardar el archivo PDF (TCPDF Output): " . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Error al guardar el boleto PDF en el servidor.']);
                    exit();
                }


                // Eliminar la imagen QR temporal después de incrustarla en el PDF
                if (file_exists($qr_image_temp_path)) {
                    unlink($qr_image_temp_path);
                }


                // --- FIN GENERACIÓN DE PDF ---

                $stmt = $pdo->prepare("INSERT INTO invitados (folio, nombre_completo, email, url_qr_personalizada, pdf_url) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$folio, $nombre_completo, $email, $url_qr_personalizada, $pdf_public_url]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Invitado registrado, boleto generado y guardado exitosamente.',
                    'folio' => $folio,
                    'url_qr_personalizada' => $url_qr_personalizada,
                    'pdf_public_url' => $pdf_public_url,
                    'qr_debug_url' => $qr_debug_url // Devolver URL de depuración del QR
                ]);

            } catch (PDOException $e) {
                if ($e->getCode() == '23000') {
                    echo json_encode(['success' => false, 'message' => 'El folio generado ya existe. Intenta de nuevo.']);
                } else {
                    error_log("Error al registrar invitado o generar boleto: " . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Error al registrar invitado o generar boleto.']);
                }
            } catch (Exception $e) {
                error_log("Error general en registro_invitado: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Error inesperado al procesar el registro.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para registro_invitado.']);
        }
        break;

    case 'check_in':
        if (!isAuthenticated() || ($_SESSION['rol'] !== 'portero' && $_SESSION['rol'] !== 'admin')) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
            exit();
        }

        if ($request_method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);

            $folio = $data['folio'] ?? '';

            if (empty($folio)) {
                echo json_encode(['success' => false, 'message' => 'Folio es obligatorio.']);
                exit();
            }

            try {
                // Verificar en la tabla invitados, que contiene todos los boletos
                $stmt_invitado = $pdo->prepare("SELECT folio, nombre_completo, estado_asistencia, estado_descarga, hora_entrada FROM invitados WHERE folio = ?");
                $stmt_invitado->execute([$folio]);
                $invitado = $stmt_invitado->fetch();

                if (!$invitado) {
                    echo json_encode(['success' => false, 'message' => 'Invitado no encontrado.']);
                    exit();
                }
                
                // Determinar si es un boleto Legacy
                $is_legacy = ($invitado['nombre_completo'] === 'Legacy Invite');

                // Si es un boleto Legacy, su estado de asistencia se determina por 'estado_descarga'
                if ($is_legacy) {
                    $estado_asistencia = $invitado['estado_descarga'];
                } else {
                    $estado_asistencia = $invitado['estado_asistencia'];
                }

                if ($estado_asistencia) {
                    echo json_encode([
                        'success' => true,
                        'status' => 'already_checked_in',
                        'message' => '¡Este invitado ya ha ingresado al evento!',
                        'nombre_completo' => $invitado['nombre_completo'],
                        'hora_entrada' => $invitado['hora_entrada'] ?? 'N/A'
                    ]);
                } else {
                    // Marcar como ingresado en la tabla 'invitados'
                    if ($is_legacy) {
                        $stmt_update = $pdo->prepare("UPDATE invitados SET estado_descarga = TRUE WHERE folio = ?");
                    } else {
                        $stmt_update = $pdo->prepare("UPDATE invitados SET estado_asistencia = TRUE, hora_entrada = NOW() WHERE folio = ?");
                    }
                    $stmt_update->execute([$folio]);

                    echo json_encode([
                        'success' => true,
                        'status' => 'checked_in',
                        'message' => 'Acceso concedido. ¡Bienvenido!',
                        'nombre_completo' => $invitado['nombre_completo']
                    ]);
                }

            } catch (PDOException $e) {
                error_log("Error en check-in: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Error al procesar el check-in.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para check_in.']);
        }
        break;

    case 'get_guest_by_folio':
        if ($request_method === 'GET') {
            $folio = $_GET['folio'] ?? '';

            if (empty($folio)) {
                echo json_encode(['success' => false, 'message' => 'Folio es obligatorio.']);
                exit();
            }

            try {
                $stmt = $pdo->prepare("SELECT nombre_completo FROM invitados WHERE folio = ?");
                $stmt->execute([$folio]);
                $invitado = $stmt->fetch();

                if ($invitado) {
                    echo json_encode([
                        'success' => true,
                        'guest_name' => $invitado['nombre_completo']
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Invitación no encontrada.']);
                }

            } catch (PDOException $e) {
                error_log("Error al obtener invitado por folio: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Error interno del servidor.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para get_guest_by_folio.']);
        }
        break;
        
    case 'count_legacy_invites':
        if ($request_method === 'GET') {
            try {
                $stmt_total = $pdo->prepare("SELECT COUNT(*) FROM legacy_invites");
                $stmt_total->execute();
                $total_invites = $stmt_total->fetchColumn();
                
                $stmt_downloaded = $pdo->prepare("SELECT COUNT(*) FROM legacy_invites WHERE estado_descarga = TRUE");
                $stmt_downloaded->execute();
                $downloaded_invites = $stmt_downloaded->fetchColumn();
                
                $remaining_invites = $total_invites - $downloaded_invites;
                
                echo json_encode([
                    'success' => true,
                    'remaining_invites' => $remaining_invites,
                    'total_invites' => $total_invites
                ]);

            } catch (PDOException $e) {
                error_log("Error al contar boletos legacy: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Error al contar boletos legacy.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para count_legacy_invites.']);
        }
        break;
    
    case 'get_next_legacy_invite':
        if ($request_method === 'GET') {
            try {
                $stmt = $pdo->prepare("SELECT folio, pdf_url FROM legacy_invites WHERE estado_descarga = FALSE LIMIT 1");
                $stmt->execute();
                $invite = $stmt->fetch();

                if ($invite) {
                    echo json_encode([
                        'success' => true,
                        'folio' => $invite['folio'],
                        'pdf_url' => $invite['pdf_url']
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'No hay boletos Legacy disponibles.']);
                }
            } catch (PDOException $e) {
                error_log("Error al obtener el siguiente boleto Legacy: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Error interno del servidor.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para get_next_legacy_invite.']);
        }
        break;

    case 'mark_legacy_invite_downloaded':
        if ($request_method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);

            $folio = $data['folio'] ?? '';

            if (empty($folio)) {
                echo json_encode(['success' => false, 'message' => 'Folio es obligatorio.']);
                exit();
            }

            try {
                $stmt = $pdo->prepare("UPDATE legacy_invites SET estado_descarga = TRUE, fecha_descarga = NOW() WHERE folio = ? AND estado_descarga = FALSE");
                $stmt->execute([$folio]);

                if ($stmt->rowCount() > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Boleto marcado como descargado.'
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'El boleto ya fue descargado o no es un boleto Legacy válido.']);
                }

            } catch (PDOException $e) {
                error_log("Error al marcar boleto como descargado: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Error interno del servidor.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido para mark_legacy_invite_downloaded.']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
        break;
}

?>
