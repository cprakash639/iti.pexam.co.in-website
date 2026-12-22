<?php include 'head-layout.php'; ?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>NCVT Affiliated Trades | ITI</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<style>
/* ===== Row Colors ===== */
.row-1 { background:#f1f5f9; }
.row-2 { background:#ecfeff; }
.row-3 { background:#f0fdf4; }
.row-4 { background:#fff7ed; }
.row-5 { background:#fdf4ff; }
.row-6 { background:#fef2f2; }
.row-7 { background:#eff6ff; }
.row-8 { background:#f0fdfa; }
.row-9 { background:#faf5ff; }
.row-10 { background:#fffbeb; }
.row-11 { background:#f8fafc; }
.row-12 { background:#eef2ff; }

/* ===== Animation ===== */
.animate-row {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeUp 0.6s ease forwards;
}
@keyframes fadeUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- HEADER -->
<header class="bg-[#0b3c5d] text-white">
  <div class="max-w-7xl mx-auto px-6 py-8">
    <h1 class="text-2xl md:text-3xl font-bold">Trades Affiliated with NCVT</h1>
    <p class="mt-1 text-sm text-gray-200">
      National Council for Vocational Training (NCVT)
    </p>
  </div>
</header>

<!-- MAIN -->
<main class="max-w-7xl mx-auto px-6 py-10">

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
  <div class="bg-white p-5 rounded-lg shadow-sm">
    <p class="text-sm text-gray-500">Total Trades</p>
    <p class="text-2xl font-bold text-[#0b3c5d]">12</p>
  </div>
  <div class="bg-white p-5 rounded-lg shadow-sm">
    <p class="text-sm text-gray-500">NCVT Affiliated</p>
    <p class="text-2xl font-bold text-green-700">Yes</p>
  </div>
  <div class="bg-white p-5 rounded-lg shadow-sm">
    <p class="text-sm text-gray-500">Affiliation Authority</p>
    <p class="text-base font-semibold">NCVT, New Delhi</p>
  </div>
</div>

<!-- SEARCH -->
<div class="mb-4 flex justify-end">
  <input
    id="searchInput"
    type="text"
    placeholder="Search trade name..."
    class="w-full md:w-1/3 px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-600 outline-none"
    onkeyup="filterTable()"
  >
</div>

<!-- TABLE -->
<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="min-w-full text-sm">

<thead class="bg-[#0b3c5d] text-white sticky top-0">
<tr>
  <th class="px-4 py-3 text-left">S. No.</th>
  <th class="px-4 py-3 text-left">Name of Trade</th>
  <th class="px-4 py-3 text-center">NSQF Level</th>
  <th class="px-4 py-3 text-center">Units</th>
  <th class="px-4 py-3 text-left">Remarks</th>
</tr>
</thead>

<tbody id="tradeTable" class="divide-y">

<tr class="trade-row row-1">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Electrician</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">08</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-2">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Electronics Mechanic</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-3">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Wireman</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-4">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">ICTSM</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-5">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Fitter</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">07</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-6">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Machinist</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-7">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Turner</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-8">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Motor Mechanic Vehicle</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-9">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">RACT</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-10">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Mechanic Tractor</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">01</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-11">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Foundryman</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">01</td>
  <td class="px-4 py-3">Modified</td>
</tr>

<tr class="trade-row row-12">
  <td class="px-4 py-3 sno"></td>
  <td class="px-4 py-3 font-medium">Welder</td>
  <td class="px-4 py-3 text-center">4</td>
  <td class="px-4 py-3 text-center">02</td>
  <td class="px-4 py-3">Modified</td>
</tr>

</tbody>
</table>
</div>
</main>

<!-- SCRIPT -->
<script>
function animateRows() {
  document.querySelectorAll(".trade-row").forEach((row, i) => {
    row.classList.remove("animate-row");
    void row.offsetWidth;
    row.style.animationDelay = `${i * 0.05}s`;
    row.classList.add("animate-row");
  });
}

function updateSerial() {
  const visible = [...document.querySelectorAll(".trade-row")]
    .filter(r => r.style.display !== "none");
  visible.forEach((row, i) => row.querySelector(".sno").innerText = i + 1);
}

function filterTable() {
  const input = document.getElementById("searchInput").value.toLowerCase();
  document.querySelectorAll(".trade-row").forEach(row => {
    const trade = row.cells[1].innerText.toLowerCase();
    row.style.display = trade.includes(input) ? "" : "none";
  });
  updateSerial();
  animateRows();
}

window.onload = () => {
  updateSerial();
  animateRows();
};
</script>

</body>
</html>

<?php include 'footer.php'; ?>
