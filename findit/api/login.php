<?php
require "db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

if ($email == "" || $password == "") {
    echo json_encode(["message" => "Champs manquants"]);
    exit;
}

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);

$user = $result->fetch_assoc();

if ($user && password_verify($password, $user["mdp"])) {
    echo json_encode([
        "message" => "Connexion réussie",
        "user" => $user
    ]);
} else {
    echo json_encode(["message" => "Email ou mot de passe incorrect"]);
}
?>

