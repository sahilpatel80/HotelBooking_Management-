<?php
include 'db.php';

$id = $_POST['id'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];

$sql = "UPDATE bookings SET check_in='$check_in', check_out='$check_out' WHERE id=$id";

if ($connection->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Booking Updated"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error updating record"]);
}
?>