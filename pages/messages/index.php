<?php
session_start();
include '../../config/dataBase.php';
include '../../includes/header.php';

if (!isset($_SESSION['id_users'])) {
    header('Location: ../authentification/login.php');
    exit();
}

$currentUserId = (int) $_SESSION['id_users'];

$sql = "SELECT
    d.id_discussion,
    MAX(m.date_envoi) AS last_date,
    (
        SELECT m2.contenu
        FROM message m2
        WHERE m2.id_discussion = d.id_discussion
        ORDER BY m2.date_envoi DESC
        LIMIT 1
    ) AS last_message
FROM discussion d
INNER JOIN discussion_user du ON du.id_discussion = d.id_discussion
LEFT JOIN message m ON m.id_discussion = d.id_discussion
WHERE du.id_users = ?
GROUP BY d.id_discussion
ORDER BY last_date DESC
";

$stmt = mysqli_prepare($dataBaseConnection, $sql);
mysqli_stmt_bind_param($stmt, "i", $currentUserId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Mes discussions</h1>
        <a href="conversation.php" class="btn btn-success mb-3">Nouvelle discussion</a>
        <div class="row">
            <?php while($discussion = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($discussion['titre']); ?></h5>
                            <p class="card-text text-muted small"><?= htmlspecialchars(substr($discussion['last_message'] ?? 'Aucun message', 0, 50)); ?></p>
                            <small class="text-muted"><?= $discussion['last_date'] ? date('d/m/Y H:i', strtotime($discussion['last_date'])) : 'N/A'; ?></small>
                            <a href="conversation.php?id_discussion=<?= $discussion['id_discussion']; ?>" class="btn btn-primary btn-sm mt-2">Ouvrir</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
