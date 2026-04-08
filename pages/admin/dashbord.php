<?php
session_start();
include '../../config/dataBase.php';

// Vérification admin (si jamais tu veux la réactiver)
// if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
//     header("Location: ../index.php");
//     exit();
// }

// Actions : modifier rôle
if(isset($_POST['update_role'])) {
    $id = intval($_POST['id']);
    $role = $_POST['role'];
    $stmt = $dataBaseConnection->prepare("UPDATE users SET role = ? WHERE id_users = ?");
    $stmt->bind_param("si", $role, $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

// Actions : supprimer utilisateur
if(isset($_POST['delete_user'])) {
    $id = intval($_POST['id']);
    $stmt = $dataBaseConnection->prepare("DELETE FROM users WHERE id_users = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

// Récupérer tous les utilisateurs
$sql = "SELECT * FROM users";
$result = mysqli_query($dataBaseConnection, $sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Tableau de bord Admin</h2>
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($user = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $user['id_users'] ?></td>
                <td><?= htmlspecialchars($user['nom']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $user['id_users'] ?>">
                        <select name="role" class="form-select form-select-sm">
                            <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
                            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                        </select>
                        <button type="submit" name="update_role" class="btn btn-warning btn-sm mt-1">Modifier</button>
                    </form>
                </td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $user['id_users'] ?>">
                        <button type="submit" name="delete_user" class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>