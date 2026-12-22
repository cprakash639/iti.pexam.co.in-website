<?php
// Enable Varnish/Browser Caching (5 minutes)
header('Cache-Control: public, max-age=300, s-maxage=600');

// Database and Helper Functions
require_once 'config/database.php';
require_once 'includes/functions.php';

$pdo = getDBConnection();

// Fetch Dynamic Content
$siteInfo = getSiteInfo();
$sliders = getSliders();
$sections = getAllSections();
$trades = getTrades();
$schemesRaw = getSchemes();

// Deduplicate schemes by normalized name and exclude removed items
$schemes = [];
$seenSchemes = [];
$excludedSchemes = ['dual system of training (dst)'];
foreach ($schemesRaw as $s) {
    $normName = strtolower(trim($s['name'] ?? ''));
    if ($normName === '' || in_array($normName, $excludedSchemes, true) || isset($seenSchemes[$normName])) continue;
    $seenSchemes[$normName] = true;
    $schemes[] = $s;
}

// Fetch Notices
$homepageNotices = getRecentNotices(10);
$popupNotice = getHomepagePopupNotice();

// Fetch up to 5 gallery preview images if available in DB
$galleryPreview = [];
try {
    $gStmt = $pdo->query("
        SELECT image_path, title
        FROM gallery_images
        WHERE is_active = 1
        ORDER BY is_featured DESC, display_order ASC, id DESC
        LIMIT 5
    ");
    if ($gStmt) {
        $galleryPreview = $gStmt->fetchAll();
    }
} catch (Exception $e) {
    $galleryPreview = [];
}

if (empty($galleryPreview)) {
    $galleryPreview = [
        ['image_path' => '/pic/mainentry.png', 'title' => 'Govt. ITI Nawada Main Campus'],
        ['image_path' => '/pic/inaugration.png', 'title' => 'Tata Tech Center Inauguration'],
        ['image_path' => '/pic/resultdays.png', 'title' => 'Convocation & Topper Felicitation'],
        ['image_path' => '/pic/dikshant.png', 'title' => 'Annual Dikshant Samaroh'],
        ['image_path' => '/pic/main.png', 'title' => 'Institute Building & Grounds'],
    ];
}

// Helper to get section content easily
function getSectionContent($sections, $key) {
    foreach ($sections as $section) {
        if ($section['section_key'] === $key) return $section;
    }
    return null;
}

$aboutSection = getSectionContent($sections, 'about');
$visionSection = getSectionContent($sections, 'vision');
$missionSection = getSectionContent($sections, 'mission');
$principalMessage = getSectionContent($sections, 'principal_message');

// Group trades
$twoYearTrades = array_values(array_filter($trades, function($t) {
    return stripos($t['duration'] ?? '', '2 Year') !== false;
}));
$oneYearTrades = array_values(array_filter($trades, function($t) {
    return stripos($t['duration'] ?? '', '1 Year') !== false;
}));
$totalTradesCount = count($trades);
$siteName = $siteInfo['name'] ?? 'Govt. ITI Nawada';
$siteFavicon = !empty($siteInfo['favicon']) ? '/' . ltrim($siteInfo['favicon'], '/') : '/pic/kaushalb.png';
$metaDesc = !empty($siteInfo['meta_description'])
    ? $siteInfo['meta_description']
    : 'Government Industrial Training Institute (ITI) Nawada, Bihar - NCVT affiliated technical training institute established in 1964.';

// Prepare slides (DB or high-res local fallbacks)
$heroSlides = [];
if (!empty($sliders)) {
    foreach ($sliders as $slide) {
        $heroSlides[] = [
            'image' => $slide['image_path'][0] === '/' ? $slide['image_path'] : '/' . $slide['image_path'],
            'badge' => 'NCVT Affiliated • Govt. of Bihar',
            'title' => $slide['title'] ?: $siteName,
            'subtitle' => $slide['subtitle'] ?: 'Empowering Bihar\'s youth with hands-on technical skills, modern workshops, and industry-ready training since 1964.',
            'button_text' => $slide['button_text'] ?: '',
            'button_link' => $slide['button_link'] ?: '',
        ];
    }
} else {
    $heroSlides = [
        [
            'image' => '/pic/main.png',
            'badge' => 'Established 1964 • NCVT Affiliated',
            'title' => 'Building Bihar\'s Skilled Technical Workforce',
            'subtitle' => 'Government Industrial Training Institute, Nawada offers hands-on, industry-aligned vocational training across 12+ NCVT trades.',
            'button_text' => 'Explore Trades',
            'button_link' => '#trades',
        ],
        [
            'image' => '/pic/inaugration.png',
            'badge' => 'Industry 4.0 Excellence',
            'title' => 'Modern Workshops & Tata Tech Partnership',
            'subtitle' => 'Upgraded laboratories, CNC & EV-ready equipment, and practical exposure designed for today\'s manufacturing and service sectors.',
            'button_text' => 'View Notices',
            'button_link' => 'notice.php',
        ],
        [
            'image' => '/pic/resultdays.png',
            'badge' => 'Student Achievement',
            'title' => 'Celebrating Excellence at Dikshant Samaroh',
            'subtitle' => 'Our trainees consistently excel in NCVT examinations and secure rewarding careers in PSUs, railways, and leading industries.',
            'button_text' => 'Campus Gallery',
            'button_link' => 'gallery.php',
        ],
    ];
}

// Popup modal data
$modalNotice = $popupNotice;
if (!$modalNotice) {
    $modalNotice = [
        'title' => 'Important Notice',
        'content' => 'Welcome to Govt. ITI Nawada! Admissions and updates for the new session are posted regularly on our notice board. Check the latest notifications for dates and instructions.',
        'link' => 'notice.php'
    ];
} else {
    $modalNotice['link'] = !empty($modalNotice['attachment_path']) ? '/' . ltrim($modalNotice['attachment_path'], '/') : 'notice.php';
}

$homepageIntegratedHeader = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteName) ?> | Technical Education &amp; Skill Development</title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <link rel="icon" href="<?= htmlspecialchars($siteFavicon) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --navy: #0b1f3a;
            --navy-deep: #071526;
            --navy-soft: #13315c;
            --blue: #1d4ed8;
            --blue-bright: #2563eb;
            --emerald: #059669;
            --emerald-soft: #ecfdf5;
            --gold: #f59e0b;
            --gold-soft: #fffbeb;
            --bg: #f4f7fb;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --shadow-sm: 0 4px 14px rgba(11, 31, 58, 0.05);
            --shadow-md: 0 14px 34px -10px rgba(11, 31, 58, 0.12);
            --shadow-lg: 0 24px 50px -14px rgba(11, 31, 58, 0.22);
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            line-height: 1.6;
            overflow-x: hidden;
        }
        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            color: var(--navy);
            letter-spacing: -0.02em;
        }

        .container {
            max-width: 1260px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Section headers */
        .section-head {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 48px;
        }
        .section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: var(--blue);
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        .section-eyebrow.eyebrow-gold {
            color: #b45309;
            background: #fffbeb;
            border-color: #fde68a;
        }
        .section-eyebrow.eyebrow-emerald {
            color: #047857;
            background: #ecfdf5;
            border-color: #a7f3d0;
        }
        .section-title {
            font-size: clamp(28px, 3.6vw, 40px);
            font-weight: 800;
            color: var(--navy);
            line-height: 1.15;
            margin: 0 0 12px;
        }
        .section-subtitle {
            font-size: 15.5px;
            color: var(--muted);
            line-height: 1.65;
            margin: 0;
        }

        /* Reveal animation (progressive enhancement) */
        .js-reveal .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .js-reveal .reveal.in-view {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            .js-reveal .reveal { opacity: 1; transform: none; transition: none; }
            .notice-scroll ul { animation: none !important; }
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 26px;
            border-radius: 999px;
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--gold) 0%, #ea580c 100%);
            color: #ffffff;
            box-shadow: 0 10px 24px -6px rgba(234, 88, 12, 0.5);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px -8px rgba(234, 88, 12, 0.62);
        }
        .btn-glass {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-2px);
        }
        .btn-navy {
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            color: #ffffff;
            box-shadow: 0 10px 22px -6px rgba(29, 78, 216, 0.35);
        }
        .btn-navy:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -6px rgba(29, 78, 216, 0.45);
        }
        .btn-outline {
            background: #ffffff;
            color: var(--navy);
            border-color: #cbd5e1;
        }
        .btn-outline:hover {
            border-color: var(--blue);
            color: var(--blue);
            transform: translateY(-2px);
        }

        /* ===== 1. HERO SLIDER ===== */
        .hero-section {
            position: relative;
            width: 100%;
            min-height: 580px;
            height: min(76vh, 650px);
            background: var(--navy-deep);
            overflow: hidden;
        }
        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.65s ease, visibility 0.65s ease;
        }
        .hero-slide.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            z-index: 1;
        }
        .hero-slide-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: scale(1.03);
            transition: transform 6s ease;
        }
        .hero-slide.active .hero-slide-img {
            transform: scale(1.08);
        }
        .hero-scrim {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(95deg, rgba(7, 21, 38, 0.90) 0%, rgba(11, 31, 58, 0.68) 48%, rgba(7, 21, 38, 0.28) 100%),
                linear-gradient(180deg, rgba(7, 21, 38, 0.15) 0%, rgba(7, 21, 38, 0.55) 100%);
            z-index: 1;
        }
        .hero-inner {
            position: relative;
            z-index: 2;
            max-width: 1260px;
            height: 100%;
            margin: 0 auto;
            padding: 0 78px 64px;
            display: flex;
            align-items: center;
        }
        .hero-content {
            max-width: 680px;
            color: #ffffff;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(245, 158, 11, 0.18);
            border: 1px solid rgba(252, 211, 77, 0.42);
            color: #fde68a;
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-bottom: 20px;
            backdrop-filter: blur(6px);
        }
        .hero-title {
            font-size: clamp(32px, 4.8vw, 56px);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.08;
            margin: 0 0 18px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        .hero-subtitle {
            font-size: clamp(15px, 1.5vw, 18.5px);
            color: rgba(241, 245, 249, 0.9);
            line-height: 1.6;
            margin: 0 0 30px;
            max-width: 580px;
        }
        .hero-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        /* Hero controls */
        .hero-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 4;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(7, 21, 38, 0.42);
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
            transition: background 0.2s, transform 0.2s;
        }
        .hero-arrow:hover {
            background: rgba(245, 158, 11, 0.9);
            color: #071526;
            border-color: transparent;
        }
        .hero-prev { left: 20px; }
        .hero-next { right: 20px; }
        .hero-dots {
            position: absolute;
            bottom: 84px;
            right: 28px;
            z-index: 4;
            display: flex;
            gap: 10px;
        }
        .hero-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.4);
            border: none;
            cursor: pointer;
            padding: 0;
            transition: width 0.3s ease, background 0.3s ease;
        }
        .hero-dot.active {
            width: 30px;
            background: var(--gold);
        }

        /* ===== 2. FLOATING STATS STRIP ===== */
        .stats-strip {
            position: relative;
            z-index: 5;
            margin-top: -54px;
            padding-bottom: 12px;
        }
        .stats-bar {
            background: #ffffff;
            border-radius: 22px;
            padding: 26px 28px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(226, 232, 240, 0.85);
        }
        .stat-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 6px 12px;
            position: relative;
        }
        .stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -10px;
            top: 12%;
            height: 76%;
            width: 1px;
            background: #e2e8f0;
        }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }
        .stat-icon.navy { background: #eff6ff; color: var(--blue); }
        .stat-icon.gold { background: #fffbeb; color: #d97706; }
        .stat-icon.emerald { background: #ecfdf5; color: var(--emerald); }
        .stat-icon.indigo { background: #eef2ff; color: #4f46e5; }
        .stat-val {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.1;
        }
        .stat-lbl {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
            margin-top: 2px;
        }

        /* ===== 3. ABOUT + LIVE NOTICE BOARD ===== */
        .about-notice-section {
            padding: 76px 0 80px;
        }
        .about-notice-grid {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 32px;
            align-items: stretch;
        }
        .about-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            padding: 40px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .about-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--navy), var(--blue), var(--emerald));
        }
        .about-card h2 {
            font-size: clamp(24px, 2.6vw, 30px);
            font-weight: 800;
            margin: 10px 0 18px;
        }
        .about-copy {
            font-size: 15.5px;
            color: #475569;
            line-height: 1.8;
        }
        .about-copy p { margin-bottom: 14px; }
        .about-pillars {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin: 26px 0 28px;
        }
        .pillar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
        }
        .pillar i {
            color: var(--emerald);
            font-size: 17px;
            flex-shrink: 0;
        }
        .about-footer {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* Notice Board */
        .notice-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .notice-header {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-soft) 100%);
            padding: 20px 24px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .notice-header-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .notice-header-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(245, 158, 11, 0.2);
            color: #fcd34d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }
        .notice-header h3 {
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }
        .notice-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #a7f3d0;
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 3px 10px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .notice-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
            animation: livePulse 1.6s infinite;
        }
        @keyframes livePulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(0.8); }
        }
        .notice-scroll {
            flex: 1;
            min-height: 140px;
            max-height: 310px;
            overflow: hidden;
            position: relative;
            padding: 10px 22px;
        }
        .notice-quick-links {
            padding: 14px 22px 18px;
            border-top: 1px solid #f1f5f9;
            background: #fbfdff;
        }
        .notice-quick-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted);
            margin-bottom: 10px;
        }
        .notice-quick-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .notice-quick-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: var(--navy);
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            transition: border-color 0.2s, color 0.2s, transform 0.2s;
        }
        .notice-quick-link i { color: var(--blue); font-size: 13px; }
        .notice-quick-link:hover {
            border-color: var(--blue);
            color: var(--blue);
            transform: translateY(-1px);
        }
        .notice-scroll.is-scrollable ul {
            animation: noticeScroll 18s linear infinite;
        }
        .notice-scroll:hover ul { animation-play-state: paused; }
        @keyframes noticeScroll {
            0% { transform: translateY(0); }
            100% { transform: translateY(-50%); }
        }
        .notice-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .notice-list li {
            padding: 14px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .notice-list li:last-child { border-bottom: none; }
        .notice-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .notice-date {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--blue);
            background: #eff6ff;
            padding: 2px 9px;
            border-radius: 6px;
        }
        .new-badge {
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 6px;
            letter-spacing: 0.4px;
        }
        .notice-list a {
            color: #1e293b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.45;
            display: block;
            transition: color 0.2s;
        }
        .notice-list a:hover { color: var(--blue); }
        .notice-footer {
            padding: 14px 22px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .notice-footer span {
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
        }
        .notice-footer a {
            font-size: 13px;
            font-weight: 700;
            color: var(--blue);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .notice-footer a:hover { text-decoration: underline; }

        /* ===== 4. TRADES OFFERED ===== */
        .trades-section {
            padding: 84px 0;
            background: #ffffff;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .trade-filters {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin: -18px auto 40px;
        }
        .filter-btn {
            padding: 10px 22px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .filter-btn .count-pill {
            background: #e2e8f0;
            color: #334155;
            font-size: 11.5px;
            padding: 2px 8px;
            border-radius: 999px;
            transition: all 0.2s;
        }
        .filter-btn:hover { border-color: var(--blue); color: var(--blue); }
        .filter-btn.active {
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 8px 20px -6px rgba(29, 78, 216, 0.4);
        }
        .filter-btn.active .count-pill {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .trade-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .trade-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .trade-card.is-hidden { display: none; }
        .trade-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue), var(--emerald));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        .trade-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: #cbd5e1;
        }
        .trade-card:hover::before { transform: scaleX(1); }
        .trade-body {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .trade-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }
        .trade-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
            text-decoration: none;
            transition: all 0.28s ease;
        }
        .trade-card:hover .trade-icon-box:not(.has-img) {
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            color: #ffffff;
            transform: rotate(-4deg) scale(1.05);
        }
        .trade-icon-box img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }
        .trade-duration-badge {
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .badge-2yr {
            background: #eff6ff;
            color: var(--blue);
            border: 1px solid #bfdbfe;
        }
        .badge-1yr {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .trade-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--navy);
            margin: 0 0 8px;
        }
        .trade-desc {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .trade-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
        }
        .trade-btn {
            padding: 12px 10px;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.2s, color 0.2s;
        }
        .trade-btn-syllabus {
            color: #047857;
            border-right: 1px solid #e2e8f0;
        }
        .trade-btn-syllabus:hover {
            background: #ecfdf5;
            color: #065f46;
        }
        .trade-btn-notes { color: #b45309; }
        .trade-btn-notes:hover {
            background: #fffbeb;
            color: #92400e;
        }
        .trades-cta-row {
            text-align: center;
            margin-top: 40px;
        }

        /* ===== 5. VISION, MISSION & PRINCIPAL MESSAGE ===== */
        .leadership-section {
            padding: 84px 0;
            background: linear-gradient(135deg, #071526 0%, #0b1f3a 55%, #13315c 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .leadership-section::before {
            content: '';
            position: absolute;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.14) 0%, transparent 70%);
            top: -180px;
            right: -120px;
            pointer-events: none;
        }
        .leadership-section::after {
            content: '';
            position: absolute;
            width: 440px;
            height: 440px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, transparent 70%);
            bottom: -160px;
            left: -100px;
            pointer-events: none;
        }
        .leadership-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 30px;
            align-items: stretch;
        }
        .principal-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: var(--radius-lg);
            padding: 40px;
            backdrop-filter: blur(8px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .quote-icon {
            font-size: 36px;
            color: var(--gold);
            opacity: 0.9;
            margin-bottom: 18px;
        }
        .principal-card h3 {
            color: #ffffff;
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 16px;
        }
        .principal-text {
            font-size: 15.5px;
            line-height: 1.85;
            color: rgba(241, 245, 249, 0.88);
            margin-bottom: 26px;
        }
        .principal-sign {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }
        .principal-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), #ea580c);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .principal-sign strong {
            display: block;
            color: #ffffff;
            font-size: 15.5px;
        }
        .principal-sign span {
            font-size: 13px;
            color: #fcd34d;
        }
        .vm-stack {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .vm-card {
            flex: 1;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 20px;
            padding: 30px;
            backdrop-filter: blur(8px);
            transition: transform 0.25s ease, background 0.25s ease;
        }
        .vm-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.10);
        }
        .vm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .vm-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }
        .vm-icon.vision { background: rgba(59, 130, 246, 0.2); color: #93c5fd; }
        .vm-icon.mission { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
        .vm-card h4 {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }
        .vm-card p {
            color: rgba(226, 232, 240, 0.85);
            font-size: 14.5px;
            line-height: 1.75;
            margin: 0;
        }

        /* ===== 6. GOVERNMENT INITIATIVES ===== */
        .schemes-section {
            padding: 84px 0;
            background: var(--bg);
        }
        .scheme-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(275px, 1fr));
            gap: 24px;
        }
        .scheme-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .scheme-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: #bfdbfe;
        }
        .scheme-icon-box {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
            transition: transform 0.25s ease;
        }
        .scheme-card:hover .scheme-icon-box { transform: scale(1.06); }
        .scheme-icon-img {
            max-width: 36px;
            max-height: 36px;
            object-fit: contain;
        }
        .scheme-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--navy);
            margin: 0 0 10px;
        }
        .scheme-desc {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.68;
            margin: 0 0 18px;
            flex: 1;
        }
        .scheme-meta {
            display: grid;
            gap: 8px;
            padding-top: 16px;
            border-top: 1px dashed #cbd5e1;
            font-size: 13px;
            color: #475569;
        }
        .scheme-meta-row {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .scheme-meta-row i {
            color: var(--emerald);
            margin-top: 3px;
            font-size: 12px;
        }
        .scheme-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 18px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--blue);
            text-decoration: none;
        }
        .scheme-link:hover { color: var(--navy); text-decoration: underline; }

        /* ===== 7. ACADEMIC STRUCTURE ===== */
        .structure-section {
            padding: 84px 0;
            background: #ffffff;
            border-top: 1px solid var(--border);
        }
        .structure-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 0;
            background: #f8fafc;
            border-radius: 26px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
        }
        .structure-media {
            position: relative;
            min-height: 440px;
            overflow: hidden;
        }
        .structure-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }
        .structure-wrapper:hover .structure-media img { transform: scale(1.05); }
        .ratio-badge {
            position: absolute;
            left: 22px;
            right: 22px;
            bottom: 22px;
            background: rgba(7, 21, 38, 0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 16px;
            padding: 16px 20px;
            color: #ffffff;
        }
        .ratio-labels {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .ratio-labels .prac { color: #6ee7b7; }
        .ratio-labels .theo { color: #fcd34d; }
        .ratio-bar {
            height: 10px;
            border-radius: 999px;
            overflow: hidden;
            display: flex;
            background: rgba(255, 255, 255, 0.15);
        }
        .ratio-bar-prac { width: 70%; background: linear-gradient(90deg, #10b981, #34d399); }
        .ratio-bar-theo { width: 30%; background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .structure-body {
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .structure-body h3 {
            font-size: clamp(24px, 2.5vw, 30px);
            font-weight: 800;
            margin: 10px 0 14px;
        }
        .structure-body p {
            color: #475569;
            font-size: 15.5px;
            line-height: 1.75;
            margin: 0 0 28px;
        }
        .feature-tiles {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        .feature-tile {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transition: transform 0.2s, border-color 0.2s;
        }
        .feature-tile:hover {
            transform: translateY(-2px);
            border-color: #bfdbfe;
        }
        .feature-tile i {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #eff6ff;
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .feature-tile strong {
            display: block;
            font-size: 13.5px;
            color: var(--navy);
            margin-bottom: 2px;
        }
        .feature-tile span {
            font-size: 12.5px;
            color: var(--muted);
            line-height: 1.4;
        }

        /* ===== 8. CAMPUS GALLERY PREVIEW ===== */
        .gallery-preview-section {
            padding: 84px 0;
            background: var(--bg);
        }
        .gallery-bento {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            grid-template-rows: repeat(2, 210px);
            gap: 16px;
        }
        .gallery-tile {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            display: block;
            text-decoration: none;
            background: var(--navy);
        }
        .gallery-tile:first-child { grid-row: span 2; }
        .gallery-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.55s ease;
        }
        .gallery-tile::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 42%, rgba(7, 21, 38, 0.85) 100%);
        }
        .gallery-tile:hover img { transform: scale(1.07); }
        .gallery-caption {
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: 16px;
            z-index: 2;
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .gallery-caption i {
            opacity: 0;
            transform: translateX(-6px);
            transition: all 0.25s ease;
            color: var(--gold);
        }
        .gallery-tile:hover .gallery-caption i {
            opacity: 1;
            transform: translateX(0);
        }

        /* ===== 9. CTA BANNER ===== */
        .cta-section {
            padding: 0 0 84px;
            background: var(--bg);
        }
        .cta-banner {
            background: linear-gradient(125deg, var(--navy-deep) 0%, var(--blue) 60%, #059669 100%);
            border-radius: 26px;
            padding: 52px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            flex-wrap: wrap;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }
        .cta-banner::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            top: -120px;
            right: 120px;
            pointer-events: none;
        }
        .cta-text { max-width: 600px; position: relative; z-index: 1; }
        .cta-text h2 {
            color: #ffffff;
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 800;
            margin: 0 0 10px;
        }
        .cta-text p {
            color: rgba(241, 245, 249, 0.9);
            font-size: 15.5px;
            margin: 0;
        }
        .cta-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        /* ===== POPUP MODAL ===== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(7, 21, 38, 0.68);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            transform: translateY(20px) scale(0.96);
            transition: transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.15);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.35);
            text-align: center;
        }
        .modal-overlay.show .modal-box { transform: translateY(0) scale(1); }
        .modal-top {
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            padding: 28px 24px 22px;
            color: #ffffff;
            position: relative;
        }
        .modal-icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            background: rgba(245, 158, 11, 0.2);
            border: 1px solid rgba(252, 211, 77, 0.4);
            color: #fcd34d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 12px;
        }
        .modal-title {
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            margin: 0;
        }
        .modal-close {
            position: absolute;
            top: 14px;
            right: 16px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .modal-close:hover { background: #ef4444; }
        .modal-body { padding: 26px 30px 30px; }
        .modal-text {
            font-size: 14.5px;
            color: #475569;
            line-height: 1.7;
            margin: 0 0 22px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1080px) {
            .trade-grid { grid-template-columns: repeat(2, 1fr); }
            .gallery-bento { grid-template-columns: repeat(2, 1fr); grid-template-rows: 260px 190px 190px; }
            .gallery-tile:first-child { grid-row: auto; grid-column: span 2; }
        }
        @media (max-width: 960px) {
            .stats-bar { grid-template-columns: repeat(2, 1fr); }
            .stat-item:nth-child(2)::after { display: none; }
            .about-notice-grid { grid-template-columns: 1fr; }
            .leadership-grid { grid-template-columns: 1fr; }
            .structure-wrapper { grid-template-columns: 1fr; }
            .structure-media { min-height: 290px; }
            .structure-body { padding: 34px 28px; }
        }
        @media (max-width: 640px) {
            .hero-section { min-height: 500px; height: auto; }
            .hero-inner { padding: 64px 20px 88px; }
            .hero-arrow { display: none; }
            .hero-dots { right: 50%; transform: translateX(50%); bottom: 68px; }
            .stats-strip { margin-top: -40px; }
            .stats-bar { grid-template-columns: 1fr; padding: 18px; gap: 10px; }
            .stat-item::after { display: none !important; }
            .about-card { padding: 26px 22px; }
            .about-pillars { grid-template-columns: 1fr; }
            .trade-grid { grid-template-columns: 1fr; }
            .principal-card { padding: 28px 22px; }
            .feature-tiles { grid-template-columns: 1fr; }
            .gallery-bento { grid-template-columns: 1fr; grid-template-rows: repeat(5, 210px); }
            .gallery-tile:first-child { grid-column: span 1; }
            .cta-banner { padding: 34px 24px; }
        }
    </style>
    <script>document.documentElement.classList.add('js-reveal');</script>
</head>
<body>

    <?php include 'head-layout.php'; ?>

    <!-- IMPORTANT NOTICE POPUP -->
    <div class="modal-overlay" id="welcomeModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" <?= $popupNotice ? 'data-notice-id="' . htmlspecialchars($popupNotice['id']) . '"' : '' ?>>
        <div class="modal-box">
            <div class="modal-top">
                <button type="button" class="modal-close" id="closeModalBtn" aria-label="Close Notice">&times;</button>
                <div class="modal-icon-circle"><i class="fas fa-bullhorn"></i></div>
                <h3 class="modal-title" id="modalTitle"><?= htmlspecialchars($modalNotice['title']) ?></h3>
            </div>
            <div class="modal-body">
                <p class="modal-text"><?= nl2br(htmlspecialchars($modalNotice['content'])) ?></p>
                <a href="<?= htmlspecialchars($modalNotice['link']) ?>" class="btn btn-navy">
                    <i class="fas fa-arrow-right"></i> <?= $popupNotice ? 'View Notice' : 'View All Notices' ?>
                </a>
            </div>
        </div>
    </div>

    <!-- 1. HERO SHOWCASE SLIDER -->
    <section class="hero-section" id="heroSlider" aria-label="Featured Highlights">
        <?php foreach ($heroSlides as $index => $slide): ?>
        <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>">
            <img
                src="<?= htmlspecialchars($slide['image']) ?>"
                alt="<?= htmlspecialchars($slide['title']) ?>"
                class="hero-slide-img"
                <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
            >
            <div class="hero-scrim" aria-hidden="true"></div>
            <div class="hero-inner">
                <div class="hero-content">
                    <span class="hero-badge"><i class="fas fa-shield-halved"></i> <?= htmlspecialchars($slide['badge']) ?></span>
                    <?php if ($index === 0): ?>
                        <h1 class="hero-title"><?= htmlspecialchars($slide['title']) ?></h1>
                    <?php else: ?>
                        <h2 class="hero-title"><?= htmlspecialchars($slide['title']) ?></h2>
                    <?php endif; ?>
                    <p class="hero-subtitle"><?= htmlspecialchars($slide['subtitle']) ?></p>
                    <div class="hero-actions">
                        <?php if (!empty($slide['button_text']) && !empty($slide['button_link'])): ?>
                            <a href="<?= htmlspecialchars($slide['button_link']) ?>" class="btn btn-primary">
                                <?= htmlspecialchars($slide['button_text']) ?> <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php else: ?>
                            <a href="#trades" class="btn btn-primary">
                                Explore Trades <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($slide['button_link']) && stripos($slide['button_link'], 'notice') !== false): ?>
                        <a href="#trades" class="btn btn-glass">
                            <i class="fas fa-wrench"></i> Explore Trades
                        </a>
                        <?php else: ?>
                        <a href="notice.php" class="btn btn-glass">
                            <i class="fas fa-bell"></i> Latest Notices
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (count($heroSlides) > 1): ?>
        <button type="button" class="hero-arrow hero-prev" id="heroPrev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
        <button type="button" class="hero-arrow hero-next" id="heroNext" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
        <div class="hero-dots" id="heroDots" role="tablist" aria-label="Slide selector">
            <?php foreach ($heroSlides as $index => $slide): ?>
            <button type="button" class="hero-dot <?= $index === 0 ? 'active' : '' ?>" data-slide="<?= $index ?>" aria-label="Go to slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <!-- 2. FLOATING STATS STRIP -->
    <section class="stats-strip" aria-label="Key Highlights">
        <div class="container">
            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-icon gold"><i class="fas fa-landmark"></i></div>
                    <div>
                        <div class="stat-val">1964</div>
                        <div class="stat-lbl">Year Established</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon navy"><i class="fas fa-tools"></i></div>
                    <div>
                        <div class="stat-val"><?= $totalTradesCount ?: 12 ?>+</div>
                        <div class="stat-lbl">NCVT Affiliated Trades</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon emerald"><i class="fas fa-gears"></i></div>
                    <div>
                        <div class="stat-val">70%</div>
                        <div class="stat-lbl">Practical Workshop Focus</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon indigo"><i class="fas fa-certificate"></i></div>
                    <div>
                        <div class="stat-val">DGT</div>
                        <div class="stat-lbl">Govt. of Bihar Certified</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. ABOUT + LIVE NOTICE BOARD -->
    <section class="about-notice-section">
        <div class="container">
            <div class="about-notice-grid">
                <div class="about-card reveal">
                    <div>
                        <span class="section-eyebrow"><i class="fas fa-school"></i> About Our Institute</span>
                        <h2><?= htmlspecialchars($aboutSection['title'] ?? 'About Govt. ITI Nawada') ?></h2>
                        <div class="about-copy">
                            <?php if ($aboutSection && !empty($aboutSection['content'])): ?>
                                <?= nl2br(htmlspecialchars_decode($aboutSection['content'])) ?>
                            <?php else: ?>
                                <p>
                                    Govt. ITI Nawada is a premier vocational training institute under the
                                    <strong>Department of Labour &amp; Employment, Govt. of Bihar</strong>, established in <strong>1964</strong>.
                                </p>
                                <p>
                                    Affiliated with the <strong>National Council for Vocational Training (NCVT)</strong>, the institute equips students with hands-on technical expertise, workshop discipline, and employability skills for modern industries.
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="about-pillars">
                            <div class="pillar"><i class="fas fa-check-circle"></i> NCVT Recognized</div>
                            <div class="pillar"><i class="fas fa-check-circle"></i> Modern Workshops</div>
                            <div class="pillar"><i class="fas fa-check-circle"></i> Placement Ready</div>
                        </div>
                    </div>

                    <div class="about-footer">
                        <a href="about.php" class="btn btn-navy">Learn More About Us <i class="fas fa-arrow-right"></i></a>
                        <a href="contact.php" class="btn btn-outline"><i class="fas fa-phone-alt"></i> Visit Campus</a>
                    </div>
                </div>

                <aside class="notice-card reveal" aria-label="Latest Notifications">
                    <div class="notice-header">
                        <div class="notice-header-title">
                            <div class="notice-header-icon"><i class="fas fa-bell"></i></div>
                            <h3>Notifications</h3>
                        </div>
                        <span class="notice-live-pill"><span class="notice-live-dot"></span> Live</span>
                    </div>

                    <div class="notice-scroll <?= count($homepageNotices) > 4 ? 'is-scrollable' : '' ?>">
                        <ul class="notice-list">
                            <?php if (empty($homepageNotices)): ?>
                                <li>
                                    <div class="notice-meta"><span class="notice-date">Info</span></div>
                                    <a href="notice.php">No new notifications at the moment. Check back soon for admission &amp; exam updates.</a>
                                </li>
                            <?php else: ?>
                                <?php
                                // Duplicate list items only when auto-scrolling for a seamless loop
                                $renderNotices = count($homepageNotices) > 4 ? array_merge($homepageNotices, $homepageNotices) : $homepageNotices;
                                foreach ($renderNotices as $notice):
                                    $noticeUrl = !empty($notice['attachment_path']) ? '/' . ltrim($notice['attachment_path'], '/') : 'notice.php';
                                ?>
                                <li>
                                    <div class="notice-meta">
                                        <span class="notice-date"><i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($notice['publish_date'])) ?></span>
                                        <?php if (!empty($notice['is_new'])): ?>
                                            <span class="new-badge">NEW</span>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= htmlspecialchars($noticeUrl) ?>">
                                        <?= htmlspecialchars($notice['title']) ?>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <?php if (count($homepageNotices) < 4): ?>
                    <div class="notice-quick-links">
                        <div class="notice-quick-label">Quick Student Access</div>
                        <div class="notice-quick-grid">
                            <a href="trade.php" class="notice-quick-link"><i class="fas fa-book-open"></i> Trade Syllabus</a>
                            <a href="testpage.php" class="notice-quick-link"><i class="fas fa-laptop-code"></i> CBT Mock Test</a>
                            <a href="gallery.php" class="notice-quick-link"><i class="fas fa-images"></i> Campus Gallery</a>
                            <a href="https://vidyaflow.apdigi.in/login" target="_blank" rel="noopener noreferrer" class="notice-quick-link"><i class="fas fa-user-graduate"></i> Student Portal</a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="notice-footer">
                        <span>Hover to pause updates</span>
                        <a href="notice.php">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- 4. TRADES OFFERED -->
    <section class="trades-section" id="trades">
        <div class="container">
            <div class="section-head reveal">
                <span class="section-eyebrow eyebrow-emerald"><i class="fas fa-wrench"></i> Skill Programs</span>
                <h2 class="section-title">NCVT Trades Offered</h2>
                <p class="section-subtitle">Choose from our government-certified 2-year engineering and 1-year technical trades crafted for direct employability and higher apprenticeship.</p>
            </div>

            <?php if (empty($trades)): ?>
                <div style="text-align:center; padding:40px; color:#64748b; background:#f8fafc; border-radius:16px; border:1px dashed #cbd5e1;">
                    <i class="fas fa-tools" style="font-size:32px; color:#94a3b8; margin-bottom:10px;"></i>
                    <p style="margin:0;">Trades will appear here once configured in the admin panel.</p>
                </div>
            <?php else: ?>
                <div class="trade-filters" role="tablist" aria-label="Filter trades by duration">
                    <button type="button" class="filter-btn active" data-filter="all">
                        All Trades <span class="count-pill"><?= count($trades) ?></span>
                    </button>
                    <?php if (!empty($twoYearTrades)): ?>
                    <button type="button" class="filter-btn" data-filter="2yr">
                        2-Year Trades <span class="count-pill"><?= count($twoYearTrades) ?></span>
                    </button>
                    <?php endif; ?>
                    <?php if (!empty($oneYearTrades)): ?>
                    <button type="button" class="filter-btn" data-filter="1yr">
                        1-Year Trades <span class="count-pill"><?= count($oneYearTrades) ?></span>
                    </button>
                    <?php endif; ?>
                </div>

                <div class="trade-grid" id="tradeGrid">
                    <?php foreach ($trades as $trade):
                        $isTwoYear = stripos($trade['duration'] ?? '', '2 Year') !== false;
                        $filterGroup = $isTwoYear ? '2yr' : '1yr';
                        $durationLabel = !empty($trade['duration']) ? $trade['duration'] : ($isTwoYear ? '2 Years' : '1 Year');
                        $iconImagePath = !empty($trade['icon_image']) ? __DIR__ . '/' . ltrim($trade['icon_image'], '/') : '';
                        $hasIconImg = !empty($trade['icon_image']) && file_exists($iconImagePath);
                        $iconClass = !empty($trade['icon']) ? $trade['icon'] : 'fa-cogs';
                        if (strpos($iconClass, 'fa-') !== 0) $iconClass = 'fa-' . $iconClass;
                        $pageLink = !empty($trade['page_link']) ? $trade['page_link'] : 'trade.php';
                        $pdfLink = !empty($trade['pdf_link']) ? $trade['pdf_link'] : 'trade.php';
                        $notesLink = !empty($trade['notes_link']) ? $trade['notes_link'] : 'trade.php';
                    ?>
                    <article class="trade-card reveal" data-group="<?= $filterGroup ?>">
                        <div class="trade-body">
                            <div class="trade-top">
                                <a href="<?= htmlspecialchars($pageLink) ?>" class="trade-icon-box <?= $hasIconImg ? 'has-img' : '' ?>" aria-label="<?= htmlspecialchars($trade['name']) ?>">
                                    <?php if ($hasIconImg): ?>
                                        <img src="/<?= htmlspecialchars(ltrim($trade['icon_image'], '/')) ?>" alt="<?= htmlspecialchars($trade['name']) ?> Icon">
                                    <?php else: ?>
                                        <i class="fas <?= htmlspecialchars($iconClass) ?>"></i>
                                    <?php endif; ?>
                                </a>
                                <span class="trade-duration-badge <?= $isTwoYear ? 'badge-2yr' : 'badge-1yr' ?>">
                                    <i class="far fa-clock"></i> <?= htmlspecialchars($durationLabel) ?>
                                </span>
                            </div>
                            <h3 class="trade-title"><?= htmlspecialchars($trade['name']) ?></h3>
                            <p class="trade-desc"><?= htmlspecialchars($trade['description'] ?: 'Hands-on NCVT technical training with modern workshop facilities and industry-aligned curriculum.') ?></p>
                        </div>
                        <div class="trade-actions">
                            <a href="<?= htmlspecialchars($pdfLink) ?>" class="trade-btn trade-btn-syllabus">
                                <i class="fas fa-book-open"></i> Syllabus
                            </a>
                            <a href="<?= htmlspecialchars($notesLink) ?>" class="trade-btn trade-btn-notes">
                                <i class="fas fa-file-lines"></i> Notes
                            </a>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>

                <div class="trades-cta-row">
                    <a href="trade.php" class="btn btn-outline">View Complete Trade Directory <i class="fas fa-arrow-right"></i></a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 5. PRINCIPAL MESSAGE + VISION & MISSION -->
    <section class="leadership-section">
        <div class="container">
            <div class="leadership-grid">
                <div class="principal-card reveal">
                    <div>
                        <i class="fas fa-quote-left quote-icon"></i>
                        <h3><?= htmlspecialchars($principalMessage['title'] ?? "Principal's Message") ?></h3>
                        <p class="principal-text">
                            <?php if ($principalMessage && !empty($principalMessage['content'])): ?>
                                <?= nl2br(htmlspecialchars(strip_tags(htmlspecialchars_decode($principalMessage['content'])))) ?>
                            <?php else: ?>
                                Welcome to Govt. ITI Nawada. Our commitment is to transform aspiring youth into skilled, confident, and employable technicians. With dedicated instructors, updated laboratories, and a disciplined learning environment, we prepare our trainees not just for exams, but for lifelong careers in industry and entrepreneurship.
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="principal-sign">
                        <div class="principal-avatar"><i class="fas fa-user-tie"></i></div>
                        <div>
                            <strong>Principal</strong>
                            <span><?= htmlspecialchars($siteName) ?>, Bihar</span>
                        </div>
                    </div>
                </div>

                <div class="vm-stack">
                    <div class="vm-card reveal">
                        <div class="vm-head">
                            <div class="vm-icon vision"><i class="fas fa-eye"></i></div>
                            <h4><?= htmlspecialchars($visionSection['title'] ?? 'Our Vision') ?></h4>
                        </div>
                        <p>
                            <?php if ($visionSection && !empty($visionSection['content'])): ?>
                                <?= nl2br(htmlspecialchars(strip_tags(htmlspecialchars_decode($visionSection['content'])))) ?>
                            <?php else: ?>
                                To be a center of excellence in vocational education and skill development, producing globally competitive technicians who drive Bihar's industrial and economic growth.
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="vm-card reveal">
                        <div class="vm-head">
                            <div class="vm-icon mission"><i class="fas fa-bullseye"></i></div>
                            <h4><?= htmlspecialchars($missionSection['title'] ?? 'Our Mission') ?></h4>
                        </div>
                        <p>
                            <?php if ($missionSection && !empty($missionSection['content'])): ?>
                                <?= nl2br(htmlspecialchars(strip_tags(htmlspecialchars_decode($missionSection['content'])))) ?>
                            <?php else: ?>
                                To deliver NCVT-compliant hands-on training combining 70% practical workshop experience with industry partnerships, digital literacy, and holistic employability skills.
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. GOVERNMENT INITIATIVES -->
    <section class="schemes-section">
        <div class="container">
            <div class="section-head reveal">
                <span class="section-eyebrow eyebrow-gold"><i class="fas fa-hands-helping"></i> Public Schemes</span>
                <h2 class="section-title">Government Initiatives</h2>
                <p class="section-subtitle">Empowering learners and artisans through flagship State and Central Government skill development programs hosted at our campus.</p>
            </div>

            <div class="scheme-grid">
                <?php if (!empty($schemes)): ?>
                    <?php foreach ($schemes as $scheme):
                        $schemeIconPath = !empty($scheme['icon_image']) ? __DIR__ . '/' . ltrim($scheme['icon_image'], '/') : '';
                        $hasSchemeImg = !empty($scheme['icon_image']) && file_exists($schemeIconPath);
                        $schemeIconClass = !empty($scheme['icon']) ? $scheme['icon'] : 'fa-award';
                        if (strpos($schemeIconClass, 'fa-') !== 0) $schemeIconClass = 'fa-' . $schemeIconClass;
                    ?>
                    <article class="scheme-card reveal">
                        <div class="scheme-icon-box">
                            <?php if ($hasSchemeImg): ?>
                                <img src="/<?= htmlspecialchars(ltrim($scheme['icon_image'], '/')) ?>" alt="<?= htmlspecialchars($scheme['name']) ?> Icon" class="scheme-icon-img">
                            <?php else: ?>
                                <i class="fas <?= htmlspecialchars($schemeIconClass) ?>"></i>
                            <?php endif; ?>
                        </div>
                        <h3 class="scheme-title"><?= htmlspecialchars($scheme['name']) ?></h3>
                        <p class="scheme-desc"><?= nl2br(htmlspecialchars($scheme['description'] ?? '')) ?></p>

                        <?php if (!empty($scheme['eligibility']) || !empty($scheme['benefits'])): ?>
                        <div class="scheme-meta">
                            <?php if (!empty($scheme['eligibility'])): ?>
                            <div class="scheme-meta-row"><i class="fas fa-user-check"></i><span><strong>Eligibility:</strong> <?= htmlspecialchars($scheme['eligibility']) ?></span></div>
                            <?php endif; ?>
                            <?php if (!empty($scheme['benefits'])): ?>
                            <div class="scheme-meta-row"><i class="fas fa-certificate"></i><span><strong>Benefits:</strong> <?= htmlspecialchars($scheme['benefits']) ?></span></div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($scheme['link'])): ?>
                        <a href="<?= htmlspecialchars($scheme['link']) ?>" class="scheme-link">Learn More <i class="fas fa-arrow-right"></i></a>
                        <?php endif; ?>
                    </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <article class="scheme-card reveal">
                        <div class="scheme-icon-box"><i class="fas fa-laptop-house"></i></div>
                        <h3 class="scheme-title">KYP (BSDM)</h3>
                        <p class="scheme-desc">Kushal Yuva Program: 240 hours of training in IT Literacy, Language Skills, and Soft Skills by Govt. of Bihar.</p>
                        <div class="scheme-meta">
                            <div class="scheme-meta-row"><i class="fas fa-clock"></i><span><strong>Duration:</strong> 3 Months • 30 Seats</span></div>
                            <div class="scheme-meta-row"><i class="fas fa-user-check"></i><span><strong>Eligibility:</strong> 10th Pass</span></div>
                        </div>
                    </article>
                    <article class="scheme-card reveal">
                        <div class="scheme-icon-box"><i class="fas fa-solar-panel"></i></div>
                        <h3 class="scheme-title">PM Surya Ghar Yojana</h3>
                        <p class="scheme-desc">Promoting rooftop solar installations with hands-on Solar Technician skill certification training.</p>
                        <div class="scheme-meta">
                            <div class="scheme-meta-row"><i class="fas fa-clock"></i><span><strong>Duration:</strong> 5 Days • 25 Seats</span></div>
                            <div class="scheme-meta-row"><i class="fas fa-user-check"></i><span><strong>Eligibility:</strong> ITI Pass</span></div>
                        </div>
                    </article>
                    <article class="scheme-card reveal">
                        <div class="scheme-icon-box"><i class="fas fa-hammer"></i></div>
                        <h3 class="scheme-title">PM Vishwakarma</h3>
                        <p class="scheme-desc">Financial aid, modern toolkit incentives, and skill up-gradation for traditional craftspeople and artisans.</p>
                        <div class="scheme-meta">
                            <div class="scheme-meta-row"><i class="fas fa-clock"></i><span><strong>Duration:</strong> 1 Month • 20 Seats</span></div>
                            <div class="scheme-meta-row"><i class="fas fa-certificate"></i><span><strong>Certificate:</strong> PM Vishwakarma + Toolkit Grant</span></div>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 7. ACADEMIC STRUCTURE -->
    <section class="structure-section">
        <div class="container">
            <div class="structure-wrapper reveal">
                <div class="structure-media">
                    <img src="/pic/mainentry.png" alt="Govt. ITI Nawada Campus and Training Facilities" loading="lazy">
                    <div class="ratio-badge">
                        <div class="ratio-labels">
                            <span class="prac"><i class="fas fa-wrench"></i> 70% Practical Training</span>
                            <span class="theo"><i class="fas fa-book"></i> 30% Theory</span>
                        </div>
                        <div class="ratio-bar">
                            <div class="ratio-bar-prac"></div>
                            <div class="ratio-bar-theo"></div>
                        </div>
                    </div>
                </div>

                <div class="structure-body">
                    <span class="section-eyebrow"><i class="fas fa-graduation-cap"></i> Academic Structure</span>
                    <h3>DGT-Compliant Methodology &amp; Curriculum</h3>
                    <p>
                        Our academic framework strictly follows DGT, New Delhi guidelines, balancing 70% workshop practicals with 30% core theory so every graduate leaves ready for Industry 4.0 jobs.
                    </p>
                    <div class="feature-tiles">
                        <div class="feature-tile">
                            <i class="fas fa-fingerprint"></i>
                            <div>
                                <strong>Biometric Attendance</strong>
                                <span>Transparent BAS tracking for trainees &amp; staff.</span>
                            </div>
                        </div>
                        <div class="feature-tile">
                            <i class="fas fa-screwdriver-wrench"></i>
                            <div>
                                <strong>Daily Workshop Practice</strong>
                                <span>Real job works on industry-grade machines.</span>
                            </div>
                        </div>
                        <div class="feature-tile">
                            <i class="fas fa-desktop"></i>
                            <div>
                                <strong>IT &amp; Employability Lab</strong>
                                <span>Digital literacy, communication &amp; soft skills.</span>
                            </div>
                        </div>
                        <div class="feature-tile">
                            <i class="fas fa-laptop-code"></i>
                            <div>
                                <strong>Monthly CBT Mock Tests</strong>
                                <span>Exam-ready online practice assessments.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. CAMPUS LIFE / GALLERY PREVIEW -->
    <section class="gallery-preview-section">
        <div class="container">
            <div class="section-head reveal">
                <span class="section-eyebrow"><i class="fas fa-camera"></i> Campus Life</span>
                <h2 class="section-title">Inside Govt. ITI Nawada</h2>
                <p class="section-subtitle">Highlights from our campus infrastructure, workshops, convocation ceremonies, and student achievements.</p>
            </div>

            <div class="gallery-bento reveal">
                <?php foreach ($galleryPreview as $item):
                    $imgUrl = $item['image_path'][0] === '/' ? $item['image_path'] : '/' . $item['image_path'];
                ?>
                <a href="gallery.php" class="gallery-tile">
                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($item['title'] ?: 'Campus Photo') ?>" loading="lazy">
                    <div class="gallery-caption">
                        <span><?= htmlspecialchars($item['title'] ?: 'Campus Highlight') ?></span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <div class="trades-cta-row">
                <a href="gallery.php" class="btn btn-navy"><i class="fas fa-images"></i> Explore Full Gallery</a>
            </div>
        </div>
    </section>

    <!-- 9. STUDENT CTA BANNER -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-banner reveal">
                <div class="cta-text">
                    <h2>Ready to Launch Your Technical Career?</h2>
                    <p>Practice online CBT mock tests, access your student portal, or reach out to our institute office for admission and trade guidance.</p>
                </div>
                <div class="cta-buttons">
                    <a href="testpage.php" class="btn btn-primary"><i class="fas fa-laptop-code"></i> CBT Mock Test</a>
                    <a href="https://vidyaflow.apdigi.in/login" target="_blank" rel="noopener noreferrer" class="btn btn-glass"><i class="fas fa-right-to-bracket"></i> Student Login</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        // Hero Slider Controls
        (function () {
            const slider = document.getElementById('heroSlider');
            if (!slider) return;
            const slides = slider.querySelectorAll('.hero-slide');
            const dots = slider.querySelectorAll('.hero-dot');
            const prevBtn = document.getElementById('heroPrev');
            const nextBtn = document.getElementById('heroNext');
            if (slides.length <= 1) return;

            let idx = 0;
            let timer = null;

            function goTo(newIdx) {
                slides[idx].classList.remove('active');
                if (dots[idx]) dots[idx].classList.remove('active');
                idx = (newIdx + slides.length) % slides.length;
                slides[idx].classList.add('active');
                if (dots[idx]) dots[idx].classList.add('active');
            }

            function startAuto() {
                stopAuto();
                timer = setInterval(() => goTo(idx + 1), 6000);
            }
            function stopAuto() {
                if (timer) clearInterval(timer);
            }

            if (prevBtn) prevBtn.addEventListener('click', () => { goTo(idx - 1); startAuto(); });
            if (nextBtn) nextBtn.addEventListener('click', () => { goTo(idx + 1); startAuto(); });
            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    goTo(parseInt(dot.dataset.slide, 10));
                    startAuto();
                });
            });

            slider.addEventListener('mouseenter', stopAuto);
            slider.addEventListener('mouseleave', startAuto);
            startAuto();
        })();

        // Interactive Trade Filter Tabs
        (function () {
            const buttons = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('#tradeGrid .trade-card');
            if (!buttons.length || !cards.length) return;

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    buttons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const filter = btn.dataset.filter;
                    cards.forEach(card => {
                        if (filter === 'all' || card.dataset.group === filter) {
                            card.classList.remove('is-hidden');
                        } else {
                            card.classList.add('is-hidden');
                        }
                    });
                });
            });
        })();

        // Scroll Reveal Observer
        (function () {
            const items = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window) || !items.length) {
                items.forEach(el => el.classList.add('in-view'));
                return;
            }
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
            items.forEach(el => observer.observe(el));
        })();

        // Important Notice Modal
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('welcomeModal');
            const closeBtn = document.getElementById('closeModalBtn');
            if (!modal || !closeBtn) return;

            const noticeId = modal.dataset.noticeId;
            const storageKey = noticeId ? `popupNoticeShown_${noticeId}` : 'welcomeModalShown';

            setTimeout(() => {
                if (!sessionStorage.getItem(storageKey)) {
                    modal.classList.add('show');
                    sessionStorage.setItem(storageKey, 'true');
                }
            }, 900);

            const closeModal = () => modal.classList.remove('show');
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
        });
    </script>
</body>
</html>
