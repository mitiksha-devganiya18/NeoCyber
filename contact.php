<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Neo Cyber</title>

    <!-- Google Fonts -->
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Rajdhani:wght@500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

          <!-- Leaflet Map -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />
    <!-- Contact CSS -->
    <link rel="stylesheet"
          href="contact.css">

</head>


<body>


<!-- =========================================================
     NAVBAR
========================================================= -->

<header class="nc-contact-navbar">

    <a href="new_homepage.php"
       class="nc-contact-logo">

        <div class="nc-contact-logo-icon">

            <i class="fa-solid fa-bolt"></i>

        </div>

        NEO <span>CYBER</span>

    </a>


    <nav class="nc-contact-nav">

        <a href="new_homepage.php">
            Home
        </a>

        <a href="book_computer.php">
            Book Computer
        </a>

        <a href="booking_history.php">
            My Bookings
        </a>

        <a href="about.php">
            About Us
        </a>

        <a href="contact.php"
           class="active">
            Contact
        </a>

    </nav>


    <div class="nc-contact-actions">

        <button
            type="button"
            id="ncContactTheme"
            class="nc-contact-theme"
            title="Toggle theme">

            <i class="fa-solid fa-moon"></i>

        </button>


        <button
            type="button"
            id="ncContactMenu"
            class="nc-contact-menu"
            title="Open menu">

            <i class="fa-solid fa-bars"></i>

        </button>

    </div>

</header>


<!-- =========================================================
     MOBILE SIDEBAR
========================================================= -->

<aside class="nc-contact-sidebar"
       id="ncContactSidebar">


    <button
        type="button"
        class="nc-contact-sidebar-close"
        id="ncContactSidebarClose">

        <i class="fa-solid fa-xmark"></i>

    </button>


    <div class="nc-sidebar-title">

        <div class="nc-contact-logo-icon">

            <i class="fa-solid fa-bolt"></i>

        </div>

        <strong>
            NEO <span>CYBER</span>
        </strong>

    </div>


    <a href="new_homepage.php">

        <i class="fa-solid fa-house"></i>

        Home

    </a>


    <a href="book_computer.php">

        <i class="fa-solid fa-computer"></i>

        Book Computer

    </a>


    <a href="booking_history.php">

        <i class="fa-solid fa-calendar-check"></i>

        My Bookings

    </a>


    <a href="about.php">

        <i class="fa-solid fa-circle-info"></i>

        About Us

    </a>


    <a href="contact.php"
       class="active">

        <i class="fa-solid fa-envelope"></i>

        Contact Us

    </a>


    <a href="../ADMIN/admin_login.php">

        <i class="fa-solid fa-shield-halved"></i>

        Admin Login

    </a>

</aside>


<!-- =========================================================
     HERO
========================================================= -->

<section class="nc-contact-hero">

    <div class="nc-contact-glow nc-contact-glow-one"></div>

    <div class="nc-contact-glow nc-contact-glow-two"></div>


    <div class="nc-contact-grid-bg"></div>


    <div class="nc-contact-hero-content">

        <div class="nc-contact-badge">

            <i class="fa-solid fa-headset"></i>

            Get In Touch

        </div>


        <h1>

            Let's
            <span>Connect.</span>

        </h1>


        <p>

            Have a question, need assistance, or want to
            know more about Neo Cyber? We're here to help.
            Reach out to us and we'll get back to you.

        </p>

    </div>

</section>


<!-- =========================================================
     CONTACT INFORMATION
========================================================= -->

<section class="nc-contact-section">

    <div class="nc-contact-heading">

        <span>
            CONTACT INFORMATION
        </span>

        <h2>
            We're Always
            <strong>Ready To Help.</strong>
        </h2>

        <p>

            Whether you need help with a booking or simply
            want to ask a question, choose any of the options
            below to get in touch.

        </p>

    </div>


    <div class="nc-contact-info-grid">


        <!-- LOCATION -->

        <div class="nc-contact-info-card">

            <div class="nc-contact-info-icon">

                <i class="fa-solid fa-location-dot"></i>

            </div>


            <div>

                <h3>
                    Visit Us
                </h3>
                <p>Ahmedabad, Gujarat, India</p>
                <small>Neo Cyber Digital Workspace</small>

            </div>

        </div>


        <!-- PHONE -->

        <div class="nc-contact-info-card">

            <div class="nc-contact-info-icon">

                <i class="fa-solid fa-phone"></i>

            </div>


            <div>

                <h3>
                    Call Us
                </h3>

                <p>
                    +91 XXXXX XXXXX
                </p>

                <small>
                    Available during working hours
                </small>

            </div>

        </div>


        <!-- EMAIL -->

        <div class="nc-contact-info-card">

            <div class="nc-contact-info-icon">

                <i class="fa-solid fa-envelope"></i>

            </div>


            <div>

                <h3>
                    Email Us
                </h3>

                <p>
                    support@neocyber.com
                </p>

                <small>
                    We usually respond quickly
                </small>

            </div>

        </div>


        <!-- HOURS -->

        <div class="nc-contact-info-card">

            <div class="nc-contact-info-icon">

                <i class="fa-solid fa-clock"></i>

            </div>


            <div>

                <h3>
                    Working Hours
                </h3>

                <p>
                    9:00 AM – 10:00 PM
                </p>

                <small>
                    Monday – Sunday
                </small>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     MAIN CONTACT AREA
========================================================= -->

<section class="nc-contact-section nc-contact-main">

    <div class="nc-contact-main-grid">


        <!-- =================================================
             CONTACT FORM
        ================================================== -->

        <div class="nc-contact-form-card">


            <div class="nc-form-heading">

                <span>
                    SEND A MESSAGE
                </span>

                <h2>
                    How Can We
                    <strong>Help You?</strong>
                </h2>

                <p>

                    Fill out the form below and tell us what
                    you need. We'll be happy to assist you.

                </p>

            </div>


            <form
                id="ncContactForm"
                onsubmit="return handleContactForm(event);">


                <div class="nc-form-row">


                    <div class="nc-form-group">

                        <label for="contactName">
                            Full Name
                        </label>

                        <div class="nc-input-box">

                            <i class="fa-regular fa-user"></i>

                            <input
                                type="text"
                                id="contactName"
                                name="name"
                                placeholder="Enter your name"
                                required>

                        </div>

                    </div>


                    <div class="nc-form-group">

                        <label for="contactEmail">
                            Email Address
                        </label>

                        <div class="nc-input-box">

                            <i class="fa-regular fa-envelope"></i>

                            <input
                                type="email"
                                id="contactEmail"
                                name="email"
                                placeholder="Enter your email"
                                required>

                        </div>

                    </div>

                </div>


                <div class="nc-form-row">


                    <div class="nc-form-group">

                        <label for="contactPhone">
                            Phone Number
                        </label>

                        <div class="nc-input-box">

                            <i class="fa-solid fa-phone"></i>

                            <input
                                type="tel"
                                id="contactPhone"
                                name="phone"
                                placeholder="Enter your phone number">

                        </div>

                    </div>


                    <div class="nc-form-group">

                        <label for="contactSubject">
                            Subject
                        </label>

                        <div class="nc-input-box">

                            <i class="fa-solid fa-list"></i>

                            <select
                                id="contactSubject"
                                name="subject"
                                required>

                                <option value="">
                                    Select a subject
                                </option>

                                <option value="booking">
                                    Computer Booking
                                </option>

                                <option value="availability">
                                    Computer Availability
                                </option>

                                <option value="general">
                                    General Question
                                </option>

                                <option value="technical">
                                    Technical Support
                                </option>

                                <option value="feedback">
                                    Feedback
                                </option>

                                <option value="other">
                                    Other
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <div class="nc-form-group">

                    <label for="contactMessage">
                        Your Message
                    </label>

                    <div class="nc-textarea-box">

                        <i class="fa-regular fa-message"></i>

                        <textarea
                            id="contactMessage"
                            name="message"
                            rows="7"
                            placeholder="Write your message here..."
                            required></textarea>

                    </div>

                </div>


                <button
                    type="submit"
                    class="nc-contact-submit">

                    <span>
                        Send Message
                    </span>

                    <i class="fa-solid fa-paper-plane"></i>

                </button>


                <div
                    id="ncContactSuccess"
                    class="nc-contact-success">

                    <i class="fa-solid fa-circle-check"></i>

                    Thank you! Your message has been received.

                </div>

            </form>

        </div>


        <!-- =================================================
             LOCATION / HELP PANEL
        ================================================== -->

        <div class="nc-contact-side">


            <!-- LOCATION CARD -->

            <div class="nc-location-card">


                <div class="nc-location-header">

                    <div>

                        <span>
                            FIND US
                        </span>

                        <h3>
                            Our Location
                        </h3>

                    </div>


                    <div class="nc-location-icon">

                        <i class="fa-solid fa-location-dot"></i>

                    </div>

                </div>

                <div id="ncRealMap" class="nc-real-map"></div>


                <div class="nc-location-details">

                    <i class="fa-solid fa-location-dot"></i>

                        <p>
                            Neo Cyber Digital Workspace<br>
                            Ahmedabad, Gujarat, India
                        </p>
                </div>


            </div>


            <!-- QUICK HELP -->

            <div class="nc-help-card">

                <div class="nc-help-icon">

                    <i class="fa-solid fa-circle-question"></i>

                </div>


                <div>

                    <h3>
                        Need Quick Help?
                    </h3>

                    <p>

                        For booking-related questions,
                        check your booking history or
                        contact our support team.

                    </p>

                </div>

            </div>


            <!-- BOOKING CARD -->

            <div class="nc-booking-card">

                <div>

                    <span>
                        READY TO BOOK?
                    </span>

                    <h3>
                        Reserve Your Computer
                    </h3>

                </div>


                <a href="book_computer.php">

                    Book Now

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


        </div>

    </div>

</section>


<!-- =========================================================
     FAQ
========================================================= -->

<section class="nc-contact-section nc-faq-section">


    <div class="nc-contact-heading">

        <span>
            FREQUENTLY ASKED QUESTIONS
        </span>

        <h2>
            Common Questions,
            <strong>Simple Answers.</strong>
        </h2>

        <p>

            Here are some common questions about
            Neo Cyber and our computer booking service.

        </p>

    </div>


    <div class="nc-faq-grid">


        <div class="nc-faq-item">

            <div class="nc-faq-icon">

                <i class="fa-solid fa-computer"></i>

            </div>

            <div>

                <h3>
                    Can I reserve a computer online?
                </h3>

                <p>

                    Yes. You can use our computer booking
                    page to check available computers and
                    reserve a session.

                </p>

            </div>

        </div>


        <div class="nc-faq-item">

            <div class="nc-faq-icon">

                <i class="fa-solid fa-clock"></i>

            </div>

            <div>

                <h3>
                    How long can I book a computer?
                </h3>

                <p>

                    The available duration depends on
                    the computer and booking availability
                    shown on the booking page.

                </p>

            </div>

        </div>


        <div class="nc-faq-item">

            <div class="nc-faq-icon">

                <i class="fa-solid fa-user"></i>

            </div>

            <div>

                <h3>
                    Do I need an account?
                </h3>

                <p>

                    Yes. Creating an account allows you
                    to manage your bookings and view your
                    booking history.

                </p>

            </div>

        </div>


        <div class="nc-faq-item">

            <div class="nc-faq-icon">

                <i class="fa-solid fa-bell"></i>

            </div>

            <div>

                <h3>
                    What if a computer is unavailable?
                </h3>

                <p>

                    You can use the available notification
                    option to request an alert when a
                    computer becomes available.

                </p>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     CTA
========================================================= -->

<section class="nc-contact-section">

    <div class="nc-contact-cta">

        <div class="nc-contact-cta-glow"></div>


        <div class="nc-contact-cta-content">

            <div class="nc-contact-cta-icon">

                <i class="fa-solid fa-bolt"></i>

            </div>


            <h2>

                Your Digital Workspace
                <span>Is Ready.</span>

            </h2>


            <p>

                Don't wait. Reserve your computer today
                and get started with Neo Cyber.

            </p>


            <div class="nc-contact-cta-buttons">

                <a
                    href="book_computer.php"
                    class="nc-contact-btn primary">

                    <i class="fa-solid fa-calendar-check"></i>

                    Book A Computer

                </a>


                <a
                    href="about.php"
                    class="nc-contact-btn secondary">

                    <i class="fa-solid fa-circle-info"></i>

                    About Neo Cyber

                </a>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="nc-contact-footer">


    <div class="nc-contact-footer-grid">


        <div class="nc-contact-footer-brand">

            <a href="new_homepage.php"
               class="nc-contact-logo">

                <div class="nc-contact-logo-icon">

                    <i class="fa-solid fa-bolt"></i>

                </div>

                NEO <span>CYBER</span>

            </a>


            <p>

                Your modern digital workspace for
                reliable computers, high-speed internet
                and convenient computer booking.

            </p>


            <div class="nc-contact-socials">

                <a href="#">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>

            </div>

        </div>


        <div>

            <h4>
                Navigation
            </h4>

            <div class="nc-contact-footer-links">

                <a href="new_homepage.php">
                    Home
                </a>

                <a href="book_computer.php">
                    Book Computer
                </a>

                <a href="booking_history.php">
                    My Bookings
                </a>

                <a href="about.php">
                    About Us
                </a>

            </div>

        </div>


        <div>

            <h4>
                Services
            </h4>

            <div class="nc-contact-footer-links">

                <a href="book_computer.php">
                    Computer Access
                </a>

                <a href="book_computer.php">
                    Online Booking
                </a>

                <a href="#">
                    Internet Access
                </a>

                <a href="#">
                    Digital Workspace
                </a>

            </div>

        </div>


        <div>

            <h4>
                Support
            </h4>

            <div class="nc-contact-footer-links">

                <a href="contact.php">
                    Contact Us
                </a>

                <a href="notification.php">
                    Notifications
                </a>

                <a href="../ADMIN/admin_login.php">
                    Admin Login
                </a>

            </div>

        </div>

    </div>


    <div class="nc-contact-footer-bottom">

        © <?php echo date("Y"); ?> Neo Cyber.
        All Rights Reserved.

    </div>

</footer>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

    /* =========================================================
       THEME
    ========================================================= */

    const contactThemeButton =
        document.getElementById("ncContactTheme");

    const contactThemeIcon =
        contactThemeButton.querySelector("i");


    function setContactTheme(theme) {

        if (theme === "light") {

            document.body.classList.add("light-mode");

            contactThemeIcon.className =
                "fa-solid fa-sun";

        } else {

            document.body.classList.remove("light-mode");

            contactThemeIcon.className =
                "fa-solid fa-moon";

        }

    }


    const savedContactTheme =
        localStorage.getItem("neoCyberTheme");


    if (savedContactTheme) {

        setContactTheme(savedContactTheme);

    } else {

        setContactTheme("dark");

    }


    contactThemeButton.addEventListener(
        "click",
        function () {

            const lightMode =
                document.body.classList.contains("light-mode");


            if (lightMode) {

                setContactTheme("dark");

                localStorage.setItem(
                    "neoCyberTheme",
                    "dark"
                );

            } else {

                setContactTheme("light");

                localStorage.setItem(
                    "neoCyberTheme",
                    "light"
                );

            }

        }
    );


    /* =========================================================
       MOBILE SIDEBAR
    ========================================================= */

    const contactMenu =
        document.getElementById("ncContactMenu");

    const contactSidebar =
        document.getElementById("ncContactSidebar");

    const contactSidebarClose =
        document.getElementById("ncContactSidebarClose");


    contactMenu.addEventListener(
        "click",
        function () {

            contactSidebar.classList.add("open");

        }
    );


    contactSidebarClose.addEventListener(
        "click",
        function () {

            contactSidebar.classList.remove("open");

        }
    );


    const contactSidebarLinks =
        contactSidebar.querySelectorAll("a");


    contactSidebarLinks.forEach(
        function (link) {

            link.addEventListener(
                "click",
                function () {

                    contactSidebar.classList.remove("open");

                }
            );

        }
    );


    /* =========================================================
       CONTACT FORM
       
       Currently front-end only.
       It validates the form and displays a success message.
       No database changes are required.
    ========================================================= */

    function handleContactForm(event) {

        event.preventDefault();


        const name =
            document.getElementById("contactName").value.trim();

        const email =
            document.getElementById("contactEmail").value.trim();

        const subject =
            document.getElementById("contactSubject").value;

        const message =
            document.getElementById("contactMessage").value.trim();


        if (
            name === "" ||
            email === "" ||
            subject === "" ||
            message === ""
        ) {

            alert(
                "Please fill in all required fields."
            );

            return false;

        }


        document
            .getElementById("ncContactSuccess")
            .classList.add("show");


        document
            .getElementById("ncContactForm")
            .reset();


        setTimeout(
            function () {

                document
                    .getElementById("ncContactSuccess")
                    .classList.remove("show");

            },
            5000
        );


        return false;

    }

</script>

<!-- Leaflet Map -->
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<script>
    // Ahmedabad coordinates
    const ncMap = L.map("ncRealMap").setView(
        [23.0225, 72.5714],
        13
    );

    // OpenStreetMap real map tiles
    L.tileLayer(
        "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
        {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(ncMap);

    // Neo Cyber location marker
    const ncMarker = L.marker(
        [23.0225, 72.5714]
    ).addTo(ncMap);

    ncMarker.bindPopup(`
        <div style="text-align:center;">
            <strong>⚡ Neo Cyber</strong><br>
            Ahmedabad, Gujarat, India
        </div>
    `).openPopup();
</script>

</body>

</html>