<?php
// Protection des pages messages
session_start();

if (!isset($_SESSION['id_users'])) {
    header('Location: ../authentification/login.php');
    exit();
}

$current_user_id = (int) $_SESSION['id_users'];
?>
