<?php
/**
 * Calendar AJAX API Endpoint
 * Returns attendance data for a given month/year as JSON.
 * Called by the calendar.twig JS Fetch API.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/security.php';

init_session();

// Auth check — return 401 JSON if not logged in
if (empty($_SESSION['user_id']) || empty($_SESSION['is_logged_in'])) {
    json_response(['error' => 'Unauthorized'], 401);
}

$pdo    = get_database_connection();
$userId = $_SESSION['user_id'];
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';

// Parse parameters
$month = (int) ($_GET['month'] ?? date('n'));
$year  = (int) ($_GET['year'] ?? date('Y'));
$employeeId = $_GET['employee_id'] ?? '';

// Validate
if ($month < 1 || $month > 12) $month = (int) date('n');
if ($year < 2020 || $year > 2030) $year = (int) date('Y');

// Calculate calendar metadata
$firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth     = (int) date('t', $firstDayOfMonth);
$firstDayOfWeek  = (int) date('w', $firstDayOfMonth); // 0=Sunday

$startDate = sprintf('%04d-%02d-01', $year, $month);
$endDate   = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);

// Determine which user's data to fetch
$targetUserId = $userId;
if ($isAdmin && !empty($employeeId)) {
    $targetUserId = (int) $employeeId;
}

// Build query
if ($isAdmin && empty($employeeId)) {
    // Admin viewing all employees — aggregate by date
    $stmt = $pdo->prepare('
        SELECT a.*, u.full_name as employee_name
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        WHERE a.date BETWEEN :start AND :end
        ORDER BY a.date ASC, u.full_name ASC
    ');
    $stmt->execute([':start' => $startDate, ':end' => $endDate]);
} else {
    // Specific user's attendance
    $stmt = $pdo->prepare('
        SELECT a.*, u.full_name as employee_name
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        WHERE a.user_id = :uid AND a.date BETWEEN :start AND :end
        ORDER BY a.date ASC
    ');
    $stmt->execute([
        ':uid'   => $targetUserId,
        ':start' => $startDate,
        ':end'   => $endDate,
    ]);
}

$rawRecords = $stmt->fetchAll();

// Format records indexed by date (for calendar grid) and list (for table)
$records = [];
$all_records = [];

// Compute statistics
$stats = [
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'half_day' => 0
];

foreach ($rawRecords as $row) {
    $dateKey = $row['date'];

    $record = [
        'date'            => $row['date'],
        'date_formatted'  => date('M d, Y', strtotime($row['date'])),
        'status'          => $row['status'],
        'check_in'        => $row['check_in'],
        'check_out'       => $row['check_out'],
        'check_in_short'  => $row['check_in'] ? date('h:i A', strtotime($row['check_in'])) : null,
        'check_out_short' => $row['check_out'] ? date('h:i A', strtotime($row['check_out'])) : null,
        'work_hours'      => $row['work_hours'],
        'employee_name'   => $row['employee_name'],
    ];

    $all_records[] = $record;

    // Update stats
    if ($row['status'] === 'present') $stats['present']++;
    elseif ($row['status'] === 'absent') $stats['absent']++;
    elseif ($row['status'] === 'late') $stats['late']++;
    elseif ($row['status'] === 'half-day') $stats['half_day']++;

    // If admin is viewing all, group by date (show first record per date or aggregate)
    if ($isAdmin && empty($employeeId)) {
        // For the "all employees" view, use date as key and store the first record for the calendar grid
        if (!isset($records[$dateKey])) {
            $records[$dateKey] = $record;
        }
    } else {
        $records[$dateKey] = $record;
    }
}

// Also fetch approved leaves for the period
$leaveQuery = '
    SELECT l.start_date, l.end_date, l.leave_type, l.status as leave_status
    FROM leaves l
    WHERE l.status = :approved
    AND ((l.start_date BETWEEN :start AND :end) OR (l.end_date BETWEEN :start2 AND :end2) OR (l.start_date <= :start3 AND l.end_date >= :end3))
';
$leaveParams = [
    ':approved' => 'approved',
    ':start'    => $startDate,
    ':end'      => $endDate,
    ':start2'   => $startDate,
    ':end2'     => $endDate,
    ':start3'   => $startDate,
    ':end3'     => $endDate,
];

if (!$isAdmin || !empty($employeeId)) {
    $leaveQuery .= ' AND l.user_id = :uid';
    $leaveParams[':uid'] = $targetUserId;
}

$stmt = $pdo->prepare($leaveQuery);
$stmt->execute($leaveParams);
$leaves = $stmt->fetchAll();

// Mark leave days in records (as null to indicate "on leave")
foreach ($leaves as $leave) {
    $start = new DateTime($leave['start_date']);
    $end   = new DateTime($leave['end_date']);
    $end->modify('+1 day');

    $period = new DatePeriod($start, new DateInterval('P1D'), $end);
    foreach ($period as $date) {
        $dateStr = $date->format('Y-m-d');
        if ($dateStr >= $startDate && $dateStr <= $endDate && !isset($records[$dateStr])) {
            $records[$dateStr] = null; // null = leave day marker
        }
    }
}

json_response([
    'month'            => $month,
    'year'             => $year,
    'days_in_month'    => $daysInMonth,
    'first_day_of_week'=> $firstDayOfWeek,
    'records'          => $records,
    'all_records'      => $all_records,
    'stats'            => $stats
]);
