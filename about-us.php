<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'about-us';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zetech University | School of Education, Arts & Social Sciences</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
    color: #333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* ================= HEADER ================= */
header {
    background-color: #ffffff; /* Changed to white */
    padding: 15px 40px;
    display: flex;
    align-items: center;
    gap: 20px;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1); /* Added shadow for visibility */
}

header img {
    height: 50px;
}

header h1 {
    color: #102A44; /* Changed to dark blue for contrast on white */
    font-size: 18px;
    font-weight: bold;
    text-transform: uppercase;
}

nav {
    margin-left: auto;
}

nav a {
    color: #102A44; /* Changed to dark blue for contrast on white */
    margin-left: 25px;
    text-decoration: none;
    font-weight: bold;
}

nav a:hover {
    text-decoration: underline;
    color: #800000; /* Maroon color on hover */
}

/* ================= HERO IMAGE ================= */
.hero {
    width: 100%;
    height: 100vh;
    margin-top: 80px;
    background-image: url('hospitality.jpg');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center 58%;
}

/* ================= CONTENT ================= */
.section {
    max-width: 1000px;
    margin: 60px auto;
    padding: 0 20px;
}

.section h2 {
    text-align: center;
    color: #102A44;
    font-size: 32px;
    margin-bottom: 25px;
}

.section h3 {
    color: #102A44;
    margin-top: 30px;
}

.section p {
    font-size: 17px;
    line-height: 1.8;
    margin-bottom: 20px;
}

/* ================= CORE VALUES ================= */
.values {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

.value-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.value-card h3 {
    color: #102A44;
    margin-bottom: 10px;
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
    background-color: #800000; /* Maroon color */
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
@media (max-width: 768px) {
    .hero {
        height: 60vh;
    }

    header {
        flex-direction: column;
        align-items: flex-start;
    }

    nav {
        margin-top: 10px;
    }

    nav a {
        margin-left: 0;
        margin-right: 15px;
        font-size: 14px;
    }
    
    .footer-container {
        grid-template-columns: 1fr;
        gap: 30px;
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

<!-- ================= HEADER ================= -->
<header>
    <img src="logo.jpg" alt="Zetech University Logo">
    <h1>ZETECH SCHOOL OF EDUCATION, ARTS AND SOCIAL SCIENCES</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="about-us.php">About Us</a>
        
        <!-- Departments Link - now goes directly to department.php -->
        <a href="department.php">Departments</a>
        
        <a href="contact-us.php">Contact Us</a>
    </nav>
</header>

<!-- ================= HERO IMAGE ================= -->
<section class="hero"></section>

<!-- ================= ABOUT CONTENT ================= -->
<section class="section">
    <h2>🏛️ About Us</h2>

    <p>
        Zetech University is committed to providing quality education that nurtures innovation, creativity, and professional excellence. We foster an inclusive academic environment that empowers learners from diverse backgrounds and prepares them for meaningful contribution to society.
    </p>

    <p>
        Through academic excellence, industry relevance, and community engagement, we equip our students with the knowledge, skills, and values required to succeed in a rapidly evolving global landscape.
    </p>

    <!-- ===== Vision ===== -->
    <h3>🎯 Our Vision</h3>
    <p>
        To be a premier university that produces globally competitive graduates through innovation, research, and excellence in teaching and learning.
    </p>

    <!-- ===== Mission ===== -->
    <h3>🚀 Our Mission</h3>
    <p>
        To provide accessible, quality, and industry-driven education through effective teaching, research, and community engagement.
    </p>

    <!-- ===== Philosophy ===== -->
    <h3>📘 Our Philosophy</h3>
    <p>
        Zetech University believes in nurturing and inspiring an intellectually curious, adaptable, and innovative generation guided by strong ethical values and a commitment to lifelong learning.
    </p>

    <!-- ===== Core Values ===== -->
    <h2>💎 Core Values</h2>

    <div class="values">
        <div class="value-card">
            <h3>Integrity</h3>
            <p>We do what is ethical.</p>
        </div>

        <div class="value-card">
            <h3>Customer Focus</h3>
            <p>We are here for you.</p>
        </div>

        <div class="value-card">
            <h3>Innovation</h3>
            <p>We are not afraid to explore.</p>
        </div>

        <div class="value-card">
            <h3>Teamwork</h3>
            <p>We are smarter together.</p>
        </div>

        <div class="value-card">
            <h3>Excellence</h3>
            <p>We do it well.</p>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
    <div class="footer-container">
        <!-- Schools & Institutes Column -->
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
        
        <!-- Other Links Column -->
        <div class="footer-section">
            <h3>Other Links</h3>
            <ul class="footer-links">
                <li><a href="https://www.zetech.ac.ke" target="_blank"><i class="fas fa-globe"></i> Zetech Website</a></li>
                <li><a href="https://sajili.zetech.ac.ke" target="_blank"><i class="fas fa-user-plus"></i> Sajili (Student Portal)</a></li>
                <li><a href="https://library.zetech.ac.ke" target="_blank"><i class="fas fa-book"></i> Library</a></li>
                <li><a href="https://alumni.zetech.ac.ke" target="_blank"><i class="fas fa-graduation-cap"></i> Alumni</a></li>
            </ul>
        </div>
        
        <!-- Contact Us Column -->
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
    
    <!-- Maroon bar with the specific text -->
    <div class="footer-bottom-bar">
        <p>© 2026 School of Education, Arts and Social Sciences</p>
    </div>
</footer>

</body>
</html>
