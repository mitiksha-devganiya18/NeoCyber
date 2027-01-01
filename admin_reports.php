<?php

/* =========================================================
   NEOCYBER - ADMIN REPORTS
   Database: login_system
   ========================================================= */

session_start();


/* =========================================================
   ADMIN LOGIN CHECK
========================================================= */

if (
    !isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true
) {
    header("Location: admin_login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? "Admin";


/* =========================================================
   DATABASE CONNECTION
========================================================= */

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "login_system"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


/* =========================================================
   HELPER FUNCTION
========================================================= */

function getValue($conn, $query, $default = 0)
{
    $result = $conn->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        $value = array_values($row)[0];

        return $value !== null ? $value : $default;
    }

    return $default;
}


/* =========================================================
   MAIN SUMMARY
========================================================= */

$total_bookings = getValue(
    $conn,
    "SELECT COUNT(*) FROM cyber_bookings"
);

$total_customers = getValue(
    $conn,
    "SELECT COUNT(*) FROM users"
);

$total_revenue = getValue(
    $conn,
    "SELECT COALESCE(SUM(total_amount), 0)
     FROM cyber_bookings
     WHERE payment_status = 'Paid'"
);

$paid_bookings = getValue(
    $conn,
    "SELECT COUNT(*)
     FROM cyber_bookings
     WHERE payment_status = 'Paid'"
);

$unpaid_bookings = getValue(
    $conn,
    "SELECT COUNT(*)
     FROM cyber_bookings
     WHERE payment_status <> 'Paid'
        OR payment_status IS NULL"
);

$confirmed_bookings = getValue(
    $conn,
    "SELECT COUNT(*)
     FROM cyber_bookings
     WHERE booking_status = 'Confirmed'"
);

$completed_bookings = getValue(
    $conn,
    "SELECT COUNT(*)
     FROM cyber_bookings
     WHERE booking_status = 'Completed'"
);

$cancelled_bookings = getValue(
    $conn,
    "SELECT COUNT(*)
     FROM cyber_bookings
     WHERE booking_status = 'Cancelled'"
);


/* =========================================================
   TODAY'S DATA
========================================================= */

$today_bookings = getValue(
    $conn,
    "SELECT COUNT(*)
     FROM cyber_bookings
     WHERE booking_date = CURDATE()"
);

$today_revenue = getValue(
    $conn,
    "SELECT COALESCE(SUM(total_amount), 0)
     FROM cyber_bookings
     WHERE booking_date = CURDATE()
       AND payment_status = 'Paid'"
);


/* =========================================================
   AVERAGE BOOKING VALUE
========================================================= */

$average_booking = getValue(
    $conn,
    "SELECT COALESCE(AVG(total_amount), 0)
     FROM cyber_bookings
     WHERE payment_status = 'Paid'"
);


/* =========================================================
   LAST 7 DAYS BOOKING + REVENUE REPORT
========================================================= */

$chart_dates = [];
$chart_bookings = [];
$chart_revenue = [];

for ($i = 6; $i >= 0; $i--) {

    $date_query = date(
        'Y-m-d',
        strtotime("-$i days")
    );

    $display_date = date(
        'd M',
        strtotime($date_query)
    );

    $chart_dates[] = $display_date;


    /* -------------------------
       BOOKINGS
    ------------------------- */

    $booking_query = $conn->query(
        "SELECT COUNT(*) AS total
         FROM cyber_bookings
         WHERE booking_date = '$date_query'"
    );

    $booking_count = 0;

    if ($booking_query && $row = $booking_query->fetch_assoc()) {
        $booking_count = (int)$row['total'];
    }

    $chart_bookings[] = $booking_count;


    /* -------------------------
       REVENUE
    ------------------------- */

    $revenue_query = $conn->query(
        "SELECT COALESCE(SUM(total_amount), 0) AS revenue
         FROM cyber_bookings
         WHERE booking_date = '$date_query'
           AND payment_status = 'Paid'"
    );

    $revenue = 0;

    if ($revenue_query && $row = $revenue_query->fetch_assoc()) {
        $revenue = (float)$row['revenue'];
    }

    $chart_revenue[] = $revenue;
}


/* =========================================================
   GRAPH MAXIMUMS
========================================================= */

$max_bookings = max($chart_bookings);

if ($max_bookings < 1) {
    $max_bookings = 1;
}

$max_revenue = max($chart_revenue);

if ($max_revenue < 1) {
    $max_revenue = 1;
}


/* =========================================================
   STATUS PERCENTAGES
========================================================= */

function percentage($value, $total)
{
    if ($total <= 0) {
        return 0;
    }

    return round(($value / $total) * 100);
}

$paid_percentage = percentage(
    $paid_bookings,
    $total_bookings
);

$unpaid_percentage = percentage(
    $unpaid_bookings,
    $total_bookings
);

$confirmed_percentage = percentage(
    $confirmed_bookings,
    $total_bookings
);

$completed_percentage = percentage(
    $completed_bookings,
    $total_bookings
);

$cancelled_percentage = percentage(
    $cancelled_bookings,
    $total_bookings
);


/* =========================================================
   RECENT BOOKINGS
========================================================= */

$recent_bookings = [];

$recent_query = $conn->query(
    "SELECT
        booking_id,
        booking_number,
        full_name,
        email,
        computer_name,
        booking_date,
        start_time,
        duration_hours,
        total_amount,
        booking_status,
        payment_status
     FROM cyber_bookings
     ORDER BY booking_id DESC
     LIMIT 8"
);

if ($recent_query) {

    while ($row = $recent_query->fetch_assoc()) {
        $recent_bookings[] = $row;
    }
}


/* =========================================================
   DATE INFORMATION
========================================================= */

$current_date = date("d M Y");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>NeoCyber - Admin Reports</title>

    <link
        rel="stylesheet"
        href="admin_reports.css"
    >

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
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Rajdhani:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>


<body>


<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<div class="report-main">


    <!-- =================================================
         HEADER
    ================================================== -->

    <header class="report-header">

        <div class="report-header-left">

            <div>

                <span class="report-header-small">
                    NEOCYBER ADMINISTRATION
                </span>

                <h1>
                    Reports & Analytics
                </h1>

            </div>

        </div>


        <div class="report-header-right">

            <div class="report-admin">

                <div class="report-admin-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div class="report-admin-info">

                    <strong>
                        <?php echo htmlspecialchars($admin_username); ?>
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </div>

    </header>



    <!-- =================================================
         REPORT BODY
    ================================================== -->

    <main class="report-body">


        <!-- =================================================
             PAGE INTRO
        ================================================== -->

        <section class="report-intro">

            <div>

                <span class="report-label">
                    SYSTEM REPORT
                </span>

                <h2>
                    Business Overview
                </h2>

                <p>
                    Monitor bookings, customers, payments and
                    overall cyber cafe performance.
                </p>

            </div>


            <div class="report-actions">

                <button
                    type="button"
                    class="report-btn report-btn-print"
                    onclick="window.print()"
                >
                    <i class="fa-solid fa-print"></i>
                    Print Report
                </button>

                <button
                    type="button"
                    class="report-btn report-btn-refresh"
                    onclick="window.location.reload()"
                >
                    <i class="fa-solid fa-rotate-right"></i>
                    Refresh
                </button>

                <div class="report-date">

                    <i class="fa-regular fa-calendar"></i>

                    <div>

                        <span>
                            REPORT DATE
                        </span>

                        <strong>
                            <?php echo $current_date; ?>
                        </strong>

                    </div>

                </div>

            </div>

        </section>



        <!-- =================================================
             SUMMARY CARDS
        ================================================== -->

        <section class="report-summary-grid">


            <!-- TOTAL BOOKINGS -->

            <div class="report-summary-card">

                <div class="report-card-top">

                    <div class="report-card-icon blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <span class="report-card-badge blue-badge">
                        BOOKINGS
                    </span>

                </div>

                <div class="report-card-info">

                    <span>
                        TOTAL BOOKINGS
                    </span>

                    <h3>
                        <?php echo number_format($total_bookings); ?>
                    </h3>

                    <small>
                        <i class="fa-solid fa-chart-line"></i>
                        All recorded bookings
                    </small>

                </div>

            </div>



            <!-- CUSTOMERS -->

            <div class="report-summary-card">

                <div class="report-card-top">

                    <div class="report-card-icon cyan">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <span class="report-card-badge cyan-badge">
                        USERS
                    </span>

                </div>

                <div class="report-card-info">

                    <span>
                        TOTAL CUSTOMERS
                    </span>

                    <h3>
                        <?php echo number_format($total_customers); ?>
                    </h3>

                    <small>
                        <i class="fa-solid fa-user-plus"></i>
                        Registered customers
                    </small>

                </div>

            </div>



            <!-- REVENUE -->

            <div class="report-summary-card">

                <div class="report-card-top">

                    <div class="report-card-icon green">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>

                    <span class="report-card-badge green-badge">
                        PAID
                    </span>

                </div>

                <div class="report-card-info">

                    <span>
                        TOTAL REVENUE
                    </span>

                    <h3>
                        ₹<?php echo number_format((float)$total_revenue, 2); ?>
                    </h3>

                    <small>
                        <i class="fa-solid fa-money-bill-wave"></i>
                        Paid bookings only
                    </small>

                </div>

            </div>



            <!-- TODAY -->

            <div class="report-summary-card">

                <div class="report-card-top">

                    <div class="report-card-icon orange">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <span class="report-card-badge orange-badge">
                        TODAY
                    </span>

                </div>

                <div class="report-card-info">

                    <span>
                        TODAY'S BOOKINGS
                    </span>

                    <h3>
                        <?php echo number_format($today_bookings); ?>
                    </h3>

                    <small>
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                        ₹<?php echo number_format((float)$today_revenue, 2); ?>
                        collected today
                    </small>

                </div>

            </div>


        </section>



        <!-- =================================================
             SECONDARY STATISTICS
        ================================================== -->

        <section class="report-mini-grid">


            <div class="report-mini-card">

                <div class="report-mini-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div>

                    <span>
                        PAID BOOKINGS
                    </span>

                    <strong>
                        <?php echo number_format($paid_bookings); ?>
                    </strong>

                    <small>
                        <?php echo $paid_percentage; ?>% of bookings
                    </small>

                </div>

            </div>



            <div class="report-mini-card">

                <div class="report-mini-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div>

                    <span>
                        UNPAID BOOKINGS
                    </span>

                    <strong>
                        <?php echo number_format($unpaid_bookings); ?>
                    </strong>

                    <small>
                        <?php echo $unpaid_percentage; ?>% of bookings
                    </small>

                </div>

            </div>



            <div class="report-mini-card">

                <div class="report-mini-icon blue">
                    <i class="fa-solid fa-spinner"></i>
                </div>

                <div>

                    <span>
                        CONFIRMED
                    </span>

                    <strong>
                        <?php echo number_format($confirmed_bookings); ?>
                    </strong>

                    <small>
                        <?php echo $confirmed_percentage; ?>% of bookings
                    </small>

                </div>

            </div>



            <div class="report-mini-card">

                <div class="report-mini-icon cyan">
                    <i class="fa-solid fa-flag-checkered"></i>
                </div>

                <div>

                    <span>
                        COMPLETED
                    </span>

                    <strong>
                        <?php echo number_format($completed_bookings); ?>
                    </strong>

                    <small>
                        <?php echo $completed_percentage; ?>% of bookings
                    </small>

                </div>

            </div>



            <div class="report-mini-card">

                <div class="report-mini-icon red">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>

                <div>

                    <span>
                        CANCELLED
                    </span>

                    <strong>
                        <?php echo number_format($cancelled_bookings); ?>
                    </strong>

                    <small>
                        <?php echo $cancelled_percentage; ?>% of bookings
                    </small>

                </div>

            </div>


        </section>



        <!-- =================================================
             CHARTS
        ================================================== -->

        <section class="report-chart-grid">


            <!-- BOOKING ACTIVITY -->

            <div class="report-panel">

                <div class="report-panel-header">

                    <div>

                        <span class="report-panel-label">
                            BOOKING ACTIVITY
                        </span>

                        <h3>
                            Last 7 Days
                        </h3>

                    </div>

                    <div class="report-panel-icon">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>

                </div>


                <div class="report-bar-chart">

                    <?php foreach ($chart_bookings as $index => $value): ?>

                        <?php
                        $height = ($value / $max_bookings) * 100;

                        if ($value > 0 && $height < 10) {
                            $height = 10;
                        }
                        ?>

                        <div class="report-bar-column">

                            <div class="report-bar-value">
                                <?php echo $value; ?>
                            </div>

                            <div class="report-bar-area">

                                <div
                                    class="report-bar blue-bar"
                                    style="height: <?php echo $height; ?>%;"
                                ></div>

                            </div>

                            <span>
                                <?php echo htmlspecialchars($chart_dates[$index]); ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>



            <!-- REVENUE ACTIVITY -->

            <div class="report-panel">

                <div class="report-panel-header">

                    <div>

                        <span class="report-panel-label">
                            REVENUE ACTIVITY
                        </span>

                        <h3>
                            Paid Revenue
                        </h3>

                    </div>

                    <div class="report-panel-icon green-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                </div>


                <div class="report-revenue-chart">

                    <?php foreach ($chart_revenue as $index => $value): ?>

                        <?php
                        $height = ($value / $max_revenue) * 100;

                        if ($value > 0 && $height < 10) {
                            $height = 10;
                        }
                        ?>

                        <div class="report-bar-column">

                            <div class="report-bar-value">
                                ₹<?php echo number_format($value, 0); ?>
                            </div>

                            <div class="report-bar-area">

                                <div
                                    class="report-bar green-bar"
                                    style="height: <?php echo $height; ?>%;"
                                ></div>

                            </div>

                            <span>
                                <?php echo htmlspecialchars($chart_dates[$index]); ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>


        </section>



        <!-- =================================================
             PAYMENT + BOOKING STATUS
        ================================================== -->

        <section class="report-status-grid">


            <!-- PAYMENT STATUS -->

            <div class="report-panel">

                <div class="report-panel-header">

                    <div>

                        <span class="report-panel-label">
                            PAYMENT REPORT
                        </span>

                        <h3>
                            Payment Status
                        </h3>

                    </div>

                    <i class="fa-solid fa-wallet report-panel-icon"></i>

                </div>


                <div class="report-status-list">


                    <div class="report-status-row">

                        <div class="report-status-name">

                            <span class="status-dot paid-dot"></span>

                            <strong>
                                Paid
                            </strong>

                        </div>

                        <div class="report-status-data">

                            <strong>
                                <?php echo number_format($paid_bookings); ?>
                            </strong>

                            <span>
                                <?php echo $paid_percentage; ?>%
                            </span>

                        </div>

                    </div>


                    <div class="report-progress">

                        <div
                            class="report-progress-fill paid-fill"
                            style="width: <?php echo $paid_percentage; ?>%;"
                        ></div>

                    </div>



                    <div class="report-status-row">

                        <div class="report-status-name">

                            <span class="status-dot unpaid-dot"></span>

                            <strong>
                                Unpaid
                            </strong>

                        </div>

                        <div class="report-status-data">

                            <strong>
                                <?php echo number_format($unpaid_bookings); ?>
                            </strong>

                            <span>
                                <?php echo $unpaid_percentage; ?>%
                            </span>

                        </div>

                    </div>


                    <div class="report-progress">

                        <div
                            class="report-progress-fill unpaid-fill"
                            style="width: <?php echo $unpaid_percentage; ?>%;"
                        ></div>

                    </div>


                    <div class="report-payment-total">

                        <span>
                            Average Paid Booking
                        </span>

                        <strong>
                            ₹<?php echo number_format((float)$average_booking, 2); ?>
                        </strong>

                    </div>

                </div>

            </div>



            <!-- BOOKING STATUS -->

            <div class="report-panel">

                <div class="report-panel-header">

                    <div>

                        <span class="report-panel-label">
                            BOOKING REPORT
                        </span>

                        <h3>
                            Booking Status
                        </h3>

                    </div>

                    <i class="fa-solid fa-calendar-days report-panel-icon"></i>

                </div>


                <div class="report-status-list">


                    <div class="report-status-row">

                        <div class="report-status-name">

                            <span class="status-dot confirmed-dot"></span>

                            <strong>
                                Confirmed
                            </strong>

                        </div>

                        <div class="report-status-data">

                            <strong>
                                <?php echo number_format($confirmed_bookings); ?>
                            </strong>

                            <span>
                                <?php echo $confirmed_percentage; ?>%
                            </span>

                        </div>

                    </div>


                    <div class="report-progress">

                        <div
                            class="report-progress-fill confirmed-fill"
                            style="width: <?php echo $confirmed_percentage; ?>%;"
                        ></div>

                    </div>



                    <div class="report-status-row">

                        <div class="report-status-name">

                            <span class="status-dot completed-dot"></span>

                            <strong>
                                Completed
                            </strong>

                        </div>

                        <div class="report-status-data">

                            <strong>
                                <?php echo number_format($completed_bookings); ?>
                            </strong>

                            <span>
                                <?php echo $completed_percentage; ?>%
                            </span>

                        </div>

                    </div>


                    <div class="report-progress">

                        <div
                            class="report-progress-fill completed-fill"
                            style="width: <?php echo $completed_percentage; ?>%;"
                        ></div>

                    </div>



                    <div class="report-status-row">

                        <div class="report-status-name">

                            <span class="status-dot cancelled-dot"></span>

                            <strong>
                                Cancelled
                            </strong>

                        </div>

                        <div class="report-status-data">

                            <strong>
                                <?php echo number_format($cancelled_bookings); ?>
                            </strong>

                            <span>
                                <?php echo $cancelled_percentage; ?>%
                            </span>

                        </div>

                    </div>


                    <div class="report-progress">

                        <div
                            class="report-progress-fill cancelled-fill"
                            style="width: <?php echo $cancelled_percentage; ?>%;"
                        ></div>

                    </div>

                </div>

            </div>


        </section>



        <!-- =================================================
             RECENT BOOKINGS
        ================================================== -->

        <section class="report-panel report-table-panel">


            <div class="report-panel-header">

                <div>

                    <span class="report-panel-label">
                        TRANSACTION REPORT
                    </span>

                    <h3>
                        Recent Bookings
                    </h3>

                </div>

                <div class="report-record-count">

                    <?php echo count($recent_bookings); ?> records

                </div>

            </div>


            <div class="report-table-wrapper">

                <table class="report-table">

                    <thead>

                        <tr>

                            <th>
                                BOOKING
                            </th>

                            <th>
                                CUSTOMER
                            </th>

                            <th>
                                COMPUTER
                            </th>

                            <th>
                                DATE / TIME
                            </th>

                            <th>
                                AMOUNT
                            </th>

                            <th>
                                BOOKING STATUS
                            </th>

                            <th>
                                PAYMENT
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (count($recent_bookings) > 0): ?>

                        <?php foreach ($recent_bookings as $booking): ?>

                            <tr>


                                <!-- BOOKING -->

                                <td>

                                    <span class="report-booking-number">

                                        <?php
                                        echo htmlspecialchars(
                                            $booking['booking_number']
                                        );
                                        ?>

                                    </span>

                                </td>



                                <!-- CUSTOMER -->

                                <td>

                                    <div class="report-customer">

                                        <div class="report-avatar">

                                            <?php
                                            $name = trim(
                                                $booking['full_name'] ?? 'U'
                                            );

                                            echo strtoupper(
                                                substr($name, 0, 1)
                                            );
                                            ?>

                                        </div>

                                        <div>

                                            <strong>
                                                <?php
                                                echo htmlspecialchars(
                                                    $booking['full_name']
                                                );
                                                ?>
                                            </strong>

                                            <small>
                                                <?php
                                                echo htmlspecialchars(
                                                    $booking['email']
                                                );
                                                ?>
                                            </small>

                                        </div>

                                    </div>

                                </td>



                                <!-- COMPUTER -->

                                <td>

                                    <span class="report-pc">

                                        <?php
                                        echo htmlspecialchars(
                                            $booking['computer_name']
                                        );
                                        ?>

                                    </span>

                                </td>



                                <!-- DATE / TIME -->

                                <td>

                                    <div class="report-date-time">

                                        <strong>

                                            <?php
                                            echo date(
                                                'd M Y',
                                                strtotime(
                                                    $booking['booking_date']
                                                )
                                            );
                                            ?>

                                        </strong>

                                        <small>

                                            <?php
                                            echo date(
                                                'h:i A',
                                                strtotime(
                                                    $booking['start_time']
                                                )
                                            );
                                            ?>

                                            ·

                                            <?php
                                            echo htmlspecialchars(
                                                $booking['duration_hours']
                                            );
                                            ?>
                                            hr

                                        </small>

                                    </div>

                                </td>



                                <!-- AMOUNT -->

                                <td>

                                    <strong class="report-amount">

                                        ₹<?php
                                        echo number_format(
                                            (float)$booking['total_amount'],
                                            2
                                        );
                                        ?>

                                    </strong>

                                </td>



                                <!-- BOOKING STATUS -->

                                <td>

                                    <?php

                                    $booking_status =
                                        $booking['booking_status'];

                                    $status_class = 'report-status-default';

                                    if ($booking_status === 'Completed') {
                                        $status_class =
                                            'report-status-completed';
                                    } elseif ($booking_status === 'Confirmed') {
                                        $status_class =
                                            'report-status-confirmed';
                                    } elseif ($booking_status === 'Cancelled') {
                                        $status_class =
                                            'report-status-cancelled';
                                    } elseif ($booking_status === 'Pending') {
                                        $status_class =
                                            'report-status-pending';
                                    }

                                    ?>

                                    <span
                                        class="report-table-status <?php echo $status_class; ?>"
                                    >
                                        <?php
                                        echo htmlspecialchars(
                                            $booking_status
                                        );
                                        ?>
                                    </span>

                                </td>



                                <!-- PAYMENT -->

                                <td>

                                    <?php

                                    $payment_status =
                                        $booking['payment_status'];

                                    $payment_class =
                                        'report-payment-unpaid';

                                    if ($payment_status === 'Paid') {
                                        $payment_class =
                                            'report-payment-paid';
                                    } elseif ($payment_status === 'Pending') {
                                        $payment_class =
                                            'report-payment-pending';
                                    }

                                    ?>

                                    <span
                                        class="report-table-payment <?php echo $payment_class; ?>"
                                    >

                                        <i
                                            class="fa-solid
                                            <?php
                                            echo $payment_status === 'Paid'
                                                ? 'fa-circle-check'
                                                : 'fa-clock';
                                            ?>"
                                        ></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $payment_status ?: 'Unpaid'
                                        );
                                        ?>

                                    </span>

                                </td>


                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="7"
                                class="report-empty"
                            >

                                <i class="fa-solid fa-folder-open"></i>

                                <strong>
                                    No booking records found
                                </strong>

                                <span>
                                    Booking information will appear here
                                    once customers make reservations.
                                </span>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>



        <!-- =================================================
             REPORT FOOTER
        ================================================== -->

        <div class="report-footer">

            <span>
                <i class="fa-solid fa-shield-halved"></i>
                NeoCyber Administration System
            </span>

            <span>
                Generated on <?php echo $current_date; ?>
            </span>

        </div>


    </main>

</div>


</body>

</html>

<?php

$conn->close();

?>