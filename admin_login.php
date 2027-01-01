<?php

session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === "neocyber_admin" && $password === "admin@182526") {

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        header("Location: admin_dashboard.php");
        exit();

    } else {

        $error = "Invalid username or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | NeoCyber</title>

    <link rel="stylesheet"
          href="admin_login.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>


<!-- ================= TOP HEADER ================= -->

<header class="admin-header">

    <div class="admin-brand">

        <div class="admin-brand-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <div>
            <h2>NEOCYBER</h2>
            <span>ADMINISTRATOR</span>
        </div>

    </div>


    <div class="secure-badge">

        <i class="fa-solid fa-lock"></i>

        <span>SECURE ACCESS</span>

    </div>

</header>



<!-- ================= MAIN ================= -->

<main class="admin-main">


    <!-- SECURITY ICON -->

    <div class="security-wrapper">

        <div class="security-ring">

            <div class="security-icon">

                <i class="fa-solid fa-user-shield"></i>

            </div>

        </div>

    </div>



    <!-- LOGIN CONSOLE -->

    <section class="login-console">


        <div class="console-top">

            <div>

                <span class="console-label">
                    ADMIN CONTROL
                </span>

                <h1>
                    Welcome Back,
                    <span>Administrator</span>
                </h1>

            </div>

            <div class="console-status">

                <span class="status-dot"></span>

                SYSTEM ONLINE

            </div>

        </div>


        <div class="console-line"></div>


        <p class="login-description">

            Authorized personnel only.
            Enter your administrator credentials
            to access the NeoCyber control panel.

        </p>


        <!-- ERROR MESSAGE -->

        <?php if ($error != "") { ?>

            <div class="error-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <?php echo $error; ?>

            </div>

        <?php } ?>


        <!-- LOGIN FORM -->

        <form method="POST"
              action="">


            <!-- USERNAME -->

            <div class="input-group">

                <label>
                    ADMIN USERNAME
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Enter admin username"
                        required
                        autocomplete="username">

                </div>

            </div>



            <!-- PASSWORD -->

            <div class="input-group">

                <label>
                    ADMIN PASSWORD
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-key"></i>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter admin password"
                        required
                        autocomplete="current-password">

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()">

                        <i class="fa-solid fa-eye"
                           id="eyeIcon"></i>

                    </button>

                </div>

            </div>



            <!-- LOGIN BUTTON -->

            <button type="submit"
                    class="admin-login-btn">

                <span>
                    ACCESS CONTROL PANEL
                </span>

                <i class="fa-solid fa-arrow-right"></i>

            </button>


        </form>


        <!-- SECURITY MESSAGE -->

        <div class="security-message">

            <i class="fa-solid fa-shield-halved"></i>

            <div>

                <strong>Protected Area</strong>

                <p>
                    Unauthorized access is prohibited.
                </p>

            </div>

        </div>


    </section>


</main>



<!-- ================= BOTTOM SYSTEM STATUS ================= -->

<footer class="system-status">


    <div class="status-item">

        <span class="status-light"></span>

        <span>SERVER</span>

        <strong>ONLINE</strong>

    </div>


    <div class="status-item">

        <i class="fa-solid fa-database"></i>

        <span>DATABASE</span>

        <strong>CONNECTED</strong>

    </div>


    <div class="status-item">

        <i class="fa-solid fa-shield-halved"></i>

        <span>SECURITY</span>

        <strong>ACTIVE</strong>

    </div>


    <div class="status-item copyright">

        © 2026 NeoCyber Admin System

    </div>


</footer>



<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const eyeIcon =
        document.getElementById("eyeIcon");


    if (password.type === "password") {

        password.type = "text";

        eyeIcon.classList.remove("fa-eye");

        eyeIcon.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        eyeIcon.classList.remove("fa-eye-slash");

        eyeIcon.classList.add("fa-eye");

    }

}

</script>


</body>
</html>