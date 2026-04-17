<?php
require "db.php";

$data = json_decode(file_get_contents("php://input"));

$message = $data->message;
$user_id = $data->user_id;

$sql = "INSERT INTO message (id_users, contenu)
        VALUES ('$user_id', '$message')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Message envoyé"]);
} else {
    echo json_encode(["message" => "Erreur"]);
}
?>