<?php
session_start();
include '../../config/dataBase.php';
include '../../includes/header.php';

if (!isset($_SESSION['id_users'])) {
    header('Location: ../authentification/login.php');
    exit();
}

$current_user_id = (int) $_SESSION['id_users'];
$id_discussion = isset($_GET['id_discussion']) ? (int) $_GET['id_discussion'] : 0;

// if ($id_discussion <= 0) {
//     header('Location: index.php');
//     exit();
// }

// Récupérer les messages de la tables message
$sqlRecuperaionMessage = "SELECT m.*, u.prenom, u.nom
FROM message m
JOIN users u ON u.id_users = m.id_users
WHERE m.id_discussion = ?
ORDER BY m.date_envoi ASC";

$recuperationMessage = mysqli_prepare($dataBaseConnection, $sqlRecuperaionMessage);
mysqli_stmt_bind_param($recuperationMessage, "i", $id_discussion);
mysqli_stmt_execute($recuperationMessage);
$resultRecuperationMessage = mysqli_stmt_get_result($recuperationMessage);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversation</title>
</head>
<body>
    <div class="container mt-5">
        <a href="index.php" class="btn btn-secondary mb-3">Retour</a>
        <div style="border:1px solid #ddd; padding:15px; margin-bottom:20px; height:400px; overflow-y:auto; background-color:#f9f9f9;">
            <?php while ($message = mysqli_fetch_assoc($resultRecuperationMessage)): ?>
                <div style="margin-bottom:15px; padding:10px; background-color:#fff; border-radius:5px;">
                    <strong><?php echo"".$message['prenom'] ." ". $message['nom'].""; ?></strong>
                    <br>
                    <p><?php echo "".$message['contenu']; ?></p>
                    <small class="text-muted"><?= date('d/m/Y H:i', strtotime($message['date_envoi'])); ?></small>
                </div>
            <?php endwhile; ?>
        </div>

        <form action="send.php" method="POST">
            <input type="hidden" name="id_discussion" value="<?php echo $id_discussion = isset($_GET['id_discussion']) ? (int) $_GET['id_discussion'] : 0; var_dump($id_discussion); ?>">
            <textarea name="contenu" class="form-control mb-2" required placeholder="Votre message..."></textarea>
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>
</body>
</html>
