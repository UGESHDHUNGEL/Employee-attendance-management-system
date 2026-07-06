<?php
/**
 * Leave AJAX API Endpoint
 * Handles admin leave approval/rejection via Fetch API (JSON).
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/security.php';

init_session();

// Auth check
if (empty($_SESSION['user_id']) || empty($_SESSION['is_logged_in'])) {
    json_response(['error' => 'Unauthorized', 'success' => false], 401);
}

// Admin check
if (($_SESSION['role'] ?? '') !== 'admin') {
    json_response(['error' => 'Forbidden', 'success' => false], 403);
}

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed', 'success' => false], 405);
}

// Parse JSON body
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    json_response(['error' => 'Invalid request body', 'success' => false], 400);
}

// Validate CSRF token (from JSON body or header)
$csrfToken = $data['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!validate_csrf_token($csrfToken)) {
    json_response(['error' => 'Invalid security token', 'success' => false], 403);
}

$pdo     = get_database_connection();
$adminId = $_SESSION['user_id'];
$leaveId = (int) ($data['leave_id'] ?? 0);
$action  = $data['action'] ?? '';
$remarks = trim($data['remarks'] ?? '');

// Validate inputs
if ($leaveId <= 0) {
    json_response(['error' => 'Invalid leave ID', 'success' => false], 400);
}

if (!in_array($action, ['approve', 'reject'], true)) {
    json_response(['error' => 'Invalid action', 'success' => false], 400);
}

// Check leave exists and is pending
$stmt = $pdo->prepare('SELECT id, user_id, status FROM leaves WHERE id = :id');
$stmt->execute([':id' => $leaveId]);
$leave = $stmt->fetch();

if (!$leave) {
    json_response(['error' => 'Leave request not found', 'success' => false], 404);
}

if ($leave['status'] !== 'pending') {
    json_response(['error' => 'This leave request has already been processed', 'success' => false], 409);
}

// Process the action
$newStatus = ($action === 'approve') ? 'approved' : 'rejected';

$stmt = $pdo->prepare('
    UPDATE leaves
    SET status = :status, admin_remarks = :remarks, approved_by = :admin_id, updated_at = NOW()
    WHERE id = :id AND status = :pending
');
$stmt->execute([
    ':status'   => $newStatus,
    ':remarks'  => $remarks ?: null,
    ':admin_id' => $adminId,
    ':id'       => $leaveId,
    ':pending'  => 'pending',
]);

$affected = $stmt->rowCount();

if ($affected > 0) {
    json_response([
        'success' => true,
        'message' => 'Leave request ' . $newStatus . ' successfully.',
        'status'  => $newStatus,
    ]);
} else {
    json_response(['error' => 'Failed to process request', 'success' => false], 500);
}
