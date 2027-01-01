<?php

session_start();

if (
    empty($_SESSION["payment_success"]) ||
    $_SESSION["payment_success"] !== true
) {

    header(
        "Location: book_computer.php"
    );

    exit;
}


$paymentNumber =
    $_SESSION["payment_number"]
    ?? "";

$paymentMethod =
    $_SESSION["payment_method"]
    ?? "";

$paymentStatus =
    $_SESSION["payment_status"]
    ?? "Pending";

$bookingNumber =
    $_SESSION["booking_number"]
    ?? "";

$amount =
    (float)(
        $_SESSION["payment_amount"]
        ?? 0
    );


$isPaid =
    $paymentStatus === "Paid";


/*
 * Prevent refreshing this page from showing
 * the same payment result forever.
 */

unset(
    $_SESSION["payment_success"],
    $_SESSION["payment_number"],
    $_SESSION["payment_method"],
    $_SESSION["payment_status"],
    $_SESSION["booking_number"],
    $_SESSION["payment_amount"]
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

```
<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    <?php
    echo $isPaid
        ? "Payment Successful"
        : "Booking Reserved";
    ?>
    | NeoCyber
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
```

</head>

<body>

<div class="nc-success-page">

```
<div class="nc-success-card">

    <div class="nc-success-icon">

        <i class="fa-solid fa-check"></i>

    </div>


    <span class="nc-success-label">

        <?php
        echo $isPaid
            ? "PAYMENT SUCCESSFUL"
            : "BOOKING RESERVED";
        ?>

    </span>


    <h1>

        <?php
        echo $isPaid
            ? "You're All Set!"
            : "Booking Confirmed!";
        ?>

    </h1>


    <p>

        <?php

        if ($isPaid) {

            echo
                "Your payment has been recorded successfully. Your computer session is confirmed.";

        } else {

            echo
                "Your computer has been reserved. Please complete the payment according to your selected payment method.";

        }

        ?>

    </p>


    <div class="nc-success-details">

        <div>

            <span>
                Booking Number
            </span>

            <strong>
                <?php
                echo htmlspecialchars(
                    $bookingNumber
                );
                ?>
            </strong>

        </div>


        <div>

            <span>
                Payment Number
            </span>

            <strong>
                <?php
                echo htmlspecialchars(
                    $paymentNumber
                );
                ?>
            </strong>

        </div>


        <div>

            <span>
                Payment Method
            </span>

            <strong>
                <?php
                echo htmlspecialchars(
                    $paymentMethod
                );
                ?>
            </strong>

        </div>


        <div>

            <span>
                Payment Status
            </span>

            <strong class="<?php
                echo $isPaid
                    ? "paid"
                    : "pending";
            ?>">

                <?php
                echo htmlspecialchars(
                    $paymentStatus
                );
                ?>

            </strong>

        </div>


        <div class="nc-success-amount">

            <span>
                Amount
            </span>

            <strong>
                ₹<?php
                echo number_format(
                    $amount
                );
                ?>
            </strong>

        </div>

    </div>


    <div class="nc-success-actions">

        <a
            href="booking_history.php"
            class="nc-primary-success"
        >

            <i class="fa-solid fa-clock-rotate-left"></i>

            View My Bookings

        </a>


        <a
            href="book_computer.php"
            class="nc-secondary-success"
        >

            <i class="fa-solid fa-computer"></i>

            Book Another Computer

        </a>

    </div>

</div>
```

</div>

<script>

const theme =
    localStorage.getItem(
        "neoTheme"
    );

if (theme === "light") {

    document.body.classList.add(
        "light-mode"
    );

}

</script>

</body>

</html>
