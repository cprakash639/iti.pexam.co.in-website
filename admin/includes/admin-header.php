<?php
/**
 * Admin Header Template - Zero CLS + Modern Redesign
 * ITI Nawada Admin Panel
 *
 * Features:
 * - CSS Grid layout (no flexbox CLS)
 * - Inline critical CSS (no FOUC)
 * - Fixed height containers
 * - Font preloading
 */

require_once __DIR__ . '/auth.php';
requireLogin();

// Get current page for active navigation
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));

// Pre-calculate to avoid conditional rendering CLS
$hasBreadcrumb = isset($breadcrumb) && !empty($breadcrumb);
$adminUsername = getAdminUsername();
$adminRole = $_SESSION['admin_role'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? h($pageTitle) . ' - ' : '' ?>Admin Panel - <?= h(SITE_NAME) ?></title>

    <!-- Preconnect for faster external resource loading -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <!-- Preload critical font -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" as="style">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <!-- Font Awesome - Preload then load -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CRITICAL INLINE CSS - Prevents FOUC and CLS -->
    <style>
        /* ============================================
           CSS RESET & BASE
           ============================================ */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ============================================
           CSS VARIABLES - Design System
           ============================================ */
        :root {
            /* Layout Dimensions - Fixed for Zero CLS */
            --sidebar-width: 260px;
            --header-height: 64px;
            --breadcrumb-height: 40px;
            --content-padding: 24px;

            /* Fixed Component Heights */
            --stat-card-height: 140px;
            --table-row-height: 64px;
            --table-header-height: 48px;
            --filter-bar-height: 64px;
            --thumbnail-size: 48px;

            /* Colors - Modern Dark Slate Theme */
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active: #334155;
            --sidebar-border: rgba(255,255,255,0.08);
            --sidebar-text: rgba(255,255,255,0.7);
            --sidebar-text-active: #ffffff;

            /* Primary Colors */
            --primary-50: #eff6ff;
            --primary-100: #dbeafe;
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;

            /* Accent Colors */
            --accent-500: #14b8a6;
            --accent-600: #0d9488;

            /* Background Colors */
            --bg-page: #f1f5f9;
            --bg-card: #ffffff;
            --bg-hover: #f8fafc;

            /* Text Colors */
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;

            /* Border Colors */
            --border-light: #e2e8f0;
            --border-medium: #cbd5e1;

            /* Status Colors */
            --success-bg: #dcfce7;
            --success-border: #22c55e;
            --success-text: #166534;
            --warning-bg: #fef3c7;
            --warning-border: #f59e0b;
            --warning-text: #92400e;
            --error-bg: #fee2e2;
            --error-border: #ef4444;
            --error-text: #991b1b;
            --info-bg: #dbeafe;
            --info-border: #3b82f6;
            --info-text: #1e40af;

            /* Shadows */
            --shadow-sm: 0 1px 2px 0 rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1);

            /* Border Radius */
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;

            /* Transitions */
            --transition-fast: 150ms ease;
            --transition-normal: 200ms ease;
        }

        /* ============================================
           MAIN LAYOUT - CSS Grid (Zero CLS)
           ============================================ */
        .admin-layout {
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
            grid-template-rows: 1fr;
            min-height: 100vh;
            background: var(--bg-page);
        }

        /* ============================================
           SIDEBAR - Fixed Grid Column
           ============================================ */
        .admin-sidebar {
            grid-column: 1;
            grid-row: 1;
            position: sticky;
            top: 0;
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 50;
        }

        .sidebar-logo {
            min-height: 72px;
            height: 72px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            background: linear-gradient(135deg, var(--primary-500), var(--accent-500));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .sidebar-logo-text h1 {
            font-size: 16px;
            font-weight: 700;
            color: white;
            line-height: 1.2;
        }

        .sidebar-logo-text p {
            font-size: 11px;
            color: var(--sidebar-text);
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: var(--sidebar-hover);
            border-radius: 2px;
        }

        .nav-section {
            padding: 8px 20px 8px;
            margin-top: 8px;
        }

        .nav-section-title {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all var(--transition-fast);
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: var(--sidebar-text-active);
        }

        .nav-link.active {
            background: var(--sidebar-active);
            color: var(--sidebar-text-active);
            border-left-color: var(--accent-500);
        }

        .nav-link i {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-user {
            min-height: 80px;
            padding: 16px 20px;
            border-top: 1px solid var(--sidebar-border);
        }

        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .sidebar-user-avatar {
            width: 36px;
            height: 36px;
            min-width: 36px;
            background: var(--sidebar-hover);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sidebar-text);
            font-size: 14px;
        }

        .sidebar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: white;
        }

        .sidebar-user-role {
            font-size: 11px;
            color: var(--sidebar-text);
            text-transform: capitalize;
        }

        .sidebar-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 8px 12px;
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: none;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: background var(--transition-fast);
        }

        .sidebar-logout:hover {
            background: rgba(239, 68, 68, 0.25);
        }

        /* ============================================
           MAIN CONTENT AREA
           ============================================ */
        .admin-main {
            grid-column: 2;
            grid-row: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Header - Fixed Height */
        .admin-header {
            position: sticky;
            top: 0;
            z-index: 40;
            min-height: var(--header-height);
            height: var(--header-height);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-light);
            padding: 0 var(--content-padding);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-header-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .admin-header-date {
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Breadcrumb - Fixed Height (Always Rendered) */
        .admin-breadcrumb {
            min-height: var(--breadcrumb-height);
            height: var(--breadcrumb-height);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-light);
            padding: 0 var(--content-padding);
            display: flex;
            align-items: center;
            font-size: 13px;
        }

        .admin-breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color var(--transition-fast);
        }

        .admin-breadcrumb a:hover {
            color: var(--primary-600);
        }

        .admin-breadcrumb span {
            color: var(--text-secondary);
        }

        .breadcrumb-separator {
            margin: 0 8px;
            color: var(--border-medium);
        }

        /* Flash Messages Container */
        .admin-flash-container {
            padding: var(--content-padding);
            padding-bottom: 0;
        }

        .admin-flash-container:empty {
            display: none;
        }

        .flash-message {
            padding: 12px 16px;
            border-radius: var(--radius-md);
            border-left: 4px solid;
            margin-bottom: 16px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .flash-message.success {
            background: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }

        .flash-message.error {
            background: var(--error-bg);
            border-color: var(--error-border);
            color: var(--error-text);
        }

        .flash-message.warning {
            background: var(--warning-bg);
            border-color: var(--warning-border);
            color: var(--warning-text);
        }

        .flash-message.info {
            background: var(--info-bg);
            border-color: var(--info-border);
            color: var(--info-text);
        }

        /* Content Area */
        .admin-content {
            flex: 1;
            padding: var(--content-padding);
        }

        /* ============================================
           COMPONENT STYLES
           ============================================ */

        /* Cards */
        .card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .card-body {
            padding: 20px;
        }

        /* Stat Cards - Fixed Height */
        .stat-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            padding: 20px;
            min-height: var(--stat-card-height);
            height: var(--stat-card-height);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .stat-card-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .stat-card-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-top: 4px;
        }

        .stat-card-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-card-link {
            font-size: 13px;
            color: var(--primary-600);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .stat-card-link:hover {
            color: var(--primary-700);
        }

        /* Tables */
        .table-container {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            overflow: hidden;
            min-height: 300px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            height: var(--table-header-height);
            padding: 0 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: var(--text-muted);
            background: var(--bg-hover);
            border-bottom: 1px solid var(--border-light);
        }

        .data-table td {
            height: var(--table-row-height);
            padding: 0 16px;
            font-size: 14px;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-light);
            vertical-align: middle;
        }

        .data-table tbody tr:hover {
            background: var(--bg-hover);
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Thumbnails - Fixed Size */
        .thumbnail {
            width: var(--thumbnail-size);
            height: var(--thumbnail-size);
            min-width: var(--thumbnail-size);
            border-radius: var(--radius-sm);
            background: var(--bg-hover);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumbnail-placeholder {
            color: var(--text-muted);
            font-size: 18px;
        }

        /* Empty State */
        .empty-state {
            min-height: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
            text-align: center;
        }

        .empty-state-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--bg-hover);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            color: var(--text-muted);
            font-size: 24px;
        }

        .empty-state-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .empty-state-text {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 500;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all var(--transition-fast);
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--primary-600);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-700);
        }

        .btn-secondary {
            background: var(--bg-hover);
            color: var(--text-secondary);
            border: 1px solid var(--border-medium);
        }

        .btn-secondary:hover {
            background: var(--border-light);
        }

        .btn-success {
            background: var(--success-border);
            color: white;
        }

        .btn-success:hover {
            background: #16a34a;
        }

        .btn-danger {
            background: var(--error-border);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: var(--radius-sm);
        }

        .btn-icon.btn-sm {
            width: 32px;
            height: 32px;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 9999px;
        }

        .badge-success {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .badge-warning {
            background: var(--warning-bg);
            color: var(--warning-text);
        }

        .badge-error {
            background: var(--error-bg);
            color: var(--error-text);
        }

        .badge-info {
            background: var(--info-bg);
            color: var(--info-text);
        }

        .badge-gray {
            background: #f1f5f9;
            color: var(--text-secondary);
        }

        /* Filter Bar */
        .filter-bar {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            padding: 12px 16px;
            margin-bottom: 20px;
            min-height: var(--filter-bar-height);
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .form-label .required {
            color: var(--error-border);
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            color: var(--text-primary);
            background: var(--bg-card);
            border: 1px solid var(--border-medium);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-50);
        }

        .form-input {
            height: 44px;
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-select {
            height: 44px;
            cursor: pointer;
        }

        .form-help {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-header-title {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Grid Layouts */
        .grid {
            display: grid;
            gap: 20px;
        }

        .grid-cols-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-cols-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .grid-cols-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        @media (max-width: 1200px) {
            .grid-cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .grid-cols-2,
            .grid-cols-3,
            .grid-cols-4 {
                grid-template-columns: 1fr;
            }
        }

        /* Action Buttons Group */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Utility Classes */
        .text-primary { color: var(--text-primary); }
        .text-secondary { color: var(--text-secondary); }
        .text-muted { color: var(--text-muted); }
        .text-success { color: var(--success-text); }
        .text-error { color: var(--error-text); }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-medium { font-weight: 500; }
        .font-semibold { font-weight: 600; }
        .font-bold { font-weight: 700; }
        .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .mt-4 { margin-top: 16px; }
        .mt-6 { margin-top: 24px; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .flex { display: flex; }
        .flex-1 { flex: 1; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .justify-end { justify-content: flex-end; }
        .hidden { display: none; }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            :root {
                --sidebar-width: 0px;
            }

            .admin-layout {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                position: fixed;
                left: 0;
                width: 260px;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .mobile-menu-toggle {
                display: flex;
            }
        }

        @media (min-width: 1025px) {
            .mobile-menu-toggle {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="sidebar-logo-text">
                    <h1>Admin Panel</h1>
                    <p>ITI Nawada</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <a href="/admin/index.php" class="nav-link <?= $currentPage === 'index' && $currentDir === 'admin' ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>

                <div class="nav-section">
                    <span class="nav-section-title">Content Management</span>
                </div>

                <a href="/admin/trades/index.php" class="nav-link <?= $currentDir === 'trades' ? 'active' : '' ?>">
                    <i class="fas fa-tools"></i>
                    <span>Homepage Trades</span>
                </a>

                <a href="/admin/schemes/index.php" class="nav-link <?= $currentDir === 'schemes' ? 'active' : '' ?>">
                    <i class="fas fa-hand-holding-heart"></i>
                    <span>Schemes</span>
                </a>

                <a href="/admin/gallery/index.php" class="nav-link <?= $currentDir === 'gallery' ? 'active' : '' ?>">
                    <i class="fas fa-images"></i>
                    <span>Gallery</span>
                </a>

                <a href="/admin/notices/index.php" class="nav-link <?= $currentDir === 'notices' ? 'active' : '' ?>">
                    <i class="fas fa-bullhorn"></i>
                    <span>Notices</span>
                </a>

                <a href="/admin/test-links/index.php" class="nav-link <?= $currentDir === 'test-links' ? 'active' : '' ?>">
                    <i class="fas fa-link"></i>
                    <span>Test Links</span>
                </a>

                <a href="/admin/trade-pages/index.php" class="nav-link <?= $currentDir === 'trade-pages' ? 'active' : '' ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Trade Pages</span>
                </a>

                <?php if (canManageUsers()): ?>
                <div class="nav-section">
                    <span class="nav-section-title">Administration</span>
                </div>

                <a href="/admin/users/index.php" class="nav-link <?= $currentDir === 'users' ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i>
                    <span>Admin Users</span>
                </a>

                <a href="/admin/logs/index.php" class="nav-link <?= $currentDir === 'logs' ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Activity Logs</span>
                </a>

                <a href="/admin/settings/index.php" class="nav-link <?= $currentDir === 'settings' ? 'active' : '' ?>">
                    <i class="fas fa-cog"></i>
                    <span>Site Settings</span>
                </a>
                <?php endif; ?>

                <div class="nav-section">
                    <span class="nav-section-title">Quick Links</span>
                </div>

                <a href="/" target="_blank" class="nav-link">
                    <i class="fas fa-external-link-alt"></i>
                    <span>View Website</span>
                </a>
            </nav>

            <!-- User Section -->
            <div class="sidebar-user">
                <div class="sidebar-user-info">
                    <div class="sidebar-user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="sidebar-user-name"><?= h($adminUsername) ?></div>
                        <div class="sidebar-user-role"><?= h($adminRole) ?></div>
                    </div>
                </div>
                <a href="/admin/logout.php" class="sidebar-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Header -->
            <header class="admin-header">
                <div class="flex items-center gap-4">
                    <button class="btn btn-icon btn-secondary mobile-menu-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="admin-header-title"><?= isset($pageTitle) ? h($pageTitle) : 'Dashboard' ?></h1>
                </div>
                <div class="admin-header-date">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?= date('d M Y') ?></span>
                </div>
            </header>

            <!-- Breadcrumb - Always Rendered for Fixed Height -->
            <nav class="admin-breadcrumb">
                <a href="/admin/index.php">Home</a>
                <?php if ($hasBreadcrumb): ?>
                    <?php foreach ($breadcrumb as $label => $url): ?>
                        <span class="breadcrumb-separator">/</span>
                        <?php if ($url): ?>
                            <a href="<?= h($url) ?>"><?= h($label) ?></a>
                        <?php else: ?>
                            <span><?= h($label) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </nav>

            <!-- Flash Messages -->
            <div class="admin-flash-container">
                <?= displayFlash() ?>
            </div>

            <!-- Page Content -->
            <div class="admin-content">
