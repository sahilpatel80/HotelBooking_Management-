<?php
header('Content-Type: application/json');
include "db.php";

$name = isset($_POST['name']) ? $connection->real_escape_string($_POST['name']) : '';
$phone = isset($_POST['phone']) ? $connection->real_escape_string($_POST['phone']) : '';
$room_id = isset($_POST['room_id']) ? intval($_POST['room_id']) : 0;
$check_in = isset($_POST['check_in']) ? $connection->real_escape_string($_POST['check_in']) : '';
$check_out = isset($_POST['check_out']) ? $connection->real_escape_string($_POST['check_out']) : '';

if(empty($name) || empty($phone) || $room_id==0 || empty($check_in) || empty($check_out)){
    echo json_encode(["error" => "Missing parameters"]);
    exit;
}

$stmt = $connection->prepare("INSERT INTO bookings (customer_name, customer_phone, room_id, check_in, check_out) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssiss", $name, $phone, $room_id, $check_in, $check_out);
$stmt->execute();
$stmt->close();

$connection->query("UPDATE rooms SET status='Booked' WHERE id='$room_id'");

echo json_encode(["message" => "Room Booked Successfully"]);
?>
