<?php
/**
 * ITI Online Test Portal
 * Fetches test links from database
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();
$popupNotice = getHomepagePopupNotice();

// Fetch all active test links grouped by year
$stmt = $pdo->query("
    SELECT * FROM test_links
    WHERE is_active = 1
    ORDER BY year ASC, display_order ASC, trade_name ASC
");
$allLinks = $stmt->fetchAll();

// Group by year
$firstYearLinks = array_filter($allLinks, fn($l) => $l['year'] === '1st');
$secondYearLinks = array_filter($allLinks, fn($l) => $l['year'] === '2nd');

include 'head-layout.php';
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>ITI Online Test Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/@phosphor-icons/web"></script>

<style>
/* Scroll animation */
.reveal{
  opacity:0;
  transform:translateY(40px);
  transition:all .7s ease;
}
.reveal.active{
  opacity:1;
  transform:none;
}

/* Card hover animation */
.trade-card{
  background:#fff;
  padding:1.5rem;
  border-radius:14px;
  box-shadow:0 8px 24px rgba(0,0,0,.08);
  transition:.35s;
}
.trade-card:hover{
  transform:translateY(-8px) scale(1.02);
  box-shadow:0 20px 40px rgba(37,99,235,.25);
}

/* Button animation */
.btn{
  display:inline-block;
  margin-top:12px;
  padding:8px 16px;
  border-radius:999px;
  color:#fff;
  font-size:.9rem;
  position:relative;
  overflow:hidden;
}
.btn::after{
  content:"";
  position:absolute;
  inset:0;
  background:rgba(255,255,255,.25);
  transform:scaleX(0);
  transition:.4s;
}
.btn:hover::after{transform:scaleX(1);}

/* Year toggle header */
.year-toggle{
  width:100%;
  text-align:left;
  background:#fff;
  border:2px solid #e2e8f0;
  border-radius:16px;
  padding:1.25rem 1.5rem;
  box-shadow:0 6px 20px rgba(0,0,0,.06);
  transition:transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  cursor:pointer;
}
.year-toggle:hover{
  transform:translateY(-2px);
  box-shadow:0 12px 28px rgba(15,23,42,.1);
}
.year-toggle[aria-expanded="true"] .year-chevron{
  transform:rotate(180deg);
}

/* Home notice popup modal */
.modal-overlay {
  position: fixed;
  top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  visibility: hidden;
  transition: all 0.4s ease;
}
.modal-overlay.show {
  opacity: 1;
  visibility: visible;
}
.modal-box {
  background: #fff;
  width: 90%;
  max-width: 500px;
  border-radius: 24px;
  padding: 40px;
  position: relative;
  transform: translateY(30px) scale(0.95);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  text-align: center;
}
.modal-overlay.show .modal-box {
  transform: translateY(0) scale(1);
}
.modal-close {
  position: absolute;
  top: 15px;
  right: 20px;
  font-size: 28px;
  color: #64748b;
  cursor: pointer;
  background: none;
  border: none;
  line-height: 1;
  transition: color 0.3s ease;
}
.modal-close:hover {
  color: #ef4444;
}
.modal-icon {
  font-size: 50px;
  color: #2563eb;
  margin-bottom: 20px;
  display: inline-block;
}
.modal-title {
  font-size: 24px;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 15px;
}
.modal-text {
  font-size: 15px;
  color: #475569;
  line-height: 1.6;
  margin-bottom: 25px;
}
.modal-btn {
  display: inline-block;
  background: linear-gradient(135deg, #0f172a, #2563eb);
  color: #fff;
  border: none;
  padding: 12px 30px;
  border-radius: 50px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.3s, box-shadow 0.3s;
  text-decoration: none;
}
.modal-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
}
</style>
</head>

<body class="bg-slate-50 text-slate-800">

<!-- IMPORTANT NOTICE POPUP -->
<?php
$modalNotice = $popupNotice;
if (!$modalNotice) {
    $modalNotice = [
        'title' => 'Important Notice',
        'content' => 'Welcome to Govt. ITI Nawada! Admissions for the new session are currently open. Please check the notifications for more details.',
        'link' => 'notice.php'
    ];
} else {
    $modalNotice['link'] = !empty($modalNotice['attachment_path']) ? '/' . ltrim($modalNotice['attachment_path'], '/') : 'notice.php';
}
?>

<div class="modal-overlay" id="welcomeModal" <?= $popupNotice ? 'data-notice-id="' . htmlspecialchars($popupNotice['id']) . '"' : '' ?>>
  <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="welcomeModalTitle">
    <button type="button" class="modal-close" id="closeModalBtn" aria-label="Close popup">&times;</button>
    <i class="ph ph-megaphone modal-icon"></i>
    <h3 class="modal-title" id="welcomeModalTitle"><?= htmlspecialchars($modalNotice['title']) ?></h3>
    <p class="modal-text"><?= nl2br(htmlspecialchars($modalNotice['content'])) ?></p>
    <a href="<?= htmlspecialchars($modalNotice['link']) ?>" class="modal-btn">
      <?= $popupNotice ? 'View Notice' : 'View Notices' ?>
    </a>
  </div>
</div>

<!-- HEADER -->
<header class="bg-gradient-to-r from-blue-900 to-indigo-900 text-white">
  <div class="max-w-7xl mx-auto px-6 py-8 reveal">
    <h1 class="text-3xl font-bold tracking-wide">ITI Online Test Portal</h1>
    <p class="text-blue-200 mt-2">1st Year & 2nd Year – Trade Wise Online Tests</p>
  </div>
</header>

<?php
$yearSections = [
    [
        'id' => 'year-1st',
        'title' => 'ITI 1st Year',
        'subtitle' => 'Click to view 1st Year trade-wise tests',
        'icon' => 'ph-book-open',
        'iconBg' => 'bg-blue-50 text-blue-600',
        'borderActive' => 'hover:border-blue-400',
        'badgeClass' => 'bg-blue-100 text-blue-700',
        'btnClass' => 'bg-blue-600 hover:bg-blue-700',
        'emptyText' => 'No test links available for 1st Year yet.',
        'defaultDesc' => 'Trade Theory & MCQ Tests',
        'links' => array_values($firstYearLinks),
    ],
    [
        'id' => 'year-2nd',
        'title' => 'ITI 2nd Year',
        'subtitle' => 'Click to view 2nd Year trade-wise tests',
        'icon' => 'ph-graduation-cap',
        'iconBg' => 'bg-green-50 text-green-600',
        'borderActive' => 'hover:border-green-400',
        'badgeClass' => 'bg-green-100 text-green-700',
        'btnClass' => 'bg-green-600 hover:bg-green-700',
        'emptyText' => 'No test links available for 2nd Year yet.',
        'defaultDesc' => 'Advanced CBT & Model Tests',
        'links' => array_values($secondYearLinks),
    ],
];
?>

<main class="max-w-7xl mx-auto px-6 py-12 space-y-6">

<?php foreach ($yearSections as $section): ?>
<?php $panelId = 'panel-' . $section['id']; ?>
<section id="<?= $section['id'] ?>" class="reveal">
  <button
    type="button"
    class="year-toggle flex items-center justify-between gap-4 <?= $section['borderActive'] ?>"
    aria-expanded="false"
    aria-controls="<?= $panelId ?>"
    data-target="<?= $panelId ?>"
  >
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl shrink-0 <?= $section['iconBg'] ?>">
        <i class="ph <?= $section['icon'] ?>"></i>
      </div>
      <div>
        <h2 class="text-xl md:text-2xl font-bold text-slate-900"><?= htmlspecialchars($section['title']) ?></h2>
        <p class="text-sm text-slate-500 mt-0.5"><?= htmlspecialchars($section['subtitle']) ?></p>
      </div>
    </div>
    <div class="flex items-center gap-3 shrink-0">
      <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $section['badgeClass'] ?>">
        <?= count($section['links']) ?> <?= count($section['links']) === 1 ? 'Test' : 'Tests' ?>
      </span>
      <i class="ph ph-caret-down year-chevron text-2xl text-slate-500 transition-transform duration-300"></i>
    </div>
  </button>

  <div id="<?= $panelId ?>" class="year-panel hidden mt-6">
    <?php if (empty($section['links'])): ?>
    <div class="bg-white rounded-xl p-8 text-center text-gray-500">
      <i class="ph ph-files text-4xl mb-2"></i>
      <p><?= htmlspecialchars($section['emptyText']) ?></p>
    </div>
    <?php else: ?>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php foreach ($section['links'] as $index => $link): ?>
      <div class="trade-card reveal" style="transition-delay:<?= $index * 70 ?>ms">
        <h3 class="font-semibold"><?= htmlspecialchars($link['trade_name']) ?></h3>
        <p class="text-sm text-slate-600 mt-1"><?= htmlspecialchars($link['description'] ?: $section['defaultDesc']) ?></p>
        <a href="<?= htmlspecialchars($link['test_link']) ?>" class="btn <?= $section['btnClass'] ?>" target="_blank" rel="noopener">
          Start Test
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endforeach; ?>

</main>

<script>
/* Scroll reveal logic */
const reveals = document.querySelectorAll(".reveal");
const revealOnScroll = () =>{
  reveals.forEach(el=>{
    if(el.closest(".year-panel.hidden")){
      return;
    }
    const top = el.getBoundingClientRect().top;
    if(top < window.innerHeight - 80){
      el.classList.add("active");
    }
  });
};
window.addEventListener("scroll", revealOnScroll);
revealOnScroll();

/* Year section toggle logic */
function setYearPanelState(button, open) {
  const panelId = button.getAttribute("data-target");
  const panel = document.getElementById(panelId);
  if (!panel) return;

  if (open) {
    document.querySelectorAll(".year-toggle").forEach(otherButton => {
      if (otherButton !== button && otherButton.getAttribute("aria-expanded") === "true") {
        setYearPanelState(otherButton, false);
      }
    });
  }

  button.setAttribute("aria-expanded", open ? "true" : "false");

  if (open) {
    panel.classList.remove("hidden");
    const cards = panel.querySelectorAll(".reveal");
    cards.forEach(card => card.classList.remove("active"));
    void panel.offsetWidth;
    requestAnimationFrame(() => {
      cards.forEach(card => card.classList.add("active"));
    });
  } else {
    panel.classList.add("hidden");
    panel.querySelectorAll(".reveal").forEach(card => card.classList.remove("active"));
  }
}

document.querySelectorAll(".year-toggle").forEach(button => {
  button.addEventListener("click", () => {
    const isExpanded = button.getAttribute("aria-expanded") === "true";
    setYearPanelState(button, !isExpanded);
  });
});

if (window.location.hash) {
  const targetSection = document.getElementById(window.location.hash.slice(1));
  const targetButton = targetSection ? targetSection.querySelector(".year-toggle") : null;
  if (targetButton) {
    setYearPanelState(targetButton, true);
  }
}

/* Home notice popup logic */
document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("welcomeModal");
  const closeBtn = document.getElementById("closeModalBtn");
  if (!modal || !closeBtn) return;

  const noticeId = modal.dataset.noticeId;
  const storageKey = noticeId ? `testPopupNoticeShown_${noticeId}` : "testWelcomeModalShown";

  setTimeout(() => {
    if (!sessionStorage.getItem(storageKey)) {
      modal.classList.add("show");
      sessionStorage.setItem(storageKey, "true");
    }
  }, 800);

  const closeModal = () => {
    modal.classList.remove("show");
  };

  closeBtn.addEventListener("click", closeModal);
  modal.addEventListener("click", (e) => {
    if (e.target === modal) {
      closeModal();
    }
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal.classList.contains("show")) {
      closeModal();
    }
  });
});
</script>

</body>
</html>

<?php include 'footer.php'; ?>
