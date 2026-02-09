<?php
session_start();

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'zetech_school_of_education');

// Check if form was submitted
$success = '';
$error = '';

// First, let's create the table if it doesn't exist
$createTableSQL = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($createTableSQL)) {
    $error = "Database setup error. Please try again later.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $message = $conn->real_escape_string(trim($_POST['message']));
    
    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } else {
        // Save to database instead of sending email
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
        
        if ($conn->query($sql)) {
            $success = "Thank you! Your message has been received. We'll get back to you soon.";
        } else {
            $error = "Sorry, something went wrong. Please try again later.";
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us | Zetech University - School of Education, Arts & Social Sciences</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* EXACT SAME STYLING AS YOUR MAIN PAGE */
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
    height: 60vh;
    background: 
        /* Dark overlay for better text contrast */
        linear-gradient(rgba(16, 42, 68, 0.3), rgba(16, 42, 68, 0.4)),
        /* Center and zoom in on the faces of the two girls */
        url('education.jpg') no-repeat center 30%;
    background-size: cover;
    margin-top: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    position: relative;
}

/* Page title will be in the section below */
.page-title {
    text-align: center;
    color: #102A44;
    margin: 40px 0 20px 0;
    font-size: 36px;
}

/* ================= CONTACT CONTENT ================= */
.section {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
}

.section h2 {
    text-align: center;
    color: #102A44;
    margin-bottom: 30px;
    font-size: 32px;
}

/* Contact container */
.contact-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-top: 40px;
}

/* Contact Info */
.contact-info {
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.contact-info h3 {
    color: #102A44;
    margin-bottom: 20px;
    font-size: 24px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 10px;
}

.contact-details {
    list-style: none;
    margin-top: 20px;
}

.contact-details li {
    margin-bottom: 20px;
    display: flex;
    align-items: flex-start;
    line-height: 1.6;
}

.contact-details li i {
    margin-right: 15px;
    color: #800000;
    font-size: 20px;
    min-width: 30px;
    text-align: center;
    margin-top: 5px;
}

.contact-details strong {
    color: #102A44;
    display: block;
    margin-bottom: 5px;
}

.contact-details a {
    color: #800000;
    text-decoration: none;
    transition: color 0.3s;
}

.contact-details a:hover {
    color: #a00000;
    text-decoration: underline;
}

/* Contact Form */
.contact-form {
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.contact-form h3 {
    color: #102A44;
    margin-bottom: 20px;
    font-size: 24px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #102A44;
    font-weight: bold;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #800000;
    box-shadow: 0 0 0 2px rgba(128, 0, 0, 0.1);
}

.form-group textarea {
    min-height: 150px;
    resize: vertical;
}

.submit-btn {
    background-color: #800000;
    color: white;
    border: none;
    padding: 15px 30px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.submit-btn:hover {
    background-color: #a00000;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* Messages */
.success-msg {
    background-color: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
    display: flex;
    align-items: center;
    gap: 10px;
}

.error-msg {
    background-color: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
    display: flex;
    align-items: center;
    gap: 10px;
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

.footer-contact-info {
    list-style-type: none;
}

.footer-contact-info li {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-start;
    line-height: 1.5;
}

.footer-contact-info li i {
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
    .contact-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .hero {
        background-position: center 40%;
    }
}

@media(max-width: 768px) {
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
    
    .hero {
        height: 50vh;
        margin-top: 70px;
        background-position: center 45%;
    }
    
    .page-title {
        font-size: 28px;
        margin: 30px 0 15px 0;
    }
    
    .contact-info, .contact-form {
        padding: 20px;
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
    
    .hero {
        height: 40vh;
        background-position: center 50%;
    }
    
    .page-title {
        font-size: 24px;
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

<!-- ================= HERO IMAGE ================= -->
<section class="hero">
    <!-- No text here, just the background image showing the girls' faces -->
</section>

<!-- ================= CONTACT CONTENT ================= -->
<section class="section">
    <!-- Page title moved here from hero -->
    <h1 class="page-title">Contact Us</h1>
    
    <div class="contact-container">
        <!-- Contact Information -->
        <div class="contact-info">
            <h3>Contact Information</h3>
            <ul class="contact-details">
                <li>
                    <i class="fas fa-university"></i>
                    <div>
                        <strong>Address:</strong>
                        <p>Zetech University, Main Campus, Off Thika Road - Ruiru<br>P.O. Box 2768 00200, Nairobi.</p>
                    </div>
                </li>
                <li>
                    <i class="fas fa-envelope"></i>
                    <div>
                        <strong>Email:</strong>
                        <p><a href="mailto:info@zetech.ac.ke">info@zetech.ac.ke</a></p>
                    </div>
                </li>
                <li>
                    <i class="fas fa-phone"></i>
                    <div>
                        <strong>Phone:</strong>
                        <p><a href="tel:0719034500">0719034500</a></p>
                    </div>
                </li>
                <li>
                    <i class="fab fa-whatsapp"></i>
                    <div>
                        <strong>WhatsApp:</strong>
                        <p><a href="https://wa.me/254706622557">0706622557</a></p>
                    </div>
                </li>
                <li>
                    <i class="fab fa-twitter"></i>
                    <div>
                        <strong>Twitter:</strong>
                        <p><a href="https://twitter.com/zetechuni" target="_blank">@ZetechUni</a></p>
                    </div>
                </li>
            </ul>
        </div>
        
        <!-- Contact Form -->
        <div class="contact-form">
            <h3>Send Us a Message</h3>
            
            <?php if($success): ?>
                <div class="success-msg">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if($error && $error != "Database setup error. Please try again later."): ?>
                <div class="error-msg">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message *</label>
                    <textarea id="message" name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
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
            <ul class="footer-contact-info">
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

</body>
</html>