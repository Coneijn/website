<?php
// Still need session for admin dashboard, but not for user identification here
include '../config/db_connect.php';
header('Content-Type: application/json');

// *** CRITICAL CHANGE: Get current user ID from GET parameter ***
$current_user_id = $_GET['userId'] ?? 0;

if (empty($current_user_id)) {
    http_response_code(400);
    echo json_encode(['error' => 'User ID is required.']);
    exit();
}

$response = [
    'currentUser' => null,
    'teamStatus' => []
];

// Query to get the last action for every user
$query = "
    SELECT u.id, u.name,
           (SELECT tl.action FROM time_logs tl WHERE tl.user_id = u.id ORDER BY tl.log_time DESC LIMIT 1) as last_action,
           (SELECT tl.log_time FROM time_logs tl WHERE tl.user_id = u.id AND tl.action = 'punch_in' ORDER BY tl.log_time DESC LIMIT 1) as session_start_time
    FROM users u
    ORDER BY u.name ASC
";

$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $status = 'logged_out';
        $action = $row['last_action'];

        if ($action === 'punch_in' || $action === 'break_end') {
            $status = 'working';
        } elseif ($action === 'break_start') {
            $status = 'on_break';
        }
        
        $user_data = [
            'id' => $row['id'],
            'name' => $row['name'],
            'status' => $status
        ];

        // If this is the currently selected user, add extra details
        if ($row['id'] == $current_user_id) {
            $user_data['sessionStartTime'] = ($status !== 'logged_out') ? $row['session_start_time'] : null;
            $response['currentUser'] = $user_data;
        }

        $response['teamStatus'][] = $user_data;
    }
}

mysqli_close($conn);
echo json_encode($response);
?>

