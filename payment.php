<?php

session_start();

if (!isset($_SESSION["username"]) || empty($_SESSION["username"])) {
    header("Location: new_login.php");
    exit;
}

$username = $_SESSION["username"];

$bookingId = (int)($_GET["booking_id"] ?? 0);

if ($bookingId <= 0) {
    die("Invalid booking.");
}


/* =========================================================
   DATABASE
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
    die("Unable to load booking.");
}

$stmt->bind_param(
    "is",
    $bookingId,
    $username
);

$stmt->execute();

$result = $stmt->get_result();

$booking = $result->fetch_assoc();

$stmt->close();


if (!$booking) {
    $conn->close();
    die("Booking not found.");
}


/* =========================================================
   ALREADY PAID
   ========================================================= */

if ($booking["payment_status"] === "Paid") {
    $conn->close();

    header(
        "Location: booking_history.php"
    );

    exit;
}


$conn->close();


/* =========================================================
   DISPLAY DATA
   ========================================================= */

$bookingDate = date(
    "d M Y",
    strtotime($booking["booking_date"])
);

$startTime = date(
    "h:i A",
    strtotime($booking["start_time"])
);

$duration = (int)$booking["duration_hours"];

$totalAmount = (float)$booking["total_amount"];

?>

<!DOCTYPE html>

<html lang="en">

<head>


<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Payment | NeoCyber
</title>

<link
    rel="stylesheet"
    href="payment.css"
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
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Rajdhani:wght@500;600;700&display=swap"
    rel="stylesheet"
>

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
>

</head>

<body>

<div class="nc-pay-background">

<span></span>
<span></span>
<span></span>


</div>

<!-- =====================================================
     NAVBAR
     ===================================================== -->

<header class="nc-pay-navbar">


<a
    href="new_homepage.php"
    class="nc-pay-logo"
>

    <div class="nc-pay-logo-icon">
        <i class="fa-solid fa-computer"></i>
    </div>

    <span>
        Neo<span>Cyber</span>
    </span>

</a>


<div class="nc-pay-nav-right">

    <a
        href="booking_history.php"
        class="nc-pay-back"
    >

        <i class="fa-solid fa-arrow-left"></i>

        Booking History

    </a>


    <button
        type="button"
        id="ncPayTheme"
        class="nc-pay-theme"
    >

        <i class="fa-solid fa-moon"></i>

    </button>

</div>


</header>

<!-- =====================================================
     MAIN
     ===================================================== -->

<main class="nc-payment-page">


<section class="nc-payment-heading">

    <div class="nc-payment-badge">

        <span></span>

        SECURE PAYMENT

    </div>


    <h1>
        Complete Your
        <strong>Payment</strong>
    </h1>


    <p>
        Your computer has been reserved.
        Choose how you would like to complete your payment.
    </p>

</section>


<section class="nc-payment-layout">


    <!-- =================================================
         BOOKING SUMMARY
         ================================================= -->

    <aside class="nc-payment-summary">

        <div class="nc-summary-top">

            <span>
                BOOKING SUMMARY
            </span>

            <i class="fa-solid fa-receipt"></i>

        </div>


        <div class="nc-summary-computer">

            <div class="nc-computer-icon">

                <i class="fa-solid fa-desktop"></i>

            </div>

            <div>

                <small>
                    Computer
                </small>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $booking["computer_name"]
                    );
                    ?>
                </strong>

            </div>

        </div>


        <div class="nc-summary-row">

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


        <div class="nc-summary-row">

            <span>
                Date
            </span>

            <strong>
                <?php
                echo htmlspecialchars(
                    $bookingDate
                );
                ?>
            </strong>

        </div>


        <div class="nc-summary-row">

            <span>
                Start Time
            </span>

            <strong>
                <?php
                echo htmlspecialchars(
                    $startTime
                );
                ?>
            </strong>

        </div>


        <div class="nc-summary-row">

            <span>
                Duration
            </span>

            <strong>
                <?php
                echo $duration;
                ?>
                <?php
                echo $duration === 1
                    ? " Hour"
                    : " Hours";
                ?>
            </strong>

        </div>


        <div class="nc-summary-row">

            <span>
                Rate
            </span>

            <strong>
                ₹<?php
                echo number_format(
                    (float)$booking["rate_per_hour"]
                );
                ?>/hr
            </strong>

        </div>


        <div class="nc-summary-total">

            <span>
                Total Amount
            </span>

            <strong>
                ₹<?php
                echo number_format(
                    $totalAmount
                );
                ?>
            </strong>

        </div>


        <div class="nc-payment-secure">

            <i class="fa-solid fa-shield-halved"></i>

            <div>

                <strong>
                    Secure Payment
                </strong>

                <span>
                    Your payment information is protected.
                </span>

            </div>

        </div>

    </aside>


    <!-- =================================================
         PAYMENT PANEL
         ================================================= -->

    <section class="nc-payment-panel">

        <div class="nc-panel-heading">

            <span>
                PAYMENT METHOD
            </span>

            <h2>
                Choose how to pay
            </h2>

        </div>


        <form
            method="POST"
            action="payment_process.php"
            id="paymentForm"
        >

            <input
                type="hidden"
                name="booking_id"
                value="<?php
                echo (int)$booking["booking_id"];
                ?>"
            >


            <!-- PAYMENT METHODS -->

            <div class="nc-method-grid">


                <label class="nc-method">

                    <input
                        type="radio"
                        name="payment_method"
                        value="UPI"
                        required
                    >

                    <span class="nc-method-card">

                        <span class="nc-method-icon upi">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </span>

                        <span class="nc-method-text">

                            <strong>
                                UPI
                            </strong>

                            <small>
                                Google Pay, PhonePe, Paytm
                            </small>

                        </span>

                        <i class="fa-solid fa-circle-check nc-method-check"></i>

                    </span>

                </label>


                <label class="nc-method">

                    <input
                        type="radio"
                        name="payment_method"
                        value="Credit Card"
                    >

                    <span class="nc-method-card">

                        <span class="nc-method-icon">
                            <i class="fa-solid fa-credit-card"></i>
                        </span>

                        <span class="nc-method-text">

                            <strong>
                                Credit Card
                            </strong>

                            <small>
                                Visa, Mastercard, RuPay
                            </small>

                        </span>

                        <i class="fa-solid fa-circle-check nc-method-check"></i>

                    </span>

                </label>


                <label class="nc-method">

                    <input
                        type="radio"
                        name="payment_method"
                        value="Debit Card"
                    >

                    <span class="nc-method-card">

                        <span class="nc-method-icon">
                            <i class="fa-regular fa-credit-card"></i>
                        </span>

                        <span class="nc-method-text">

                            <strong>
                                Debit Card
                            </strong>

                            <small>
                                Secure card payment
                            </small>

                        </span>

                        <i class="fa-solid fa-circle-check nc-method-check"></i>

                    </span>

                </label>


                <label class="nc-method">

                    <input
                        type="radio"
                        name="payment_method"
                        value="Net Banking"
                    >

                    <span class="nc-method-card">

                        <span class="nc-method-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </span>

                        <span class="nc-method-text">

                            <strong>
                                Net Banking
                            </strong>

                            <small>
                                Pay through your bank
                            </small>

                        </span>

                        <i class="fa-solid fa-circle-check nc-method-check"></i>

                    </span>

                </label>


                <label class="nc-method">

                    <input
                        type="radio"
                        name="payment_method"
                        value="Wallet"
                    >

                    <span class="nc-method-card">

                        <span class="nc-method-icon">
                            <i class="fa-solid fa-wallet"></i>
                        </span>

                        <span class="nc-method-text">

                            <strong>
                                Wallet
                            </strong>

                            <small>
                                Digital wallet payment
                            </small>

                        </span>

                        <i class="fa-solid fa-circle-check nc-method-check"></i>

                    </span>

                </label>


                <label class="nc-method">

                    <input
                        type="radio"
                        name="payment_method"
                        value="Pay Later"
                    >

                    <span class="nc-method-card">

                        <span class="nc-method-icon">
                            <i class="fa-solid fa-clock"></i>
                        </span>

                        <span class="nc-method-text">

                            <strong>
                                Pay Later
                            </strong>

                            <small>
                                Pay before your session
                            </small>

                        </span>

                        <i class="fa-solid fa-circle-check nc-method-check"></i>

                    </span>

                </label>


                <label class="nc-method">

                    <input
                        type="radio"
                        name="payment_method"
                        value="Pay at Cyber Cafe"
                    >

                    <span class="nc-method-card">

                        <span class="nc-method-icon">
                            <i class="fa-solid fa-shop"></i>
                        </span>

                        <span class="nc-method-text">

                            <strong>
                                Pay at Cyber Cafe
                            </strong>

                            <small>
                                Pay when you arrive
                            </small>

                        </span>

                        <i class="fa-solid fa-circle-check nc-method-check"></i>

                    </span>

                </label>

            </div>


            <!-- =================================================
                 PAYMENT DETAILS
                 ================================================= -->

            <div
                class="nc-payment-details"
                id="paymentDetails"
            >

                <div class="nc-detail-placeholder">

                    <i class="fa-solid fa-hand-pointer"></i>

                    <strong>
                        Select a payment method
                    </strong>

                    <span>
                        Payment details will appear here.
                    </span>

                </div>

            </div>


            <!-- =================================================
                 PAY BUTTON
                 ================================================= -->

            <button
                type="submit"
                class="nc-pay-button"
                id="payButton"
            >

                <span>
                    Continue
                </span>

                <i class="fa-solid fa-arrow-right"></i>

            </button>


            <p class="nc-demo-note">

                <i class="fa-solid fa-circle-info"></i>

                This college project uses simulated payment
                processing. No real money is charged.

            </p>

        </form>

    </section>

</section>


</main>

<script>

/* =========================================================
   THEME
   ========================================================= */

const themeButton =
    document.getElementById("ncPayTheme");

const savedTheme =
    localStorage.getItem("neoTheme");

if (savedTheme === "light") {

    document.body.classList.add("light-mode");

    themeButton.innerHTML =
        '<i class="fa-solid fa-sun"></i>';
}


themeButton.addEventListener(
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


/* =========================================================
   PAYMENT METHOD
   ========================================================= */

const paymentDetails =
    document.getElementById(
        "paymentDetails"
    );

const paymentMethods =
    document.querySelectorAll(
        'input[name="payment_method"]'
    );


function updatePaymentDetails(method) {

    if (method === "UPI") {

        paymentDetails.innerHTML = `

            <div class="nc-input-heading">
                <i class="fa-solid fa-mobile-screen-button"></i>
                UPI Payment
            </div>

            <label class="nc-payment-input">

                <span>
                    UPI ID
                </span>

                <input
                    type="text"
                    name="upi_id"
                    placeholder="example@upi"
                    required
                >

            </label>

            <p class="nc-small-note">
                Demo payment: enter any valid-looking UPI ID.
            </p>

        `;

    } else if (
        method === "Credit Card" ||
        method === "Debit Card"
    ) {

        paymentDetails.innerHTML = `

            <div class="nc-input-heading">
                <i class="fa-solid fa-credit-card"></i>
                ${method}
            </div>

            <label class="nc-payment-input">

                <span>
                    Card Number
                </span>

                <input
                    type="text"
                    name="card_number"
                    maxlength="19"
                    inputmode="numeric"
                    placeholder="1234 5678 9012 3456"
                    required
                >

            </label>

            <div class="nc-two-inputs">

                <label class="nc-payment-input">

                    <span>
                        Expiry
                    </span>

                    <input
                        type="text"
                        name="expiry"
                        maxlength="5"
                        placeholder="MM/YY"
                        required
                    >

                </label>

                <label class="nc-payment-input">

                    <span>
                        CVV
                    </span>

                    <input
                        type="password"
                        name="cvv"
                        maxlength="4"
                        inputmode="numeric"
                        placeholder="•••"
                        required
                    >

                </label>

            </div>

            <p class="nc-small-note">
                Demo only. Card information is not stored.
            </p>

        `;

    } else if (method === "Net Banking") {

        paymentDetails.innerHTML = `

            <div class="nc-input-heading">
                <i class="fa-solid fa-building-columns"></i>
                Net Banking
            </div>

            <label class="nc-payment-input">

                <span>
                    Select Bank
                </span>

                <select
                    name="bank"
                    required
                >

                    <option value="">
                        Select your bank
                    </option>

                    <option>
                        State Bank of India
                    </option>

                    <option>
                        HDFC Bank
                    </option>

                    <option>
                        ICICI Bank
                    </option>

                    <option>
                        Axis Bank
                    </option>

                    <option>
                        Bank of Baroda
                    </option>

                    <option>
                        Other Bank
                    </option>

                </select>

            </label>

        `;

    } else if (method === "Wallet") {

        paymentDetails.innerHTML = `

            <div class="nc-input-heading">
                <i class="fa-solid fa-wallet"></i>
                Digital Wallet
            </div>

            <label class="nc-payment-input">

                <span>
                    Select Wallet
                </span>

                <select
                    name="wallet"
                    required
                >

                    <option value="">
                        Select wallet
                    </option>

                    <option>
                        Paytm Wallet
                    </option>

                    <option>
                        PhonePe Wallet
                    </option>

                    <option>
                        Amazon Pay
                    </option>

                </select>

            </label>

        `;

    } else if (method === "Pay Later") {

        paymentDetails.innerHTML = `

            <div class="nc-later-box">

                <i class="fa-solid fa-clock"></i>

                <div>

                    <strong>
                        Pay Later
                    </strong>

                    <p>
                        Your booking will remain reserved.
                        Payment can be completed before
                        your computer session.
                    </p>

                </div>

            </div>

        `;

    } else if (
        method === "Pay at Cyber Cafe"
    ) {

        paymentDetails.innerHTML = `

            <div class="nc-later-box">

                <i class="fa-solid fa-shop"></i>

                <div>

                    <strong>
                        Pay at NeoCyber
                    </strong>

                    <p>
                        Your booking is confirmed.
                        Please pay at the cyber cafe
                        before starting your session.
                    </p>

                </div>

            </div>

        `;
    }
}


paymentMethods.forEach(
    method => {

        method.addEventListener(
            "change",
            function() {

                updatePaymentDetails(
                    this.value
                );

            }
        );

    }
);


/* =========================================================
   CARD FORMATTING
   ========================================================= */

document.addEventListener(
    "input",
    function(event) {

        if (
            event.target.name ===
            "card_number"
        ) {

            let value =
                event.target.value
                    .replace(/\D/g, "")
                    .substring(0, 16);

            value =
                value.match(/.{1,4}/g)
                    ?.join(" ") || "";

            event.target.value =
                value;
        }


        if (
            event.target.name ===
            "expiry"
        ) {

            let value =
                event.target.value
                    .replace(/\D/g, "")
                    .substring(0, 4);

            if (value.length >= 3) {

                value =
                    value.substring(0, 2) +
                    "/" +
                    value.substring(2);
            }

            event.target.value =
                value;
        }

    }
);


/* =========================================================
   SUBMIT BUTTON
   ========================================================= */

document
    .getElementById("paymentForm")
    .addEventListener(
        "submit",
        function() {

            const button =
                document.getElementById(
                    "payButton"
                );

            button.disabled =
                true;

            button.innerHTML = `
                <span>
                    Processing...
                </span>

                <i class="fa-solid fa-spinner fa-spin"></i>
            `;

        }
    );

</script>

</body>
</html>
