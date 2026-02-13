<?php
// Update credentials as needed
$connection = new mysqli("localhost","root","","hotel_db");
if($connection->connect_error){
    die(json_encode(["error" => "DB Connection failed: " . $connection->connect_error]));
}
?>
