<?php
/**
 * Leave Management Controller
 * Handles leave request submission (employee) and leave listing with filters.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
init_session();
require_login();

$pdo  = get_database_connection();
$user = get_app_user($pdo);
$userId = $user['id'];
$isAdmin = $user['role'] === 'admin';

// ── Handle POST: Submit Leave Request (Employee) ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'apply' && !$isAdmin) {
        $leaveType  = $_POST['leave_type'] ?? '';
        $startDate  = $_POST['start_date'] ?? '';
        $endDate    = $_POST['end_date'] ?? '';
        $reason     = trim($_POST['reason'] ?? '');

        // Validation
        $validTypes = ['sick', 'casual', 'annual', 'emergency', 'other'];
        $errors = [];

        if (!in_array($leaveType, $validTypes, true)) {
            $errors[] = 'Invalid leave type selected.';
        }
        if (empty($startDate) || empty($endDate)) {
            $errors[] = 'Start date and end date are required.';
        }
        if ($startDate > $endDate) {
            $errors[] = 'End date must be on or after start date.';
        }
        if (strlen($reason) < 5) {
            $errors[] = 'Please provide a detailed reason (at least 5 characters).';
        }

        // Check for overlapping leave requests
        if (empty($errors)) {
            $stmt = $pdo->prepare('
                SELECT COUNT(*) as cnt FROM leaves
                WHERE user_id = :uid
                AND status != :rejected
                AND ((start_date BETWEEN :start1 AND :end1) OR (end_date BETWEEN :start2 AND :end2) OR (start_date <= :start3 AND end_date >= :end3))
            ');
            $stmt->execute([
                ':uid'      => $userId,
                ':rejected' => 'rejected',
                ':start1'   => $startDate,
                ':end1'     => $endDate,
                ':start2'   => $startDate,
                ':end2'     => $endDate,
                ':start3'   => $startDate,
                ':end3'     => $endDate,
            ]);
            if ($stmt->fetch()['cnt'] > 0) {
                $errors[] = 'You already have a leave request overlapping these dates.';
            }
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
        } else {
            // Calculate total days
            $start = new DateTime($startDate);
            $end   = new DateTime($endDate);
            $totalDays = $start->diff($end)->days + 1;

            $stmt = $pdo->prepare('
                INSERT INTO leaves (user_id, leave_type, start_date, end_date, total_days, reason, status)
                VALUES (:uid, :type, :start, :end, :days, :reason, :status)
            ');
            $stmt->execute([
                ':uid'    => $userId,
                ':type'   => $leaveType,
                ':start'  => $startDate,
                ':end'    => $endDate,
                ':days'   => $totalDays,
                ':reason' => $reason,
                ':status' => 'pending',
            ]);

            set_flash('success', 'Leave request submitted successfully! Awaiting admin approval.');
        }

        redirect('leaves.php');
    }

    // Admin approval/rejection via traditional form (backup for non-JS)
    if ($action === 'process' && $isAdmin) {
        $leaveId  = (int) ($_POST['leave_id'] ?? 0);
        $decision = $_POST['decision'] ?? '';
        $remarks  = trim($_POST['admin_remarks'] ?? '');

        if ($leaveId > 0 && in_array($decision, ['approved', 'rejected'], true)) {
            $stmt = $pdo->prepare('
                UPDATE leaves
                SET status = :status, admin_remarks = :remarks, approved_by = :admin_id, updated_at = NOW()
                WHERE id = :id AND status = :pending
            ');
            $stmt->execute([
                ':status'   => $decision,
                ':remarks'  => $remarks ?: null,
                ':admin_id' => $userId,
                ':id'       => $leaveId,
                ':pending'  => 'pending',
            ]);

            $label = $decision === 'approved' ? 'approved' : 'rejected';
            set_flash('success', "Leave request has been {$label}.");
        } else {
            set_flash('error', 'Invalid leave action.');
        }

        redirect('leaves.php');
    }
}

// ── GET: Fetch leaves with filters ──
$filterStatus = $_GET['status'] ?? '';
$filterType   = $_GET['type'] ?? '';
$filterSearch = trim($_GET['search'] ?? '');

$query = '
    SELECT l.*, u.full_name, u.employee_id as emp_id
    FROM leaves l
    JOIN users u ON l.user_id = u.id
    WHERE 1=1
';
$params = [];

// Role-based filtering
if (!$isAdmin) {
    $query .= ' AND l.user_id = :uid';
    $params[':uid'] = $userId;
}

// Status filter
if (!empty($filterStatus) && in_array($filterStatus, ['pending', 'approved', 'rejected'], true)) {
    $query .= ' AND l.status = :status';
    $params[':status'] = $filterStatus;
}

// Leave type filter
if (!empty($filterType) && in_array($filterType, ['sick', 'casual', 'annual', 'emergency', 'other'], true)) {
    $query .= ' AND l.leave_type = :type';
    $params[':type'] = $filterType;
}

// Search filter (admin only, by employee name)
if ($isAdmin && !empty($filterSearch)) {
    $query .= ' AND (u.full_name LIKE :search OR u.employee_id LIKE :search2)';
    $params[':search']  = '%' . $filterSearch . '%';
    $params[':search2'] = '%' . $filterSearch . '%';
}

$query .= ' ORDER BY l.created_at DESC';

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$leaves = $stmt->fetchAll();

// ── Leave statistics ──
if ($isAdmin) {
    $statsQuery = 'SELECT status, COUNT(*) as cnt FROM leaves GROUP BY status';
    $stmt = $pdo->prepare($statsQuery);
    $stmt->execute();
} else {
    $statsQuery = 'SELECT status, COUNT(*) as cnt FROM leaves WHERE user_id = :uid GROUP BY status';
    $stmt = $pdo->prepare($statsQuery);
    $stmt->execute([':uid' => $userId]);
}
$statsRows = $stmt->fetchAll();

$leave_stats = ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
foreach ($statsRows as $row) {
    $leave_stats[$row['status']] = $row['cnt'];
    $leave_stats['total'] += $row['cnt'];
}

$csrf_token = generate_csrf_token();
$page_title = 'Leave Management';
$current_page = 'leaves';
$current_user = $user;
$is_admin = $isAdmin;
$head = '<link rel="stylesheet" href="assets/css/leaves.css">';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../templates/leaves.php';
require __DIR__ . '/../includes/footer.php';
