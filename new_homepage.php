<?php

if (isset($_POST['cookie_action'])) {

    if ($_POST['cookie_action'] == 'accepted') {

        setcookie(
            "neoCyberConsent",
            "accepted",
            time() + (365 * 24 * 60 * 60),
            "/"
        );
    }

    if ($_POST['cookie_action'] == 'rejected') {

        setcookie(
            "neoCyberConsent",
            "rejected",
            time() + (365 * 24 * 60 * 60),
            "/"
        );
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$cookieChoice = $_COOKIE['neoCyberConsent'] ?? null;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NeoCyber | Cyber Cafe</title>

    <link rel="stylesheet" href="new_homepage.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="logo" id="logoButton">

    <i class="fas fa-desktop logo-symbol"></i>

    <span>
        Neo<span>Cyber</span>
    </span>

</div>


    <nav class="nav-links">

        <a href="index.php" class="active">
            <i class="fa-solid fa-house"></i>
            Home
        </a>

        <a href="new_login.php">
            <i class="fa-solid fa-right-to-bracket"></i>
            Login
        </a>

        <a href="new_register.php">
            <i class="fa-solid fa-user-plus"></i>
            Register
        </a>

        <a href="book_computer.php">
            <i class="fa-solid fa-desktop"></i>
            Book Computer
        </a>

        <a href="about.php">
            <i class="fa-solid fa-circle-info"></i>
            About Us
        </a>

        <a href="contact.php">
            <i class="fa-solid fa-envelope"></i>
            Contact
        </a>

    </nav>

    
    <div class="nav-right">

        <!-- Theme Toggle -->
        <button class="theme-toggle" id="themeToggle">
            <i class="fa-solid fa-moon"></i>
        </button>

        <!-- Login Button -->
        <a href="new_login.php" class="nav-login">
            <i class="fa-solid fa-user"></i>
            Login
        </a>

        <!-- Mobile Menu -->
        <button class="menu-btn" id="menuBtn">
            <i class="fa-solid fa-bars"></i>
        </button>

    </div>

</header>

<!-- ================= SIDEBAR ================= -->

<div id="sidebar" class="sidebar">

    <div class="sidebar-close">
        <i class="fa-solid fa-xmark"></i>
    </div>

    <a href="admin_login.php">
        <i class="fa-solid fa-gauge-high"></i>
        Dashboard
    </a>

    <a href="computers.php">
        <i class="fa-solid fa-computer"></i>
        Computers
    </a>

    <a href="book_computer.php">
        <i class="fa-solid fa-calendar-check"></i>
        Book Computer
    </a>

    <a href="users.php">
        <i class="fa-solid fa-users"></i>
        Users
    </a>

    <a href="payments.php">
        <i class="fa-solid fa-wallet"></i>
        Payments
    </a>

    <a href="settings.php">
        <i class="fa-solid fa-gear"></i>
        Settings
    </a>

    <a href="logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</div>
<!-- ================= SIDEBAR OVERLAY ================= -->

<div id="sidebarOverlay"
     class="sidebar-overlay">
</div>


<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <div class="hero-badge">
            <i class="fa-solid fa-bolt"></i>
            SMART • FAST • CONNECTED
        </div>

        <h1>
            Welcome to
            <span>NeoCyber</span>
        </h1>

        <h2>
            Your Digital Workspace
        </h2>

        <p>
            Experience fast computers, high-speed internet,
            comfortable workspaces and reliable digital services
            — all in one place.
        </p>

        <div class="hero-buttons">

            <a href="book_computer.php" class="primary-btn">
                <i class="fa-solid fa-desktop"></i>
                Book a Computer
            </a>

            <a href="register.php" class="secondary-btn">
                Get Started
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>


    <!-- Floating Info Card -->

    <div class="hero-card">

        <div class="card-icon">
            <i class="fa-solid fa-wifi"></i>
        </div>

        <div>
            <h3>High Speed Internet</h3>
            <p>Fast & Reliable Connection</p>
        </div>

        <div class="online-dot"></div>

    </div>

</section>


<!-- ================= STATS ================= -->

<section class="stats-section">

    <div class="stat-box">

        <i class="fa-solid fa-desktop"></i>

        <div>
            <h2>25+</h2>
            <p>Computers</p>
        </div>

    </div>


    <div class="stat-box">

        <i class="fa-solid fa-gauge-high"></i>

        <div>
            <h2>1 Gbps</h2>
            <p>High Speed</p>
        </div>

    </div>


    <div class="stat-box">

        <i class="fa-solid fa-users"></i>

        <div>
            <h2>500+</h2>
            <p>Customers</p>
        </div>

    </div>


    <div class="stat-box">

        <i class="fa-solid fa-clock"></i>

        <div>
            <h2>24/7</h2>
            <p>Availability</p>
        </div>

    </div>

</section>


<!-- ================= SERVICES ================= -->

<section class="services-section">

    <div class="section-heading">

        <span>OUR SERVICES</span>

        <h2>
            Everything You Need,
            <strong>Under One Roof</strong>
        </h2>

        <p>
            NeoCyber provides modern digital facilities
            for students, professionals and everyday users.
        </p>

    </div>


    <div class="service-container">


        <div class="service-card">

            <div class="service-icon">
                <i class="fa-solid fa-computer"></i>
            </div>

            <h3>Computer Access</h3>

            <p>
                High-performance computers equipped
                with essential software and tools.
            </p>

            <a href="book_computer.php">
                Book Now
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon">
                <i class="fa-solid fa-wifi"></i>
            </div>

            <h3>High-Speed Internet</h3>

            <p>
                Enjoy reliable and fast internet
                for browsing, studying and working.
            </p>

            <a href="about.php">
                Learn More
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon">
                <i class="fa-solid fa-print"></i>
            </div>

            <h3>Printing & Scanning</h3>

            <p>
                Quick and convenient printing,
                scanning and document services.
            </p>

            <a href="contact.php">
                Contact Us
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon">
                <i class="fa-solid fa-file-lines"></i>
            </div>

            <h3>Online Services</h3>

            <p>
                Complete online forms, applications,
                resumes and other digital work.
            </p>

            <a href="contact.php">
                Explore
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- ================= WHY NEOCYBER ================= -->

<section class="why-section">

    <div class="why-image">

        <div class="tech-circle">
            <i class="fa-solid fa-network-wired"></i>
        </div>

        <div class="floating-small-card">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Secure Environment</span>
        </div>

    </div>


    <div class="why-content">

        <span class="section-label">
            WHY NEOCYBER?
        </span>

        <h2>
            More Than Just
            <span>A Cyber Cafe</span>
        </h2>

        <p>
            NeoCyber is designed to provide a modern,
            comfortable and efficient digital environment
            for everyone.
        </p>


        <div class="feature-list">

            <div class="feature">

                <i class="fa-solid fa-check"></i>

                <div>
                    <h4>Modern Computers</h4>
                    <p>
                        Fast systems with essential software.
                    </p>
                </div>

            </div>


            <div class="feature">

                <i class="fa-solid fa-check"></i>

                <div>
                    <h4>Secure & Comfortable</h4>
                    <p>
                        A clean and secure working environment.
                    </p>
                </div>

            </div>


            <div class="feature">

                <i class="fa-solid fa-check"></i>

                <div>
                    <h4>Easy Computer Booking</h4>
                    <p>
                        Reserve your preferred computer quickly.
                    </p>
                </div>

            </div>


            <div class="feature">

                <i class="fa-solid fa-check"></i>

                <div>
                    <h4>Affordable Pricing</h4>
                    <p>
                        Quality digital services at reasonable rates.
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= CTA ================= -->

<section class="cta-section">

    <div class="cta-content">

        <span>
            READY TO GET CONNECTED?
        </span>

        <h2>
            Your Next Digital
            <strong>Experience Starts Here.</strong>
        </h2>

        <p>
            Book your computer today and experience
            NeoCyber's smart digital workspace.
        </p>

        <a href="book_computer.php" class="cta-button">
            Book Your Computer
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer-main">


        <div class="footer-about">

            <div class="footer-logo">

                <i class="fa-solid fa-computer"></i>

                <span>
                    Neo<span>Cyber</span>
                </span>

            </div>

            <p>
                Your modern digital workspace for
                computers, internet and online services.
            </p>

            <div class="social-icons">

                <a href="#">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-twitter"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>

            </div>

        </div>


        <div class="footer-links">

            <h3>Quick Links</h3>

            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="new_register.php">Register</a>
            <a href="book_computer.php">Book Computer</a>

        </div>


        <div class="footer-links">

            <h3>Company</h3>

            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
            <a href="#">Services</a>
            <a href="#">Privacy Policy</a>

        </div>


        <div class="footer-contact">

            <h3>Contact Us</h3>

            <p>
                <i class="fa-solid fa-location-dot"></i>
                Your City, India
            </p>

            <p>
                <i class="fa-solid fa-phone"></i>
                +91 XXXXX XXXXX
            </p>

            <p>
                <i class="fa-solid fa-envelope"></i>
                info@neocyber.com
            </p>

        </div>

    </div>


    <div class="footer-bottom">

        <p>
            © 2026 NeoCyber. All Rights Reserved.
        </p>

        <p>
            Designed for Digital Excellence
        </p>

    </div>

</footer>


<!-- cookies -->
 <div class="cookie-popup" id="cookiePopup">

    <div class="cookie-icon">
        <i class="fas fa-cookie-bite"></i>
    </div>

    <div class="cookie-content">

        <h3>We Use Cookies 🍪</h3>

        <p>
            We use cookies to improve your experience,
            remember your preferences and make NeoCyber easier to use.
        </p>

    </div>

    <div class="cookie-buttons">

        <!-- Reject -->
        <form method="POST">

            <input type="hidden"
                   name="cookie_action"
                   value="rejected">

            <button type="submit" class="cookie-reject">
                Reject
            </button>

        </form>


        <!-- Accept -->
        <form method="POST">

            <input type="hidden"
                   name="cookie_action"
                   value="accepted">

            <button type="submit" class="cookie-accept">
                Accept
            </button>

        </form>

    </div>

</div>

<script>

const themeToggle = document.getElementById("themeToggle");

themeToggle.addEventListener("click", function () {

    document.body.classList.toggle("light-mode");

    if (document.body.classList.contains("light-mode")) {

        themeToggle.innerHTML =
        '<i class="fa-solid fa-sun"></i>';

    } else {

        themeToggle.innerHTML =
        '<i class="fa-solid fa-moon"></i>';

    }

});


const menuBtn = document.getElementById("menuBtn");

const navLinks = document.querySelector(".nav-links");

menuBtn.addEventListener("click", function () {

    navLinks.classList.toggle("show");

});


/* ================= SIDEBAR ================= */

document.addEventListener("DOMContentLoaded", function () {

    const logoButton = document.getElementById("logoButton");
    const sidebar = document.getElementById("sidebar");
    const sidebarOverlay = document.getElementById("sidebarOverlay");
    const sidebarClose = document.querySelector(".sidebar-close");


    /* OPEN SIDEBAR */

    function openSidebar() {

        sidebar.classList.add("active");
        sidebarOverlay.classList.add("active");

    }


    /* CLOSE SIDEBAR */

    function closeSidebar() {

        sidebar.classList.remove("active");
        sidebarOverlay.classList.remove("active");

    }


    /* LOGO CLICK */

    logoButton.addEventListener("click", function () {

        openSidebar();

    });


    /* CLOSE BUTTON */

    sidebarClose.addEventListener("click", function () {

        closeSidebar();

    });


    /* OVERLAY CLICK */

    sidebarOverlay.addEventListener("click", function () {

        closeSidebar();

    });


    /* ESC KEY */

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            closeSidebar();

        }

    });

});

/* =========cookies========*/

document.addEventListener("DOMContentLoaded", function () {

    const cookiePopup = document.getElementById("cookiePopup");

    const cookieExists =
        <?php echo $cookieChoice ? 'true' : 'false'; ?>;

    console.log("Cookie exists:", cookieExists);

    if (!cookieExists) {

        setTimeout(function () {

            cookiePopup.classList.add("show");

        }, 25000);

    }

});

function resetCookieConsent() {
    document.cookie =
        "neoCyberConsent=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/";

    alert("Cookie consent has been reset!");

    location.reload();
}


</script>

</body>
</html>