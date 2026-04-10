<?php
// Iniciar la sesión para mantener el estado del usuario (solo para login)
session_start();

// --- CONFIGURACIÓN DE PERSISTENCIA EN ARCHIVO ---
define('DATA_FILE', 'visitor_data.json');

// --- FUNCIONES DE MANEJO DE DATOS (LECTURA/ESCRITURA) ---

function get_initial_data() {
    return [
        'users' => [
            ['id' => 1, 'email' => 'vigilante@residencial.com', 'password' => 'password123', 'role' => 'guard', 'name' => 'Carlos Pérez'],
            ['id' => 2, 'email' => 'residente@residencial.com', 'password' => 'password123', 'role' => 'resident', 'name' => 'Ana García', 'address' => 'Casa 12B'],
            ['id' => 3, 'email' => 'proveedor@jardineria.com', 'password' => 'proveedor123', 'role' => 'frequent_visitor', 'name' => 'Jardinería Flores', 'resident_id_associated' => 2],
        ],
        'visitors' => [
            ['id' => 101, 'name' => 'Juan Rodríguez', 'phone' => '555-1234'],
            ['id' => 102, 'name' => 'María López', 'phone' => '555-5678'],
        ],
        'visits' => [
            ['id' => 201, 'visitor_id' => 101, 'resident_address' => 'Casa 12B', 'scheduled_entry' => date('c'), 'status' => 'pending_approval', 'requested_by' => 2, 'notes' => 'Entrega de paquete.'],
            ['id' => 202, 'visitor_id' => 102, 'resident_address' => 'Casa 12B', 'scheduled_entry' => date('c', time() + 7200), 'status' => 'approved', 'entry_time' => null, 'license_plate' => null, 'notes' => null, 'qr_code' => 'valid-qr-code-123'],
        ],
        'qrCodes' => [
            'valid-qr-code-123' => ['visit_id' => 202]
        ]
    ];
}

function read_data() {
    if (!file_exists(DATA_FILE)) {
        $initial_data = get_initial_data();
        file_put_contents(DATA_FILE, json_encode($initial_data, JSON_PRETTY_PRINT));
        return $initial_data;
    } else {
        $json_data = file_get_contents(DATA_FILE);
        return json_decode($json_data, true);
    }
}

function write_data($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT));
}

// Cargar la base de datos desde el archivo
$database = read_data();


// --- FUNCIONES DE LÓGICA (API SIMULADA) ---

function login($email, $password) {
    global $database;
    foreach ($database['users'] as $user) {
        if ($user['email'] === $email && $user['password'] === $password) {
            $_SESSION['user'] = $user; // El login se sigue manejando con sesión
            return true;
        }
    }
    return false;
}

function logout() {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

function getVisitorRequests($userId) {
    global $database;
    $requests = [];
    foreach ($database['visits'] as $visit) {
        if ($visit['status'] === 'pending_approval' && $visit['requested_by'] === $userId) {
            foreach ($database['visitors'] as $visitor) {
                if ($visitor['id'] === $visit['visitor_id']) {
                    $visit['visitor'] = $visitor;
                    $requests[] = $visit;
                }
            }
        }
    }
    return $requests;
}

function getAllVisitsForResident($userId) {
    global $database;
    $allVisits = [];
     foreach ($database['visits'] as $visit) {
        if ($visit['requested_by'] === $userId) {
            foreach ($database['visitors'] as $visitor) {
                if ($visitor['id'] === $visit['visitor_id']) {
                    $visit['visitor'] = $visitor;
                    $allVisits[] = $visit;
                }
            }
        }
    }
    return $allVisits;
}


function getAllVisits() {
    global $database;
    $allVisits = [];
    $visits = $database['visits'];
    // Sort visits by date, most recent first
    usort($visits, function($a, $b) {
        return strtotime($b['scheduled_entry']) - strtotime($a['scheduled_entry']);
    });

    foreach ($visits as $visit) {
        foreach ($database['visitors'] as $visitor) {
            if ($visitor['id'] === $visit['visitor_id']) {
                $visit['visitor'] = $visitor;
                $allVisits[] = $visit;
            }
        }
    }
    return $allVisits;
}

function scanQrCode($qrData) {
    global $database;
    if (isset($database['qrCodes'][$qrData])) {
        $visitId = $database['qrCodes'][$qrData]['visit_id'];
        foreach($database['visits'] as $visit) {
            if ($visit['id'] === $visitId) {
                 foreach ($database['visitors'] as $visitor) {
                    if ($visitor['id'] === $visit['visitor_id']) {
                        return ['success' => true, 'visit' => $visit, 'visitor' => $visitor];
                    }
                }
            }
        }
    }
    return ['success' => false, 'message' => 'QR inválido o expirado.'];
}

function approveVisit($visitId, $isApproved) {
    global $database;
    foreach ($database['visits'] as &$visit) {
        if ($visit['id'] == $visitId) {
            $visit['status'] = $isApproved ? 'approved' : 'rejected';
            if ($isApproved) {
                $qrString = 'VISIT-' . $visitId . '-' . uniqid();
                $database['qrCodes'][$qrString] = ['visit_id' => $visitId];
                $visit['qr_code'] = $qrString;
            }
            break;
        }
    }
    write_data($database);
    return ['success' => true];
}

function logVisit($visitId, $licensePlate) {
    global $database;
    foreach ($database['visits'] as &$visit) {
        if ($visit['id'] == $visitId) {
            $visit['status'] = 'in_progress';
            $visit['entry_time'] = date('c');
            $visit['license_plate'] = $licensePlate;
            break;
        }
    }
    write_data($database);
    return ['success' => true];
}

function scheduleNewVisitByResident($visitorName, $visitorPhone, $residentUser) {
    global $database;
    $newVisitorId = empty($database['visitors']) ? 101 : max(array_column($database['visitors'], 'id')) + 1;
    $database['visitors'][] = ['id' => $newVisitorId, 'name' => $visitorName, 'phone' => $visitorPhone];
    $newVisitId = empty($database['visits']) ? 201 : max(array_column($database['visits'], 'id')) + 1;
    $qrString = 'VISIT-' . $newVisitId . '-' . uniqid();
    $newVisit = [
        'id' => $newVisitId, 'visitor_id' => $newVisitorId, 'resident_address' => $residentUser['address'],
        'scheduled_entry' => date('c'), 'status' => 'approved', 'requested_by' => $residentUser['id'],
        'notes' => 'Agendado por residente.', 'qr_code' => $qrString
    ];
    $database['visits'][] = $newVisit;
    $database['qrCodes'][$qrString] = ['visit_id' => $newVisitId];
    write_data($database);
    return ['qr_string' => $qrString, 'visitor_name' => $visitorName];
}

function requestVisitByFrequentVisitor($externalVisitorName, $reason, $frequentVisitorUser) {
    global $database;
    $newVisitorId = empty($database['visitors']) ? 101 : max(array_column($database['visitors'], 'id')) + 1;
    $database['visitors'][] = ['id' => $newVisitorId, 'name' => $externalVisitorName, 'phone' => 'N/A'];
    $newVisitId = empty($database['visits']) ? 201 : max(array_column($database['visits'], 'id')) + 1;
    $residentAddress = "No encontrado";
    foreach($database['users'] as $u) {
        if ($u['id'] === $frequentVisitorUser['resident_id_associated']) {
            $residentAddress = $u['address'];
            break;
        }
    }
    $newVisit = [
        'id' => $newVisitId, 'visitor_id' => $newVisitorId, 'resident_address' => $residentAddress,
        'scheduled_entry' => date('c'), 'status' => 'pending_approval', 
        'requested_by' => $frequentVisitorUser['resident_id_associated'],
        'notes' => "Solicitado por proveedor (" . $frequentVisitorUser['name'] . "). Motivo: " . $reason,
        'qr_code' => null
    ];
    $database['visits'][] = $newVisit;
    write_data($database);
    return ['success' => true];
}

function requestOneTimeVisit($visitorName, $residentAddress, $reason) {
    global $database;
    $residentId = null;
    foreach($database['users'] as $user) {
        if ($user['role'] === 'resident' && strcasecmp($user['address'], $residentAddress) == 0) {
            $residentId = $user['id'];
            break;
        }
    }
    if ($residentId === null) {
        return ['success' => false, 'message' => 'La dirección del residente no fue encontrada. Verifique los datos.'];
    }
    $newVisitorId = empty($database['visitors']) ? 101 : max(array_column($database['visitors'], 'id')) + 1;
    $database['visitors'][] = ['id' => $newVisitorId, 'name' => $visitorName, 'phone' => 'N/A'];
    $newVisitId = empty($database['visits']) ? 201 : max(array_column($database['visits'], 'id')) + 1;
    $newVisit = [
        'id' => $newVisitId, 'visitor_id' => $newVisitorId, 'resident_address' => $residentAddress,
        'scheduled_entry' => date('c'), 'status' => 'pending_approval', 
        'requested_by' => $residentId,
        'notes' => "Solicitud de visita única. Motivo: " . $reason,
        'qr_code' => null
    ];
    $database['visits'][] = $newVisit;
    write_data($database);
    return ['success' => true];
}

// --- ROUTER Y MANEJO DE ACCIONES ---

$action = $_GET['action'] ?? null;
$page = $_GET['page'] ?? 'login';

if ($action === 'login' && isset($_POST['email'])) {
    if (login($_POST['email'], $_POST['password'])) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $error = "Credenciales incorrectas.";
        $page = $_POST['login_type'] ?? 'login';
    }
}

if ($action === 'logout') { logout(); }
if ($action === 'approve' && isset($_GET['id'])) { approveVisit($_GET['id'], true); header('Location: ' . $_SERVER['PHP_SELF']); exit; }
if ($action === 'reject' && isset($_GET['id'])) { approveVisit($_GET['id'], false); header('Location: ' . $_SERVER['PHP_SELF']); exit; }
if ($action === 'reset_data') { if(file_exists(DATA_FILE)) { unlink(DATA_FILE); } logout(); }


if ($action === 'scan-qr') {
    $qrCode = !empty($database['qrCodes']) ? array_key_first($database['qrCodes']) : null;
    if ($qrCode) {
        $scanResult = scanQrCode($qrCode);
    } else {
        $scanResult = ['success' => false, 'message' => 'No hay códigos QR aprobados en el sistema.'];
    }
    $_SESSION['scan_result'] = $scanResult;
    header('Location: ' . $_SERVER['PHP_SELF'] . '?page=guard_dashboard');
    exit;
}

if ($action === 'log-visit' && isset($_POST['visit_id'])) {
    logVisit($_POST['visit_id'], $_POST['license_plate']);
    unset($_SESSION['scan_result']);
    $_SESSION['alert_message'] = 'Visita registrada exitosamente.';
    header('Location: ' . $_SERVER['PHP_SELF'] . '?page=guard_dashboard');
    exit;
}

if ($action === 'schedule_visit' && isset($_POST['visitor_name'])) {
    $result = scheduleNewVisitByResident($_POST['visitor_name'], $_POST['visitor_phone'], $_SESSION['user']);
    $_SESSION['new_qr_data'] = $result;
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if ($action === 'request_external_visit' && isset($_POST['external_visitor_name'])) {
    requestVisitByFrequentVisitor($_POST['external_visitor_name'], $_POST['reason'], $_SESSION['user']);
    $_SESSION['alert_message'] = 'Solicitud de visita enviada para aprobación.';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if ($action === 'request_one_time_visit' && isset($_POST['visitor_name'])) {
    $result = requestOneTimeVisit($_POST['visitor_name'], $_POST['resident_address'], $_POST['reason']);
    $_SESSION['alert_message'] = $result['success'] ? 'Solicitud de acceso enviada. El residente será notificado para su aprobación.' : 'Error: ' . $result['message'];
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// --- PLANTILLA HTML PRINCIPAL ---
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Control de Visitantes (PHP)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.395.0/lucide.min.css" />
    <style> .lucide { width: 1em; height: 1em; display: inline-block; } .modal { display: flex; } </style>
</head>
<body class="bg-gray-100">

<?php
if (isset($_SESSION['alert_message'])) {
    echo "<script>alert('" . addslashes($_SESSION['alert_message']) . "');</script>";
    unset($_SESSION['alert_message']);
}
?>

<?php
// --- RENDERIZADO DE VISTAS ---

if (!isset($_SESSION['user'])) {
    if ($page === 'supplier_login') {
        // --- VISTA LOGIN PROVEEDORES ---
?>
        <div class="min-h-screen flex flex-col justify-center items-center p-4 bg-gray-800 text-white">
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <i data-lucide="truck" class="mx-auto text-amber-400 w-16 h-16"></i>
                    <h1 class="text-3xl font-bold mt-4">Portal de Proveedores</h1>
                    <p class="text-gray-400">Inicia sesión para registrar visitas.</p>
                </div>
                <div class="bg-gray-700 p-8 rounded-2xl shadow-lg">
                    <form id="supplier_login_form" method="POST" action="?action=login">
                        <input type="hidden" name="login_type" value="supplier_login">
                        <div class="mb-4">
                            <label class="block text-gray-300 text-sm font-bold mb-2" for="email">Correo Electrónico</label>
                            <input id="email" name="email" type="email" class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-amber-500 transition" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-gray-300 text-sm font-bold mb-2" for="password">Contraseña</label>
                            <input id="password" name="password" type="password" class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-amber-500 transition" required>
                        </div>
                        <?php if (isset($error)): ?><p class="text-red-400 text-xs italic mb-4"><?= htmlspecialchars($error) ?></p><?php endif; ?>
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-gray-900 font-bold py-3 px-4 rounded-lg">Iniciar Sesión</button>
                    </form>
                    <div class="mt-4 text-center">
                        <button type="button" onclick="fillSupplier()" class="text-sm text-amber-300 hover:text-white underline">Usar datos de prueba</button>
                    </div>
                    <div class="text-center mt-6">
                        <a href="?page=login" class="text-sm text-gray-400 hover:text-white">&larr; Volver al acceso principal</a>
                    </div>
                </div>
            </div>
        </div>
<?php
    } else {
        // --- VISTA LOGIN PRINCIPAL ---
?>
        <div class="min-h-screen flex flex-col justify-center items-center p-4">
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <i data-lucide="shield-check" class="mx-auto text-blue-600 w-16 h-16"></i>
                    <h1 class="text-3xl font-bold text-gray-800 mt-4">Control de Acceso</h1>
                    <p class="text-gray-500">Bienvenido. Inicia sesión para continuar.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <form id="main_login_form" method="POST" action="?action=login">
                        <input type="hidden" name="login_type" value="login">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Correo Electrónico</label>
                            <input id="email" name="email" type="email" class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Contraseña</label>
                            <input id="password" name="password" type="password" class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200" required>
                        </div>
                        <?php if (isset($error)): ?><p class="text-red-500 text-xs italic mb-4"><?= htmlspecialchars($error) ?></p><?php endif; ?>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg">Iniciar Sesión</button>
                    </form>
                    <div class="mt-6 text-center text-sm">
                        <p class="text-gray-600">Usar datos de demostración:</p>
                        <div class="flex justify-center gap-4 mt-2">
                            <button type="button" onclick="fillGuard()" class="text-blue-500 hover:underline font-semibold">Vigilante</button>
                            <button type="button" onclick="fillResident()" class="text-green-500 hover:underline font-semibold">Residente</button>
                        </div>
                    </div>
                    <div class="mt-6 border-t pt-4 text-center space-y-2">
                         <a href="?page=supplier_login" class="text-sm text-gray-500 hover:text-blue-600">Acceso de Proveedores / Visitas Frecuentes &rarr;</a>
                         <br>
                         <a href="?action=show_one_time_visit_form" class="text-sm text-gray-500 hover:text-blue-600">¿Es tu primera vez aquí? Solicita un acceso único</a>
                    </div>
                </div>
                <div class="text-center mt-6">
                    <a href="?action=reset_data" onclick="return confirm('¿Estás seguro de que quieres reiniciar todos los datos del demo?')" class="text-xs text-gray-400 hover:text-red-500">Reiniciar Demo</a>
                </div>
            </div>
        </div>
<?php
    }
} else {
    // --- VISTAS AUTENTICADAS ---
    $user = $_SESSION['user'];
    if ($user['role'] === 'guard') {
        // --- VISTA VIGILANTE (RESTAURADA) ---
        $view = $_GET['view'] ?? 'scan';
?>
        <div class="min-h-screen bg-gray-100">
            <header class="bg-white shadow-md p-4 flex justify-between items-center">
                <div class="flex items-center">
                    <i data-lucide="shield-check" class="text-blue-600 mr-3 w-7 h-7"></i>
                    <h1 class="text-xl font-bold text-gray-800">Portal del Vigilante</h1>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600 hidden sm:block"><?= htmlspecialchars($user['name']) ?></span>
                    <a href="?action=logout" class="text-gray-500 hover:text-red-500 transition-colors"><i data-lucide="log-out" class="w-6 h-6"></i></a>
                </div>
            </header>
            <main class="p-4 md:p-8">
                <div class="max-w-4xl mx-auto">
                    <div class="flex border-b mb-6">
                        <a href="?page=guard_dashboard&view=scan" class="px-6 py-3 font-semibold <?= $view === 'scan' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500' ?>">Escanear</a>
                        <a href="?page=guard_dashboard&view=all_visits" class="px-6 py-3 font-semibold <?= $view === 'all_visits' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500' ?>">Todas las Visitas</a>
                    </div>
                    <?php if ($view === 'scan'): ?>
                    <div class="text-center p-8 bg-gray-50 rounded-2xl">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Escanear Código QR</h2>
                        <p class="text-gray-500 mb-8">Apunta la cámara al código QR del visitante para validar su acceso.</p>
                        <a href="?action=scan-qr" class="bg-blue-600 text-white px-8 py-4 rounded-full shadow-lg hover:bg-blue-700 transition-all duration-300 transform hover:scale-105 flex items-center justify-center mx-auto w-fit">
                            <i data-lucide="qr-code" class="mr-3"></i> Iniciar Escaneo (Demo)
                        </a>
                    </div>
                    <?php elseif ($view === 'all_visits'): 
                        $allVisits = getAllVisits();
                    ?>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Registro General de Visitas</h2>
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visitante</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Destino</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php if (empty($allVisits)): ?>
                                        <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">No hay visitas registradas.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($allVisits as $visit): 
                                            $status_classes = [
                                                'pending_approval' => 'bg-yellow-100 text-yellow-800',
                                                'approved' => 'bg-green-100 text-green-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                'in_progress' => 'bg-blue-100 text-blue-800',
                                                'completed' => 'bg-gray-100 text-gray-800',
                                            ];
                                            $status_text = [
                                                'pending_approval' => 'Pendiente',
                                                'approved' => 'Aprobada',
                                                'rejected' => 'Rechazada',
                                                'in_progress' => 'En Progreso',
                                                'completed' => 'Completada',
                                            ];
                                        ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= htmlspecialchars($visit['visitor']['name']) ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($visit['resident_address']) ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y, h:i A', strtotime($visit['scheduled_entry'])) ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status_classes[$visit['status']] ?? '' ?>">
                                                    <?= $status_text[$visit['status']] ?? ucfirst($visit['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
<?php
    } elseif ($user['role'] === 'frequent_visitor') {
?>
        <div class="min-h-screen bg-gray-800 text-white">
            <header class="bg-gray-900 shadow-lg p-4 flex justify-between items-center">
                <div class="flex items-center">
                    <i data-lucide="truck" class="text-amber-400 mr-3 w-7 h-7"></i>
                    <h1 class="text-xl font-bold">Portal de Proveedores</h1>
                </div>
                <div class="flex items-center gap-4">
                    <span class="hidden sm:block"><?= htmlspecialchars($user['name']) ?></span>
                    <a href="?action=logout" class="text-gray-400 hover:text-red-500"><i data-lucide="log-out" class="w-6 h-6"></i></a>
                </div>
            </header>
            <main class="p-4 md:p-8">
                <div class="max-w-xl mx-auto bg-gray-700 p-8 rounded-xl shadow-2xl">
                    <h2 class="text-2xl font-bold mb-4">Registrar Visita de Personal Externo</h2>
                    <p class="text-gray-400 mb-6">Complete el formulario para solicitar el acceso de un miembro de su equipo. La solicitud será enviada al residente para su aprobación.</p>
                    <form method="POST" action="?action=request_external_visit">
                        <div class="mb-4">
                            <label class="block text-gray-300 text-sm font-bold mb-2" for="external_visitor_name">Nombre del Visitante Externo</label>
                            <input id="external_visitor_name" name="external_visitor_name" type="text" class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-amber-500" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-gray-300 text-sm font-bold mb-2" for="reason">Motivo de la visita</label>
                            <textarea id="reason" name="reason" rows="3" class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-amber-500" required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-gray-900 font-bold py-3 px-4 rounded-lg">Enviar Solicitud de Acceso</button>
                    </form>
                </div>
            </main>
        </div>
<?php
    } elseif ($user['role'] === 'resident') {
        // --- VISTA RESIDENTE ---
        $pendingRequests = getVisitorRequests($user['id']);
        $allVisits = getAllVisitsForResident($user['id']);
?>
        <div class="min-h-screen bg-gray-50">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                 <div class="flex items-center">
                    <i data-lucide="home" class="text-green-600 mr-3 w-7 h-7"></i>
                    <h1 class="text-xl font-bold text-gray-800">Portal del Residente</h1>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600 hidden sm:block"><?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['address']) ?>)</span>
                    <a href="?action=logout" class="text-gray-500 hover:text-red-500 transition-colors"><i data-lucide="log-out" class="w-6 h-6"></i></a>
                </div>
            </header>
            <main class="p-4 md:p-8">
                <div class="max-w-4xl mx-auto space-y-10">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-gray-800">Solicitudes Pendientes</h2>
                            <a href="?action=show_schedule_form" class="bg-green-600 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-green-700 transition flex items-center">
                                <i data-lucide="user-plus" class="w-4 h-4 mr-2"></i> Agendar Visita
                            </a>
                        </div>
                        <div class="space-y-4">
                            <?php if (empty($pendingRequests)): ?>
                                <div class="text-center py-12 bg-white rounded-lg shadow-sm">
                                    <i data-lucide="bell" class="mx-auto text-gray-400 w-10 h-10"></i>
                                    <p class="mt-4 text-gray-600">No tienes solicitudes pendientes de aprobación.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($pendingRequests as $req): ?>
                                <div class="bg-white p-5 rounded-xl shadow-md">
                                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                                        <div>
                                            <p class="font-bold text-lg text-gray-900"><?= htmlspecialchars($req['visitor']['name']) ?></p>
                                            <p class="text-sm text-gray-500 flex items-center mt-1">
                                                <i data-lucide="calendar" class="w-3.5 h-3.5 mr-2"></i>
                                                <?= date('d M Y, h:i A', strtotime($req['scheduled_entry'])) ?>
                                            </p>
                                            <?php if (!empty($req['notes'])): ?>
                                            <div class="mt-2 text-xs text-gray-600 bg-yellow-100 border-l-4 border-yellow-400 p-2 rounded">
                                                <strong>Nota:</strong> <?= htmlspecialchars($req['notes']) ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex gap-3 mt-4 sm:mt-0">
                                            <a href="?action=reject&id=<?= $req['id'] ?>" class="px-4 py-2 text-sm font-semibold text-red-700 bg-red-100 rounded-lg hover:bg-red-200 flex items-center justify-center w-28"><i data-lucide="x-circle" class="w-4 h-4 mr-2"></i> Rechazar</a>
                                            <a href="?action=approve&id=<?= $req['id'] ?>" class="px-4 py-2 text-sm font-semibold text-green-700 bg-green-100 rounded-lg hover:bg-green-200 flex items-center justify-center w-28"><i data-lucide="check-circle" class="w-4 h-4 mr-2"></i> Aprobar</a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Historial de Visitas</h2>
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visitante</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Programada</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php if (empty($allVisits)): ?>
                                        <tr><td colspan="3" class="px-6 py-4 text-center text-gray-500">No hay historial de visitas.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($allVisits as $visit): 
                                            $status_classes = [
                                                'pending_approval' => 'bg-yellow-100 text-yellow-800',
                                                'approved' => 'bg-green-100 text-green-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                'in_progress' => 'bg-blue-100 text-blue-800',
                                                'completed' => 'bg-gray-100 text-gray-800',
                                            ];
                                            $status_text = [
                                                'pending_approval' => 'Pendiente',
                                                'approved' => 'Aprobada',
                                                'rejected' => 'Rechazada',
                                                'in_progress' => 'En Progreso',
                                                'completed' => 'Completada',
                                            ];
                                        ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($visit['visitor']['name']) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500"><?= date('d M Y, h:i A', strtotime($visit['scheduled_entry'])) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status_classes[$visit['status']] ?? '' ?>">
                                                    <?= $status_text[$visit['status']] ?? ucfirst($visit['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
<?php
    }
}
?>

<!-- MODALES -->
<?php if (isset($_GET['action']) && $_GET['action'] === 'show_one_time_visit_form'): ?>
<div class="modal fixed inset-0 bg-black bg-opacity-60 z-50 flex justify-center items-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md m-4 p-6 relative">
        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition-colors"><i data-lucide="x-circle" class="w-6 h-6"></i></a>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Solicitar Acceso Único</h2>
        <form method="POST" action="?action=request_one_time_visit">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="visitor_name">Tu Nombre Completo</label>
                <input id="visitor_name" name="visitor_name" type="text" class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="resident_address">Dirección a Visitar (Ej: Casa 12B)</label>
                <input id="resident_address" name="resident_address" type="text" class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="reason">Motivo de la visita</label>
                <textarea id="reason" name="reason" rows="3" class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200" required></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg">Enviar Solicitud</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['user'])): ?>
    <?php // --- MODAL DE RESULTADO DE ESCANEO (VIGILANTE) ---
    if ($_SESSION['user']['role'] === 'guard' && isset($_SESSION['scan_result'])): 
        $result = $_SESSION['scan_result'];
    ?>
    <div class="modal fixed inset-0 bg-black bg-opacity-60 z-50 flex justify-center items-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md m-4 p-6 relative">
            <a href="?page=guard_dashboard" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition-colors"><i data-lucide="x-circle" class="w-6 h-6"></i></a>
            <div class="text-center">
                <?php if($result['success']): ?>
                    <i data-lucide="check-circle" class="mx-auto text-green-500 w-12 h-12"></i>
                    <h2 class="text-2xl font-bold mt-4">Visita Aprobada</h2>
                <?php else: ?>
                    <i data-lucide="x-octagon" class="mx-auto text-red-500 w-12 h-12"></i>
                    <h2 class="text-2xl font-bold mt-4">Acceso Denegado</h2>
                <?php endif; ?>
            </div>
            <?php if($result['success']): ?>
                <div class="mt-6 bg-gray-50 p-4 rounded-lg space-y-3">
                    <div class="flex items-center"><i data-lucide="user" class="mr-3 text-gray-500"></i> <strong>Visitante:</strong> <span class="ml-2"><?= htmlspecialchars($result['visitor']['name']) ?></span></div>
                    <div class="flex items-center"><i data-lucide="home" class="mr-3 text-gray-500"></i> <strong>Destino:</strong> <span class="ml-2"><?= htmlspecialchars($result['visit']['resident_address']) ?></span></div>
                </div>
                <form method="POST" action="?action=log-visit" class="mt-6">
                    <input type="hidden" name="visit_id" value="<?= $result['visit']['id'] ?>">
                    <label for="licensePlate" class="block text-sm font-medium text-gray-700 mb-1">Placa del vehículo (opcional)</label>
                    <div class="flex items-center border rounded-lg overflow-hidden">
                       <span class="pl-3 text-gray-400"><i data-lucide="car"></i></span>
                       <input type="text" name="license_plate" placeholder="ABC-123" class="w-full p-2 border-0 focus:ring-0">
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg">Registrar Entrada</button>
                    </div>
                </form>
            <?php else: ?>
                <p class="text-center text-gray-600 mt-4"><?= htmlspecialchars($result['message']) ?></p>
                 <div class="mt-8">
                    <a href="?page=guard_dashboard" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg">Entendido</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php unset($_SESSION['scan_result']); endif; ?>

    <?php // --- MODAL PARA AGENDAR VISITA (RESIDENTE) ---
    if ($_SESSION['user']['role'] === 'resident' && isset($_GET['action']) && $_GET['action'] === 'show_schedule_form'):
    ?>
    <div class="modal fixed inset-0 bg-black bg-opacity-60 z-50 flex justify-center items-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md m-4 p-6 relative">
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition-colors"><i data-lucide="x-circle" class="w-6 h-6"></i></a>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Agendar Nueva Visita</h2>
            <form method="POST" action="?action=schedule_visit">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="visitor_name">Nombre del Visitante</label>
                    <input id="visitor_name" name="visitor_name" type="text" class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="visitor_phone">Teléfono del Visitante (Opcional)</label>
                    <input id="visitor_phone" name="visitor_phone" type="tel" class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200">
                </div>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg">Generar QR de Acceso</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <?php // --- MODAL PARA MOSTRAR QR GENERADO (RESIDENTE) ---
    if ($_SESSION['user']['role'] === 'resident' && isset($_SESSION['new_qr_data'])):
        $qr_data = $_SESSION['new_qr_data'];
        $qr_image_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qr_data['qr_string']);
    ?>
    <div class="modal fixed inset-0 bg-black bg-opacity-60 z-50 flex justify-center items-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md m-4 p-6 relative text-center">
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition-colors"><i data-lucide="x-circle" class="w-6 h-6"></i></a>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">¡Acceso Generado!</h2>
            <p class="text-gray-500 mb-4">Comparte este QR con tu visitante: <strong><?= htmlspecialchars($qr_data['visitor_name']) ?></strong>.</p>
            <img src="<?= $qr_image_url ?>" alt="Código QR de Acceso" class="mx-auto my-4 border-4 border-gray-200 rounded-lg">
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">Entendido</a>
        </div>
    </div>
    <?php unset($_SESSION['new_qr_data']); endif; ?>
<?php endif; ?>


<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
  function fillGuard() { 
      document.querySelector('#main_login_form #email').value = 'vigilante@residencial.com'; 
      document.querySelector('#main_login_form #password').value = 'password123'; 
  }
  function fillResident() { 
      document.querySelector('#main_login_form #email').value = 'residente@residencial.com'; 
      document.querySelector('#main_login_form #password').value = 'password123'; 
  }
  function fillSupplier() {
      document.querySelector('#supplier_login_form #email').value = 'proveedor@jardineria.com';
      document.querySelector('#supplier_login_form #password').value = 'proveedor123';
  }
</script>
</body>
</html>
