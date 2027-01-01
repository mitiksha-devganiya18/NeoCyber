<?php

session_start();

header("Content-Type: application/json");
header("Cache-Control: no-cache, no-store, must-revalidate");

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "login_system"
);

if ($conn->connect_error) {

    echo json_encode([
        "success" => false,
        "count" => 0,
        "error" => "Database connection failed: " . $conn->connect_error
    ]);

    exit;
}

$conn->set_charset("utf8mb4");


$sql = "SELECT COUNT(*) AS total FROM notifications WHERE is_read = 0";

$result = $conn->query($sql);

if (!$result) {

    echo json_encode([
        "success" => false,
        "count" => 0,
        "error" => $conn->error
    ]);

    exit;
}


$row = $result->fetch_assoc();

$count = (int)$row["total"];


echo json_encode([
    "success" => true,
    "count" => $count
]);


$conn->close();

?>