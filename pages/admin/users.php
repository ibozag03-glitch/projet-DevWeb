<?php echo'Hello world! this is the users_file'?>
session_start();
include("../includes/db.php");

/* Vérifier admin */

if($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$sql = "SELECT * FROM users";

$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>

<html>

<head>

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