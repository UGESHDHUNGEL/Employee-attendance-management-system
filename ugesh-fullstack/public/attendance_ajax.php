<?php
/**
 * Attendance AJAX API Endpoint
 * Returns current attendance status for the logged-in user.
 * Used for live polling on the dashboard.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/security.php';

init_session();

// Auth check
if (empty($_SESSION['user_id']) || empty($_SESSION['is_logged_in'])) {
    json_response(['error' => 'Unauthorized'], 401);
}

$pdo    = get_database_connection();
$userId = $_SESSION['user_id'];
$today  = date('Y-m-d');

// Get today's attendance record
$stmt = $pdo->prepare('
    SELECT id, check_in, check_out, status, work_hours
    FROM attendance
    WHERE user_id = :uid AND date = :today
    LIMIT 1
');
$stmt->execute([':uid' => $userId, ':today' => $today]);
$record = $stmt->fetch();

$status = 'not_checked_in';
$checkIn = null;
$checkOut = null;
$workHours = null;

if ($record) {
    if ($record['check_in'] && !$record['check_out']) {
        $status = 'checked_in';
        $checkIn = date('h:i A', strtotime($record['check_in']));

        // Calculate running work hours
        $start = new DateTime($record['check_in']);
        $now   = new DateTime();
        $diff  = $start->diff($now);
        $workHours = round($diff->h + ($diff->i / 60), 2);
    } elseif ($record['check_in'] && $record['check_out']) {
        $status = 'checked_out';
        $checkIn = date('h:i A', strtotime($record['check_in']));
        $checkOut = date('h:i A', strtotime($record['check_out']));
        $workHours = $record['work_hours'];
    }
}

json_response([
    'status'     => $status,
    'check_in'   => $checkIn,
    'check_out'  => $checkOut,
    'work_hours' => $workHours,
    'server_time'=> date('h:i:s A'),
]);
