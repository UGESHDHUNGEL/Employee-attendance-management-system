<?php
/**
 * Authentication & Session Guard
 * Handles session configuration, login enforcement, and role checks.
 */

require_once __DIR__ . '/security.php';

/**
 * Initialize a secure session if not already started.
 */
function init_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Strict');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        // In production with HTTPS, uncomment:
        // ini_set('session.cookie_secure', '1');

        session_start();
    }
}

/**
 * Require that the user is logged in.
 * Redirects to login page if not authenticated.
 */
function require_login(): void
{
    init_session();

    if (empty($_SESSION['user_id']) || empty($_SESSION['is_logged_in'])) {
        $_SESSION['flash'] = [
            'type'    => 'warning',
            'message' => 'Please log in to access this page.',
        ];
        header('Location: login.php');
        exit;
    }
}

/**
 * Require that the logged-in user has admin role.
 * Returns 403 if the user is not an admin.
 */
function require_admin(): void
{
    require_login();

    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        die('Access denied. Admin privileges required.');
    }
}

/**
 * Get current user data fresh from the database.
 *
 * @param PDO $pdo Database connection
 * @return array|null User data or null if not found
 */
function get_app_user(PDO $pdo): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id, employee_id, full_name, email, role, department, position, phone, is_active FROM users WHERE id = :id AND is_active = 1');
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        // User was deactivated or deleted — force logout
        session_destroy();
        header('Location: login.php');
        exit;
    }

    return $user;
}

/**
 * Log the user in by setting session variables.
 * Regenerates session ID to prevent fixation attacks.
 *
 * @param array $user User record from database
 */
function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id']       = $user['id'];
    $_SESSION['employee_id']   = $user['employee_id'];
    $_SESSION['full_name']     = $user['full_name'];
    $_SESSION['email']         = $user['email'];
    $_SESSION['role']          = $user['role'];
    $_SESSION['is_logged_in']  = true;
    $_SESSION['login_time']    = time();
}

/**
 * Check login attempts for rate limiting.
 * Allows max 5 attempts per 15 minutes.
 *
 * @return bool True if allowed to attempt, false if rate limited
 */
function check_login_rate_limit(): bool
{
    $max_attempts = 5;
    $window       = 900; // 15 minutes in seconds

    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }

    // Remove expired attempts
    $now = time();
    $_SESSION['login_attempts'] = array_filter(
        $_SESSION['login_attempts'],
        fn($timestamp) => ($now - $timestamp) < $window
    );

    return count($_SESSION['login_attempts']) < $max_attempts;
}

/**
 * Record a login attempt for rate limiting.
 */
function record_login_attempt(): void
{
    $_SESSION['login_attempts'][] = time();
}

/**
 * Set a flash message in the session.
 *
 * @param string $type    Message type: 'success', 'error', 'warning', 'info'
 * @param string $message The message content
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Redirect to a URL and terminate.
 *
 * @param string $url The destination URL
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
