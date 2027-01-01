<?php

session_start();

/* =========================================================
   LOGIN CHECK
========================================================= */

if (!isset($_SESSION["username"])) {
    header("Location: new_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: book_computer.php");
    exit;
}

$username = $_SESSION["username"];


/* =========================================================
   GET BOOKING DATA
========================================================= */

$pc_name = $_POST["pc_name"] ?? "";
$booking_date = $_POST["booking_date"] ?? "";
$start_time = $_POST["start_time"] ?? "";
$end_time = $_POST["end_time"] ?? "";
$purpose = $_POST["purpose"] ?? "";

if (
    empty($pc_name) ||
    empty($booking_date) ||
    empty($start_time) ||
    empty($end_time)
) {
    die("Please fill all required fields.");
}


/* =========================================================
   DATABASE CONNECTION
   NeoCyber Database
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
   GET LOGGED-IN USER
=========================================================

   In the current users table:
   id
   fname
   lname
   email
   Phoneno
   country
   dob
   password

   There is NO username column.

   The login session stores the user's email in
   $_SESSION["username"], so we find the user using email.
========================================================= */

$sql = "
    SELECT
        id,
        fname,
        lname,
        email,
        Phoneno
    FROM users
    WHERE email = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("User query failed: " . $conn->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    $stmt->close();
    $conn->close();

    die("User account not found.");
}


/* =========================================================
   GET USER ID
========================================================= */

$user_id = (int)$user["id"];

$full_name = trim(
    $user["fname"] . " " . $user["lname"]
);

$email = $user["email"];
$phone = $user["Phoneno"];


/* =========================================================
   CHECK TIME
========================================================= */

if ($start_time >= $end_time) {

    $stmt->close();
    $conn->close();

    die("End time must be after start time.");
}


/* =========================================================
   CALCULATE DURATION
========================================================= */

$start = new DateTime($start_time);
$end = new DateTime($end_time);

$interval = $start->diff($end);

$duration_hours =
    $interval->h +
    ($interval->i / 60);


/* =========================================================
   VALIDATE DURATION
========================================================= */

if ($duration_hours <= 0) {

    $stmt->close();
    $conn->close();

    die("Invalid booking duration.");
}


/* =========================================================
   DEFAULT RATE
========================================================= */

$rate_per_hour = 70.00;

$total_amount = $duration_hours * $rate_per_hour;


/* =========================================================
   CHECK PC BOOKING CONFLICT
========================================================= */

$checkSql = "
    SELECT booking_id
    FROM cyber_bookings
    WHERE computer_name = ?
      AND booking_date = ?
      AND booking_status IN ('Pending', 'Confirmed')
      AND (
            start_time < ?
            AND
            ADDTIME(
                start_time,
                SEC_TO_TIME(duration_hours * 3600)
            ) > ?
          )
";

$checkStmt = $conn->prepare($checkSql);

if (!$checkStmt) {
    $stmt->close();
    $conn->close();

    die("Booking check failed: " . $conn->error);
}

$checkStmt->bind_param(
    "ssss",
    $pc_name,
    $booking_date,
    $end_time,
    $start_time
);

$checkStmt->execute();

$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {

    $checkStmt->close();
    $stmt->close();
    $conn->close();

    echo "<script>
        alert('This computer is already booked for the selected time.');
        window.location.href='book_computer.php';
    </script>";

    exit;
}


/* =========================================================
   GENERATE BOOKING NUMBER
========================================================= */

$booking_number = "NC" . date("YmdHis") . rand(100, 999);


/* =========================================================
   BOOKING STATUS
=========================================================

   Booking status is automatically managed.

   New booking = Confirmed

   Later, admin_bookings.php automatically changes it to
   Completed when the duration ends.
========================================================= */

$booking_status = "Confirmed";
$payment_status = "Unpaid";


/* =========================================================
   INSERT BOOKING
========================================================= */

$insertSql = "
    INSERT INTO cyber_bookings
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
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
";

$insertStmt = $conn->prepare($insertSql);

if (!$insertStmt) {

    $checkStmt->close();
    $stmt->close();
    $conn->close();

    die("Booking insert failed: " . $conn->error);
}


/* =========================================================
   CORRECT PARAMETER TYPES
=========================================================

   s = booking_number
   i = user_id
   s = username
   s = full_name
   s = email
   s = phone
   s = computer_name
   s = booking_date
   s = start_time
   i = duration_hours
   d = rate_per_hour
   d = total_amount
   s = booking_status
   s = payment_status
========================================================= */

$duration_hours_int = (int)ceil($duration_hours);

$insertStmt->bind_param(
    "sisssssssiddss",
    $booking_number,
    $user_id,
    $username,
    $full_name,
    $email,
    $phone,
    $pc_name,
    $booking_date,
    $start_time,
    $duration_hours_int,
    $rate_per_hour,
    $total_amount,
    $booking_status,
    $payment_status
);


/* =========================================================
   EXECUTE INSERT
========================================================= */

if ($insertStmt->execute()) {

    $bookingId = $conn->insert_id;

    $insertStmt->close();
    $checkStmt->close();
    $stmt->close();
    $conn->close();

    echo "<script>
        alert('Computer booked successfully! Booking ID: #$bookingId');
        window.location.href='book_computer.php';
    </script>";

    exit;

} else {

    $error = $insertStmt->error;

    $insertStmt->close();
    $checkStmt->close();
    $stmt->close();
    $conn->close();

    die("Booking failed: " . $error);
}

?>
