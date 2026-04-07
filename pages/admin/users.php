<?php
echo"YOOOy";
session_start();
error_reporting(E_ALL);
include "../../../config/dataBase.php";

/* Vérifier admin */

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    header("Location: ../index.php");
    exit();

}

/* Requête SQL */

$sql = "SELECT * FROM users";

$stmt = $$dataBaseConnection = mysqli_connect($host, $dataBaseUserName, $dataBasePassword, $dataBaseName);

$stmt->execute();

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Users</title>

<link rel="stylesheet"
href="../bootstrap/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Liste des utilisateurs</h2>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Nom</th>
<th>Email</th>
<th>Role</th>

</tr>

<?php foreach($users as $user): ?>

<tr>

<td><?= $user['id'] ?></td>

<td><?= $user['nom'] ?></td>

<td><?= $user['email'] ?></td>

<td><?= $user['role'] ?></td>

</tr>

<?php endforeach; ?>

</table>

<a href="dashboard.php"
class="btn btn-primary">

Dashboard

</a>

</div>

</body>

</html>