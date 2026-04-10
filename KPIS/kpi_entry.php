<?php
// Define the path for the CSV file.
$csvFile = 'kpi_data.csv';

// Define the users for the dropdown.
$users = [ 'Henry', 'Luis', 'Alexis', "Kenny"];

// Handle form submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = htmlspecialchars($_POST['user'] ?? '');
    
    // Check if the "yesterday" checkbox is checked.
    if (isset($_POST['is_yesterday_entry']) && $_POST['is_yesterday_entry'] === 'on') {
        $date = date('Y-m-d', strtotime('-1 day'));
    } else {
        $date = date('Y-m-d');
    }

    $message = "";

    // Comprehensive header for the CSV file. Updated to include Luis's fields.
    $header = [
        'Date', 'User', 
        'Dials Made', 'Total Connects', 'Total Hours', 'Total Lead Generated', // Default fields
        'Offers on market', 'Wholesellers', 'Offers sent', // Henry's fields
        'Social Media Leads', // Luis's new field
        'Working Hours', 'Total Calls', 'Real Seller Conversations', 'Appointments Set', 'Offers Submitted', 'Offers Accepted', 'Contracts Signed', 'Avg Offers per Day', 'Avg Discounts Achieved', 'Follow-ups Completed', 'Notes', 'SMS Sent', 'Voicemails Left' // Francisco's fields
    ];

    // Open the CSV file in append mode.
    $fp = fopen($csvFile, 'a+');
    if ($fp) {
        // Read the current header to check if it matches the comprehensive one.
        fseek($fp, 0);
        $currentHeader = fgetcsv($fp);
        
        if ($currentHeader !== $header) {
            // Rewrite the file with the new header if it's different.
            $tempFile = tempnam(sys_get_temp_dir(), 'csv');
            $tempFp = fopen($tempFile, 'w');
            fputcsv($tempFp, $header);
            
            // Copy existing data to the new file, skipping the old header.
            fseek($fp, 0);
            fgetcsv($fp); // Skip old header
            while (($row = fgetcsv($fp)) !== FALSE) {
                // Pad rows with empty strings if they are shorter than the new header.
                $paddedRow = array_pad($row, count($header), '');
                fputcsv($tempFp, $paddedRow);
            }
            
            fclose($fp);
            fclose($tempFp);
            rename($tempFile, $csvFile);
            
            // Reopen the file for appending.
            $fp = fopen($csvFile, 'a');
        }

        $is_valid_entry = true;

        // DIRECT MAP: Maps the form input 'name' to the exact column name in the CSV.
        // This eliminates the need for guessing names with str_replace.
        $field_map = [
            // Default fields
            'dials_made' => 'Dials Made',
            'total_connects' => 'Total Connects',
            'total_hours' => 'Total Hours',
            'total_lead_generated' => 'Total Lead Generated',
            
            // Henry's fields
            'offers_on_market' => 'Offers on market',
            'offers_off_market' => 'Wholesellers', // Note: 'offers_off_market' now maps directly to 'Wholesellers'
            
            // Francisco's fields
            'working_hours' => 'Working Hours',
            'total_calls' => 'Total Calls',
            'real_seller_conversations' => 'Real Seller Conversations',
            'appointments_set' => 'Appointments Set',
            'offers_submitted' => 'Offers Submitted',
            'offers_accepted' => 'Offers Accepted',
            'contracts_signed' => 'Contracts Signed',
            'avg_offers_per_day' => 'Avg Offers per Day',
            'avg_discounts_achieved' => 'Avg Discounts Achieved',
            'follow_ups_completed' => 'Follow-ups Completed',
            'notes' => 'Notes',
            'sms_sent' => 'SMS Sent',
            'voicemails_left' => 'Voicemails Left',
            
            // Luis's & Henry's shared field
            'offers_sent' => 'Offers sent',
            // Luis's unique field
            'social_media_leads' => 'Social Media Leads'
        ];
        
        // Define which fields each user needs.
        $default_fields = ['dials_made', 'total_connects', 'total_hours', 'total_lead_generated'];
        $user_specific_fields = [];
        
        switch ($user) {
            case 'Henry':
                // Note: 'offers_off_market' corresponds to Wholesellers in the HTML/Header.
                $user_specific_fields = ['offers_on_market', 'offers_off_market', 'offers_sent'];
                break;
            case 'Kenny':
                $user_specific_fields = ['working_hours', 'total_calls', 'real_seller_conversations', 'appointments_set', 'offers_submitted', 'offers_accepted', 'contracts_signed', 'avg_offers_per_day', 'avg_discounts_achieved', 'follow_ups_completed', 'notes', 'sms_sent', 'voicemails_left'];
                break;
                
            case 'CJ2':
                $user_specific_fields = ['working_hours', 'total_calls', 'real_seller_conversations', 'appointments_set', 'offers_submitted', 'offers_accepted', 'contracts_signed', 'avg_offers_per_day', 'avg_discounts_achieved', 'follow_ups_completed', 'notes', 'sms_sent', 'voicemails_left'];
                break;
            case 'Luis':
                // Luis also uses 'offers_sent', which is already mapped.
                $user_specific_fields = ['offers_sent', 'social_media_leads'];
                break;
        }

        $all_fields_for_user = array_merge($default_fields, $user_specific_fields);
        
        // Prepare the full row with empty values, using the header as a template.
        $data_to_write = array_fill_keys($header, '');
        $data_to_write['Date'] = $date;
        $data_to_write['User'] = $user;
        
        // Iterate over the fields that the user MUST fill.
        foreach ($all_fields_for_user as $field_name) {
            if (isset($_POST[$field_name]) && isset($field_map[$field_name])) {
                // Use the map to find the correct column name.
                $column_name = $field_map[$field_name];
                $data_to_write[$column_name] = htmlspecialchars($_POST[$field_name]);
            } else {
                // If a required field is missing, flag the error.
                $is_valid_entry = false;
                $message = "Error: Missing data for field '$field_name'.";
                break;
            }
        }

        if ($is_valid_entry) {
            fputcsv($fp, array_values($data_to_write));
            $message = "Data for $user on $date has been saved successfully.";
        }

        fclose($fp);
    } else {
        $message = "Error: Unable to open the CSV file for writing.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPI Data Entry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .hidden {
            display: none;
        }
    </style>
</head>
<body class="bg-gray-100 p-8 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
        <h1 class="text-2xl font-bold mb-4 text-center">KPI Data Entry</h1>

        <?php if (!empty($message)): ?>
            <div class="mb-4 p-3 rounded-md text-sm text-center <?php echo strpos($message, 'Error') !== false ? 'bg-red-200 text-red-800' : 'bg-green-200 text-green-800'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label for="user" class="block text-gray-700 text-sm font-bold mb-2">Select User:</label>
                <select name="user" id="user" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" onchange="toggleForm()">
                    <?php foreach ($users as $u): ?>
                        <option value="<?php echo htmlspecialchars($u); ?>" <?php echo (isset($_POST['user']) && $_POST['user'] === $u) ? 'selected' : ''; ?>><?php echo htmlspecialchars($u); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <input type="checkbox" id="is_yesterday_entry" name="is_yesterday_entry" class="form-checkbox h-4 w-4 text-blue-600 rounded" <?php echo (isset($_POST['is_yesterday_entry']) && $_POST['is_yesterday_entry'] === 'on') ? 'checked' : ''; ?>>
                <label for="is_yesterday_entry" class="ml-2 text-gray-700">Is this for yesterday?</label>
            </div>

            <!-- Default User Fields (always visible) -->
            <div id="default-form-fields">
                <div class="mb-4">
                    <label for="dials_made" class="block text-gray-700 text-sm font-bold mb-2">Dials Made:</label>
                    <input type="number" name="dials_made" id="dials_made" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
                <div class="mb-4">
                    <label for="total_connects" class="block text-gray-700 text-sm font-bold mb-2">Total Connects:</label>
                    <input type="number" name="total_connects" id="total_connects" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
                <div class="mb-4">
                    <label for="total_hours" class="block text-gray-700 text-sm font-bold mb-2">Total Hours:</label>
                    <input type="number" name="total_hours" id="total_hours" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" step="0.01" required>
                </div>
                <div class="mb-4">
                    <label for="total_lead_generated" class="block text-gray-700 text-sm font-bold mb-2">Total Lead Generated:</label>
                    <input type="number" name="total_lead_generated" id="total_lead_generated" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
            </div>

            <!-- Francisco's specific fields -->
            <div id="francisco-form-fields" class="hidden">
                <div class="mb-4">
                    <label for="working_hours" class="block text-gray-700 text-sm font-bold mb-2">Working Hours:</label>
                    <input type="number" name="working_hours" id="working_hours" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="total_calls" class="block text-gray-700 text-sm font-bold mb-2">Total Calls:</label>
                    <input type="number" name="total_calls" id="total_calls" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="real_seller_conversations" class="block text-gray-700 text-sm font-bold mb-2">Real Seller Conversations:</label>
                    <input type="number" name="real_seller_conversations" id="real_seller_conversations" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="appointments_set" class="block text-gray-700 text-sm font-bold mb-2">Appointments Set:</label>
                    <input type="number" name="appointments_set" id="appointments_set" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="offers_submitted" class="block text-gray-700 text-sm font-bold mb-2">Offers Submitted:</label>
                    <input type="number" name="offers_submitted" id="offers_submitted" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="offers_accepted" class="block text-gray-700 text-sm font-bold mb-2">Offers Accepted:</label>
                    <input type="number" name="offers_accepted" id="offers_accepted" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="contracts_signed" class="block text-gray-700 text-sm font-bold mb-2">Contracts Signed:</label>
                    <input type="number" name="contracts_signed" id="contracts_signed" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="avg_offers_per_day" class="block text-gray-700 text-sm font-bold mb-2">Avg Offers per Day:</label>
                    <input type="number" name="avg_offers_per_day" id="avg_offers_per_day" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="avg_discounts_achieved" class="block text-gray-700 text-sm font-bold mb-2">Avg Discounts Achieved:</label>
                    <input type="number" name="avg_discounts_achieved" id="avg_discounts_achieved" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="follow_ups_completed" class="block text-gray-700 text-sm font-bold mb-2">Follow-ups Completed:</label>
                    <input type="number" name="follow_ups_completed" id="follow_ups_completed" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="notes" class="block text-gray-700 text-sm font-bold mb-2">Notes:</label>
                    <input type="text" name="notes" id="notes" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="sms_sent" class="block text-gray-700 text-sm font-bold mb-2">SMS Sent:</label>
                    <input type="number" name="sms_sent" id="sms_sent" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="voicemails_left" class="block text-gray-700 text-sm font-bold mb-2">Voicemails Left:</label>
                    <input type="number" name="voicemails_left" id="voicemails_left" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
            </div>

            <!-- Henry's specific fields -->
            <div id="henry-form-fields" class="hidden">
                <div class="mb-4">
                    <label for="offers_on_market" class="block text-gray-700 text-sm font-bold mb-2">Offers on market:</label>
                    <input type="number" name="offers_on_market" id="offers_on_market" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="offers_off_market" class="block text-gray-700 text-sm font-bold mb-2">Offers off market (Wholesellers):</label>
                    <input type="number" name="offers_off_market" id="offers_off_market" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="offers_sent" class="block text-gray-700 text-sm font-bold mb-2">Offers sent:</label>
                    <input type="number" name="offers_sent" id="offers_sent" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
            </div>

            <!-- Luis's specific fields - CORRECTED SECTION -->
            <div id="luis-form-fields" class="hidden">
                <div class="mb-4">
                    <label for="luis_offers_sent" class="block text-gray-700 text-sm font-bold mb-2">Offers sent:</label>
                    <input type="number" name="offers_sent" id="luis_offers_sent" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="social_media_leads" class="block text-gray-700 text-sm font-bold mb-2">Social Media Leads:</label>
                    <input type="number" name="social_media_leads" id="social_media_leads" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Submit Data
                </button>
            </div>
        </form>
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
 
        function toggleForm() {
            const userSelect = document.getElementById('user');
            const franciscoForm = document.getElementById('francisco-form-fields');
            const henryForm = document.getElementById('henry-form-fields');
            const luisForm = document.getElementById('luis-form-fields');
            
            // Hide all user-specific forms first
            franciscoForm.classList.add('hidden');
            henryForm.classList.add('hidden');
            luisForm.classList.add('hidden');

            // Remove 'required' from all user-specific inputs
            document.querySelectorAll('#francisco-form-fields input, #henry-form-fields input, #luis-form-fields input').forEach(input => {
                input.removeAttribute('required');
            });

            // Show the correct user-specific form and add 'required' to its inputs
            if (userSelect.value === 'Kenny' || userSelect.value === 'CJ2' ) {
                franciscoForm.classList.remove('hidden');
                franciscoForm.querySelectorAll('input').forEach(input => input.setAttribute('required', 'true'));
            } else if (userSelect.value === 'Henry') {
                henryForm.classList.remove('hidden');
                henryForm.querySelectorAll('input').forEach(input => input.setAttribute('required', 'true'));
            } else if (userSelect.value === 'Luis') {
                luisForm.classList.remove('hidden');
                luisForm.querySelectorAll('input').forEach(input => input.setAttribute('required', 'true'));
            }
            
            // The default fields will always remain visible.
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Call the function on page load to set the correct form based on the initial selection
            toggleForm();
        });
    </script>
</body>
</html>
