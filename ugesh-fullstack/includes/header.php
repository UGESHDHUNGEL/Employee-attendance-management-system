<?php
$app_name = 'AttendEase';
$current_user = null;
$is_admin = false;

if (isset($_SESSION['user_id'])) {
    $current_user = [
        'id'          => $_SESSION['user_id'],
        'full_name'   => $_SESSION['full_name'] ?? '',
        'email'       => $_SESSION['email'] ?? '',
        'role'        => $_SESSION['role'] ?? 'employee',
        'employee_id' => $_SESSION['employee_id'] ?? '',
    ];
    $is_admin = ($_SESSION['role'] ?? '') === 'admin';
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($app_name) ?> — Premium Employee Attendance & Leave Management System">
    <title><?= htmlspecialchars($page_title ?? 'Dashboard') ?> — <?= htmlspecialchars($app_name) ?></title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="assets/css/global.css">

    <?= $head ?? '' ?>
</head>
<body>

    <div class="app-container">

        <!-- ── Sidebar Navigation ── -->
        <aside id="sidebar" class="app-sidebar">

            <!-- Logo / Brand -->
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <h1 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-800); letter-spacing: -0.025em;"><?= htmlspecialchars($app_name) ?></h1>
                    <p style="font-size: 0.75rem; color: var(--slate-400); font-weight: 500;">Attendance Manager</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link <?= ($current_page ?? '') == 'dashboard' ? 'active' : '' ?>">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
                    Dashboard
                </a>

                <a href="calendar.php" class="nav-link <?= ($current_page ?? '') == 'calendar' ? 'active' : '' ?>">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Attendance Calendar
                </a>

                <a href="leaves.php" class="nav-link <?= ($current_page ?? '') == 'leaves' ? 'active' : '' ?>">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Leave Management
                </a>

                <?php if ($is_admin): ?>
                <div style="padding: 1rem 1rem 0.5rem 1rem;">
                    <p style="font-size: 0.75rem; font-weight: 600; color: var(--slate-400); text-transform: uppercase; letter-spacing: 0.05em;">Administration</p>
                </div>

                <a href="index.php" class="nav-link <?= ($current_page ?? '') == 'employees' ? 'active' : '' ?>">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Employees
                </a>
                <?php endif; ?>
            </nav>

            <!-- User Profile Section -->
            <?php if ($current_user): ?>
            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        <?= htmlspecialchars(strtoupper(substr($current_user['full_name'], 0, 1))) ?>
                    </div>
                    <div class="user-info">
                        <p class="user-name"><?= htmlspecialchars($current_user['full_name']) ?></p>
                        <p class="user-role"><?= htmlspecialchars(ucfirst($current_user['role'])) ?></p>
                    </div>
                    <a href="logout.php" title="Sign Out" style="padding: 0.375rem; border-radius: var(--border-radius-lg); color: var(--slate-400);">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </aside>

        <!-- ── Main Content Area ── -->
        <div class="app-main">

            <!-- Top Bar -->
            <header class="top-header">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <!-- Mobile Menu Toggle -->
                    <button onclick="document.getElementById('sidebar').classList.toggle('active')" style="display: none; padding: 0.5rem; margin-left: -0.5rem; border-radius: var(--border-radius-lg); color: var(--slate-500);">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h2 style="font-size: 1.125rem; font-weight: 600; color: var(--slate-800);"><?= htmlspecialchars($page_title ?? 'Dashboard') ?></h2>
                </div>

                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <span style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; background-color: var(--success-500); color: white;">
                        <span style="width: 0.375rem; height: 0.375rem; border-radius: 50%; background-color: white;" class="pulse-dot"></span>
                        Online
                    </span>
                    <span style="font-size: 0.75rem; color: var(--slate-400);" id="live-clock"></span>
                </div>
            </header>

            <!-- Flash Messages -->
            <?php if ($flash): ?>
            <div style="padding: 1.5rem 1.5rem 0 1.5rem;">
                <div class="flash-message animate-fade-in" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: var(--border-radius-xl); border: 1px solid var(--slate-200); background-color: white;">
                    <p style="font-size: 0.875rem; font-weight: 500;"><?= htmlspecialchars($flash['message']) ?></p>
                    <button onclick="this.parentElement.remove()" style="margin-left: auto; padding: 0.25rem; border-radius: var(--border-radius-sm);">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="content-area">
