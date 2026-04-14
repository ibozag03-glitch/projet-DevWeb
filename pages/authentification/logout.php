<?php
session_start();

// Supprimer toutes les sessions
session_destroy();

// Rediriger vers accueil
header("Location: /projet-DevWeb/index.php");
exit();
?>