<?php

/* =====================================================
   NEOCYBER - REUSABLE ADMIN SIDEBAR
===================================================== */

$current_page = basename($_SERVER['PHP_SELF']);
$admin_username = $_SESSION['admin_username'] ?? "Admin";

?>

<!-- =====================================================
     SIDEBAR CSS
===================================================== -->
<link rel="stylesheet" href="admin_sidebar.css">


<!-- =====================================================
     FONT AWESOME
===================================================== -->
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<!-- =====================================================
     ADMIN SIDEBAR
===================================================== -->

<aside class="sidebar">

    <!-- LOGO -->
    <div class="sidebar-logo">

        <div class="sidebar-logo-icon">
            <i class="fa-solid fa-computer"></i>
        </div>

        <div class="sidebar-logo-text">

            <div class="sidebar-logo-name">
                NEOCYBER
            </div>

            <div class="sidebar-logo-tagline">
                ADMIN PANEL
            </div>

        </div>

    </div>


    <!-- NAVIGATION -->
    <nav class="sidebar-nav">

        <div class="nav-title">
            MAIN MENU
        </div>


        <!-- DASHBOARD -->
        <a href="admin_dashboard.php"
            class="nav-item <?php echo ($current_page === 'admin_dashboard.php') ? 'active' : ''; ?>">

            <i class="fa-solid fa-chart-line"></i>

            <span>
                Dashboard
            </span>

        </a>


        <!-- CUSTOMERS -->
        <a href="manage_customers.php"
            class="nav-item <?php echo ($current_page === 'manage_customers.php') ? 'active' : ''; ?>">

            <i class="fa-solid fa-users"></i>

            <span>
                Customers
            </span>

        </a>


       <!-- COMPUTERS -->
<a href="admin_computers.php"
   class="nav-item <?php echo ($current_page === 'admin_computers.php') ? 'active' : ''; ?>">

    <i class="fa-solid fa-desktop"></i>

    <span>Computers</span>

</a>


        <!-- BOOKINGS -->
        <a href="admin_bookings.php"
            class="nav-item <?php echo ($current_page === 'admin_bookings.php') ? 'active' : ''; ?>">

            <i class="fa-solid fa-calendar-check"></i>

            <span>
                Bookings
            </span>

        </a>


        <!-- SYSTEM -->
        <div class="nav-title system-title">
            SYSTEM
        </div>

        <!-- PAYMENTS -->

        <a href="admin_payments.php"
            class="nav-item <?php echo ($current_page === 'admin_payments.php') ? 'active' : ''; ?>">

            <i class="fa-solid fa-credit-card"></i>

            <span>
                Payments
            </span>

        </a>


        <!-- REPORTS -->
        <a href="admin_reports.php"
            class="nav-item <?php echo ($current_page === 'admin_reports.php') ? 'active' : ''; ?>">

            <i class="fa-solid fa-file-lines"></i>

            <span>
                Reports
            </span>

        </a>


        <!-- SETTINGS -->
        <a href="admin_settings.php"
            class="nav-item <?php echo ($current_page === 'admin_settings.php') ? 'active' : ''; ?>">

            <i class="fa-solid fa-gear"></i>

            <span>
                Settings
            </span>

        </a>

    </nav>


    <!-- =====================================================
         SIDEBAR BOTTOM
    ====================================================== -->

    <div class="sidebar-bottom">

        <div class="system-status">

            <span class="status-dot"></span>

            <span>
                System Online
            </span>

        </div>


        <a href="admin_login.php?logout=true"
            class="logout-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>
                Logout
            </span>

        </a>

    </div>

</aside>


<!-- =====================================================
     SIDEBAR MOBILE TOGGLE
===================================================== -->

<script>
    function toggleSidebar() {

        const sidebar = document.querySelector(".sidebar");

        if (sidebar) {

            sidebar.classList.toggle("show");

        }

    }
</script>