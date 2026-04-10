<?php
session_start();

// Si no hay una sesi贸n de usuario, podr铆as redirigir al login.
// Por ejemplo: if (!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }

$user_name = $_SESSION['user_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Punch Clock</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    
    <style>
        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
        }
        .dashboard-container {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .dashboard-header h1 {
            margin: 0;
            color: var(--secondary-color);
        }
        .dashboard-header a {
            text-decoration: none;
            background-color: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        .dashboard-header a:hover {
            background-color: #2980b9;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 30px;
        }
        .card {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
        }
        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 15px;
            color: var(--secondary-color);
        }
        #charts-container, #charts-container-bar {
            position: relative;
            min-height: 400px;
        }
        .report-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .report-form .date-inputs {
            display: flex;
            gap: 15px;
        }
        .report-form .date-inputs div {
            flex: 1;
        }
        .report-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }
        .report-form input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            box-sizing: border-box;
        }
        .report-form button {
            padding: 15px;
            font-size: 16px;
            font-weight: 700;
            color: white;
            background-color: var(--secondary-color);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .report-form button:hover {
            background-color: #34495e;
        }
        #report-results-container {
            margin-top: 25px;
            max-height: 500px;
            overflow-y: auto;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .report-table th, .report-table td {
            padding: 12px 15px;
            border: 1px solid #ecf0f1;
            text-align: left;
        }
        .report-table thead {
            background-color: #f5f7fa;
        }
        .report-table th {
            font-weight: 600;
            color: var(--secondary-color);
        }
        .error-message, .loading-message, .no-results-message {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 16px;
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Panel de Administrador</h1>
        </header>

        <div class="dashboard-grid">
            <div class="card">
                <h2>Anal铆ticas en Tiempo Real</h2>
                <div id="charts-container">
                    <canvas id="statusChart"></canvas>
                </div>
                 <div id="charts-container-bar" style="margin-top: 30px; min-height: 400px;">
                    <canvas id="hoursChart"></canvas>
                </div>
            </div>

            <div class="card">
                <h2>Reporte Hist贸rico de Horas</h2>
                <div class="report-form">
                    <div class="date-inputs">
                        <div>
                            <label for="start_date">Fecha de inicio:</label>
                            <input type="date" id="start_date" name="start_date" required>
                        </div>
                        <div>
                            <label for="end_date">Fecha de fin:</label>
                            <input type="date" id="end_date" name="end_date" required>
                        </div>
                    </div>
                    <button id="view_report_btn">Visualizar Reporte</button>
                </div>
                
                <div id="report-results-container">
                    <p class="no-results-message">Seleccione un rango de fechas y haga clic en "Visualizar Reporte" para ver los datos.</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="dashboard.js"></script>
    <script>  /**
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
 </script>
</body>
</html>