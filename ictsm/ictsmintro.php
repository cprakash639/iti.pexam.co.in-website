<?php
/**
 * Trade Intro Page (ICTSM)
 * Fetches content from database
 */

require_once __DIR__ . '/../config/database.php';

$pdo = getDBConnection();

// Get trade slug from URL or default to ICTSM
$tradeSlug = isset($_GET['trade']) ? $_GET['trade'] : 'ictsm';

// Fetch trade page data
$stmt = $pdo->prepare("SELECT * FROM trade_pages WHERE trade_slug = ? AND is_active = 1");
$stmt->execute([$tradeSlug]);
$tradePage = $stmt->fetch();

// If not found, show default ICTSM content (fallback)
if (!$tradePage) {
    // Fallback to hardcoded content for backwards compatibility
    $tradePage = [
        'trade_name' => 'ICTSM',
        'header_title' => 'Information & Communication Technology System Maintenance (ICTSM)',
        'header_subtitle' => 'NCVT',
        'intro_text' => 'ICTSM is a two-year NCVT trade that focuses on computer hardware, software, networking, and IT system maintenance. The course is designed to build strong technical foundations in the first year and advanced system and network skills in the second year, preparing students for IT support, hardware technician, and system maintenance roles.'
    ];
    $yearContents = [];
    $infoBoxes = [];
} else {
    // Fetch year content
    $stmt = $pdo->prepare("SELECT * FROM trade_year_content WHERE trade_page_id = ? ORDER BY year ASC");
    $stmt->execute([$tradePage['id']]);
    $yearContents = $stmt->fetchAll();

    // Fetch info boxes
    $stmt = $pdo->prepare("SELECT * FROM trade_info_boxes WHERE trade_page_id = ? ORDER BY display_order ASC");
    $stmt->execute([$tradePage['id']]);
    $infoBoxes = $stmt->fetchAll();
}

include __DIR__ . '/../head-layout.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($tradePage['trade_name']) ?> Theory | 1st & 2nd Year</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
            color: #333;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        h2 {
            color: #d35400;
            border-bottom: 2px solid #d35400;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        h3 {
            color: #2980b9;
            margin-top: 20px;
        }
        ul {
            list-style-type: square;
            margin-left: 20px;
        }
        li {
            margin-bottom: 8px;
        }
        strong {
            font-weight: bold;
            color: #000;
        }
    .two-part {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 20px;
  }
  .box {
    background: #f8fafc;
    border-left: 5px solid #0f766e;
    padding: 20px;
    border-radius: 8px;
  }
  .box h3, .box h2 {
    color: #0f766e;
    margin-bottom: 10px;
  }
  .box ul {
    padding-left: 18px;
  }
  .box li {
    margin-bottom: 8px;
    line-height: 1.6;
  }
    .box ul {
  list-style: none;
  padding-left: 0;
}
.header-title {
  color: #f3f1eb;
}
.box li {
  position: relative;
  padding-left: 22px;
}

.box li::before {
  content: "✔";
  position: absolute;
  left: 0;
  color: #dc2626;
  font-weight: bold;
}
    </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans">

<!-- HEADER -->
<header class="bg-gradient-to-r from-[#004d99] to-[#0f766e] text-white py-8 shadow">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h1 class="text-3xl md:text-4xl font-bold header-title"><?= htmlspecialchars($tradePage['header_title']) ?></h1>

    <p class="text-sm opacity-80">
      <?= htmlspecialchars($tradePage['header_subtitle'] ?? 'NCVT') ?>
    </p>
  </div>
</header>

<!-- MAIN -->
<main class="max-w-6xl mx-auto px-6 py-14">

  <!-- INTRO -->
  <section class="mb-12 text-center">
    <p class="text-slate-600 text-lg leading-relaxed max-w-4xl mx-auto text-justify">
      <?= nl2br(htmlspecialchars($tradePage['intro_text'])) ?>
    </p>
  </section>

</body>

<?php if (!empty($yearContents)): ?>
  <!-- YEAR GRID -->
  <div class="grid md:grid-cols-2 gap-10">

    <?php foreach ($yearContents as $yearContent): ?>
    <!-- <?= htmlspecialchars($yearContent['year']) ?> YEAR -->
    <section class="bg-white rounded-xl shadow p-8 hover:shadow-xl transition">
      <h2 class="text-2xl font-bold text-[#004d99] mb-4">
        <?= htmlspecialchars($yearContent['section_title']) ?>
      </h2>

      <div class="text-slate-600 mb-5 leading-relaxed text-justify">
        <?= $yearContent['description'] ?>
      </div>

      <?php if ($yearContent['key_topics']): ?>
      <h3 class="font-semibold text-slate-700 mb-3">Key Theory Topics:</h3>
      <div class="text-slate-600">
        <?= $yearContent['key_topics'] ?>
      </div>
      <?php endif; ?>

      <!-- Buttons -->
      <div class="mt-6 flex flex-wrap gap-3">
        <?php if ($yearContent['theory_link']): ?>
        <a href="<?= htmlspecialchars($yearContent['theory_link']) ?>" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700" target="_blank" rel="noopener">
          Theory
        </a>
        <?php endif; ?>
        <?php if ($yearContent['practical_link']): ?>
        <a href="<?= htmlspecialchars($yearContent['practical_link']) ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700" target="_blank" rel="noopener">
          Practical
        </a>
        <?php endif; ?>
        <?php if ($yearContent['video_link']): ?>
        <a href="<?= htmlspecialchars($yearContent['video_link']) ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700" target="_blank" rel="noopener">
          Video
        </a>
        <?php endif; ?>
      </div>
    </section>
    <?php endforeach; ?>

  </div>
<?php else: ?>
  <!-- Fallback static content when no database content -->
  <div class="grid md:grid-cols-2 gap-10">

    <!-- 1ST YEAR -->
    <section class="bg-white rounded-xl shadow p-8 hover:shadow-xl transition">
      <h2 class="text-2xl font-bold text-[#004d99] mb-4">
        ICTSM – 1st Year Theory
      </h2>

      <p class="text-slate-600 mb-5 leading-relaxed text-justify">
        The first year of ICTSM focuses on basic safety practices, electronic
        components, computer fundamentals, and introductory hardware skills.
        Students learn the theory behind computer systems and essential IT tools.
      </p>

      <h3 class="font-semibold text-slate-700 mb-3">Key Theory Topics:</h3>
      <ul class="list-disc pl-5 space-y-2 text-slate-600">
        <li>Safety practices and workshop discipline</li>
        <li>Basic electrical & electronic components</li>
        <li>Resistors, capacitors, diodes, and transistors</li>
        <li>Soldering and de-soldering theory</li>
        <li>Computer fundamentals and hardware components</li>
        <li>Operating system basics</li>
        <li>Introduction to digital electronics</li>
      </ul>

      <!-- Buttons -->
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="https://pexam.co.in/ictsm-notes-for-1st-year/" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
          Theory
        </a>
        <a href="https://pexam.co.in/ictsm_practical-2/" class="px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">
        Practical
        </a>
         <a href="#" class="px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">
          Video
        </a>
      </div>
    </section>

    <!-- 2ND YEAR -->
    <section class="bg-white rounded-xl shadow p-8 hover:shadow-xl transition">
      <h2 class="text-2xl font-bold text-[#004d99] mb-4">
        ICTSM – 2nd Year Theory
      </h2>

      <p class="text-slate-600 mb-5 leading-relaxed text-justify">
        The second year of ICTSM builds on the basics and covers advanced system
        maintenance, networking concepts, data management, and IT security.
        Students gain deeper theoretical knowledge for professional IT roles.
      </p>

      <h3 class="font-semibold text-slate-700 mb-3">Key Theory Topics:</h3>
      <ul class="list-disc pl-5 space-y-2 text-slate-600">
        <li>Advanced computer hardware and peripherals</li>
        <li>Computer networking fundamentals</li>
        <li>LAN, WAN, and IP addressing concepts</li>
        <li>Server basics and storage devices</li>
        <li>Data backup and recovery concepts</li>
        <li>Cyber security fundamentals</li>
        <li>IT support and system maintenance management</li>
      </ul>

      <!-- Buttons -->
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="https://pexam.co.in/2nd-year-theory/" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
          Theory
        </a>
        <a href="https://pexam.co.in/ictsm_practical-2/" class="px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">
          Practical
        </a>
        <a href="#" class="px-4 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">
          Video
        </a>
      </div>

    </section>

  </div>
<?php endif; ?>

  <div class="container">

  <?php if (!empty($infoBoxes)): ?>
  <div class="two-part">
    <?php foreach ($infoBoxes as $box): ?>
    <div class="box">
      <h3><strong><?= htmlspecialchars($box['box_title']) ?></strong></h3>
      <?= $box['box_content'] ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <!-- Fallback static info boxes -->
  <div class="two-part">

    <!-- PART 1 -->
    <div class="box">
      <h3><strong>नौकरी के पद (Job Roles)</strong></h3>
      <ul>
        <li>कंप्यूटर हार्डवेयर तकनीशियन: सिस्टम रिपेयर और इंस्टॉलेशन</li>
        <li>नेटवर्क तकनीशियन: इंटरनेट, LAN और Wi-Fi सेटअप</li>
        <li>आईटी सपोर्ट एग्जीक्यूटिव: तकनीकी सहायता (Tech Support)</li>
        <li>सिस्टम एडमिनिस्ट्रेटर: सर्वर और नेटवर्क मैनेजमेंट</li>
      </ul>

      <h3><strong>सरकारी नौकरियां (Government Jobs)</strong></h3>
      <ul>
        <li>रेलवे: टेक्नीशियन और लोको पायलट (ALP)</li>
        <li>DRDO और ISRO: तकनीकी सहायक</li>
        <li>राज्य बिजली विभाग: कंप्यूटर ऑपरेटर / सहायक</li>
      </ul>
    </div>

    <!-- PART 2 -->
    <div class="box">
      <h2><strong>आगे की पढ़ाई (Higher Studies)</strong></h2>
      <ul>
        <li>CITS (CTI): ITI अनुदेशक (Instructor) बनने के लिए</li>
        <li>पॉलिटेक्निक (Diploma): ITI के बाद सीधे द्वितीय वर्ष में प्रवेश (Lateral Entry)</li>
      </ul>
    </div>

  </div>
  <?php endif; ?>

</main>



</body>
</html>
<?php include __DIR__ . '/../footer.php'; ?>
