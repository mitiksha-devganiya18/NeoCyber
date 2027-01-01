<?php
session_start();

/* =========================================================
   NEOCYBER - BOOKING HISTORY
   Database: login_system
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
   LOGIN CHECK
   ========================================================= */

if (
    !isset($_SESSION["username"]) ||
    empty($_SESSION["username"])
) {
    $_SESSION["redirect_after_login"] =
        $_SERVER["REQUEST_URI"];

    header("Location: new_login.php");
    exit;
}


/* =========================================================
   CURRENT USER
   ========================================================= */

$username = $_SESSION["username"];

$userId =
    $_SESSION["user_id"]
    ?? $_SESSION["userid"]
    ?? $_SESSION["id"]
    ?? null;


/* =========================================================
   BOOKING DATA
   ========================================================= */

$bookings = [];

$errorMessage = "";


/*
 * We primarily use username because your
 * cyber_bookings table stores username.
 */

if (!empty($username)) {

    $sql = "
        SELECT
            booking_id,
            booking_number,
            username,
            full_name,
            email,
            phone,
            computer_name,
            booking_date,
            start_time,
            duration_hours,
            rate_per_hour,
            total_amount,
            booking_status,
            payment_status,
            created_at,
            updated_at
        FROM cyber_bookings
        WHERE username = ?
        ORDER BY booking_date DESC, start_time DESC, booking_id DESC
    ";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param(
            "s",
            $username
        );

        if ($stmt->execute()) {

            $result =
                $stmt->get_result();

            while (
                $row =
                $result->fetch_assoc()
            ) {

                $bookings[] = $row;
            }
        } else {

            $errorMessage =
                "Unable to load booking history.";
        }

        $stmt->close();
    } else {

        $errorMessage =
            "Unable to prepare booking history request.";
    }
}


/* =========================================================
   STATISTICS
   ========================================================= */

$totalBookings = count($bookings);

$completedBookings = 0;
$confirmedBookings = 0;
$cancelledBookings = 0;
$totalSpent = 0;

foreach ($bookings as $booking) {

    if (
        strtolower(
            $booking["booking_status"]
        ) === "completed"
    ) {
        $completedBookings++;
    }

    if (
        strtolower(
            $booking["booking_status"]
        ) === "confirmed"
    ) {
        $confirmedBookings++;
    }

    if (
        strtolower(
            $booking["booking_status"]
        ) === "cancelled"
    ) {
        $cancelledBookings++;
    }

    if (
        strtolower(
            $booking["payment_status"]
        ) === "paid"
    ) {
        $totalSpent +=
            (float)$booking["total_amount"];
    }
}


/* =========================================================
   HELPER FUNCTIONS
   ========================================================= */

function formatBookingDate($date)
{
    if (empty($date)) {
        return "-";
    }

    return date(
        "d M Y",
        strtotime($date)
    );
}


function formatTime($time)
{
    if (empty($time)) {
        return "-";
    }

    return date(
        "h:i A",
        strtotime($time)
    );
}


function getEndTime(
    $startTime,
    $duration
) {

    if (empty($startTime)) {
        return "-";
    }

    $timestamp =
        strtotime($startTime);

    $timestamp +=
        ((int)$duration * 3600);

    return date(
        "h:i A",
        $timestamp
    );
}


function statusClass($status)
{
    return strtolower(
        preg_replace(
            "/[^a-zA-Z0-9]+/",
            "-",
            $status
        )
    );
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Booking History | NeoCyber
    </title>


    <link
        rel="stylesheet"
        href="booking_history.css">


    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>


    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Rajdhani:wght@500;600;700&display=swap"
        rel="stylesheet">


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

</head>


<body>


    <!-- =====================================================
     BACKGROUND
     ===================================================== -->

    <div class="background-effects">

        <span class="grid-line line-one"></span>
        <span class="grid-line line-two"></span>
        <span class="grid-line line-three"></span>

        <span class="glow glow-one"></span>
        <span class="glow glow-two"></span>

    </div>


    <!-- =====================================================
     NAVBAR
     ===================================================== -->

    <header class="neo-navbar">

        <a
            href="new_homepage.php"
            class="neo-logo">

            <div class="logo-icon">

                <i class="fa-solid fa-computer"></i>

            </div>

            <span>
                Neo<span>Cyber</span>
            </span>

        </a>


        <div class="nav-actions">

            <a
                href="book_computer.php"
                class="back-btn">

                <i class="fa-solid fa-arrow-left"></i>

                <span>
                    Book Computer
                </span>

            </a>


            <button
                type="button"
                class="theme-btn"
                id="themeToggle"
                aria-label="Toggle theme">

                <i class="fa-solid fa-moon"></i>

            </button>

        </div>

    </header>


    <!-- =====================================================
     MAIN
     ===================================================== -->

    <main class="history-page">


        <!-- =================================================
         PAGE HEADER
         ================================================= -->

        <section class="page-header">

            <div class="header-badge">

                <span class="pulse-dot"></span>

                MY BOOKINGS

            </div>


            <h1>

                Booking
                <span>History</span>

            </h1>


            <p>

                View and track all your NeoCyber
                computer reservations in one place.

            </p>

        </section>


        <!-- =================================================
         STATISTICS
         ================================================= -->

        <section class="stats-grid">


            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-calendar-check"></i>

                </div>

                <div class="stat-content">

                    <span>
                        Total Bookings
                    </span>

                    <strong>
                        <?php
                        echo $totalBookings;
                        ?>
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon confirmed-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <div class="stat-content">

                    <span>
                        Confirmed
                    </span>

                    <strong>
                        <?php
                        echo $confirmedBookings;
                        ?>
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon completed-icon">

                    <i class="fa-solid fa-flag-checkered"></i>

                </div>

                <div class="stat-content">

                    <span>
                        Completed
                    </span>

                    <strong>
                        <?php
                        echo $completedBookings;
                        ?>
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon money-icon">

                    <i class="fa-solid fa-indian-rupee-sign"></i>

                </div>

                <div class="stat-content">

                    <span>
                        Paid Amount
                    </span>

                    <strong>
                        ₹<?php
                            echo number_format(
                                $totalSpent
                            );
                            ?>
                    </strong>

                </div>

            </div>

        </section>


        <!-- =================================================
         HISTORY CARD
         ================================================= -->

        <section class="history-card">


            <div class="history-card-header">

                <div>

                    <span class="section-label">
                        RESERVATION RECORDS
                    </span>

                    <h2>
                        Your Computer Bookings
                    </h2>

                    <p>
                        All your previous and upcoming
                        computer sessions are listed below.
                    </p>

                </div>


                <a
                    href="book_computer.php"
                    class="new-booking-btn">

                    <i class="fa-solid fa-plus"></i>

                    New Booking

                </a>

            </div>


            <?php if (!empty($errorMessage)): ?>

                <div class="history-error">

                    <i class="fa-solid fa-triangle-exclamation"></i>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $errorMessage
                        );
                        ?>
                    </span>

                </div>

            <?php endif; ?>


            <?php if (empty($bookings)): ?>


                <!-- =========================================
                 EMPTY STATE
                 ========================================= -->

                <div class="empty-history">

                    <div class="empty-icon">

                        <i class="fa-solid fa-calendar-xmark"></i>

                    </div>


                    <h3>
                        No Bookings Yet
                    </h3>


                    <p>
                        You haven't booked a computer yet.
                        Start your first NeoCyber session today.
                    </p>


                    <a
                        href="book_computer.php"
                        class="empty-book-btn">

                        <i class="fa-solid fa-computer"></i>

                        Book a Computer

                    </a>

                </div>


            <?php else: ?>


                <!-- =========================================
                 BOOKING LIST
                 ========================================= -->

                <div class="booking-list">


                    <?php foreach ($bookings as $booking): ?>


                        <?php

                        $status =
                            $booking["booking_status"];

                        $payment =
                            $booking["payment_status"];

                        $statusClass =
                            statusClass($status);

                        $paymentClass =
                            statusClass($payment);

                        ?>


                        <article class="booking-item">


                            <!-- LEFT -->
                            <div class="booking-main">


                                <div class="booking-pc-icon">

                                    <i class="fa-solid fa-desktop"></i>

                                </div>


                                <div class="booking-info">


                                    <div class="booking-title-row">

                                        <h3>

                                            <?php
                                            echo htmlspecialchars(
                                                $booking["computer_name"]
                                            );
                                            ?>

                                        </h3>


                                        <span
                                            class="booking-status <?php echo $statusClass; ?>">

                                            <span></span>

                                            <?php
                                            echo htmlspecialchars(
                                                $status
                                            );
                                            ?>

                                        </span>

                                    </div>


                                    <div class="booking-number">

                                        <i class="fa-solid fa-hashtag"></i>

                                        Booking No:

                                        <strong>
                                            <?php
                                            echo htmlspecialchars(
                                                $booking["booking_number"]
                                            );
                                            ?>
                                        </strong>

                                    </div>


                                    <div class="booking-details">


                                        <div class="booking-detail">

                                            <i class="fa-solid fa-calendar-days"></i>

                                            <div>

                                                <small>
                                                    Date
                                                </small>

                                                <strong>

                                                    <?php
                                                    echo formatBookingDate(
                                                        $booking["booking_date"]
                                                    );
                                                    ?>

                                                </strong>

                                            </div>

                                        </div>


                                        <div class="booking-detail">

                                            <i class="fa-solid fa-clock"></i>

                                            <div>

                                                <small>
                                                    Time
                                                </small>

                                                <strong>

                                                    <?php
                                                    echo formatTime(
                                                        $booking["start_time"]
                                                    );
                                                    ?>

                                                    -
                                                    <?php
                                                    echo getEndTime(
                                                        $booking["start_time"],
                                                        $booking["duration_hours"]
                                                    );
                                                    ?>

                                                </strong>

                                            </div>

                                        </div>


                                        <div class="booking-detail">

                                            <i class="fa-solid fa-hourglass-half"></i>

                                            <div>

                                                <small>
                                                    Duration
                                                </small>

                                                <strong>

                                                    <?php
                                                    echo (int)
                                                    $booking["duration_hours"];
                                                    ?>

                                                    <?php
                                                    echo (
                                                        (int)$booking["duration_hours"] === 1
                                                    )
                                                        ? "Hour"
                                                        : "Hours";
                                                    ?>

                                                </strong>

                                            </div>

                                        </div>


                                        <div class="booking-detail">

                                            <i class="fa-solid fa-indian-rupee-sign"></i>

                                            <div>

                                                <small>
                                                    Amount
                                                </small>

                                                <strong>

                                                    ₹<?php
                                                        echo number_format(
                                                            $booking["total_amount"]
                                                        );
                                                        ?>

                                                </strong>

                                            </div>

                                        </div>


                                    </div>


                                </div>

                            </div>


                            <!-- RIGHT -->
                            <div class="booking-side">


                                <div class="payment-status">

                                    <span>
                                        Payment
                                    </span>


                                    <strong
                                        class="<?php echo $paymentClass; ?>">

                                        <?php if (
                                            strtolower($payment)
                                            === "paid"
                                        ): ?>

                                            <i class="fa-solid fa-circle-check"></i>

                                        <?php elseif (
                                            strtolower($payment)
                                            === "pending"
                                        ): ?>

                                            <i class="fa-solid fa-clock"></i>

                                        <?php else: ?>

                                            <i class="fa-solid fa-circle-exclamation"></i>

                                        <?php endif; ?>


                                        <?php
                                        echo htmlspecialchars(
                                            $payment
                                        );
                                        ?>

                                    </strong>
                                    <?php if (
                                        $booking["payment_status"] === "Pending" ||
                                        $booking["payment_status"] === "Unpaid"
                                    ): ?>

                                        <a
                                            href="payment.php?booking_id=<?php echo (int)$booking["booking_id"]; ?>"
                                            class="nc-history-pay-now">
                                            <i class="fa-solid fa-credit-card"></i>
                                            Pay Now
                                        </a>

                                    <?php elseif ($booking["payment_status"] === "Paid"): ?>

                                        <span class="nc-history-paid">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Paid
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <div class="booking-created">

                                    Booked on

                                    <strong>

                                        <?php
                                        echo date(
                                            "d M Y",
                                            strtotime(
                                                $booking["created_at"]
                                            )
                                        );
                                        ?>

                                    </strong>

                                </div>


                            </div>

                        </article>


                    <?php endforeach; ?>


                </div>


            <?php endif; ?>


        </section>


        <!-- =================================================
         FOOTER INFO
         ================================================= -->

        <section class="history-footer">

            <div class="footer-info">

                <i class="fa-solid fa-shield-halved"></i>

                <div>

                    <strong>
                        Secure Booking Records
                    </strong>

                    <span>
                        Your booking information is safely stored
                        in the NeoCyber system.
                    </span>

                </div>

            </div>


            <div class="footer-info">

                <i class="fa-solid fa-headset"></i>

                <div>

                    <strong>
                        Need Help?
                    </strong>

                    <span>
                        Contact NeoCyber support for assistance.
                    </span>

                </div>

            </div>

        </section>


    </main>


    <!-- =====================================================
     JAVASCRIPT
     ===================================================== -->

    <script>
        /* =========================================================
   THEME
   ========================================================= */

        const themeToggle =
            document.getElementById(
                "themeToggle"
            );


        const savedTheme =
            localStorage.getItem(
                "neoTheme"
            );


        if (
            savedTheme === "light"
        ) {

            document.body.classList.add(
                "light-mode"
            );

            themeToggle.innerHTML =
                '<i class="fa-solid fa-sun"></i>';

        }


        themeToggle.addEventListener(
            "click",
            function() {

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
    </script>


</body>

</html>