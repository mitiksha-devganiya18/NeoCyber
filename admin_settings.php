<?php

/* =========================================================
   NEOCYBER - ADMIN SETTINGS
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
   HELPER FUNCTIONS
   ========================================================= */

function getSetting($conn, $key, $default = "")
{
    $stmt = $conn->prepare(
        "SELECT setting_value
         FROM admin_settings
         WHERE setting_key = ?
         LIMIT 1"
    );

    if (!$stmt) {
        return $default;
    }

    $stmt->bind_param("s", $key);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $stmt->close();
        return $row['setting_value'];
    }

    $stmt->close();

    return $default;
}


function saveSetting($conn, $key, $value)
{
    $stmt = $conn->prepare(
        "INSERT INTO admin_settings
            (setting_key, setting_value)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE
            setting_value = VALUES(setting_value)"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("ss", $key, $value);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}


/* =========================================================
   MESSAGE VARIABLES
   ========================================================= */

$success_message = "";
$error_message = "";


/* =========================================================
   SAVE SETTINGS
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? "";


    /* =====================================================
       GENERAL SETTINGS
       ===================================================== */

    if ($action === "save_general") {

        $cafe_name = trim($_POST['cafe_name'] ?? "");
        $cafe_email = trim($_POST['cafe_email'] ?? "");
        $cafe_phone = trim($_POST['cafe_phone'] ?? "");
        $cafe_address = trim($_POST['cafe_address'] ?? "");

        if ($cafe_name === "") {

            $error_message = "Cyber cafe name cannot be empty.";

        } elseif (
            $cafe_email !== "" &&
            !filter_var($cafe_email, FILTER_VALIDATE_EMAIL)
        ) {

            $error_message = "Please enter a valid email address.";

        } else {

            saveSetting($conn, "cafe_name", $cafe_name);
            saveSetting($conn, "cafe_email", $cafe_email);
            saveSetting($conn, "cafe_phone", $cafe_phone);
            saveSetting($conn, "cafe_address", $cafe_address);

            $success_message = "General settings saved successfully.";
        }
    }


    /* =====================================================
       BOOKING SETTINGS
       ===================================================== */

    elseif ($action === "save_booking") {

        $default_rate = trim($_POST['default_rate'] ?? "");
        $max_booking_hours = trim($_POST['max_booking_hours'] ?? "");

        $auto_complete =
            isset($_POST['auto_complete_bookings'])
                ? "1"
                : "0";


        if (
            !is_numeric($default_rate) ||
            (float)$default_rate < 0
        ) {

            $error_message = "Please enter a valid hourly rate.";

        } elseif (
            !is_numeric($max_booking_hours) ||
            (int)$max_booking_hours < 1 ||
            (int)$max_booking_hours > 24
        ) {

            $error_message =
                "Maximum booking duration must be between 1 and 24 hours.";

        } else {

            saveSetting(
                $conn,
                "default_rate",
                number_format((float)$default_rate, 2, '.', '')
            );

            saveSetting(
                $conn,
                "max_booking_hours",
                (string)(int)$max_booking_hours
            );

            saveSetting(
                $conn,
                "auto_complete_bookings",
                $auto_complete
            );

            $success_message = "Booking settings saved successfully.";
        }
    }


    /* =====================================================
       PAYMENT SETTINGS
       ===================================================== */

    elseif ($action === "save_payment") {

        saveSetting(
            $conn,
            "payment_upi",
            isset($_POST['payment_upi']) ? "1" : "0"
        );

        saveSetting(
            $conn,
            "payment_card",
            isset($_POST['payment_card']) ? "1" : "0"
        );

        saveSetting(
            $conn,
            "payment_netbanking",
            isset($_POST['payment_netbanking']) ? "1" : "0"
        );

        saveSetting(
            $conn,
            "payment_wallet",
            isset($_POST['payment_wallet']) ? "1" : "0"
        );

        saveSetting(
            $conn,
            "payment_pay_at_cafe",
            isset($_POST['payment_pay_at_cafe']) ? "1" : "0"
        );

        $success_message = "Payment settings saved successfully.";
    }


    /* =====================================================
       NOTIFICATION SETTINGS
       ===================================================== */

    elseif ($action === "save_notifications") {

        saveSetting(
            $conn,
            "notification_booking",
            isset($_POST['notification_booking']) ? "1" : "0"
        );

        saveSetting(
            $conn,
            "notification_payment",
            isset($_POST['notification_payment']) ? "1" : "0"
        );

        saveSetting(
            $conn,
            "notification_system",
            isset($_POST['notification_system']) ? "1" : "0"
        );

        $success_message =
            "Notification settings saved successfully.";
    }


    /* =====================================================
       SYSTEM SETTINGS
       ===================================================== */

    elseif ($action === "save_system") {

        $timezone = trim($_POST['timezone'] ?? "Asia/Kolkata");

        $allowed_timezones = [
            "Asia/Kolkata",
            "Asia/Dubai",
            "Asia/Singapore",
            "Europe/London",
            "America/New_York",
            "America/Los_Angeles",
            "UTC"
        ];

        if (!in_array($timezone, $allowed_timezones, true)) {

            $error_message = "Invalid timezone selected.";

        } else {

            saveSetting(
                $conn,
                "maintenance_mode",
                isset($_POST['maintenance_mode']) ? "1" : "0"
            );

            saveSetting(
                $conn,
                "timezone",
                $timezone
            );

            $success_message =
                "System settings saved successfully.";
        }
    }


    /* =====================================================
       CHANGE ADMIN PASSWORD
       ===================================================== */

    elseif ($action === "change_password") {

        /*
         * IMPORTANT:
         *
         * Your current admin password is hard-coded in
         * admin_login.php.
         *
         * We will connect admin_login.php to this database
         * password after this page is installed.
         *
         * Once connected, this section will verify the old
         * password and save the new password securely.
         */

        $current_password =
            $_POST['current_password'] ?? "";

        $new_password =
            $_POST['new_password'] ?? "";

        $confirm_password =
            $_POST['confirm_password'] ?? "";


        /*
         * Get currently stored password hash.
         */

        $stored_password =
            getSetting(
                $conn,
                "admin_password",
                ""
            );


        /*
         * First-time migration:
         *
         * If no database password exists yet, password
         * changing is temporarily disabled here.
         *
         * This prevents accidentally replacing the
         * hard-coded password before admin_login.php
         * has been connected to the database.
         */

        if ($stored_password === "") {

            $error_message =
                "Password management is not connected yet. "
                . "Please update admin_login.php to use the "
                . "admin settings database first.";

        } elseif ($current_password === "") {

            $error_message =
                "Please enter your current password.";

        } elseif (
            !password_verify(
                $current_password,
                $stored_password
            )
        ) {

            $error_message =
                "Current password is incorrect.";

        } elseif (strlen($new_password) < 6) {

            $error_message =
                "New password must contain at least 6 characters.";

        } elseif ($new_password !== $confirm_password) {

            $error_message =
                "New password and confirmation password do not match.";

        } else {

            $new_hash =
                password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

            saveSetting(
                $conn,
                "admin_password",
                $new_hash
            );

            $success_message =
                "Admin password changed successfully.";
        }
    }
}


/* =========================================================
   LOAD SETTINGS
   ========================================================= */

$cafe_name =
    getSetting($conn, "cafe_name", "NEOCYBER");

$cafe_email =
    getSetting($conn, "cafe_email", "admin@neocyber.com");

$cafe_phone =
    getSetting($conn, "cafe_phone", "");

$cafe_address =
    getSetting($conn, "cafe_address", "");


$default_rate =
    getSetting($conn, "default_rate", "70");

$max_booking_hours =
    getSetting($conn, "max_booking_hours", "12");

$auto_complete_bookings =
    getSetting($conn, "auto_complete_bookings", "1");


$payment_upi =
    getSetting($conn, "payment_upi", "1");

$payment_card =
    getSetting($conn, "payment_card", "1");

$payment_netbanking =
    getSetting($conn, "payment_netbanking", "1");

$payment_wallet =
    getSetting($conn, "payment_wallet", "1");

$payment_pay_at_cafe =
    getSetting($conn, "payment_pay_at_cafe", "1");


$notification_booking =
    getSetting($conn, "notification_booking", "1");

$notification_payment =
    getSetting($conn, "notification_payment", "1");

$notification_system =
    getSetting($conn, "notification_system", "1");


$maintenance_mode =
    getSetting($conn, "maintenance_mode", "0");

$timezone =
    getSetting($conn, "timezone", "Asia/Kolkata");


/* =========================================================
   DATE
   ========================================================= */

date_default_timezone_set($timezone);

$current_date =
    date("d M Y");


/* =========================================================
   CLOSE DATABASE
   ========================================================= */

$conn->close();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>NeoCyber | Admin Settings</title>
    <?php include 'admin_sidebar.php'; ?>

    <link
        rel="stylesheet"
        href="admin_settings.css"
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

<main class="setting-main-content">


    <!-- =================================================
         HEADER
    ================================================= -->

    <header class="setting-header">

        <div class="setting-header-left">

            <button
                class="setting-mobile-menu"
                onclick="toggleSettingSidebar()"
            >

                <i class="fa-solid fa-bars"></i>

            </button>


            <div>

                <span class="setting-header-small">
                    ADMIN CONTROL
                </span>

                <h1>Settings</h1>

            </div>

        </div>


        <div class="setting-header-right">

            <div class="setting-notification">

                <i class="fa-regular fa-bell"></i>

                <span class="setting-notification-count">
                    0
                </span>

            </div>


            <div class="setting-admin-profile">

                <div class="setting-profile-icon">

                    <i class="fa-solid fa-user-shield"></i>

                </div>

                <div class="setting-profile-info">

                    <strong>
                        <?php echo htmlspecialchars($admin_username); ?>
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

                <i class="fa-solid fa-chevron-down setting-profile-arrow"></i>

            </div>

        </div>

    </header>


    <!-- =================================================
         BODY
    ================================================= -->

    <section class="setting-body">


        <!-- =============================================
             PAGE INTRO
        ============================================= -->

        <div class="setting-intro">

            <div>

                <span class="setting-page-label">
                    SYSTEM CONFIGURATION
                </span>

                <h2>
                    Admin <span>Settings</span>
                </h2>

                <p>
                    Manage NeoCyber configuration, bookings,
                    payments and system preferences.
                </p>

            </div>


            <div class="setting-date-box">

                <i class="fa-regular fa-calendar"></i>

                <div>

                    <span>TODAY</span>

                    <strong>
                        <?php echo $current_date; ?>
                    </strong>

                </div>

            </div>

        </div>


        <!-- =============================================
             MESSAGES
        ============================================= -->

        <?php if ($success_message !== ""): ?>

            <div class="setting-alert setting-alert-success">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    <?php echo htmlspecialchars($success_message); ?>
                </span>

            </div>

        <?php endif; ?>


        <?php if ($error_message !== ""): ?>

            <div class="setting-alert setting-alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?php echo htmlspecialchars($error_message); ?>
                </span>

            </div>

        <?php endif; ?>


        <!-- =============================================
             SETTINGS GRID
        ============================================= -->

        <div class="setting-grid">


            <!-- =========================================
                 GENERAL INFORMATION
            ========================================= -->

            <form
                method="POST"
                class="setting-panel setting-panel-large"
            >

                <input
                    type="hidden"
                    name="action"
                    value="save_general"
                >


                <div class="setting-panel-header">

                    <div class="setting-panel-title">

                        <div class="setting-panel-icon blue">

                            <i class="fa-solid fa-building"></i>

                        </div>

                        <div>

                            <span>GENERAL</span>

                            <h3>Cyber Cafe Information</h3>

                        </div>

                    </div>

                </div>


                <div class="setting-form-grid">

                    <div class="setting-field">

                        <label>Cyber Cafe Name</label>

                        <div class="setting-input-box">

                            <i class="fa-solid fa-store"></i>

                            <input
                                type="text"
                                name="cafe_name"
                                value="<?php echo htmlspecialchars($cafe_name); ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="setting-field">

                        <label>Admin Email</label>

                        <div class="setting-input-box">

                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="email"
                                name="cafe_email"
                                value="<?php echo htmlspecialchars($cafe_email); ?>"
                            >

                        </div>

                    </div>


                    <div class="setting-field">

                        <label>Contact Number</label>

                        <div class="setting-input-box">

                            <i class="fa-solid fa-phone"></i>

                            <input
                                type="text"
                                name="cafe_phone"
                                value="<?php echo htmlspecialchars($cafe_phone); ?>"
                                maxlength="20"
                            >

                        </div>

                    </div>


                    <div class="setting-field setting-field-full">

                        <label>Address</label>

                        <div class="setting-input-box setting-textarea-box">

                            <i class="fa-solid fa-location-dot"></i>

                            <textarea
                                name="cafe_address"
                                rows="3"
                            ><?php echo htmlspecialchars($cafe_address); ?></textarea>

                        </div>

                    </div>

                </div>


                <div class="setting-panel-footer">

                    <button
                        type="submit"
                        class="setting-save-button"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save General Settings

                    </button>

                </div>

            </form>


            <!-- =========================================
                 BOOKING SETTINGS
            ========================================= -->

            <form
                method="POST"
                class="setting-panel"
            >

                <input
                    type="hidden"
                    name="action"
                    value="save_booking"
                >


                <div class="setting-panel-header">

                    <div class="setting-panel-title">

                        <div class="setting-panel-icon cyan">

                            <i class="fa-solid fa-calendar-check"></i>

                        </div>

                        <div>

                            <span>BOOKINGS</span>

                            <h3>Booking Settings</h3>

                        </div>

                    </div>

                </div>


                <div class="setting-field">

                    <label>Default Rate / Hour</label>

                    <div class="setting-input-box">

                        <span class="setting-input-prefix">₹</span>

                        <input
                            type="number"
                            name="default_rate"
                            value="<?php echo htmlspecialchars($default_rate); ?>"
                            min="0"
                            step="0.01"
                            required
                        >

                    </div>

                    <small>
                        Default price used for new bookings.
                    </small>

                </div>


                <div class="setting-field">

                    <label>Maximum Booking Duration</label>

                    <div class="setting-input-box">

                        <i class="fa-regular fa-clock"></i>

                        <input
                            type="number"
                            name="max_booking_hours"
                            value="<?php echo htmlspecialchars($max_booking_hours); ?>"
                            min="1"
                            max="24"
                            required
                        >

                        <span class="setting-input-suffix">
                            HOURS
                        </span>

                    </div>

                </div>


                <div class="setting-toggle-row">

                    <div>

                        <strong>
                            Automatic Completion
                        </strong>

                        <small>
                            Automatically mark completed bookings
                            after their duration ends.
                        </small>

                    </div>

                    <label class="setting-switch">

                        <input
                            type="checkbox"
                            name="auto_complete_bookings"
                            <?php echo $auto_complete_bookings === "1" ? "checked" : ""; ?>
                        >

                        <span></span>

                    </label>

                </div>


                <div class="setting-panel-footer">

                    <button
                        type="submit"
                        class="setting-save-button"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Booking Settings

                    </button>

                </div>

            </form>


            <!-- =========================================
                 PAYMENT SETTINGS
            ========================================= -->

            <form
                method="POST"
                class="setting-panel"
            >

                <input
                    type="hidden"
                    name="action"
                    value="save_payment"
                >


                <div class="setting-panel-header">

                    <div class="setting-panel-title">

                        <div class="setting-panel-icon green">

                            <i class="fa-solid fa-wallet"></i>

                        </div>

                        <div>

                            <span>PAYMENTS</span>

                            <h3>Payment Methods</h3>

                        </div>

                    </div>

                </div>


                <div class="setting-method-list">


                    <div class="setting-method-row">

                        <div class="setting-method-icon">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>

                        <div class="setting-method-info">

                            <strong>UPI</strong>

                            <small>
                                UPI payment option
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="payment_upi"
                                <?php echo $payment_upi === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                    <div class="setting-method-row">

                        <div class="setting-method-icon">
                            <i class="fa-regular fa-credit-card"></i>
                        </div>

                        <div class="setting-method-info">

                            <strong>Card</strong>

                            <small>
                                Debit / Credit Card
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="payment_card"
                                <?php echo $payment_card === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                    <div class="setting-method-row">

                        <div class="setting-method-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>

                        <div class="setting-method-info">

                            <strong>Net Banking</strong>

                            <small>
                                Internet banking
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="payment_netbanking"
                                <?php echo $payment_netbanking === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                    <div class="setting-method-row">

                        <div class="setting-method-icon">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>

                        <div class="setting-method-info">

                            <strong>Wallet</strong>

                            <small>
                                Digital wallet payment
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="payment_wallet"
                                <?php echo $payment_wallet === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                    <div class="setting-method-row">

                        <div class="setting-method-icon">
                            <i class="fa-solid fa-shop"></i>
                        </div>

                        <div class="setting-method-info">

                            <strong>Pay at Cyber Cafe</strong>

                            <small>
                                Offline payment
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="payment_pay_at_cafe"
                                <?php echo $payment_pay_at_cafe === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                </div>


                <div class="setting-panel-footer">

                    <button
                        type="submit"
                        class="setting-save-button"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Payment Settings

                    </button>

                </div>

            </form>


            <!-- =========================================
                 NOTIFICATIONS
            ========================================= -->

            <form
                method="POST"
                class="setting-panel"
            >

                <input
                    type="hidden"
                    name="action"
                    value="save_notifications"
                >


                <div class="setting-panel-header">

                    <div class="setting-panel-title">

                        <div class="setting-panel-icon orange">

                            <i class="fa-regular fa-bell"></i>

                        </div>

                        <div>

                            <span>ALERTS</span>

                            <h3>Notifications</h3>

                        </div>

                    </div>

                </div>


                <div class="setting-toggle-list">


                    <div class="setting-toggle-row">

                        <div>

                            <strong>
                                Booking Notifications
                            </strong>

                            <small>
                                New and updated booking alerts.
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="notification_booking"
                                <?php echo $notification_booking === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                    <div class="setting-toggle-row">

                        <div>

                            <strong>
                                Payment Notifications
                            </strong>

                            <small>
                                Payment and transaction alerts.
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="notification_payment"
                                <?php echo $notification_payment === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                    <div class="setting-toggle-row">

                        <div>

                            <strong>
                                System Notifications
                            </strong>

                            <small>
                                Important system alerts.
                            </small>

                        </div>

                        <label class="setting-switch">

                            <input
                                type="checkbox"
                                name="notification_system"
                                <?php echo $notification_system === "1" ? "checked" : ""; ?>
                            >

                            <span></span>

                        </label>

                    </div>


                </div>


                <div class="setting-panel-footer">

                    <button
                        type="submit"
                        class="setting-save-button"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Notification Settings

                    </button>

                </div>

            </form>


            <!-- =========================================
                 SYSTEM
            ========================================= -->

            <form
                method="POST"
                class="setting-panel"
            >

                <input
                    type="hidden"
                    name="action"
                    value="save_system"
                >


                <div class="setting-panel-header">

                    <div class="setting-panel-title">

                        <div class="setting-panel-icon red">

                            <i class="fa-solid fa-server"></i>

                        </div>

                        <div>

                            <span>SYSTEM</span>

                            <h3>System Preferences</h3>

                        </div>

                    </div>

                </div>


                <div class="setting-field">

                    <label>System Timezone</label>

                    <div class="setting-input-box">

                        <i class="fa-solid fa-globe"></i>

                        <select name="timezone">

                            <option
                                value="Asia/Kolkata"
                                <?php echo $timezone === "Asia/Kolkata" ? "selected" : ""; ?>
                            >
                                India - Asia/Kolkata
                            </option>

                            <option
                                value="Asia/Dubai"
                                <?php echo $timezone === "Asia/Dubai" ? "selected" : ""; ?>
                            >
                                Dubai - Asia/Dubai
                            </option>

                            <option
                                value="Asia/Singapore"
                                <?php echo $timezone === "Asia/Singapore" ? "selected" : ""; ?>
                            >
                                Singapore - Asia/Singapore
                            </option>

                            <option
                                value="Europe/London"
                                <?php echo $timezone === "Europe/London" ? "selected" : ""; ?>
                            >
                                London - Europe/London
                            </option>

                            <option
                                value="America/New_York"
                                <?php echo $timezone === "America/New_York" ? "selected" : ""; ?>
                            >
                                New York - America/New_York
                            </option>

                            <option
                                value="America/Los_Angeles"
                                <?php echo $timezone === "America/Los_Angeles" ? "selected" : ""; ?>
                            >
                                Los Angeles - America/Los_Angeles
                            </option>

                            <option
                                value="UTC"
                                <?php echo $timezone === "UTC" ? "selected" : ""; ?>
                            >
                                UTC
                            </option>

                        </select>

                    </div>

                </div>


                <div class="setting-toggle-row">

                    <div>

                        <strong>
                            Maintenance Mode
                        </strong>

                        <small>
                            Temporarily disable normal user access
                            while performing maintenance.
                        </small>

                    </div>

                    <label class="setting-switch">

                        <input
                            type="checkbox"
                            name="maintenance_mode"
                            <?php echo $maintenance_mode === "1" ? "checked" : ""; ?>
                        >

                        <span></span>

                    </label>

                </div>


                <div class="setting-system-info">

                    <div>

                        <span>DATABASE</span>

                        <strong>login_system</strong>

                    </div>

                    <div>

                        <span>ENGINE</span>

                        <strong>MariaDB</strong>

                    </div>

                    <div>

                        <span>STATUS</span>

                        <strong class="online">
                            ONLINE
                        </strong>

                    </div>

                </div>


                <div class="setting-panel-footer">

                    <button
                        type="submit"
                        class="setting-save-button"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save System Settings

                    </button>

                </div>

            </form>


            <!-- =========================================
                 SECURITY
            ========================================= -->

            <form
                method="POST"
                class="setting-panel setting-security-panel"
            >

                <input
                    type="hidden"
                    name="action"
                    value="change_password"
                >


                <div class="setting-panel-header">

                    <div class="setting-panel-title">

                        <div class="setting-panel-icon purple">

                            <i class="fa-solid fa-shield-halved"></i>

                        </div>

                        <div>

                            <span>SECURITY</span>

                            <h3>Admin Password</h3>

                        </div>

                    </div>

                </div>


                <div class="setting-security-note">

                    <i class="fa-solid fa-lock"></i>

                    <span>
                        Passwords are stored using secure password
                        hashing. Your existing hard-coded login
                        will be migrated separately.
                    </span>

                </div>


                <div class="setting-field">

                    <label>Current Password</label>

                    <div class="setting-input-box">

                        <i class="fa-solid fa-key"></i>

                        <input
                            type="password"
                            name="current_password"
                            placeholder="Enter current password"
                            autocomplete="current-password"
                        >

                    </div>

                </div>


                <div class="setting-field">

                    <label>New Password</label>

                    <div class="setting-input-box">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            name="new_password"
                            placeholder="Minimum 6 characters"
                            autocomplete="new-password"
                        >

                    </div>

                </div>


                <div class="setting-field">

                    <label>Confirm New Password</label>

                    <div class="setting-input-box">

                        <i class="fa-solid fa-check-double"></i>

                        <input
                            type="password"
                            name="confirm_password"
                            placeholder="Re-enter new password"
                            autocomplete="new-password"
                        >

                    </div>

                </div>


                <div class="setting-panel-footer">

                    <button
                        type="submit"
                        class="setting-save-button"
                    >

                        <i class="fa-solid fa-shield-halved"></i>

                        Change Password

                    </button>

                </div>

            </form>


        </div>

    </section>


    <!-- =================================================
         FOOTER
    ================================================= -->

    <footer class="setting-footer">

        <span>

            <i class="fa-solid fa-circle-nodes"></i>

            NeoCyber Management System

        </span>

        <span>
            Admin Control Panel
        </span>

    </footer>


</main>


<script>

function toggleSettingSidebar() {

    const sidebar =
        document.querySelector('.setting-sidebar');

    sidebar.classList.toggle('setting-sidebar-show');

}

</script>


</body>

</html>