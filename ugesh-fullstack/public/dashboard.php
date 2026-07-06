<?php
/**
 * Dashboard Controller
 * Main entry point after login. Shows attendance summary, stats, and recent activity.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();
require_login();

$pdo  = get_database_connection();
$user = get_app_user($pdo);
$userId = $user['id'];
$isAdmin = $user['role'] === 'admin';

// ── Determine greeting based on time ──
$hour = (int) date('G');
if ($hour < 12) {
    $greeting = 'morning';
} elseif ($hour < 17) {
    $greeting = 'afternoon';
} else {
    $greeting = 'evening';
}

// ── Today's attendance status for current user ──
$today = date('Y-m-d');

$stmt = $pdo->prepare('SELECT id, check_in, check_out, status, work_hours FROM attendance WHERE user_id = :uid AND date = :today LIMIT 1');
$stmt->execute([':uid' => $userId, ':today' => $today]);
$todayAttendance = $stmt->fetch();

$attendanceStatus = 'not_checked_in';
$checkInTime = null;
$workHours = null;

if ($todayAttendance) {
    if ($todayAttendance['check_in'] && !$todayAttendance['check_out']) {
        $attendanceStatus = 'checked_in';
        $checkInTime = date('h:i A', strtotime($todayAttendance['check_in']));
    } elseif ($todayAttendance['check_in'] && $todayAttendance['check_out']) {
        $attendanceStatus = 'checked_out';
        $workHours = $todayAttendance['work_hours'];
    }
}

// ── Build stats cards ──
$stats = [];

if ($isAdmin) {
    // Total active employees
    $stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM users WHERE is_active = 1 AND role = :role');
    $stmt->execute([':role' => 'employee']);
    $totalEmployees = $stmt->fetch()['cnt'];

    // Present today
    $stmt = $pdo->prepare('SELECT COUNT(DISTINCT user_id) as cnt FROM attendance WHERE date = :today AND check_in IS NOT NULL');
    $stmt->execute([':today' => $today]);
    $presentToday = $stmt->fetch()['cnt'];

    // Pending leave requests
    $stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM leaves WHERE status = :status');
    $stmt->execute([':status' => 'pending']);
    $pendingLeaves = $stmt->fetch()['cnt'];

    // Late arrivals today
    $stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM attendance WHERE date = :today AND status = :status');
    $stmt->execute([':today' => $today, ':status' => 'late']);
    $lateToday = $stmt->fetch()['cnt'];

    $stats = [
        [
            'label'    => 'Total Employees',
            'value'    => $totalEmployees,
            'bg_class' => 'bg-royal-50 text-royal-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
        ],
        [
            'label'    => 'Present Today',
            'value'    => $presentToday,
            'subtitle' => 'out of ' . $totalEmployees,
            'bg_class' => 'bg-emerald-50 text-emerald-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        ],
        [
            'label'    => 'Pending Leaves',
            'value'    => $pendingLeaves,
            'bg_class' => 'bg-amber-50 text-amber-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        ],
        [
            'label'    => 'Late Today',
            'value'    => $lateToday,
            'bg_class' => 'bg-red-50 text-red-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.268 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>',
        ],
    ];
} else {
    // Employee stats
    // Total days present this month
    $monthStart = date('Y-m-01');
    $monthEnd   = date('Y-m-t');

    $stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM attendance WHERE user_id = :uid AND date BETWEEN :start AND :end AND check_in IS NOT NULL');
    $stmt->execute([':uid' => $userId, ':start' => $monthStart, ':end' => $monthEnd]);
    $daysPresent = $stmt->fetch()['cnt'];

    // Average work hours this month
    $stmt = $pdo->prepare('SELECT AVG(work_hours) as avg_hours FROM attendance WHERE user_id = :uid AND date BETWEEN :start AND :end AND work_hours IS NOT NULL');
    $stmt->execute([':uid' => $userId, ':start' => $monthStart, ':end' => $monthEnd]);
    $avgHours = round($stmt->fetch()['avg_hours'] ?? 0, 1);

    // Leaves used this year
    $yearStart = date('Y-01-01');
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(total_days), 0) as total FROM leaves WHERE user_id = :uid AND status = :status AND start_date >= :year_start');
    $stmt->execute([':uid' => $userId, ':status' => 'approved', ':year_start' => $yearStart]);
    $leavesUsed = $stmt->fetch()['total'];

    // Pending leave requests
    $stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM leaves WHERE user_id = :uid AND status = :status');
    $stmt->execute([':uid' => $userId, ':status' => 'pending']);
    $pendingLeaves = $stmt->fetch()['cnt'];

    $stats = [
        [
            'label'    => 'Days Present',
            'value'    => $daysPresent,
            'subtitle' => 'this month',
            'bg_class' => 'bg-emerald-50 text-emerald-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        ],
        [
            'label'    => 'Avg. Work Hours',
            'value'    => $avgHours . 'h',
            'subtitle' => 'this month',
            'bg_class' => 'bg-blue-50 text-blue-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        ],
        [
            'label'    => 'Leaves Used',
            'value'    => $leavesUsed,
            'subtitle' => 'this year',
            'bg_class' => 'bg-violet-50 text-violet-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
        ],
        [
            'label'    => 'Pending Requests',
            'value'    => $pendingLeaves,
            'bg_class' => 'bg-amber-50 text-amber-600',
            'icon'     => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
        ],
    ];
}

// ── Recent / Today's attendance records ──
if ($isAdmin) {
    // Today's attendance list for all employees
    $stmt = $pdo->prepare('
        SELECT u.id as user_id, u.full_name, u.employee_id, u.department,
               a.status, a.check_in, a.check_out, a.work_hours, a.date
        FROM users u
        LEFT JOIN attendance a ON u.id = a.user_id AND a.date = :today
        WHERE u.is_active = 1 AND u.role = "employee"
        ORDER BY u.full_name ASC
    ');
    $stmt->execute([':today' => $today]);
    $todayAttendanceList = $stmt->fetchAll();
    $recentAttendance = []; // Not used for admins
} else {
    // Recent attendance history for current employee
    $stmt = $pdo->prepare('
        SELECT a.*, u.full_name
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        WHERE a.user_id = :uid
        ORDER BY a.date DESC
        LIMIT 10
    ');
    $stmt->execute([':uid' => $userId]);
    $recentAttendance = $stmt->fetchAll();
    $todayAttendanceList = [];
}

// ── Recent / Pending leaves ──
if ($isAdmin) {
    $stmt = $pdo->prepare('
        SELECT l.*, u.full_name
        FROM leaves l
        JOIN users u ON l.user_id = u.id
        WHERE l.status = :status
        ORDER BY l.created_at DESC
        LIMIT 5
    ');
    $stmt->execute([':status' => 'pending']);
} else {
    $stmt = $pdo->prepare('
        SELECT l.*, u.full_name
        FROM leaves l
        JOIN users u ON l.user_id = u.id
        WHERE l.user_id = :uid
        ORDER BY l.created_at DESC
        LIMIT 5
    ');
    $stmt->execute([':uid' => $userId]);
}
$recentLeaves = $stmt->fetchAll();

// ── Render Dashboard ──
$csrf_token = generate_csrf_token();
$page_title = 'Dashboard';
$current_page = 'dashboard';
$current_user = $user;
$is_admin = $isAdmin;
$head = '<link rel="stylesheet" href="assets/css/dashboard.css">';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../templates/dashboard.php';
require __DIR__ . '/../includes/footer.php';
