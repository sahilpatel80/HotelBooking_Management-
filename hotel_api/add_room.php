<?php
header('Content-Type: application/json');
include "db.php";

$room_number = isset($_POST['room_number']) ? $connection->real_escape_string($_POST['room_number']) : '';
$type = isset($_POST['type']) ? $connection->real_escape_string($_POST['type']) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;

if(empty($room_number) || empty($type) || $price<=0){
    echo json_encode(["error" => "Missing/invalid parameters"]);
    exit;
}

$stmt = $connection->prepare("INSERT INTO rooms (room_number, type, price) VALUES (?, ?, ?)");
$stmt->bind_param("ssd", $room_number, $type, $price);
$stmt->execute();
$stmt->close();

echo json_encode(["message" => "Room added"]);
?>
