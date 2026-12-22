<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Govt ITI Body | Future Skills Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg: #ffffff;
            --surface: #f8fafc;
            --primary: #0f172a;
            --accent: #06b6d4;
            --text-p: #475569;
            --border: #e2e8f0;
            --glass: rgba(255, 255, 255, 0.7);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: var(--primary); line-height: 1.5; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 2rem; }

        /* --- HERO: IMMERSIVE SLIDER --- */
        .slider-section {
            position: relative;
            height: 90vh;
            background: #000;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s cubic-bezier(0.4, 0, 0.2, 1), transform 6s linear;
            transform: scale(1.1);
        }

        .slide.active { opacity: 0.7; transform: scale(1); z-index: 1; }
        .slide-overlay { position: absolute; inset: 0; background: linear-gradient(to top, #0f172a, transparent); z-index: 2; }

        .slide-content {
            position: relative;
            z-index: 3;
            max-width: 800px;
            margin-left: 5%;
            color: white;
            padding: 2rem;
        }

        .slide-content h2 { font-size: 5rem; font-weight: 800; line-height: 1; margin-bottom: 1.5rem; letter-spacing: -0.05em; }
        .slide-content p { font-size: 1.25rem; opacity: 0.9; font-weight: 400; border-left: 4px solid var(--accent); padding-left: 1.5rem; }

        /* --- BENTO ABOUT SECTION --- */
        .about-section { padding: 120px 0; }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: auto auto;
            gap: 1.5rem;
        }

        .bento-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 2rem;
            padding: 2.5rem;
            transition: all 0.4s ease;
        }

        .bento-item:hover { transform: translateY(-5px); border-color: var(--accent); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

        .item-lg { grid-column: span 2; grid-row: span 2; display: flex; flex-direction: column; justify-content: center; }
        .item-sm { grid-column: span 1; text-align: center; }

        .section-tag { color: var(--accent); font-weight: 700; text-transform: uppercase; font-size: 0.875rem; letter-spacing: 0.1em; margin-bottom: 1rem; display: block; }
        .bento-item h2 { font-size: 2.5rem; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 1.5rem; }
        .bento-item p { color: var(--text-p); font-size: 1.1rem; }

        .stat-num { font-size: 3rem; font-weight: 800; color: var(--accent); display: block; }
        .stat-label { font-weight: 600; color: var(--primary); margin-top: 0.5rem; display: block; }

        /* --- TRADES: THE SKILLS HUB --- */
        .trades-section { padding: 120px 0; background: var(--primary); color: white; border-radius: 4rem 4rem 0 0; }
        .trade-header { margin-bottom: 4rem; text-align: center; }
        .trade-header h2 { font-size: 3.5rem; font-weight: 800; }

        .trade-category-label { background: var(--accent); color: var(--primary); padding: 0.5rem 1.5rem; border-radius: 2rem; font-weight: 700; margin-bottom: 2rem; display: inline-block; }

        .trade-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 4rem; }
        
        .trade-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 1.5rem;
            padding: 2rem;
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .trade-card:hover { background: rgba(255,255,255,0.1); border-color: var(--accent); }

        .trade-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; }
        .trade-icon { width: 60px; height: 60px; background: rgba(6, 182, 212, 0.2); color: var(--accent); border-radius: 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; text-decoration: none; }
        .trade-icon:hover { background: var(--accent); color: var(--primary); }

        .trade-card h3 { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; }
        .trade-card p { opacity: 0.7; font-size: 0.95rem; margin-bottom: 2rem; }

        .trade-btns { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
        .t-btn { padding: 0.8rem; border-radius: 0.75rem; text-decoration: none; text-align: center; font-weight: 600; font-size: 0.875rem; transition: 0.3s; }
        .btn-sy { background: white; color: var(--primary); }
        .btn-nt { background: transparent; border: 1px solid rgba(255,255,255,0.2); color: white; }
        .t-btn:hover { transform: scale(1.05); }

        /* --- SCHEMES & STRUCTURE --- */
        .scheme-section { padding: 120px 0; background: var(--surface); }
        .scheme-card { background: white; border-radius: 2rem; padding: 3rem; border: 1px solid var(--border); height: 100%; }
        .scheme-icon { font-size: 2.5rem; color: var(--accent); margin-bottom: 1.5rem; }
        .scheme-tags { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1.5rem; }
        .s-tag { background: var(--surface); padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 600; border: 1px solid var(--border); }

        .structure-box { background: var(--primary); color: white; border-radius: 3rem; overflow: hidden; display: flex; align-items: center; margin-top: 60px; }
        .struct-img { flex: 1; height: 500px; }
        .struct-img img { width: 100%; height: 100%; object-fit: cover; }
        .struct-text { flex: 1; padding: 4rem; }
        .struct-list { list-style: none; margin-top: 2rem; }
        .struct-list li { margin-bottom: 1rem; display: flex; align-items: center; gap: 1rem; font-weight: 500; }
        .struct-list i { color: var(--accent); }

        @media (max-width: 1024px) {
            .bento-grid { grid-template-columns: 1fr 1fr; }
            .slide-content h2 { font-size: 3rem; }
            .structure-box { flex-direction: column; }
        }
        @media (max-width: 640px) {
            .bento-grid { grid-template-columns: 1fr; }
            .container { padding: 0 1rem; }
        }
    </style>
</head>
<body>

    <section class="slider-section">
        <div class="slide active" style="background-image: url('/pic/main.png');"></div>
        <div class="slide" style="background-image: url('/pic/inaugration.png');"></div>
        <div class="slide" style="background-image: url('/pic/resultdays.png');"></div>
        <div class="slide-overlay"></div>
        
        <div class="slide-content">
            <h2 id="slide-title">Entrance</h2>
            <p id="slide-desc">Government ITI Nawada - Building the Future of Bihar with advanced technical skills and industry excellence.</p>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="bento-grid">
                <div class="bento-item item-lg">
                    <span class="section-tag">Institutional Profile</span>
                    <h2>Engineering a Better Bihar</h2>
                    <p>Established under the Dept. of Labour & Employment, Govt. of Bihar, our institute serves as a premier technical hub. We transform students into skilled professionals ready for the global industrial landscape.</p>
                </div>
                
                <div class="bento-item item-sm">
                    <i class="fas fa-tools stat-num" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <span class="stat-num">12</span>
                    <span class="stat-label">NCVT Trades</span>
                </div>
                
                <div class="bento-item item-sm">
                    <i class="fas fa-user-graduate stat-num" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <span class="stat-num">300+</span>
                    <span class="stat-label">Annual Seats</span>
                </div>

                <div class="bento-item item-sm" style="grid-column: span 2;">
                    <span class="section-tag">Placements</span>
                    <h3>Carrier Ready</h3>
                    <p>Dedicated Training & Placement Cell focused on NAPS Apprenticeships and Nationwide Job Fairs.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="trades-section">
        <div class="container">
            <div class="trade-header">
                <span class="section-tag" style="color: var(--accent);">Skills Catalog</span>
                <h2>Find Your Expertise</h2>
            </div>

            <span class="trade-category-label">2-Year Engineering Trades</span>
            <div class="trade-grid">
                <div class="trade-card">
                    <div class="trade-top">
                        <div class="trade-info">
                            <h3>Electrician</h3>
                            <p>Power, Motors & Industrial Wiring.</p>
                        </div>
                        <a href="https://bharatskills.gov.in/Home/StudyMaterial?var=WSdYV6aWadK8jUuNKxoBWg==&Default=YES" class="trade-icon"><i class="fas fa-bolt"></i></a>
                    </div>
                    <div class="trade-btns">
                        <a href="pdf/el/index.php" class="t-btn btn-sy">Syllabus</a>
                        <a href="#" class="t-btn btn-nt">Notes</a>
                    </div>
                </div>

                <div class="trade-card">
                    <div class="trade-top">
                        <div class="trade-info">
                            <h3>Electronics Mech.</h3>
                            <p>Sensors, PCB Design & Micro-chips.</p>
                        </div>
                        <a href="https://bharatskills.gov.in/Home/StudyMaterial?var=CaklmiQC3MzQgfUBpEM+wg==&Default=YES" class="trade-icon"><i class="fas fa-microchip"></i></a>
                    </div>
                    <div class="trade-btns">
                        <a href="pdf/em/index.php" class="t-btn btn-sy">Syllabus</a>
                        <a href="#" class="t-btn btn-nt">Notes</a>
                    </div>
                </div>

                <div class="trade-card">
                    <div class="trade-top">
                        <div class="trade-info">
                            <h3>Fitter</h3>
                            <p>Precision Assembly & Heavy Metals.</p>
                        </div>
                        <a href="https://bharatskills.gov.in/Home/StudyMaterial?var=HIryMME3UqmQNYriQLEEFA==&Default=YES" class="trade-icon"><i class="fas fa-wrench"></i></a>
                    </div>
                    <div class="trade-btns">
                        <a href="pdf/ft/index.php" class="t-btn btn-sy">Syllabus</a>
                        <a href="#" class="t-btn btn-nt">Notes</a>
                    </div>
                </div>
            </div>

            <span class="trade-category-label">1-Year Accelerated Trades</span>
            <div class="trade-grid">
                <div class="trade-card">
                    <div class="trade-top">
                        <div class="trade-info">
                            <h3>Welder</h3>
                            <p>Fabrication & Advanced Gas Welding.</p>
                        </div>
                        <a href="#" class="trade-icon"><i class="fas fa-fire-alt"></i></a>
                    </div>
                    <div class="trade-btns">
                        <a href="pdf/wl/index.php" class="t-btn btn-sy">Syllabus</a>
                        <a href="#" class="t-btn btn-nt">Notes</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="scheme-section">
        <div class="container">
            <h2 style="font-size: 3rem; font-weight: 800; margin-bottom: 3rem; text-align: center;">Govt Initiatives</h2>
            <div class="bento-grid" style="grid-template-rows: auto;">
                
                <div class="scheme-card" style="grid-column: span 2;">
                    <i class="fas fa-laptop-house scheme-icon"></i>
                    <h3>KYP (BSDM)</h3>
                    <p>Comprehensive 240-hour training in IT, Language, and Soft Skills by the Govt. of Bihar.</p>
                    <div class="scheme-tags">
                        <span class="s-tag">3 Months</span>
                        <span class="s-tag">10th Pass</span>
                        <span class="s-tag">BSDM Certificate</span>
                    </div>
                </div>

                <div class="scheme-card">
                    <i class="fas fa-solar-panel scheme-icon"></i>
                    <h3>PM Surya Ghar</h3>
                    <p>Specialized Solar Technician training under the free electricity scheme.</p>
                    <div class="scheme-tags"><span class="s-tag">5 Days Rapid</span></div>
                </div>

                <div class="scheme-card">
                    <i class="fas fa-hammer scheme-icon"></i>
                    <h3>PM Vishwakarma</h3>
                    <p>Toolkit grants and support for traditional artisans.</p>
                    <div class="scheme-tags"><span class="s-tag">Toolkit Incentive</span></div>
                </div>
            </div>

            <div class="structure-box">
                <div class="struct-img">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80" alt="Training" loading="lazy">
                </div>
                <div class="struct-text">
                    <span class="section-tag" style="color: var(--accent);">Our Model</span>
                    <h2>Academic Structure</h2>
                    <p>Compliance with DGT standards, prioritizing hands-on experience over traditional lecturing.</p>
                    <ul class="struct-list">
                        <li><i class="fas fa-check-circle"></i> 70% Practical / 30% Theory Ratio</li>
                        <li><i class="fas fa-check-circle"></i> Biometric Attendance (BAS)</li>
                        <li><i class="fas fa-check-circle"></i> Industry 4.0 Workshops</li>
                        <li><i class="fas fa-check-circle"></i> Monthly CBT Mock Tests</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <script>
        const slideData = [
            {title: "Entrance", desc: "Government ITI Nawada - Building the Future of Bihar."},
            {title: "Excellence", desc: "Inauguration of Tata Tech: Advanced Industry Training."},
            {title: "Achievement", desc: "Dikshant Samaroh: Celebrating our top ranking students."}
        ];
        
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const titleEl = document.getElementById('slide-title');
        const descEl = document.getElementById('slide-desc');

        function updateSlide() {
            slides.forEach(s => s.classList.remove('active'));
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
            
            titleEl.style.opacity = 0;
            descEl.style.opacity = 0;
            
            setTimeout(() => {
                titleEl.innerText = slideData[currentSlide].title;
                descEl.innerText = slideData[currentSlide].desc;
                titleEl.style.opacity = 1;
                descEl.style.opacity = 1;
            }, 500);
        }
        setInterval(updateSlide, 6000);
    </script>
</body>
</html>