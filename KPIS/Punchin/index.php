<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punch Clock</title>
    <!-- Ensure Inter font is available -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/app.js" defer></script>
</head>
<body>
    <div id="app">
        <!-- Login Container (Always present, JS will hide/show) -->
        <div id="login-container">
            <form id="login-form">
                <h2>Welcome</h2>
                <select id="user-select" required>
                    <option value="" disabled selected>Loading users...</option>
                </select>
                <button type="submit">Confirm and Start</button>
            </form>
        </div>

        <!-- Main App Container (Always present, but hidden by default) -->
        <div id="main-container" style="display: none;">
            <header>
                <h1>Punch Clock</h1>
                <div class="user-info">
                    <span id="user-name-display"></span>
                    <button id="logout-btn">Change User</button>
                </div>
            </header>
            
            <div class="tabs">
                <button class="tab-link active" data-tab="my-status">My Timeclock</button>
                <button class="tab-link" data-tab="team-status">Team Status</button>
            </div>

            <!-- My Timeclock Tab -->
            <div id="my-status" class="tab-content active">
                <div class="status-display">
                    <p>Your current status: <span id="current-status-text" class="status-badge">--</span></p>
                    <p id="session-timer"></p> <!-- Modified: Removed default 00:00:00 -->
                </div>
                <div class="action-buttons">
                    <button id="punch-in-btn">Punch In</button>
                    <button id="break-start-btn">Start Break</button>
                    <button id="break-end-btn">End Break</button>
                    <button id="punch-out-btn">Punch Out</button>
                </div>
                 <p id="action-error" class="error-message"></p>
            </div>

            <!-- Team Status Tab -->
            <div id="team-status" class="tab-content">
                <input type="text" id="team-search" placeholder="Search by name...">
                <div id="team-status-list">
                    <p class="loader">Loading team status...</p>
                </div>
            </div>
        </div>
    </div>
</body>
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
 
</script>
</html>

