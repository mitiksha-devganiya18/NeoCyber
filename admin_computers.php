<?php

session_start();

/* =========================================================
   ADMIN LOGIN CHECK
========================================================= */

if (
    !isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true
) {
    header("Location: admin_login.php");
    exit();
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
   MESSAGE
========================================================= */

$message = "";
$messageType = "";


/* =========================================================
   DELETE COMPUTER
========================================================= */

if (
    isset($_GET['delete']) &&
    is_numeric($_GET['delete'])
) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM cyber_computers WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $message = "Computer deleted successfully.";
        $messageType = "success";

    } else {

        $message = "Unable to delete computer.";
        $messageType = "error";
    }

    $stmt->close();
}


/* =========================================================
   ADD / UPDATE COMPUTER
========================================================= */

/* =========================================================
   ADD / UPDATE COMPUTER
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? "";

    $computer_name =
        strtoupper(trim($_POST['computer_name'] ?? ""));

    $operating_system =
        trim($_POST['operating_system'] ?? "");

    $processor =
        trim($_POST['processor'] ?? "Intel Core i5");

    $ram =
        trim($_POST['ram'] ?? "16 GB");

    $storage =
        trim($_POST['storage'] ?? "512 GB SSD");

    $internet_speed =
        trim($_POST['internet_speed'] ?? "100 Mbps");

    $software =
        trim($_POST['software'] ?? "");

    $printer =
        $_POST['printer'] ?? "Yes";

    $headphones =
        $_POST['headphones'] ?? "Yes";

    $computer_type =
        trim($_POST['computer_type'] ?? "Desktop");

    $usb_ports =
        (int)($_POST['usb_ports'] ?? 4);

    $rate_per_hour =
        (float)($_POST['rate_per_hour'] ?? 70);

    $computer_status =
        $_POST['computer_status'] ?? "Active";


    /* =====================================================
       VALIDATION
    ===================================================== */

    if (
        $computer_name === "" ||
        $operating_system === ""
    ) {

        $message =
            "Computer name and operating system are required.";

        $messageType = "error";

    }

    elseif ($action === "add") {

        /* =================================================
           CHECK DUPLICATE COMPUTER NAME
        ================================================= */

        $checkStmt = $conn->prepare("
            SELECT id
            FROM cyber_computers
            WHERE computer_name = ?
            LIMIT 1
        ");

        $checkStmt->bind_param(
            "s",
            $computer_name
        );

        $checkStmt->execute();

        $checkResult =
            $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {

            $message =
                "Computer " .
                $computer_name .
                " already exists. Please use another computer name.";

            $messageType = "error";

            $checkStmt->close();

        }

        else {

            $checkStmt->close();


            /* =============================================
               INSERT COMPUTER
            ============================================= */

            $stmt = $conn->prepare("
                INSERT INTO cyber_computers
                (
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
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            if (!$stmt) {

                $message =
                    "Database prepare error: " .
                    $conn->error;

                $messageType = "error";

            }

            else {

                /*
                 * 10 strings
                 * 1 integer
                 * 1 double
                 * 1 string
                 */

                $stmt->bind_param(
                    "ssssssssssids",
                    $computer_name,
                    $operating_system,
                    $processor,
                    $ram,
                    $storage,
                    $internet_speed,
                    $software,
                    $printer,
                    $headphones,
                    $computer_type,
                    $usb_ports,
                    $rate_per_hour,
                    $computer_status
                );


                try {

                    if ($stmt->execute()) {

                        $message =
                            $computer_name .
                            " added successfully.";

                        $messageType = "success";

                    }

                    else {

                        $message =
                            "Unable to add computer: " .
                            $stmt->error;

                        $messageType = "error";

                    }

                }

                catch (mysqli_sql_exception $e) {

                    if ($e->getCode() == 1062) {

                        $message =
                            "Computer " .
                            $computer_name .
                            " already exists.";

                    }

                    else {

                        $message =
                            "Database error: " .
                            $e->getMessage();

                    }

                    $messageType = "error";

                }


                $stmt->close();

            }

        }

    }


    /* =================================================
       UPDATE
    ================================================= */

    elseif ($action === "update") {

        $id =
            (int)($_POST['id'] ?? 0);


        if ($id <= 0) {

            $message =
                "Invalid computer ID.";

            $messageType = "error";

        }

        else {

            /* =============================================
               CHECK DUPLICATE NAME DURING UPDATE
               Exclude the current computer ID
            ============================================= */

            $checkStmt = $conn->prepare("
                SELECT id
                FROM cyber_computers
                WHERE computer_name = ?
                AND id != ?
                LIMIT 1
            ");

            $checkStmt->bind_param(
                "si",
                $computer_name,
                $id
            );

            $checkStmt->execute();

            $checkResult =
                $checkStmt->get_result();


            if ($checkResult->num_rows > 0) {

                $message =
                    "Computer " .
                    $computer_name .
                    " already exists. Please use another name.";

                $messageType = "error";

                $checkStmt->close();

            }

            else {

                $checkStmt->close();


                /* =========================================
                   UPDATE COMPUTER
                ========================================= */

                $stmt = $conn->prepare("
                    UPDATE cyber_computers
                    SET
                        computer_name = ?,
                        operating_system = ?,
                        processor = ?,
                        ram = ?,
                        storage = ?,
                        internet_speed = ?,
                        software = ?,
                        printer = ?,
                        headphones = ?,
                        computer_type = ?,
                        usb_ports = ?,
                        rate_per_hour = ?,
                        computer_status = ?
                    WHERE id = ?
                ");


                if (!$stmt) {

                    $message =
                        "Database prepare error: " .
                        $conn->error;

                    $messageType = "error";

                }

                else {

                    $stmt->bind_param(
                        "ssssssssssidsi",
                        $computer_name,
                        $operating_system,
                        $processor,
                        $ram,
                        $storage,
                        $internet_speed,
                        $software,
                        $printer,
                        $headphones,
                        $computer_type,
                        $usb_ports,
                        $rate_per_hour,
                        $computer_status,
                        $id
                    );


                    try {

                        if ($stmt->execute()) {

                            $message =
                                $computer_name .
                                " updated successfully.";

                            $messageType = "success";

                        }

                        else {

                            $message =
                                "Unable to update computer: " .
                                $stmt->error;

                            $messageType = "error";

                        }

                    }

                    catch (mysqli_sql_exception $e) {

                        if ($e->getCode() == 1062) {

                            $message =
                                "Computer " .
                                $computer_name .
                                " already exists.";

                        }

                        else {

                            $message =
                                "Database error: " .
                                $e->getMessage();

                        }

                        $messageType = "error";

                    }


                    $stmt->close();

                }

            }

        }

    }

    else {

        $message =
            "Invalid action.";

        $messageType = "error";

    }

}

/* =========================================================
   FETCH COMPUTERS
========================================================= */

$computers = [];

$result = $conn->query("
    SELECT *
    FROM cyber_computers
    ORDER BY id ASC
");

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $computers[] = $row;
    }
}


/* =========================================================
   STATISTICS
========================================================= */

$totalComputers =
    count($computers);

$activeComputers = 0;
$maintenanceComputers = 0;
$inactiveComputers = 0;

foreach ($computers as $computer) {

    if ($computer['computer_status'] === 'Active') {
        $activeComputers++;
    }

    elseif (
        $computer['computer_status'] === 'Maintenance'
    ) {
        $maintenanceComputers++;
    }

    elseif (
        $computer['computer_status'] === 'Inactive'
    ) {
        $inactiveComputers++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Computers | NeoCyber Admin</title>

<link rel="preconnect"
      href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Rajdhani:wght@500;600;700&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

<style>

/* =========================================================
   GLOBAL
========================================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Inter, sans-serif;
    background: #07111f;
    color: #eaf4ff;
}


/* =========================================================
   SIDEBAR
========================================================= */

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 250px;
    height: 100vh;
    background: #091827;
    border-right: 1px solid #17304a;
    padding: 25px 15px;
}

.logo {
    font-family: Rajdhani, sans-serif;
    font-size: 27px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 35px;
}

.logo span {
    color: #2d9cff;
}

.nav-title {
    color: #66809c;
    font-size: 11px;
    margin: 18px 12px 8px;
    text-transform: uppercase;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 15px;
    margin: 4px 0;
    color: #91a8bd;
    text-decoration: none;
    border-radius: 9px;
    transition: .2s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #102a42;
    color: #36a7ff;
}

.sidebar a i {
    width: 20px;
}


/* =========================================================
   MAIN
========================================================= */

.main {
    margin-left: 250px;
    padding: 35px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-title h1 {
    font-family: Rajdhani, sans-serif;
    font-size: 35px;
}

.page-title p {
    color: #718ba4;
    margin-top: 5px;
}


/* =========================================================
   ADD BUTTON
========================================================= */

.add-btn {
    border: 0;
    background: #168cff;
    color: white;
    padding: 13px 20px;
    border-radius: 9px;
    cursor: pointer;
    font-weight: 700;
}

.add-btn:hover {
    background: #0875db;
}


/* =========================================================
   STATS
========================================================= */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.stat {
    background: #0b1d30;
    border: 1px solid #17344f;
    border-radius: 13px;
    padding: 22px;
}

.stat i {
    font-size: 22px;
    color: #2d9cff;
}

.stat strong {
    display: block;
    font-size: 29px;
    margin-top: 12px;
}

.stat span {
    color: #6e89a1;
    font-size: 13px;
}


/* =========================================================
   MESSAGE
========================================================= */

.message {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.message.success {
    background: rgba(0, 190, 120, .12);
    border: 1px solid #00b878;
    color: #55e4ae;
}

.message.error {
    background: rgba(255, 60, 60, .12);
    border: 1px solid #ff4c4c;
    color: #ff8585;
}


/* =========================================================
   TABLE
========================================================= */

.table-box {
    background: #0b1d30;
    border: 1px solid #17344f;
    border-radius: 14px;
    overflow: hidden;
}

.table-header {
    padding: 20px;
    border-bottom: 1px solid #17344f;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.search {
    width: 280px;
    background: #071625;
    border: 1px solid #23445f;
    padding: 11px 14px;
    color: white;
    border-radius: 8px;
}

.table-scroll {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
}

th {
    text-align: left;
    padding: 15px;
    color: #64829e;
    font-size: 12px;
    text-transform: uppercase;
}

td {
    padding: 15px;
    border-top: 1px solid #142e45;
    font-size: 13px;
}

.pc-name {
    color: #36a7ff;
    font-weight: 800;
}

.software {
    max-width: 260px;
    color: #a5bbcf;
}


/* =========================================================
   STATUS
========================================================= */

.status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.status.Active {
    background: rgba(0,200,130,.12);
    color: #39dc9d;
}

.status.Maintenance {
    background: rgba(255,180,40,.12);
    color: #ffbd45;
}

.status.Inactive {
    background: rgba(255,60,60,.12);
    color: #ff6868;
}


/* =========================================================
   ACTIONS
========================================================= */

.action-btn {
    border: 0;
    padding: 8px 10px;
    border-radius: 7px;
    cursor: pointer;
    margin-right: 4px;
}

.edit-btn {
    background: #123d5d;
    color: #4eb3ff;
}

.delete-btn {
    background: #401d25;
    color: #ff6b7c;
}


/* =========================================================
   MODAL
========================================================= */

.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.72);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal.show {
    display: flex;
}

.modal-box {
    width: 800px;
    max-width: 100%;
    max-height: 92vh;
    overflow-y: auto;
    background: #0b1d30;
    border: 1px solid #24506f;
    border-radius: 15px;
    padding: 28px;
}

.modal-title {
    display: flex;
    justify-content: space-between;
    margin-bottom: 25px;
}

.modal-title h2 {
    font-family: Rajdhani;
    font-size: 28px;
}

.close {
    border: 0;
    background: transparent;
    color: #8ba3b9;
    font-size: 22px;
    cursor: pointer;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    color: #7894ab;
    font-size: 12px;
}

.form-group input,
.form-group select,
.form-group textarea {
    background: #071625;
    border: 1px solid #23445f;
    border-radius: 8px;
    padding: 12px;
    color: white;
    outline: none;
}

.form-group textarea {
    min-height: 90px;
    resize: vertical;
}

.save-btn {
    width: 100%;
    border: 0;
    margin-top: 22px;
    padding: 14px;
    border-radius: 8px;
    background: #168cff;
    color: white;
    font-weight: 800;
    cursor: pointer;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 900px) {

    .sidebar {
        width: 75px;
    }

    .sidebar .nav-text,
    .logo span {
        display: none;
    }

    .main {
        margin-left: 75px;
    }

    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

</style>

</head>

<body>


<!-- =========================================================
     SIDEBAR
========================================================= -->

<aside class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-computer"></i>
        <span>Neo<span>Cyber</span></span>
    </div>

    <div class="nav-title">Main</div>

    <a href="admin_dashboard.php">
        <i class="fa-solid fa-chart-line"></i>
        <span class="nav-text">Dashboard</span>
    </a>

    <a href="admin_computers.php" class="active">
        <i class="fa-solid fa-desktop"></i>
        <span class="nav-text">Computers</span>
    </a>

    <a href="admin_manage_booking.php">
        <i class="fa-solid fa-calendar-check"></i>
        <span class="nav-text">Bookings</span>
    </a>

    <a href="admin_users.php">
        <i class="fa-solid fa-users"></i>
        <span class="nav-text">Users</span>
    </a>

    <a href="admin_payments.php">
        <i class="fa-solid fa-credit-card"></i>
        <span class="nav-text">Payments</span>
    </a>

    <div class="nav-title">System</div>

    <a href="admin_reports.php">
        <i class="fa-solid fa-chart-column"></i>
        <span class="nav-text">Reports</span>
    </a>

    <a href="admin_logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span class="nav-text">Logout</span>
    </a>

</aside>


<!-- =========================================================
     MAIN
========================================================= -->

<main class="main">


    <div class="topbar">

        <div class="page-title">

            <h1>
                Computer Management
            </h1>

            <p>
                Manage all NeoCyber computers and their specifications.
            </p>

        </div>

        <button
            class="add-btn"
            onclick="openAddModal()">

            <i class="fa-solid fa-plus"></i>

            Add Computer

        </button>

    </div>


    <?php if ($message): ?>

        <div class="message <?= htmlspecialchars($messageType) ?>">

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div class="stats">

        <div class="stat">

            <i class="fa-solid fa-desktop"></i>

            <strong>
                <?= $totalComputers ?>
            </strong>

            <span>
                Total Computers
            </span>

        </div>


        <div class="stat">

            <i class="fa-solid fa-circle-check"></i>

            <strong>
                <?= $activeComputers ?>
            </strong>

            <span>
                Active
            </span>

        </div>


        <div class="stat">

            <i class="fa-solid fa-screwdriver-wrench"></i>

            <strong>
                <?= $maintenanceComputers ?>
            </strong>

            <span>
                Maintenance
            </span>

        </div>


        <div class="stat">

            <i class="fa-solid fa-circle-xmark"></i>

            <strong>
                <?= $inactiveComputers ?>
            </strong>

            <span>
                Inactive
            </span>

        </div>

    </div>


    <!-- =====================================================
         COMPUTER TABLE
    ====================================================== -->

    <div class="table-box">

        <div class="table-header">

            <strong>
                All Computers
            </strong>

            <input
                type="text"
                class="search"
                id="searchInput"
                placeholder="Search computer...">

        </div>


        <div class="table-scroll">

            <table id="computerTable">

                <thead>

                    <tr>

                        <th>PC</th>

                        <th>Operating System</th>

                        <th>Processor</th>

                        <th>RAM</th>

                        <th>Storage</th>

                        <th>Internet</th>

                        <th>Software</th>

                        <th>Rate</th>

                        <th>Status</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                <?php foreach ($computers as $computer): ?>

                    <tr>

                        <td>

                            <span class="pc-name">

                                <?= htmlspecialchars(
                                    $computer['computer_name']
                                ) ?>

                            </span>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $computer['operating_system']
                            ) ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $computer['processor']
                            ) ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $computer['ram']
                            ) ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $computer['storage']
                            ) ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $computer['internet_speed']
                            ) ?>

                        </td>


                        <td class="software">

                            <?= htmlspecialchars(
                                $computer['software']
                            ) ?>

                        </td>


                        <td>

                            ₹<?= number_format(
                                $computer['rate_per_hour'],
                                2
                            ) ?>/hr

                        </td>


                        <td>

                            <span
                                class="status <?= htmlspecialchars(
                                    $computer['computer_status']
                                ) ?>">

                                <?= htmlspecialchars(
                                    $computer['computer_status']
                                ) ?>

                            </span>

                        </td>


                        <td>

                            <button
                                class="action-btn edit-btn"
                                onclick='editComputer(
                                    <?= json_encode($computer) ?>
                                )'>

                                <i class="fa-solid fa-pen"></i>

                            </button>


                            <button
                                class="action-btn delete-btn"
                                onclick="deleteComputer(
                                    <?= (int)$computer['id'] ?>
                                )">

                                <i class="fa-solid fa-trash"></i>

                            </button>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <?php if (count($computers) === 0): ?>

                    <tr>

                        <td
                            colspan="10"
                            style="text-align:center;padding:40px;">

                            No computers found.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</main>


<!-- =========================================================
     ADD / EDIT MODAL
========================================================= -->

<div
    class="modal"
    id="computerModal">

    <div class="modal-box">


        <div class="modal-title">

            <h2 id="modalTitle">
                Add Computer
            </h2>

            <button
                class="close"
                onclick="closeModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>


        <form
            method="POST"
            id="computerForm">


            <input
                type="hidden"
                name="action"
                id="formAction"
                value="add">


            <input
                type="hidden"
                name="id"
                id="computerId">


            <div class="form-grid">


                <div class="form-group">

                    <label>
                        Computer Name *
                    </label>

                    <input
                        type="text"
                        name="computer_name"
                        id="computerName"
                        placeholder="PC-21"
                        required>

                </div>


                <div class="form-group">

                    <label>
                        Operating System *
                    </label>

                    <input
                        type="text"
                        name="operating_system"
                        id="operatingSystem"
                        placeholder="Windows 11 Pro"
                        required>

                </div>


                <div class="form-group">

                    <label>
                        Processor
                    </label>

                    <input
                        type="text"
                        name="processor"
                        id="processor"
                        value="Intel Core i5">

                </div>


                <div class="form-group">

                    <label>
                        RAM
                    </label>

                    <input
                        type="text"
                        name="ram"
                        id="ram"
                        value="16 GB">

                </div>


                <div class="form-group">

                    <label>
                        Storage
                    </label>

                    <input
                        type="text"
                        name="storage"
                        id="storage"
                        value="512 GB SSD">

                </div>


                <div class="form-group">

                    <label>
                        Internet Speed
                    </label>

                    <input
                        type="text"
                        name="internet_speed"
                        id="internetSpeed"
                        value="100 Mbps">

                </div>


                <div class="form-group full">

                    <label>
                        Installed Software
                    </label>

                    <textarea
                        name="software"
                        id="software"
                        placeholder="MS Office, Chrome, Photoshop"></textarea>

                </div>


                <div class="form-group">

                    <label>
                        Printer
                    </label>

                    <select
                        name="printer"
                        id="printer">

                        <option value="Yes">
                            Yes
                        </option>

                        <option value="No">
                            No
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Headphones
                    </label>

                    <select
                        name="headphones"
                        id="headphones">

                        <option value="Yes">
                            Yes
                        </option>

                        <option value="No">
                            No
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Computer Type
                    </label>

                    <input
                        type="text"
                        name="computer_type"
                        id="computerType"
                        value="Desktop">

                </div>


                <div class="form-group">

                    <label>
                        USB Ports
                    </label>

                    <input
                        type="number"
                        name="usb_ports"
                        id="usbPorts"
                        value="4"
                        min="0">

                </div>


                <div class="form-group">

                    <label>
                        Rate Per Hour
                    </label>

                    <input
                        type="number"
                        name="rate_per_hour"
                        id="ratePerHour"
                        value="70"
                        min="0"
                        step="0.01">

                </div>


                <div class="form-group">

                    <label>
                        Computer Status
                    </label>

                    <select
                        name="computer_status"
                        id="computerStatus">

                        <option value="Active">
                            Active
                        </option>

                        <option value="Maintenance">
                            Maintenance
                        </option>

                        <option value="Inactive">
                            Inactive
                        </option>

                    </select>

                </div>

            </div>


            <button
                type="submit"
                class="save-btn">

                <i class="fa-solid fa-floppy-disk"></i>

                Save Computer

            </button>

        </form>

    </div>

</div>


<script>

/* =========================================================
   MODAL
========================================================= */

const modal =
    document.getElementById("computerModal");


function openAddModal() {

    document.getElementById("modalTitle").textContent =
        "Add Computer";

    document.getElementById("formAction").value =
        "add";

    document.getElementById("computerId").value =
        "";

    document.getElementById("computerForm").reset();

    document.getElementById("processor").value =
        "Intel Core i5";

    document.getElementById("ram").value =
        "16 GB";

    document.getElementById("storage").value =
        "512 GB SSD";

    document.getElementById("internetSpeed").value =
        "100 Mbps";

    document.getElementById("computerType").value =
        "Desktop";

    document.getElementById("usbPorts").value =
        "4";

    document.getElementById("ratePerHour").value =
        "70";

    document.getElementById("computerStatus").value =
        "Active";

    modal.classList.add("show");
}


function editComputer(computer) {

    document.getElementById("modalTitle").textContent =
        "Edit Computer";

    document.getElementById("formAction").value =
        "update";

    document.getElementById("computerId").value =
        computer.id;

    document.getElementById("computerName").value =
        computer.computer_name;

    document.getElementById("operatingSystem").value =
        computer.operating_system;

    document.getElementById("processor").value =
        computer.processor;

    document.getElementById("ram").value =
        computer.ram;

    document.getElementById("storage").value =
        computer.storage;

    document.getElementById("internetSpeed").value =
        computer.internet_speed;

    document.getElementById("software").value =
        computer.software;

    document.getElementById("printer").value =
        computer.printer;

    document.getElementById("headphones").value =
        computer.headphones;

    document.getElementById("computerType").value =
        computer.computer_type;

    document.getElementById("usbPorts").value =
        computer.usb_ports;

    document.getElementById("ratePerHour").value =
        computer.rate_per_hour;

    document.getElementById("computerStatus").value =
        computer.computer_status;

    modal.classList.add("show");
}


function closeModal() {

    modal.classList.remove("show");

}


function deleteComputer(id) {

    if (
        confirm(
            "Are you sure you want to delete this computer?"
        )
    ) {

        window.location.href =
            "admin_computers.php?delete=" +
            id;

    }

}


/* =========================================================
   SEARCH
========================================================= */

document
    .getElementById("searchInput")
    .addEventListener(
        "input",
        function () {

            const search =
                this.value.toLowerCase();

            document
                .querySelectorAll(
                    "#computerTable tbody tr"
                )
                .forEach(
                    function (row) {

                        row.style.display =
                            row.textContent
                                .toLowerCase()
                                .includes(search)
                                ? ""
                                : "none";

                    }
                );

        }
    );


/* =========================================================
   OUTSIDE MODAL
========================================================= */

modal.addEventListener(
    "click",
    function (event) {

        if (event.target === modal) {

            closeModal();

        }

    }
);

</script>

</body>
</html>