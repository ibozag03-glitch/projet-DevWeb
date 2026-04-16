<?php
include '../../config/dataBase.php';
include '../../includes/header.php';

if (!isset($_SESSION['id_users'])) {
    header('Location: ../authentification/login.php');
    exit();
}

$current_user_id = (int) $_SESSION['id_users'];

$sql = "
SELECT
    d.id_discussion,
    d.titre,
    d.type_discussion,
    MAX(m.dat_envoi) AS last_date,
    (
        SELECT m2.contenu
        FROM message m2
        WHERE m2.id_discussion = d.id_discussion
        ORDER BY m2.dat_envoi DESC
        LIMIT 1
    ) AS last_message
FROM discussion d
INNER JOIN discussion_user du ON du.id_discussion = d.id_discussion
LEFT JOIN message m ON m.id_discussion = d.id_discussion
WHERE du.id_user = ?
GROUP BY d.id_discussion, d.titre, d.type_discussion
ORDER BY last_date DESC
";

$stmt = mysqli_prepare($dataBaseConnection, $sql);
mysqli_stmt_bind_param($stmt, "i", $current_user_id);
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
        <h1>Discussions</h1>
        <div class="row">
            <?php while($discussion = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($discussion['titre']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars($discussion['last_message'] ?? 'Aucun message'); ?></p>
                            <a href="conversation.php?id_discussion=<?= $discussion['id_discussion']; ?>" class="btn btn-primary">Ouvrir</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
// $result = mysqli_stmt_get_result($stmt);
// ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <script>
let lastCheck = new Date().toISOString().slice(0, 19).replace('T', ' ');

setInterval(function () {
    fetch('notification.php?last_check=' + encodeURIComponent(lastCheck))
        .then(response => response.json())
        .then(data => {
            if (data.success && data.notifications.length > 0) {
                data.notifications.forEach(function (notif) {
                    alert('Nouveau message de ' + notif.username + ' dans ' + notif.titre + ' : ' + notif.contenu);
                });

                lastCheck = data.notifications[data.notifications.length - 1].dat_envoi;
            }
        })
        .catch(error => {
            console.log('Erreur notification : ', error);
        });
}, 5000);
</script>
    <title>Mes discussions</title>
</head>
<body>
    <h1>Mes discussions</h1>

    <p><a href="chatpublc.php">Accéder au chat public</a></p>

    <div>
        <!-- <?php while ($row = mysqli_fetch_assoc($result)) : ?> -->
            <div style="border:1px solid #ccc; margin-bottom:10px; padding:10px;">
                <h3>
                    <a href="discussion.php?id_discussion=<?php echo $row['id_discussion']; ?>">
                        <?php echo htmlspecialchars($row['titre'] ?? 'Discussion sans titre'); ?>
                    </a>
                </h3>

                <p>Type : <?php echo htmlspecialchars($row['type_discussion']); ?></p>
                <p>Dernier message : <?php echo htmlspecialchars($row['last_message'] ?? 'Aucun message'); ?></p>
                <p>Date : <?php echo htmlspecialchars($row['last_date'] ?? '---'); ?></p>
            </div>
        <!-- <?php endwhile; ?> -->
    </div>
</body>
</html>