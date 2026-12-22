<footer style="background-color: #003366; color: #fff; font-family: 'Segoe UI', sans-serif; margin-top: auto;">
    
    <div class="footer-container">
        
        <div class="footer-col">
            <h3 class="footer-heading">About Institute</h3>
            <p class="footer-text">
                Government Industrial Training Institute (ITI) is dedicated to providing quality technical education and skill development to empower the youth for a better future.
            </p>
            <div class="social-icons">
                <a href="https://www.facebook.com/profile.php?id=61597570225343" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3 class="footer-heading">Quick Links</h3>
            <ul class="footer-links">
                <li><a href="#"><i class="fas fa-angle-right"></i> Admission Process</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Student Portal</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> NCVT MIS Result</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Trade Syllabus</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Apprenticeship</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3 class="footer-heading">Reach Us</h3>
            <div class="contact-row">
                <i class="fas fa-map-marker-alt"></i>
                <span>Govt. ITI College Campus,<br>Near Main Road, Nawada,<br>Bihar - 805110</span>
            </div>
            <div class="contact-row">
                <i class="fas fa-phone-alt"></i>
                <span>+91 XXXXXXXXXX</span>
            </div>
            <div class="contact-row">
                <i class="fas fa-envelope"></i>
                <span>principal.itinawada@gmail.com</span>
            </div>
            <div class="contact-row">
                <i class="fas fa-clock"></i>
                <span>Mon - Sat: 10:00 AM - 05:00 PM</span>
            </div>
        </div>

        <div class="footer-col">
            <h3 class="footer-heading">Find on Map</h3>
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps?q=Govt%20ITI%20Nawada%20Bihar&output=embed" 
                    width="100%" 
                    height="180" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> Government ITI College. All Rights Reserved.</p>
        <p>Designed & Developed by Prakash & APDigi.</p>
    </div>

    <style>
        /* MAIN LAYOUT */
        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            gap: 30px;
        }

        .footer-col {
            flex: 1;
            min-width: 250px; /* Ensures responsiveness */
        }

        /* HEADINGS */
        .footer-heading {
            font-size: 18px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Yellow underline for headings */
        .footer-heading::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background-color: #ffcc00;
        }

        /* TEXT & LINKS */
        .footer-text {
            font-size: 14px;
            line-height: 1.6;
            color: #ddd;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #ddd;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            color: #ffcc00; /* Yellow hover */
            padding-left: 5px; /* Slide effect */
        }

        /* CONTACT ICONS */
        .contact-row {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #ddd;
        }
        
        .contact-row i {
            color: #ffcc00; /* Icon color */
            margin-top: 3px;
        }

        /* SOCIAL ICONS */
        .social-icons {
            display: flex;
            gap: 10px;
        }

        .social-icons a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            background-color: rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 50%;
            text-decoration: none;
            transition: 0.3s;
        }

        .social-icons a:hover {
            background-color: #ffcc00;
            color: #003366;
            transform: translateY(-3px);
        }

        /* MAP */
        .map-container iframe {
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* COPYRIGHT BOTTOM */
        .footer-bottom {
            background-color: #002244; /* Darker blue */
            padding: 15px 20px;
            text-align: center;
            font-size: 13px;
            color: #aaa;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                padding: 30px 20px;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
    </style>
</footer>