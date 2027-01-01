<?php

/* =========================================================
   NEOCYBER - ADMIN PAYMENT MANAGEMENT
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
   HELPER FUNCTION
========================================================= */

function clean(mixed $value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


/* =========================================================
   PAYMENT DATA
========================================================= */

$payments = [];

$paymentSql = "
    SELECT
        p.payment_id,
        p.payment_number,
        p.booking_id,
        p.booking_number,
        p.user_id,
        p.username,
        p.amount,
        p.payment_method,
        p.payment_status,
        p.transaction_id,
        p.card_last_four,
        p.upi_id,
        p.payment_note,
        p.paid_at,
        p.created_at,
        p.updated_at,

        b.full_name,
        b.email,
        b.phone,
        b.computer_name,
        b.booking_date,
        b.start_time,
        b.duration_hours,
        b.rate_per_hour,
        b.total_amount,
        b.booking_status,
        b.payment_status AS booking_payment_status

    FROM payments p

    LEFT JOIN cyber_bookings b
        ON p.booking_id = b.booking_id

    ORDER BY p.created_at DESC
";

$paymentResult = $conn->query($paymentSql);

if ($paymentResult) {

    while ($row = $paymentResult->fetch_assoc()) {
        $payments[] = $row;
    }
}


/* =========================================================
   PAYMENT SUMMARY
========================================================= */

$totalPayments = count($payments);

$paidPayments = 0;
$pendingPayments = 0;
$unpaidPayments = 0;

$totalRevenue = 0;

foreach ($payments as $payment) {

    /*
       IMPORTANT:
       Payment status should come from the payments table.
       This correctly handles Pay Later payments.
    */

    $status = strtolower(
        trim(
            (string)($payment['payment_status'] ?? 'pending')
        )
    );

    $amount = (float)($payment['amount'] ?? 0);

    if ($status === 'paid') {

        $paidPayments++;
        $totalRevenue += $amount;
    } elseif ($status === 'pending') {

        $pendingPayments++;
    } elseif ($status === 'unpaid') {

        $unpaidPayments++;
    }
}


/* =========================================================
   NOTIFICATION COUNT
========================================================= */

$notificationCount = 0;

if (file_exists("notification_count.php")) {

    $notificationResult = $conn->query("
        SELECT COUNT(*) AS total
        FROM notifications
        WHERE is_read = 0
    ");

    if ($notificationResult) {

        $notificationRow =
            $notificationResult->fetch_assoc();

        $notificationCount =
            (int)($notificationRow['total'] ?? 0);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>NeoCyber | Payment Management</title>


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="admin_sidebar.css">

    <!-- PAYMENT CSS -->

    <link
        rel="stylesheet"
        href="admin_payments.css">

</head>


<body>


    <div class="payment-admin-layout">


        <!-- =====================================================
             REUSABLE ADMIN SIDEBAR
        ====================================================== -->

        <?php include "admin_sidebar.php"; ?>


        <!-- =====================================================
             MAIN CONTENT
        ====================================================== -->

        <main class="payment-admin-main">


            <!-- =================================================
                 HEADER
            ================================================== -->

            <header class="payment-admin-header">


                <div class="payment-header-left">

                    <button
                        type="button"
                        class="payment-mobile-menu"
                        id="paymentMobileMenu">

                        <i class="fa-solid fa-bars"></i>

                    </button>


                    <div class="payment-header-title">

                        <span class="payment-header-label">
                            ADMIN PANEL
                        </span>

                        <h1>
                            Payment Management
                        </h1>

                    </div>

                </div>


                <div class="payment-header-right">


                    <!-- NOTIFICATION -->

                    <button
                        type="button"
                        class="payment-admin-notification">

                        <i class="fa-solid fa-bell"></i>

                        <?php if ($notificationCount > 0): ?>

                            <span class="payment-notification-badge">
                                <?= clean($notificationCount) ?>
                            </span>

                        <?php endif; ?>

                    </button>


                    <!-- ADMIN PROFILE -->

                    <div class="payment-admin-profile">

                        <div class="payment-profile-avatar">

                            <i class="fa-solid fa-user-shield"></i>

                        </div>


                        <div class="payment-profile-info">

                            <strong>
                                <?= clean($admin_username) ?>
                            </strong>

                            <span>
                                Administrator
                            </span>

                        </div>

                    </div>

                </div>

            </header>



            <!-- =================================================
                 PAGE BODY
            ================================================== -->

            <section class="payment-page-body">


                <!-- =================================================
                     PAGE INTRO
                ================================================== -->

                <div class="payment-page-intro">


                    <div>

                        <span class="payment-page-label">
                            PAYMENT MANAGEMENT
                        </span>

                        <h2>
                            Payment Transactions
                        </h2>

                        <p>
                            Monitor and manage all cyber cafe payments.
                        </p>

                    </div>


                    <div class="payment-date-chip">

                        <i class="fa-regular fa-calendar"></i>

                        <?= date("d M Y") ?>

                    </div>

                </div>



                <!-- =================================================
                     SUMMARY CARDS
                ================================================== -->

                <div class="payment-summary-grid">


                    <!-- TOTAL -->

                    <div class="payment-summary-card">

                        <div class="payment-summary-icon payment-icon-blue">

                            <i class="fa-solid fa-receipt"></i>

                        </div>


                        <div class="payment-summary-content">

                            <span>
                                Total Payments
                            </span>

                            <strong>
                                <?= clean($totalPayments) ?>
                            </strong>

                        </div>


                        <div class="payment-summary-badge payment-badge-blue">

                            <i class="fa-solid fa-wallet"></i>

                            All

                        </div>

                    </div>



                    <!-- PAID -->

                    <div class="payment-summary-card">

                        <div class="payment-summary-icon payment-icon-green">

                            <i class="fa-solid fa-circle-check"></i>

                        </div>


                        <div class="payment-summary-content">

                            <span>
                                Paid Payments
                            </span>

                            <strong>
                                <?= clean($paidPayments) ?>
                            </strong>

                        </div>


                        <div class="payment-summary-badge payment-badge-green">

                            <i class="fa-solid fa-check"></i>

                            Paid

                        </div>

                    </div>



                    <!-- PENDING -->

                    <div class="payment-summary-card">

                        <div class="payment-summary-icon payment-icon-orange">

                            <i class="fa-solid fa-clock"></i>

                        </div>


                        <div class="payment-summary-content">

                            <span>
                                Pending Payments
                            </span>

                            <strong>
                                <?= clean($pendingPayments) ?>
                            </strong>

                        </div>


                        <div class="payment-summary-badge payment-badge-orange">

                            <i class="fa-solid fa-hourglass-half"></i>

                            Pending

                        </div>

                    </div>



                    <!-- REVENUE -->

                    <div class="payment-summary-card">

                        <div class="payment-summary-icon payment-icon-cyan">

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                        </div>


                        <div class="payment-summary-content">

                            <span>
                                Total Revenue
                            </span>

                            <strong>
                                ₹<?= number_format($totalRevenue, 2) ?>
                            </strong>

                        </div>


                        <div class="payment-summary-badge payment-badge-cyan">

                            <i class="fa-solid fa-chart-line"></i>

                            Revenue

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     PAYMENT PANEL
                ================================================== -->

                <section class="payment-panel">


                    <!-- PANEL HEADER -->

                    <div class="payment-panel-header">


                        <div>

                            <span class="payment-panel-label">
                                TRANSACTIONS
                            </span>

                            <h3>
                                Payment History
                            </h3>

                        </div>


                        <div class="payment-panel-count">

                            <?= clean($totalPayments) ?>

                            <?= ($totalPayments == 1)
                                ? 'Transaction'
                                : 'Transactions'
                            ?>

                        </div>

                    </div>



                    <!-- =================================================
                         FILTER BAR
                    ================================================== -->

                    <div class="payment-filter-bar">


                        <!-- SEARCH -->

                        <div class="payment-search-box">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input
                                type="text"
                                id="paymentSearch"
                                placeholder="Search payment, booking, username...">

                        </div>



                        <!-- STATUS FILTER -->

                        <div class="payment-status-filter">

                            <label for="paymentStatusFilter">
                                Status
                            </label>

                            <select id="paymentStatusFilter">

                                <option value="all">
                                    All Status
                                </option>

                                <option value="paid">
                                    Paid
                                </option>

                                <option value="pending">
                                    Pending
                                </option>

                                <option value="failed">
                                    Failed
                                </option>

                                <option value="cancelled">
                                    Cancelled
                                </option>

                            </select>

                        </div>


                    </div>



                    <!-- =================================================
                         TABLE
                    ================================================== -->

                    <div class="payment-table-wrapper">

                        <table class="payment-table">

                            <thead>

                                <tr>

                                    <th>
                                        Payment
                                    </th>

                                    <th>
                                        Booking
                                    </th>

                                    <th>
                                        Customer
                                    </th>

                                    <th>
                                        Computer
                                    </th>

                                    <th>
                                        Amount
                                    </th>

                                    <th>
                                        Method
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Booking / Payment
                                    </th>

                                    <th>
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody id="paymentTableBody">


                                <?php if (empty($payments)): ?>

                                    <tr>

                                        <td
                                            colspan="9"
                                            class="payment-empty-state">

                                            <i class="fa-solid fa-credit-card"></i>

                                            <strong>
                                                No payment records found
                                            </strong>

                                            <span>
                                                Payment transactions will appear here.
                                            </span>

                                        </td>

                                    </tr>


                                <?php else: ?>


                                    <?php foreach ($payments as $payment): ?>


                                        <?php

                                        /*
                                           IMPORTANT:
                                           Use payment table status.
                                           Do NOT use booking_payment_status
                                           as the primary status.
                                        */

                                        $status = strtolower(
                                            trim(
                                                (string)(
                                                    $payment['payment_status']
                                                    ?? 'pending'
                                                )
                                            )
                                        );

                                        $statusClass = 'payment-status-unpaid';

                                        if ($status === 'paid') {

                                            $statusClass =
                                                'payment-status-paid';
                                        } elseif ($status === 'pending') {

                                            $statusClass =
                                                'payment-status-pending';
                                        }

                                        ?>


                                        <tr
                                            class="payment-data-row"
                                            data-status="<?= clean($status) ?>">


                                            <!-- PAYMENT -->

                                            <td>

                                                <div class="payment-number-cell">

                                                    <strong>
                                                        <?= clean(
                                                            $payment['payment_number']
                                                                ?? '-'
                                                        ) ?>
                                                    </strong>

                                                    <span>
                                                        #<?= clean(
                                                                $payment['payment_id']
                                                                    ?? '-'
                                                            ) ?>
                                                    </span>

                                                </div>

                                            </td>



                                            <!-- BOOKING -->

                                            <td>

                                                <span class="payment-booking-number">

                                                    <?= clean(
                                                        $payment['booking_number']
                                                            ?? '-'
                                                    ) ?>

                                                </span>

                                            </td>



                                            <!-- CUSTOMER -->

                                            <td>

                                                <div class="payment-customer-cell">

                                                    <strong>
                                                        <?= clean(
                                                            $payment['full_name']
                                                                ?? $payment['username']
                                                                ?? '-'
                                                        ) ?>
                                                    </strong>

                                                    <span>
                                                        <?= clean(
                                                            $payment['username']
                                                                ?? '-'
                                                        ) ?>
                                                    </span>

                                                </div>

                                            </td>



                                            <!-- COMPUTER -->

                                            <td>

                                                <span class="payment-computer-cell">

                                                    <i class="fa-solid fa-desktop"></i>

                                                    <?= clean(
                                                        $payment['computer_name']
                                                            ?? '-'
                                                    ) ?>

                                                </span>

                                            </td>



                                            <!-- AMOUNT -->

                                            <td>

                                                <strong class="payment-amount">

                                                    ₹<?= number_format(
                                                            (float)(
                                                                $payment['amount']
                                                                ?? 0
                                                            ),
                                                            2
                                                        ) ?>

                                                </strong>

                                            </td>



                                            <!-- METHOD -->

                                            <td>

                                                <span class="payment-method-cell">

                                                    <?= clean(
                                                        $payment['payment_method']
                                                            ?? '-'
                                                    ) ?>

                                                </span>

                                            </td>



                                            <!-- STATUS -->

                                            <td>

                                                <span
                                                    class="payment-status <?= $statusClass ?>">

                                                    <?php if ($status === 'paid'): ?>

                                                        <i class="fa-solid fa-check"></i>

                                                    <?php elseif ($status === 'pending'): ?>

                                                        <i class="fa-solid fa-clock"></i>

                                                    <?php elseif ($status === 'failed'): ?>

                                                        <i class="fa-solid fa-xmark"></i>

                                                    <?php elseif ($status === 'cancelled'): ?>

                                                        <i class="fa-solid fa-ban"></i>

                                                    <?php else: ?>

                                                        <i class="fa-solid fa-circle"></i>

                                                    <?php endif; ?>


                                                    <?= ucfirst(
                                                        clean($status)
                                                    ) ?>

                                                </span>

                                            </td>



                                            <!-- =================================================
                                                 BOOKING / PAYMENT DATE
                                            ================================================== -->
                                            <!-- BOOKING / PAYMENT DATE -->

                                            <td>

                                                <div class="payment-date-cell">

                                                    <!-- BOOKING DATE -->

                                                    <strong>

                                                        <i class="fa-regular fa-calendar"></i>

                                                        <?php

                                                        if (!empty($payment['booking_date'])) {

                                                            echo "Booking: " . clean(
                                                                date(
                                                                    "d M Y",
                                                                    strtotime(
                                                                        $payment['booking_date']
                                                                    )
                                                                )
                                                            );
                                                        } else {

                                                            echo "Booking: -";
                                                        }

                                                        ?>

                                                    </strong>


                                                    <!-- PAYMENT DATE -->

                                                    <span>

                                                        <i class="fa-solid fa-credit-card"></i>

                                                        <?php

                                                        if (
                                                            !empty($payment['paid_at']) &&
                                                            strtolower(
                                                                trim(
                                                                    $payment['payment_status'] ?? ''
                                                                )
                                                            ) === 'paid'
                                                        ) {

                                                            echo "Paid: " . clean(
                                                                date(
                                                                    "d M Y",
                                                                    strtotime(
                                                                        $payment['paid_at']
                                                                    )
                                                                )
                                                            );
                                                        } else {

                                                            echo "Paid: Not Paid Yet";
                                                        }

                                                        ?>

                                                    </span>

                                                </div>

                                            </td>
                                            <!-- ACTION -->

                                            <td>

                                                <button
                                                    type="button"
                                                    class="payment-view-btn"
                                                    onclick="viewPayment(<?= (int)$payment['payment_id'] ?>)">

                                                    <i class="fa-solid fa-eye"></i>

                                                    View

                                                </button>

                                            </td>


                                        </tr>


                                    <?php endforeach; ?>


                                <?php endif; ?>


                            </tbody>

                        </table>

                    </div>



                    <!-- NO SEARCH RESULT -->

                    <div
                        id="paymentNoResults"
                        class="payment-no-results"
                        style="display:none;">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <strong>
                            No matching payments
                        </strong>

                        <span>
                            Try changing your search or status filter.
                        </span>

                    </div>


                </section>



                <!-- =================================================
                     FOOTER
                ================================================== -->

                <footer class="payment-admin-footer">

                    <span>
                        © <?= date("Y") ?> NeoCyber
                    </span>

                    <span>
                        Cyber Cafe Management System
                    </span>

                </footer>


            </section>

        </main>

    </div>



    <!-- =========================================================
         PAYMENT VIEW MODAL
    ========================================================= -->

    <div
        class="payment-modal-overlay"
        id="paymentModal"
        style="display:none;">

        <div class="payment-modal">


            <div class="payment-modal-header">

                <div>

                    <span>
                        PAYMENT DETAILS
                    </span>

                    <h3>
                        Transaction Information
                    </h3>

                </div>


                <button
                    type="button"
                    class="payment-modal-close"
                    id="paymentModalClose">

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>



            <div class="payment-modal-body">

                <div
                    id="paymentModalContent"
                    class="payment-modal-content">
                </div>

            </div>

        </div>

    </div>



    <!-- =========================================================
         JAVASCRIPT
    ========================================================= -->

    <script>
        const paymentData = <?= json_encode(
                                $payments,
                                JSON_HEX_TAG |
                                    JSON_HEX_APOS |
                                    JSON_HEX_QUOT |
                                    JSON_HEX_AMP
                            ) ?>;


        /* =========================================================
           MOBILE SIDEBAR
        ========================================================= */

        const paymentMobileMenu =
            document.getElementById("paymentMobileMenu");

        const paymentSidebar =
            document.querySelector(".sidebar");


        if (paymentMobileMenu && paymentSidebar) {

            paymentMobileMenu.addEventListener(
                "click",
                function() {

                    paymentSidebar.classList.toggle("show");

                }
            );

        }



        /* =========================================================
           SEARCH + FILTER
        ========================================================= */

        const paymentSearch =
            document.getElementById("paymentSearch");

        const paymentStatusFilter =
            document.getElementById("paymentStatusFilter");

        const paymentRows =
            document.querySelectorAll(".payment-data-row");

        const paymentNoResults =
            document.getElementById("paymentNoResults");


        function filterPayments() {

            const searchValue =
                paymentSearch ?
                paymentSearch.value.toLowerCase().trim() :
                "";

            const statusValue =
                paymentStatusFilter ?
                paymentStatusFilter.value.toLowerCase() :
                "all";


            let visibleCount = 0;


            paymentRows.forEach(function(row) {

                const rowText =
                    row.innerText.toLowerCase();

                const rowStatus =
                    row.dataset.status ?
                    row.dataset.status.toLowerCase() :
                    "";


                const matchesSearch =
                    searchValue === "" ||
                    rowText.includes(searchValue);


                const matchesStatus =
                    statusValue === "all" ||
                    rowStatus === statusValue;


                if (matchesSearch && matchesStatus) {

                    row.style.display = "";

                    visibleCount++;

                } else {

                    row.style.display = "none";

                }

            });


            if (paymentNoResults) {

                paymentNoResults.style.display =
                    visibleCount === 0 &&
                    paymentRows.length > 0 ?
                    "flex" :
                    "none";

            }

        }


        if (paymentSearch) {

            paymentSearch.addEventListener(
                "input",
                filterPayments
            );

        }


        if (paymentStatusFilter) {

            paymentStatusFilter.addEventListener(
                "change",
                filterPayments
            );

        }



        /* =========================================================
           FORMAT DISPLAY DATE
        ========================================================= */

        function formatDisplayDate(dateValue) {

            if (!dateValue) {
                return "-";
            }

            const parts =
                String(dateValue).split("-");

            if (parts.length !== 3) {
                return dateValue;
            }

            return (
                parts[2] +
                " " +
                new Date(
                    Number(parts[0]),
                    Number(parts[1]) - 1,
                    Number(parts[2])
                ).toLocaleString(
                    "en-IN", {
                        month: "short"
                    }
                ) +
                " " +
                parts[0]
            );

        }



        /* =========================================================
           FORMAT BOOKING TIME
        ========================================================= */

        function formatBookingTime(
            startTime,
            duration
        ) {

            if (!startTime) {
                return "-";
            }

            const parts =
                String(startTime).split(":");

            let hour =
                parseInt(
                    parts[0],
                    10
                );

            const minute =
                parts[1] || "00";

            const durationHours =
                Number(duration || 0);

            const startDate =
                new Date();

            startDate.setHours(
                hour,
                Number(minute),
                0,
                0
            );

            const endDate =
                new Date(
                    startDate.getTime() +
                    (
                        durationHours *
                        60 *
                        60 *
                        1000
                    )
                );

            const options = {
                hour: "2-digit",
                minute: "2-digit",
                hour12: true
            };

            return (
                startDate.toLocaleTimeString(
                    "en-IN",
                    options
                ) +
                " - " +
                endDate.toLocaleTimeString(
                    "en-IN",
                    options
                )
            );

        }



        /* =========================================================
           FORMAT PAYMENT DATE + TIME
        ========================================================= */

        function formatPaymentDateTime(
            dateTime
        ) {

            if (!dateTime) {
                return "-";
            }

            const date =
                new Date(
                    String(dateTime).replace(
                        " ",
                        "T"
                    )
                );

            if (
                isNaN(
                    date.getTime()
                )
            ) {

                return dateTime;

            }

            return (
                date.toLocaleDateString(
                    "en-IN", {
                        day: "2-digit",
                        month: "short",
                        year: "numeric"
                    }
                ) +
                " • " +
                date.toLocaleTimeString(
                    "en-IN", {
                        hour: "2-digit",
                        minute: "2-digit",
                        hour12: true
                    }
                )
            );

        }



        /* =========================================================
           VIEW PAYMENT
        ========================================================= */

        function viewPayment(paymentId) {

            const payment =
                paymentData.find(function(item) {

                    return Number(item.payment_id) ===
                        Number(paymentId);

                });


            if (!payment) {
                return;
            }


            /*
               IMPORTANT:
               Payment status comes from payments table.
            */

            const status =
                payment.payment_status ||
                "Pending";


            const bookingDate =
                payment.booking_date ?
                formatDisplayDate(
                    payment.booking_date
                ) :
                "-";


            const bookingTime =
                formatBookingTime(
                    payment.start_time,
                    payment.duration_hours
                );


            const paymentDate =
                payment.paid_at ?
                formatPaymentDateTime(
                    payment.paid_at
                ) :
                "Not Paid Yet";


            const createdDate =
                payment.created_at ?
                formatPaymentDateTime(
                    payment.created_at
                ) :
                "-";


            const modalContent = `

                <div class="payment-modal-summary">


                    <div>

                        <span>Payment Number</span>

                        <strong>
                            ${escapeHtml(
                                payment.payment_number || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Booking Number</span>

                        <strong>
                            ${escapeHtml(
                                payment.booking_number || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>User ID</span>

                        <strong>
                            ${escapeHtml(
                                payment.user_id || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Customer</span>

                        <strong>
                            ${escapeHtml(
                                payment.full_name ||
                                payment.username ||
                                "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Username</span>

                        <strong>
                            ${escapeHtml(
                                payment.username || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Email</span>

                        <strong>
                            ${escapeHtml(
                                payment.email || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Phone</span>

                        <strong>
                            ${escapeHtml(
                                payment.phone || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Computer</span>

                        <strong>
                            ${escapeHtml(
                                payment.computer_name || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Booking Date</span>

                        <strong>
                            ${escapeHtml(
                                bookingDate
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Booking Time</span>

                        <strong>
                            ${escapeHtml(
                                bookingTime
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Amount</span>

                        <strong>
                            ₹${Number(
                                payment.amount || 0
                            ).toFixed(2)}
                        </strong>

                    </div>


                    <div>

                        <span>Payment Method</span>

                        <strong>
                            ${escapeHtml(
                                payment.payment_method || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Status</span>

                        <strong>
                            ${escapeHtml(
                                status
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Payment Date</span>

                        <strong>
                            ${escapeHtml(
                                paymentDate
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Transaction ID</span>

                        <strong>
                            ${escapeHtml(
                                payment.transaction_id || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>UPI ID</span>

                        <strong>
                            ${escapeHtml(
                                payment.upi_id || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Card Last Four</span>

                        <strong>
                            ${escapeHtml(
                                payment.card_last_four || "-"
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Created At</span>

                        <strong>
                            ${escapeHtml(
                                createdDate
                            )}
                        </strong>

                    </div>


                    <div>

                        <span>Payment Note</span>

                        <strong>
                            ${escapeHtml(
                                payment.payment_note || "-"
                            )}
                        </strong>

                    </div>


                </div>

            `;


            const modalContentElement =
                document.getElementById(
                    "paymentModalContent"
                );


            const modal =
                document.getElementById(
                    "paymentModal"
                );


            if (modalContentElement) {

                modalContentElement.innerHTML =
                    modalContent;

            }


            if (modal) {

                modal.style.display = "flex";

            }

        }



        /* =========================================================
           HTML ESCAPE
        ========================================================= */

        function escapeHtml(value) {

            return String(value ?? "")
                .replace(
                    /&/g,
                    "&amp;"
                )
                .replace(
                    /</g,
                    "&lt;"
                )
                .replace(
                    />/g,
                    "&gt;"
                )
                .replace(
                    /"/g,
                    "&quot;"
                )
                .replace(
                    /'/g,
                    "&#039;"
                );

        }



        /* =========================================================
           CLOSE MODAL
        ========================================================= */

        const paymentModal =
            document.getElementById(
                "paymentModal"
            );

        const paymentModalClose =
            document.getElementById(
                "paymentModalClose"
            );


        if (paymentModalClose) {

            paymentModalClose.addEventListener(
                "click",
                function() {

                    paymentModal.style.display =
                        "none";

                }
            );

        }


        if (paymentModal) {

            paymentModal.addEventListener(
                "click",
                function(event) {

                    if (
                        event.target ===
                        paymentModal
                    ) {

                        paymentModal.style.display =
                            "none";

                    }

                }
            );

        }


        document.addEventListener(
            "keydown",
            function(event) {

                if (
                    event.key === "Escape" &&
                    paymentModal
                ) {

                    paymentModal.style.display =
                        "none";

                }

            }
        );
    </script>


</body>

</html>


<?php

$conn->close();

?>