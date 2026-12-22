
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Govt ITI College</title>
    
    <link rel="icon" href="/logo.png" type="image/png">

   
    
    <style>
        /* --- RESET & BASICS --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background-color: #f9f9f9; }

        /* --- HEADER CONTAINER --- */
        .header-wrapper {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 5px; /* The requested 5px gap */
            border-bottom: 1px solid #ddd;
        }

        /* --- TOP NOTICE BAR --- */
        .top-notice-bar {
            background-color: #1c3828;
            color: #fff;
            height: 40px;
            display: flex;
            align-items: center;
            overflow: hidden;
            position: relative;
            z-index: 1002; /* Above nav */
        }

        .notice-label {
            background-color: #ffcc00;
            color: #000;
            padding: 0 15px;
            height: 100%;
            display: flex;
            align-items: center;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            white-space: nowrap;
            z-index: 2;
        }

        .marquee-container {
            flex-grow: 1;
            overflow: hidden;
            position: relative;
        }

        .marquee-text {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: scrollText 20s linear infinite;
            font-size: 13px;
            line-height: 40px;
        }
        .marquee-text span { margin-right: 50px; }

        .weather-btn {
            background-color: #004080;
            padding: 0 15px;
            height: 100%;
            display: flex;
            align-items: center;
            font-size: 12px;
            cursor: pointer;
            border-left: 1px solid rgba(255,255,255,0.2);
            white-space: nowrap;
            z-index: 2;
        }

        /* --- MAIN NAVBAR --- */
        .main-navbar {
            padding: 0 20px;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #404d08;
            position: relative;
        }

        /* Logo Area */
        .brand-area {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            z-index: 1002; /* Always visible */
        }
        .logo-img {height: 60px;     /* ⬅ increased from 45px */
    width: auto;
    transition: 0.3s ease;
}
        .brand-text { display: flex; flex-direction: column; }
        .college-name { font-size: 18px; font-weight: 800; color: #003366; text-transform: uppercase; }
        .college-sub { font-size: 11px; color: #555; font-weight: 600; }

        /* --- DESKTOP NAVIGATION --- */
        .nav-links {
            list-style: none;
            display: flex;
            height: 100%;
            align-items: center;
            gap: 5px;
        }

        .nav-links li { height: 100%; display: flex; align-items: center; position: relative; }

        .nav-links a {
            text-decoration: none;
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            padding: 0 15px;
            height: 100%;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }
        .nav-links a:hover { color: #1fa67a; background-color: #ffffff; }

        /* --- DROPDOWN (Desktop) --- */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #0f2a44;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            min-width: 200px;
            border-top: 3px solid #1fa67a;
            list-style: none;
            z-index: 1100;
        }
        .dropdown-menu li { display: block; height: auto; border-bottom: 1px solid #eee; }
        .dropdown-menu li a { display: block; padding: 12px 15px; height: auto; font-size: 13px; color:#ffffff }
        .dropdown-menu li a:hover { background-color: #1fa67a; color: #ffffff; }
        
        /* Show dropdown on hover (Desktop only) */
        @media (min-width: 769px) {
            .nav-links li:hover .dropdown-menu { display: block; }
        }

        /* --- MOBILE HAMBURGER ICON --- */
        .hamburger {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: #003366;
            z-index: 1002;
        }

        /* --- MOBILE RESPONSIVE STYLES --- */
        @media (max-width: 768px) {
            .hamburger { display: block; } /* Show icon */

            .nav-links {
                position: absolute;
                top: 70px; /* Below navbar */
                left: 0;
                width: 100%;
                background-color: #0f2a44;
                flex-direction: column;
                height: 0; /* Hidden by default */
                overflow: hidden;
                transition: height 0.3s ease-in-out;
                align-items: flex-start;
                box-shadow: 0 5px 5px rgba(0,0,0,0.1);
            }
/* Mobile adjustment */
@media (max-width: 768px) {
    .logo-img {
        height: 50px; /* slightly smaller on mobile */
    }
}
            /* When menu is active (Class added via JS) */
            .nav-links.active { height: auto; padding-bottom: 20px; border-bottom: 3px solid #003366; }

            .nav-links li { width: 100%; display: block; height: auto; }
            
            .nav-links a {
                width: 100%;
                padding: 15px 20px;
                border-bottom: 1px solid #eee;
                height: auto;
                color: #ffffff;
            }
.nav-links a:hover {
        background-color: #1fa67a;
        color: #ffffff;
    }
            /* Mobile Dropdown Logic */
            .dropdown-menu {
                position: static; /* Stack naturally */
                box-shadow: none;
                border: none;
                background-color: #12385d;
                padding-left: 20px; /* Indent sub-items */
                display: none; /* Hidden until clicked */
            }

            /* Reveal dropdown when parent has 'show-dropdown' class */
            li.show-dropdown .dropdown-menu { display: block; }
            
            /* Rotate arrow when open */
            li.show-dropdown > a .fa-chevron-down { transform: rotate(180deg); transition: 0.2s; }
            
            .college-name { font-size: 16px; }
        }

        @keyframes scrollText { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }
    </style>
</head>
<body>

<header class="header-wrapper">
    

    <nav class="main-navbar">
        <a href="#" class="brand-area">
            <img src="/pic/kaushalb.png" alt="Logo" class="logo-img" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2231/2231647.png'">
            <div class="brand-text">
                <h1 class="college-name md:text-xl font-bold  leading-tight" style="color:#f2f1f7;">Govt. ITI Nawada</h1>
            <p class="college-sub md:text-xs font-medium tracking-wide" style="color:#faf7fa;">AFFILIATED TO NCVT • GOVT. OF BIHAR</p>
            </div>
        </a>

        <div class="hamburger" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            
            <li id="trade-menu">
                <a href="trade.php" >
                    Trades 
                </a>
                
            </li>

            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="testpage.php">Test</a></li>
          <li class="has-dropdown" id="download-menu">
  <a href="#" onclick="toggleDownload(event)">
    Download <i class="fas fa-chevron-down" style="margin-left:6px;"></i>
  </a>

  <ul class="dropdown-menu">
    <li>
      <a href="https://drive.google.com/file/d/1WgadDoRmpf4qytGn8T6mAt2z7mTqdp-z/view" download>
        <i class="fas fa-file-pdf"></i> Progress Card
      </a>
    </li>
    <li>
      <a href="https://drive.google.com/file/d/1Aee1kmEk2ucjIi47bvLJdKHtB6CzhFES/view" download>
        <i class="fas fa-file-pdf"></i> Advance Plan
      </a>
    </li>

    <li>
      <a href="https://drive.google.com/file/d/18cN55O4ZGS-X5MpByRbPppIXLyjuzid9/view" download>
        <i class="fas fa-file-pdf"></i> Lesson Plan
      </a>
    </li>

    <li>
      <a href="https://drive.google.com/file/d/1BP5OwDQQEthtjl3y17SVm1t_KFhzFePC/view" download>
        <i class="fas fa-file-pdf"></i> Demonstration Plan
      </a>
    </li>
  </ul>
</li>
            
          <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<script>
    // 1. Toggle Mobile Menu (Hamburger)
    function toggleMenu() {
        const nav = document.getElementById('navLinks');
        nav.classList.toggle('active');
    }

    // 2. Toggle Dropdown on Mobile
    function toggleDropdown() {
        // Only trigger on mobile screens
        if (window.innerWidth <= 768) {
            const li = document.getElementById('trade-menu');
            li.classList.toggle('show-dropdown');
        }
    }

    // 3. Weather Logic
    function getLocation() {
        const txt = document.getElementById("weather-txt");
        if (navigator.geolocation) {
            txt.innerText = "...";
            navigator.geolocation.getCurrentPosition(pos => {
                fetch(`https://api.open-meteo.com/v1/forecast?latitude=${pos.coords.latitude}&longitude=${pos.coords.longitude}&current_weather=true`)
                .then(r => r.json())
                .then(d => txt.innerText = d.current_weather.temperature + "°C")
                .catch(() => txt.innerText = "NA");
            }, () => txt.innerText = "Off");
        } else { txt.innerText = "NA"; }
    }
</script>



</body>
</html>