<?php
session_start();
include '../config/db_connect.php';
header('Content-Type: application/json');

// --- NUEVO: Detectar si es una solicitud de reporte histórico ---
if (isset($_GET['start_date']) && isset($_GET['end_date'])) {
    
    $start_date = $_GET['start_date'] . ' 00:00:00';
    $end_date = $_GET['end_date'] . ' 23:59:59';
    
    $response = ['historicalData' => []];

    // Consulta más robusta para calcular horas trabajadas por día para cada usuario
    $query_historical = "
        SELECT
            u.name,
            DATE(tl.log_time) AS work_date,
            MIN(CASE WHEN tl.action = 'punch_in' THEN tl.log_time END) AS first_punch_in,
            MAX(CASE WHEN tl.action = 'punch_out' THEN tl.log_time END) AS last_punch_out,
            SUM(CASE WHEN punches.punch_out_time IS NOT NULL THEN TIMESTAMPDIFF(SECOND, punches.punch_in_time, punches.punch_out_time) ELSE 0 END) / 3600 AS total_hours
        FROM
            users u
        JOIN time_logs tl ON u.id = tl.user_id
        LEFT JOIN (
            SELECT
                user_id,
                log_time AS punch_in_time,
                (SELECT MIN(log_time) FROM time_logs WHERE user_id = tl_inner.user_id AND action = 'punch_out' AND log_time > tl_inner.log_time) AS punch_out_time
            FROM
                time_logs tl_inner
            WHERE action = 'punch_in'
        ) AS punches ON tl.user_id = punches.user_id AND tl.log_time = punches.punch_in_time
        WHERE
            tl.log_time BETWEEN ? AND ?
        GROUP BY
            u.id, u.name, work_date
        HAVING total_hours > 0
        ORDER BY
            work_date, u.name;
    ";

    $stmt = mysqli_prepare($conn, $query_historical);
    mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $response['historicalData'][] = [
                'name' => $row['name'],
                'date' => $row['work_date'],
                'punch_in' => $row['first_punch_in'] ? date('H:i:s', strtotime($row['first_punch_in'])) : 'N/A',
                'punch_out' => $row['last_punch_out'] ? date('H:i:s', strtotime($row['last_punch_out'])) : 'N/A',
                'total_hours' => round($row['total_hours'], 2)
            ];
        }
    }
    mysqli_stmt_close($stmt);

} else {
    // --- Lógica original para datos en tiempo real ---
    $response = [
        'statusCounts' => ['working' => 0, 'on_break' => 0, 'logged_out' => 0],
        'weeklyHours' => []
    ];

    // 1. Contar estados actuales
    $total_users_query = "SELECT COUNT(*) as total FROM users";
    $total_users_result = mysqli_query($conn, $total_users_query);
    $total_users = mysqli_fetch_assoc($total_users_result)['total'];

    $query_statuses = "SELECT (SELECT action FROM time_logs WHERE user_id = u.id ORDER BY log_time DESC LIMIT 1) AS last_action FROM users u";
    $result_statuses = mysqli_query($conn, $query_statuses);

    $active_users = 0;
    if ($result_statuses) {
        while ($row = mysqli_fetch_assoc($result_statuses)) {
            $action = $row['last_action'];
            if ($action === 'punch_in' || $action === 'break_end') {
                $response['statusCounts']['working']++;
                $active_users++;
            } elseif ($action === 'break_start') {
                $response['statusCounts']['on_break']++;
                $active_users++;
            }
        }
    }
    $response['statusCounts']['logged_out'] = $total_users - $active_users;

    // 2. Calcular horas trabajadas en la semana actual
    $start_of_week = date('Y-m-d H:i:s', strtotime('monday this week'));
    $end_of_week = date('Y-m-d H:i:s', strtotime('sunday this week 23:59:59'));

    $query_hours = "
        SELECT u.name, SUM(TIMESTAMPDIFF(SECOND, punch_in_time, punch_out_time)) / 3600 AS total_hours
        FROM users u
        LEFT JOIN (
            SELECT user_id, log_time AS punch_in_time,
                   (SELECT log_time FROM time_logs WHERE user_id = tl.user_id AND action = 'punch_out' AND log_time > tl.log_time ORDER BY log_time ASC LIMIT 1) AS punch_out_time
            FROM time_logs tl
            WHERE action = 'punch_in' AND log_time BETWEEN ? AND ?
        ) AS punches ON u.id = punches.user_id
        GROUP BY u.id, u.name
        HAVING total_hours IS NOT NULL
        ORDER BY total_hours DESC";

    $stmt = mysqli_prepare($conn, $query_hours);
    mysqli_stmt_bind_param($stmt, "ss", $start_of_week, $end_of_week);
    mysqli_stmt_execute($stmt);
    $result_hours = mysqli_stmt_get_result($stmt);

    if ($result_hours) {
        while ($row = mysqli_fetch_assoc($result_hours)) {
            $row['total_hours'] = round($row['total_hours'], 2);
            $response['weeklyHours'][] = $row;
        }
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
echo json_encode($response);
?>