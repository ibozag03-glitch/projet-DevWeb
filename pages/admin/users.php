<?php

session_start();
include("../includes/db.php");

/* Vérifier admin */

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$sql = "SELECT * FROM users";

$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll();

?>