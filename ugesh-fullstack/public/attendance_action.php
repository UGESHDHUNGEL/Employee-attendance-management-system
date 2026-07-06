<?php
/**
 * Admin Attendance Override Controller
 * Handles manual attendance marking by Admins.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

init_session();
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('calendar.php');
}

require_valid_csrf();

$pdo = get_database_connection();

$userId = (int)($_POST['employee_id'] ?? 0);
$date = trim($_POST['date'] ?? '');
$status = trim($_POST['status'] ?? '');
$notes = trim($_POST['notes'] ?? '');

// Validation
$validStatuses = ['present', 'absent', 'half-day', 'late'];
if (!$userId || empty($date) || !in_array($status, $validStatuses, true)) {
    set_flash('error', 'Invalid input data. Please check your form and try again.');
    redirect('calendar.php');
}

// Check if user exists
$stmt = $pdo->prepare('SELECT id, full_name FROM users WHERE id = :uid');
$stmt->execute([':uid' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    set_flash('error', 'Employee not found.');
    redirect('calendar.php');
}

// Check if attendance record already exists for this date
$stmt = $pdo->prepare('SELECT id FROM attendance WHERE user_id = :uid AND date = :date LIMIT 1');
$stmt->execute([':uid' => $userId, ':date' => $date]);
$existing = $stmt->fetch();

if ($existing) {
    // Update existing
    $stmt = $pdo->prepare('
        UPDATE attendance 
        SET status = :status, notes = :notes 
        WHERE id = :id
    ');
    $stmt->execute([
        ':status' => $status,
        ':notes'  => $notes,
        ':id'     => $existing['id']
    ]);
} else {
    // Insert new
    $stmt = $pdo->prepare('
        INSERT INTO attendance (user_id, date, status, notes)
        VALUES (:uid, :date, :status, :notes)
    ');
    $stmt->execute([
        ':uid'    => $userId,
        ':date'   => $date,
        ':status' => $status,
        ':notes'  => $notes
    ]);
}

set_flash('success', "Attendance for {$user['full_name']} on {$date} has been marked as " . ucfirst($status) . ".");
redirect('calendar.php');
