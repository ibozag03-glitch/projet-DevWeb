<?php 
session_start();
include '../../config/dataBase.php';
include '../../includes/header.php';

/* Requête SQL pour récupérer les utilisateurs connecté*/

$sql = "SELECT * FROM users";
$result = mysqli_query($dataBaseConnection, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Dashboard Admin</title>
</head>

<body>

    <div class="container mt-5">
        <h2>users</h2>
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
            <?php while($user = mysqli_fetch_assoc($result)):?>
                <tr>
                    <td><?php echo $user['id_users']; ?></td>
                    <td><?php echo $user['nom']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td>
                        <form action="update_role.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo $user['id_users']; ?>">
                            <select name="role" class="form-select">
                                <option value="user"
                                <?php if($user['role'] == 'user') echo 'selected'; ?>>
                                User
                                </option>
                                <option value="admin"
                                <?php if($user['role'] == 'admin') echo 'selected'; ?>>
                                Admin
                                </option>
                            </select>
                            <button   class="btn btn-warning btn-sm mt-1">
                                Modifier
                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="delete.php?id=<?php echo $user['id_users']; ?>" class="btn btn-danger"
                        onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                        Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>

</html>