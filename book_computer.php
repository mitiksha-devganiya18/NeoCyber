
<?php

session_start();

/* =========================================================
   DATABASE CONNECTION
========================================================= */

$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "login_system";

$conn = new mysqli(
    $host,
    $dbUser,
    $dbPassword,
    $dbName
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


/* =========================================================
   GET ALL COMPUTERS FROM DATABASE
========================================================= */

$computers = [];

$result = $conn->query("
    SELECT
        id,
        computer_name,
        operating_system,
        processor,
        ram,
        storage,
        internet_speed,
        software,
        printer,
        headphones,
        computer_type,
        usb_ports,
        rate_per_hour,
        computer_status
    FROM cyber_computers
    WHERE computer_status != 'Inactive'
    ORDER BY computer_name ASC
");

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $computers[] = $row;

    }

}


/* =========================================================
   LOGIN / REDIRECT
========================================================= */

if (isset($_GET["pc"]) && !empty($_GET["pc"])) {

    $pc = preg_replace(
        '/[^A-Za-z0-9_-]/',
        '',
        $_GET["pc"]
    );

    $_SESSION["redirect_after_login"] =
        "booking_pc.php?computer=" . urlencode($pc);
}


/* Also support ?computer=PC-01 */

if (isset($_GET["computer"]) && !empty($_GET["computer"])) {

    $pc = preg_replace(
        '/[^A-Za-z0-9_-]/',
        '',
        $_GET["computer"]
    );

    $_SESSION["redirect_after_login"] =
        "booking_pc.php?computer=" . urlencode($pc);
}


$isLoggedIn =
    isset($_SESSION["username"]) &&
    !empty($_SESSION["username"]);

$username =
    $_SESSION["username"] ?? "";


/* =========================================================
   REAL-TIME PC STATUS API
========================================================= */

if (
    isset($_GET['action']) &&
    $_GET['action'] === 'pc_status'
) {

    header(
        'Content-Type: application/json; charset=utf-8'
    );

    header(
        'Cache-Control: no-store, no-cache, must-revalidate, max-age=0'
    );

    header(
        'Pragma: no-cache'
    );


    /* =====================================================
       DEFAULT STATUS FOR EVERY DATABASE COMPUTER
    ===================================================== */

    $statuses = [];

    foreach ($computers as $computer) {

        $pc = $computer['computer_name'];

        $statuses[$pc] = [

            "status" => "available",

            "label" => "Available",

            "remaining_seconds" => 0,

            "remaining_minutes" => 0,

            "start_time" => null,

            "end_time" => null,

            "username" => null,

            "full_name" => null,

            "email" => null,

            "phone" => null,

            "booking_number" => null

        ];

    }


    /* =====================================================
       CURRENT / FUTURE BOOKINGS
    ===================================================== */

    $sql = "

    SELECT

        computer_name,

        booking_number,

        username,

        full_name,

        email,

        phone,

        booking_date,

        start_time,

        duration_hours,

        booking_status

    FROM cyber_bookings

    WHERE booking_date = CURDATE()

    AND booking_status IN ('Pending', 'Confirmed')

    ORDER BY start_time ASC

";
    $result = $conn->query($sql);


    if ($result) {

        while ($row = $result->fetch_assoc()) {

            $pc = $row['computer_name'];


            /*
               Ignore booking if PC does not currently
               exist in the active computer list.
            */

            if (!isset($statuses[$pc])) {
                continue;
            }


           $startTimestamp = strtotime(
    $row['booking_date'] . ' ' . $row['start_time']
);

$endTimestamp =
    $startTimestamp +
    ((int)$row['duration_hours'] * 3600);

$now = time();


            /* =================================================
               CURRENTLY OCCUPIED
            ================================================= */

            if (
                $startTimestamp <= $now &&
                $endTimestamp > $now
            ) {

                $remainingSeconds =
                    max(
                        0,
                        $endTimestamp - $now
                    );


                $remainingMinutes =
                    (int)ceil(
                        $remainingSeconds / 60
                    );


                $statuses[$pc] = [

                    "status" => "occupied",

                    "label" => "Occupied",

                    "remaining_seconds" =>
                        $remainingSeconds,

                    "remaining_minutes" =>
                        $remainingMinutes,

                    "start_time" =>
                        date(
                            'h:i A',
                            $startTimestamp
                        ),

                    "end_time" =>
                        date(
                            'h:i A',
                            $endTimestamp
                        ),

                    "username" =>
                        $row['username'],

                    "full_name" =>
                        $row['full_name'],

                    "email" =>
                        $row['email'],

                    "phone" =>
                        $row['phone'],

                    "booking_number" =>
                        $row['booking_number']

                ];

            }


            /* =================================================
               FUTURE BOOKING / RESERVED
            ================================================= */

            elseif ($startTimestamp > $now) {

                $startsInSeconds =
                    $startTimestamp - $now;


                $statuses[$pc] = [

                    "status" => "reserved",

                    "label" => "Reserved",

                    "remaining_seconds" =>
                        $startsInSeconds,

                    "remaining_minutes" =>
                        (int)ceil(
                            $startsInSeconds / 60
                        ),

                    "start_time" =>
                        date(
                            'h:i A',
                            $startTimestamp
                        ),

                    "end_time" =>
                        date(
                            'h:i A',
                            $endTimestamp
                        ),

                    "username" =>
                        $row['username'],

                    "full_name" =>
                        $row['full_name'],

                    "email" =>
                        $row['email'],

                    "phone" =>
                        $row['phone'],

                    "booking_number" =>
                        $row['booking_number']

                ];

            }

        }

    }


    /* =====================================================
       COUNTS
    ===================================================== */

    $totalPCs =
        count($computers);


    $occupiedPCs = 0;

    $reservedPCs = 0;


    foreach ($statuses as $pcStatus) {

        if ($pcStatus['status'] === 'occupied') {

            $occupiedPCs++;

        }

        if ($pcStatus['status'] === 'reserved') {

            $reservedPCs++;

        }

    }


    $availablePCs =
        $totalPCs -
        $occupiedPCs -
        $reservedPCs;


    if ($availablePCs < 0) {
        $availablePCs = 0;
    }


    /* =====================================================
       JSON RESPONSE
    ===================================================== */

    echo json_encode([

        "success" => true,

        "total_pcs" =>
            $totalPCs,

        "occupied_pcs" =>
            $occupiedPCs,

        "reserved_pcs" =>
            $reservedPCs,

        "available_pcs" =>
            $availablePCs,

        "opening_time" =>
            "08:00 AM",

        "closing_time" =>
            "09:30 PM",

        "server_time" =>
            date('Y-m-d H:i:s'),

        "statuses" =>
            $statuses,

        /*
           IMPORTANT:
           Send the current computer list also.
           JavaScript uses this to automatically add
           newly created computers such as PC-21.
        */

        "computers" =>
            $computers

    ]);

    exit;

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Book Computer | NeoCyber</title>


    <link
        rel="stylesheet"
        href="book_computer.css"
    >


    <!-- Google Fonts -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
    >

</head>


<body>


<!-- =================================================
     NAVBAR
================================================= -->

<header class="register-navbar">

    <a
        href="new_homepage.php"
        class="register-logo"
    >

        <i class="fa-solid fa-computer"></i>

        <span>
            Neo<span>Cyber</span>
        </span>

    </a>


    <div class="register-nav-right">

        <a
            href="new_homepage.php"
            class="back-home"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Home

        </a>


        <button
            type="button"
            class="theme-toggle"
            id="themeToggle"
        >

            <i class="fa-solid fa-moon"></i>

        </button>

    </div>

</header>


<!-- =====================================================
                    HERO SECTION
===================================================== -->

<section class="book-hero">

    <div class="hero-glow glow-one"></div>

    <div class="hero-glow glow-two"></div>


    <div class="hero-content">

        <div class="hero-badge">

            <i class="fa-solid fa-desktop"></i>

            SMART COMPUTER BOOKING

        </div>


        <h1>

            Book Your
            <span>Computer</span>

        </h1>


        <p>

            Reserve your preferred computer instantly
            for study, work, gaming, browsing and more.

        </p>


        <div class="hero-stats">

            <div class="hero-stat">

                <strong id="totalPcCount">
                    <?= count($computers) ?>
                </strong>

                <span>Total PCs</span>

            </div>


            <div class="hero-stat">

                <strong id="availablePcCount">
                    <?= count($computers) ?>
                </strong>

                <span>Available</span>

            </div>


            <div class="hero-stat">

                <strong id="openingTime">
                    08:00 AM
                </strong>

                <span>Opening Time</span>

            </div>


            <div class="hero-stat">

                <strong id="closingTime">
                    09:30 PM
                </strong>

                <span>Closing Time</span>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
                    SOFTWARE SECTION
===================================================== -->

<section class="software-section">

    <div class="section-heading">

        <span>
            SOFTWARE
        </span>

        <h2>
            Available Software
        </h2>

        <p>
            Choose a computer according to your software requirements.
        </p>

    </div>


    <div class="software-container">


        <!-- COMMON SOFTWARE -->

        <div class="software-box">

            <div class="software-title">

                <div class="software-title-icon">

                    <i class="fa-solid fa-layer-group"></i>

                </div>

                <div>

                    <h3>
                        Common Software
                    </h3>

                    <p>
                        Available on most computers
                    </p>

                </div>

            </div>


            <div class="software-list">

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/microsoft-word-2019.png">
                    <span>MS Word</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/microsoft-excel-2019.png">
                    <span>Excel</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/microsoft-powerpoint-2019.png">
                    <span>PowerPoint</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/chrome.png">
                    <span>Chrome</span>
                </div>

                <div class="software-tag">
                    <img src="https://static.vecteezy.com/system/resources/previews/010/750/673/non_2x/pdf-icon-on-white-background-file-pdf-icon-sign-pdf-format-symbol-flat-style-free-vector.jpg">
                    <span>Adobe PDF</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/vlc.png">
                    <span>VLC Player</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/notepad.png">
                    <span>Notepad</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/security-checked.png">
                    <span>Antivirus</span>
                </div>

            </div>

        </div>


        <!-- PROFESSIONAL SOFTWARE -->

        <div class="software-box">

            <div class="software-title">

                <div class="software-title-icon blue">

                    <i class="fa-solid fa-code"></i>

                </div>

                <div>

                    <h3>
                        Professional Software
                    </h3>

                    <p>
                        Development and creative tools
                    </p>

                </div>

            </div>


            <div class="software-list">

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/adobe-photoshop.png">
                    <span>Photoshop</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/adobe-illustrator.png">
                    <span>Illustrator</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/visual-studio-code-2019.png">
                    <span>VS Code</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/autodesk.png">
                    <span>AutoCAD</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/python.png">
                    <span>Python</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/blender-3d.png">
                    <span>Blender</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/mysql-logo.png">
                    <span>MySQL</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/coreldraw.png">
                    <span>CorelDRAW</span>
                </div>

                <div class="software-tag">
                    <img src="https://img.icons8.com/color/48/adobe-premiere-pro.png">
                    <span>Premiere Pro</span>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
                COMPUTER SECTION
===================================================== -->

<section class="computer-section">


    <div class="section-heading computer-heading">

        <span>
            AVAILABLE SYSTEMS
        </span>

        <h2>
            Choose Your Computer
        </h2>

        <p>
            Select an available system or view details of an occupied computer.
        </p>

    </div>


    <div
        class="computer-grid"
        id="computerGrid"
    >


        <?php if (empty($computers)): ?>

            <div
                class="no-computers-message"
                id="noComputersMessage"
            >

                <i class="fa-solid fa-desktop"></i>

                <h3>
                    No Computers Available
                </h3>

                <p>
                    Please check back later.
                </p>

            </div>


        <?php else: ?>


            <?php foreach ($computers as $computer): ?>

                <div
                    class="computer-card"
                    data-pc="<?= htmlspecialchars(
                        $computer['computer_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                    <div class="card-top">

                        <div class="pc-icon">

                            <i class="fa-solid fa-desktop"></i>

                        </div>


                        <span class="status pc-status">

                            <i class="fa-solid fa-circle"></i>

                            Checking..

                        </span>

                    </div>


                    <h3>

                        <?= htmlspecialchars(
                            $computer['computer_name']
                        ) ?>

                    </h3>


                    <div class="computer-info">

                        <div>

                            <small>
                                Operating System
                            </small>

                            <strong>

                                <?= htmlspecialchars(
                                    $computer['operating_system']
                                ) ?>

                            </strong>

                        </div>


                        <div>

                            <small>
                                Timing
                            </small>

                            <strong>
                                Checking...
                            </strong>

                        </div>


                        <div class="full-info">

                            <small>
                                Software
                            </small>

                            <strong>

                                <?= htmlspecialchars(
                                    $computer['software']
                                ) ?>

                            </strong>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="book-btn computer-action-btn"
                        data-pc="<?= htmlspecialchars(
                            $computer['computer_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        onclick="bookComputer(this.dataset.pc)"
                    >

                        <i class="fa-solid fa-calendar-check"></i>

                        Book Now

                    </button>

                </div>

            <?php endforeach; ?>


        <?php endif; ?>

    </div>

</section>


<!-- =====================================================
                    FOOTER
===================================================== -->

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

            <h3>
                Quick Links
            </h3>

            <a href="index.php">
                Home
            </a>

            <a href="login.php">
                Login
            </a>

            <a href="register.php">
                Register
            </a>

            <a href="book_computer.php">
                Book Computer
            </a>

        </div>


        <div class="footer-links">

            <h3>
                Company
            </h3>

            <a href="about.php">
                About Us
            </a>

            <a href="contact.php">
                Contact
            </a>

            <a href="#">
                Services
            </a>

            <a href="#">
                Privacy Policy
            </a>

        </div>


        <div class="footer-contact">

            <h3>
                Contact Us
            </h3>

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


<!-- =====================================================
            OCCUPIED COMPUTER MODAL
===================================================== -->

<div
    id="computerModal"
    class="modal"
>

    <div class="modal-content">


        <button
            class="close-btn"
            id="closeModal"
        >

            <i class="fa-solid fa-xmark"></i>

        </button>


        <div class="modal-header">


            <div class="modal-title">

                <div class="modal-pc-icon">

                    <i class="fa-solid fa-desktop"></i>

                </div>


                <div>

                    <span>
                        COMPUTER DETAILS
                    </span>

                    <h2 id="modalPcName">
                        PC-01
                    </h2>

                    <p id="modalDescription">
                        This computer is currently in use.
                    </p>

                </div>

            </div>

        </div>


        <!-- MODAL INFORMATION -->

        <div class="modal-info">


            <div class="modal-info-box">

                <i class="fa-brands fa-windows"></i>

                <small>
                    Operating System
                </small>

                <strong id="modalOS">
                    Loading...
                </strong>

            </div>


            <div class="modal-info-box">

                <i class="fa-solid fa-clock"></i>

                <small>
                    Session Time
                </small>

                <strong id="modalSessionTime">
                    Checking...
                </strong>

            </div>


            <div class="modal-info-box">

                <i class="fa-solid fa-hourglass-half"></i>

                <small>
                    Remaining Time
                </small>

                <strong id="modalTime">
                    Checking...
                </strong>

            </div>


            <div class="modal-info-box">

                <i class="fa-solid fa-signal"></i>

                <small>
                    Status
                </small>

                <strong
                    id="modalStatus"
                    class="modal-status"
                >
                    Occupied
                </strong>

            </div>

        </div>


        <!-- SOFTWARE -->

        <div class="modal-section">

            <h3>

                <i class="fa-solid fa-cubes"></i>

                Installed Software

            </h3>


            <div
                class="software-popup-list"
                id="modalSoftware"
            >

            </div>

        </div>


        <!-- SPECIFICATIONS -->

        <div class="specification-grid">


            <div class="spec-box">

                <h3>
                    System Specifications
                </h3>


                <div class="spec-row">

                    <strong>
                        Processor
                    </strong>

                    <span id="modalProcessor">
                        -
                    </span>

                </div>


                <div class="spec-row">

                    <strong>
                        RAM
                    </strong>

                    <span id="modalRam">
                        -
                    </span>

                </div>


                <div class="spec-row">

                    <strong>
                        Storage
                    </strong>

                    <span id="modalStorage">
                        -
                    </span>

                </div>


                <div class="spec-row">

                    <strong>
                        Internet
                    </strong>

                    <span id="modalInternet">
                        -
                    </span>

                </div>

            </div>


            <div class="spec-box">

                <h3>
                    Other Details
                </h3>


                <div class="spec-row">

                    <strong>
                        Printer
                    </strong>

                    <span id="modalPrinter">
                        -
                    </span>

                </div>


                <div class="spec-row">

                    <strong>
                        Headphones
                    </strong>

                    <span id="modalHeadphones">
                        -
                    </span>

                </div>


                <div class="spec-row">

                    <strong>
                        Computer Type
                    </strong>

                    <span id="modalComputerType">
                        -
                    </span>

                </div>


                <div class="spec-row">

                    <strong>
                        USB Ports
                    </strong>

                    <span id="modalUsb">
                        -
                    </span>

                </div>

            </div>

        </div>


        <!-- MODAL BUTTONS -->

        <div class="modal-buttons">

            <button
                class="notify-btn"
                onclick="notifyUser()"
            >

                <i class="fa-regular fa-bell"></i>

                Notify Me

            </button>


            <button
                class="book-other-btn"
                onclick="closeComputerModal()"
            >

                <i class="fa-solid fa-desktop"></i>

                Book Another PC

            </button>


            <button
                class="close-modal"
                onclick="closeComputerModal()"
            >

                Close

            </button>

        </div>

    </div>

</div>


<!-- =====================================================
                    JAVASCRIPT
===================================================== -->

<script>

/* =========================================================
   DARK / LIGHT THEME
========================================================= */

const themeToggle =
    document.getElementById("themeToggle");


const savedTheme =
    localStorage.getItem("neoTheme");


if (savedTheme === "light") {

    document.body.classList.add("light-mode");

    themeToggle.innerHTML =
        '<i class="fa-solid fa-sun"></i>';

}


themeToggle.addEventListener(
    "click",
    function () {

        document.body.classList.toggle(
            "light-mode"
        );


        if (
            document.body.classList.contains(
                "light-mode"
            )
        ) {

            localStorage.setItem(
                "neoTheme",
                "light"
            );

            this.innerHTML =
                '<i class="fa-solid fa-sun"></i>';

        } else {

            localStorage.setItem(
                "neoTheme",
                "dark"
            );

            this.innerHTML =
                '<i class="fa-solid fa-moon"></i>';

        }

    }
);


/* =========================================================
   BOOK COMPUTER
========================================================= */

function bookComputer(pcName) {

    window.location.href =
        "booking_pc.php?computer=" +
        encodeURIComponent(pcName);

}


/* =========================================================
   MODAL
========================================================= */

const modal =
    document.getElementById(
        "computerModal"
    );


const closeModalButton =
    document.getElementById(
        "closeModal"
    );


const modalPcName =
    document.getElementById(
        "modalPcName"
    );


const modalOS =
    document.getElementById(
        "modalOS"
    );


const modalTime =
    document.getElementById(
        "modalTime"
    );


const modalStatus =
    document.getElementById(
        "modalStatus"
    );


const modalSessionTime =
    document.getElementById(
        "modalSessionTime"
    );


const modalDescription =
    document.getElementById(
        "modalDescription"
    );


/* =========================================================
   CLOSE MODAL
========================================================= */

function closeComputerModal() {

    if (!modal) {
        return;
    }


    modal.classList.remove("show");


    document.body.classList.remove(
        "modal-open"
    );

}


if (closeModalButton) {

    closeModalButton.addEventListener(
        "click",
        closeComputerModal
    );

}


if (modal) {

    modal.addEventListener(
        "click",
        function (event) {

            if (event.target === modal) {

                closeComputerModal();

            }

        }
    );

}


document.addEventListener(
    "keydown",
    function (event) {

        if (event.key === "Escape") {

            closeComputerModal();

        }

    }
);


/* =========================================================
   COMPUTER DATA
========================================================= */

let computerDetails =
    <?= json_encode(
        $computers,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    ) ?>;


let pcStatusData = {};

let notifyPc = null;


/* =========================================================
   ESCAPE HTML
========================================================= */

function escapeHtml(value) {

    return String(value ?? "")
        .replace(
            /[&<>"']/g,
            function (character) {

                const entities = {

                    "&": "&amp;",

                    "<": "&lt;",

                    ">": "&gt;",

                    '"': "&quot;",

                    "'": "&#039;"

                };

                return entities[character];

            }
        );

}


/* =========================================================
   CREATE COMPUTER CARD
========================================================= */

function createComputerCard(computer) {

    const pc =
        escapeHtml(
            computer.computer_name
        );


    const os =
        escapeHtml(
            computer.operating_system
        );


    const software =
        escapeHtml(
            computer.software
        );


    return `

        <div
            class="computer-card"
            data-pc="${pc}"
        >

            <div class="card-top">

                <div class="pc-icon">

                    <i class="fa-solid fa-desktop"></i>

                </div>


                <span class="status pc-status">

                    <i class="fa-solid fa-circle"></i>

                    Checking..

                </span>

            </div>


            <h3>
                ${pc}
            </h3>


            <div class="computer-info">

                <div>

                    <small>
                        Operating System
                    </small>

                    <strong>
                        ${os}
                    </strong>

                </div>


                <div>

                    <small>
                        Timing
                    </small>

                    <strong>
                        Checking...
                    </strong>

                </div>


                <div class="full-info">

                    <small>
                        Software
                    </small>

                    <strong>
                        ${software}
                    </strong>

                </div>

            </div>


            <button
                type="button"
                class="book-btn computer-action-btn"
                data-pc="${pc}"
                onclick="bookComputer(this.dataset.pc)"
            >

                <i class="fa-solid fa-calendar-check"></i>

                Book Now

            </button>

        </div>

    `;

}


/* =========================================================
   SYNCHRONIZE COMPUTERS WITH DATABASE
========================================================= */

function syncComputerCards(computers) {

    const grid =
        document.getElementById(
            "computerGrid"
        );


    if (!grid) {
        return;
    }


    /*
       Update JavaScript computer data
    */

    computerDetails =
        computers || [];


    const databaseNames =
        computerDetails.map(
            function (computer) {

                return computer.computer_name;

            }
        );


    /*
       Remove "No Computers" message
       when computers exist.
    */

    const noMessage =
        document.getElementById(
            "noComputersMessage"
        );


    if (
        computerDetails.length > 0 &&
        noMessage
    ) {

        noMessage.remove();

    }


    /*
       Add newly created computers.
       Example:
       Admin adds PC-21.
       PC-21 does not exist in HTML.
       This adds it automatically.
    */

    computerDetails.forEach(
        function (computer) {

            const existingCard =
                [...grid.querySelectorAll(
                    ".computer-card"
                )].find(
                    function (card) {

                        return (
                            card.dataset.pc ===
                            computer.computer_name
                        );

                    }
                );


            if (!existingCard) {

                grid.insertAdjacentHTML(
                    "beforeend",
                    createComputerCard(
                        computer
                    )
                );

            }

        }
    );


    /*
       Remove cards only when the computer
       was actually removed/deactivated
       from database.

       Adding PC-21 does NOT remove PC-01.
    */

    grid.querySelectorAll(
        ".computer-card"
    ).forEach(
        function (card) {

            const pc =
                card.dataset.pc;


            if (
                !databaseNames.includes(pc)
            ) {

                card.remove();

            }

        }
    );


    /*
       If database becomes empty
    */

    if (
        computerDetails.length === 0 &&
        !document.getElementById(
            "noComputersMessage"
        )
    ) {

        grid.innerHTML = `

            <div
                class="no-computers-message"
                id="noComputersMessage"
            >

                <i class="fa-solid fa-desktop"></i>

                <h3>
                    No Computers Available
                </h3>

                <p>
                    Please check back later.
                </p>

            </div>

        `;

    }

}


/* =========================================================
   FIND COMPUTER DETAILS
========================================================= */

function getComputerDetails(pc) {

    return computerDetails.find(
        function (computer) {

            return (
                computer.computer_name === pc
            );

        }
    );

}


/* =========================================================
   FORMAT REMAINING TIME
========================================================= */

function formatRemaining(seconds) {

    seconds =
        Math.max(
            0,
            parseInt(seconds) || 0
        );


    if (seconds <= 0) {

        return "Available Now";

    }


    const hours =
        Math.floor(
            seconds / 3600
        );


    const minutes =
        Math.floor(
            (seconds % 3600) / 60
        );


    const secs =
        seconds % 60;


    if (hours > 0) {

        return (
            hours +
            "h " +
            minutes +
            "m"
        );

    }


    if (minutes > 0) {

        return (
            minutes +
            "m " +
            secs +
            "s"
        );

    }


    return secs + "s";

}


/* =========================================================
   UPDATE HERO COUNTS
========================================================= */

function updateHeroStats(data) {

    const total =
        document.getElementById(
            "totalPcCount"
        );


    const available =
        document.getElementById(
            "availablePcCount"
        );


    const opening =
        document.getElementById(
            "openingTime"
        );


    const closing =
        document.getElementById(
            "closingTime"
        );


    if (total) {

        total.textContent =
            data.total_pcs;

    }


    if (available) {

        available.textContent =
            data.available_pcs;

    }


    if (opening) {

        opening.textContent =
            data.opening_time;

    }


    if (closing) {

        closing.textContent =
            data.closing_time;

    }

}


/* =========================================================
   FIND PC CARD SAFELY
========================================================= */

function findPcCard(pc) {

    return [
        ...document.querySelectorAll(
            ".computer-card"
        )
    ].find(
        function (card) {

            return (
                card.dataset.pc === pc
            );

        }
    );

}


/* =========================================================
   UPDATE ONE PC CARD
========================================================= */

function updatePcCard(pc, info) {

    const card =
        findPcCard(pc);


    if (!card) {
        return;
    }


    /* =====================================================
       STATUS
    ===================================================== */

    let status =
        card.querySelector(
            ".pc-status"
        );


    if (!status) {

        const cardTop =
            card.querySelector(
                ".card-top"
            );


        if (cardTop) {

            status =
                document.createElement(
                    "span"
                );


            cardTop.appendChild(
                status
            );

        }

    }


    if (status) {

        status.className =
            "status pc-status " +
            info.status;


        status.innerHTML = `

            <i class="fa-solid fa-circle"></i>

            ${escapeHtml(info.label)}

        `;

    }


    /* =====================================================
       OCCUPIED / RESERVED CARD CLASS
    ===================================================== */

    if (
        info.status === "occupied" ||
        info.status === "reserved"
    ) {

        card.classList.add(
            "occupied-card"
        );

    } else {

        card.classList.remove(
            "occupied-card"
        );

    }


    /* =====================================================
       TIMING
    ===================================================== */

    const infoBoxes =
        card.querySelectorAll(
            ".computer-info > div"
        );


    if (infoBoxes.length >= 2) {

        const title =
            infoBoxes[1].querySelector(
                "small"
            );


        const value =
            infoBoxes[1].querySelector(
                "strong"
            );


        if (info.status === "occupied") {

            if (title) {

                title.textContent =
                    "Remaining Time";

            }


            if (value) {

                value.textContent =
                    formatRemaining(
                        info.remaining_seconds
                    );

            }

        }

        else if (
            info.status === "reserved"
        ) {

            if (title) {

                title.textContent =
                    "Starts At";

            }


            if (value) {

                value.textContent =
                    info.start_time;

            }

        }

        else {

            if (title) {

                title.textContent =
                    "Timing";

            }


            if (value) {

                value.textContent =
                    "Available Now";

            }

        }

    }


    /* =====================================================
       BUTTON
    ===================================================== */

    let button =
        card.querySelector(
            ".computer-action-btn"
        );


    if (!button) {

        button =
            card.querySelector(
                ".book-btn, .view-btn"
            );

    }


    if (!button) {
        return;
    }


    /* =====================================================
       OCCUPIED / RESERVED
       SHOW VIEW DETAILS
    ===================================================== */

    if (
        info.status === "occupied" ||
        info.status === "reserved"
    ) {

        button.className =
            "view-btn computer-action-btn";


        button.innerHTML = `

            <i class="fa-solid fa-eye"></i>

            View Details

        `;


        button.disabled = false;


        button.onclick =
            function () {

                openOccupiedDetails(
                    pc,
                    info
                );

            };

    }


    /* =====================================================
       AVAILABLE
       SHOW BOOK NOW
    ===================================================== */

    else {

        button.className =
            "book-btn computer-action-btn";


        button.innerHTML = `

            <i class="fa-solid fa-calendar-check"></i>

            Book Now

        `;


        button.disabled = false;


        button.onclick =
            function () {

                bookComputer(pc);

            };

    }

}


/* =========================================================
   OPEN OCCUPIED / RESERVED DETAILS
========================================================= */

function openOccupiedDetails(pc, info) {

    notifyPc = pc;


    const notifyButton =
        document.querySelector(
            ".notify-btn"
        );


    if (notifyButton) {

        let notifications =
            JSON.parse(
                localStorage.getItem(
                    "neoCyberNotifications"
                ) || "{}"
            );


        if (notifications[pc]) {

            notifyButton.innerHTML =
                '<i class="fa-solid fa-check"></i> Notification Set';


            notifyButton.classList.add(
                "notification-set"
            );


            notifyButton.disabled =
                true;

        }

        else {

            notifyButton.innerHTML =
                '<i class="fa-regular fa-bell"></i> Notify Me';


            notifyButton.classList.remove(
                "notification-set"
            );


            notifyButton.disabled =
                false;

        }

    }


    const computer =
        getComputerDetails(pc);


    /* =====================================================
       BASIC MODAL DETAILS
    ===================================================== */

    if (modalPcName) {

        modalPcName.textContent =
            pc;

    }


    if (modalStatus) {

        modalStatus.textContent =
            info.status === "reserved"
                ? "Reserved"
                : "Occupied";

    }


    if (modalDescription) {

        modalDescription.textContent =
            info.status === "reserved"
                ? "This computer has been reserved for a future session."
                : "This computer is currently in use.";

    }


    /* =====================================================
       OS
    ===================================================== */

    if (modalOS) {

        modalOS.textContent =
            computer
                ? computer.operating_system
                : "Not available";

    }


    /* =====================================================
       SESSION TIME
    ===================================================== */

    if (modalSessionTime) {

        if (info.status === "reserved") {

            modalSessionTime.textContent =
                "Starts " +
                info.start_time;

        }

        else {

            modalSessionTime.textContent =
                (
                    info.start_time || "-"
                ) +
                " - " +
                (
                    info.end_time || "-"
                );

        }

    }


    /* =====================================================
       REMAINING TIME
    ===================================================== */

    if (modalTime) {

        if (info.status === "reserved") {

            modalTime.textContent =
                "Starts at " +
                info.start_time;

        }

        else {

            modalTime.textContent =
                formatRemaining(
                    info.remaining_seconds
                );

        }

    }


    /* =====================================================
       SOFTWARE
    ===================================================== */

    const modalSoftware =
        document.getElementById(
            "modalSoftware"
        );


    if (modalSoftware) {

        modalSoftware.innerHTML = "";


        if (
            computer &&
            computer.software
        ) {

            const softwareList =
                String(
                    computer.software
                )
                .split(",")
                .map(
                    function (item) {

                        return item.trim();

                    }
                )
                .filter(Boolean);


            if (
                softwareList.length > 0
            ) {

                softwareList.forEach(
                    function (software) {

                        const span =
                            document.createElement(
                                "span"
                            );


                        span.textContent =
                            software;


                        modalSoftware.appendChild(
                            span
                        );

                    }
                );

            }

        }

    }


    /* =====================================================
       SPECIFICATIONS
    ===================================================== */

    const modalProcessor =
        document.getElementById(
            "modalProcessor"
        );


    const modalRam =
        document.getElementById(
            "modalRam"
        );


    const modalStorage =
        document.getElementById(
            "modalStorage"
        );


    const modalInternet =
        document.getElementById(
            "modalInternet"
        );


    const modalPrinter =
        document.getElementById(
            "modalPrinter"
        );


    const modalHeadphones =
        document.getElementById(
            "modalHeadphones"
        );


    const modalComputerType =
        document.getElementById(
            "modalComputerType"
        );


    const modalUsb =
        document.getElementById(
            "modalUsb"
        );


    if (computer) {

        if (modalProcessor) {

            modalProcessor.textContent =
                computer.processor || "-";

        }


        if (modalRam) {

            modalRam.textContent =
                computer.ram || "-";

        }


        if (modalStorage) {

            modalStorage.textContent =
                computer.storage || "-";

        }


        if (modalInternet) {

            modalInternet.textContent =
                computer.internet_speed || "-";

        }


        if (modalPrinter) {

            modalPrinter.textContent =
                computer.printer || "-";

        }


        if (modalHeadphones) {

            modalHeadphones.textContent =
                computer.headphones || "-";

        }


        if (modalComputerType) {

            modalComputerType.textContent =
                computer.computer_type || "-";

        }


        if (modalUsb) {

            modalUsb.textContent =
                computer.usb_ports || "-";

        }

    }


    /* =====================================================
       SHOW MODAL
    ===================================================== */

    if (modal) {

        modal.classList.add(
            "show"
        );

        document.body.classList.add(
            "modal-open"
        );

    }

}


/* =========================================================
   LOAD STATUS FROM DATABASE
========================================================= */

async function loadPcStatuses() {

    try {

        const response =
            await fetch(
                "book_computer.php?action=pc_status&_=" +
                Date.now(),
                {
                    cache: "no-store"
                }
            );


        if (!response.ok) {

            throw new Error(
                "HTTP error " +
                response.status
            );

        }


        const data =
            await response.json();


        if (!data.success) {

            console.error(
                data.message ||
                "Status API failed"
            );

            return;

        }


        /*
           IMPORTANT:
           Sync database computers first.

           If admin adds PC-21,
           it is added here automatically.
        */

        syncComputerCards(
            data.computers || []
        );


        /*
           Save status data.
        */

        pcStatusData =
            data.statuses || {};


        /*
           Notification check.
        */

        checkPcNotifications(
            data
        );


        /*
           Update hero statistics.
        */

        updateHeroStats(
            data
        );


        /*
           Update every PC.
        */

        Object.entries(
            data.statuses || {}
        ).forEach(
            function ([pc, info]) {

                updatePcCard(
                    pc,
                    info
                );

            }
        );


    } catch (error) {

        console.error(
            "PC status error:",
            error
        );

    }

}


/* =========================================================
   LOCAL COUNTDOWN
========================================================= */

function updateLocalCountdown() {

    Object.entries(
        pcStatusData
    ).forEach(
        function ([pc, info]) {

            if (
                info.status !==
                "occupied"
            ) {

                return;

            }


            if (
                info.remaining_seconds > 0
            ) {

                info.remaining_seconds--;

            }


            const card =
                findPcCard(pc);


            if (!card) {
                return;
            }


            const infoBoxes =
                card.querySelectorAll(
                    ".computer-info > div"
                );


            if (
                infoBoxes.length >= 2
            ) {

                const value =
                    infoBoxes[1]
                        .querySelector(
                            "strong"
                        );


                if (value) {

                    value.textContent =
                        formatRemaining(
                            info.remaining_seconds
                        );

                }

            }


            /*
               If timer reaches zero,
               ask database again.
            */

            if (
                info.remaining_seconds <= 0
            ) {

                loadPcStatuses();

            }

        }
    );

}


/* =========================================================
   NOTIFY USER
========================================================= */

async function notifyUser() {

    const pc =
        document.getElementById(
            "modalPcName"
        )
        ?.textContent
        .trim();


    if (!pc) {

        alert(
            "Computer name not found."
        );

        return;

    }


    const formData =
        new FormData();


    formData.append(
        "computer_name",
        pc
    );


    try {

        const response =
            await fetch(
                "save_notification.php",
                {
                    method: "POST",
                    body: formData
                }
            );


        const text =
            await response.text();


        console.log(
            "SERVER RESPONSE:",
            text
        );


        let data;


        try {

            data =
                JSON.parse(text);

        }

        catch (error) {

            alert(
                "PHP ERROR:\n\n" +
                text
            );

            return;

        }


        if (data.success) {

            /*
               Save locally too.
            */

            let notifications =
                JSON.parse(
                    localStorage.getItem(
                        "neoCyberNotifications"
                    ) || "{}"
                );


            notifications[pc] =
                true;


            localStorage.setItem(
                "neoCyberNotifications",
                JSON.stringify(
                    notifications
                )
            );


            const button =
                document.querySelector(
                    ".notify-btn"
                );


            if (button) {

                button.innerHTML =
                    '<i class="fa-solid fa-check"></i> Notification Set';


                button.classList.add(
                    "notification-set"
                );


                button.disabled =
                    true;

            }


            alert(
                "Notification request sent successfully!"
            );

        }

        else {

            alert(
                "Error: " +
                (
                    data.message ||
                    "Unable to save notification."
                )
            );

        }

    }

    catch (error) {

        console.error(
            "NOTIFICATION ERROR:",
            error
        );


        alert(
            "Something went wrong.\n\n" +
            error.message
        );

    }

}


/* =========================================================
   CHECK COMPUTER NOTIFICATIONS
========================================================= */

function checkPcNotifications(data) {

    let notifications =
        JSON.parse(
            localStorage.getItem(
                "neoCyberNotifications"
            ) || "{}"
        );


    Object.keys(
        notifications
    ).forEach(
        function (pc) {

            if (
                notifications[pc] &&
                data.statuses &&
                data.statuses[pc] &&
                data.statuses[pc].status ===
                    "available"
            ) {

                /*
                   Browser notification
                */

                if (
                    "Notification" in window &&
                    Notification.permission ===
                        "granted"
                ) {

                    new Notification(
                        "NeoCyber - Computer Available",
                        {
                            body:
                                pc +
                                " is now available. You can book it now.",
                            icon:
                                "https://img.icons8.com/color/96/computer.png"
                        }
                    );

                }

                else {

                    alert(
                        pc +
                        " is now available! You can book it now."
                    );

                }


                delete notifications[pc];

            }

        }
    );


    localStorage.setItem(
        "neoCyberNotifications",
        JSON.stringify(
            notifications
        )
    );

}


/* =========================================================
   FIRST DATABASE CHECK
========================================================= */

loadPcStatuses();


/* =========================================================
   COUNTDOWN EVERY SECOND
========================================================= */

setInterval(
    updateLocalCountdown,
    1000
);


/* =========================================================
   DATABASE CHECK EVERY 5 SECONDS
========================================================= */

setInterval(
    loadPcStatuses,
    5000
);


/* =========================================================
   REFRESH WHEN USER RETURNS
========================================================= */

document.addEventListener(
    "visibilitychange",
    function () {

        if (
            document.visibilityState ===
            "visible"
        ) {

            loadPcStatuses();

        }

    }
);

</script>


</body>

</html>

