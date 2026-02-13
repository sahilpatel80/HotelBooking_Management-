<?php
header('Content-Type: application/json');
include "db.php";

$result = $connection->query("SELECT * FROM rooms");
$data = array();

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>
