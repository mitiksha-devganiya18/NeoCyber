<?php

session_start();

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "login_system"
    );

    if (!$conn) {
        die("Database Connection Failed: " . mysqli_connect_error());
    }

    $firstName = trim($_POST["firstName"]);
    $lastName = trim($_POST["lastName"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];


    /* ================= VALIDATION ================= */

    if (
        empty($firstName) ||
        empty($lastName) ||
        empty($username) ||
        empty($email) ||
        empty($phone) ||
        empty($password) ||
        empty($confirmPassword)
    ) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    }

    elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";
        $messageType = "error";

    }

    elseif (strlen($password) < 4) {

        $message = "Password must contain at least 4 characters.";
        $messageType = "error";

    }

    else {

        /* ================= CHECK USERNAME ================= */

        $checkSql = "SELECT username
                     FROM register
                     WHERE username = ?";

        $checkStmt = mysqli_prepare($conn, $checkSql);

        mysqli_stmt_bind_param(
            $checkStmt,
            "s",
            $username
        );

        mysqli_stmt_execute($checkStmt);

        $checkResult = mysqli_stmt_get_result($checkStmt);


        if (mysqli_num_rows($checkResult) > 0) {

            $message = "Username already exists.";
            $messageType = "error";

        }

        else {

            /* ================= INSERT DATA ================= */

            $sql = "INSERT INTO register
                    (fname, lname, username, email, phone, password)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $firstName,
                $lastName,
                $username,
                $email,
                $phone,
                $password
            );


            if (mysqli_stmt_execute($stmt)) {

                $message = "Registration successful! You can now login.";
                $messageType = "success";

            }

            else {

                $message = "Registration failed: " . mysqli_error($conn);
                $messageType = "error";

            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($checkStmt);
    }

    mysqli_close($conn);
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | NeoCyber</title>


    <link rel="stylesheet"
          href="new_register.css">


    <!-- FONT AWESOME -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>


<body>


<!-- =================================================
     NAVBAR
================================================= -->

<header class="register-navbar">


    <!-- LOGO -->

    <a href="index.php"
       class="register-logo">

        <i class="fa-solid fa-computer"></i>

        <span>
            Neo<span>Cyber</span>
        </span>

    </a>


    <!-- NAV RIGHT -->

    <div class="register-nav-right">


        <a href="new_homepage.php"
           class="back-home">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Home

        </a>


        <button
            type="button"
            class="theme-toggle"
            id="themeToggle">

            <i class="fa-solid fa-moon"></i>

        </button>


    </div>


</header>



<!-- =================================================
     REGISTER PAGE
================================================= -->

<main class="register-page">


    <!-- =================================================
         LEFT INFORMATION SECTION
    ================================================= -->

    <section class="register-intro">


        <div class="intro-content">


            <div class="intro-badge">

                <i class="fa-solid fa-user-plus"></i>

                JOIN NEOCYBER

            </div>


            <h1>

                Create Your

                <span>NeoCyber</span>

                Account

            </h1>


            <p>

                Join NeoCyber and enjoy a smarter
                digital workspace. Create your account
                and start booking computers with ease.

            </p>



            <!-- FEATURES -->

            <div class="intro-features">


                <div class="intro-feature">


                    <div class="feature-icon">

                        <i class="fa-solid fa-desktop"></i>

                    </div>


                    <div>

                        <h3>
                            Easy Computer Booking
                        </h3>

                        <p>
                            Book your preferred computer
                            quickly and easily.
                        </p>

                    </div>


                </div>



                <div class="intro-feature">


                    <div class="feature-icon">

                        <i class="fa-solid fa-bolt"></i>

                    </div>


                    <div>

                        <h3>
                            Fast Digital Services
                        </h3>

                        <p>
                            Access NeoCyber services
                            from one place.
                        </p>

                    </div>


                </div>



                <div class="intro-feature">


                    <div class="feature-icon">

                        <i class="fa-solid fa-users"></i>

                    </div>


                    <div>

                        <h3>
                            Connected Community
                        </h3>

                        <p>
                            Become part of the NeoCyber
                            digital community.
                        </p>

                    </div>


                </div>


            </div>


        </div>



        <!-- DECORATIVE CIRCLES -->

        <div class="cyber-decoration">


            <div class="circle circle-one"></div>

            <div class="circle circle-two"></div>

            <div class="circle circle-three"></div>


            <div class="decoration-icon">

                <i class="fa-solid fa-user-astronaut"></i>

            </div>


        </div>


    </section>



    <!-- =================================================
         REGISTER FORM SECTION
    ================================================= -->

    <section class="register-section">


        <div class="register-card">


            <!-- HEADER -->

            <div class="register-card-header">


                <div class="register-icon">

                    <i class="fa-solid fa-user-plus"></i>

                </div>


                <h2>
                    Create Account
                </h2>


                <p>
                    Register your NeoCyber account
                </p>


            </div>



            <!-- MESSAGE -->

            <?php if (!empty($message)) { ?>

                <div class="register-message
                    <?php echo $messageType; ?>">

                    <?php if ($messageType == "success") { ?>

                        <i class="fa-solid fa-circle-check"></i>

                    <?php } else { ?>

                        <i class="fa-solid fa-circle-exclamation"></i>

                    <?php } ?>


                    <span>

                        <?php
                        echo htmlspecialchars($message);
                        ?>

                    </span>

                </div>

            <?php } ?>



            <!-- FORM -->

            <form
                action=""
                method="POST"
                class="register-form"
                id="registerForm">


                <!-- FIRST + LAST NAME -->

                <div class="two-column">


                    <div class="input-group">

                        <label for="firstName">
                            First Name
                        </label>


                        <div class="input-box">

                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                id="firstName"
                                name="firstName"
                                placeholder="First name"
                                required>

                        </div>

                    </div>



                    <div class="input-group">

                        <label for="lastName">
                            Last Name
                        </label>


                        <div class="input-box">

                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                id="lastName"
                                name="lastName"
                                placeholder="Last name"
                                required>

                        </div>

                    </div>


                </div>



                <!-- USERNAME -->

                <div class="input-group">


                    <label for="username">
                        Username
                    </label>


                    <div class="input-box">

                        <i class="fa-solid fa-at"></i>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Choose a username"
                            required>

                    </div>


                </div>



                <!-- EMAIL -->

                <div class="input-group">


                    <label for="email">
                        Email Address
                    </label>


                    <div class="input-box">

                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            required>

                    </div>


                </div>
                <div class="input-group">

    <label for="phone">
        Phone Number
    </label>

    <div class="input-box">

        <i class="fa-solid fa-phone"></i>

        <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="Enter phone number"
            required>

    </div>

</div>



                <!-- PASSWORD -->

                <div class="two-column">


                    <div class="input-group">


                        <label for="password">
                            Password
                        </label>


                        <div class="input-box">

                            <i class="fa-solid fa-lock"></i>


                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                required>


                            <button
                                type="button"
                                class="show-password"
                                id="showPassword">

                                <i class="fa-solid fa-eye"></i>

                            </button>


                        </div>


                    </div>



                    <!-- CONFIRM PASSWORD -->

                    <div class="input-group">


                        <label for="confirmPassword">
                            Confirm Password
                        </label>


                        <div class="input-box">

                            <i class="fa-solid fa-lock"></i>


                            <input
                                type="password"
                                id="confirmPassword"
                                name="confirmPassword"
                                placeholder="Confirm password"
                                required>


                            <button
                                type="button"
                                class="show-password"
                                id="showConfirmPassword">

                                <i class="fa-solid fa-eye"></i>

                            </button>


                        </div>


                    </div>


                </div>



                <!-- TERMS -->

                <label class="terms">


                    <input
                        type="checkbox"
                        id="terms"
                        required>


                    <span>

                        I agree to the
                        <a href="#">
                            Terms & Conditions
                        </a>

                        and
                        <a href="#">
                            Privacy Policy
                        </a>

                    </span>


                </label>



                <!-- REGISTER BUTTON -->

                <button
                    type="submit"
                    class="register-button"
                    href="book_computer.php">

                    
                    <span>
                        Book Computer
                    </span>


                    <i class="fa-solid fa-arrow-right"></i>


                </button>


            </form>



            <!-- LOGIN -->

            <div class="login-link">


                <p>
                    Already have an account?
                </p>


                <a href="new_login.php">

                    Login to NeoCyber

                    <i class="fa-solid fa-arrow-right"></i>

                </a>


            </div>



            <!-- SECURITY -->

            <div class="secure-note">

                <i class="fa-solid fa-shield-halved"></i>

                <span>
                    Your account information is securely stored.
                </span>

            </div>


        </div>


    </section>


</main>



<!-- =================================================
     JAVASCRIPT
================================================= -->

<script>


/* =================================================
   SHOW PASSWORD
================================================= */

const showPassword =
    document.getElementById("showPassword");

const password =
    document.getElementById("password");


showPassword.addEventListener(
    "click",
    function () {

        if (password.type === "password") {

            password.type = "text";

            this.innerHTML =
                '<i class="fa-solid fa-eye-slash"></i>';

        }

        else {

            password.type = "password";

            this.innerHTML =
                '<i class="fa-solid fa-eye"></i>';

        }

    }
);



/* =================================================
   SHOW CONFIRM PASSWORD
================================================= */

const showConfirmPassword =
    document.getElementById("showConfirmPassword");

const confirmPassword =
    document.getElementById("confirmPassword");


showConfirmPassword.addEventListener(
    "click",
    function () {

        if (confirmPassword.type === "password") {

            confirmPassword.type = "text";

            this.innerHTML =
                '<i class="fa-solid fa-eye-slash"></i>';

        }

        else {

            confirmPassword.type = "password";

            this.innerHTML =
                '<i class="fa-solid fa-eye"></i>';

        }

    }
);



/* =================================================
   PASSWORD MATCH CHECK
================================================= */

const registerForm =
    document.getElementById("registerForm");


registerForm.addEventListener(
    "submit",
    function (event) {

        if (
            password.value !==
            confirmPassword.value
        ) {

            event.preventDefault();

            alert("Passwords do not match.");

            confirmPassword.focus();

        }

    }
);



/* =================================================
   DARK / LIGHT MODE
================================================= */

const themeToggle =
    document.getElementById("themeToggle");


themeToggle.addEventListener(
    "click",
    function () {

        document.body.classList.toggle(
            "light-mode"
        );


        if (
            document.body.classList.contains(
                "light-mode"
            )
        ) {

            this.innerHTML =
                '<i class="fa-solid fa-sun"></i>';

            localStorage.setItem(
                "neoTheme",
                "light"
            );

        }

        else {

            this.innerHTML =
                '<i class="fa-solid fa-moon"></i>';

            localStorage.setItem(
                "neoTheme",
                "dark"
            );

        }

    }
);



/* =================================================
   REMEMBER THEME
================================================= */

const savedTheme =
    localStorage.getItem("neoTheme");


if (savedTheme === "light") {

    document.body.classList.add(
        "light-mode"
    );

    themeToggle.innerHTML =
        '<i class="fa-solid fa-sun"></i>';

}


</script>


</body>

</html>