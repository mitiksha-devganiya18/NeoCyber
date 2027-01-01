<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "login_system"
    );

    if (!$conn) {
        die("Database Connection Failed: " . mysqli_connect_error());
    }

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($password)) {

        $message = "Please enter username and password.";

    } else {

        $sql = "SELECT fname, lname, username, email, phone, password
                FROM register
                WHERE username = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            die("SQL Prepare Failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {

            $user = mysqli_fetch_assoc($result);

            if ($password === $user["password"]) {
                
    // Save the registered user in users table after login
    $checkSql = "SELECT id FROM users WHERE username = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);

    mysqli_stmt_bind_param($checkStmt, "s", $username);
    mysqli_stmt_execute($checkStmt);

    $checkResult = mysqli_stmt_get_result($checkStmt);

    // Insert only if this user does not already exist
    if (mysqli_num_rows($checkResult) === 0) {

        $insertSql = "INSERT INTO users
            (fname, lname, username, email, Phoneno, password)
            VALUES (?, ?, ?, ?, ?, ?)";

        $insertStmt = mysqli_prepare($conn, $insertSql);

        mysqli_stmt_bind_param(
            $insertStmt,
            "ssssss",
            $user["fname"],
            $user["lname"],
            $user["username"],
            $user["email"],
            $user["phone"],
            $user["password"]
        );

        if (!mysqli_stmt_execute($insertStmt)) {
            die("User insert failed: " .
                mysqli_stmt_error($insertStmt));
        }

        mysqli_stmt_close($insertStmt);
    }

    mysqli_stmt_close($checkStmt);

    // Keep your existing session and redirect code below


                // Store complete user information in session
                $_SESSION["username"] = $user["username"];
                $_SESSION["fname"] = $user["fname"];
                $_SESSION["lname"] = $user["lname"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["phone"] = $user["phone"];

                // If user came from Book Computer, return there
                $redirect = $_SESSION["redirect_after_login"]
                    ?? "book_computer.php";

                unset($_SESSION["redirect_after_login"]);

                header("Location: " . $redirect);
                exit();

            } else {

                $message = "Incorrect username or password.";
            }

        } else {

            $message = "Incorrect username or password.";
        }

        mysqli_stmt_close($stmt);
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

    <title>Login | NeoCyber</title>

    <link rel="stylesheet"
          href="new_login.css">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>


<body>


<!-- ================= NAVBAR ================= -->

<header class="login-navbar">

    <a href="index.php" class="login-logo">

        <i class="fa-solid fa-computer"></i>

        <span>
            Neo<span>Cyber</span>
        </span>

    </a>


    <div class="login-nav-right">

        <a href="new_homepage.php" class="back-home">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Home
        </a>


        <button
            class="theme-toggle"
            id="themeToggle">

            <i class="fa-solid fa-moon"></i>

        </button>

    </div>

</header>



<!-- ================= MAIN LOGIN ================= -->

<main class="login-page">


    <!-- LEFT SECTION -->

    <section class="login-intro">


        <div class="intro-content">


            <div class="intro-badge">

                <i class="fa-solid fa-shield-halved"></i>

                SECURE DIGITAL ACCESS

            </div>


            <h1>
                Welcome Back to
                <span>NeoCyber</span>
            </h1>


            <p>

                Login to manage your account,
                book computers and access
                NeoCyber's digital services.

            </p>


            <!-- FEATURES -->

            <div class="intro-features">


                <div class="intro-feature">

                    <div class="feature-icon">
                        <i class="fa-solid fa-desktop"></i>
                    </div>

                    <div>

                        <h3>
                            Computer Booking
                        </h3>

                        <p>
                            Reserve your preferred
                            computer easily.
                        </p>

                    </div>

                </div>


                <div class="intro-feature">

                    <div class="feature-icon">
                        <i class="fa-solid fa-wifi"></i>
                    </div>

                    <div>

                        <h3>
                            High-Speed Internet
                        </h3>

                        <p>
                            Stay connected with
                            reliable internet.
                        </p>

                    </div>

                </div>


                <div class="intro-feature">

                    <div class="feature-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <div>

                        <h3>
                            Secure Environment
                        </h3>

                        <p>
                            Your account and data
                            stay protected.
                        </p>

                    </div>

                </div>


            </div>


        </div>


        <!-- DECORATION -->

        <div class="cyber-decoration">

            <div class="circle circle-one"></div>

            <div class="circle circle-two"></div>

            <div class="circle circle-three"></div>


            <div class="decoration-icon">

                <i class="fa-solid fa-network-wired"></i>

            </div>

        </div>


    </section>



    <!-- RIGHT LOGIN CARD -->

    <section class="login-section">


        <div class="login-card">


            <div class="login-card-header">

                <div class="login-icon">

                    <i class="fa-solid fa-right-to-bracket"></i>

                </div>


                <h2>
                    Login
                </h2>


                <p>
                    Sign in to your NeoCyber account
                </p>

            </div>



            <!-- ERROR / SUCCESS MESSAGE -->

            <?php if (!empty($message)) { ?>

                <div class="login-message">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php } ?>



            <!-- LOGIN FORM -->

            <form
                action=""
                method="POST"
                class="login-form">


                <!-- USERNAME -->

                <div class="input-group">

                    <label for="username">

                        Username

                    </label>


                    <div class="input-box">

                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Enter your username"
                            autocomplete="username"
                            required>

                    </div>

                </div>



                <!-- PASSWORD -->

                <div class="input-group">

                    <div class="password-label">

                        <label for="password">
                            Password
                        </label>

                        <a href="#">
                            Forgot Password?
                        </a>

                    </div>


                    <div class="input-box">

                        <i class="fa-solid fa-lock"></i>


                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>


                        <button
                            type="button"
                            class="show-password"
                            id="showPassword">

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </div>

                </div>



                <!-- REMEMBER -->

                <div class="remember-row">

                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember">

                        <span>
                            Remember me
                        </span>

                    </label>

                </div>



                <!-- LOGIN BUTTON -->

              <button
    type="submit"
    class="login-button">

    <span>
        Login to NeoCyber
    </span>

    <i class="fa-solid fa-arrow-right"></i>

</button>


            </form>



            <!-- DIVIDER -->

            <div class="divider">

                <span>OR</span>

            </div>



            <!-- REGISTER -->

            <div class="register-area">

                <p>
                    Don't have an account?
                </p>


                <a href="new_register.php">

                    Create an Account

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <!-- SECURITY -->

            <div class="secure-note">

                <i class="fa-solid fa-shield-halved"></i>

                <span>
                    Your login information is securely protected.
                </span>

            </div>


        </div>


    </section>


</main>



<!-- ================= JAVASCRIPT ================= -->

<script>


/* PASSWORD SHOW / HIDE */

const showPassword =
    document.getElementById("showPassword");

const password =
    document.getElementById("password");


showPassword.addEventListener("click", function () {

    if (password.type === "password") {

        password.type = "text";

        this.innerHTML =
            '<i class="fa-solid fa-eye-slash"></i>';

    } else {

        password.type = "password";

        this.innerHTML =
            '<i class="fa-solid fa-eye"></i>';

    }

});



/* DARK / LIGHT MODE */

const themeToggle =
    document.getElementById("themeToggle");


themeToggle.addEventListener("click", function () {

    document.body.classList.toggle("light-mode");


    if (
        document.body.classList.contains("light-mode")
    ) {

        this.innerHTML =
            '<i class="fa-solid fa-sun"></i>';

        localStorage.setItem(
            "neoTheme",
            "light"
        );

    } else {

        this.innerHTML =
            '<i class="fa-solid fa-moon"></i>';

        localStorage.setItem(
            "neoTheme",
            "dark"
        );

    }

});



/* REMEMBER THEME */

const savedTheme =
    localStorage.getItem("neoTheme");


if (savedTheme === "light") {

    document.body.classList.add("light-mode");

    themeToggle.innerHTML =
        '<i class="fa-solid fa-sun"></i>';

}


</script>


</body>

</html>