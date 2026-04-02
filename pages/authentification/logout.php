<?php
session_start();
session_destroy();
header("Location: pages/authentification/login.php");
?>