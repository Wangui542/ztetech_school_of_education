<?php
session_start();

// Direct database connection
$conn = null;
$news_articles = [];
$alumni_stories = [];
$quick_facts = [];

try {
    // Connect to your database
    $conn = new mysqli('localhost', 'root', '', 'zetech_school_of_education');
    
    if (!$conn->connect_error) {
        $conn->set_charset("utf8mb4");
        
        // Fetch news articles
        $news_sql = "SELECT * FROM news ORDER BY created_at DESC LIMIT 3";
        $news_result = $conn->query($news_sql);
        if ($news_result) {
            $news_articles = $news_result->fetch_all(MYSQLI_ASSOC);
        }

        // Fetch alumni stories
        $alumni_sql = "SELECT * FROM `alumni stories` ORDER BY created_at DESC LIMIT 2";
        $alumni_result = $conn->query($alumni_sql);
        if ($alumni_result) {
            $alumni_stories = $alumni_result->fetch_all(MYSQLI_ASSOC);
        }

        // Fetch quick facts
        $facts_sql = "SELECT * FROM `quick facts` ORDER BY id LIMIT 3";
        $facts_result = $conn->query($facts_sql);
        if ($facts_result) {
            $quick_facts = $facts_result->fetch_all(MYSQLI_ASSOC);
        }
    }
} catch (Exception $e) {
    // Connection failed, but that's OK - page will show fallback content
    error_log("Database error: " . $e->getMessage());
}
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
/* ALL YOUR EXISTING CSS STAYS EXACTLY THE SAME */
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
    background-color: #ffffff;
    padding: 15px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 100;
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
    font-size: 15px;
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

/* Apply Button in Header */
nav .apply-btn {
    background-color: #800000;
    color: white !important;
    padding: 8px 20px;
    border-radius: 5px;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-left: 25px;
}

nav .apply-btn:hover {
    background-color: #a00000;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* ================= HERO ================= */
.hero {
    height: 100vh;
    position: relative;
    overflow: hidden;
    margin-top: 80px;
}

.hero-slides {
    width: 100%;
    height: 100%;
    position: relative;
}

.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    opacity: 0;
    transform: scale(1.1);
    transition: all 8s ease-in-out;
}

.hero-slide.active {
    opacity: 1;
    transform: scale(1);
}

.hero-slide:nth-child(1) {
    background-image: url('education.jpg');
}

.hero-slide:nth-child(2) {
    background-image: url('hospitality.jpg');
}

/* ================= INTRODUCTION SECTION ================= */
.intro-section {
    text-align: center;
    margin: 40px auto 30px auto;
    padding: 0 20px;
    max-width: 1100px;
}

.intro-heading h1 {
    color: #102A44;
    font-size: 32px;
    margin-bottom: 25px;
    line-height: 1.3;
}

.intro-description {
    text-align: left;
    line-height: 1.8;
    margin-top: 20px;
    padding: 0;
    background: none;
    border-radius: 0;
    box-shadow: none;
}

.intro-description p {
    margin-bottom: 20px;
    color: #555;
    font-size: 16px;
}

/* ================= SECTION ================= */
.section {
    max-width: 1100px;
    margin: 60px auto;
    padding: 0 20px;
}

.section h2 {
    text-align: center;
    color: #102A44;
    margin-bottom: 30px;
    font-size: 32px;
}

/* ================= DEAN MESSAGE (NO BOX) ================= */
.dean-container {
    display: flex;
    align-items: flex-start;
    gap: 40px;
    margin-bottom: 0;
}

.dean-photo {
    flex: 0 0 300px;
    text-align: center;
    margin-top: 0;
}

.dean-photo img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(16,42,68,0.3);
}

.dean-photo p {
    margin-top: 10px;
    color: #102A44;
}

.dean-message {
    flex: 1;
    padding: 0;
    border-radius: 0;
    line-height: 1.8;
    margin-top: 0;
    background: none;
    box-shadow: none;
}

.dean-message p {
    margin-bottom: 20px;
    color: #555;
    font-size: 16px;
}

/* ================= NEWS & ALUMNI SLIDER ================= */
.slider-container {
    position: relative;
    overflow: hidden;
    margin: 20px auto;
    border-radius: 10px;
    background-color: #f4f6f8;
    padding: 20px 0;
    max-width: 1100px;
}

.slider-wrapper {
    display: flex;
    transition: transform 0.5s ease-in-out;
    gap: 0;
}

.slider-section {
    min-width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0 20px;
}

.slider-section h2 {
    margin-bottom: 30px;
}

.slider-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
}

.news-card, .alumni-card {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
}

.news-card:hover, .alumni-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.news-card img, .alumni-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.news-card-content, .alumni-card-content {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.news-card-content h3, .alumni-card-content h3 {
    color: #102A44;
    font-size: 18px;
    margin-bottom: 10px;
}

.news-card-content p, .alumni-card-content p {
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 15px;
    color: #555;
    flex: 1;
}

.news-card-content a, .alumni-card-content a {
    text-decoration: none;
    text-align: center;
    background-color: #800000;
    color: #fff;
    padding: 10px 15px;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s;
    margin-top: auto;
}

.news-card-content a:hover, .alumni-card-content a:hover {
    background-color: #a00000;
}

/* ================= SLIDER CONTROLS ================= */
.slider-controls {
    display: none; /* Hide the arrow controls */
}

.slider-indicators {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}

.slider-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: #ccc;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s;
}

.slider-dot.active {
    background-color: #800000;
}

/* ================= WHY CHOOSE US ================= */
.why-choose {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 40px;
}

.why-card {
    background: #ffffff;
    padding: 25px 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
    min-height: 220px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.why-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.why-card i {
    font-size: 36px;
    margin-bottom: 15px;
}

.why-card.degrees i { color: #4CAF50; }
.why-card.network i { color: #2196F3; }
.why-card.learn i { color: #FF9800; }
.why-card.quality i { color: #9C27B0; }
.why-card.realworld i { color: #009688; }

.why-card h3 {
    color: #102A44;
    margin-bottom: 10px;
    font-size: 18px;
    min-height: 44px;
}

.why-card p {
    line-height: 1.5;
    font-size: 14px;
}

/* ================= QUICK FACTS ================= */
.quick-facts {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-top: 20px;
}

.fact-card {
    background: #ffffff;
    padding: 25px 20px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    min-height: 180px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.fact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.fact-card i {
    font-size: 28px;
    margin-bottom: 12px;
    padding: 12px;
    border-radius: 50%;
    background-color: #102A44;
    color: #fff;
}

.fact-card h4 {
    color: #102A44;
    font-size: 18px;
    margin-bottom: 8px;
}

.fact-card p {
    font-size: 14px;
    color: #555;
    line-height: 1.5;
}

/* ================= FOOTER ================= */
footer {
    background-color: #102A44;
    color: #ffffff;
    padding: 40px 20px 0 20px;
    margin-top: 60px;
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
@media(max-width: 1024px) {
    .why-choose {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .quick-facts {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .intro-heading h1 {
        font-size: 28px;
    }
}

@media(max-width: 768px) {
    .dean-container {
        flex-direction: column;
        text-align: center;
    }
    
    nav a {
        margin-left: 0;
        margin-right: 15px;
        font-size: 14px;
    }
    
    nav .apply-btn {
        margin-left: 15px;
        padding: 6px 15px;
        font-size: 14px;
    }
    
    .why-choose, .quick-facts {
        grid-template-columns: 1fr;
    }
    
    .news-card img, .alumni-card img {
        height: 160px;
    }
    
    .slider-content {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .intro-heading h1 {
        font-size: 24px;
    }
    
    .intro-description p {
        font-size: 15px;
    }
}

@media(max-width: 480px) {
    header {
        padding: 10px 15px;
        flex-direction: column;
        align-items: flex-start;
    }
    
    .header-title {
        font-size: 12px;
        margin-top: 5px;
    }
    
    nav {
        margin-top: 10px;
        width: 100%;
        justify-content: space-between;
        flex-wrap: wrap;
    }
    
    nav a {
        margin-left: 0;
        margin-right: 10px;
        font-size: 12px;
        margin-bottom: 5px;
    }
    
    nav .apply-btn {
        margin-left: 0;
        padding: 5px 12px;
        font-size: 12px;
    }
}
</style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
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
        <!-- SINGLE APPLY BUTTON -->
        <a href="https://sajili.zetech.ac.ke" target="_blank" class="apply-btn">Apply Now</a>
    </nav>
</header>

<!-- ================= HERO SLIDESHOW ================= -->
<section class="hero">
    <div class="hero-slides">
        <div class="hero-slide active" data-slide="0"></div>
        <div class="hero-slide" data-slide="1"></div>
    </div>
</section>

<!-- ================= INTRODUCTION ================= -->
<section class="intro-section">
    <div class="intro-heading">
        <h1>Zetech University - School of Education, Arts & Social Sciences</h1>
    </div>
    <div class="intro-description">
        <p>Welcome to the School of Education, Arts & Social Sciences at Zetech University, a premier institution dedicated to producing competent professionals in education, creative arts, and social sciences. Our school offers a dynamic learning environment that combines academic excellence with practical skills, preparing students for successful careers in teaching, counseling, social work, media, and creative industries.</p>
        
        <p>Through our innovative curriculum, experienced faculty, and industry partnerships, we empower students to become critical thinkers, effective communicators, and responsible leaders who contribute positively to society.</p>
    </div>
</section>

<!-- ================= DEAN MESSAGE ================= -->
<section class="section">
    <h2>Dean's Message</h2>
    <div class="dean-container">
        <div class="dean-photo">
            <img src="ProfOwenNgumi.jpg" alt="Prof. Owen Ngumi">
            <p><strong>Prof. Owen Ngumi, PhD, M.Ed., B.Ed. (Sc.)</strong></p>
            <p>Associate Professor of Counseling Psychology</p>
            <p>Dean, School of Education, Arts & Social Sciences</p>
        </div>
        <div class="dean-message">
            <p>
                As the Dean School of Education, Arts and Social Sciences at Zetech University,
                I am delighted to serve and work with a diverse team of faculty, staff and
                students to build a stimulating learning and research environment.
            </p>
            <p>
                We aim to equip all our students with the knowledge and skill sets they need
                to excel in diverse work opportunities. All our programmes are accredited by
                the Commission for University Education (CUE) and are embedded in the Curriculum
                Based Education (CBE) with a keen interest in National Values, Critical Thinking,
                and Integration of ICT.
            </p>
        </div>
    </div>
</section>

<!-- ================= NEWS & ALUMNI SLIDER ================= -->
<div class="slider-container">
    <!-- ARROWS HAVE BEEN REMOVED HERE -->
    
    <div class="slider-wrapper">
        <!-- News & Events Section -->
        <div class="slider-section">
            <h2>News & Events</h2>
            <div class="slider-content">
                <?php if (!empty($news_articles)): ?>
                    <?php foreach($news_articles as $article): ?>
                    <div class="news-card">
                        <?php if (!empty($article['image'])): ?>
                        <img src="<?php echo htmlspecialchars($article['image']); ?>" 
                             alt="<?php echo htmlspecialchars($article['title']); ?>">
                        <?php else: ?>
                        <img src="default-news.jpg" alt="News Image">
                        <?php endif; ?>
                        <div class="news-card-content">
                            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                            <p><?php 
                                // Show description or truncate if too long
                                $description = $article['description'];
                                if (strlen($description) > 150) {
                                    echo htmlspecialchars(substr($description, 0, 150) . '...');
                                } else {
                                    echo htmlspecialchars($description);
                                }
                            ?></p>
                            <a href="<?php echo htmlspecialchars($article['link']); ?>">Read More</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback if no news in database -->
                    <div class="news-card">
                        <img src="9th graduation ceremony.jpg" alt="9th Graduation Ceremony">
                        <div class="news-card-content">
                            <h3>Zetech University Launches Annual Education Excellence Award</h3>
                            <p>Zetech University unveiled an annual Education Excellence Award in honour of the late Hon. Senator Dr. G.G. Kariuki during the 9th Graduation Ceremony...</p>
                            <a href="graduation-award.php">Read More</a>
                        </div>
                    </div>
                    <div class="news-card">
                        <img src="hospitality education.jpg" alt="Advancing Sustainable Hospitality">
                        <div class="news-card-content">
                            <h3>Advancing Sustainable Hospitality Education</h3>
                            <p>Zetech students attended the End-of-Year Symposium on Sustainable Travel and Tourism Agenda, recognised by UNESCO, and participated in the 2025 Getaway Tourism Fair...</p>
                            <a href="sustainable-hospitality.php">Read More</a>
                        </div>
                    </div>
                    <div class="news-card">
                        <img src="hospitality leaders.jpg" alt="Empowering Tomorrow's Hospitality Leaders">
                        <div class="news-card-content">
                            <h3>Empowering Tomorrow's Hospitality Leaders</h3>
                            <p>Hospitality and Tourism Management students visited Radisson Blu Nairobi to gain real-world insights from alumni and industry professionals...</p>
                            <a href="hospitality-leaders.php">Read More</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Alumni Stories Section -->
        <div class="slider-section">
            <h2>Alumni Stories</h2>
            <div class="slider-content">
                <?php if (!empty($alumni_stories)): ?>
                    <?php foreach($alumni_stories as $story): ?>
                    <div class="alumni-card">
                        <!-- Alumni stories table doesn't have image column, use default -->
                        <img src="alumni-default.jpg" alt="Alumni Story">
                        <div class="alumni-card-content">
                            <h3><?php echo htmlspecialchars($story['title']); ?></h3>
                            <p><?php 
                                // Show description or truncate if too long
                                $description = $story['description'];
                                if (strlen($description) > 150) {
                                    echo htmlspecialchars(substr($description, 0, 150) . '...');
                                } else {
                                    echo htmlspecialchars($description);
                                }
                            ?></p>
                            <a href="<?php echo htmlspecialchars($story['link']); ?>">Read More</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback if no alumni stories in database -->
                    <div class="alumni-card">
                        <img src="munene.jpg" alt="Evans Murangiri">
                        <div class="alumni-card-content">
                            <h3>Honouring Legacy Through Art: Evans Murangiri</h3>
                            <p>Evans Murangiri, Bachelor of Education (Arts & Social Sciences) Class of 2025, gifted the Vice Chancellor a sketch during the ROOTED in Hope launch...</p>
                            <a href="evans-murangiri.php">Read More</a>
                        </div>
                    </div>
                    <div class="alumni-card">
                        <img src="johnstone.jpg" alt="Johnstone Musau">
                        <div class="alumni-card-content">
                            <h3>Alumnus Donates Authored Books to University Library</h3>
                            <p>Johnstone Musau, Class of 2024, donated his newly published books to the Zetech University Library, inspiring students and future scholars...</p>
                            <a href="johnstone-musau.php">Read More</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="slider-indicators">
        <button class="slider-dot active" data-slide="0"></button>
        <button class="slider-dot" data-slide="1"></button>
    </div>
</div>

<!-- ================= WHY CHOOSE US ================= -->
<section class="section">
    <h2>Why Choose Us</h2>
    <div class="why-choose">
        <!-- Static content for Why Choose Us (no database table for this) -->
        <div class="why-card degrees">
            <i class="fas fa-shield-alt"></i>
            <h3>Degrees You Can Trust</h3>
            <p>All programmes are fully approved by the Commission for University Education (CUE).</p>
        </div>
        <div class="why-card network">
            <i class="fas fa-users"></i>
            <h3>A Huge Network for Jobs</h3>
            <p>Join over 75,000 Zetech alumni working in Kenya and across the world.</p>
        </div>
        <div class="why-card learn">
            <i class="fas fa-laptop"></i>
            <h3>Learn Your Way</h3>
            <p>Blended learning that combines online flexibility with hands-on campus experience.</p>
        </div>
        <div class="why-card quality">
            <i class="fas fa-globe-africa"></i>
            <h3>International Quality</h3>
            <p>ISO-certified systems ensuring global standards in education delivery.</p>
        </div>
        <div class="why-card realworld">
            <i class="fas fa-briefcase"></i>
            <h3>Ready for the Real World</h3>
            <p>Competency-based training that prepares you for real careers.</p>
        </div>
    </div>
</section>

<!-- ================= QUICK FACTS ================= -->
<section class="section">
    <h2>Quick Facts & Achievements</h2>
    <div class="quick-facts">
        <?php if (!empty($quick_facts)): ?>
            <?php foreach($quick_facts as $fact): ?>
            <div class="fact-card">
                <i class="<?php echo htmlspecialchars($fact['icon-class']); ?>"></i>
                <h4><?php echo htmlspecialchars($fact['title']); ?></h4>
                <p><?php echo htmlspecialchars($fact['description']); ?></p>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Fallback if no facts in database -->
            <div class="fact-card">
                <i class="fas fa-user-graduate"></i>
                <h4>75,000+ Alumni Network</h4>
                <p>One of Kenya's largest alumni communities working worldwide</p>
            </div>
            <div class="fact-card">
                <i class="fas fa-certificate"></i>
                <h4>ISO 9001:2015 Certified</h4>
                <p>Internationally recognized for quality education standards</p>
            </div>
            <div class="fact-card">
                <i class="fas fa-chalkboard-teacher"></i>
                <h4>50+ Expert Faculty</h4>
                <p>Professors, PhDs, and industry-experienced lecturers</p>
            </div>
        <?php endif; ?>
    </div>
</section>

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
                <li><i class="fas fa-university"></i><span>Zetech University,<br>Main Campus, Off Thika Road - Ruiru<br>P.O. Box 2768 00200, Nairobi.</span></li>
                <li><i class="fas fa-envelope"></i><span>Email: <a href="mailto:info@zetech.ac.ke" style="color: #ddd;">info@zetech.ac.ke</a></span></li>
                <li><i class="fas fa-phone"></i><span>Call: <a href="tel:0719034500" style="color: #ddd;">0719034500</a></span></li>
                <li><i class="fab fa-whatsapp"></i><span>WhatsApp: <a href="https://wa.me/254706622557" style="color: #ddd;">0706622557</a></span></li>
                <li><i class="fab fa-twitter"></i><span>Twitter: <a href="https://twitter.com/zetechuni" target="_blank" style="color: #ddd;">@ZetechUni</a></span></li>
            </ul>
            <div class="social-media">
                <a href="https://twitter.com/zetechuni" class="social-link" target="_blank"><i class="fab fa-twitter"></i> Follow us on Twitter</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom-bar">
        <p>© 2026 School of Education, Arts and Social Sciences</p>
    </div>
</footer>

<!-- ================= SLIDER JS ================= -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderWrapper = document.querySelector('.slider-wrapper');
    const dots = document.querySelectorAll('.slider-dot');
    let currentSlide = 0;
    const totalSlides = document.querySelectorAll('.slider-section').length;

    function updateSlider() {
        sliderWrapper.style.transform = `translateX(-${currentSlide * 100}%)`;
        
        // Update dots
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentSlide);
        });
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            updateSlider();
        });
    });

    // Auto slide every 10 seconds
    setInterval(() => {
        currentSlide = (currentSlide < totalSlides - 1) ? currentSlide + 1 : 0;
        updateSlider();
    }, 10000);
});
</script>

<!-- ================= HERO SLIDESHOW JS ================= -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const heroSlides = document.querySelectorAll('.hero-slide');
    let currentHeroSlide = 0;
    const totalHeroSlides = heroSlides.length;
    
    // Function to show next hero slide
    function showNextHeroSlide() {
        // Hide current slide
        heroSlides[currentHeroSlide].classList.remove('active');
        
        // Move to next slide
        currentHeroSlide = (currentHeroSlide + 1) % totalHeroSlides;
        
        // Show next slide
        heroSlides[currentHeroSlide].classList.add('active');
    }
    
    // Start automatic slideshow (change every 5 seconds)
    setInterval(showNextHeroSlide, 5000);
});
</script>

</body>
</html>