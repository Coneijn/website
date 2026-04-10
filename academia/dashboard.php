
<?php
// --- 1. CONFIGURACIÓN Y CONEXIÓN A LA BASE DE DATOS ---
// Desactivar errores en producción, activar para depurar.
error_reporting(E_ALL);
ini_set('display_errors', 1);
// error_reporting(0); // Comentado para permitir la depuración

// **IMPORTANTE**: Actualiza con tus credenciales
$db_host = "localhost";
$db_user = "alexisa4_root";
$db_pass = 'O3$in@+wWUq3';
$db_name = "alexisa4_academia";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Error de conexión: (" . $conn->connect_errno . ") " . $conn->connect_error);
}

// --- 2. FILTROS DINÁMICOS ---
$education_filter = $_GET['education_level'] ?? 'todos';
$interest_filter = $_GET['physics_interest'] ?? 'todos';

// Construimos la cláusula JOIN y WHERE para los filtros
$filter_join = "";
$filter_where = " WHERE 1=1 ";
if ($education_filter !== 'todos' || $interest_filter !== 'todos') {
    $filter_join = " JOIN PlayerProfiles pp ON p.player_id = pp.player_id ";
    if ($education_filter !== 'todos') {
        $filter_where .= " AND pp.education_level = '" . $conn->real_escape_string($education_filter) . "'";
    }
    if ($interest_filter !== 'todos') {
        $filter_where .= " AND pp.physics_interest = " . intval($interest_filter);
    }
}

// --- 3. PROCESAMIENTO DE DATOS CON FILTROS ---

// A. VISTA GENERAL (KPIs)
$total_players_query = "SELECT COUNT(p.player_id) as count FROM Players p" . $filter_join . $filter_where;
$total_players = $conn->query($total_players_query)->fetch_assoc()['count'] ?? 0;

$total_sessions_query = "SELECT COUNT(gs.session_id) as count FROM GameSessions gs JOIN Players p ON gs.player_id = p.player_id" . $filter_join . $filter_where;
$total_sessions = $conn->query($total_sessions_query)->fetch_assoc()['count'] ?? 0;

// Tasa de finalización (completar el examen)
$players_who_finished_query = "
SELECT COUNT(*) as count FROM (
    SELECT p.player_id
    FROM LevelAttempts la
    JOIN GameSessions gs ON la.session_id = gs.session_id
    JOIN Players p ON gs.player_id = p.player_id
    " . $filter_join . "
    " . $filter_where . " AND la.status = 'completed' AND la.level_index IN (0, 1, 2, 3)
    GROUP BY p.player_id
    HAVING COUNT(DISTINCT la.level_index) = 3
) AS fully_completed_players";
$players_who_finished = $conn->query($players_who_finished_query)->fetch_assoc()['count'] ?? 0;
$completion_rate = ($total_players > 0) ? round(($players_who_finished / $total_players) * 100, 1) : 0;

// B. EMBUDO DE PROGRESIÓN (INCLUYE EXAMEN)
$funnel_query_str = "SELECT la.level_index, COUNT(DISTINCT p.player_id) AS completions FROM LevelAttempts la JOIN GameSessions gs ON la.session_id = gs.session_id JOIN Players p ON gs.player_id = p.player_id " . $filter_join . $filter_where . " AND la.status = 'completed' GROUP BY la.level_index ORDER BY la.level_index ASC";
$funnel_query = $conn->query($funnel_query_str);
$funnelLabels = []; $funnelData = [];
while($row = $funnel_query->fetch_assoc()) {
    $level_name = ($row['level_index'] == 3) ? "Completaron Examen" : "Completaron Nivel " . ($row['level_index'] + 1);
    $funnelLabels[] = $level_name;
    $funnelData[] = $row['completions'];
}

// C. REINTENTOS PROMEDIO
$retries_query_str = "SELECT la.level_index, COUNT(la.attempt_id) / COUNT(DISTINCT p.player_id) AS avg_retries FROM LevelAttempts la JOIN GameSessions gs ON la.session_id = gs.session_id JOIN Players p ON gs.player_id = p.player_id " . $filter_join . $filter_where . " GROUP BY la.level_index ORDER BY la.level_index ASC";
$retries_query = $conn->query($retries_query_str);
$retryLabels = []; $retryData = [];
while($row = $retries_query->fetch_assoc()) {
    $retryLabels[] = "Nivel " . ($row['level_index'] + 1);
    $retryData[] = round($row['avg_retries'], 2);
}

// D. CAUSAS DE FALLO
$fails_query_str = "SELECT la.level_index, la.fail_reason, COUNT(la.attempt_id) AS fail_count FROM LevelAttempts la JOIN GameSessions gs ON la.session_id = gs.session_id JOIN Players p ON gs.player_id = p.player_id " . $filter_join . $filter_where . " AND la.status = 'failed' AND la.fail_reason IS NOT NULL GROUP BY la.level_index, la.fail_reason ORDER BY la.level_index, la.fail_reason";
$fails_query = $conn->query($fails_query_str);
$failLabels = [];
$failData = ['crash' => [], 'lost_in_space' => [], 'out_of_fuel' => []];
$tempFails = [];
while($row = $fails_query->fetch_assoc()) {
    $level = "Nivel " . ($row['level_index'] + 1);
    if (!in_array($level, $failLabels)) $failLabels[] = $level;
    $tempFails[$level][$row['fail_reason']] = $row['fail_count'];
}
foreach ($failLabels as $label) {
    $failData['crash'][] = $tempFails[$label]['crash'] ?? 0;
    $failData['lost_in_space'][] = $tempFails[$label]['lost_in_space'] ?? 0;
    $failData['out_of_fuel'][] = $tempFails[$label]['out_of_fuel'] ?? 0;
}

// E. TABLA DE MÉTRICAS DETALLADAS
$table_query_str = "SELECT la.level_index, AVG(la.time_seconds) as avg_time, AVG(la.fuel_spent) as avg_fuel, (SUM(CASE WHEN la.status = 'completed' THEN 1 ELSE 0 END) / COUNT(la.attempt_id)) * 100 as success_rate FROM LevelAttempts la JOIN GameSessions gs ON la.session_id = gs.session_id JOIN Players p ON gs.player_id = p.player_id " . $filter_join . $filter_where . " GROUP BY la.level_index ORDER BY la.level_index ASC";
$table_query = $conn->query($table_query_str);
$detailed_metrics = [];
while($row = $table_query->fetch_assoc()){
    $detailed_metrics[] = $row;
}

// F. TASA DE ACIERTOS DEL EXAMEN
$exam_query_str = "SELECT ea.question_index, AVG(ea.is_correct) * 100 AS success_rate FROM ExamAnswers ea JOIN Players p ON ea.player_id = p.player_id " . $filter_join . $filter_where . " GROUP BY ea.question_index ORDER BY ea.question_index ASC";
$exam_query = $conn->query($exam_query_str);
$examLabels = []; $examData = [];
while($row = $exam_query->fetch_assoc()) {
    $examLabels[] = "Pregunta " . ($row['question_index'] + 1);
    $examData[] = round($row['success_rate'], 1);
}

// G. GRÁFICO DE CORRELACIÓN
$correlation_query_str = "SELECT la.fuel_spent, ea.is_correct FROM LevelAttempts la JOIN GameSessions gs ON la.session_id = gs.session_id JOIN Players p ON gs.player_id = p.player_id JOIN ExamAnswers ea ON p.player_id = ea.player_id " . $filter_join . $filter_where . " AND la.level_index = 2 AND ea.question_index = 1";
$correlation_query = $conn->query($correlation_query_str);
$correlationData = [];
if ($correlation_query) {
    while($row = $correlation_query->fetch_assoc()){
        $correlationData[] = ['x' => (float)$row['fuel_spent'], 'y' => (int)$row['is_correct']];
    }
}

// Convertir todo a JSON para JavaScript
$funnelLabelsJSON = json_encode($funnelLabels);
$funnelDataJSON = json_encode($funnelData);
$retryLabelsJSON = json_encode($retryLabels);
$retryDataJSON = json_encode($retryData);
$failLabelsJSON = json_encode($failLabels);
$failDataJSON = json_encode($failData);
$examLabelsJSON = json_encode($examLabels);
$examDataJSON = json_encode($examData);
$correlationDataJSON = json_encode($correlationData);

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Telemetría - Mecánica Orbital</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background-color: #0c0c1e; color: #e0e0e0; padding: 20px; }
        h1, h2, h3 { color: #00ffdd; text-align: center; border-bottom: 1px solid #00ffdd; padding-bottom: 10px; margin-top: 40px; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 20px; }
        .kpi-container { display: flex; flex-wrap: wrap; justify-content: space-around; text-align: center; margin-bottom: 40px; gap: 15px; }
        .kpi-box { padding: 20px; background-color: rgba(0, 20, 40, 0.75); border-radius: 10px; border: 1px solid #00ffdd; flex-grow: 1; min-width: 200px; }
        .kpi-value { font-size: 2.5em; font-weight: bold; color: #00ffdd; }
        .kpi-label { font-size: 1em; color: #e0e0e0; }
        .chart-container { padding: 20px; background-color: rgba(0, 20, 40, 0.75); border: 2px solid #00ffdd; border-radius: 10px; box-shadow: 0 0 15px #00ffdd; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #00ffdd; text-align: center; }
        th { background-color: rgba(0, 255, 221, 0.2); }
        .filters { background-color: rgba(0, 20, 40, 0.75); padding: 15px; border-radius: 10px; margin-bottom: 30px; display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; align-items: center; }
        .filters label { font-weight: bold; }
        .filters select, .filters button { background: #001f3f; color: white; border: 1px solid #00ffdd; padding: 8px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Dashboard de Resultados Pedagógicos</h1>

    <!-- FILTROS -->
    <div class="filters">
        <form method="GET">
            <label for="education_level">Nivel Educativo:</label>
            <select name="education_level" id="education_level">
                <option value="todos">Todos</option>
                <option value="primaria" <?php if($education_filter == 'primaria') echo 'selected'; ?>>Primaria</option>
                    <option value="secundaria" <?php if($education_filter == 'secundaria') echo 'selected'; ?>>Secundaria</option>
                <option value="preparatoria" <?php if($education_filter == 'preparatoria') echo 'selected'; ?>>Preparatoria</option>
                <option value="universidad" <?php if($education_filter == 'universidad') echo 'selected'; ?>>Universidad</option>
                <option value="posgrado" <?php if($education_filter == 'posgrado') echo 'selected'; ?>>Posgrado</option>
            </select>

            <label for="physics_interest">Interés en Física:</label>
            <select name="physics_interest" id="physics_interest">
                <option value="todos">Todos</option>
                <option value="1" <?php if($interest_filter == '1') echo 'selected'; ?>>1 (Bajo)</option>
                <option value="2" <?php if($interest_filter == '2') echo 'selected'; ?>>2</option>
                <option value="3" <?php if($interest_filter == '3') echo 'selected'; ?>>3</option>
                <option value="4" <?php if($interest_filter == '4') echo 'selected'; ?>>4</option>
                <option value="5" <?php if($interest_filter == '5') echo 'selected'; ?>>5 (Alto)</option>
            </select>
            <button type="submit">Filtrar</button>
        </form>
    </div>

    <!-- SECCIÓN 1: VISTA GENERAL -->
    <h2>Resumen Ejecutivo</h2>
    <div class="kpi-container">
        <div class="kpi-box"><div class="kpi-value"><?php echo $total_players; ?></div><div class="kpi-label">Jugadores Filtrados</div></div>
        <div class="kpi-box"><div class="kpi-value"><?php echo $total_sessions; ?></div><div class="kpi-label">Sesiones Filtradas</div></div>
        <div class="kpi-box"><div class="kpi-value"><?php echo $completion_rate; ?>%</div><div class="kpi-label">Tasa de Finalización</div></div>
    </div>
    <div class="dashboard-grid">
        <div class="chart-container">
            <h3>Embudo de Progresión de Jugadores</h3>
            <canvas id="funnelChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Reintentos Promedio por Nivel</h3>
            <canvas id="retriesChart"></canvas>
        </div>
    </div>

    <!-- SECCIÓN 2: ANÁLISIS POR NIVEL -->
    <h2>Análisis por Nivel</h2>
    <div class="dashboard-grid">
        <div class="chart-container">
            <h3>Causas de Fallo por Nivel</h3>
            <canvas id="failsChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Métricas Detalladas por Nivel</h3>
            <table>
                <thead>
                    <tr><th>Nivel</th><th>Tiempo Promedio (s)</th><th>Combustible Promedio Usado</th><th>Tasa de Éxito (%)</th></tr>
                </thead>
                <tbody>
                    <?php foreach($detailed_metrics as $metric): ?>
                    <tr>
                        <td><?php echo ($metric['level_index'] == 3) ? "Examen" : "Nivel " . ($metric['level_index'] + 1); ?></td>
                        <td><?php echo round($metric['avg_time'], 2); ?></td>
                        <td><?php echo round($metric['avg_fuel'], 2); ?></td>
                        <td><?php echo round($metric['success_rate'], 1); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- SECCIÓN 3: ANÁLISIS PEDAGÓGICO -->
    <h2>Análisis Pedagógico</h2>
    <div class="dashboard-grid">
         <div class="chart-container">
            <h3>Tasa de Aciertos por Pregunta del Examen</h3>
            <canvas id="examChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Correlación: Habilidad (Combustible Nivel 3) vs. Conocimiento (Pregunta 2)</h3>
            <canvas id="correlationChart"></canvas>
        </div>
    </div>

    <script>
        const chartTextColor = '#e0e0e0';

        // GRÁFICO 1: EMBUDO DE PROGRESIÓN
        new Chart(document.getElementById('funnelChart').getContext('2d'), {
            type: 'bar',
            data: { labels: <?php echo $funnelLabelsJSON; ?>, datasets: [{ label: 'Jugadores Únicos que Completaron', data: <?php echo $funnelDataJSON; ?>, backgroundColor: 'rgba(0, 255, 221, 0.5)' }] },
            options: { scales: { y: { beginAtZero: true, ticks: { color: chartTextColor, stepSize: 1 } }, x: { ticks: { color: chartTextColor } } }, plugins: { legend: { labels: { color: chartTextColor } } } }
        });

        // GRÁFICO 2: REINTENTOS PROMEDIO
        new Chart(document.getElementById('retriesChart').getContext('2d'), {
            type: 'bar',
            data: { labels: <?php echo $retryLabelsJSON; ?>, datasets: [{ label: 'Reintentos Promedio', data: <?php echo $retryDataJSON; ?>, backgroundColor: 'rgba(255, 153, 0, 0.5)' }] },
            options: { scales: { y: { beginAtZero: true, ticks: { color: chartTextColor } }, x: { ticks: { color: chartTextColor } } }, plugins: { legend: { labels: { color: chartTextColor } } } }
        });

        // GRÁFICO 3: CAUSAS DE FALLO (APILADO)
        new Chart(document.getElementById('failsChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?php echo $failLabelsJSON; ?>,
                datasets: [
                    { label: 'Choque (Crash)', data: <?php echo json_encode($failData['crash']); ?>, backgroundColor: 'rgba(255, 68, 68, 0.7)' },
                    { label: 'Perdido en el Espacio', data: <?php echo json_encode($failData['lost_in_space']); ?>, backgroundColor: 'rgba(51, 51, 204, 0.7)' },
                    { label: 'Sin Combustible', data: <?php echo json_encode($failData['out_of_fuel']); ?>, backgroundColor: 'rgba(255, 200, 0, 0.7)' }
                ]
            },
            options: { responsive: true, scales: { x: { stacked: true, ticks: { color: chartTextColor } }, y: { stacked: true, beginAtZero: true, ticks: { color: chartTextColor, stepSize: 1 } } }, plugins: { legend: { labels: { color: chartTextColor } } } }
        });

        // GRÁFICO 4: TASA DE ACIERTOS DEL EXAMEN
        new Chart(document.getElementById('examChart').getContext('2d'), {
            type: 'bar',
            data: { labels: <?php echo $examLabelsJSON; ?>, datasets: [{ label: '% de Aciertos', data: <?php echo $examDataJSON; ?>, backgroundColor: 'rgba(0, 255, 100, 0.5)' }] },
            options: { indexAxis: 'y', scales: { x: { max: 100, beginAtZero: true, ticks: { color: chartTextColor } }, y: { ticks: { color: chartTextColor } } }, plugins: { legend: { labels: { color: chartTextColor } } } }
        });

        // GRÁFICO 5: CORRELACIÓN (SCATTER PLOT)
        new Chart(document.getElementById('correlationChart').getContext('2d'), {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Jugador',
                    data: <?php echo $correlationDataJSON; ?>,
                    backgroundColor: 'rgba(255, 153, 0, 0.7)'
                }]
            },
            options: {
                scales: {
                    x: { type: 'linear', position: 'bottom', title: { display: true, text: 'Combustible Usado en Nivel 3', color: chartTextColor }, ticks: { color: chartTextColor } },
                    y: { title: { display: true, text: 'Respuesta Correcta (0=No, 1=Sí)', color: chartTextColor }, ticks: { color: chartTextColor, stepSize: 1, min: -0.1, max: 1.1 } }
                },
                plugins: { legend: { labels: { color: chartTextColor } } }
            }
        });
    </script>
</body>
</html>

