<?php
/**
 * Photo & Video Gallery Page
 * Displays gallery items from database organized by categories
 * Updated: Supports Albums (Swiper Carousel) for multiple images with same title
 */

// Enable Varnish/Browser Caching (5 minutes)
header('Cache-Control: public, max-age=300, s-maxage=600');

require_once 'config/database.php';

// Fetch active categories
$pdo = getDBConnection();
$categories = $pdo->query("
    SELECT * FROM gallery_categories
    WHERE is_active = 1
    ORDER BY display_order
")->fetchAll();

// Fetch all items
$items = $pdo->query("
    SELECT * FROM gallery_images
    WHERE is_active = 1
    ORDER BY category_id, display_order, id
")->fetchAll();

// Group items by Category -> Title (Album)
$albumsByCategory = [];
foreach ($items as $item) {
    // Key by MD5 of title to handle special chars, or just strings if clean. 
    // We group by title.
    $titleKey = $item['title']; 
    $albumsByCategory[$item['category_id']][$titleKey][] = $item;
}

include 'head-layout.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Photo & Video Gallery | ITI</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    .gallery-item {
        position: relative;
        overflow: hidden;
    }
    /* Play Icon for Video */
    .play-icon {
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 50px; height: 50px;
        background: rgba(255,0,0,0.9);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        z-index: 2;
        transition: transform 0.3s;
    }
    .play-icon::after {
        content: ''; border-style: solid;
        border-width: 10px 0 10px 16px;
        border-color: transparent transparent transparent white;
        margin-left: 4px;
    }
    .gallery-item:hover .play-icon { transform: translate(-50%, -50%) scale(1.1); }
    
    /* Swiper Styling */
    .swiper { width: 100%; height: 100%; }
    .swiper-button-next, .swiper-button-prev { color: white; text-shadow: 0 1px 3px rgba(0,0,0,0.5); width: 20px; height: 20px; }
    .swiper-button-next::after, .swiper-button-prev::after { font-size: 16px; font-weight: bold; }
    .swiper-pagination-bullet-active { background: white; }
</style>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- HEADER -->
<header class="bg-[#0b3c5d] text-white">
  <div class="max-w-7xl mx-auto px-6 py-8">
    <h1 class="text-2xl md:text-3xl font-bold">Photo & Video Gallery</h1>
    <p class="text-sm text-gray-200 mt-1">
      Industrial Training Institute (ITI) - Nawada
    </p>
  </div>
</header>

<!-- MAIN -->
<main class="max-w-7xl mx-auto px-6 py-12 space-y-14">

<?php if (empty($categories)): ?>
    <div class="text-center py-12">
        <p class="text-gray-500">No gallery items available at the moment.</p>
    </div>
<?php else: ?>

<?php foreach ($categories as $category): ?>
    <?php if (!empty($albumsByCategory[$category['id']])): ?>
    <!-- ===== SECTION: <?= htmlspecialchars($category['name']) ?> ===== -->
    <section>
      <h2 class="text-xl font-semibold text-[#0b3c5d] mb-2">
        <?= htmlspecialchars($category['name']) ?>
      </h2>
      <?php if ($category['description']): ?>
      <p class="text-sm text-gray-600 mb-4">
        <?= htmlspecialchars($category['description']) ?>
      </p>
      <?php endif; ?>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($albumsByCategory[$category['id']] as $albumTitle => $albumItems): ?>
            <?php 
                // Determine if this is a Single Item or an Album (Multi-Image)
                $isMulti = count($albumItems) > 1;
                $firstItem = $albumItems[0];
                $isVideo = ($firstItem['media_type'] ?? 'image') === 'video';
            ?>

            <?php if ($isMulti): ?>
                <!-- ALBUM CAROUSEL -->
                <div class="bg-white rounded-lg shadow overflow-hidden group h-64 flex flex-col">
                     <!-- Swiper -->
                    <div class="swiper mySwiper flex-1 bg-gray-200">
                        <div class="swiper-wrapper">
                            <?php foreach ($albumItems as $item): ?>
                                <div class="swiper-slide cursor-pointer gallery-trigger"
                                     data-type="image"
                                     data-src="/<?= htmlspecialchars($item['image_path']) ?>"
                                     data-title="<?= htmlspecialchars($item['title']) ?>">
                                    <img src="/<?= htmlspecialchars($item['image_path']) ?>" 
                                         class="w-full h-full object-cover" width="400" height="300" loading="lazy">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                    <div class="p-3 text-sm font-medium flex items-center gap-2 border-t text-gray-700">
                         <i class="fas fa-layer-group text-teal-600"></i>
                         <span class="truncate"><?= htmlspecialchars($albumTitle) ?></span>
                         <span class="text-xs text-gray-400 ml-auto">(<?= count($albumItems) ?>)</span>
                    </div>
                </div>

            <?php else: ?>
                <!-- SINGLE ITEM (Image or Video) -->
                <?php 
                    $item = $firstItem;
                    $thumbnail = $item['image_path'];
                    if ($isVideo && $item['video_thumbnail']) {
                        $thumbnail = $item['video_thumbnail'];
                    }
                    $thumbSrc = (strpos($thumbnail, 'http') === 0) ? $thumbnail : '/' . $thumbnail;
                ?>
                <div class="bg-white rounded-lg shadow overflow-hidden group cursor-pointer gallery-trigger h-64 flex flex-col"
                     data-type="<?= $isVideo ? 'video' : 'image' ?>"
                     data-src="<?= $isVideo ? htmlspecialchars($item['video_url']) : '/' . htmlspecialchars($item['image_path']) ?>"
                     data-title="<?= htmlspecialchars($item['title']) ?>">
                  <div class="relative flex-1 overflow-hidden">
                    <img src="<?= htmlspecialchars($thumbSrc) ?>"
                         alt="<?= htmlspecialchars($item['alt_text'] ?: $item['title']) ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                         loading="lazy" width="400" height="300">
                    <?php if ($isVideo): ?>
                    <div class="play-icon"></div>
                    <?php endif; ?>
                  </div>
                  <div class="p-3 text-sm font-medium flex items-center gap-2 border-t text-gray-700">
                    <?php if ($isVideo): ?>
                    <i class="fab fa-youtube text-red-500"></i>
                    <?php else: ?>
                    <i class="fas fa-image text-blue-500"></i>
                    <?php endif; ?>
                    <span class="truncate"><?= htmlspecialchars($item['title']) ?></span>
                  </div>
                </div>
            <?php endif; ?>

        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
<?php endforeach; ?>

<?php endif; ?>

</main>

<!-- ===== LIGHTBOX ===== -->
<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-95 hidden items-center justify-center z-50 p-4">
  <!-- Navigation Arrows -->
  <button id="lightbox-prev" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl hover:text-gray-300 transition z-10 w-12 h-12 flex items-center justify-center bg-black/30 rounded-full hover:bg-black/50">
    <i class="fas fa-chevron-left"></i>
  </button>
  <button id="lightbox-next" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl hover:text-gray-300 transition z-10 w-12 h-12 flex items-center justify-center bg-black/30 rounded-full hover:bg-black/50">
    <i class="fas fa-chevron-right"></i>
  </button>

  <div class="relative w-full max-w-5xl">
    <button id="close-lightbox" class="absolute -top-10 right-0 text-white text-3xl hover:text-gray-300 transition">&times;</button>

    <img id="lightbox-img" src="" class="max-h-[85vh] mx-auto rounded shadow-lg hidden">

    <div id="lightbox-video" class="hidden w-full aspect-video bg-black rounded overflow-hidden">
      <iframe id="lightbox-iframe" src="" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
    </div>

    <p id="lightbox-title" class="text-white text-center mt-4 text-lg font-medium"></p>
    <p id="lightbox-counter" class="text-gray-400 text-center mt-1 text-sm"></p>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  // Initialize Swiper for Albums
  var swiper = new Swiper(".mySwiper", {
    lazy: true,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      dynamicBullets: true,
    },
  });

  // Lightbox Logic with Navigation
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxVideo = document.getElementById('lightbox-video');
  const lightboxIframe = document.getElementById('lightbox-iframe');
  const lightboxTitle = document.getElementById('lightbox-title');
  const lightboxCounter = document.getElementById('lightbox-counter');
  const closeBtn = document.getElementById('close-lightbox');
  const prevBtn = document.getElementById('lightbox-prev');
  const nextBtn = document.getElementById('lightbox-next');

  // Collect all gallery items for navigation
  let galleryItems = [];
  let currentIndex = 0;

  function collectGalleryItems() {
      galleryItems = [];
      document.querySelectorAll('.gallery-trigger').forEach((el, idx) => {
          galleryItems.push({
              type: el.dataset.type,
              src: el.dataset.src,
              title: el.dataset.title
          });
      });
  }

  function showItem(index) {
      if (index < 0) index = galleryItems.length - 1;
      if (index >= galleryItems.length) index = 0;
      currentIndex = index;

      const item = galleryItems[currentIndex];

      if (item.type === 'video') {
          lightboxImg.classList.add('hidden');
          lightboxVideo.classList.remove('hidden');
          
          let videoUrl = item.src;
          const ytMatch = videoUrl.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i);
          if (ytMatch && ytMatch[1]) {
              videoUrl = `https://www.youtube.com/embed/${ytMatch[1]}`;
          }
          
          lightboxIframe.src = videoUrl + (videoUrl.includes('?') ? '&' : '?') + 'autoplay=1';
          
          // Hide nav for videos
          prevBtn.classList.add('hidden');
          nextBtn.classList.add('hidden');
      } else {
          lightboxVideo.classList.add('hidden');
          lightboxImg.classList.remove('hidden');
          lightboxImg.src = item.src;
          // Show nav for images
          prevBtn.classList.remove('hidden');
          nextBtn.classList.remove('hidden');
      }

      lightboxTitle.textContent = item.title;
      lightboxCounter.textContent = `${currentIndex + 1} / ${galleryItems.length}`;
  }

  // Add click event to all gallery triggers
  document.addEventListener('click', function(e) {
      const trigger = e.target.closest('.gallery-trigger');
      if (trigger) {
          collectGalleryItems();
          // Find index of clicked item
          const allTriggers = Array.from(document.querySelectorAll('.gallery-trigger'));
          currentIndex = allTriggers.indexOf(trigger);
          showItem(currentIndex);
          lightbox.classList.remove('hidden');
          lightbox.classList.add('flex');
      }
  });

  function closeLightbox() {
      lightbox.classList.add('hidden');
      lightbox.classList.remove('flex');
      lightboxImg.src = '';
      lightboxIframe.src = '';
  }

  // Navigation
  prevBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      showItem(currentIndex - 1);
  });

  nextBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      showItem(currentIndex + 1);
  });

  closeBtn.addEventListener('click', closeLightbox);
  lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
  });

  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('hidden')) {
          if (e.key === 'Escape') closeLightbox();
          if (e.key === 'ArrowLeft') showItem(currentIndex - 1);
          if (e.key === 'ArrowRight') showItem(currentIndex + 1);
      }
  });
</script>

</body>
</html>
<?php include 'footer.php'; ?>
