<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
$conn->set_charset("utf8mb4");
$host = "10.5.22.194";
$user = "root";
$password = "root"; 
$dbname = "findit";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["message" => "Erreur connexion DB"]));
}
?>