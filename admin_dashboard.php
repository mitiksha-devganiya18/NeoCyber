<?php

session_start();

/* =====================================================
   ADMIN LOGIN CHECK
===================================================== */

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? "Admin";


/* =====================================================
   DATABASE CONNECTION
===================================================== */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "login_system"
);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
$users_table = "users";
/* =====================================================
   REAL-TIME DASHBOARD API
===================================================== */
/* =====================================================
   REAL-TIME DASHBOARD API
===================================================== */

if (isset($_GET['action']) && $_GET['action'] === 'dashboard_stats') {

    header('Content-Type: application/json; charset=utf-8');

    $data = [
        "total_computers" => 0,
        "available_computers" => 0,
        "computers_in_use" => 0,
        "out_of_service" => 0,
        "inactive_computers" => 0,
        "active_sessions" => 0,
        "todays_income" => 0,
        "todays_bookings" => 0,
        "pending_payments" => 0
    ];


    /* =================================================
       TOTAL CUSTOMERS
    ================================================= */

    $result = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM `$users_table`
    ");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["total_customers"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
       TOTAL COMPUTERS
    ================================================= */

    $result = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM cyber_computers
    ");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["total_computers"] = (int)($row["total"] ?? 0);
    }
    /* =================================================
   OUT OF SERVICE
   Under Maintenance PCs
================================================= */

    $result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_computers
    WHERE LOWER(TRIM(computer_status)) LIKE '%maintenance%'
");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["out_of_service"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
   INACTIVE COMPUTERS
================================================= */

    $result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_computers
    WHERE LOWER(TRIM(computer_status)) = 'inactive'
");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["inactive_computers"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
   COMPUTERS CURRENTLY IN USE
================================================= */

    $result = mysqli_query($conn, "
    SELECT COUNT(DISTINCT computer_name) AS total
    FROM cyber_bookings
    WHERE booking_date = CURDATE()
      AND booking_status = 'Confirmed'
      AND start_time <= CURTIME()
      AND ADDTIME(
            start_time,
            SEC_TO_TIME(duration_hours * 3600)
          ) > CURTIME()
");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["computers_in_use"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
   AVAILABLE COMPUTERS
   Active PCs - Currently In Use
================================================= */

    $result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_computers
    WHERE LOWER(TRIM(computer_status)) = 'active'
");

    $active_computers = 0;

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $active_computers = (int)($row["total"] ?? 0);
    }

    $data["available_computers"] = max(
        0,
        $active_computers - $data["computers_in_use"]
    );


    /* =================================================
       COMPUTERS CURRENTLY IN USE
    ================================================= */

    $result = mysqli_query($conn, "
        SELECT COUNT(DISTINCT computer_name) AS total
        FROM cyber_bookings
        WHERE booking_date = CURDATE()
          AND booking_status = 'Confirmed'
          AND start_time <= CURTIME()
          AND ADDTIME(
                start_time,
                SEC_TO_TIME(duration_hours * 3600)
              ) > CURTIME()
    ");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["computers_in_use"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
       TODAY'S BOOKINGS
    ================================================= */

    $result = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM cyber_bookings
        WHERE booking_date = CURDATE()
          AND booking_status <> 'Cancelled'
    ");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["todays_bookings"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
       PENDING PAYMENTS
    ================================================= */

    $result = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM cyber_bookings
        WHERE LOWER(TRIM(payment_status)) IN ('pending', 'unpaid')
          AND booking_status <> 'Cancelled'
    ");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["pending_payments"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
       TODAY'S INCOME
    ================================================= */

    $result = mysqli_query($conn, "
        SELECT COALESCE(SUM(total_amount), 0) AS income
        FROM cyber_bookings
        WHERE booking_date = CURDATE()
          AND LOWER(TRIM(payment_status)) = 'paid'
          AND booking_status <> 'Cancelled'
    ");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["todays_income"] = (float)($row["income"] ?? 0);
    }


    /* =================================================
       ACTIVE SESSIONS
    ================================================= */

    $result = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM cyber_bookings
        WHERE booking_date = CURDATE()
          AND booking_status = 'Confirmed'
          AND start_time <= CURTIME()
          AND ADDTIME(
                start_time,
                SEC_TO_TIME(duration_hours * 3600)
              ) > CURTIME()
    ");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $data["active_sessions"] = (int)($row["total"] ?? 0);
    }


    /* =================================================
       RETURN DATA TO JAVASCRIPT
    ================================================= */

    echo json_encode($data);
    exit();
}
/* =====================================================
   DASHBOARD DATA
   REAL DATA FROM EXISTING DATABASE
   ===================================================== */


/* =====================================================
   DEFAULT DASHBOARD VALUES
===================================================== */

$total_customers = 0;

$total_computers = 0;

$available_computers = 0;

$computers_in_use = 0;

$out_of_service = 0;

$inactive_computers = 0;

$active_sessions = 0;

$todays_income = 0;

$todays_bookings = 0;

$pending_payments = 0;


/* =====================================================
   TOTAL CUSTOMERS
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM `$users_table`
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $total_customers = (int)($row['total'] ?? 0);
}


/* =====================================================
   TOTAL COMPUTERS
   Counts all PCs from cyber_computers
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_computers
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $total_computers = (int)($row['total'] ?? 0);
}


/* =====================================================
   OUT OF SERVICE
   Under Maintenance PCs
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_computers
    WHERE LOWER(TRIM(computer_status)) = 'under maintenance'
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $out_of_service = (int)($row['total'] ?? 0);
}


/* =====================================================
   INACTIVE COMPUTERS
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_computers
    WHERE LOWER(TRIM(computer_status)) = 'inactive'
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $inactive_computers = (int)($row['total'] ?? 0);
}


/* =====================================================
   COMPUTERS CURRENTLY IN USE
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(DISTINCT computer_name) AS total
    FROM cyber_bookings
    WHERE booking_date = CURDATE()
      AND booking_status = 'Confirmed'
      AND start_time <= CURTIME()
      AND ADDTIME(
            start_time,
            SEC_TO_TIME(duration_hours * 3600)
          ) > CURTIME()
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $computers_in_use = (int)($row['total'] ?? 0);
}

/* =====================================================
   AVAILABLE COMPUTERS
   Active PCs - Currently In Use
===================================================== */

$active_computers = 0;

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_computers
    WHERE LOWER(TRIM(computer_status)) = 'active'
");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $active_computers = (int)($row['total'] ?? 0);
}

$available_computers = max(
    0,
    $active_computers - $computers_in_use
);

/* =====================================================
   TODAY'S BOOKINGS
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_bookings
    WHERE booking_date = CURDATE()
      AND booking_status <> 'Cancelled'
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $todays_bookings = (int)($row['total'] ?? 0);
}


/* =====================================================
   PENDING PAYMENTS

   Includes:
   Pending
   Unpaid

   Excludes:
   Cancelled bookings
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_bookings
    WHERE LOWER(TRIM(payment_status)) IN ('pending', 'unpaid')
      AND booking_status <> 'Cancelled'
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $pending_payments = (int)($row['total'] ?? 0);
}


/* =====================================================
   TODAY'S INCOME

   Only Paid bookings
   Only today's bookings
   Cancelled bookings excluded
===================================================== */

$result = mysqli_query($conn, "
    SELECT COALESCE(SUM(total_amount), 0) AS income
    FROM cyber_bookings
    WHERE booking_date = CURDATE()
      AND LOWER(TRIM(payment_status)) = 'paid'
      AND booking_status <> 'Cancelled'
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $todays_income = (float)($row['income'] ?? 0);
}


/* =====================================================
   ACTIVE SESSIONS
===================================================== */

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM cyber_bookings
    WHERE booking_date = CURDATE()
      AND booking_status = 'Confirmed'
      AND start_time <= CURTIME()
      AND ADDTIME(
            start_time,
            SEC_TO_TIME(duration_hours * 3600)
          ) > CURTIME()
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $active_sessions = (int)($row['total'] ?? 0);
}

/* =====================================================
   RECENT CUSTOMERS FROM DATABASE
===================================================== */

$recent_customers = [];

$user_query = "
    SELECT
        fname,
        lname,
        username,
        email,
        phoneno
    FROM `$users_table`
    ORDER BY fname ASC
    LIMIT 5
";

$user_result = mysqli_query($conn, $user_query);

if ($user_result) {

    while ($user = mysqli_fetch_assoc($user_result)) {
        $recent_customers[] = $user;
    }
}


/* =====================================================
   LOGOUT
===================================================== */

if (isset($_GET['logout'])) {

    session_unset();
    session_destroy();

    mysqli_close($conn);

    header("Location: admin_login.php");
    exit();
}

?>
<?php include 'admin_sidebar.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>NeoCyber | Admin Dashboard</title>

    <link rel="stylesheet"
        href="admin_dashboard.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>


<body>

    <!-- =====================================================
     MAIN CONTENT
===================================================== -->

    <main class="main-content">


        <!-- ================= TOP HEADER ================= -->

        <header class="dashboard-header">

            <div class="header-left">

                <button class="mobile-menu"
                    onclick="toggleSidebar()">

                    <i class="fa-solid fa-bars"></i>

                </button>


                <div>

                    <span class="header-small">
                        ADMIN CONTROL
                    </span>

                    <h1>Dashboard</h1>

                </div>

            </div>


            <div class="header-right">

                <div class="notification" onclick="window.location.href='notification.php';">

                    <i class="fa-solid fa-bell"></i>

                    <span id="notificationCount">0</span>

                </div>


                <div class="admin-profile">

                    <div class="profile-icon">

                        <i class="fa-solid fa-user-shield"></i>

                    </div>

                    <div class="profile-info">

                        <strong>
                            <?php echo htmlspecialchars($admin_username); ?>
                        </strong>

                        <span>Administrator</span>

                    </div>

                    <i class="fa-solid fa-chevron-down profile-arrow"></i>

                </div>

            </div>

        </header>



        <!-- ================= DASHBOARD BODY ================= -->

        <section class="dashboard-body">


            <!-- ================= WELCOME ================= -->

            <div class="welcome-section">

                <div>

                    <span class="welcome-label">
                        NEOCYBER CONTROL CENTER
                    </span>

                    <h2>
                        Welcome back,
                        <span>
                            <?php echo htmlspecialchars($admin_username); ?>
                        </span>
                    </h2>

                    <p>
                        Here's what's happening with your cyber cafe today.
                    </p>

                </div>


                <div class="date-box">

                    <i class="fa-regular fa-calendar"></i>

                    <div>

                        <span>DATE</span>

                        <strong>
                            <?php echo date("d M Y"); ?>
                        </strong>

                    </div>

                </div>

            </div>



            <!-- =================================================
             STATISTICS CARDS
        ================================================== -->

            <div class="stats-grid">


                <!-- TOTAL CUSTOMERS -->

                <div class="stat-card customers">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <span class="stat-badge positive">
                            DATABASE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>TOTAL CUSTOMERS</span>

                        <h3 id="totalCustomers">
                            <?php echo $total_customers; ?>
                        </h3>

                        <small>
                            <i class="fa-solid fa-database"></i>
                            Registered customers
                        </small>

                    </div>

                </div>



                <!-- AVAILABLE COMPUTERS -->

                <div class="stat-card available">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-computer"></i>
                        </div>

                        <span class="stat-badge positive">
                            LIVE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>AVAILABLE COMPUTERS</span>

                        <h3 id="availableComputers">
                            <?php echo $available_computers; ?>
                        </h3>
                        <small>
                            <i class="fa-solid fa-circle-check"></i>
                            Active computers available for booking
                        </small>

                    </div>

                </div>



                <!-- COMPUTERS IN USE -->

                <div class="stat-card in-use">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-display"></i>
                        </div>

                        <span class="stat-badge warning">
                            LIVE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>COMPUTERS IN USE</span>

                        <h3 id="computersInUse">
                            <?php echo $computers_in_use; ?>
                        </h3>

                        <small>
                            <i class="fa-solid fa-clock"></i>
                            Currently running bookings
                        </small>

                    </div>

                </div>



                <!-- ACTIVE SESSIONS -->

                <div class="stat-card sessions">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-user-clock"></i>
                        </div>

                        <span class="stat-badge active">
                            LIVE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>ACTIVE SESSIONS</span>

                        <h3 id="activeSessions">
                            <?php echo $active_sessions; ?>
                        </h3>

                        <small>
                            <i class="fa-solid fa-bolt"></i>
                            Currently running bookings
                        </small>

                    </div>

                </div>



                <!-- TODAY'S INCOME -->

                <div class="stat-card income">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                        </div>

                        <span class="stat-badge positive">
                            LIVE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>TODAY'S INCOME</span>

                        <h3 id="todaysIncome">
                            ₹<?php echo number_format($todays_income); ?>
                        </h3>

                        <small>
                            <i class="fa-solid fa-database"></i>
                            Unpaid / pending bookings
                        </small>

                    </div>

                </div>



                <!-- TODAY'S BOOKINGS -->

                <div class="stat-card bookings">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>

                        <span class="stat-badge active">
                            LIVE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>TODAY'S BOOKINGS</span>

                        <h3 id="todaysBookings">
                            <?php echo $todays_bookings; ?>
                        </h3>

                        <small>
                            <i class="fa-solid fa-calendar"></i>
                            Bookings scheduled for today
                        </small>

                    </div>

                </div>



                <!-- PENDING PAYMENTS -->

                <div class="stat-card pending">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-wallet"></i>
                        </div>

                        <span class="stat-badge danger">
                            LIVE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>PENDING PAYMENTS</span>

                        <h3 id="pendingPayments">
                            <?php echo $pending_payments; ?>
                        </h3>

                        <small>
                            <i class="fa-solid fa-wallet"></i>
                            Unpaid / pending bookings
                        </small>

                    </div>

                </div>



                <!-- OUT OF SERVICE -->

                <div class="stat-card out-service">

                    <div class="stat-top">

                        <div class="stat-icon">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>

                        <span class="stat-badge danger">
                            LIVE
                        </span>

                    </div>

                    <div class="stat-info">

                        <span>OUT OF SERVICE PCs</span>

                        <h3 id="outOfService">
                            <?php echo $out_of_service; ?>
                        </h3>

                        <small>
                            <i class="fa-solid fa-wrench"></i>
                            Computers under maintenance
                        </small>

                    </div>

                </div>


            </div>



            <!-- =================================================
             LOWER SECTION
        ================================================== -->

            <div class="dashboard-lower">


                <!-- ================= DATABASE STATUS ================= -->

                <div class="dashboard-panel system-panel">

                    <div class="panel-header">

                        <div>

                            <span class="panel-label">
                                MONITORING
                            </span>

                            <h3>
                                System Status
                            </h3>

                        </div>

                        <i class="fa-solid fa-server panel-header-icon"></i>

                    </div>


                    <div class="system-list">


                        <!-- SERVER -->

                        <div class="system-row">

                            <div class="system-name">

                                <div class="system-icon">
                                    <i class="fa-solid fa-server"></i>
                                </div>

                                <div>

                                    <strong>
                                        Server
                                    </strong>

                                    <small>
                                        PHP server
                                    </small>

                                </div>

                            </div>

                            <span class="system-online">
                                ONLINE
                            </span>

                        </div>



                        <!-- DATABASE -->

                        <div class="system-row">

                            <div class="system-name">

                                <div class="system-icon">
                                    <i class="fa-solid fa-database"></i>
                                </div>

                                <div>

                                    <strong>
                                        Database
                                    </strong>

                                    <small>
                                        MySQL - login_system
                                    </small>

                                </div>

                            </div>

                            <span class="system-online">
                                CONNECTED
                            </span>

                        </div>



                        <!-- CUSTOMERS -->

                        <div class="system-row">

                            <div class="system-name">

                                <div class="system-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>

                                <div>

                                    <strong>
                                        Customers
                                    </strong>

                                    <small>
                                        <?php echo $total_customers; ?> registered
                                    </small>

                                </div>

                            </div>

                            <span class="system-online">
                                ACTIVE
                            </span>

                        </div>



                        <!-- COMPUTER DATA -->

                        <div class="system-row">

                            <div class="system-name">

                                <div class="system-icon warning-icon">
                                    <i class="fa-solid fa-computer"></i>
                                </div>

                                <div>

                                    <strong>
                                        Computer Data
                                    </strong>

                                    <small>
                                        Database table not provided
                                    </small>

                                </div>

                            </div>

                            <span class="system-warning">
                                PENDING
                            </span>

                        </div>


                    </div>

                </div>


            </div>


        </section>


        <!-- FOOTER -->

        <footer class="dashboard-footer">

            <span>
                © 2026 NeoCyber Admin System
            </span>

            <span>
                <i class="fa-solid fa-shield-halved"></i>
                Secure Administration
            </span>

        </footer>


    </main>



    <!-- ================= MOBILE SIDEBAR ================= -->

    <script>
        function toggleSidebar() {

            const sidebar = document.querySelector(".sidebar");

            sidebar.classList.toggle("show");

        }



        async function loadNotificationCount() {

            try {

                const response = await fetch(
                    "notification_count.php?_=" + Date.now(), {
                        cache: "no-store"
                    }
                );

                const data = await response.json();

                console.log("NOTIFICATION COUNT:", data);

                const badge =
                    document.getElementById("notificationCount");

                if (!badge) return;

                const count =
                    parseInt(data.count, 10) || 0;

                badge.textContent = count;

                if (count > 0) {

                    badge.classList.add("show");

                } else {

                    badge.classList.remove("show");

                }

            } catch (error) {

                console.error(
                    "Notification count error:",
                    error
                );

            }
        }



        /* FIRST LOAD */

        loadNotificationCount();


        /* CHECK EVERY 5 SECONDS */

        setInterval(
            loadNotificationCount,
            5000
        );


        /* =====================================================
           REAL-TIME DASHBOARD DATA
        ===================================================== */

        async function loadDashboardData() {

            try {

                const response = await fetch(
                    "admin_dashboard.php?action=dashboard_stats&_=" + Date.now(), {
                        method: "GET",
                        cache: "no-store"
                    }
                );

                if (!response.ok) {
                    throw new Error("Dashboard API failed");
                }

                const data = await response.json();

                console.log("LIVE DASHBOARD DATA:", data);


                /* =========================
                   TOTAL CUSTOMERS
                ========================= */

                const totalCustomers =
                    document.getElementById("totalCustomers");

                if (totalCustomers) {
                    totalCustomers.textContent =
                        data.total_customers;
                }


                /* =========================
                   AVAILABLE COMPUTERS
                ========================= */

                const availableComputers =
                    document.getElementById("availableComputers");

                if (availableComputers) {
                    availableComputers.textContent =
                        data.available_computers;
                }


                /* =========================
                   COMPUTERS IN USE
                ========================= */

                const computersInUse =
                    document.getElementById("computersInUse");

                if (computersInUse) {
                    computersInUse.textContent =
                        data.computers_in_use;
                }


                /* =========================
                   ACTIVE SESSIONS
                ========================= */

                const activeSessions =
                    document.getElementById("activeSessions");

                if (activeSessions) {
                    activeSessions.textContent =
                        data.active_sessions;
                }


                /* =========================
                   TODAY'S INCOME
                ========================= */

                const todaysIncome =
                    document.getElementById("todaysIncome");

                if (todaysIncome) {

                    todaysIncome.textContent =
                        "₹" +
                        Number(data.todays_income)
                        .toLocaleString("en-IN");
                }


                /* =========================
                   TODAY'S BOOKINGS
                ========================= */

                const todaysBookings =
                    document.getElementById("todaysBookings");

                if (todaysBookings) {
                    todaysBookings.textContent =
                        data.todays_bookings;
                }


                /* =========================
                   PENDING PAYMENTS
                ========================= */

                const pendingPayments =
                    document.getElementById("pendingPayments");

                if (pendingPayments) {
                    pendingPayments.textContent =
                        data.pending_payments;
                }


                /* =========================
                   OUT OF SERVICE
                ========================= */

                const outOfService =
                    document.getElementById("outOfService");

                if (outOfService) {
                    outOfService.textContent =
                        data.out_of_service;
                }


            } catch (error) {

                console.error(
                    "Dashboard real-time update error:",
                    error
                );

            }
        }


        /* =========================
           FIRST LOAD
        ========================= */

        loadDashboardData();


        /* =========================
           UPDATE EVERY 5 SECONDS
        ========================= */

        setInterval(
            loadDashboardData,
            5000
        );
    </script>


</body>

</html>

<?php

mysqli_close($conn);

?>