<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $pdo = get_database_connection();

    // Auto-generate employee ID (EMP-001 format)
    $stmt = $pdo->query("SELECT employee_id FROM users WHERE employee_id LIKE 'EMP-%' ORDER BY CAST(SUBSTRING(employee_id, 5) AS UNSIGNED) DESC LIMIT 1");
    $lastEmp = $stmt->fetch();
    if ($lastEmp && preg_match('/^EMP-(\d+)$/', $lastEmp['employee_id'], $matches)) {
        $nextNum = (int)$matches[1] + 1;
    } else {
        $nextNum = 1;
    }
    $employeeId = sprintf('EMP-%03d', $nextNum);

    $fullName   = trim($_POST['full_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $position   = trim($_POST['position'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $role       = $_POST['role'] ?? 'employee';

    // Validation
    $errors = [];
    if (empty($fullName))   $errors[] = 'Full name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if (!in_array($role, ['admin', 'employee'], true)) $role = 'employee';

    // Check uniqueness
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        }
    }

    if (!empty($errors)) {
        set_flash('error', implode(' ', $errors));
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare('
            INSERT INTO users (employee_id, full_name, email, password, role, department, position, phone)
            VALUES (:eid, :name, :email, :pwd, :role, :dept, :pos, :phone)
        ');
        $stmt->execute([
            ':eid'   => $employeeId,
            ':name'  => $fullName,
            ':email' => $email,
            ':pwd'   => $hashedPassword,
            ':role'  => $role,
            ':dept'  => $department ?: null,
            ':pos'   => $position ?: null,
            ':phone' => $phone ?: null,
        ]);

        set_flash('success', "Employee \"{$fullName}\" created successfully!");
    }

    redirect('index.php');
} else {
    redirect('index.php');
}
