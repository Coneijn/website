<?php
// No longer need session_start() for this logic
include '../config/db_connect.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';
// *** CRITICAL CHANGE: Get userId from the request body ***
$user_id = $data['userId'] ?? null;

if (empty($user_id)) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'User ID is missing.']);
    exit();
}

$response = ['success' => false, 'message' => 'Unrecognized action.'];

// Get the last action for the user to validate the new action
$stmt_last = mysqli_prepare($conn, "SELECT action FROM time_logs WHERE user_id = ? ORDER BY log_time DESC LIMIT 1");
mysqli_stmt_bind_param($stmt_last, "i", $user_id);
mysqli_stmt_execute($stmt_last);
$result_last = mysqli_stmt_get_result($stmt_last);
$last_row = mysqli_fetch_assoc($result_last);
$last_action = $last_row['action'] ?? null;
mysqli_stmt_close($stmt_last);

// Business logic to validate the action sequence
$is_action_valid = false;
switch ($action) {
    case 'punch_in':
        if ($last_action === null || $last_action === 'punch_out') $is_action_valid = true;
        break;
    case 'punch_out':
        if ($last_action === 'punch_in' || $last_action === 'break_end') $is_action_valid = true;
        break;
    case 'break_start':
        if ($last_action === 'punch_in' || $last_action === 'break_end') $is_action_valid = true;
        break;
    case 'break_end':
        if ($last_action === 'break_start') $is_action_valid = true;
        break;
}

if ($is_action_valid) {
    $stmt_insert = mysqli_prepare($conn, "INSERT INTO time_logs (user_id, action, log_time) VALUES (?, ?, NOW())");
    mysqli_stmt_bind_param($stmt_insert, "is", $user_id, $action);
    if (mysqli_stmt_execute($stmt_insert)) {
        $response = ['success' => true];
    } else {
        $response['message'] = 'Database error.';
    }
    mysqli_stmt_close($stmt_insert);
} else {
    $response['message'] = 'You cannot perform this action right now.';
}

mysqli_close($conn);
echo json_encode($response);

