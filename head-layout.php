<?php
if (!isset($siteInfo)) {
    if (!function_exists('getSiteInfo')) {
        require_once __DIR__ . '/config/database.php';
        require_once __DIR__ . '/includes/functions.php';
    }
    $siteInfo = getSiteInfo();
}
$headerLogo = !empty($siteInfo['logo']) ? '/' . ltrim($siteInfo['logo'], '/') : '/pic/kaushalb.png';
$headerFavicon = !empty($siteInfo['favicon']) ? '/' . ltrim($siteInfo['favicon'], '/') : '/pic/kaushalb.png';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$isHomepage = !empty($homepageIntegratedHeader);
$headerContactEmail = function_exists('getSetting') ? getSetting('contact_email', 'govtitinawada@gmail.com') : 'govtitinawada@gmail.com';
$headerContactPhone = function_exists('getSetting') ? getSetting('contact_phone', '') : '';
$headerDisplayName = $siteInfo['name'] ?? 'Govt. ITI Nawada';
$headerDisplayTagline = $siteInfo['tagline'] ?? 'AFFILIATED TO NCVT • GOVT. OF BIHAR';
if (!$isHomepage):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($headerDisplayName) ?></title>
    <link rel="icon" href="<?= htmlspecialchars($headerFavicon) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<?php endif; ?>
    <style>
        /* --- SHARED HEADER & RESET --- */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        /* --- TOP INSTITUTIONAL STRIP --- */
        .top-meta-bar {
            background: #071526;
            color: rgba(255, 255, 255, 0.85);
            font-size: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .top-meta-inner {
            max-width: 1260px;
            margin: 0 auto;
            padding: 7px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .top-meta-left, .top-meta-right {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }
        .top-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .top-meta-item i { color: #f59e0b; font-size: 11px; }
        .top-meta-item:hover { color: #ffffff; }
        .top-meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(245, 158, 11, 0.16);
            color: #fcd34d;
            border: 1px solid rgba(245, 158, 11, 0.35);
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .top-meta-portal {
            color: #6ee7b7 !important;
            font-weight: 600;
        }
        .top-meta-portal i { color: #34d399; }

        /* --- STICKY HEADER WRAPPER --- */
        .header-wrapper {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(11, 31, 58, 0.06);
        }

        /* --- MAIN NAVBAR --- */
        .main-navbar {
            max-width: 1260px;
            margin: 0 auto;
            padding: 0 24px;
            height: 78px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            position: relative;
        }

        /* Brand / Logo */
        .brand-area {
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            z-index: 1002;
            flex-shrink: 0;
        }
        .logo-img {
            height: 54px;
            width: auto;
            border-radius: 10px;
            object-fit: contain;
            transition: transform 0.25s ease;
        }
        .brand-area:hover .logo-img { transform: scale(1.04); }
        .brand-text { display: flex; flex-direction: column; }
        .college-name {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #0b1f3a;
            letter-spacing: -0.4px;
            line-height: 1.15;
            margin: 0;
        }
        .college-sub {
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* --- DESKTOP NAVIGATION --- */
        .nav-links {
            list-style: none;
            display: flex;
            height: 100%;
            align-items: center;
            gap: 4px;
            margin: 0;
            padding: 0;
        }
        .nav-links > li {
            height: 100%;
            display: flex;
            align-items: center;
            position: relative;
        }
        .nav-links > li > a {
            text-decoration: none;
            color: #334155;
            font-weight: 600;
            font-size: 14px;
            padding: 0 11px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s ease;
            position: relative;
            white-space: nowrap;
        }
        .nav-links > li > a:hover,
        .nav-links > li > a.active-link {
            color: #1d4ed8;
        }
        .nav-links > li > a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 11px;
            right: 11px;
            height: 3px;
            border-radius: 3px 3px 0 0;
            background: linear-gradient(90deg, #1d4ed8, #059669);
            transform: scaleX(0);
            transition: transform 0.22s ease;
        }
        .nav-links > li > a:hover::after,
        .nav-links > li > a.active-link::after {
            transform: scaleX(1);
        }

        .nav-links > li.nav-cta-item {
            margin-left: 10px;
            height: auto;
        }
        .nav-cta-btn {
            height: auto !important;
            padding: 10px 18px !important;
            border-radius: 999px;
            background: linear-gradient(135deg, #0b1f3a 0%, #1d4ed8 100%);
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 13.5px !important;
            box-shadow: 0 6px 16px rgba(29, 78, 216, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease !important;
        }
        .nav-cta-btn::after { display: none !important; }
        .nav-cta-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(29, 78, 216, 0.32);
            color: #ffffff !important;
        }

        /* --- DROPDOWN (Desktop) --- */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% - 2px);
            left: 0;
            background: #ffffff;
            min-width: 225px;
            border-radius: 14px;
            padding: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 40px -10px rgba(11, 31, 58, 0.18);
            list-style: none;
            z-index: 1100;
            animation: navDropIn 0.18s ease;
        }
        @keyframes navDropIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dropdown-menu li { display: block; height: auto; }
        .dropdown-menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 9px;
            height: auto;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            transition: background 0.18s, color 0.18s;
        }
        .dropdown-menu li a i {
            width: 18px;
            text-align: center;
            color: #1d4ed8;
            font-size: 13px;
        }
        .dropdown-menu li a:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }
        .nav-links > li:hover > a .fa-chevron-down {
            transform: rotate(180deg);
        }
        .fa-chevron-down {
            font-size: 11px;
            transition: transform 0.2s ease;
        }

        @media (min-width: 1121px) {
            .nav-links li:hover .dropdown-menu { display: block; }
        }

        /* --- MOBILE HAMBURGER --- */
        .hamburger {
            display: none;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #0b1f3a;
            font-size: 19px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            z-index: 1002;
            transition: background 0.2s, border-color 0.2s;
        }
        .hamburger:hover { background: #eff6ff; border-color: #bfdbfe; }

        /* --- MOBILE RESPONSIVE --- */
        @media (max-width: 1120px) {
            .top-meta-right { display: none; }
            .top-meta-inner { justify-content: center; padding: 6px 16px; }
            .main-navbar { height: 70px; padding: 0 16px; }
            .logo-img { height: 46px; }
            .college-name { font-size: 16.5px; }
            .college-sub { font-size: 10px; }
            .hamburger { display: inline-flex; }

            .nav-links {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: #0b1f3a;
                flex-direction: column;
                align-items: stretch;
                height: auto;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
                box-shadow: 0 20px 30px rgba(0, 0, 0, 0.22);
                gap: 0;
            }
            .nav-links.active {
                max-height: 85vh;
                overflow-y: auto;
                padding: 8px 0 18px;
            }
            .nav-links > li {
                width: 100%;
                height: auto;
                display: block;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .nav-links > li:last-child { border-bottom: none; }
            .nav-links > li > a {
                width: 100%;
                height: auto;
                padding: 14px 22px;
                color: rgba(255, 255, 255, 0.92);
                justify-content: space-between;
            }
            .nav-links > li > a::after { display: none; }
            .nav-links > li > a:hover,
            .nav-links > li > a.active-link {
                background: rgba(255, 255, 255, 0.08);
                color: #fcd34d;
            }
            .nav-links > li.nav-cta-item {
                margin: 12px 20px 4px;
                border-bottom: none;
            }
            .nav-cta-btn {
                justify-content: center !important;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
                box-shadow: none !important;
            }

            .dropdown-menu {
                position: static;
                box-shadow: none;
                border: none;
                border-radius: 0;
                background: #071526;
                padding: 4px 12px 10px 26px;
                display: none;
                animation: none;
            }
            .dropdown-menu li a {
                color: rgba(255, 255, 255, 0.82);
                padding: 10px 12px;
            }
            .dropdown-menu li a i { color: #fcd34d; }
            .dropdown-menu li a:hover {
                background: rgba(255, 255, 255, 0.08);
                color: #ffffff;
            }
            li.show-dropdown .dropdown-menu { display: block; }
            li.show-dropdown > a .fa-chevron-down { transform: rotate(180deg); }
        }
    </style>
<?php if (!$isHomepage): ?>
</head>
<body>
<?php endif; ?>

<div class="top-meta-bar">
    <div class="top-meta-inner">
        <div class="top-meta-left">
            <span class="top-meta-badge"><i class="fas fa-award"></i> Est. 1964 • NCVT Affiliated</span>
            <span class="top-meta-item"><i class="fas fa-landmark"></i> Dept. of Labour &amp; Employment, Govt. of Bihar</span>
        </div>
        <div class="top-meta-right">
            <?php if (!empty($headerContactPhone) && strpos($headerContactPhone, 'XXXX') === false): ?>
            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $headerContactPhone)) ?>" class="top-meta-item">
                <i class="fas fa-phone-alt"></i> <?= htmlspecialchars($headerContactPhone) ?>
            </a>
            <?php endif; ?>
            <a href="mailto:<?= htmlspecialchars($headerContactEmail) ?>" class="top-meta-item">
                <i class="fas fa-envelope"></i> <?= htmlspecialchars($headerContactEmail) ?>
            </a>
            <a href="https://vidyaflow.apdigi.in/login" target="_blank" rel="noopener noreferrer" class="top-meta-item top-meta-portal">
                <i class="fas fa-user-graduate"></i> Student Portal
            </a>
        </div>
    </div>
</div>

<header class="header-wrapper">
    <nav class="main-navbar" aria-label="Primary Navigation">
        <a href="index.php" class="brand-area">
            <img src="<?= htmlspecialchars($headerLogo) ?>" alt="<?= htmlspecialchars($headerDisplayName) ?> Logo" class="logo-img" onerror="this.src='/pic/kaushalb.png'">
            <div class="brand-text">
                <span class="college-name"><?= htmlspecialchars($headerDisplayName) ?></span>
                <span class="college-sub"><?= htmlspecialchars($headerDisplayTagline) ?></span>
            </div>
        </a>

        <button type="button" class="hamburger" id="mobileMenuBtn" onclick="toggleMenu()" aria-label="Toggle Menu" aria-expanded="false">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active-link' : '' ?>">Home</a></li>
            <li><a href="about.php" class="<?= $currentPage === 'about.php' ? 'active-link' : '' ?>">About</a></li>
            <li id="trade-menu"><a href="trade.php" class="<?= $currentPage === 'trade.php' ? 'active-link' : '' ?>">Trades</a></li>
            <li><a href="notice.php" class="<?= $currentPage === 'notice.php' ? 'active-link' : '' ?>">Notices</a></li>
            <li><a href="gallery.php" class="<?= $currentPage === 'gallery.php' ? 'active-link' : '' ?>">Gallery</a></li>

            <li class="has-dropdown" id="test-menu">
                <a href="testpage.php" onclick="toggleHeaderDropdown(event, 'test-menu')">
                    <span>Test</span> <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="testpage.php"><i class="fas fa-laptop-code"></i> CBT Mock Test</a></li>
                    <li><a href="https://vidyaflow.apdigi.in/login" target="_blank" rel="noopener noreferrer"><i class="fas fa-right-to-bracket"></i> Student Login</a></li>
                </ul>
            </li>

            <li class="has-dropdown" id="download-menu">
                <a href="#" onclick="toggleHeaderDropdown(event, 'download-menu')">
                    <span>Downloads</span> <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="https://drive.google.com/file/d/1WgadDoRmpf4qytGn8T6mAt2z7mTqdp-z/view" target="_blank" rel="noopener noreferrer"><i class="fas fa-file-pdf"></i> Progress Card</a></li>
                    <li><a href="https://drive.google.com/file/d/1Aee1kmEk2ucjIi47bvLJdKHtB6CzhFES/view" target="_blank" rel="noopener noreferrer"><i class="fas fa-file-pdf"></i> Advance Plan</a></li>
                    <li><a href="https://drive.google.com/file/d/18cN55O4ZGS-X5MpByRbPppIXLyjuzid9/view" target="_blank" rel="noopener noreferrer"><i class="fas fa-file-pdf"></i> Lesson Plan</a></li>
                    <li><a href="https://drive.google.com/file/d/1BP5OwDQQEthtjl3y17SVm1t_KFhzFePC/view" target="_blank" rel="noopener noreferrer"><i class="fas fa-file-pdf"></i> Demonstration Plan</a></li>
                </ul>
            </li>

            <li class="nav-cta-item">
                <a href="contact.php" class="nav-cta-btn"><i class="fas fa-paper-plane"></i> Contact Us</a>
            </li>
        </ul>
    </nav>
</header>

<script>
    function toggleMenu() {
        const nav = document.getElementById('navLinks');
        const btn = document.getElementById('mobileMenuBtn');
        const isOpen = nav.classList.toggle('active');
        if (btn) {
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars', !isOpen);
                icon.classList.toggle('fa-times', isOpen);
            }
        }
    }

    function toggleHeaderDropdown(event, menuId) {
        if (window.innerWidth <= 1120) {
            event.preventDefault();
            const target = document.getElementById(menuId);
            if (!target) return;
            document.querySelectorAll('.nav-links .has-dropdown').forEach(item => {
                if (item !== target) item.classList.remove('show-dropdown');
            });
            target.classList.toggle('show-dropdown');
        }
    }

    function toggleTestDropdown(event) { toggleHeaderDropdown(event, 'test-menu'); }
    function toggleDownload(event) { toggleHeaderDropdown(event, 'download-menu'); }
    function toggleDropdown() {
        if (window.innerWidth <= 1120) {
            const li = document.getElementById('trade-menu');
            if (li) li.classList.toggle('show-dropdown');
        }
    }

    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 1120) {
            const nav = document.getElementById('navLinks');
            const btn = document.getElementById('mobileMenuBtn');
            if (nav && nav.classList.contains('active') && !nav.contains(e.target) && (!btn || !btn.contains(e.target))) {
                toggleMenu();
            }
        }
    });
</script>
<?php if (!$isHomepage): ?>
</body>
</html>
<?php endif; ?>
