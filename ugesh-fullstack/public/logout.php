<?php
/**
 * Logout Controller
 * Destroys the session and redirects to login.
 */

require_once __DIR__ . '/../includes/auth.php';

init_session();

// Clear all session data
$_SESSION = [];

// Destroy the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

// Start a new session for flash message
session_start();
$_SESSION['flash'] = [
    'type'    => 'info',
    'message' => 'You have been signed out successfully.',
];

header('Location: login.php');
exit;
