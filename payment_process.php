<?php

session_start();

if (!isset($_SESSION["username"]) || empty($_SESSION["username"])) {
    header("Location: new_login.php");
    exit;
}

$username = $_SESSION["username"];


/* =========================================================
   ONLY POST
   ========================================================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: book_computer.php");
    exit;
}


$bookingId =
    (int)($_POST["booking_id"] ?? 0);

$paymentMethod =
    trim($_POST["payment_method"] ?? "");


if ($bookingId <= 0) {
    die("Invalid booking.");
}


/* =========================================================
   ALLOWED PAYMENT METHODS
   ========================================================= */

$allowedMethods = [
    "UPI",
    "Credit Card",
    "Debit Card",
    "Net Banking",
    "Wallet",
    "Pay Later",
    "Pay at Cyber Cafe"
];


if (!in_array(
    $paymentMethod,
    $allowedMethods,
    true
)) {

    die("Invalid payment method.");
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
        user_id,
        username,
        total_amount,
        payment_status
    FROM cyber_bookings
    WHERE booking_id = ?
    AND username = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to process booking.");
}

$stmt->bind_param(
    "is",
    $bookingId,
    $username
);

$stmt->execute();

$result =
    $stmt->get_result();

$booking =
    $result->fetch_assoc();

$stmt->close();


if (!$booking) {

    $conn->close();

    die("Booking not found.");
}


/* =========================================================
   ALREADY PAID
   ========================================================= */

if (
    $booking["payment_status"] === "Paid"
) {

    $conn->close();

    header(
        "Location: booking_history.php"
    );

    exit;
}


/* =========================================================
   PAYMENT DETAILS
   ========================================================= */

$amount =
    (float)$booking["total_amount"];

$transactionId =
    null;

$cardLastFour =
    null;

$upiId =
    null;

$paymentNote =
    null;


/* =========================================================
   UPI
   ========================================================= */

if ($paymentMethod === "UPI") {

    $upiId =
        trim(
            $_POST["upi_id"] ?? ""
        );

    if (
        empty($upiId) ||
        !preg_match(
            '/^[A-Za-z0-9._-]+@[A-Za-z0-9._-]+$/',
            $upiId
        )
    ) {

        $conn->close();

        die("Please enter a valid UPI ID.");
    }
}


/* =========================================================
   CARD
   ========================================================= */

if (
    $paymentMethod === "Credit Card" ||
    $paymentMethod === "Debit Card"
) {

    $cardNumber =
        preg_replace(
            '/\D/',
            '',
            $_POST["card_number"] ?? ""
        );

    $expiry =
        trim(
            $_POST["expiry"] ?? ""
        );

    $cvv =
        trim(
            $_POST["cvv"] ?? ""
        );


    if (
        strlen($cardNumber) !== 16
    ) {

        $conn->close();

        die("Please enter a valid 16-digit card number.");
    }


    if (
        !preg_match(
            '/^\d{2}\/\d{2}$/',
            $expiry
        )
    ) {

        $conn->close();

        die("Please enter a valid expiry date.");
    }


    if (
        !preg_match(
            '/^\d{3,4}$/',
            $cvv
        )
    ) {

        $conn->close();

        die("Please enter a valid CVV.");
    }


    /*
     * IMPORTANT:
     * Full card number and CVV are NOT stored.
     */

    $cardLastFour =
        substr(
            $cardNumber,
            -4
        );
}


/* =========================================================
   NET BANKING
   ========================================================= */

if (
    $paymentMethod === "Net Banking"
) {

    $bank =
        trim(
            $_POST["bank"] ?? ""
        );

    if (empty($bank)) {

        $conn->close();

        die("Please select your bank.");
    }

    $paymentNote =
        "Bank: " . $bank;
}


/* =========================================================
   WALLET
   ========================================================= */

if (
    $paymentMethod === "Wallet"
) {

    $wallet =
        trim(
            $_POST["wallet"] ?? ""
        );

    if (empty($wallet)) {

        $conn->close();

        die("Please select your wallet.");
    }

    $paymentNote =
        "Wallet: " . $wallet;
}


/* =========================================================
   PAYMENT STATUS
   ========================================================= */

/*
 * For this college project:
 *
 * UPI/Card/Net Banking/Wallet
 * = simulated successful payment
 *
 * Pay Later
 * = Pending
 *
 * Pay at Cyber Cafe
 * = Pending
 */

if (
    $paymentMethod === "Pay Later" ||
    $paymentMethod === "Pay at Cyber Cafe"
) {

    $paymentStatus =
        "Pending";

} else {

    $paymentStatus =
        "Paid";

    $transactionId =
        "NCP" .
        date("YmdHis") .
        strtoupper(
            substr(
                md5(
                    uniqid(
                        (string)mt_rand(),
                        true
                    )
                ),
                0,
                6
            )
        );
}


/* =========================================================
   PAYMENT NUMBER
   ========================================================= */

do {

    $paymentNumber =
        "PAY" .
        date("ymd") .
        strtoupper(
            substr(
                md5(
                    uniqid(
                        (string)mt_rand(),
                        true
                    )
                ),
                0,
                8
            )
        );


    $check =
        $conn->prepare("
            SELECT payment_id
            FROM payments
            WHERE payment_number = ?
            LIMIT 1
        ");


    if (!$check) {

        $conn->close();

        die("Unable to generate payment number.");
    }


    $check->bind_param(
        "s",
        $paymentNumber
    );

    $check->execute();

    $checkResult =
        $check->get_result();

    $exists =
        $checkResult &&
        $checkResult->num_rows > 0;

    $check->close();

} while ($exists);


/* =========================================================
   PAID TIME
   ========================================================= */

$paidAt =
    $paymentStatus === "Paid"
        ? date("Y-m-d H:i:s")
        : null;


/* =========================================================
   INSERT PAYMENT
   ========================================================= */

$insertSQL = "

    INSERT INTO payments (

        payment_number,
        booking_id,
        booking_number,
        user_id,
        username,
        amount,
        payment_method,
        payment_status,
        transaction_id,
        card_last_four,
        upi_id,
        payment_note,
        paid_at

    )

    VALUES (

        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?

    )

";


$stmt =
    $conn->prepare(
        $insertSQL
    );


if (!$stmt) {

    $conn->close();

    die(
        "Unable to create payment: " .
        $conn->error
    );
}


$stmt->bind_param(
    "sisisssssssss",
    $paymentNumber,
    $bookingId,
    $booking["booking_number"],
    $booking["user_id"],
    $username,
    $amount,
    $paymentMethod,
    $paymentStatus,
    $transactionId,
    $cardLastFour,
    $upiId,
    $paymentNote,
    $paidAt
);


if (!$stmt->execute()) {

    $error =
        $stmt->error;

    $stmt->close();

    $conn->close();

    die(
        "Payment could not be recorded: " .
        $error
    );
}


$stmt->close();


/* =========================================================
   UPDATE BOOKING PAYMENT STATUS
   ========================================================= */

if (
    $paymentStatus === "Paid"
) {

    $bookingPaymentStatus =
        "Paid";

} else {

    /*
     * Pay Later remains Pending.
     * Pay at Cyber Cafe remains Unpaid.
     */

    $bookingPaymentStatus =
        $paymentMethod === "Pay Later"
            ? "Pending"
            : "Unpaid";
}


$update =
    $conn->prepare("

        UPDATE cyber_bookings

        SET payment_status = ?

        WHERE booking_id = ?

        AND username = ?

    ");


if (!$update) {

    $conn->close();

    die("Unable to update booking payment status.");
}


$update->bind_param(
    "sis",
    $bookingPaymentStatus,
    $bookingId,
    $username
);


if (!$update->execute()) {

    $error =
        $update->error;

    $update->close();

    $conn->close();

    die(
        "Payment recorded but booking status could not be updated: " .
        $error
    );
}


$update->close();

$conn->close();


/* =========================================================
   PAYMENT SUCCESS
   ========================================================= */

$_SESSION["payment_success"] = true;

$_SESSION["payment_number"] =
    $paymentNumber;

$_SESSION["payment_method"] =
    $paymentMethod;

$_SESSION["payment_status"] =
    $paymentStatus;

$_SESSION["booking_number"] =
    $booking["booking_number"];

$_SESSION["payment_amount"] =
    $amount;


header(
    "Location: payment_success.php"
);

exit;

?>
