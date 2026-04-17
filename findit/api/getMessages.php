<?php
require "db.php";

$sql = "SELECT * FROM message ORDER BY id_message ASC";
$result = $conn->query($sql);

$messages = [];

while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode($messages);
?>