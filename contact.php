<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$siteInfo = getSiteInfo();
$footerSettings = getFooterSettings();

$phone = $footerSettings['phone'] ?: '+91 XXXXXXXXXX';
$email = $footerSettings['email'] ?: 'principal.itinawada@gmail.com';
$address = $footerSettings['address'] ?: 'Govt. ITI College Campus, Near Main Road, Nawada, Bihar - 805110';
$instituteName = $siteInfo['name'] ?: 'Govt. Industrial Training Institute (ITI)';

include 'head-layout.php';
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Contact Us | ITI</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- HEADER -->
<header class="bg-[#0b3c5d] text-white">
  <div class="max-w-7xl mx-auto px-6 py-8">
    <h1 class="text-2xl md:text-3xl font-bold">Contact Us</h1>
    <p class="text-sm text-gray-200 mt-1">
      <?= htmlspecialchars($instituteName) ?>
    </p>
  </div>
</header>

<!-- MAIN -->
<main class="max-w-7xl mx-auto px-6 py-12">

  <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

    <!-- CONTACT DETAILS -->
    <div class="bg-white rounded-lg shadow p-6">
      <h2 class="text-xl font-semibold text-[#0b3c5d] mb-4">
        Govt. Institute Contact Details
      </h2>

      <ul class="space-y-4 text-sm">
        <li>
          <strong class="text-gray-700">Institute Name:</strong><br>
          <span class="text-gray-600 text-base"><?= htmlspecialchars($instituteName) ?></span>
        </li>

        <li>
          <strong class="text-gray-700">Address:</strong><br>
          <span class="text-gray-600 text-base"><?= nl2br(htmlspecialchars($address)) ?></span>
        </li>

        <li>
          <strong class="text-gray-700">Phone:</strong><br>
          <span class="text-gray-600 text-base"><?= htmlspecialchars($phone) ?></span>
        </li>

        <li>
          <strong class="text-gray-700">Email:</strong><br>
          <span class="text-gray-600 text-base"><?= htmlspecialchars($email) ?></span>
        </li>

        <li>
          <strong class="text-gray-700">Office Hours:</strong><br>
          <span class="text-gray-600 text-base">Monday – Saturday | 10:00 AM – 5:00 PM</span>
        </li>
      </ul>
    </div>

    <!-- MAP LOCATION -->
    <div class="bg-white rounded-lg shadow p-6 flex flex-col">
      <h2 class="text-xl font-semibold text-[#0b3c5d] mb-4">
        Our Location
      </h2>
      <div class="w-full flex-grow rounded overflow-hidden">
        <iframe 
            src="https://www.google.com/maps?q=Govt%20ITI%20Nawada%20Bihar&output=embed" 
            width="100%" 
            height="100%" 
            style="border:0; min-height: 300px;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
      </div>
    </div>

  </div>

</main>

</body>
</html>

<?php include 'footer.php'; ?>