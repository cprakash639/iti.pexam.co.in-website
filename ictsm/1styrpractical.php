<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>ICTSM 1st Year Practical | ITI NCVT</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Icons -->
<script src="https://unpkg.com/@phosphor-icons/web"></script>

<style>
.animate-card{opacity:0;transform:translateY(30px);transition:all .8s ease}
.animate-card.show{opacity:1;transform:translateY(0)}
.hover-item:hover{background:#eef2ff;transform:translateX(6px)}
</style>
</head>

<body class="bg-slate-100 text-slate-800">

<!-- HERO HEADER -->
<header class="bg-gradient-to-br from-indigo-700 via-purple-700 to-fuchsia-700 text-white">
  <div class="max-w-7xl mx-auto px-6 py-14 text-center">
    <span class="inline-block mb-3 px-4 py-1 rounded-full text-xs font-semibold bg-white/20 tracking-wide">
      NCVT PRACTICAL
    </span>
    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
      ICTSM 1st Year Practical Examination
    </h1>
    <p class="mt-4 text-indigo-100 max-w-2xl mx-auto">
      Advanced hands-on practicals focused on Operating Systems, Networking,
      Printers, Hardware Servicing & Modern IT Infrastructure.
    </p>
  </div>
</header>

<!-- MAIN CONTENT -->
<main class="max-w-7xl mx-auto px-6 py-14">

<!-- PRACTICAL CARD -->
<section class="bg-white rounded-2xl shadow-lg p-8 animate-card">

<h2 class="text-2xl font-bold text-indigo-700 mb-6 flex items-center gap-3">
  <i class="ph ph-network text-3xl"></i>
  1st Year ICTSM Practical List
</h2>

<!-- PRACTICAL LIST -->
<ol class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-3 list-decimal pl-6 text-sm">

<li class="hover-item rounded-full px-4 py-2 transition">Linux / Unix Installation</li>
<li class="hover-item rounded-full px-4 py-2 transition">Linux User & Software Management</li>
<li class="hover-item rounded-full px-4 py-2 transition">File Backup & Restore</li>
<li class="hover-item rounded-full px-4 py-2 transition">Printer Servicing</li>
<li class="hover-item rounded-full px-4 py-2 transition">Laser Printer Toner Refill</li>
<li class="hover-item rounded-full px-4 py-2 transition">Inkjet Cartridge Refill</li>
<li class="hover-item rounded-full px-4 py-2 transition">Scanner Installation</li>
<li class="hover-item rounded-full px-4 py-2 transition">Barcode Scanner Setup</li>
<li class="hover-item rounded-full px-4 py-2 transition">Monitor Servicing</li>
<li class="hover-item rounded-full px-4 py-2 transition">LCD Projector Installation</li>
<li class="hover-item rounded-full px-4 py-2 transition">Sound Card & Driver Configuration</li>
<li class="hover-item rounded-full px-4 py-2 transition">Laptop Battery Replacement</li>
<li class="hover-item rounded-full px-4 py-2 transition">UPS Operation & Maintenance</li>
<li class="hover-item rounded-full px-4 py-2 transition">DSL / Broadband Modem Installation</li>
<li class="hover-item rounded-full px-4 py-2 transition">Windows Startup Troubleshooting</li>
<li class="hover-item rounded-full px-4 py-2 transition">Motherboard & CPU Upgrade</li>
<li class="hover-item rounded-full px-4 py-2 transition">BIOS / Firmware Update</li>
<li class="hover-item rounded-full px-4 py-2 transition">Smartphone Troubleshooting</li>
<li class="hover-item rounded-full px-4 py-2 transition">Cloud Services – Practical Usage</li>
<li class="hover-item rounded-full px-4 py-2 transition">CAT-5 Cable Crimping</li>
<li class="hover-item rounded-full px-4 py-2 transition">IP Addressing & Subnetting</li>

</ol>

</section>

<!-- NOTE -->
<section class="mt-12 bg-indigo-50 border-l-4 border-indigo-600 p-6 rounded-xl">
  <h3 class="text-lg font-semibold mb-2 flex items-center gap-2">
    <i class="ph ph-warning-circle text-indigo-700"></i> Important Note
  </h3>
  <ul class="list-disc pl-6 text-slate-700 space-y-1 text-sm">
    <li>All practicals are strictly as per NCVT syllabus.</li>
    <li>Practical & Viva conducted by external examiner.</li>
    <li>Safety procedures must be followed during practical work.</li>
  </ul>
</section>

</main>

<!-- FOOTER -->
<footer class="bg-slate-900 text-slate-300">
  <div class="max-w-7xl mx-auto px-6 py-6 text-center text-sm">
    © 2025 <span class="font-semibold text-white">ICTSM 2nd Year Practical</span> | ITI Examination Portal
  </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded",()=>{
 document.querySelector(".animate-card").classList.add("show")
})
</script>

</body>
</html>
