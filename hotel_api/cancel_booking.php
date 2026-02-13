<?php
include 'db.php';

header('Content-Type: application/json');

$id = $_POST['id']; // Booking ID

// --- DEBUG STEP 1: Booking dhundo aur Room ID nikalo ---
$checkSql = "SELECT * FROM bookings WHERE id = '$id'";
$result = $connection->query($checkSql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Dhyan dein: Aapke booking table mein room id kis naam se hai?
    // Maine niche 'room_id' likha hai. Agar wo 'roomId' ya 'room_no' hai to use badal dein.
    $room_id_linked = $row['room_id']; 

    // --- DEBUG STEP 2: Room ka Status Update Karo ---
    // "rooms" table ka naam check karein (Capital/Small letter matter karta hai)
    $updateRoomSql = "UPDATE rooms SET status = 'Available' WHERE id = '$room_id_linked'";
    
    if ($connection->query($updateRoomSql) === TRUE) {
        
        // --- DEBUG STEP 3: Ab Booking Delete Karo ---
        $deleteSql = "DELETE FROM bookings WHERE id = '$id'";
        $connection->query($deleteSql);

        echo json_encode([
            "status" => "success", 
            "message" => "Room ID $room_id_linked is now Available & Booking Deleted"
        ]);
    } else {
        // Agar Room update nahi hua (Shayad table name galat hai)
        echo json_encode([
            "status" => "error", 
            "message" => "Room Update Failed: " . $connection->error
        ]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "Booking ID not found"]);
}
?>