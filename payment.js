<?php
session_start();

/* =========================================================
   NEOCYBER - USER PAYMENT PAGE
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
   LOGIN CHECK
========================================================= */

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];

$message = "";
$messageType = "";


/* =========================================================
   GET BOOKING ID
========================================================= */

$booking_id = intval($_GET["booking_id"] ?? $_POST["booking_id"] ?? 0);

if ($booking_id <= 0) {
    die("Invalid booking.");
}


/* =========================================================
   GET BOOKING
========================================================= */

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
        payment_status
    FROM cyber_bookings
    WHERE booking_id = ?
      AND username = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param(
    "is",
    $booking_id,
    $username
);

$stmt->execute();

$result = $stmt->get_result();

$booking = $result->fetch_assoc();

$stmt->close();


if (!$booking) {
    die("Booking not found.");
}


/* =========================================================
   PAYMENT PROCESS
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $payment_method = $_POST["payment_method"] ?? "";

    $allowedMethods = [
        "UPI",
        "Card",
        "Cash"
    ];

    if (!in_array($payment_method, $allowedMethods, true)) {

        $message = "Please select a valid payment method.";
        $messageType = "error";

    } elseif ($booking["payment_status"] === "Paid") {

        $message = "This booking has already been paid.";
        $messageType = "success";

    } else {

        /*
         * Demo payment processing.
         *
         * For a real payment gateway, payment should be
         * confirmed by the gateway before changing this
         * status to Paid.
         */

        $updateSql = "
            UPDATE cyber_bookings
            SET
                payment_status = 'Paid',
                booking_status = 'Confirmed'
            WHERE booking_id = ?
              AND username = ?
        ";

        $updateStmt = $conn->prepare($updateSql);

        if (!$updateStmt) {

            $message = "Payment update failed.";
            $messageType = "error";

        } else {

            $updateStmt->bind_param(
                "is",
                $booking_id,
                $username
            );

            if ($updateStmt->execute()) {

                $message = "Payment completed successfully!";
                $messageType = "success";

                $booking["payment_status"] = "Paid";
                $booking["booking_status"] = "Confirmed";

            } else {

                $message = "Unable to complete payment.";
                $messageType = "error";
            }

            $updateStmt->close();
        }
    }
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

    <title>Payment | NeoCyber</title>

    <link
        rel="stylesheet"
        href="payment.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
    >

</head>

<body>


<div class="payment-page">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <header class="payment-header">

        <div class="brand-area">

            <span class="brand-small">
                NEOCYBER
            </span>

            <h1>
                Secure Payment
            </h1>

            <p>
                Complete your computer booking payment
            </p>

        </div>


        <a
            href="booking_history.php"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Booking History

        </a>

    </header>



    <!-- =====================================================
         PAYMENT CONTENT
    ====================================================== -->

    <main class="payment-wrapper">


        <!-- =================================================
             LEFT - BOOKING SUMMARY
        ================================================== -->

        <section class="booking-card">

            <div class="card-title">

                <div class="title-icon">

                    <i class="fa-solid fa-desktop"></i>

                </div>

                <div>

                    <span>
                        BOOKING DETAILS
                    </span>

                    <h2>
                        Your Computer Booking
                    </h2>

                </div>

            </div>


            <div class="booking-number">

                <span>
                    Booking Number
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $booking["booking_number"]
                    );
                    ?>
                </strong>

            </div>


            <div class="computer-box">

                <div class="computer-icon">

                    <i class="fa-solid fa-computer"></i>

                </div>

                <div>

                    <span>
                        COMPUTER
                    </span>

                    <strong>
                        <?php
                        echo htmlspecialchars(
                            $booking["computer_name"]
                        );
                        ?>
                    </strong>

                </div>

            </div>


            <div class="details-grid">


                <div class="detail-item">

                    <span>
                        <i class="fa-regular fa-calendar"></i>
                        Date
                    </span>

                    <strong>

                        <?php
                        echo date(
                            "d M Y",
                            strtotime(
                                $booking["booking_date"]
                            )
                        );
                        ?>

                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        <i class="fa-regular fa-clock"></i>
                        Start Time
                    </span>

                    <strong>

                        <?php
                        echo date(
                            "h:i A",
                            strtotime(
                                $booking["start_time"]
                            )
                        );
                        ?>

                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        <i class="fa-solid fa-hourglass-half"></i>
                        Duration
                    </span>

                    <strong>

                        <?php
                        echo htmlspecialchars(
                            $booking["duration_hours"]
                        );
                        ?>

                        Hour(s)

                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                        Rate / Hour
                    </span>

                    <strong>
                        ₹<?php
                        echo number_format(
                            (float)$booking["rate_per_hour"],
                            2
                        );
                        ?>
                    </strong>

                </div>


            </div>


            <div class="customer-section">

                <span class="section-label">
                    CUSTOMER
                </span>

                <div class="customer-info">

                    <strong>
                        <?php
                        echo htmlspecialchars(
                            $booking["full_name"]
                        );
                        ?>
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $booking["email"] ?? ""
                        );
                        ?>
                    </span>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $booking["phone"] ?? ""
                        );
                        ?>
                    </span>

                </div>

            </div>


            <div class="booking-status-row">

                <div>

                    <span>
                        Booking Status
                    </span>

                    <strong class="status booking-status">

                        <?php
                        echo htmlspecialchars(
                            $booking["booking_status"]
                        );
                        ?>

                    </strong>

                </div>


                <div>

                    <span>
                        Payment Status
                    </span>

                    <strong
                        class="status payment-status
                        <?php
                        echo strtolower(
                            $booking["payment_status"]
                        );
                        ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $booking["payment_status"]
                        );
                        ?>

                    </strong>

                </div>

            </div>

        </section>



        <!-- =================================================
             RIGHT - PAYMENT
        ================================================== -->

        <section class="payment-card">


            <div class="payment-card-header">

                <span>
                    PAYMENT
                </span>

                <div class="secure-label">

                    <i class="fa-solid fa-shield-halved"></i>

                    Secure

                </div>

            </div>


            <div class="amount-area">

                <span>
                    TOTAL AMOUNT
                </span>

                <strong>

                    ₹<?php
                    echo number_format(
                        (float)$booking["total_amount"],
                        2
                    );
                    ?>

                </strong>

            </div>


            <?php if ($message !== ""): ?>

                <div
                    class="payment-message
                    <?php echo $messageType; ?>"
                >

                    <?php if ($messageType === "success"): ?>

                        <i class="fa-solid fa-circle-check"></i>

                    <?php else: ?>

                        <i class="fa-solid fa-circle-exclamation"></i>

                    <?php endif; ?>


                    <span>
                        <?php
                        echo htmlspecialchars($message);
                        ?>
                    </span>

                </div>

            <?php endif; ?>


            <?php if ($booking["payment_status"] !== "Paid"): ?>


                <form
                    method="POST"
                    class="payment-form"
                >

                    <input
                        type="hidden"
                        name="booking_id"
                        value="<?php
                        echo $booking["booking_id"];
                        ?>"
                    >


                    <label>
                        Select Payment Method
                    </label>


                    <div class="payment-methods">


                        <label class="method-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="UPI"
                                required
                            >

                            <span class="method-box">

                                <i class="fa-solid fa-qrcode"></i>

                                <span>

                                    <strong>
                                        UPI
                                    </strong>

                                    <small>
                                        Google Pay / PhonePe / Paytm
                                    </small>

                                </span>

                                <i class="fa-solid fa-check check-icon"></i>

                            </span>

                        </label>



                        <label class="method-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="Card"
                            >

                            <span class="method-box">

                                <i class="fa-regular fa-credit-card"></i>

                                <span>

                                    <strong>
                                        Debit / Credit Card
                                    </strong>

                                    <small>
                                        Visa / Mastercard / RuPay
                                    </small>

                                </span>

                                <i class="fa-solid fa-check check-icon"></i>

                            </span>

                        </label>



                        <label class="method-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="Cash"
                            >

                            <span class="method-box">

                                <i class="fa-solid fa-money-bill-wave"></i>

                                <span>

                                    <strong>
                                        Pay at Counter
                                    </strong>

                                    <small>
                                        Pay when you arrive
                                    </small>

                                </span>

                                <i class="fa-solid fa-check check-icon"></i>

                            </span>

                        </label>


                    </div>


                    <button
                        type="submit"
                        class="pay-btn"
                    >

                        <i class="fa-solid fa-lock"></i>

                        Pay ₹<?php
                        echo number_format(
                            (float)$booking["total_amount"],
                            2
                        );
                        ?>

                    </button>


                    <div class="secure-note">

                        <i class="fa-solid fa-shield-halved"></i>

                        Your payment information is secure.

                    </div>

                </form>


            <?php else: ?>


                <div class="paid-box">

                    <div class="paid-icon">

                        <i class="fa-solid fa-check"></i>

                    </div>

                    <h3>
                        Payment Completed
                    </h3>

                    <p>
                        Your payment for this booking has already
                        been completed successfully.
                    </p>

                    <a
                        href="booking_history.php"
                        class="history-btn"
                    >
                        View Booking History
                    </a>

                </div>


            <?php endif; ?>


        </section>

    </main>


</div>


</body>
</html>

<?php
$conn->close();
?>