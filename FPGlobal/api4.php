<?php
// api2.php
// Este archivo maneja las solicitudes API para el registro público de invitados.
// ¡ADVERTENCIA DE SEGURIDAD! ESTE ARCHIVO NO TIENE AUTENTICACIÓN.

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'db_connection.php';
require_once __DIR__ . '/php_libs/phpqrcode/qrlib.php';
require_once __DIR__ . '/php_libs/tcpdf/tcpdf.php';

$pdo = getDbConnection();

$request_method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path_parts = explode('/', trim($path, '/'));

$action = end($path_parts);

define('PDF_UPLOAD_DIR', __DIR__ . '/boletos_pdf/');
if (!is_dir(PDF_UPLOAD_DIR)) {
    mkdir(PDF_UPLOAD_DIR, 0755, true);
}

define('QR_TEMP_DIR', __DIR__ . '/php_libs/phpqrcode/cache/');
if (!is_dir(QR_TEMP_DIR)) {
    mkdir(QR_TEMP_DIR, 0755, true);
}

define('QR_DEBUG_DIR', __DIR__ . '/qr_debug/');
if (!is_dir(QR_DEBUG_DIR)) {
    mkdir(QR_DEBUG_DIR, 0755, true);
}

function generateUniqueFolio($pdo) {
    return uniqid('EVT-');
}

switch ($action) {
    case 'registro_invitado_publico':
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

                $qr_image_temp_path = QR_TEMP_DIR . $folio . '.png';
                $qr_ecc_level = QR_ECLEVEL_H;
                $qr_pixel_size = 10;
                $qr_frame_size = 2;
                $qr_transparent_background = true;

                try {
                    QRcode::png($url_qr_personalizada, $qr_image_temp_path, $qr_ecc_level, $qr_pixel_size, $qr_frame_size, $qr_transparent_background);
                } catch (Exception $e) {
                    error_log("Error al generar imagen QR con phpqrcode: " . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Error al generar la imagen QR.']);
                    exit();
                }

                $qr_debug_filename = $folio . '_debug.png';
                $qr_debug_filepath = QR_DEBUG_DIR . $qr_debug_filename;
                $qr_debug_url = $url_base . '/qr_debug/' . $qr_debug_filename;

                if (!copy($qr_image_temp_path, $qr_debug_filepath)) {
                    error_log("Advertencia: No se pudo copiar el QR a la carpeta de depuración: " . $qr_debug_filepath);
                }

                $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
                $pdf->SetCreator(PDF_CREATOR);
                $pdf->SetAuthor('Flipeando Papeles');
                $pdf->SetTitle('Boleto: FP Network Global');
                $pdf->SetSubject('Boleto Digital para Cumbre de Wholesaling Inmobiliario y Crecimiento Empresarial');
                $pdf->setPrintHeader(false);
                $pdf->setPrintFooter(false);
                $pdf->SetMargins(15, 15, 15);
                $pdf->SetAutoPageBreak(TRUE, 15);
                $pdf->AddPage();
                $pdf->SetFillColor(26, 35, 126);
                $pdf->Rect(0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'F');
                $pdf->SetTextColor(255, 255, 255);
                $pdf->SetFont('times', 'B', 36);
                $pdf->Cell(0, 20, '¡Boleto de Acceso!', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->SetFont('times', 'I', 18);
                $pdf->Cell(0, 10, 'FP NETWORK GLOBAL', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->SetFont('helvetica', '', 14);
                $pdf->MultiCell(0, 8, 'Cumbre de Wholesaling Inmobiliario y Crecimiento Empresarial', 0, 'C', 0, 1, '', '', true, 0, false, true, 0, 'T', false);
                $pdf->Ln(10);
                $pdf->SetFont('helvetica', '', 14);
                $pdf->Cell(0, 8, 'Fecha y Hora: Sábado, 23 de Agosto de 2025 · 8:00 AM - 6:00 PM (EDT)', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 8, 'Ubicación: The McKimmon Conference and Training Center at NC State', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 8, '1101 Gorman Street, Raleigh, NC 27606, Estados Unidos', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Ln(15);
                $pdf->SetFont('times', 'B', 20);
                $pdf->Cell(0, 10, 'Invitado:', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->SetFont('times', '', 18);
                $pdf->Cell(0, 10, htmlspecialchars($nombre_completo), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->SetFont('helvetica', '', 14);
                $pdf->Cell(0, 8, 'Email: ' . htmlspecialchars($email), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 8, 'Folio: ' . htmlspecialchars($folio), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Ln(15);
                $qr_size = 60;
                $x_pos = ($pdf->getPageWidth() - $qr_size) / 2;
                $y_pos = $pdf->GetY();
                
                // ¡CAMBIO CLAVE AQUÍ! Usamos la ruta del archivo PNG, no la Data URI.
                if (file_exists($qr_image_temp_path)) {
                    $pdf->Image($qr_image_temp_path, $x_pos, $y_pos, $qr_size, $qr_size, 'PNG');
                } else {
                    error_log("Advertencia: El archivo QR no existe en la ruta temporal.");
                    $pdf->SetY($y_pos + ($qr_size / 2));
                    $pdf->SetTextColor(255, 0, 0);
                    $pdf->Cell(0, 10, 'QR no disponible', 0, 1, 'C');
                    $pdf->SetTextColor(255, 255, 255);
                    $pdf->SetY($y_pos + $qr_size + 10);
                }
                
                $pdf->SetY($y_pos + $qr_size + 10);
                $pdf->SetFont('helvetica', '', 12);
                $pdf->SetTextColor(200, 200, 200);
                $pdf->Cell(0, 10, 'Presenta este boleto en la entrada del evento.', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Cell(0, 10, 'Este boleto es personal e intransferible.', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf->Ln(5);
                $pdf->Cell(0, 10, '¡Gracias por unirte a Flipeando Papeles!', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
                $pdf_filename = $folio . '.pdf';
                $pdf_filepath = PDF_UPLOAD_DIR . $pdf_filename;
                $pdf_public_url = $url_base . '/boletos_pdf/' . $pdf_filename;

                try {
                    $pdf->Output($pdf_filepath, 'F');
                } catch (Exception $e) {
                    error_log("Error al guardar el archivo PDF (TCPDF Output): " . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Error al guardar el boleto PDF en el servidor.']);
                    exit();
                }

                if (file_exists($qr_image_temp_path)) {
                    unlink($qr_image_temp_path);
                }

                $stmt = $pdo->prepare("INSERT INTO invitados (folio, nombre_completo, email, url_qr_personalizada, pdf_url) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$folio, $nombre_completo, $email, $url_qr_personalizada, $pdf_public_url]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Invitado registrado, boleto generado y guardado exitosamente.',
                    'folio' => $folio,
                    'url_qr_personalizada' => $url_qr_personalizada,
                    'pdf_public_url' => $pdf_public_url,
                    'qr_debug_url' => $qr_debug_url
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

    default:
        echo json_encode(['success' => false, 'message' => 'Acción no reconocida.']);
        break;
}
?>
