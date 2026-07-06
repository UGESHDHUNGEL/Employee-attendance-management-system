<?php
/**
 * CSRF Token Security Helper
 * Generates and validates CSRF tokens using cryptographically secure random bytes.
 */

/**
 * Generate a CSRF token and store it in the session.
 * Returns the existing token if one is already set for this session.
 *
 * @return string The CSRF token
 */
function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate a submitted CSRF token against the session token.
 * Uses hash_equals() for timing-attack-safe comparison.
 *
 * @param string|null $token The token submitted via form/AJAX
 * @return bool True if valid, false otherwise
 */
function validate_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }

    $valid = hash_equals($_SESSION['csrf_token'], $token);

    if ($valid) {
        // CSRF token validation succeeded.
        // We do not regenerate it on every request to allow multiple AJAX calls without refreshing.
    }

    return $valid;
}

/**
 * Validate CSRF token from POST request and abort with 403 if invalid.
 * Call this at the top of every state-changing POST handler.
 */
function require_valid_csrf(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

    if (!validate_csrf_token($token)) {
        http_response_code(403);
        die('Invalid or expired security token. Please refresh the page and try again.');
    }
}

/**
 * Enforce a specific HTTP method. Aborts with 405 if mismatch.
 *
 * @param string $method Expected method (GET, POST, etc.)
 */
function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== strtoupper($method)) {
        http_response_code(405);
        die('Method Not Allowed');
    }
}

/**
 * Send a JSON response and terminate.
 *
 * @param mixed $data   Data to encode as JSON
 * @param int   $status HTTP status code
 */
function json_response(mixed $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}
