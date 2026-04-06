<?php echo'Hello world! this is the dashbord_file'?>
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

<title>Dashboard Admin</title>

<link rel="stylesheet"
href="../bootstrap/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Dashboard Admin</h2>

<table class="table table-striped">

<tr>

<th>ID</th>
<th>Nom</th>
<th>Email</th>
<th>Role</th>
<th>Actions</th>

</tr>

<?php foreach($users as $user): ?>

<tr>

<td><?= $user['id'] ?></td>

<td><?= $user['nom'] ?></td>

<td><?= $user['email'] ?></td>

<td>

<form action="update_role.php"
method="POST">

<input type="hidden"
name="id"
value="<?= $user['id'] ?>">

<select name="role"
class="form-select">

<option value="user">
User
</option>

<option value="admin">
Admin
</option>

</select>

<button class="btn btn-warning btn-sm mt-1">

Modifier

</button>

</form>

</td>

<td>

<a href="delete.php?id=<?=
$user['id']
?>"

class="btn btn-danger">

Supprimer

</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>

</html>