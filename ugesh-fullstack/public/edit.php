<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $pdo = get_database_connection();

    $dbId       = (int) ($_POST['employee_db_id'] ?? 0);
    $employeeId = trim($_POST['employee_id'] ?? '');
    $fullName   = trim($_POST['full_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $position   = trim($_POST['position'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $role       = $_POST['role'] ?? 'employee';

    if ($dbId <= 0) {
        set_flash('error', 'Invalid employee.');
        redirect('index.php');
    }

    // Validation
    $errors = [];
    if (empty($employeeId)) $errors[] = 'Employee ID is required.';
    if (empty($fullName))   $errors[] = 'Full name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (!in_array($role, ['admin', 'employee'], true)) $role = 'employee';

    // Check uniqueness (exclude current)
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE (email = :email OR employee_id = :eid) AND id != :id');
        $stmt->execute([':email' => $email, ':eid' => $employeeId, ':id' => $dbId]);
        if ($stmt->fetch()) {
            $errors[] = 'Another account with this email or employee ID already exists.';
        }
    }

    if (!empty($errors)) {
        set_flash('error', implode(' ', $errors));
    } else {
        // Build update query
        $updateFields = 'employee_id = :eid, full_name = :name, email = :email, role = :role, department = :dept, position = :pos, phone = :phone';
        $params = [
            ':eid'   => $employeeId,
            ':name'  => $fullName,
            ':email' => $email,
            ':role'  => $role,
            ':dept'  => $department ?: null,
            ':pos'   => $position ?: null,
            ':phone' => $phone ?: null,
            ':id'    => $dbId,
        ];

        // Update password only if provided
        if (!empty($password)) {
            if (strlen($password) < 6) {
                set_flash('error', 'Password must be at least 6 characters.');
                redirect('index.php');
            }
            $updateFields .= ', password = :pwd';
            $params[':pwd'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $stmt = $pdo->prepare("UPDATE users SET {$updateFields} WHERE id = :id");
        $stmt->execute($params);

        set_flash('success', "Employee \"{$fullName}\" updated successfully!");
    }

    redirect('index.php');
} else {
    redirect('index.php');
}
