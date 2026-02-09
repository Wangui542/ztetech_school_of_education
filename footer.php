<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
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
}

/* ================= HEADER ================= */
header {
    background-color: #102A44;
    padding: 15px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 100;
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
    color: #ffffff;
    font-weight: bold;
    font-size: 15px;
    text-transform: uppercase;
}

nav a {
    color: #ffffff;
    margin-left: 25px;
    text-decoration: none;
    font-weight: bold;
}

nav a:hover {
    text-decoration: underline;
}

/* ================= HERO ================= */
.hero {
    height: 100vh;
    background: url('zetech.jpg') no-repeat center center;
    background-size: cover;
    margin-top: 80px;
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
    margin-bottom: 40px;
    font-size: 32px;
}

/* ================= DEAN MESSAGE ================= */
.dean-container {
    display: flex;
    gap: 40px;
    align-items: flex-start;
    flex-wrap: wrap;
}

.dean-photo {
    flex: 1;
    max-width: 320px;
    text-align: center;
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
    flex: 2;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.1);
    line-height: 1.8;
}

/* ================= WHY CHOOSE US ================= */
.why-choose {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.why-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
}

.why-card i {
    font-size: 36px;
    color: #102A44;
    margin-bottom: 15px;
}

.why-card h3 {
    color: #102A44;
    margin-bottom: 10px;
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px) {
    .dean-container {
        flex-direction: column;
        text-align: center;
    }

    nav {
        margin-top: 10px;
    }

    nav a {
        margin-left: 0;
        margin-right: 15px;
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
    </nav>
</header>

<!-- ================= HERO ================= -->
<section class="hero"></section>

<!-- ================= DEAN MESSAGE ================= -->
<section class="section">
    <h2>Dean’s Message</h2>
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

<!-- ================= WHY CHOOSE US ================= -->
<section class="section">
    <h2>Why Choose Us</h2>
    <div class="why-choose">
        <div class="why-card">
            <i class="fas fa-shield-check"></i>
            <h3>Degrees You Can Trust</h3>
            <p>All courses are 100% approved by the government (CUE). Your degree is legal and respected.</p>
        </div>

        <div class="why-card">
            <i class="fas fa-users"></i>
            <h3>A Huge Network for Jobs</h3>
            <p>Over 75,000 alumni in Kenya and abroad. Join the network for mentors and job connections.</p>
        </div>

        <div class="why-card">
            <i class="fas fa-laptop"></i>
            <h3>Learn Your Way</h3>
            <p>Blended learning: study online or on campus for practical lessons, balancing school and life.</p>
        </div>

        <div class="why-card">
            <i class="fas fa-globe"></i>
            <h3>International Quality</h3>
            <p>ISO certified. Global standards in exams, classes, and overall education experience.</p>
        </div>

        <div class="why-card">
            <i class="fas fa-briefcase"></i>
            <h3>Ready for the Real World</h3>
            <p>Competency-based learning ensures you practice the skills needed for your career.</p>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<?php include 'footer.php'; ?>

</body>
</html>
