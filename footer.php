<?php
$footerEmail = function_exists('getSetting') ? getSetting('contact_email', 'govtitinawada@gmail.com') : 'govtitinawada@gmail.com';
$footerPhone = function_exists('getSetting') ? getSetting('contact_phone', '+91 XXXXXXXXXX') : '+91 XXXXXXXXXX';
$footerAddress = function_exists('getSetting') ? getSetting('contact_address', 'Govt. ITI College Campus, Near Main Road, Nawada, Bihar - 805110') : 'Govt. ITI College Campus, Near Main Road, Nawada, Bihar - 805110';
$footerSiteName = isset($siteInfo['name']) && $siteInfo['name'] ? $siteInfo['name'] : 'Govt. ITI Nawada';
$footerFb = function_exists('getSetting') ? getSetting('social_facebook', 'https://www.facebook.com/profile.php?id=61597570225343') : 'https://www.facebook.com/profile.php?id=61597570225343';
$footerTw = function_exists('getSetting') ? getSetting('social_twitter', '') : '';
$footerIg = function_exists('getSetting') ? getSetting('social_instagram', '') : '';
$footerYt = function_exists('getSetting') ? getSetting('social_youtube', '') : '';
if (empty($footerFb)) $footerFb = 'https://www.facebook.com/profile.php?id=61597570225343';
?>
<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-col footer-brand-col">
            <div class="footer-brand">
                <img src="/pic/kaushalb.png" alt="<?= htmlspecialchars($footerSiteName) ?>" class="footer-logo">
                <div>
                    <div class="footer-brand-name"><?= htmlspecialchars($footerSiteName) ?></div>
                    <div class="footer-brand-sub">NCVT Affiliated • Est. 1964</div>
                </div>
            </div>
            <p class="footer-text">
                Government Industrial Training Institute, Nawada is dedicated to providing quality technical education, workshop training, and skill development to empower Bihar's youth for industry careers.
            </p>
            <div class="social-icons">
                <a href="<?= htmlspecialchars($footerFb) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="<?= $footerTw ? htmlspecialchars($footerTw) : '#' ?>" <?= $footerTw ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="<?= $footerIg ? htmlspecialchars($footerIg) : '#' ?>" <?= $footerIg ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="<?= $footerYt ? htmlspecialchars($footerYt) : '#' ?>" <?= $footerYt ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3 class="footer-heading">Quick Links</h3>
            <ul class="footer-links">
                <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Institute</a></li>
                <li><a href="trade.php"><i class="fas fa-chevron-right"></i> NCVT Trades &amp; Syllabus</a></li>
                <li><a href="notice.php"><i class="fas fa-chevron-right"></i> Latest Notices</a></li>
                <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Campus Gallery</a></li>
                <li><a href="testpage.php"><i class="fas fa-chevron-right"></i> CBT Mock Test Portal</a></li>
                <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact &amp; Helpdesk</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3 class="footer-heading">Reach Us</h3>
            <div class="contact-row">
                <span class="contact-icon-wrap"><i class="fas fa-map-marker-alt"></i></span>
                <span><?= nl2br(htmlspecialchars($footerAddress)) ?></span>
            </div>
            <?php if (!empty($footerPhone) && strpos($footerPhone, 'XXXX') === false): ?>
            <div class="contact-row">
                <span class="contact-icon-wrap"><i class="fas fa-phone-alt"></i></span>
                <span><?= htmlspecialchars($footerPhone) ?></span>
            </div>
            <?php endif; ?>
            <div class="contact-row">
                <span class="contact-icon-wrap"><i class="fas fa-envelope"></i></span>
                <a href="mailto:<?= htmlspecialchars($footerEmail) ?>" class="footer-contact-link"><?= htmlspecialchars($footerEmail) ?></a>
            </div>
            <div class="contact-row">
                <span class="contact-icon-wrap"><i class="fas fa-clock"></i></span>
                <span>Mon – Sat: 10:00 AM – 05:00 PM</span>
            </div>
        </div>

        <div class="footer-col">
            <h3 class="footer-heading">Find on Map</h3>
            <div class="map-container">
                <iframe
                    title="Govt. ITI Nawada Location Map"
                    src="https://www.google.com/maps?q=Govt%20ITI%20Nawada%20Bihar&output=embed"
                    width="100%"
                    height="185"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </div>

    </div>

    <div class="footer-bottom-wrap">
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> <?= htmlspecialchars($footerSiteName) ?>. All Rights Reserved.</p>
            <p>Designed &amp; Developed by Prakash &amp; <a href="https://apdigi.in" target="_blank" rel="noopener noreferrer">APDigi</a>.</p>
        </div>
    </div>

    <style>
        .site-footer {
            background: linear-gradient(180deg, #0b1f3a 0%, #071526 100%);
            color: #e2e8f0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            margin-top: auto;
            border-top: 4px solid #f59e0b;
        }
        .footer-container {
            display: grid;
            grid-template-columns: 1.35fr 0.9fr 1.1fr 1.15fr;
            max-width: 1260px;
            margin: 0 auto;
            padding: 64px 24px 48px;
            gap: 38px;
        }
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        .footer-logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            padding: 4px;
            object-fit: contain;
        }
        .footer-brand-name {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
        }
        .footer-brand-sub {
            font-size: 11px;
            color: #fcd34d;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-top: 2px;
        }
        .footer-heading {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 22px;
            position: relative;
            padding-bottom: 10px;
            letter-spacing: 0.2px;
        }
        .footer-heading::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 42px;
            height: 3px;
            border-radius: 2px;
            background: linear-gradient(90deg, #f59e0b, #10b981);
        }
        .footer-text {
            font-size: 14px;
            line-height: 1.7;
            color: rgba(226, 232, 240, 0.78);
            margin-bottom: 22px;
        }
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-links li { margin-bottom: 11px; }
        .footer-links a {
            color: rgba(226, 232, 240, 0.82);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s, transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .footer-links a i {
            font-size: 10px;
            color: #f59e0b;
            transition: transform 0.2s;
        }
        .footer-links a:hover {
            color: #ffffff;
            transform: translateX(4px);
        }
        .contact-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
            font-size: 14px;
            line-height: 1.55;
            color: rgba(226, 232, 240, 0.84);
        }
        .contact-icon-wrap {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: rgba(245, 158, 11, 0.14);
            color: #fcd34d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 12px;
            margin-top: 1px;
        }
        .footer-contact-link {
            color: rgba(226, 232, 240, 0.88);
            text-decoration: none;
            transition: color 0.2s;
            word-break: break-word;
        }
        .footer-contact-link:hover { color: #fcd34d; }
        .social-icons {
            display: flex;
            gap: 10px;
        }
        .social-icons a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 38px;
            height: 38px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .social-icons a:hover {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #071526;
            transform: translateY(-3px);
        }
        .map-container {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
        }
        .map-container iframe { display: block; }
        .footer-bottom-wrap {
            background: rgba(0, 0, 0, 0.28);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .footer-bottom {
            max-width: 1260px;
            margin: 0 auto;
            padding: 18px 24px;
            font-size: 13px;
            color: rgba(226, 232, 240, 0.68);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .footer-bottom a {
            color: #fcd34d;
            text-decoration: none;
            font-weight: 600;
        }
        .footer-bottom a:hover { text-decoration: underline; }
        @media (max-width: 1024px) {
            .footer-container { grid-template-columns: repeat(2, 1fr); gap: 32px; }
        }
        @media (max-width: 640px) {
            .footer-container { grid-template-columns: 1fr; padding: 44px 20px 32px; gap: 28px; }
            .footer-bottom { flex-direction: column; text-align: center; }
        }
    </style>
</footer>
