<?php
// Enable Varnish/Browser Caching
header('Cache-Control: public, max-age=300, s-maxage=600');

require_once 'config/database.php';
require_once 'includes/functions.php';

$pdo = getDBConnection();
$siteInfo = getSiteInfo();

// Fetch About Section
$aboutSection = getSection('about');

include 'head-layout.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?= h($siteInfo['name']) ?></title>
    <style>
        .page-header {
            background: linear-gradient(135deg, #0f4c81 0%, #0a3a5c 100%);
            padding: 60px 0;
            color: #fff;
            text-align: center;
        }
        .page-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .breadcrumb {
            font-size: 14px;
            opacity: 0.8;
        }
        .breadcrumb a {
            color: #fff;
            text-decoration: underline;
        }
        .content-section {
            padding: 60px 0;
            background: #fff;
        }
        .content-body {
            font-size: 16px;
            line-height: 1.8;
            color: #334155;
            max-width: 900px;
            margin: 0 auto;
        }
        .content-body h2 {
            font-size: 24px;
            color: #0f4c81;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: 700;
        }
        .content-body h3 {
            font-size: 20px;
            color: #1fa67a;
            margin-top: 25px;
            margin-bottom: 12px;
            font-weight: 600;
        }
        .content-body p {
            margin-bottom: 20px;
        }
        .content-body ul {
            margin-bottom: 20px;
            padding-left: 20px;
            list-style: disc;
        }
        .content-body li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

    <section class="page-header">
        <div class="container">
            <h1 class="page-title"><?= h($aboutSection['title'] ?? 'About Us') ?></h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a> / About Us
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <div class="content-body">
                <?php if ($aboutSection): ?>
                    <!-- Prefer full_content, fallback to regular content -->
                    <?php 
                        $content = !empty($aboutSection['full_content']) ? $aboutSection['full_content'] : $aboutSection['content'];
                        echo nl2br($content); 
                    ?>
                <?php else: ?>
                    <p>Content not available.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

</body>
</html>
