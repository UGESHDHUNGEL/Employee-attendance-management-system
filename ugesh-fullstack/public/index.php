<?php
/**
 * Employee Management Controller (Admin Only)
 * Handles CRUD operations for employee accounts.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();
require_admin();

$pdo  = get_database_connection();
$user = get_app_user($pdo);
$isAdmin = true;



// ── GET: List employees with filters ──
$filterSearch     = trim($_GET['search'] ?? '');
$filterDepartment = trim($_GET['department'] ?? '');
$filterStatus     = $_GET['status'] ?? '';

$query  = 'SELECT * FROM users WHERE 1=1';
$params = [];

if (!empty($filterSearch)) {
    $query .= ' AND (full_name LIKE :search OR email LIKE :search2 OR employee_id LIKE :search3)';
    $params[':search']  = '%' . $filterSearch . '%';
    $params[':search2'] = '%' . $filterSearch . '%';
    $params[':search3'] = '%' . $filterSearch . '%';
}

if (!empty($filterDepartment)) {
    $query .= ' AND department = :dept';
    $params[':dept'] = $filterDepartment;
}

if ($filterStatus !== '') {
    $query .= ' AND is_active = :active';
    $params[':active'] = (int) $filterStatus;
}

$query .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$employees = $stmt->fetchAll();

// Get unique departments for filter dropdown
$stmt = $pdo->prepare('SELECT DISTINCT department FROM users WHERE department IS NOT NULL AND department != "" ORDER BY department');
$stmt->execute();
$departments = array_column($stmt->fetchAll(), 'department');

$csrf_token = generate_csrf_token();
$page_title = 'Employee Management';
$current_page = 'employees';
$current_user = $user;
$is_admin = $isAdmin;
$head = '<link rel="stylesheet" href="assets/css/employees.css">';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../templates/employees.php';
require __DIR__ . '/../includes/footer.php';
