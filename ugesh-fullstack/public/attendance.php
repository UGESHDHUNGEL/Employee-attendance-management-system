<?php
/**
 * Attendance Controller
 * Handles Check-In and Check-Out state machine via POST.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

init_session();
require_login();

// Only POST is allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

require_valid_csrf();

$pdo    = get_database_connection();
$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$today  = date('Y-m-d');
$now    = date('Y-m-d H:i:s');

// ── Check-In ──
if ($action === 'check_in') {
    // Verify no existing check-in for today (state machine guard)
    $stmt = $pdo->prepare('SELECT id, check_in FROM attendance WHERE user_id = :uid AND date = :today LIMIT 1');
    $stmt->execute([':uid' => $userId, ':today' => $today]);
    $existing = $stmt->fetch();

    if ($existing) {
        set_flash('warning', 'You have already checked in today.');
        redirect('dashboard.php');
    }

    // Determine status based on check-in time
    $currentHour = (int) date('G');
    $currentMinute = (int) date('i');
    $status = 'present';

    // Consider late if check-in after 8:00 AM
    if ($currentHour > 8 || ($currentHour === 8 && $currentMinute > 0)) {
        $status = 'late';
    }

    // Insert attendance record with check-in
    $stmt = $pdo->prepare('
        INSERT INTO attendance (user_id, date, check_in, status)
        VALUES (:uid, :date, :check_in, :status)
    ');
    $stmt->execute([
        ':uid'      => $userId,
        ':date'     => $today,
        ':check_in' => $now,
        ':status'   => $status,
    ]);

    $timeStr = date('h:i A');
    set_flash('success', "Checked in successfully at {$timeStr}!");
    redirect('dashboard.php');
}

// ── Check-Out ──
if ($action === 'check_out') {
    // Verify there's an open check-in record (state machine guard)
    $stmt = $pdo->prepare('SELECT id, check_in FROM attendance WHERE user_id = :uid AND date = :today AND check_in IS NOT NULL AND check_out IS NULL LIMIT 1');
    $stmt->execute([':uid' => $userId, ':today' => $today]);
    $record = $stmt->fetch();

    if (!$record) {
        set_flash('warning', 'No active check-in found for today.');
        redirect('dashboard.php');
    }

    // Calculate work hours
    $checkInTime  = new DateTime($record['check_in']);
    $checkOutTime = new DateTime($now);
    $interval     = $checkInTime->diff($checkOutTime);
    $workHours    = round($interval->h + ($interval->i / 60), 2);

    // Determine if half-day based on check-out time (before 3:00 PM) or less than 4 hours worked
    $status = 'present';
    $currentHour = (int) date('G');
    
    if ($currentHour < 15 || $workHours < 3.5) {
        $status = 'half-day';
    }

    // Check if was marked late at check-in, preserve that status
    $stmt = $pdo->prepare('SELECT status FROM attendance WHERE id = :id');
    $stmt->execute([':id' => $record['id']]);
    $currentRecord = $stmt->fetch();
    if ($currentRecord['status'] === 'late') {
        $status = 'late';
    }

    // Update with check-out time and work hours
    $stmt = $pdo->prepare('
        UPDATE attendance
        SET check_out = :check_out, work_hours = :work_hours, status = :status
        WHERE id = :id
    ');
    $stmt->execute([
        ':check_out'  => $now,
        ':work_hours' => $workHours,
        ':status'     => $status,
        ':id'         => $record['id'],
    ]);

    $timeStr = date('h:i A');
    set_flash('success', "Checked out successfully at {$timeStr}. Total: {$workHours} hours.");
    redirect('dashboard.php');
}

// Invalid action
set_flash('error', 'Invalid attendance action.');
redirect('dashboard.php');
