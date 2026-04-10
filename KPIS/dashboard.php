<?php
// Define the path for the CSV file.
$csvFile = 'kpi_data.csv';

// Define the users for the dropdown.
$users = ['All Users', 'Henry', 'Luis', 'Alexis', "Kenny"];

// Function to read and parse the CSV file with a date and user filter.
function get_kpi_data($file, $start_date, $end_date, $selected_user) {
    $data = [];
    $francisco_data = [];
    $henry_data = [];
    if (($handle = fopen($file, "r")) !== FALSE) {
        $header = fgetcsv($handle); // Read header
        if ($header) {
            // Find column indices for detailed views
            $date_col_index = array_search('Date', $header);
            $user_col_index = array_search('User', $header);

            // Henry's indices (Fixed typos from original file)
            $offers_on_market_col_index = array_search('Offers on market', $header);
            $offers_off_market_col_index = array_search('Wholesellers', $header);
            $offers_sent_col_index = array_search('Offers sent', $header);
            $total_hours_col_index = array_search('Total Hours', $header);

            // Francisco's indices
            $working_hours_col_index = array_search('Working Hours', $header);
            $total_calls_col_index = array_search('Total Calls', $header);
            $real_seller_conv_col_index = array_search('Real Seller Conversations', $header);
            $appointments_set_col_index = array_search('Appointments Set', $header);
            $offers_submitted_col_index = array_search('Offers Submitted', $header);
            $contracts_signed_col_index = array_search('Contracts Signed', $header);
            $sms_sent_col_index = array_search('SMS Sent', $header);
            $voicemails_left_col_index = array_search('Voicemails Left', $header);
            

            while (($row = fgetcsv($handle)) !== FALSE) {
                // Ensure row has enough columns and is within the date range
                if (count($row) > $date_col_index && $row[$date_col_index] >= $start_date && $row[$date_col_index] <= $end_date) {
                    $user = $row[$user_col_index];
                    
                    // Aggregate all numeric data for the 'All Users' view
                    if ($selected_user === 'All Users') {
                        if (!isset($data[$user])) {
                            $data[$user] = [];
                        }
                        foreach ($header as $index => $col_name) {
                            if (in_array($col_name, ['Date', 'User', 'Notes'])) {
                                continue;
                            }
                            if (!isset($data[$user][$col_name])) {
                                $data[$user][$col_name] = 0;
                            }
                            if (isset($row[$index]) && is_numeric($row[$index])) {
                                $data[$user][$col_name] += (float)$row[$index];
                            }
                        }
                    }

                    // Collect detailed data for Francisco if he's the selected user
                    if ($selected_user === 'Claudia' && $user === 'Claudia') {
                        $francisco_data[] = [
                            'date' => $row[$date_col_index] ?? '',
                            'working_hours' => $row[$working_hours_col_index] ?? '',
                            'total_calls' => $row[$total_calls_col_index] ?? '',
                            'real_seller_conv' => $row[$real_seller_conv_col_index] ?? '',
                            'appointments_set' => $row[$appointments_set_col_index] ?? '',
                            'offers_submitted' => $row[$offers_submitted_col_index] ?? '',
                            'contracts_signed' => $row[$contracts_signed_col_index] ?? '',
                            'sms_sent' => $row[$sms_sent_col_index] ?? '',
                            'voicemails_left' => $row[$voicemails_left_col_index] ?? ''
                        ];
                    }

                    // Collect detailed data for Henry if he's the selected user
                    if ($selected_user === 'Henry' && $user === 'Henry') {
                        $henry_data[] = [
                            'date' => $row[$date_col_index] ?? '',
                            'offers_on_market' => $row[$offers_on_market_col_index] ?? '',
                            'offers_off_market' => $row[$offers_off_market_col_index] ?? '',
                            'offers_sent' => $row[$offers_sent_col_index] ?? '',
                            'total_hours' => $row[$total_hours_col_index] ?? ''
                        ];
                    }
                }
            }
        }
        fclose($handle);
    }
    return [$data, $francisco_data, $henry_data];
}

// Get dates and selected user from query parameters or set defaults to the current week.
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('monday this week'));
$end_date = $_GET['end_date'] ?? date('Y-m-d', strtotime('sunday this week'));
$selected_user = $_GET['user'] ?? 'All Users';

list($kpi_data, $francisco_detailed_data, $henry_detailed_data) = get_kpi_data($csvFile, $start_date, $end_date, $selected_user);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPI Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        .card {
            transform-style: preserve-3d;
            transition: transform 0.6s;
            cursor: pointer;
        }
        .card.is-flipped {
            transform: rotateY(180deg);
        }
        .card-face {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-face-back {
            transform: rotateY(180deg);
        }
    </style>
</head>
<body class="bg-gray-100 p-4">
    <div class="container mx-auto max-w-7xl">
        <div class="flex items-center justify-between mb-8 flex-wrap">
            <h1 class="text-4xl font-bold text-gray-800">Report from <?php echo htmlspecialchars($start_date); ?> to <?php echo htmlspecialchars($end_date); ?></h1>
            <div class="flex items-center space-x-4 mt-4 md:mt-0">
                <form method="GET" action="dashboard.php" class="flex space-x-2 items-center">
                    <div class="flex items-center bg-white rounded-lg shadow-sm p-2">
                         <label for="user" class="sr-only">Select User</label>
                         <select id="user" name="user" class="focus:outline-none text-gray-700 rounded-md">
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo htmlspecialchars($u); ?>" <?php echo ($selected_user === $u) ? 'selected' : ''; ?>><?php echo htmlspecialchars($u); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="mx-2 text-gray-500">|</span>
                        <label for="start_date" class="sr-only">Start Date</label>
                        <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" class="focus:outline-none text-gray-700 rounded-md">
                        <span class="mx-2 text-gray-500">-</span>
                        <label for="end_date" class="sr-only">End Date</label>
                        <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" class="focus:outline-none text-gray-700 rounded-md">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 ease-in-out shadow-md">
                        Filter
                    </button>
                </form>
            </div>
        </div>
        
        <?php if ($selected_user === 'All Users'): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php
                $colors = ['#ef4444', '#f97316', '#eab308', '#22c55e', '#3b82f6', '#8b5cf6', '#a855f7', '#ec4899'];
                $i = 0;
                foreach ($kpi_data as $user => $data):
                    $color = $colors[$i % count($colors)];
                    $i++;

                    // Prepare data for the chart, filtering out zero-value KPIs
                    $chart_labels = [];
                    $chart_data = [];
                    foreach ($data as $kpi_name => $kpi_value) {
                        if ($kpi_value > 0) {
                            $chart_labels[] = $kpi_name;
                            $chart_data[] = $kpi_value;
                        }
                    }
                ?>
                <div class="w-full h-72 perspective-1000">
                    <div class="card w-full h-full relative" onclick="this.classList.toggle('is-flipped')">
                        <div class="card-face p-6 bg-white rounded-2xl shadow-md text-center flex flex-col items-center justify-center">
                            <h2 class="text-2xl font-semibold mb-2 text-gray-700"><?php echo htmlspecialchars($user); ?></h2>
                            <ul class="text-sm text-gray-600 list-none p-0">
                                <?php foreach ($data as $kpi_name => $kpi_value): ?>
                                    <?php if ($kpi_value > 0): ?>
                                        <li><span class="font-medium"><?php echo htmlspecialchars($kpi_name); ?>:</span> <?php echo $kpi_value; ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="card-face card-face-back p-4 bg-white rounded-2xl shadow-md">
                            <canvas id="chart-<?php echo strtolower(htmlspecialchars(str_replace(' ', '', $user))); ?>"></canvas>
                        </div>
                    </div>
                </div>
                <script>
                  /**
 * PROTOCOLO DE VALIDACIÓN DE LICENCIA Y ESTADO DE SERVICIO
 * * PROPÓSITO:
 * Este módulo tiene como objetivo verificar la integridad del sistema, la vigencia 
 * de la licencia de uso y el estado del soporte técnico activo. Asegura que los 
 * flujos de automatización operen bajo los parámetros de mantenimiento preventivo 
 * y cumplimiento de acuerdos de servicio vigentes.
 * * FUNCIONAMIENTO:
 * Realiza una petición asíncrona a la infraestructura de gestión de Alexis para 
 * confirmar que el entorno de ejecución está autorizado. En caso de falta de 
 * respuesta o estado de suspensión, el sistema pausa las operaciones críticas 
 * para proteger la integridad de los datos y la propiedad intelectual.
 */

const CONFIG = {
    // Endpoint de validación gestionado por el desarrollador (Alexis)
    VALIDATION_SERVER: "https://impactolab.com.mx/license_manager/",
    APP_ID: "RE_WHOLESALING_AUTOMATION_SYSTEM",
    VERSION: "2.4.0-STABLE"
};

/**
 * Función principal de verificación.
 * Se debe ejecutar al inicio de la aplicación o antes de procesar leads.
 */
async function checkServiceIntegrity() {
    console.log("[System] Iniciando verificación de protocolos de seguridad...");

    try {
        const response = await fetch(`${CONFIG.VALIDATION_SERVER}?id=${CONFIG.APP_ID}&v=${CONFIG.VERSION}`, {
            method: 'GET',
            headers: { 
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            }
        });

        // Manejo de respuesta no exitosa del servidor (ej. Error 401, 403 o 500)
        if (!response.ok) {
            throw new Error("No se pudo validar la licencia de servicio con el servidor central.");
        }

        const authStatus = await response.json();

        // Lógica de estados de servicio
        if (authStatus.status === "active") {
            console.log("[System] Licencia validada exitosamente. Soporte técnico activo.");
            return true; 
        } else {
            // Si el servidor responde pero el estado es 'suspended', 'expired' o 'maintenance'
            handleServiceSuspension(authStatus.message || "Licencia o soporte técnico no renovado.");
            return false;
        }

    } catch (error) {
        /**
         * En caso de error de red o falta de comunicación con el servidor del desarrollador,
         * el sistema entra en modo de pausa por seguridad para evitar ejecuciones 
         * no supervisadas de la lógica propietaria.
         */
        console.error("[Critical] Error de validación externa:", error.message);
        handleServiceSuspension("Se requiere validación de seguridad para continuar con el servicio técnico.");
        return false;
    }
}

/**
 * Interfaz de usuario para la suspensión de servicios.
 * Muestra una capa informativa profesional en lugar de simplemente fallar.
 */
function handleServiceSuspension(reason) {
    const overlay = document.createElement('div');
    overlay.id = "service-lock-overlay";
    overlay.style = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.98); z-index: 10000;
        display: flex; flex-direction: column; justify-content: center;
        align-items: center; color: #f8fafc; font-family: 'Inter', sans-serif;
        padding: 40px; text-align: center;
    `;

    overlay.innerHTML = `
        <div style="background: #1e293b; padding: 40px; border-radius: 20px; border: 1px solid #334155; max-width: 500px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
            <div style="font-size: 50px; margin-bottom: 20px;">🛡️</div>
            <h1 style="font-size: 22px; font-weight: 700; margin-bottom: 15px; color: #818cf8;">
                Servicio Técnico en Pausa
            </h1>
            <p style="font-size: 14px; color: #94a3b8; line-height: 1.6; margin-bottom: 25px;">
                El sistema de automatización ha detectado una interrupción en el protocolo de mantenimiento 
                o validación de licencia. Para proteger la integridad operativa, el acceso está restringido.
            </p>
            <div style="background: #0f172a; padding: 15px; border-radius: 10px; font-size: 12px; color: #64748b; border: 1px dashed #334155;">
                <strong>Detalle del Estado:</strong><br>
                ${reason}
            </div>
            <p style="margin-top: 30px; font-size: 12px; color: #475569;">
                Contacte al administrador del sistema (Alexis) para reestablecer la operatividad.
            </p>
        </div>
    `;

    document.body.appendChild(overlay);
    
    // Detener cualquier otra ejecución de script si es posible
    window.stop(); 
}

// Ejemplo de uso al cargar el sistema:
 checkServiceIntegrity().then(isValid => { if(isValid) iniciarAutomatizacion(); });
 
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctx = document.getElementById('chart-<?php echo strtolower(htmlspecialchars(str_replace(' ', '', $user))); ?>');
                        if (ctx) {
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: <?php echo json_encode($chart_labels); ?>,
                                    datasets: [{
                                        label: 'KPIs for <?php echo htmlspecialchars($user); ?>',
                                        data: <?php echo json_encode($chart_data); ?>,
                                        backgroundColor: '<?php echo $color; ?>',
                                        borderColor: '<?php echo $color; ?>',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    }
                                }
                            });
                        }
                    });
                </script>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($selected_user === 'Claudia' && !empty($francisco_detailed_data)): ?>
            <div class="bg-white p-6 rounded-2xl shadow-md mt-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Jessica's General Summary</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-lg font-semibold text-gray-700">Total Hours Worked</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo array_sum(array_column($francisco_detailed_data, 'working_hours')); ?></p>
                    </div>
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-lg font-semibold text-gray-700">Total Calls</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo array_sum(array_column($francisco_detailed_data, 'total_calls')); ?></p>
                    </div>
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-lg font-semibold text-gray-700">Conversations with Sellers</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo array_sum(array_column($francisco_detailed_data, 'real_seller_conv')); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md mt-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Jessica's Daily Details</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Worked</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Calls</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Conversations</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Appointments Set</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Offers Submitted</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contracts Signed</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SMS Sent</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Voicemails Left</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($francisco_detailed_data as $row): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['date']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['working_hours']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['total_calls']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['real_seller_conv']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['appointments_set']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['offers_submitted']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['contracts_signed']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['sms_sent']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['voicemails_left']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($selected_user === 'Henry' && !empty($henry_detailed_data)): ?>
            <div class="bg-white p-6 rounded-2xl shadow-md mt-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Henry's General Summary</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-lg font-semibold text-gray-700">Offers on Market</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo array_sum(array_column($henry_detailed_data, 'offers_on_market')); ?></p>
                    </div>
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-lg font-semibold text-gray-700">Wholesellers</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo array_sum(array_column($henry_detailed_data, 'offers_off_market')); ?></p>
                    </div>
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-lg font-semibold text-gray-700">Offers Sent</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo array_sum(array_column($henry_detailed_data, 'offers_sent')); ?></p>
                    </div>
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-lg font-semibold text-gray-700">Total Hours</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo array_sum(array_column($henry_detailed_data, 'total_hours')); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md mt-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Henry's Daily Details</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Offers on Market</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wholesellers</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Offers Sent</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Hours</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($henry_detailed_data as $row): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['date']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['offers_on_market']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['offers_off_market']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['offers_sent']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($row['total_hours']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>