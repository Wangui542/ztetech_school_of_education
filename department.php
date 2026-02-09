<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Our Departments | Zetech University</title>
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

/* ================= HERO ================= */
.hero {
    width: 100%;
    height: 60vh;
    background-image: url('arts.jpg');
    background-size: cover;
    background-position: center 45%;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 0;
}

.hero-overlay {
    background: rgba(16, 42, 68, 0.35);
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

/* ================= DEPARTMENT NAME SECTION ================= */
.department-name-section {
    text-align: center;
    padding: 50px 20px 30px;
    background: #f8f9fa;
}

.department-name-section h2 {
    color: #102A44;
    font-size: 32px;
    margin-bottom: 10px;
}

/* ================= CONTENT ================= */
.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px 40px;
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
    text-align: center;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 15px;
}

.department-box p {
    margin-bottom: 30px;
    line-height: 1.7;
    text-align: center;
    color: #666;
}

/* ================= PROGRAMMES ================= */
.programme-section {
    margin-bottom: 40px;
}

.programme-section h3 {
    color: #800000; /* MAROON COLOR */
    font-size: 22px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
    font-weight: bold;
}

.programme-section ul {
    padding-left: 25px;
}

.programme-section li {
    margin-bottom: 12px;
    line-height: 1.6;
    padding-left: 10px;
    color: #333;
}

.programme-section li::marker {
    color: #102A44;
}

/* ================= NAVIGATION BUTTON ================= */
.navigation-section {
    text-align: center;
    margin: 40px auto 60px;
    padding: 40px;
    background: #f8f9fa;
    border-radius: 10px;
    max-width: 1100px;
}

.nav-button {
    padding: 16px 50px;
    background: #800000; /* MAROON COLOR */
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 15px;
    min-width: 250px;
    justify-content: center;
    letter-spacing: 2px;
}

.nav-button:hover {
    background: #660000;
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(102, 0, 0, 0.2);
}

.nav-button i {
    font-size: 24px;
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
        height: 50vh;
    }
    
    .department-name-section h2 {
        font-size: 26px;
    }
    
    .footer-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .department-box {
        padding: 25px 20px;
    }
    
    .nav-button {
        min-width: 200px;
        padding: 14px 30px;
        font-size: 20px;
        letter-spacing: 1px;
    }
    
    .navigation-section {
        padding: 30px 20px;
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
        <a href="department.php" style="color: #800000;">Departments</a>
        <a href="contact-us.php">Contact Us</a>
    </nav>
</header>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-overlay">
        <!-- No text in the hero image -->
    </div>
</section>

<!-- ================= DEPARTMENT NAME SECTION ================= -->
<section class="department-name-section">
    <h2>DEPARTMENT OF EDUCATION, ARTS & SOCIAL SCIENCES</h2>
    <!-- Removed the subtitle -->
</section>

<!-- ================= CONTENT ================= -->
<div class="container">

    <div class="department-box">
        <h2>Programmes Offered</h2>
        <p>
            The Department of Education, Arts & Social Sciences offers accredited programmes
            designed to prepare graduates for professional practice, research, and leadership
            in education and social development.
        </p>

        <div class="programme-section">
            <h3>UNDERGRADUATE PROGRAMMES</h3>
            <ul>
                <li>Bachelor of Education Science</li>
                <li>Bachelor of Education Arts</li>
                <li>Bachelor of Arts in Psychology with Technology</li>
                <li>Bachelor of Arts in Sociology and Technology</li>
                <li>Bachelor of Arts in Political Science with Technology</li>
            </ul>
        </div>

        <div class="programme-section">
            <h3>DIPLOMA PROGRAMMES</h3>
            <ul>
                <li>Diploma in Community Development</li>
                <li>Diploma in International Relations and Diplomacy</li>
                <li>Diploma in Project Management</li>
                <li>Diploma in Counseling Psychology</li>
                <li>Diploma in Criminology and Security Studies</li>
            </ul>
        </div>

        <div class="programme-section">
            <h3>CERTIFICATE PROGRAMMES</h3>
            <ul>
                <li>Certificate in Development Studies</li>
            </ul>
        </div>
    </div>

</div>

<!-- ================= NAVIGATION BUTTON ================= -->
<div class="navigation-section">
    <button class="nav-button" id="nextButton">
        NEXT
        <i class="fas fa-arrow-right"></i>
    </button>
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

<script>
// Make the NEXT button work
document.getElementById('nextButton').addEventListener('click', function() {
    // You can change this URL to wherever you want the button to go
    window.location.href = 'hospitality-tourism.php';
    
    // If you want to show an alert first (to make people curious), uncomment this:
    // alert("Discover what's next in our Hospitality & Tourism Department!");
    // window.location.href = 'hospitality-tourism.php';
});

// Alternative: If you want to switch between departments on the same page
// (like showing/hiding different departments), you can use this instead:

/*
let currentDept = 1;
const departments = ['education', 'hospitality'];

document.getElementById('nextButton').addEventListener('click', function() {
    // Hide current department
    document.querySelector('.department-name-section h2').style.display = 'none';
    document.querySelector('.department-box').style.display = 'none';
    
    // Show loading or transition effect
    document.querySelector('.department-name-section h2').textContent = 'Loading...';
    document.querySelector('.department-name-section h2').style.display = 'block';
    
    // After a short delay, show next department
    setTimeout(() => {
        if (currentDept === 1) {
            // Show Hospitality & Tourism department
            document.querySelector('.department-name-section h2').textContent = 'DEPARTMENT OF HOSPITALITY & TOURISM';
            document.querySelector('.department-box h2').textContent = 'Programmes Offered';
            document.querySelector('.department-box p').textContent = 'The Department of Hospitality & Tourism offers world-class programmes designed to prepare graduates for leadership roles in the global hospitality industry.';
            
            // Update programmes list
            document.querySelectorAll('.programme-section h3')[0].textContent = 'UNDERGRADUATE PROGRAMMES';
            document.querySelectorAll('.programme-section ul')[0].innerHTML = `
                <li>Bachelor of Hospitality Management</li>
                <li>Bachelor of Tourism Management</li>
                <li>Bachelor of Event Management</li>
            `;
            
            document.querySelectorAll('.programme-section h3')[1].textContent = 'DIPLOMA PROGRAMMES';
            document.querySelectorAll('.programme-section ul')[1].innerHTML = `
                <li>Diploma in Hospitality Management</li>
                <li>Diploma in Tourism Management</li>
                <li>Diploma in Food and Beverage Management</li>
            `;
            
            document.querySelectorAll('.programme-section h3')[2].textContent = 'CERTIFICATE PROGRAMMES';
            document.querySelectorAll('.programme-section ul')[2].innerHTML = `
                <li>Certificate in Hotel Operations</li>
                <li>Certificate in Tour Guiding</li>
                <li>Certificate in Event Planning</li>
            `;
            
            // Change button text if needed
            document.getElementById('nextButton').innerHTML = 'NEXT <i class="fas fa-arrow-right"></i>';
            
            currentDept = 0;
        } else {
            // Show Education department (original)
            document.querySelector('.department-name-section h2').textContent = 'DEPARTMENT OF EDUCATION, ARTS & SOCIAL SCIENCES';
            document.querySelector('.department-box h2').textContent = 'Programmes Offered';
            document.querySelector('.department-box p').textContent = 'The Department of Education, Arts & Social Sciences offers accredited programmes designed to prepare graduates for professional practice, research, and leadership in education and social development.';
            
            // Restore original programmes list
            document.querySelectorAll('.programme-section h3')[0].textContent = 'UNDERGRADUATE PROGRAMMES';
            document.querySelectorAll('.programme-section ul')[0].innerHTML = `
                <li>Bachelor of Education Science</li>
                <li>Bachelor of Education Arts</li>
                <li>Bachelor of Arts in Psychology with Technology</li>
                <li>Bachelor of Arts in Sociology and Technology</li>
                <li>Bachelor of Arts in Political Science with Technology</li>
            `;
            
            document.querySelectorAll('.programme-section h3')[1].textContent = 'DIPLOMA PROGRAMMES';
            document.querySelectorAll('.programme-section ul')[1].innerHTML = `
                <li>Diploma in Community Development</li>
                <li>Diploma in International Relations and Diplomacy</li>
                <li>Diploma in Project Management</li>
                <li>Diploma in Counseling Psychology</li>
                <li>Diploma in Criminology and Security Studies</li>
            `;
            
            document.querySelectorAll('.programme-section h3')[2].textContent = 'CERTIFICATE PROGRAMMES';
            document.querySelectorAll('.programme-section ul')[2].innerHTML = `
                <li>Certificate in Development Studies</li>
            `;
            
            currentDept = 1;
        }
        
        // Show the content
        document.querySelector('.department-box').style.display = 'block';
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }, 500);
});
*/
</script>

</body>
</html>