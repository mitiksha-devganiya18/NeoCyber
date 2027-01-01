<?php
session_start();

/* =========================================================
   NEOCYBER - ADMIN BOOKING MANAGEMENT
   SINGLE PHP FILE
   INSERT + VIEW + UPDATE + DELETE + SEARCH
   ========================================================= */


/* =========================================================
   DATABASE CONNECTION
========================================================= */

$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "login_system";

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
/* =========================================================
   AUTO COMPLETE EXPIRED BOOKINGS
   ---------------------------------------------------------
   Confirmed bookings automatically become Completed when
   their scheduled duration has finished.
========================================================= */

$autoCompleteSql = "
    UPDATE cyber_bookings
    SET booking_status = 'Completed'
    WHERE booking_status = 'Confirmed'
      AND TIMESTAMP(booking_date, start_time)
          + INTERVAL duration_hours HOUR <= NOW()
";

$conn->query($autoCompleteSql);

/* =========================================================
   HELPER
========================================================= */

function clean(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* =========================================================
   MESSAGE VARIABLES
========================================================= */

$success = "";
$error = "";


/* =========================================================
   INSERT / UPDATE / DELETE / STATUS
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";


    /* =====================================================
       INSERT
    ===================================================== */

    if ($action === "insert") {

        $booking_number = trim($_POST["booking_number"] ?? "");

        $user_id = trim($_POST["user_id"] ?? "");

        if ($user_id === "") {
            $user_id = null;
        } else {
            $user_id = (int)$user_id;
        }

        $username = trim($_POST["username"] ?? "");
        $full_name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $computer_name = trim($_POST["computer_name"] ?? "");

        $booking_date = trim($_POST["booking_date"] ?? "");
        $start_time = trim($_POST["start_time"] ?? "");

        $duration_hours = (int)($_POST["duration_hours"] ?? 1);
        $rate_per_hour = (float)($_POST["rate_per_hour"] ?? 70);

        /* =====================================================
   CALCULATE BOOKING STATUS AUTOMATICALLY
===================================================== */

        $booking_status = "Confirmed";

        $bookingStartTimestamp = strtotime(
            $booking_date . " " . $start_time
        );

        if ($bookingStartTimestamp !== false) {

            $bookingEndTimestamp =
                $bookingStartTimestamp +
                ($duration_hours * 60 * 60);

            if ($bookingEndTimestamp <= time()) {
                $booking_status = "Completed";
            }
        }

        /* =====================================================
   BOOKING STATUS IS AUTOMATIC
   Admin cannot choose booking status.
===================================================== */

        $payment_status = trim($_POST["payment_status"] ?? "Unpaid");


        /* Generate booking number if empty */

        if ($booking_number === "") {

            $booking_number =
                "NC-" .
                date("Ymd") .
                "-" .
                strtoupper(substr(uniqid(), -5));
        }


        /* Calculate total */

        $total_amount = $duration_hours * $rate_per_hour;


        /* Validation */

        if ($full_name === "") {

            $error = "Full name is required.";
        } elseif ($email === "") {

            $error = "Email is required.";
        } elseif ($phone === "") {

            $error = "Phone number is required.";
        } elseif ($computer_name === "") {

            $error = "Computer name is required.";
        } elseif ($booking_date === "") {

            $error = "Booking date is required.";
        } elseif ($start_time === "") {

            $error = "Start time is required.";
        } elseif ($duration_hours < 1 || $duration_hours > 6) {

            $error = "Duration must be between 1 and 6 hours.";
        } elseif ($rate_per_hour <= 0) {

            $error = "Rate must be greater than 0.";
        } elseif (!in_array(
            $payment_status,
            ["Pending", "Paid", "Unpaid"],
            true
        )) {

            $error = "Invalid payment status.";
        } else {

            $sql = "INSERT INTO cyber_bookings
                    (
                        booking_number,
                        user_id,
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
                        payment_status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if (!$stmt) {

                $error = "Prepare failed: " . $conn->error;
            } else {

                $stmt->bind_param(
                    "sissssssidddss",
                    $booking_number,
                    $user_id,
                    $username,
                    $full_name,
                    $email,
                    $phone,
                    $computer_name,
                    $booking_date,
                    $start_time,
                    $duration_hours,
                    $rate_per_hour,
                    $total_amount,
                    $booking_status,
                    $payment_status
                );


                if ($stmt->execute()) {

                    $success = "Booking created successfully.";
                } else {

                    $error = "Unable to create booking: " . $stmt->error;
                }

                $stmt->close();
            }
        }
    }

    /* =====================================================
   UPDATE
   SECURITY:
   Edit Booking can ONLY update payment_status.
   No other booking information is accepted or modified.
===================================================== */ elseif ($action === "update") {

        /* Only accept these two values from the edit form */
        $booking_id = (int)($_POST["booking_id"] ?? 0);
        $payment_status = trim($_POST["payment_status"] ?? "");

        /* =====================================================
       VALIDATION
    ===================================================== */

        if ($booking_id <= 0) {

            $error = "Invalid booking ID.";
        } elseif (!in_array(
            $payment_status,
            ["Pending", "Paid", "Unpaid"],
            true
        )) {

            $error = "Invalid payment status.";
        } else {

            /* =================================================
           SECURITY CHECK

           IMPORTANT:
           We DO NOT read or update:
           - booking_number
           - user_id
           - username
           - full_name
           - email
           - phone
           - computer_name
           - booking_date
           - start_time
           - duration_hours
           - rate_per_hour
           - total_amount
           - booking_status
        ================================================= */

            $sql = "UPDATE cyber_bookings
                SET payment_status = ?
                WHERE booking_id = ?";

            $stmt = $conn->prepare($sql);

            if (!$stmt) {

                $error = "Unable to prepare payment update: " . $conn->error;
            } else {

                $stmt->bind_param(
                    "si",
                    $payment_status,
                    $booking_id
                );

                if ($stmt->execute()) {

                    /* =========================================
                   SYNCHRONIZE PAYMENTS TABLE
                ========================================= */

                    $paymentUpdate = $conn->prepare(
                        "UPDATE payments
                     SET payment_status = ?
                     WHERE booking_id = ?"
                    );

                    if ($paymentUpdate) {

                        $paymentUpdate->bind_param(
                            "si",
                            $payment_status,
                            $booking_id
                        );

                        $paymentUpdate->execute();

                        $paymentUpdate->close();
                    }

                    $success = "Payment status updated successfully.";
                } else {

                    $error =
                        "Unable to update payment status: "
                        . $stmt->error;
                }

                $stmt->close();
            }
        }
    }

    /* =====================================================
       DELETE
    ===================================================== */ elseif ($action === "delete") {

        $booking_id = (int)($_POST["booking_id"] ?? 0);

        if ($booking_id <= 0) {

            $error = "Invalid booking ID.";
        } else {

            $stmt = $conn->prepare(
                "DELETE FROM cyber_bookings WHERE booking_id = ?"
            );

            if (!$stmt) {

                $error = "Prepare failed: " . $conn->error;
            } else {

                $stmt->bind_param("i", $booking_id);

                if ($stmt->execute()) {

                    $success = "Booking deleted successfully.";
                } else {

                    $error = "Unable to delete booking: " . $stmt->error;
                }

                $stmt->close();
            }
        }
    }
}

/* =========================================================
   SEARCH
========================================================= */

$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $searchValue = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT *
         FROM cyber_bookings
         WHERE
            booking_number LIKE ?
            OR username LIKE ?
            OR full_name LIKE ?
            OR email LIKE ?
            OR phone LIKE ?
            OR computer_name LIKE ?
            OR booking_date LIKE ?
            OR booking_status LIKE ?
            OR payment_status LIKE ?
         ORDER BY booking_id DESC"
    );

    $stmt->bind_param(
        "sssssssss",
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue,
        $searchValue
    );

    $stmt->execute();

    $result = $stmt->get_result();
} else {

    $result = $conn->query(
        "SELECT *
         FROM cyber_bookings
         ORDER BY booking_id DESC"
    );
}


$bookings = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}


/* =========================================================
   STATISTICS
========================================================= */

$totalBookings = count($bookings);

$confirmedBookings = 0;
$pendingBookings = 0;
$completedBookings = 0;
$paidBookings = 0;
$revenue = 0;

foreach ($bookings as $booking) {

    if ($booking["booking_status"] === "Confirmed") {
        $confirmedBookings++;
    }

    if ($booking["booking_status"] === "Pending") {
        $pendingBookings++;
    }

    if ($booking["booking_status"] === "Completed") {
        $completedBookings++;
    }

    if ($booking["payment_status"] === "Paid") {
        $paidBookings++;
        $revenue += (float)$booking["total_amount"];
    }
}


/* =========================================================
   DEFAULT FORM
========================================================= */

$today = date("Y-m-d");

$conn->close();

?>

<?php include 'admin_sidebar.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Manage Bookings | NeoCyber Admin</title>

    <link rel="stylesheet"
        href="admin_bookings.css">

</head>


<body>


    <div class="admin-booking-page">
        <!-- =====================================================
         MAIN
    ====================================================== -->

        <main class="admin-main">


            <!-- HEADER -->

            <header class="admin-header">

                <div>

                    <p class="page-small-title">
                        MANAGEMENT
                    </p>

                    <h1>
                        Computer Bookings
                    </h1>

                    <p class="page-description">
                        Create, view, update and delete NeoCyber bookings.
                    </p>

                </div>


                <div class="header-actions">

                    <a href="admin_bookings.php"
                        class="refresh-btn">

                        ↻ Refresh

                    </a>

                </div>

            </header>



            <!-- =================================================
             ALERTS
        ================================================== -->

            <?php if ($success !== ""): ?>

                <div class="alert success-alert">

                    ✓ <?= clean($success) ?>

                </div>

            <?php endif; ?>


            <?php if ($error !== ""): ?>

                <div class="alert error-alert">

                    ⚠ <?= clean($error) ?>

                </div>

            <?php endif; ?>



            <!-- =================================================
             STATISTICS
        ================================================== -->

            <section class="stats-grid">


                <div class="stat-card">

                    <div class="stat-icon">
                        ▤
                    </div>

                    <div>

                        <span>
                            Total Bookings
                        </span>

                        <strong>
                            <?= $totalBookings ?>
                        </strong>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">
                        ✓
                    </div>

                    <div>

                        <span>
                            Confirmed
                        </span>

                        <strong>
                            <?= $confirmedBookings ?>
                        </strong>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">
                        ◷
                    </div>

                    <div>

                        <span>
                            Pending
                        </span>

                        <strong>
                            <?= $pendingBookings ?>
                        </strong>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">
                        ₹
                    </div>

                    <div>

                        <span>
                            Paid Revenue
                        </span>

                        <strong>

                            ₹<?= number_format(
                                    $revenue,
                                    0,
                                    ".",
                                    ","
                                ) ?>

                        </strong>

                    </div>

                </div>


            </section>



            <!-- =================================================
             BOOKING TABLE
        ================================================== -->

            <section class="booking-card">


                <div class="booking-card-header">

                    <div>

                        <h2>
                            Booking History
                        </h2>

                        <p>

                            <?= count($bookings) ?>

                            booking<?= count($bookings) !== 1 ? "s" : "" ?>

                            found

                        </p>

                    </div>


                    <form method="GET"
                        class="search-box">

                        <span>
                            ⌕
                        </span>

                        <input
                            type="text"
                            name="search"
                            placeholder="Search bookings..."
                            value="<?= clean($search) ?>">

                        <?php if ($search !== ""): ?>

                            <a href="admin_bookings.php"
                                class="clear-search">

                                ×

                            </a>

                        <?php endif; ?>

                    </form>

                </div>



                <!-- TABLE -->

                <div class="table-wrapper">


                    <?php if (count($bookings) === 0): ?>


                        <div class="empty-bookings">

                            <div class="empty-icon">
                                ▤
                            </div>

                            <h3>
                                No bookings found
                            </h3>

                            <p>
                                Add a new booking to get started.
                            </p>

                            <button
                                type="button"
                                onclick="openAddModal()"
                                class="add-booking-btn">

                                + Add Booking

                            </button>

                        </div>


                    <?php else: ?>


                        <table>

                            <thead>

                                <tr>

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
                                        Date
                                    </th>

                                    <th>
                                        Time
                                    </th>

                                    <th>
                                        Duration
                                    </th>

                                    <th>
                                        Amount
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Payment
                                    </th>

                                    <th>
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                                <?php foreach ($bookings as $booking): ?>


                                    <tr>


                                        <!-- BOOKING -->

                                        <td>

                                            <div class="booking-number">

                                                <?= clean(
                                                    $booking["booking_number"]
                                                        ?: "#" . $booking["booking_id"]
                                                ) ?>

                                            </div>

                                            <small>

                                                ID:
                                                <?= (int)$booking["booking_id"] ?>

                                            </small>

                                        </td>



                                        <!-- CUSTOMER -->

                                        <td>

                                            <div class="customer-name">

                                                <?= clean(
                                                    $booking["full_name"]
                                                ) ?>

                                            </div>

                                            <small>

                                                <?= clean(
                                                    $booking["username"]
                                                        ?: $booking["email"]
                                                ) ?>

                                            </small>

                                        </td>



                                        <!-- COMPUTER -->

                                        <td>

                                            <span class="pc-badge">

                                                <?= clean(
                                                    $booking["computer_name"]
                                                ) ?>

                                            </span>

                                        </td>



                                        <!-- DATE -->

                                        <td>

                                            <?php

                                            echo date(
                                                "d M Y",
                                                strtotime(
                                                    $booking["booking_date"]
                                                )
                                            );

                                            ?>

                                        </td>



                                        <!-- TIME -->

                                        <td>

                                            <?php

                                            echo date(
                                                "h:i A",
                                                strtotime(
                                                    $booking["start_time"]
                                                )
                                            );

                                            ?>

                                        </td>



                                        <!-- DURATION -->

                                        <td>

                                            <?= (int)$booking["duration_hours"] ?>

                                            hr

                                        </td>



                                        <!-- AMOUNT -->

                                        <td>

                                            <strong>

                                                ₹<?= number_format(
                                                        (float)$booking["total_amount"],
                                                        0,
                                                        ".",
                                                        ","
                                                    ) ?>

                                            </strong>

                                        </td>

                                        <!-- STATUS -->

                                        <td>

                                            <span
                                                class="status-select status-<?= strtolower(clean($booking["booking_status"])) ?>">

                                                <?= clean($booking["booking_status"]) ?>

                                            </span>

                                        </td>
                                        <!-- PAYMENT -->

                                        <td>

                                            <span
                                                class="payment-badge payment-<?= strtolower(clean($booking["payment_status"])) ?>">

                                                <?= clean(
                                                    $booking["payment_status"]
                                                ) ?>

                                            </span>

                                        </td>



                                        <!-- ACTIONS -->

                                        <td>

                                            <div class="action-buttons">


                                                <!-- VIEW -->

                                                <button
                                                    type="button"
                                                    class="view-btn"
                                                    title="View"
                                                    onclick='viewBooking(<?= json_encode($booking) ?>)'>

                                                    👁

                                                </button>



                                                <!-- EDIT -->

                                                <button
                                                    type="button"
                                                    class="edit-btn"
                                                    title="Edit"
                                                    onclick='editBooking(<?= json_encode($booking) ?>)'>

                                                    ✎

                                                </button>



                                                <!-- DELETE -->

                                                <form
                                                    method="POST"
                                                    style="display:inline"
                                                    onsubmit="return confirmDelete();">

                                                    <input
                                                        type="hidden"
                                                        name="action"
                                                        value="delete">

                                                    <input
                                                        type="hidden"
                                                        name="booking_id"
                                                        value="<?= (int)$booking["booking_id"] ?>">

                                                    <button
                                                        type="submit"
                                                        class="delete-btn"
                                                        title="Delete">

                                                        🗑

                                                    </button>

                                                </form>


                                            </div>

                                        </td>


                                    </tr>


                                <?php endforeach; ?>


                            </tbody>

                        </table>


                    <?php endif; ?>


                </div>

            </section>


        </main>



        <!-- =====================================================
         ADD / EDIT MODAL
    ====================================================== -->

        <div
            id="bookingModal"
            class="modal-overlay"
            onclick="closeModalOutside(event)">

            <div
                class="booking-modal"
                onclick="event.stopPropagation()">


                <div class="modal-header">

                    <div>

                        <p id="modalSmallTitle">
                            NEW BOOKING
                        </p>

                        <h2 id="modalTitle">
                            Add Booking
                        </h2>

                    </div>


                    <button
                        type="button"
                        class="close-modal"
                        onclick="closeBookingModal()">

                        ×

                    </button>

                </div>



                <form
                    method="POST"
                    id="bookingForm">

                    <input
                        type="hidden"
                        name="action"
                        id="formAction"
                        value="insert">

                    <input
                        type="hidden"
                        name="booking_id"
                        id="booking_id"
                        value="">


                    <div class="form-grid">


                        <!-- BOOKING NUMBER -->

                        <div class="form-group">

                            <label>
                                Booking Number
                            </label>

                            <input
                                type="text"
                                name="booking_number"
                                id="booking_number"
                                placeholder="Auto generated if empty">

                        </div>



                        <!-- USER ID -->

                        <div class="form-group">

                            <label>
                                User ID
                            </label>

                            <input
                                type="number"
                                name="user_id"
                                id="user_id"
                                placeholder="User ID">

                        </div>



                        <!-- USERNAME -->

                        <div class="form-group">

                            <label>
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                id="username"
                                placeholder="Username">

                        </div>



                        <!-- FULL NAME -->

                        <div class="form-group">

                            <label>
                                Full Name *
                            </label>

                            <input
                                type="text"
                                name="full_name"
                                id="full_name"
                                placeholder="Customer full name"
                                required>

                        </div>



                        <!-- EMAIL -->

                        <div class="form-group">

                            <label>
                                Email *
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="customer@email.com"
                                required>

                        </div>



                        <!-- PHONE -->

                        <div class="form-group">

                            <label>
                                Phone *
                            </label>

                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                placeholder="Phone number"
                                required>

                        </div>



                        <!-- COMPUTER -->

                        <div class="form-group">

                            <label>
                                Computer *
                            </label>

                            <select
                                name="computer_name"
                                id="computer_name"
                                required>

                                <?php

                                for ($i = 1; $i <= 20; $i++):

                                    $pc = "PC-" . str_pad(
                                        $i,
                                        2,
                                        "0",
                                        STR_PAD_LEFT
                                    );

                                ?>

                                    <option value="<?= $pc ?>">

                                        <?= $pc ?>

                                    </option>

                                <?php endfor; ?>

                            </select>

                        </div>



                        <!-- DATE -->

                        <div class="form-group">

                            <label>
                                Booking Date *
                            </label>

                            <input
                                type="date"
                                name="booking_date"
                                id="booking_date"
                                value="<?= $today ?>"
                                required>

                        </div>



                        <!-- START TIME -->

                        <div class="form-group">

                            <label>
                                Start Time *
                            </label>

                            <input
                                type="time"
                                name="start_time"
                                id="start_time"
                                min="08:00"
                                max="21:00"
                                value="08:00"
                                required>

                        </div>



                        <!-- DURATION -->

                        <div class="form-group">

                            <label>
                                Duration *
                            </label>

                            <select
                                name="duration_hours"
                                id="duration_hours"
                                onchange="calculateTotal()">

                                <?php for ($i = 1; $i <= 6; $i++): ?>

                                    <option value="<?= $i ?>">

                                        <?= $i ?>

                                        Hour<?= $i > 1 ? "s" : "" ?>

                                    </option>

                                <?php endfor; ?>

                            </select>

                        </div>



                        <!-- RATE -->

                        <div class="form-group">

                            <label>
                                Rate / Hour *
                            </label>

                            <input
                                type="number"
                                name="rate_per_hour"
                                id="rate_per_hour"
                                value="70"
                                min="1"
                                step="0.01"
                                onchange="calculateTotal()"
                                oninput="calculateTotal()"
                                required>

                        </div>



                        <!-- TOTAL -->

                        <div class="form-group">

                            <label>
                                Total Amount
                            </label>

                            <input
                                type="number"
                                name="total_amount"
                                id="total_amount"
                                value="70"
                                readonly>

                        </div>


                        <!-- BOOKING STATUS -->

                        <div class="form-group">

                            <label>
                                Booking Status
                            </label>

                            <input
                                type="text"
                                id="booking_status_display"
                                value="Confirmed"
                                readonly>

                        </div>
                        <!-- PAYMENT STATUS -->

                        <div class="form-group">

                            <label>
                                Payment Status
                            </label>

                            <select
                                name="payment_status"
                                id="payment_status">

                                <option value="Pending">
                                    Pending
                                </option>

                                <option value="Paid">
                                    Paid
                                </option>

                                <option
                                    value="Unpaid"
                                    selected>
                                    Unpaid
                                </option>

                            </select>

                        </div>


                    </div>



                    <!-- TOTAL SUMMARY -->

                    <div class="modal-total">

                        <span>
                            Total Booking Amount
                        </span>

                        <strong id="modalTotal">
                            ₹70
                        </strong>

                    </div>



                    <!-- BUTTONS -->

                    <div class="modal-actions">

                        <button
                            type="button"
                            class="cancel-btn"
                            onclick="closeBookingModal()">

                            Cancel

                        </button>


                        <button
                            type="submit"
                            class="save-btn"
                            id="saveButton">

                            Create Booking

                        </button>

                    </div>


                </form>

            </div>

        </div>



        <!-- =====================================================
         VIEW MODAL
    ====================================================== -->

        <div
            id="viewModal"
            class="modal-overlay"
            onclick="closeViewOutside(event)">

            <div
                class="view-modal"
                onclick="event.stopPropagation()">


                <div class="modal-header">

                    <div>

                        <p>
                            BOOKING DETAILS
                        </p>

                        <h2 id="viewBookingNumber">
                            Booking Details
                        </h2>

                    </div>


                    <button
                        type="button"
                        class="close-modal"
                        onclick="closeViewModal()">

                        ×

                    </button>

                </div>



                <div class="view-grid">


                    <div class="detail-item">

                        <span>
                            Booking ID
                        </span>

                        <strong id="viewBookingId">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Booking Number
                        </span>

                        <strong id="viewNumber">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            User ID
                        </span>

                        <strong id="viewUserId">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Username
                        </span>

                        <strong id="viewUsername">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Full Name
                        </span>

                        <strong id="viewFullName">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Email
                        </span>

                        <strong id="viewEmail">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Phone
                        </span>

                        <strong id="viewPhone">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Computer
                        </span>

                        <strong id="viewComputer">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Booking Date
                        </span>

                        <strong id="viewDate">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Start Time
                        </span>

                        <strong id="viewTime">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Duration
                        </span>

                        <strong id="viewDuration">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Rate / Hour
                        </span>

                        <strong id="viewRate">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Total Amount
                        </span>

                        <strong id="viewTotal">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Booking Status
                        </span>

                        <strong id="viewStatus">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Payment Status
                        </span>

                        <strong id="viewPayment">
                            -
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span>
                            Created At
                        </span>

                        <strong id="viewCreated">
                            -
                        </strong>

                    </div>


                </div>



                <div class="view-modal-actions">

                    <button
                        type="button"
                        class="cancel-btn"
                        onclick="closeViewModal()">

                        Close

                    </button>


                    <button
                        type="button"
                        class="save-btn"
                        onclick="editFromView()">

                        Edit Booking

                    </button>

                </div>


            </div>

        </div>


    </div>



    <!-- =========================================================
     JAVASCRIPT
     Everything remains inside this PHP file
========================================================= -->

    <script>
        let selectedBooking = null;


        /* =========================================================
           OPEN ADD
        ========================================================= */

        function openAddModal() {

            document.getElementById("bookingModal").style.display = "flex";

            document.getElementById("formAction").value = "insert";

            document.getElementById("booking_id").value = "";

            document.getElementById("modalSmallTitle").innerText =
                "NEW BOOKING";

            document.getElementById("modalTitle").innerText =
                "Add Booking";

            document.getElementById("saveButton").innerText =
                "Create Booking";


            document.getElementById("bookingForm").reset();

            /* =====================================================
               UNLOCK ALL FIELDS FOR NEW BOOKING
            ===================================================== */

            document.getElementById("booking_number").readOnly = false;

            document.getElementById("user_id").readOnly = false;

            document.getElementById("username").readOnly = false;

            document.getElementById("full_name").readOnly = false;

            document.getElementById("email").readOnly = false;

            document.getElementById("phone").readOnly = false;

            document.getElementById("booking_date").readOnly = false;

            document.getElementById("start_time").readOnly = false;

            document.getElementById("rate_per_hour").readOnly = false;

            document.getElementById("total_amount").readOnly = true;


            /* Re-enable select fields */

            document.getElementById("computer_name").disabled = false;

            document.getElementById("duration_hours").disabled = false;

            document.getElementById("payment_status").disabled = false;


            document.getElementById("booking_date").value =
                "<?= $today ?>";

            document.getElementById("start_time").value =
                "08:00";

            document.getElementById("duration_hours").value =
                "1";

            document.getElementById("rate_per_hour").value =
                "70";

            document.getElementById("total_amount").value =
                "70";

            document.getElementById("computer_name").value =
                "PC-01";

            document.getElementById("booking_status_display").value =
                "Confirmed";

            document.getElementById("payment_status").value =
                "Unpaid";

            document.getElementById("modalTotal").innerText =
                "₹70";
        }


        /* =========================================================
           OPEN EDIT
        ========================================================= */

        function editBooking(booking) {

            selectedBooking = booking;

            document.getElementById("bookingModal").style.display =
                "flex";

            document.getElementById("formAction").value =
                "update";

            document.getElementById("booking_id").value =
                booking.booking_id || "";

            document.getElementById("modalSmallTitle").innerText =
                "UPDATE BOOKING";

            document.getElementById("modalTitle").innerText =
                "Edit Booking";

            document.getElementById("saveButton").innerText =
                "Update Booking";


            document.getElementById("booking_number").value =
                booking.booking_number || "";

            document.getElementById("user_id").value =
                booking.user_id || "";

            document.getElementById("username").value =
                booking.username || "";

            document.getElementById("full_name").value =
                booking.full_name || "";

            document.getElementById("email").value =
                booking.email || "";

            document.getElementById("phone").value =
                booking.phone || "";

            document.getElementById("computer_name").value =
                booking.computer_name || "PC-01";


            if (booking.booking_date) {

                document.getElementById("booking_date").value =
                    String(booking.booking_date).substring(0, 10);

            }


            if (booking.start_time) {

                document.getElementById("start_time").value =
                    String(booking.start_time).substring(0, 5);

            }


            document.getElementById("duration_hours").value =
                booking.duration_hours || 1;

            document.getElementById("rate_per_hour").value =
                booking.rate_per_hour || 70;

            document.getElementById("total_amount").value =
                booking.total_amount ||
                (
                    Number(booking.duration_hours || 1) *
                    Number(booking.rate_per_hour || 70)
                );

            document.getElementById("booking_status_display").value =
                booking.booking_status || "Confirmed";

            document.getElementById("payment_status").value =
                booking.payment_status || "Unpaid";


            calculateTotal();
            /* =====================================================
   EDIT MODE
   Only Payment Status is editable.
===================================================== */

            document.getElementById("booking_number").readOnly = true;
            document.getElementById("user_id").readOnly = true;
            document.getElementById("username").readOnly = true;
            document.getElementById("full_name").readOnly = true;
            document.getElementById("email").readOnly = true;
            document.getElementById("phone").readOnly = true;
            document.getElementById("booking_date").readOnly = true;
            document.getElementById("start_time").readOnly = true;
            document.getElementById("rate_per_hour").readOnly = true;
            document.getElementById("total_amount").readOnly = true;

            document.getElementById("computer_name").disabled = true;
            document.getElementById("duration_hours").disabled = true;
        }


        /* =========================================================
           CALCULATE TOTAL
        ========================================================= */

        function calculateTotal() {

            const duration =
                Number(
                    document.getElementById("duration_hours").value
                ) || 0;

            const rate =
                Number(
                    document.getElementById("rate_per_hour").value
                ) || 0;


            const total = duration * rate;


            document.getElementById("total_amount").value =
                total.toFixed(2);

            document.getElementById("modalTotal").innerText =
                "₹" +
                total.toLocaleString(
                    "en-IN", {
                        maximumFractionDigits: 2
                    }
                );
        }


        /* =========================================================
           VIEW BOOKING
        ========================================================= */

        function viewBooking(booking) {

            selectedBooking = booking;


            document.getElementById("viewBookingNumber").innerText =
                booking.booking_number ||
                "#" + booking.booking_id;


            document.getElementById("viewBookingId").innerText =
                booking.booking_id || "-";

            document.getElementById("viewNumber").innerText =
                booking.booking_number || "-";
                
            document.getElementById("viewUserId").innerText =
                (booking.user_id !== null &&
                    booking.user_id !== undefined &&
                    booking.user_id !== "") ?
                booking.user_id :
                "-";

            document.getElementById("viewUsername").innerText =
                booking.username || "-";

            document.getElementById("viewFullName").innerText =
                booking.full_name || "-";

            document.getElementById("viewEmail").innerText =
                booking.email || "-";

            document.getElementById("viewPhone").innerText =
                booking.phone || "-";

            document.getElementById("viewComputer").innerText =
                booking.computer_name || "-";


            document.getElementById("viewDate").innerText =
                formatDate(booking.booking_date);


            document.getElementById("viewTime").innerText =
                formatTime(booking.start_time);


            document.getElementById("viewDuration").innerText =
                (booking.duration_hours || "-") +
                " hour(s)";


            document.getElementById("viewRate").innerText =
                "₹" +
                Number(
                    booking.rate_per_hour || 0
                ).toLocaleString("en-IN");


            document.getElementById("viewTotal").innerText =
                "₹" +
                Number(
                    booking.total_amount || 0
                ).toLocaleString("en-IN");


            document.getElementById("viewStatus").innerText =
                booking.booking_status || "-";


            document.getElementById("viewPayment").innerText =
                booking.payment_status || "-";


            if (booking.created_at) {

                document.getElementById("viewCreated").innerText =
                    new Date(
                        booking.created_at
                    ).toLocaleString("en-IN");

            } else {

                document.getElementById("viewCreated").innerText =
                    "-";

            }


            document.getElementById("viewModal").style.display =
                "flex";
        }


        /* =========================================================
           EDIT FROM VIEW
        ========================================================= */

        function editFromView() {

            if (!selectedBooking) {
                return;
            }

            closeViewModal();

            editBooking(selectedBooking);
        }


        /* =========================================================
           FORMAT DATE
        ========================================================= */

        function formatDate(date) {

            if (!date) {
                return "-";
            }

            const d = new Date(date);

            if (isNaN(d.getTime())) {
                return date;
            }

            return d.toLocaleDateString(
                "en-IN", {
                    day: "2-digit",
                    month: "short",
                    year: "numeric"
                }
            );
        }


        /* =========================================================
           FORMAT TIME
        ========================================================= */

        function formatTime(time) {

            if (!time) {
                return "-";
            }

            const parts =
                String(time)
                .substring(0, 5)
                .split(":");


            const hours =
                Number(parts[0]);

            const minutes =
                parts[1];


            const suffix =
                hours >= 12 ? "PM" : "AM";


            const hour12 =
                hours % 12 || 12;


            return hour12 +
                ":" +
                minutes +
                " " +
                suffix;
        }


        /* =========================================================
           CLOSE ADD / EDIT MODAL
        ========================================================= */

        function closeBookingModal() {

            document.getElementById("bookingModal").style.display =
                "none";
        }


        /* =========================================================
           CLOSE VIEW
        ========================================================= */

        function closeViewModal() {

            document.getElementById("viewModal").style.display =
                "none";
        }


        /* =========================================================
           CLICK OUTSIDE
        ========================================================= */

        function closeModalOutside(event) {

            if (
                event.target ===
                document.getElementById("bookingModal")
            ) {

                closeBookingModal();

            }
        }


        function closeViewOutside(event) {

            if (
                event.target ===
                document.getElementById("viewModal")
            ) {

                closeViewModal();

            }
        }


        /* =========================================================
           ESC KEY
        ========================================================= */

        document.addEventListener(
            "keydown",
            function(event) {

                if (event.key === "Escape") {

                    closeBookingModal();

                    closeViewModal();

                }

            }
        );


        /* =========================================================
           DELETE CONFIRMATION
        ========================================================= */

        function confirmDelete() {

            return confirm(
                "Are you sure you want to delete this booking?"
            );

        }


        /* =========================================================
           AUTO HIDE ALERT
        ========================================================= */

        setTimeout(
            function() {

                const alerts =
                    document.querySelectorAll(".alert");

                alerts.forEach(
                    function(alert) {

                        alert.style.opacity = "0";

                        setTimeout(
                            function() {

                                alert.remove();

                            },
                            400
                        );

                    }
                );

            },
            4000
        );
    </script>


</body>

</html>