<?php $app_name = 'AttendEase'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to <?= htmlspecialchars($app_name) ?> — Employee Attendance & Leave Management System">
    <title>Sign In — <?= htmlspecialchars($app_name) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

    <div class="login-page">

        <!-- ── Left Panel: Branding ── -->
        <div class="login-left-panel">
            <!-- Decorative elements -->
            <div class="grid-pattern"></div>
            <div class="decoration-circle-1"></div>
            <div class="decoration-circle-2"></div>
            <div class="decoration-circle-3"></div>

            <div class="login-content">
                <!-- Logo -->
                <div class="float-animation">
                    <div class="logo-box">
                        <svg class="logo-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </div>

                <h2 class="hero-title">
                    Welcome to<br>
                    <span class="hero-highlight"><?= htmlspecialchars($app_name) ?></span>
                </h2>
                <p class="hero-subtitle">
                    A premium Employee Attendance & Leave Management System built for modern teams.
                </p>

                <!-- Feature highlights -->
                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon-box emerald">
                            <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="feature-text">Real-time attendance tracking</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon-box blue">
                            <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="feature-text">Streamlined leave approvals</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon-box violet">
                            <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="feature-text">Enterprise-grade security</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Right Panel: Login Form ── -->
        <div class="login-right-panel">
            <div class="login-form-container">
                <!-- Mobile logo -->
                <div class="mobile-logo animate-fade-in">
                    <div class="mobile-logo-box">
                        <svg class="mobile-logo-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h1 class="mobile-title"><?= htmlspecialchars($app_name) ?></h1>
                </div>

                <!-- Login Card -->
                <div class="login-card animate-fade-in-delay">
                    <div class="login-header">
                        <h1>Sign in</h1>
                        <p>Enter your credentials to access your account</p>
                    </div>

                    <!-- Error Message -->
                    <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($flash)): ?>
                    <?php
                        $flashClass = 'alert-info';
                        if ($flash['type'] === 'success') {
                            $flashClass = 'alert-success';
                        } elseif ($flash['type'] === 'warning') {
                            $flashClass = 'alert-warning';
                        } elseif ($flash['type'] === 'error') {
                            $flashClass = 'alert-error';
                        }
                    ?>
                    <div class="alert <?= $flashClass ?>">
                        <span><?= htmlspecialchars($flash['message']) ?></span>
                    </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form method="POST" action="login.php" id="loginForm">
                        <!-- CSRF Token - Hidden -->
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                        <!-- Email Field -->
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="form-group-with-icon">
                                <div class="input-icon-left">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    required
                                    autocomplete="email"
                                    placeholder="you@company.com"
                                    value="<?= htmlspecialchars($old_email ?? '') ?>"
                                    class="form-input input-with-icon"
                                >
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group" style="margin-bottom: 1.25rem;">
                            <label for="password" class="form-label">Password</label>
                            <div class="form-group-with-icon">
                                <div class="input-icon-left">
                                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="form-input input-with-icon"
                                    style="padding-right: 3rem;"
                                >
                                <button type="button" onclick="togglePassword()" class="password-toggle-btn">
                                    <svg id="eye-icon" style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="loginBtn" class="btn btn-primary w-full" style="padding: 0.75rem;">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Sign In
                        </button>
                    </form>
                </div>


            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }
    </script>
</body>
</html>
