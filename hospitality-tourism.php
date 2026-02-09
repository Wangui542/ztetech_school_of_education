<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hospitality & Tourism | Programmes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    color: #333;
    background-color: #f4f6f8;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* ================= HEADER ================= */
header {
    background-color: #ffffff;
    padding: 15px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

header img {
    height: 50px;
}

.header-title {
    color: #102A44;
    font-weight: bold;
    font-size: 16px;
    text-transform: uppercase;
}

nav {
    display: flex;
    align-items: center;
}

nav a {
    color: #102A44;
    margin-left: 25px;
    text-decoration: none;
    font-weight: bold;
}

nav a:hover {
    text-decoration: underline;
    color: #800000;
}

/* ================= HERO - SMALLER ================= */
.hero {
    height: 300px;
    background: url('tourism.jpg') no-repeat center center;
    background-size: cover;
    margin-top: 0;
    position: relative;
}

/* ================= PAGE TITLE ================= */
.page-title {
    background-color: #ffffff;
    text-align: center;
    padding: 40px 20px;
    margin-top: 0;
}

.page-title h1 {
    color: #102A44;
    font-size: 36px;
    margin-bottom: 10px;
}

.page-title p {
    color: #666;
    font-size: 18px;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ================= CONTENT ================= */
.container {
    max-width: 1100px;
    margin: 60px auto;
    padding: 0 20px;
}

.department-box {
    background: #ffffff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.department-box h2 {
    color: #102A44;
    margin-bottom: 20px;
    font-size: 28px;
    padding-bottom: 10px;
}

.department-box p {
    margin-bottom: 30px;
    line-height: 1.7;
    font-size: 16px;
    color: #555;
}

/* ================= PROGRAMMES - NO LINES ================= */
.programme-section {
    margin-bottom: 30px;
}

.programme-section:last-child {
    margin-bottom: 0;
}

.programme-section h3 {
    color: #800000;
    font-size: 22px;
    margin-bottom: 15px;
}

.programme-section ul {
    padding-left: 25px;
}

.programme-section li {
    margin-bottom: 10px;
    line-height: 1.6;
    font-size: 16px;
    color: #444;
}

/* ================= BACK BUTTON ================= */
.back-btn {
    display: inline-block;
    margin-top: 30px;
    padding: 12px 28px;
    background-color: #102A44;
    color: #ffffff;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    transition: all 0.3s ease;
    border: 2px solid #102A44;
}

.back-btn:hover {
    background-color: transparent;
    color: #102A44;
}

/* ================= FOOTER ================= */
footer {
    background-color: #102A44;
    color: #ffffff;
    padding: 40px 20px 0 20px;
    margin-top: auto;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 40px;
}

.footer-section h3 {
    color: #ffffff;
    font-size: 18px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(255,255,255,0.2);
}

.footer-links {
    list-style-type: none;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: #ddd;
    text-decoration: none;
    transition: color 0.3s;
    display: block;
    padding: 5px 0;
}

.footer-links a:hover {
    color: #ffffff;
    text-decoration: underline;
    padding-left: 5px;
}

.contact-info {
    list-style-type: none;
}

.contact-info li {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-start;
    line-height: 1.5;
}

.contact-info li i {
    margin-right: 10px;
    min-width: 20px;
    color: #4FC3F7;
}

.social-media {
    margin-top: 20px;
}

.social-link {
    display: inline-flex;
    align-items: center;
    color: #ddd;
    text-decoration: none;
    padding: 8px 12px;
    background-color: rgba(255,255,255,0.1);
    border-radius: 4px;
    transition: all 0.3s;
}

.social-link:hover {
    background-color: rgba(255,255,255,0.2);
    color: #ffffff;
    transform: translateY(-2px);
}

.social-link i {
    margin-right: 8px;
    color: #4FC3F7;
}

/* Maroon bar at the bottom */
.footer-bottom-bar {
    background-color: #800000;
    padding: 15px 20px;
    margin-top: 40px;
    text-align: center;
}

.footer-bottom-bar p {
    color: #ffffff;
    font-size: 16px;
    margin: 0;
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px) {
    header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        padding: 15px 20px;
    }

    nav {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    nav a {
        margin-left: 0;
        margin-right: 15px;
        font-size: 14px;
    }

    .hero {
        height: 200px;
    }
    
    .page-title h1 {
        font-size: 26px;
    }
    
    .page-title p {
        font-size: 16px;
    }
    
    .footer-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .department-box {
        padding: 25px 20px;
    }
    
    .programme-section h3 {
        font-size: 20px;
    }
}

@media(min-width: 1024px) {
    .footer-container {
        grid-template-columns: repeat(3, 1fr);
    }
}
</style>
</head>

<body>

<header>
    <div class="header-left">
        <img src="logo.jpg" alt="Zetech University Logo">
        <div class="header-title">
            ZETECH SCHOOL OF EDUCATION, ARTS & SOCIAL SCIENCES
        </div>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="about-us.php">About Us</a>
        <a href="department.php">Departments</a>
        <a href="contact-us.php">Contact Us</a>
    </nav>
</header>

<!-- SMALLER IMAGE -->
<section class="hero"></section>

<!-- PAGE TITLE WITH DESCRIPTION -->
<section class="page-title">
    <h1>Department of Hospitality & Tourism</h1>
    <p>Preparing professionals for the dynamic hospitality and tourism industry through innovative programmes and practical training.</p>
</section>

<!-- ================= CONTENT ================= -->
<div class="container">

    <div class="department-box">
        <h2>Programmes Offered</h2>
        <p>
            The Department of Hospitality & Tourism offers accredited programmes
            designed to prepare graduates for professional practice, research, and leadership
            in the hospitality and tourism industry. Our programmes combine theoretical knowledge
            with hands-on experience through industry partnerships and practical training.
        </p>

        <div class="programme-section">
            <h3>Undergraduate Programmes</h3>
            <ul>
                <li>Bachelor of Science in Hospitality and Tourism Management</li>
                <li>Bachelor of Arts in International Relations and Diplomacy</li>
            </ul>
        </div>

        <div class="programme-section">
            <h3>Diploma Programmes</h3>
            <ul>
                <li>Diploma in Hospitality Management</li>
                <li>Diploma in Tourism Management</li>
            </ul>
        </div>

        <div class="programme-section">
            <h3>Certificate Programmes</h3>
            <ul>
                <li>Certificate in Hospitality and Tourism Management</li>
            </ul>
        </div>

        <a href="department.php" class="back-btn">← Back to Departments</a>
    </div>

</div>

<!-- ================= FOOTER ================= -->
<footer>
    <div class="footer-container">
        <div class="footer-section">
            <h3>Schools & Institutes</h3>
            <ul class="footer-links">
                <li><a href="#">School of ICT, Media & Engineering</a></li>
                <li><a href="#">Zetech Law School</a></li>
                <li><a href="#">School of Health Sciences</a></li>
                <li><a href="#">School of Education, Arts & Social Sciences</a></li>
                <li><a href="#">School of Business & Economics</a></li>
                <li><a href="#">ZU TVET CENTRE (ZBTI)</a></li>
                <li><a href="#">Corporate Academy</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3>Other Links</h3>
            <ul class="footer-links">
                <li><a href="https://www.zetech.ac.ke" target="_blank"><i class="fas fa-globe"></i> Zetech Website</a></li>
                <li><a href="https://sajili.zetech.ac.ke" target="_blank"><i class="fas fa-user-plus"></i> Sajili (Student Portal)</a></li>
                <li><a href="https://library.zetech.ac.ke" target="_blank"><i class="fas fa-book"></i> Library</a></li>
                <li><a href="https://alumni.zetech.ac.ke" target="_blank"><i class="fas fa-graduation-cap"></i> Alumni</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3>Contact us</h3>
            <ul class="contact-info">
                <li>
                    <i class="fas fa-university"></i>
                    <span>Zetech University,<br>Main Campus, Off Thika Road - Ruiru<br>P.O. Box 2768 00200, Nairobi.</span>
                </li>
                <li>
                    <i class="fas fa-envelope"></i>
                    <span>Email: <a href="mailto:info@zetech.ac.ke" style="color: #ddd;">info@zetech.ac.ke</a></span>
                </li>
                <li>
                    <i class="fas fa-phone"></i>
                    <span>Call: <a href="tel:0719034500" style="color: #ddd;">0719034500</a></span>
                </li>
                <li>
                    <i class="fab fa-whatsapp"></i>
                    <span>WhatsApp: <a href="https://wa.me/254706622557" style="color: #ddd;">0706622557</a></span>
                </li>
                <li>
                    <i class="fab fa-twitter"></i>
                    <span>Twitter: <a href="https://twitter.com/zetechuni" target="_blank" style="color: #ddd;">@ZetechUni</a></span>
                </li>
            </ul>
            
            <div class="social-media">
                <a href="https://twitter.com/zetechuni" class="social-link" target="_blank">
                    <i class="fab fa-twitter"></i>
                    Follow us on Twitter
                </a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom-bar">
        <p>© 2026 School of Education, Arts and Social Sciences</p>
    </div>
</footer>

</body>
</html>