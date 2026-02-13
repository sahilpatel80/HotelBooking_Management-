<?php
header('Content-Type: application/json');
include "db.php"; // Apne DB connection file ka naam check karein

// Query to get all bookings (Newest first)
$sql = "SELECT bookings.*, rooms.room_number, rooms.type, rooms.price 
FROM bookings 
LEFT JOIN rooms ON bookings.room_id = rooms.id 
ORDER BY bookings.id DESC";
$result = $connection->query($sql);

$bookings = array();

while($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

echo json_encode($bookings);
?>