<?php
session_start();

$host = "localhost";
$user = "root";
$password = "root";
$dbname = "findit";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Erreur de connexion à la base de données.");
}

mysqli_set_charset($conn, "utf8mb4");
?>