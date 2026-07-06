<?php
/**
 * Main Application Entry Point
 * Redirects to login if not authenticated, otherwise loads the appropriate page
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

// Initialize session
init_session();

// Check authentication and redirect to login if needed
$user = null;
if (isset($_SESSION['user_id'])) {
    $pdo = get_database_connection();
    $user = get_app_user($pdo);
}

// If not authenticated, redirect to login page
if ($user === null) {
    header('Location: public/login.php');
    exit;
}

// If authenticated, redirect to dashboard
header('Location: public/dashboard.php');
exit;
