<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? "Admin";

$conn = mysqli_connect("localhost", "root", "", "login_system");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

/* Registration data is stored in the register table. */
$customers = [];

$query = "
    SELECT fname, lname, username, email, phone
    FROM `register`
    ORDER BY fname ASC, lname ASC
";

$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $customers[] = $row;
    }
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    mysqli_close($conn);
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeoCyber | Manage Customers</title>

    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .customers-page { padding: 30px; }

        .customers-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:25px;
        }

        .customers-title small {
            display:block;
            margin-bottom:7px;
            font-size:12px;
            letter-spacing:1.5px;
            opacity:.7;
        }

        .customers-title h2 { margin:0; }

        .customers-count {
            padding:12px 18px;
            border-radius:12px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.08);
            font-weight:600;
        }

        .customer-table-panel {
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            border-radius:18px;
            overflow:hidden;
        }

        .customer-table-wrapper { width:100%; overflow-x:auto; }

        .customer-table {
            width:100%;
            border-collapse:collapse;
            min-width:850px;
        }

        .customer-table th,
        .customer-table td {
            padding:16px 18px;
            text-align:left;
            border-bottom:1px solid rgba(255,255,255,.07);
        }

        .customer-table th {
            font-size:12px;
            letter-spacing:1px;
            font-weight:700;
            white-space:nowrap;
        }

        .customer-table td { font-size:14px; }

        .customer-table tbody tr:last-child td { border-bottom:none; }

        .customer-table tbody tr:hover {
            background:rgba(255,255,255,.04);
        }

        .customer-name {
            display:flex;
            align-items:center;
            gap:12px;
        }

        .customer-avatar {
            width:38px;
            height:38px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
            flex-shrink:0;
        }

        .empty-customers {
            text-align:center !important;
            padding:45px !important;
        }

        .empty-customers i {
            display:block;
            font-size:35px;
            margin-bottom:12px;
            opacity:.6;
        }

        @media (max-width:768px) {
            .customers-page { padding:20px 15px; }
            .customers-header {
                align-items:flex-start;
                flex-direction:column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
            <i class="fa-solid fa-desktop"></i>
        </div>
        <div>
            <h2>NEOCYBER</h2>
            <span>ADMIN PANEL</span>
        </div>
    </div>

    <nav class="sidebar-nav">

        <p class="nav-title">MAIN MENU</p>

        <a href="admin_dashboard.php" class="nav-item">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <a href="manage_customers.php" class="nav-item active">
            <i class="fa-solid fa-users"></i>
            <span>Customers</span>
        </a>

        <a href="computers.php" class="nav-item">
            <i class="fa-solid fa-computer"></i>
            <span>Computers</span>
        </a>

        <a href="admin_bookings.php" class="nav-item">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Bookings</span>
        </a>

        <a href="payments.php" class="nav-item">
            <i class="fa-solid fa-credit-card"></i>
            <span>Payments</span>
        </a>

        <p class="nav-title system-title">SYSTEM</p>

        <a href="reports.php" class="nav-item">
            <i class="fa-solid fa-chart-column"></i>
            <span>Reports</span>
        </a>

        <a href="settings.php" class="nav-item">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-status">
            <span class="online-dot"></span>
            <div>
                <strong>System Online</strong>
                <small>All services operational</small>
            </div>
        </div>

        <a href="manage_customers.php?logout=true" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>

    </div>
</aside>

<main class="main-content">

    <header class="dashboard-header">

        <div class="header-left">

            <button class="mobile-menu" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div>
                <span class="header-small">CUSTOMER MANAGEMENT</span>
                <h1>Manage Customers</h1>
            </div>

        </div>

        <div class="header-right">

            <div class="notification">
                <i class="fa-solid fa-bell"></i>
                <span class="notification-count">0</span>
            </div>

            <div class="admin-profile">

                <div class="profile-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div class="profile-info">
                    <strong><?php echo htmlspecialchars($admin_username); ?></strong>
                    <span>Administrator</span>
                </div>

                <i class="fa-solid fa-chevron-down profile-arrow"></i>

            </div>

        </div>

    </header>

    <section class="customers-page">

        <div class="customers-header">

            <div class="customers-title">
                <small>NEOCYBER CUSTOMER DATABASE</small>
                <h2>Registered Customers</h2>
            </div>

            <div class="customers-count">
                <i class="fa-solid fa-users"></i>
                <?php echo count($customers); ?> Customers
            </div>

        </div>

        <div class="customer-table-panel">

            <div class="customer-table-wrapper">

                <table class="customer-table">

                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>NAME</th>
                            <th>USERNAME</th>
                            <th>EMAIL</th>
                            <th>PHONE</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($customers) > 0): ?>

                        <?php foreach ($customers as $index => $customer): ?>

                            <?php
                            $firstName = trim($customer['fname'] ?? '');
                            $lastName = trim($customer['lname'] ?? '');
                            $username = trim($customer['username'] ?? '');
                            $email = trim($customer['email'] ?? '');
                            $phone = trim($customer['phone'] ?? '');

                            $fullName = trim($firstName . ' ' . $lastName);
                            if ($fullName === '') {
                                $fullName = 'N/A';
                            }

                            $avatar = '';
                            if ($firstName !== '') {
                                $avatar .= strtoupper(substr($firstName, 0, 1));
                            }
                            if ($lastName !== '') {
                                $avatar .= strtoupper(substr($lastName, 0, 1));
                            }
                            if ($avatar === '') {
                                $avatar = 'U';
                            }
                            ?>

                            <tr>

                                <td><?php echo $index + 1; ?></td>

                                <td>
                                    <div class="customer-name">
                                        <div class="customer-avatar">
                                            <?php echo htmlspecialchars($avatar); ?>
                                        </div>

                                        <strong>
                                            <?php echo htmlspecialchars($fullName); ?>
                                        </strong>
                                    </div>
                                </td>

                                <td><?php echo htmlspecialchars($username ?: 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($email ?: 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($phone ?: 'N/A'); ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-customers">
                                <i class="fa-solid fa-users-slash"></i>
                                No registered customers found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

    <footer class="dashboard-footer">
        <span>© 2026 NeoCyber Admin System</span>
        <span>
            <i class="fa-solid fa-shield-halved"></i>
            Secure Administration
        </span>
    </footer>

</main>

<script>
function toggleSidebar() {
    const sidebar = document.querySelector(".sidebar");
    sidebar.classList.toggle("show");
}
</script>

</body>
</html>

<?php
mysqli_close($conn);
?>
