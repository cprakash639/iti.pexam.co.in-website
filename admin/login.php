<?php
/**
 * Admin Login Page
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('/admin/index.php');
}

$error = '';

// Handle login form submission
if (isPost()) {
    $username = trim(post('username', ''));
    $password = post('password', '');

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } elseif (login($username, $password)) {
        setFlash('success', 'Welcome back, ' . h(getAdminUsername()) . '!');
        redirect('/admin/index.php');
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= h(SITE_NAME) ?></title>

    <!-- Font Preloading for Zero CLS -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Critical Inline CSS for Zero CLS -->
    <style>
        /* Reset & Base */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;
            --sidebar-bg: #0f172a;
            --accent-500: #14b8a6;
            --accent-600: #0d9488;
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: #e2e8f0;
            --error-bg: #fef2f2;
            --error-border: #ef4444;
            --error-text: #dc2626;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, var(--sidebar-bg) 0%, #1e293b 50%, var(--accent-600) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 420px;
        }

        /* Login Card */
        .login-card {
            background: var(--bg-card);
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-600), var(--accent-500));
        }

        /* Logo Section */
        .login-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--sidebar-bg) 0%, var(--accent-600) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: var(--shadow-lg);
        }

        .login-logo-icon i {
            font-size: 32px;
            color: white;
        }

        .login-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .login-subtitle {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Error Message */
        .login-error {
            background: var(--error-bg);
            border-left: 4px solid var(--error-border);
            color: var(--error-text);
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-error i {
            font-size: 16px;
        }

        /* Form */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-label i {
            color: var(--text-secondary);
            font-size: 13px;
        }

        .form-input {
            width: 100%;
            height: 48px;
            padding: 0 16px;
            font-size: 15px;
            font-family: inherit;
            color: var(--text-primary);
            background: var(--bg-card);
            border: 2px solid var(--border-color);
            border-radius: 10px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-input::placeholder {
            color: var(--text-muted);
        }

        .form-input:focus {
            border-color: var(--primary-600);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            height: 52px;
            background: linear-gradient(135deg, var(--sidebar-bg) 0%, var(--accent-600) 100%);
            color: white;
            font-size: 16px;
            font-weight: 600;
            font-family: inherit;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
            margin-top: 8px;
        }

        .login-btn:hover {
            opacity: 0.95;
            box-shadow: var(--shadow-lg);
            transform: translateY(-1px);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* Back Link */
        .login-back {
            text-align: center;
            margin-top: 24px;
        }

        .login-back a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .login-back a:hover {
            color: var(--primary-600);
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border-color);
        }

        .login-footer p {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Floating Background Elements */
        .bg-decoration {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            pointer-events: none;
        }

        .bg-decoration-1 {
            width: 400px;
            height: 400px;
            background: var(--accent-500);
            top: -100px;
            right: -100px;
        }

        .bg-decoration-2 {
            width: 300px;
            height: 300px;
            background: var(--primary-600);
            bottom: -50px;
            left: -50px;
        }

        /* Responsive */
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-card {
                padding: 32px 24px;
            }

            .login-logo-icon {
                width: 64px;
                height: 64px;
            }

            .login-logo-icon i {
                font-size: 26px;
            }

            .login-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Decorations -->
    <div class="bg-decoration bg-decoration-1"></div>
    <div class="bg-decoration bg-decoration-2"></div>

    <div class="login-container">
        <div class="login-card">
            <!-- Logo & Title -->
            <div class="login-logo">
                <div class="login-logo-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1 class="login-title">Admin Panel</h1>
                <p class="login-subtitle"><?= h(SITE_NAME) ?></p>
            </div>

            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="login-error" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= h($error) ?></span>
            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <label for="username" class="form-label">
                        <i class="fas fa-user"></i>
                        <span>Username</span>
                    </label>
                    <input type="text"
                           id="username"
                           name="username"
                           class="form-input"
                           placeholder="Enter your username"
                           value="<?= h(post('username', '')) ?>"
                           required
                           autocomplete="username"
                           autofocus>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i>
                        <span>Password</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-input"
                           placeholder="Enter your password"
                           required
                           autocomplete="current-password">
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login to Dashboard</span>
                </button>
            </form>

            <!-- Back to Site -->
            <div class="login-back">
                <a href="/">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Website</span>
                </a>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p>&copy; <?= date('Y') ?> <?= h(SITE_NAME) ?></p>
            </div>
        </div>
    </div>
</body>
</html>
