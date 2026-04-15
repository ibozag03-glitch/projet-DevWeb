<?php
// session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "findit";

$dataBaseConnection = mysqli_connect($host, $user, $password, $dbname);

if (!$dataBaseConnection) {
    die("Erreur de connexion à la base de données.");
}

mysqli_set_charset($dataBaseConnection, "utf8mb4");
?>