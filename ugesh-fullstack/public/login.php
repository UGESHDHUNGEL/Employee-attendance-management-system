<?php
/**
 * Login Controller
 * Handles GET (show form) and POST (authenticate) for user login.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();

// If already logged in, redirect to dashboard
if (!empty($_SESSION['user_id']) && !empty($_SESSION['is_logged_in'])) {
    redirect('dashboard.php');
}

$error = null;

// ── Handle POST: Authentication ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    $csrf = $_POST['csrf_token'] ?? '';
    if (!validate_csrf_token($csrf)) {
        $error = 'Invalid security token. Please try again.';
    } else {
        // Check rate limiting
        if (!check_login_rate_limit()) {
            $error = 'Too many login attempts. Please wait 15 minutes.';
        } else {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Please enter both email and password.';
            } else {
                $pdo = get_database_connection();

                // Fetch user by email using prepared statement
                $stmt = $pdo->prepare('SELECT id, employee_id, full_name, email, password, role, is_active FROM users WHERE email = :email LIMIT 1');
                $stmt->execute([':email' => $email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    if (!$user['is_active']) {
                        $error = 'Your account has been deactivated. Contact your administrator.';
                    } else {
                        // Successful login
                        login_user($user);
                        set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
                        redirect('dashboard.php');
                    }
                } else {
                    record_login_attempt();
                    $error = 'Invalid email or password.';
                }
            }
        }
    }
}

$csrf_token = generate_csrf_token();
$old_email = $_POST['email'] ?? '';
require __DIR__ . '/../templates/login.php';
