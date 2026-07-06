<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $pdo = get_database_connection();

    $empId = (int) ($_POST['employee_id'] ?? 0);

    if ($empId <= 0 || $empId === (int) $_SESSION['user_id']) {
        set_flash('error', 'Invalid operation.');
        redirect('index.php');
    }

    // Get current status
    $stmt = $pdo->prepare('SELECT is_active, full_name FROM users WHERE id = :id');
    $stmt->execute([':id' => $empId]);
    $emp = $stmt->fetch();

    if (!$emp) {
        set_flash('error', 'Employee not found.');
    } else {
        $newStatus = $emp['is_active'] ? 0 : 1;
        $stmt = $pdo->prepare('UPDATE users SET is_active = :status WHERE id = :id');
        $stmt->execute([':status' => $newStatus, ':id' => $empId]);

        $label = $newStatus ? 'activated' : 'deactivated';
        set_flash('success', "Employee \"{$emp['full_name']}\" has been {$label}.");
    }

    redirect('index.php');
} else {
    redirect('index.php');
}
