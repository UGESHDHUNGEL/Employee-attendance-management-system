<?php
/**
 * Calendar Page Controller
 * Renders the calendar view. Data is loaded via AJAX from calendar_ajax.php.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();
require_login();

$pdo  = get_database_connection();
$user = get_app_user($pdo);
$isAdmin = $user['role'] === 'admin';

$currentMonth = (int) ($_GET['month'] ?? date('n'));
$currentYear  = (int) ($_GET['year'] ?? date('Y'));
$selectedEmployee = $_GET['employee_id'] ?? '';

// Clamp values
if ($currentMonth < 1 || $currentMonth > 12) $currentMonth = (int) date('n');
if ($currentYear < 2020 || $currentYear > 2030) $currentYear = (int) date('Y');

$monthName = date('F', mktime(0, 0, 0, $currentMonth, 1, $currentYear));
$yearRange = range(date('Y') - 3, date('Y') + 1);

// Employee list for admin filter
$employees = [];
if ($isAdmin) {
    $stmt = $pdo->prepare('SELECT id, full_name, employee_id FROM users WHERE is_active = 1 ORDER BY full_name');
    $stmt->execute();
    $employees = $stmt->fetchAll();
}

$page_title = 'Attendance Calendar';
$current_page = 'calendar';
$current_user = $user;
$is_admin = $isAdmin;
$head = '<link rel="stylesheet" href="assets/css/calendar.css">';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../templates/calendar.php';
require __DIR__ . '/../includes/footer.php';
