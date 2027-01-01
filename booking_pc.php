<?php
session_start();

/* =========================================================
   NEOCYBER - COMPUTER BOOKING
   Database: login_system
   Dynamic computer + dynamic rate from cyber_computers
   Opening: 08:00 AM
   Closing: 10:00 PM
   ========================================================= */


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
    die("Database connection failed: " .
        $conn->connect_error);
}

$conn->set_charset("utf8mb4");


/* =========================================================
   SELECTED COMPUTER
   ========================================================= */

$computer =
    trim(
        $_GET["computer"]
            ?? $_POST["computer"]
            ?? ""
    );

$computer = preg_replace(
    '/[^A-Za-z0-9_-]/',
    '',
    $computer
);


/* =========================================================
   CHECK COMPUTER NAME
   ========================================================= */

if (empty($computer)) {
    die("No computer selected.");
}


/* =========================================================
   FETCH SELECTED COMPUTER FROM DATABASE
   ========================================================= */

$stmt = $conn->prepare("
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
    WHERE computer_name = ?
    AND computer_status = 'Active'
    LIMIT 1
");

if (!$stmt) {
    die("Unable to load computer: " .
        $conn->error);
}

$stmt->bind_param(
    "s",
    $computer
);

$stmt->execute();

$result =
    $stmt->get_result();

$computerData =
    $result->fetch_assoc();

$stmt->close();


/* =========================================================
   CHECK COMPUTER
   ========================================================= */

if (!$computerData) {
    die("Selected computer is not available.");
}


/* =========================================================
   SELECTED COMPUTER DATA
   ========================================================= */

$selectedPC =
    $computerData;


/* =========================================================
   COMPUTER RATE
   ========================================================= */

$RATE_PER_HOUR =
    (float)(
        $selectedPC["rate_per_hour"]
        ?? 70
    );


/* =========================================================
   OPENING / CLOSING TIME
   ========================================================= */

$OPENING_TIME =
    "08:00:00";

$CLOSING_TIME =
    "22:00:00";


/* =========================================================
   CREATE BOOKING TABLE
   ========================================================= */

$createTableSQL = "
CREATE TABLE IF NOT EXISTS cyber_bookings (

    booking_id INT AUTO_INCREMENT PRIMARY KEY,

    booking_number VARCHAR(30) NOT NULL UNIQUE,

    user_id INT NULL,

    username VARCHAR(150) NOT NULL,

    full_name VARCHAR(150) NOT NULL,

    email VARCHAR(150) DEFAULT NULL,

    phone VARCHAR(30) DEFAULT NULL,

    computer_name VARCHAR(30) NOT NULL,

    booking_date DATE NOT NULL,

    start_time TIME NOT NULL,

    duration_hours INT NOT NULL,

    rate_per_hour DECIMAL(10,2) NOT NULL DEFAULT 70.00,

    total_amount DECIMAL(10,2) NOT NULL,

    booking_status ENUM(
        'Pending',
        'Confirmed',
        'Completed',
        'Cancelled'
    ) NOT NULL DEFAULT 'Confirmed',

    payment_status ENUM(
        'Pending',
        'Paid',
        'Unpaid'
    ) NOT NULL DEFAULT 'Unpaid',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
";

$conn->query($createTableSQL);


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
   SESSION USER
   ========================================================= */

$username = $_SESSION["username"];

/*
 * The login system stores username in the session.
 * Fetch the actual users.id from the database so that
 * cyber_bookings.user_id is stored correctly.
 */

$userId = null;

$userIdStmt = $conn->prepare("
    SELECT id
    FROM users
    WHERE username = ?
    LIMIT 1
");

if ($userIdStmt) {

    $userIdStmt->bind_param(
        "s",
        $username
    );

    if ($userIdStmt->execute()) {

        $userIdResult =
            $userIdStmt->get_result();

        if (
            $userIdResult &&
            $userIdResult->num_rows === 1
        ) {

            $userIdRow =
                $userIdResult->fetch_assoc();

            $userId =
                (int)$userIdRow["id"];
        }
    }

    $userIdStmt->close();
}


/*
 * Stop booking if the logged-in user's ID
 * cannot be found.
 */

if ($userId === null || $userId <= 0) {

    die("Unable to identify your user account. Please log in again.");
}

/* =========================================================
   DEFAULT USER DATA
   ========================================================= */

$fullName =
    $username;

$email =
    "";

$phone =
    "";

$userQuery =
    null;


/* =========================================================
   FETCH USER
   ========================================================= */

$checkUsersTable =
    $conn->query(
        "SHOW TABLES LIKE 'users'"
    );

if (
    $checkUsersTable &&
    $checkUsersTable->num_rows > 0
) {

    /* -----------------------------------------------------
       TRY USERNAME
       ----------------------------------------------------- */

    $stmt =
        $conn->prepare("
            SELECT *
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

    if ($stmt) {

        $stmt->bind_param(
            "s",
            $username
        );

        if ($stmt->execute()) {

            $result =
                $stmt->get_result();

            if (
                $result &&
                $result->num_rows > 0
            ) {

                $userQuery =
                    $result->fetch_assoc();
            }
        }

        $stmt->close();
    }


    /* -----------------------------------------------------
       TRY EMAIL
       ----------------------------------------------------- */

    if (
        !$userQuery &&
        !empty($_SESSION["email"])
    ) {

        $sessionEmail =
            $_SESSION["email"];

        $stmt =
            $conn->prepare("
                SELECT *
                FROM users
                WHERE email = ?
                LIMIT 1
            ");

        if ($stmt) {

            $stmt->bind_param(
                "s",
                $sessionEmail
            );

            if ($stmt->execute()) {

                $result =
                    $stmt->get_result();

                if (
                    $result &&
                    $result->num_rows > 0
                ) {

                    $userQuery =
                        $result->fetch_assoc();
                }
            }

            $stmt->close();
        }
    }
}


/* =========================================================
   USER DATABASE DATA
   ========================================================= */

if ($userQuery) {

    /* -----------------------------------------------------
       USER ID
       ----------------------------------------------------- */

    if (
        isset($userQuery["user_id"]) &&
        $userQuery["user_id"] !== ""
    ) {

        $userId =
            (int)$userQuery["user_id"];
    }


    /* -----------------------------------------------------
       FULL NAME
       ----------------------------------------------------- */

    if (
        isset($userQuery["full_name"]) &&
        !empty($userQuery["full_name"])
    ) {

        $fullName =
            $userQuery["full_name"];
    } elseif (
        isset($userQuery["fname"]) ||
        isset($userQuery["lname"])
    ) {

        $fullName =
            trim(
                ($userQuery["fname"] ?? "") .
                    " " .
                    ($userQuery["lname"] ?? "")
            );
    } elseif (
        isset($userQuery["username"]) &&
        !empty($userQuery["username"])
    ) {

        $fullName =
            $userQuery["username"];
    }


    /* -----------------------------------------------------
       EMAIL
       ----------------------------------------------------- */

    if (
        isset($userQuery["email"]) &&
        !empty($userQuery["email"])
    ) {

        $email =
            $userQuery["email"];
    }


    /* -----------------------------------------------------
       PHONE
       ----------------------------------------------------- */

    if (
        isset($userQuery["phone"]) &&
        !empty($userQuery["phone"])
    ) {

        $phone =
            $userQuery["phone"];
    } elseif (
        isset($userQuery["Phoneno"]) &&
        !empty($userQuery["Phoneno"])
    ) {

        $phone =
            $userQuery["Phoneno"];
    }
}


/* =========================================================
   SESSION FALLBACK
   ========================================================= */

if (empty($fullName)) {

    $fullName =
        $_SESSION["full_name"]
        ?? $_SESSION["name"]
        ?? $username;
}

if (empty($email)) {

    $email =
        $_SESSION["email"]
        ?? "";
}

if (empty($phone)) {

    $phone =
        $_SESSION["phone"]
        ?? "";
}


/* =========================================================
   AVAILABILITY API
   ========================================================= */

if (
    isset($_GET["action"]) &&
    $_GET["action"] === "get_slots"
) {

    header(
        "Content-Type: application/json; charset=utf-8"
    );


    /* -----------------------------------------------------
       GET REQUEST DATA
       ----------------------------------------------------- */

    $slotComputer =
        trim(
            $_GET["computer"] ?? ""
        );

    $slotDate =
        trim(
            $_GET["date"] ?? ""
        );

    $slotDuration =
        (int)(
            $_GET["duration"] ?? 1
        );


    /* -----------------------------------------------------
       CLEAN COMPUTER
       ----------------------------------------------------- */

    $slotComputer =
        preg_replace(
            '/[^A-Za-z0-9_-]/',
            '',
            $slotComputer
        );


    /* -----------------------------------------------------
       VALIDATE DATE
       ----------------------------------------------------- */

    $dateObject =
        DateTime::createFromFormat(
            "Y-m-d",
            $slotDate
        );

    if (
        !$dateObject ||
        $dateObject->format("Y-m-d") !== $slotDate
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Invalid booking date."
        ]);

        exit;
    }


    /* -----------------------------------------------------
       VALIDATE DURATION
       ----------------------------------------------------- */

    if (
        $slotDuration < 1 ||
        $slotDuration > 6
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Invalid duration."
        ]);

        exit;
    }


    /* -----------------------------------------------------
       VALIDATE COMPUTER FROM DATABASE
       ----------------------------------------------------- */

    $checkComputer =
        $conn->prepare("
            SELECT
                computer_name
            FROM cyber_computers
            WHERE computer_name = ?
            AND computer_status = 'Active'
            LIMIT 1
        ");

    if (!$checkComputer) {

        echo json_encode([
            "success" => false,
            "message" =>
            "Unable to validate computer."
        ]);

        exit;
    }


    $checkComputer->bind_param(
        "s",
        $slotComputer
    );

    $checkComputer->execute();

    $checkResult =
        $checkComputer->get_result();

    $computerExists =
        $checkResult &&
        $checkResult->num_rows > 0;

    $checkComputer->close();


    if (!$computerExists) {

        echo json_encode([
            "success" => false,
            "message" =>
            "Invalid computer selected."
        ]);

        exit;
    }


    /* -----------------------------------------------------
       GET BOOKED BOOKINGS
       ----------------------------------------------------- */

    $bookedSlots =
        [];

    $slotSQL = "

        SELECT
            start_time,
            duration_hours

        FROM cyber_bookings

        WHERE computer_name = ?

        AND booking_date = ?

        AND booking_status IN
        ('Pending', 'Confirmed')

        ORDER BY start_time ASC

    ";


    $stmt =
        $conn->prepare(
            $slotSQL
        );


    if (!$stmt) {

        echo json_encode([
            "success" => false,
            "message" =>
            "Unable to load booked slots."
        ]);

        exit;
    }


    $stmt->bind_param(
        "ss",
        $slotComputer,
        $slotDate
    );


    if (!$stmt->execute()) {

        $stmt->close();

        echo json_encode([
            "success" => false,
            "message" =>
            "Unable to load bookings."
        ]);

        exit;
    }


    $result =
        $stmt->get_result();


    if ($result) {

        while (
            $row =
            $result->fetch_assoc()
        ) {

            $start =
                strtotime(
                    $slotDate .
                        " " .
                        $row["start_time"]
                );

            $end =
                $start +
                (
                    (int)$row["duration_hours"]
                    * 3600
                );


            $bookedSlots[] = [

                "start" =>
                date(
                    "H:i",
                    $start
                ),

                "end" =>
                date(
                    "H:i",
                    $end
                ),

                "start_display" =>
                date(
                    "h:i A",
                    $start
                ),

                "end_display" =>
                date(
                    "h:i A",
                    $end
                )
            ];
        }
    }


    $stmt->close();


    /* =====================================================
       GENERATE AVAILABLE SLOTS
       ===================================================== */

    $availableSlots =
        [];


    $opening =
        strtotime(
            $slotDate .
                " " .
                $OPENING_TIME
        );


    $closing =
        strtotime(
            $slotDate .
                " " .
                $CLOSING_TIME
        );


    for (
        $slotStart = $opening;

        $slotStart +
            ($slotDuration * 3600)
            <= $closing;

        $slotStart += 1800
    ) {

        $slotEnd =
            $slotStart +
            ($slotDuration * 3600);


        /* -------------------------------------------------
           DON'T SHOW PAST TIMES TODAY
           ------------------------------------------------- */

        if (
            $slotDate === date("Y-m-d") &&
            $slotStart < time()
        ) {

            continue;
        }


        $isAvailable =
            true;


        /* -------------------------------------------------
           CHECK OVERLAP
           ------------------------------------------------- */

        foreach (
            $bookedSlots as $booked
        ) {

            $bookedStart =
                strtotime(
                    $slotDate .
                        " " .
                        $booked["start"]
                );

            $bookedEnd =
                strtotime(
                    $slotDate .
                        " " .
                        $booked["end"]
                );


            if (
                $slotStart < $bookedEnd &&
                $slotEnd > $bookedStart
            ) {

                $isAvailable =
                    false;

                break;
            }
        }


        /* -------------------------------------------------
           ADD AVAILABLE SLOT
           ------------------------------------------------- */

        if ($isAvailable) {

            $availableSlots[] = [

                "start" =>
                date(
                    "H:i",
                    $slotStart
                ),

                "end" =>
                date(
                    "H:i",
                    $slotEnd
                ),

                "display" =>
                date(
                    "h:i A",
                    $slotStart
                ) .
                    " - " .
                    date(
                        "h:i A",
                        $slotEnd
                    ),

                "end_display" =>
                date(
                    "h:i A",
                    $slotEnd
                )
            ];
        }
    }


    /* =====================================================
       JSON RESPONSE
       ===================================================== */

    echo json_encode([

        "success" =>
        true,

        "computer" =>
        $slotComputer,

        "date" =>
        $slotDate,

        "duration" =>
        $slotDuration,

        "booked" =>
        $bookedSlots,

        "available" =>
        $availableSlots

    ]);

    exit;
}


/* =========================================================
   MESSAGES
   ========================================================= */

$successMessage =
    "";

$errorMessage =
    "";

$bookingNumber =
    "";


/* =========================================================
   FORM SUBMISSION
   ========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
) {

    /* -----------------------------------------------------
       COMPUTER
       ----------------------------------------------------- */

    $computer =
        trim(
            $_POST["computer"] ?? ""
        );

    $computer =
        preg_replace(
            '/[^A-Za-z0-9_-]/',
            '',
            $computer
        );


    /* -----------------------------------------------------
       BOOKING DATE
       ----------------------------------------------------- */

    $bookingDate =
        trim(
            $_POST["booking_date"] ?? ""
        );


    /* -----------------------------------------------------
       START TIME
       ----------------------------------------------------- */

    $startTime =
        trim(
            $_POST["start_time"] ?? ""
        );


    /* -----------------------------------------------------
       DURATION
       ----------------------------------------------------- */

    $duration =
        (int)(
            $_POST["duration"] ?? 1
        );


    /* -----------------------------------------------------
       PERSONAL INFORMATION
       ----------------------------------------------------- */

    $formFullName =
        trim(
            $_POST["full_name"] ?? ""
        );

    $formEmail =
        trim(
            $_POST["email"] ?? ""
        );

    $formPhone =
        trim(
            $_POST["phone"] ?? ""
        );


    /* =====================================================
       COMPUTER VALIDATION
       ===================================================== */

    $computerCheck =
        $conn->prepare("
            SELECT
                computer_name,
                rate_per_hour
            FROM cyber_computers
            WHERE computer_name = ?
            AND computer_status = 'Active'
            LIMIT 1
        ");


    if (!$computerCheck) {

        $errorMessage =
            "Unable to validate selected computer.";
    } else {

        $computerCheck->bind_param(
            "s",
            $computer
        );

        $computerCheck->execute();

        $computerResult =
            $computerCheck->get_result();

        $validComputer =
            $computerResult->fetch_assoc();

        $computerCheck->close();


        if (!$validComputer) {

            $errorMessage =
                "Invalid or inactive computer selected.";
        } else {

            /* ---------------------------------------------
               USE DATABASE RATE
               --------------------------------------------- */

            $RATE_PER_HOUR =
                (float)(
                    $validComputer["rate_per_hour"]
                );
        }
    }


    /* =====================================================
       DATE/TIME VALIDATION
       ===================================================== */

    if (
        empty($errorMessage) &&
        (
            empty($bookingDate) ||
            empty($startTime)
        )
    ) {

        $errorMessage =
            "Please select booking date and start time.";
    }


    /* =====================================================
       DURATION VALIDATION
       ===================================================== */

    if (
        empty($errorMessage) &&
        (
            $duration < 1 ||
            $duration > 6
        )
    ) {

        $errorMessage =
            "Please select a duration between 1 and 6 hours.";
    }


    /* =====================================================
       NAME VALIDATION
       ===================================================== */

    if (
        empty($errorMessage) &&
        empty($formFullName)
    ) {

        $errorMessage =
            "Please enter your full name.";
    }


    /* =====================================================
       EMAIL VALIDATION
       ===================================================== */

    if (
        empty($errorMessage) &&
        !empty($formEmail) &&
        !filter_var(
            $formEmail,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $errorMessage =
            "Please enter a valid email address.";
    }


    /* =====================================================
       PHONE VALIDATION
       ===================================================== */

    if (
        empty($errorMessage) &&
        !empty($formPhone) &&
        !preg_match(
            "/^[0-9+\-\s]{7,20}$/",
            $formPhone
        )
    ) {

        $errorMessage =
            "Please enter a valid phone number.";
    }


    /* =====================================================
       DATE VALIDATION
       ===================================================== */

    $today =
        date("Y-m-d");


    if (
        empty($errorMessage)
    ) {

        $dateObject =
            DateTime::createFromFormat(
                "Y-m-d",
                $bookingDate
            );


        if (
            !$dateObject ||
            $dateObject->format("Y-m-d")
            !== $bookingDate
        ) {

            $errorMessage =
                "Please select a valid booking date.";
        } elseif (
            $bookingDate < $today
        ) {

            $errorMessage =
                "You cannot book a computer for a past date.";
        }
    }


    /* =====================================================
       TIME VALIDATION
       ===================================================== */

    $startTimestamp =
        false;

    $endTimestamp =
        false;


    if (
        empty($errorMessage)
    ) {

        $startTimestamp =
            strtotime(
                $bookingDate .
                    " " .
                    $startTime
            );


        if (
            $startTimestamp === false
        ) {

            $errorMessage =
                "Invalid start time.";
        } else {

            $endTimestamp =
                $startTimestamp +
                ($duration * 3600);


            $openingTimestamp =
                strtotime(
                    $bookingDate .
                        " " .
                        $OPENING_TIME
                );


            $closingTimestamp =
                strtotime(
                    $bookingDate .
                        " " .
                        $CLOSING_TIME
                );


            if (
                $startTimestamp <
                $openingTimestamp
            ) {

                $errorMessage =
                    "Booking starts from 08:00 AM.";
            } elseif (
                $endTimestamp >
                $closingTimestamp
            ) {

                $errorMessage =
                    "The cafe is open until 10:00 PM. Please select a shorter duration.";
            } elseif (
                $bookingDate === $today &&
                $startTimestamp < time()
            ) {

                $errorMessage =
                    "Please select a future start time.";
            }
        }
    }


    /* =====================================================
       BOOKING CONFLICT CHECK
       ===================================================== */

    if (
        empty($errorMessage)
    ) {

        $newStart =
            date(
                "H:i:s",
                $startTimestamp
            );

        $newEnd =
            date(
                "H:i:s",
                $endTimestamp
            );


        $conflictSQL = "

            SELECT
                booking_id,
                booking_number,
                start_time,
                duration_hours

            FROM cyber_bookings

            WHERE computer_name = ?

            AND booking_date = ?

            AND booking_status IN
            ('Pending', 'Confirmed')

            AND start_time < ?

            AND ADDTIME(
                start_time,
                SEC_TO_TIME(
                    duration_hours * 3600
                )
            ) > ?

            LIMIT 1

        ";


        $stmt =
            $conn->prepare(
                $conflictSQL
            );


        if (!$stmt) {

            $errorMessage =
                "Unable to check computer availability.";
        } else {

            $stmt->bind_param(
                "ssss",
                $computer,
                $bookingDate,
                $newEnd,
                $newStart
            );


            if (
                !$stmt->execute()
            ) {

                $errorMessage =
                    "Unable to check booking availability.";
            } else {

                $result =
                    $stmt->get_result();


                if (
                    $result &&
                    $result->num_rows > 0
                ) {

                    $existingBooking =
                        $result->fetch_assoc();


                    $existingStart =
                        date(
                            "h:i A",
                            strtotime(
                                $bookingDate .
                                    " " .
                                    $existingBooking["start_time"]
                            )
                        );


                    $existingEndTimestamp =
                        strtotime(
                            $bookingDate .
                                " " .
                                $existingBooking["start_time"]
                        )
                        +
                        (
                            (int)
                            $existingBooking["duration_hours"]
                            * 3600
                        );


                    $existingEnd =
                        date(
                            "h:i A",
                            $existingEndTimestamp
                        );


                    $errorMessage =
                        "Sorry! " .
                        $computer .
                        " is already booked from " .
                        $existingStart .
                        " to " .
                        $existingEnd .
                        ". Please select another time.";
                }
            }


            $stmt->close();
        }
    }


    /* =====================================================
       INSERT BOOKING
       ===================================================== */

    if (
        empty($errorMessage)
    ) {

        $totalAmount =
            $duration *
            $RATE_PER_HOUR;


        /* -------------------------------------------------
           GENERATE BOOKING NUMBER
           ------------------------------------------------- */

        do {

            $bookingNumber =
                "NC" .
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
                        6
                    )
                );


            $check =
                $conn->prepare("
                    SELECT
                        booking_id
                    FROM cyber_bookings
                    WHERE booking_number = ?
                    LIMIT 1
                ");


            if (!$check) {

                $errorMessage =
                    "Unable to generate booking number.";

                break;
            }


            $check->bind_param(
                "s",
                $bookingNumber
            );


            $check->execute();


            $checkResult =
                $check->get_result();


            $exists =
                $checkResult &&
                $checkResult->num_rows > 0;


            $check->close();
        } while ($exists);


        /* -------------------------------------------------
           INSERT
           ------------------------------------------------- */

        if (
            empty($errorMessage)
        ) {

            $insertSQL = "

                INSERT INTO cyber_bookings (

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
                    'Confirmed',
                    'Unpaid'

                )

            ";


            $stmt =
                $conn->prepare(
                    $insertSQL
                );


            if (!$stmt) {

                $errorMessage =
                    "Unable to prepare booking request: " .
                    $conn->error;
            } else {

                $stmt->bind_param(
                    "sisssssssidd",
                    $bookingNumber,
                    $userId,
                    $username,
                    $formFullName,
                    $formEmail,
                    $formPhone,
                    $computer,
                    $bookingDate,
                    $startTime,
                    $duration,
                    $RATE_PER_HOUR,
                    $totalAmount
                );


                if (
                    $stmt->execute()
                ) {

                    $bookingId = $conn->insert_id;

                    /*
     * Send the user directly to payment.
     * The booking already exists in cyber_bookings.
     */
                    $stmt->close();

                    $conn->close();

                    header(
                        "Location: payment.php?booking_id=" .
                            urlencode($bookingId)
                    );

                    exit;
                } else {

                    $errorMessage =
                        "Booking failed: " .
                        $stmt->error;
                }

                $stmt->close();
            }
        }
    }


    /* -----------------------------------------------------
       PRESERVE FORM VALUES
       ----------------------------------------------------- */

    $fullName =
        $formFullName;

    $email =
        $formEmail;

    $phone =
        $formPhone;
}


/* =========================================================
   DEFAULT FORM VALUES
   ========================================================= */

$defaultDate =
    $_POST["booking_date"]
    ?? date("Y-m-d");


$defaultTime =
    $_POST["start_time"]
    ?? "";


$defaultDuration =
    (int)(
        $_POST["duration"]
        ?? 1
    );


if (
    $defaultDuration < 1 ||
    $defaultDuration > 6
) {

    $defaultDuration =
        1;
}


$initialTotal =
    $defaultDuration *
    $RATE_PER_HOUR;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Book <?php
                echo htmlspecialchars(
                    $computer
                );
                ?> | NeoCyber
    </title>


    <link
        rel="stylesheet"
        href="booking_pc.css">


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
                    Back to Computers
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

    <main class="booking-page">


        <!-- =================================================
         INTRO
         ================================================= -->

        <section class="page-intro">

            <div class="intro-badge">

                <span class="pulse-dot"></span>

                LIVE COMPUTER BOOKING

            </div>


            <h1>

                Reserve Your

                <span>
                    Computer
                </span>

            </h1>


            <p>

                Choose your preferred time and enjoy a
                high-speed digital workspace at NeoCyber.

            </p>

        </section>


        <!-- =================================================
         BOOKING CONTAINER
         ================================================= -->

        <section class="booking-container">


            <!-- =================================================
             LEFT COMPUTER PANEL
             ================================================= -->

            <div class="computer-panel">


                <div class="panel-label">

                    SELECTED SYSTEM

                </div>


                <div class="pc-visual">

                    <div class="pc-circle">

                        <i class="fa-solid fa-computer"></i>

                    </div>


                    <div class="scan-ring ring-one"></div>

                    <div class="scan-ring ring-two"></div>

                </div>


                <h2>

                    <?php
                    echo htmlspecialchars(
                        $computer
                    );
                    ?>

                </h2>


                <div class="available-label">

                    <span></span>

                    Available for booking

                </div>


                <!-- =================================================
                 AVAILABILITY
                 ================================================= -->

                <div class="pc-availability">


                    <div class="availability-title">

                        <i class="fa-solid fa-calendar-check"></i>

                        <div>

                            <strong>
                                System Availability
                            </strong>

                            <span>
                                Real-time availability
                            </span>

                        </div>

                    </div>


                    <!-- BOOKED -->

                    <div class="availability-section">

                        <div
                            class="availability-section-title booked-title">

                            <span
                                class="status-dot booked-dot"></span>

                            Booked Time

                        </div>


                        <div
                            class="booked-times"
                            id="bookedTimes">

                            <span class="availability-loading">

                                <i
                                    class="fa-solid fa-spinner fa-spin"></i>

                                Checking bookings...

                            </span>

                        </div>

                    </div>


                    <!-- AVAILABLE -->

                    <div class="availability-section">

                        <div
                            class="availability-section-title available-title">

                            <span
                                class="status-dot available-dot"></span>

                            Available Time Slots

                        </div>


                        <div
                            class="available-slots"
                            id="availableSlots">

                            <span class="availability-loading">

                                <i
                                    class="fa-solid fa-spinner fa-spin"></i>

                                Finding available slots...

                            </span>

                        </div>

                    </div>


                    <div
                        class="availability-message"
                        id="availabilityMessage"></div>


                    <div class="availability-note">

                        <i class="fa-solid fa-circle-info"></i>

                        <span>
                            Click an available slot to select your start time.
                        </span>

                    </div>

                </div>


                <!-- =================================================
                 PC DETAILS
                 ================================================= -->

                <div class="pc-details">


                    <div class="detail-item">

                        <i class="fa-brands fa-windows"></i>

                        <div>

                            <small>
                                Operating System
                            </small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $selectedPC["operating_system"]
                                );
                                ?>

                            </strong>

                        </div>

                    </div>


                    <div class="detail-item">

                        <i class="fa-solid fa-microchip"></i>

                        <div>

                            <small>
                                Processor
                            </small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $selectedPC["processor"]
                                );
                                ?>

                            </strong>

                        </div>

                    </div>


                    <div class="detail-item">

                        <i class="fa-solid fa-memory"></i>

                        <div>

                            <small>
                                RAM
                            </small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $selectedPC["ram"]
                                );
                                ?>

                            </strong>

                        </div>

                    </div>


                    <div class="detail-item">

                        <i class="fa-solid fa-hard-drive"></i>

                        <div>

                            <small>
                                Storage
                            </small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $selectedPC["storage"]
                                );
                                ?>

                            </strong>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                 SOFTWARE
                 ================================================= -->

                <div class="software-box">

                    <div class="software-heading">

                        <i class="fa-solid fa-code"></i>

                        Installed Software

                    </div>


                    <p>

                        <?php
                        echo htmlspecialchars(
                            $selectedPC["software"]
                        );
                        ?>

                    </p>

                </div>


                <!-- =================================================
                 RATE
                 ================================================= -->

                <div class="rate-card">

                    <div>

                        <span>
                            Computer Usage
                        </span>

                        <strong>

                            ₹<?php
                                echo number_format(
                                    $RATE_PER_HOUR
                                );
                                ?>

                        </strong>

                        <small>
                            / hour
                        </small>

                    </div>


                    <div class="rate-icon">

                        <i
                            class="fa-solid fa-indian-rupee-sign"></i>

                    </div>

                </div>

            </div>


            <!-- =================================================
             RIGHT BOOKING FORM
             ================================================= -->

            <div class="booking-form-panel">


                <div class="form-heading">

                    <span>
                        BOOKING DETAILS
                    </span>

                    <h2>
                        Schedule Your Session
                    </h2>

                    <p>

                        Fill in the details below to reserve
                        <?php
                        echo htmlspecialchars(
                            $computer
                        );
                        ?>.

                    </p>

                </div>
                <!-- SUCCESS -->

                <?php
                if (!empty($successMessage)):
                ?>

                    <div class="server-message success-message">

                        <div class="message-icon">

                            <i class="fa-solid fa-check"></i>

                        </div>

                        <div>

                            <strong>
                                Booking Confirmed!
                            </strong>

                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $successMessage
                                );
                                ?>

                            </p>

                        </div>

                    </div>

                <?php
                endif;
                ?>


                <!-- ERROR -->

                <?php
                if (!empty($errorMessage)):
                ?>

                    <div class="server-message error-message">

                        <div class="message-icon">

                            <i class="fa-solid fa-triangle-exclamation"></i>

                        </div>

                        <div>

                            <strong>
                                Booking Not Completed
                            </strong>

                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $errorMessage
                                );
                                ?>

                            </p>

                        </div>

                    </div>

                <?php
                endif;
                ?>
                <!-- =================================================
                 FORM
                 ================================================= -->

                <form
                    method="POST"
                    action=""
                    id="bookingForm">

                    <input
                        type="hidden"
                        name="computer"
                        value="<?php
                                echo htmlspecialchars(
                                    $computer
                                );
                                ?>">


                    <!-- PERSONAL -->

                    <div class="form-section-title">

                        <span>
                            01
                        </span>

                        Personal Information

                    </div>


                    <div class="input-grid">


                        <div class="input-group">

                            <label>

                                <i
                                    class="fa-solid fa-user"></i>

                                Full Name

                            </label>


                            <input
                                type="text"
                                name="full_name"
                                value="<?php
                                        echo htmlspecialchars(
                                            $fullName
                                        );
                                        ?>"
                                placeholder="Enter your full name"
                                required>

                        </div>


                        <div class="input-group">

                            <label>

                                <i
                                    class="fa-solid fa-envelope"></i>

                                Email

                            </label>


                            <input
                                type="email"
                                name="email"
                                value="<?php
                                        echo htmlspecialchars(
                                            $email
                                        );
                                        ?>"
                                placeholder="Enter your email">

                        </div>


                        <div class="input-group">

                            <label>

                                <i
                                    class="fa-solid fa-phone"></i>

                                Phone

                            </label>


                            <input
                                type="text"
                                name="phone"
                                value="<?php
                                        echo htmlspecialchars(
                                            $phone
                                        );
                                        ?>"
                                placeholder="Enter your phone">

                        </div>

                    </div>


                    <!-- TIME -->

                    <div class="form-section-title">

                        <span>
                            02
                        </span>

                        Session Schedule

                    </div>


                    <div class="input-grid">


                        <!-- DATE -->

                        <div class="input-group">

                            <label>

                                <i
                                    class="fa-solid fa-calendar-days"></i>

                                Booking Date

                            </label>


                            <input
                                type="date"
                                id="bookingDate"
                                name="booking_date"
                                value="<?php
                                        echo htmlspecialchars(
                                            $defaultDate
                                        );
                                        ?>"
                                min="<?php
                                        echo date("Y-m-d");
                                        ?>"
                                required>

                        </div>


                        <!-- START TIME -->

                        <div class="input-group">

                            <label>

                                <i
                                    class="fa-solid fa-clock"></i>

                                Start Time

                            </label>


                            <input
                                type="time"
                                id="startTime"
                                name="start_time"
                                value="<?php
                                        echo htmlspecialchars(
                                            $defaultTime
                                        );
                                        ?>"
                                min="08:00"
                                max="21:00"
                                required
                                readonly>

                            <small class="field-help">
                                Select a slot from Available Time Slots.
                            </small>

                        </div>


                        <!-- DURATION -->

                        <div class="input-group full-width">

                            <label>

                                <i
                                    class="fa-solid fa-hourglass-half"></i>

                                Session Duration

                            </label>


                            <div class="duration-options">

                                <?php
                                for (
                                    $i = 1;
                                    $i <= 6;
                                    $i++
                                ):
                                ?>

                                    <label
                                        class="duration-option">

                                        <input
                                            type="radio"
                                            name="duration"
                                            value="<?php
                                                    echo $i;
                                                    ?>"
                                            <?php
                                            echo (
                                                $defaultDuration === $i
                                            )
                                                ? "checked"
                                                : "";
                                            ?>>


                                        <span>

                                            <strong>
                                                <?php
                                                echo $i;
                                                ?>
                                            </strong>

                                            <small>

                                                <?php
                                                echo
                                                $i === 1
                                                    ? "Hour"
                                                    : "Hours";
                                                ?>

                                            </small>

                                            <b>

                                                ₹<?php
                                                    echo number_format(
                                                        $i *
                                                            $RATE_PER_HOUR
                                                    );
                                                    ?>

                                            </b>

                                        </span>

                                    </label>

                                <?php
                                endfor;
                                ?>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                     SUMMARY
                     ================================================= -->

                    <div class="booking-summary">


                        <div class="summary-top">

                            <div>

                                <span>
                                    Booking Summary
                                </span>

                                <h3>

                                    <?php
                                    echo htmlspecialchars(
                                        $computer
                                    );
                                    ?>

                                </h3>

                            </div>


                            <div class="summary-pc">

                                <i
                                    class="fa-solid fa-desktop"></i>

                            </div>

                        </div>


                        <div class="summary-line">

                            <span>
                                Rate
                            </span>

                            <strong>

                                ₹<?php
                                    echo number_format(
                                        $RATE_PER_HOUR
                                    );
                                    ?> / hour

                            </strong>

                        </div>


                        <div class="summary-line">

                            <span>
                                Duration
                            </span>

                            <strong id="summaryDuration">

                                <?php
                                echo $defaultDuration;
                                ?>

                                <?php
                                echo
                                $defaultDuration === 1
                                    ? " Hour"
                                    : " Hours";
                                ?>

                            </strong>

                        </div>


                        <div class="summary-line">

                            <span>
                                Date
                            </span>

                            <strong id="summaryDate">

                                <?php
                                echo htmlspecialchars(
                                    $defaultDate
                                );
                                ?>

                            </strong>

                        </div>


                        <div class="summary-line">

                            <span>
                                Start Time
                            </span>

                            <strong id="summaryTime">

                                <?php
                                echo !empty($defaultTime)
                                    ? htmlspecialchars(
                                        $defaultTime
                                    )
                                    : "-";
                                ?>

                            </strong>

                        </div>


                        <div class="summary-total">

                            <span>
                                Total Amount
                            </span>

                            <strong id="totalAmount">

                                ₹<?php
                                    echo number_format(
                                        $initialTotal
                                    );
                                    ?>

                            </strong>

                        </div>

                    </div>


                    <!-- TERMS -->

                    <label class="terms-check">

                        <input
                            type="checkbox"
                            id="terms"
                            required>


                        <span class="custom-check">

                            <i
                                class="fa-solid fa-check"></i>

                        </span>


                        <p>

                            I confirm that the booking details
                            are correct and I agree to the
                            NeoCyber booking rules.

                        </p>

                    </label>


                    <!-- CONFIRM -->

                    <button
                        type="button"
                        class="confirm-button"
                        id="openConfirm">

                        <span>
                            Confirm Booking
                        </span>

                        <i
                            class="fa-solid fa-arrow-right"></i>

                    </button>

                </form>

            </div>

        </section>


        <!-- =================================================
         FEATURES
         ================================================= -->

        <section class="booking-features">


            <div class="feature-card">

                <div class="feature-icon">

                    <i
                        class="fa-solid fa-bolt"></i>

                </div>

                <div>

                    <strong>
                        High Speed
                    </strong>

                    <span>
                        Fast internet connection
                    </span>

                </div>

            </div>


            <div class="feature-card">

                <div class="feature-icon">

                    <i
                        class="fa-solid fa-shield-halved"></i>

                </div>

                <div>

                    <strong>
                        Secure
                    </strong>

                    <span>
                        Safe & protected system
                    </span>

                </div>

            </div>


            <div class="feature-card">

                <div class="feature-icon">

                    <i
                        class="fa-solid fa-clock"></i>

                </div>

                <div>

                    <strong>
                        Flexible
                    </strong>

                    <span>
                        Book from 1 to 6 hours
                    </span>

                </div>

            </div>


            <div class="feature-card">

                <div class="feature-icon">

                    <i
                        class="fa-solid fa-indian-rupee-sign"></i>

                </div>

                <div>

                    <strong>
                        ₹<?php
                            echo number_format(
                                $RATE_PER_HOUR
                            );
                            ?> / Hour
                    </strong>

                    <span>
                        Simple transparent pricing
                    </span>

                </div>

            </div>

        </section>

    </main>


    <!-- =====================================================
     CONFIRM MODAL
     ===================================================== -->

    <div
        class="confirm-overlay"
        id="confirmModal">

        <div class="confirm-modal">


            <button
                type="button"
                class="modal-close"
                id="closeConfirm">

                <i
                    class="fa-solid fa-xmark"></i>

            </button>


            <div class="confirm-icon">

                <div class="confirm-icon-inner">

                    <i
                        class="fa-solid fa-calendar-check"></i>

                </div>

            </div>


            <span class="modal-label">
                FINAL CONFIRMATION
            </span>


            <h2>
                Ready to Book?
            </h2>


            <p>

                Please review your booking details
                before confirming.

            </p>


            <div class="modal-booking-details">


                <div>

                    <span>
                        Computer
                    </span>

                    <strong id="modalPC">

                        <?php
                        echo htmlspecialchars(
                            $computer
                        );
                        ?>

                    </strong>

                </div>


                <div>

                    <span>
                        Date
                    </span>

                    <strong id="modalDate">

                        <?php
                        echo htmlspecialchars(
                            $defaultDate
                        );
                        ?>

                    </strong>

                </div>


                <div>

                    <span>
                        Start Time
                    </span>

                    <strong id="modalTime">

                        <?php
                        echo !empty($defaultTime)
                            ? htmlspecialchars(
                                $defaultTime
                            )
                            : "-";
                        ?>

                    </strong>

                </div>


                <div>

                    <span>
                        Duration
                    </span>

                    <strong id="modalDuration">

                        <?php
                        echo $defaultDuration;
                        ?>

                        <?php
                        echo
                        $defaultDuration === 1
                            ? " Hour"
                            : " Hours";
                        ?>

                    </strong>

                </div>


                <div class="modal-total">

                    <span>
                        Total
                    </span>

                    <strong id="modalTotal">

                        ₹<?php
                            echo number_format(
                                $initialTotal
                            );
                            ?>

                    </strong>

                </div>

            </div>


            <div class="modal-actions">


                <button
                    type="button"
                    class="cancel-modal"
                    id="cancelConfirm">

                    Cancel

                </button>


                <button
                    type="button"
                    class="final-book-button"
                    id="finalBook">

                    <i
                        class="fa-solid fa-check"></i>

                    Confirm & Book

                </button>

            </div>

        </div>

    </div>


    <!-- =====================================================
     JAVASCRIPT
     ===================================================== -->

    <script>
        /* =========================================================
   VARIABLES
   ========================================================= */

        const RATE_PER_HOUR =
            <?php
            echo json_encode(
                (float)$RATE_PER_HOUR
            );
            ?>;


        const bookingForm =
            document.getElementById(
                "bookingForm"
            );


        const bookingDate =
            document.getElementById(
                "bookingDate"
            );


        const startTime =
            document.getElementById(
                "startTime"
            );


        const durationInputs =
            document.querySelectorAll(
                'input[name="duration"]'
            );


        const totalAmount =
            document.getElementById(
                "totalAmount"
            );


        const summaryDuration =
            document.getElementById(
                "summaryDuration"
            );


        const summaryDate =
            document.getElementById(
                "summaryDate"
            );


        const summaryTime =
            document.getElementById(
                "summaryTime"
            );


        const terms =
            document.getElementById(
                "terms"
            );


        const confirmModal =
            document.getElementById(
                "confirmModal"
            );


        const openConfirm =
            document.getElementById(
                "openConfirm"
            );


        const closeConfirm =
            document.getElementById(
                "closeConfirm"
            );


        const cancelConfirm =
            document.getElementById(
                "cancelConfirm"
            );


        const finalBook =
            document.getElementById(
                "finalBook"
            );


        const modalDate =
            document.getElementById(
                "modalDate"
            );


        const modalTime =
            document.getElementById(
                "modalTime"
            );


        const modalDuration =
            document.getElementById(
                "modalDuration"
            );


        const modalTotal =
            document.getElementById(
                "modalTotal"
            );


        const bookedTimesContainer =
            document.getElementById(
                "bookedTimes"
            );


        const availableSlotsContainer =
            document.getElementById(
                "availableSlots"
            );


        const availabilityMessage =
            document.getElementById(
                "availabilityMessage"
            );


        const selectedComputer =
            <?php
            echo json_encode(
                $computer
            );
            ?>;


        /* =========================================================
           GET DURATION
           ========================================================= */

        function getDuration() {

            const selected =
                document.querySelector(
                    'input[name="duration"]:checked'
                );

            return selected ?
                parseInt(
                    selected.value,
                    10
                ) :
                1;
        }


        /* =========================================================
           FORMAT DATE
           ========================================================= */

        function formatDate(dateString) {

            if (!dateString) {
                return "-";
            }

            const parts =
                dateString.split("-");

            if (
                parts.length !== 3
            ) {
                return dateString;
            }

            return (
                parts[2] +
                "/" +
                parts[1] +
                "/" +
                parts[0]
            );
        }


        /* =========================================================
           FORMAT TIME
           ========================================================= */

        function formatTime(timeString) {

            if (!timeString) {
                return "-";
            }

            const parts =
                timeString.split(":");

            let hour =
                parseInt(
                    parts[0],
                    10
                );

            const minute =
                parts[1] || "00";

            const period =
                hour >= 12 ?
                "PM" :
                "AM";

            hour =
                hour % 12 || 12;

            return (
                hour +
                ":" +
                minute +
                " " +
                period
            );
        }


        /* =========================================================
           UPDATE SUMMARY
           ========================================================= */

        function updateBookingSummary() {

            const duration =
                getDuration();


            const total =
                duration *
                RATE_PER_HOUR;


            totalAmount.textContent =
                "₹" +
                total.toLocaleString(
                    "en-IN"
                );


            summaryDuration.textContent =
                duration +
                (
                    duration === 1 ?
                    " Hour" :
                    " Hours"
                );


            summaryDate.textContent =
                formatDate(
                    bookingDate.value
                );


            summaryTime.textContent =
                formatTime(
                    startTime.value
                );


            modalDate.textContent =
                formatDate(
                    bookingDate.value
                );


            modalTime.textContent =
                formatTime(
                    startTime.value
                );


            modalDuration.textContent =
                duration +
                (
                    duration === 1 ?
                    " Hour" :
                    " Hours"
                );


            modalTotal.textContent =
                "₹" +
                total.toLocaleString(
                    "en-IN"
                );
        }


        /* =========================================================
           LOAD AVAILABILITY
           ========================================================= */

        async function loadAvailability() {

            const selectedDate =
                bookingDate.value;


            const selectedDuration =
                getDuration();


            /* -----------------------------------------------------
               NO DATE
               ----------------------------------------------------- */

            if (!selectedDate) {

                bookedTimesContainer.innerHTML = `
            <span class="availability-loading">
                Please select a date.
            </span>
        `;

                availableSlotsContainer.innerHTML =
                    "";

                return;
            }


            /* -----------------------------------------------------
               LOADING
               ----------------------------------------------------- */

            bookedTimesContainer.innerHTML = `
        <span class="availability-loading">

            <i class="fa-solid fa-spinner fa-spin"></i>

            Checking booked times...

        </span>
    `;


            availableSlotsContainer.innerHTML = `
        <span class="availability-loading">

            <i class="fa-solid fa-spinner fa-spin"></i>

            Finding available slots...

        </span>
    `;


            availabilityMessage.innerHTML =
                "";


            try {

                const url =
                    "<?php
                        echo htmlspecialchars(
                            $_SERVER["PHP_SELF"],
                            ENT_QUOTES
                        );
                        ?>" +
                    "?action=get_slots" +
                    "&computer=" +
                    encodeURIComponent(
                        selectedComputer
                    ) +
                    "&date=" +
                    encodeURIComponent(
                        selectedDate
                    ) +
                    "&duration=" +
                    encodeURIComponent(
                        selectedDuration
                    );


                const response =
                    await fetch(
                        url, {
                            method: "GET",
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

                    throw new Error(
                        data.message ||
                        "Unable to load availability."
                    );
                }


                /* =================================================
                   BOOKED TIMES
                   ================================================= */

                if (
                    data.booked &&
                    data.booked.length > 0
                ) {

                    bookedTimesContainer.innerHTML =
                        data.booked
                        .map(
                            booking => {

                                return `
                                <div class="booked-time-item">

                                    <span class="booked-icon">

                                        <i
                                            class="fa-solid fa-lock"
                                        ></i>

                                    </span>

                                    <div>

                                        <strong>
                                            ${booking.start_display}
                                            -
                                            ${booking.end_display}
                                        </strong>

                                        <small>
                                            Already booked
                                        </small>

                                    </div>

                                </div>
                            `;
                            }
                        )
                        .join("");

                } else {

                    bookedTimesContainer.innerHTML = `

                <div class="no-bookings">

                    <i
                        class="fa-solid fa-circle-check"
                    ></i>

                    No bookings for this date

                </div>

            `;
                }


                /* =================================================
                   AVAILABLE SLOTS
                   ================================================= */

                if (
                    data.available &&
                    data.available.length > 0
                ) {

                    availableSlotsContainer.innerHTML =
                        data.available
                        .map(
                            slot => {

                                return `

                                <button
                                    type="button"
                                    class="available-slot"
                                    data-time="${slot.start}"
                                >

                                    <span class="slot-icon">

                                        <i
                                            class="fa-solid fa-clock"
                                        ></i>

                                    </span>


                                    <span
                                        class="available-slot-content"
                                    >

                                        <strong>
                                            ${slot.display}
                                        </strong>

                                        <small>
                                            Available
                                        </small>

                                    </span>


                                    <i
                                        class="fa-solid fa-arrow-right slot-arrow"
                                    ></i>

                                </button>

                            `;
                            }
                        )
                        .join("");


                    /* -------------------------------------------------
                       SLOT CLICK
                       ------------------------------------------------- */

                    document
                        .querySelectorAll(
                            ".available-slot"
                        )
                        .forEach(
                            slot => {

                                slot.addEventListener(
                                    "click",
                                    function() {

                                        document
                                            .querySelectorAll(
                                                ".available-slot"
                                            )
                                            .forEach(
                                                item => {

                                                    item.classList.remove(
                                                        "selected"
                                                    );
                                                }
                                            );


                                        this.classList.add(
                                            "selected"
                                        );


                                        startTime.value =
                                            this.dataset.time;


                                        updateBookingSummary();


                                        availabilityMessage.innerHTML = `

                                    <i
                                        class="fa-solid fa-circle-check"
                                    ></i>

                                    Time selected:
                                    <strong>
                                        ${this
                                            .querySelector(
                                                "strong"
                                            )
                                            .textContent}
                                    </strong>

                                `;


                                        availabilityMessage.className =
                                            "availability-message success";


                                        startTime.scrollIntoView({
                                            behavior: "smooth",
                                            block: "center"
                                        });

                                    }
                                );

                            }
                        );


                } else {

                    availableSlotsContainer.innerHTML = `

                <div class="no-available">

                    <i
                        class="fa-solid fa-calendar-xmark"
                    ></i>

                    <strong>
                        No available time slots
                    </strong>

                    <span>

                        This computer is fully booked
                        for the selected duration.

                    </span>

                </div>

            `;


                    startTime.value =
                        "";


                    updateBookingSummary();


                    availabilityMessage.innerHTML = `

                <i
                    class="fa-solid fa-triangle-exclamation"
                ></i>

                No ${selectedDuration}-hour slots
                are available on this date.

            `;


                    availabilityMessage.className =
                        "availability-message warning";
                }


            } catch (error) {

                console.error(
                    "Availability Error:",
                    error
                );


                bookedTimesContainer.innerHTML = `

            <div class="availability-error">

                <i
                    class="fa-solid fa-triangle-exclamation"
                ></i>

                Unable to check booked times.

            </div>

        `;


                availableSlotsContainer.innerHTML = `

            <div class="availability-error">

                <i
                    class="fa-solid fa-triangle-exclamation"
                ></i>

                Unable to load available slots.
                Please try again.

            </div>

        `;


                availabilityMessage.innerHTML = `

            <i
                class="fa-solid fa-triangle-exclamation"
            ></i>

            Availability service could not be loaded.

        `;


                availabilityMessage.className =
                    "availability-message warning";
            }
        }


        /* =========================================================
           DATE CHANGE
           ========================================================= */

        bookingDate.addEventListener(
            "change",
            function() {

                startTime.value =
                    "";

                updateBookingSummary();

                loadAvailability();
            }
        );


        /* =========================================================
           DURATION CHANGE
           ========================================================= */

        durationInputs.forEach(
            input => {

                input.addEventListener(
                    "change",
                    function() {

                        startTime.value =
                            "";

                        updateBookingSummary();

                        loadAvailability();

                    }
                );

            }
        );


        /* =========================================================
           OPEN CONFIRMATION
           ========================================================= */

        openConfirm.addEventListener(
            "click",
            function() {

                if (
                    !bookingForm.checkValidity()
                ) {

                    bookingForm.reportValidity();

                    return;
                }


                if (!startTime.value) {

                    alert(
                        "Please select an available time slot."
                    );

                    return;
                }


                if (!terms.checked) {

                    alert(
                        "Please agree to the booking rules."
                    );

                    return;
                }


                updateBookingSummary();


                confirmModal.classList.add(
                    "show"
                );


                document.body.classList.add(
                    "modal-open"
                );

            }
        );


        /* =========================================================
           CLOSE CONFIRMATION
           ========================================================= */

        function closeConfirmation() {

            confirmModal.classList.remove(
                "show"
            );

            document.body.classList.remove(
                "modal-open"
            );
        }


        closeConfirm.addEventListener(
            "click",
            closeConfirmation
        );


        cancelConfirm.addEventListener(
            "click",
            closeConfirmation
        );


        /* =========================================================
           OUTSIDE CLICK
           ========================================================= */

        confirmModal.addEventListener(
            "click",
            function(event) {

                if (
                    event.target ===
                    confirmModal
                ) {

                    closeConfirmation();
                }

            }
        );


        /* =========================================================
           ESC
           ========================================================= */

        document.addEventListener(
            "keydown",
            function(event) {

                if (
                    event.key === "Escape"
                ) {

                    closeConfirmation();
                }

            }
        );


        /* =========================================================
           FINAL BOOKING
           ========================================================= */

        finalBook.addEventListener(
            "click",
            function() {

                if (!startTime.value) {

                    alert(
                        "Please select an available time slot."
                    );

                    return;
                }


                finalBook.disabled =
                    true;


                finalBook.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';


                bookingForm.submit();

            }
        );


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


        /* =========================================================
           SUCCESS POPUP
           ========================================================= */

        <?php
        if (!empty($successMessage)):
        ?>

            window.addEventListener(
                "load",
                function() {

                    const popup =
                        document.getElementById(
                            "successPopup"
                        );


                    if (popup) {

                        popup.classList.add(
                            "show"
                        );

                        document.body.classList.add(
                            "modal-open"
                        );

                    }

                }
            );

        <?php
        endif;
        ?>


        /* =========================================================
           INITIAL
           ========================================================= */

        updateBookingSummary();

        loadAvailability();
    </script>


</body>

</html>