<?php

session_start();

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "login_system"
);

if ($conn->connect_error) {

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit;
}

$conn->set_charset("utf8mb4");


/* =========================================================
   GET NOTIFICATIONS
========================================================= */

$sql = "
    SELECT
        notification_id,
        username,
        computer_name,
        booking_number,
        message,
        notification_type,
        is_read,
        created_at
    FROM notifications
    ORDER BY created_at DESC
";

$result = $conn->query($sql);

if (!$result) {

    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);

    exit;
}


$notifications = [];

while ($row = $result->fetch_assoc()) {

    $notifications[] = [
        "notification_id" => (int)$row["notification_id"],
        "username" => $row["username"],
        "computer_name" => $row["computer_name"],
        "booking_number" => $row["booking_number"],
        "message" => $row["message"],
        "notification_type" => $row["notification_type"],
        "is_read" => (int)$row["is_read"],
        "created_at" => $row["created_at"]
    ];
}


/* =========================================================
   UNREAD COUNT
========================================================= */

$countResult = $conn->query("
    SELECT COUNT(*) AS unread_count
    FROM notifications
    WHERE is_read = 0
");

$countRow = $countResult->fetch_assoc();

$unreadCount = (int)$countRow["unread_count"];


/* =========================================================
   RESPONSE
========================================================= */

echo json_encode([
    "success" => true,
    "unread_count" => $unreadCount,
    "total_notifications" => count($notifications),
    "notifications" => $notifications
]);

$conn->close();

?>