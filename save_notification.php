<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "login_system"
);

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit;
}

$conn->set_charset("utf8mb4");


$computerName = $_POST["computer_name"] ?? "";
$username = $_SESSION["username"] ?? "Guest";


if (empty($computerName)) {

    echo json_encode([
        "success" => false,
        "message" => "Computer name is missing"
    ]);

    exit;
}


$message =
    $username .
    " wants to be notified when " .
    $computerName .
    " becomes available.";


$sql = "
    INSERT INTO notifications
    (
        username,
        computer_name,
        message,
        notification_type,
        is_read
    )
    VALUES (?, ?, ?, 'computer', 0)
";


$stmt = $conn->prepare($sql);


if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" => "Prepare failed: " . $conn->error
    ]);

    exit;
}


$stmt->bind_param(
    "sss",
    $username,
    $computerName,
    $message
);


if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Notification saved successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Insert failed: " . $stmt->error
    ]);

}


$stmt->close();
$conn->close();

?>